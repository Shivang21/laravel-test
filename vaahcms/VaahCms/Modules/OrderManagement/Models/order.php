<?php namespace VaahCms\Modules\OrderManagement\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory;
use WebReinvent\VaahCms\Models\VaahModel;
use WebReinvent\VaahCms\Traits\CrudWithUuidObservantTrait;
use WebReinvent\VaahCms\Models\User;
use WebReinvent\VaahCms\Libraries\VaahSeeder;

class order extends VaahModel
{

    use SoftDeletes;
    use CrudWithUuidObservantTrait;

    //-------------------------------------------------
    protected $table = 'vh_orders';
    //-------------------------------------------------
    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];
    //-------------------------------------------------
    protected $fillable = [
        'uuid',
        'customer_id',
        'order_number',
        'status',
        'total',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
    //-------------------------------------------------
    protected $fill_except = [

    ];

    //-------------------------------------------------
    protected $appends = [
    ];

    //-------------------------------------------------
    protected function serializeDate(DateTimeInterface $date)
    {
        $date_time_format = config('settings.global.datetime_format');
        return $date->format($date_time_format);
    }

    //-------------------------------------------------
    public static function getUnFillableColumns()
    {
        return [
            'uuid',
            'created_by',
            'updated_by',
            'deleted_by',
        ];
    }
    //-------------------------------------------------
    public static function getFillableColumns()
    {
        $model = new self();
        $except = $model->fill_except;
        $fillable_columns = $model->getFillable();
        $fillable_columns = array_diff(
            $fillable_columns, $except
        );
        return $fillable_columns;
    }
    //-------------------------------------------------
    public static function getEmptyItem()
    {
        $model = new self();
        $fillable = $model->getFillable();
        $empty_item = [];
        foreach ($fillable as $column)
        {
            $empty_item[$column] = null;
        }

        $empty_item['is_active'] = 1;
        $empty_item['status'] = 'pending';
        $empty_item['items'] = [];

        return $empty_item;
    }

    //-------------------------------------------------

    public function createdByUser()
    {
        return $this->belongsTo(User::class,
            'created_by', 'id'
        )->select('id', 'uuid', 'first_name', 'last_name', 'email');
    }

    //-------------------------------------------------
    public function updatedByUser()
    {
        return $this->belongsTo(User::class,
            'updated_by', 'id'
        )->select('id', 'uuid', 'first_name', 'last_name', 'email');
    }

    //-------------------------------------------------
    public function deletedByUser()
    {
        return $this->belongsTo(User::class,
            'deleted_by', 'id'
        )->select('id', 'uuid', 'first_name', 'last_name', 'email');
    }

    //-------------------------------------------------
    public function customer()
    {
        return $this->belongsTo(customer::class,
            'customer_id', 'id'
        );
    }

    //-------------------------------------------------
    public function items()
    {
        return $this->hasMany(orderItem::class,
            'order_id', 'id'
        );
    }

    //-------------------------------------------------
    public function getTableColumns()
    {
        return $this->getConnection()->getSchemaBuilder()
            ->getColumnListing($this->getTable());
    }

    //-------------------------------------------------
    public function scopeExclude($query, $columns)
    {
        return $query->select(array_diff($this->getTableColumns(), $columns));
    }

    //-------------------------------------------------
    public function scopeBetweenDates($query, $from, $to)
    {

        if ($from) {
            $from = \Carbon::parse($from)
                ->startOfDay()
                ->toDateTimeString();
        }

        if ($to) {
            $to = \Carbon::parse($to)
                ->endOfDay()
                ->toDateTimeString();
        }

        $query->whereBetween('updated_at', [$from, $to]);
    }

    //-------------------------------------------------
    public static function createItem($request)
    {

        $inputs = $request->all();

        $validation = self::validation($inputs);
        if (!$validation['success']) {
            $validation['status_code'] = 422;
            return $validation;
        }

        if (self::where('order_number', $inputs['order_number'])->withTrashed()->exists()) {
            $response['success'] = false;
            $response['errors'][] = 'Order number already exists.';
            $response['status_code'] = 422;
            return $response;
        }

        if (!isset($inputs['items']) || !is_array($inputs['items']) || count($inputs['items']) < 1) {
            $response['success'] = false;
            $response['errors'][] = 'At least one order item is required.';
            $response['status_code'] = 422;
            return $response;
        }

        $items_data = self::prepareOrderItems($inputs['items'], $errors);
        if (!empty($errors)) {
            $response['success'] = false;
            $response['errors'] = $errors;
            $response['status_code'] = 422;
            return $response;
        }

        $inputs['total'] = array_sum(array_column($items_data, 'total_price'));
        $inputs['status'] = $inputs['status'] ?? 'pending';

        DB::beginTransaction();
        try {
            $order = new self();
            $order->fill($inputs);
            $order->save();

            foreach ($items_data as $item_data) {
                $item_data['order_id'] = $order->id;
                orderItem::create($item_data);
            }

            if ($order->status === 'confirmed') {
                self::applyStockDeduction($order);
                $order->refresh();
            }

            DB::commit();

            $response = self::getItem($order->id);
            $response['messages'][] = trans("vaahcms-general.saved_successfully");
            $response['status_code'] = 201;
            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            $response['success'] = false;
            $response['errors'][] = $e->getMessage();
            $response['status_code'] = 500;
            return $response;
        }

    }

    //-------------------------------------------------
    protected static function prepareOrderItems($items, &$errors = [])
    {
        $errors = [];
        $product_ids = [];
        $items_data = [];

        foreach ($items as $index => $item) {
            if (!isset($item['product_id']) || !isset($item['quantity'])) {
                $errors[] = 'Each order item must include product_id and quantity.';
                continue;
            }

            if (in_array($item['product_id'], $product_ids, true)) {
                $errors[] = 'Duplicate product in order is not allowed.';
                continue;
            }
            $product_ids[] = $item['product_id'];

            $product = product::where('id', $item['product_id'])->first();
            if (!$product || $product->is_active !== 1) {
                $errors[] = 'Product with ID '.$item['product_id'].' is not active or does not exist.';
                continue;
            }

            if ($item['quantity'] < 1) {
                $errors[] = 'Quantity must be at least 1 for product ID '.$item['product_id'].'.';
                continue;
            }

            if ($item['quantity'] > $product->stock) {
                $errors[] = 'Quantity for product ID '.$item['product_id'].' exceeds available stock.';
                continue;
            }

            $unit_price = $product->price;
            $total_price = round($unit_price * $item['quantity'], 2);

            $items_data[] = [
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $unit_price,
                'total_price' => $total_price,
            ];
        }

        return $items_data;
    }

    //-------------------------------------------------
    protected static function applyStockDeduction($order)
    {
        foreach ($order->items as $item) {
            $product = product::where('id', $item->product_id)->first();
            if (!$product) {
                throw new \Exception('Product not found for order item ID '.$item->id.'.');
            }
            if ($item->quantity > $product->stock) {
                throw new \Exception('Insufficient stock for product '.$product->name.'.');
            }
            $product->stock = $product->stock - $item->quantity;
            $product->save();
        }
    }

    //-------------------------------------------------
    public function scopeGetSorted($query, $filter)
    {

        if(!isset($filter['sort']))
        {
            return $query->orderBy('id', 'desc');
        }

        $sort = $filter['sort'];


        $direction = Str::contains($sort, ':');

        if(!$direction)
        {
            return $query->orderBy($sort, 'asc');
        }

        $sort = explode(':', $sort);

        return $query->orderBy($sort[0], $sort[1]);
    }
    //-------------------------------------------------
    public function scopeIsActiveFilter($query, $filter)
    {

        if(!isset($filter['is_active'])
            || is_null($filter['is_active'])
            || $filter['is_active'] === 'null'
        )
        {
            return $query;
        }
        $is_active = $filter['is_active'];

        if($is_active === 'true' || $is_active === true)
        {
            return $query->where('is_active', 1);
        } else{
            return $query->where(function ($q){
                $q->whereNull('is_active')
                    ->orWhere('is_active', 0);
            });
        }

    }
    //-------------------------------------------------
    public function scopeTrashedFilter($query, $filter)
    {

        if(!isset($filter['trashed']))
        {
            return $query;
        }
        $trashed = $filter['trashed'];

        if($trashed === 'include')
        {
            return $query->withTrashed();
        } else if($trashed === 'only'){
            return $query->onlyTrashed();
        }

    }
    //-------------------------------------------------
    public function scopeSearchFilter($query, $filter)
    {

        if(!isset($filter['q']))
        {
            return $query;
        }
        $search_array = explode(' ',$filter['q']);
        foreach ($search_array as $search_item){
            $query->where(function ($q1) use ($search_item) {
                $q1->where('name', 'LIKE', '%' . $search_item . '%')
                    ->orWhere('slug', 'LIKE', '%' . $search_item . '%')
                    ->orWhere('id', 'LIKE', $search_item . '%');
            });
        }

    }
    //-------------------------------------------------
    public static function getList($request)
    {
        $list = self::with('customer')->getSorted($request->filter);
        $list->isActiveFilter($request->filter);
        $list->trashedFilter($request->filter);
        $list->searchFilter($request->filter);

        $rows = config('vaahcms.per_page');

        if($request->has('rows'))
        {
            $rows = $request->rows;
        }

        $list = $list->paginate($rows);

        $response['success'] = true;
        $response['data'] = $list;

        return $response;


    }

    //-------------------------------------------------
    public static function updateList($request)
    {

        $inputs = $request->all();

        $rules = array(
            'type' => 'required',
        );

        $messages = array(
            'type.required' => trans("vaahcms-general.action_type_is_required"),
        );


        $validator = \Validator::make($inputs, $rules, $messages);
        if ($validator->fails()) {

            $errors = errorsToArray($validator->errors());
            $response['success'] = false;
            $response['errors'] = $errors;
            return $response;
        }

        if(isset($inputs['items']))
        {
            $items_id = collect($inputs['items'])
                ->pluck('id')
                ->toArray();
        }

        $items = self::whereIn('id', $items_id);

        switch ($inputs['type']) {
            case 'deactivate':
                $items->withTrashed()->where(['is_active' => 1])
                    ->update(['is_active' => null]);
                break;
            case 'activate':
                $items->withTrashed()->where(function ($q){
                    $q->where('is_active', 0)->orWhereNull('is_active');
                })->update(['is_active' => 1]);
                break;
            case 'trash':
                self::whereIn('id', $items_id)
                    ->get()->each->delete();
                break;
            case 'restore':
                self::whereIn('id', $items_id)->onlyTrashed()
                    ->get()->each->restore();
                break;
        }

        $response['success'] = true;
        $response['data'] = true;
        $response['messages'][] = trans("vaahcms-general.action_successful");

        return $response;
    }

    //-------------------------------------------------
    public static function deleteList($request): array
    {
        $inputs = $request->all();

        $rules = array(
            'type' => 'required',
            'items' => 'required',
        );

        $messages = array(
            'type.required' => trans("vaahcms-general.action_type_is_required"),
            'items.required' => trans("vaahcms-general.select_items"),
        );

        $validator = \Validator::make($inputs, $rules, $messages);
        if ($validator->fails()) {

            $errors = errorsToArray($validator->errors());
            $response['success'] = false;
            $response['errors'] = $errors;
            return $response;
        }

        $items_id = collect($inputs['items'])->pluck('id')->toArray();
        self::whereIn('id', $items_id)->forceDelete();

        $response['success'] = true;
        $response['data'] = true;
        $response['messages'][] = trans("vaahcms-general.action_successful");

        return $response;
    }
    //-------------------------------------------------
     public static function listAction($request, $type): array
    {

        $list = self::query();

        if($request->has('filter')){
            $list->getSorted($request->filter);
            $list->isActiveFilter($request->filter);
            $list->trashedFilter($request->filter);
            $list->searchFilter($request->filter);
        }

        switch ($type) {
            case 'activate-all':
                $list->withTrashed()->where(function ($q){
                    $q->where('is_active', 0)->orWhereNull('is_active');
                })->update(['is_active' => 1]);
                break;
            case 'deactivate-all':
                $list->withTrashed()->where(['is_active' => 1])
                    ->update(['is_active' => null]);
                break;
            case 'trash-all':
                $list->get()->each->delete();
                break;
            case 'restore-all':
                $list->onlyTrashed()->get()
                    ->each->restore();
                break;
            case 'delete-all':
                $list->forceDelete();
                break;
            case 'create-100-records':
            case 'create-1000-records':
            case 'create-5000-records':
            case 'create-10000-records':

            if(!config('ordermanagement.is_dev')){
                $response['success'] = false;
                $response['errors'][] = 'User is not in the development environment.';

                return $response;
            }

            preg_match('/-(.*?)-/', $type, $matches);

            if(count($matches) !== 2){
                break;
            }

            self::seedSampleItems($matches[1]);
            break;
        }

        $response['success'] = true;
        $response['data'] = true;
        $response['messages'][] = trans("vaahcms-general.action_successful");

        return $response;
    }
    //-------------------------------------------------
    public static function getItem($id)
    {

        $item = self::where('id', $id)
            ->with(['createdByUser', 'updatedByUser', 'deletedByUser', 'customer', 'items.product'])
            ->withTrashed()
            ->first();

        if(!$item)
        {
            $response['success'] = false;
            $response['errors'][] = 'Record not found with ID: '.$id;
            $response['status_code'] = 404;
            return $response;
        }
        $response['success'] = true;
        $response['data'] = $item;
        $response['status_code'] = 200;

        return $response;

    }
    //-------------------------------------------------
    public static function updateItem($request, $id)
    {
        $inputs = $request->all();

        $order = self::withTrashed()->find($id);
        if (!$order) {
            $response['success'] = false;
            $response['errors'][] = 'Order not found.';
            $response['status_code'] = 404;
            return $response;
        }

        if ($order->status === 'confirmed') {
            $response['success'] = false;
            $response['errors'][] = 'Confirmed orders cannot be edited.';
            $response['status_code'] = 422;
            return $response;
        }

        $validation = self::validation($inputs, $id);
        if (!$validation['success']) {
            $validation['status_code'] = 422;
            return $validation;
        }

        if (self::where('order_number', $inputs['order_number'])
            ->where('id', '!=', $id)
            ->withTrashed()
            ->exists()) {
            $response['success'] = false;
            $response['errors'][] = 'Order number already exists.';
            $response['status_code'] = 422;
            return $response;
        }

        if (!isset($inputs['items']) || !is_array($inputs['items']) || count($inputs['items']) < 1) {
            $response['success'] = false;
            $response['errors'][] = 'At least one order item is required.';
            $response['status_code'] = 422;
            return $response;
        }

        $items_data = self::prepareOrderItems($inputs['items'], $errors);
        if (!empty($errors)) {
            $response['success'] = false;
            $response['errors'] = $errors;
            $response['status_code'] = 422;
            return $response;
        }

        $inputs['total'] = array_sum(array_column($items_data, 'total_price'));
        $inputs['status'] = $inputs['status'] ?? $order->status;

        DB::beginTransaction();
        try {
            $order->fill($inputs);
            $order->save();

            orderItem::where('order_id', $order->id)->forceDelete();
            foreach ($items_data as $item_data) {
                $item_data['order_id'] = $order->id;
                orderItem::create($item_data);
            }

            if ($order->status === 'confirmed') {
                self::applyStockDeduction($order);
                $order->refresh();
            }

            DB::commit();

            $response = self::getItem($order->id);
            $response['messages'][] = trans("vaahcms-general.saved_successfully");
            $response['status_code'] = 201;
            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            $response['success'] = false;
            $response['errors'][] = $e->getMessage();
            $response['status_code'] = 500;
            return $response;
        }

    }
    //-------------------------------------------------
    public static function deleteItem($request, $id): array
    {
        $item = self::withTrashed()->find($id);
        if (!$item) {
            $response['success'] = false;
            $response['errors'][] = trans("vaahcms-general.record_does_not_exist");
            $response['status_code'] = 404;
            return $response;
        }

        if ($item->status === 'confirmed') {
            $response['success'] = false;
            $response['errors'][] = 'Confirmed orders cannot be deleted.';
            $response['status_code'] = 422;
            return $response;
        }

        $item->forceDelete();

        $response['success'] = true;
        $response['data'] = [];
        $response['messages'][] = trans("vaahcms-general.record_has_been_deleted");
        $response['status_code'] = 200;

        return $response;
    }
    //-------------------------------------------------
    public static function itemAction($request, $id, $type): array
    {
        switch($type)
        {
            case 'activate':
                self::where('id', $id)
                    ->withTrashed()
                    ->update(['is_active' => 1]);
                break;
            case 'deactivate':
                self::where('id', $id)
                    ->withTrashed()
                    ->update(['is_active' => null]);
                break;
            case 'trash':
                self::find($id)
                    ->delete();
                break;
            case 'restore':
                self::where('id', $id)
                    ->onlyTrashed()
                    ->first()->restore();
                break;
            case 'confirm':
                return self::confirmOrder($id);
                break;
        }

        return self::getItem($id);
    }
    //-------------------------------------------------

    public static function confirmOrder($id)
    {
        $order = self::find($id);
        if (!$order) {
            $response['success'] = false;
            $response['errors'][] = 'Order not found.';
            $response['status_code'] = 404;
            return $response;
        }
        if ($order->status === 'confirmed') {
            $result = self::getItem($order->id);
            $result['status_code'] = 200;
            return $result;
        }
        if ($order->status !== 'pending') {
            $response['success'] = false;
            $response['errors'][] = 'Only pending orders can be confirmed.';
            $response['status_code'] = 422;
            return $response;
        }

        DB::beginTransaction();
        try {
            self::applyStockDeduction($order);
            $order->status = 'confirmed';
            $order->save();
            DB::commit();
            $result = self::getItem($order->id);
            $result['status_code'] = 200;
            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            $response['success'] = false;
            $response['errors'][] = $e->getMessage();
            $response['status_code'] = 500;
            return $response;
        }
    }
    //-------------------------------------------------

    public static function validation($inputs, $id = null)
    {

        // Default status to pending if not provided or empty
        if (!isset($inputs['status']) || $inputs['status'] === '') {
            $inputs['status'] = 'pending';
        }

        $rules = array(
            'customer_id' => 'required|exists:vh_customers,id',
            'order_number' => 'required|max:150|unique:vh_orders,order_number'.($id ? ','.$id : ''),
            'status' => 'required|in:pending,confirmed,cancelled',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:vh_products,id',
            'items.*.quantity' => 'required|integer|min:1',
        );

        $validator = \Validator::make($inputs, $rules);
        if ($validator->fails()) {
            $messages = $validator->errors();
            $response['success'] = false;
            $response['errors'] = $messages->all();
            return $response;
        }

        $response['success'] = true;
        return $response;

    }

    //-------------------------------------------------
    public static function getActiveItems()
    {
        $item = self::where('is_active', 1)
            ->withTrashed()
            ->first();
        return $item;
    }

    //-------------------------------------------------
    //-------------------------------------------------
    public static function seedSampleItems($records=100)
    {

        $i = 0;

        while($i < $records)
        {
            $inputs = self::fillItem(false);

            $item =  new self();
            $item->fill($inputs);
            $item->save();

            $i++;

        }

    }


    //-------------------------------------------------
    public static function fillItem($is_response_return = true)
    {
        $request = new Request([
            'model_namespace' => self::class,
            'except' => self::getUnFillableColumns()
        ]);
        $fillable = VaahSeeder::fill($request);
        if(!$fillable['success']){
            return $fillable;
        }
        $inputs = $fillable['data']['fill'];

        $faker = Factory::create();

        /*
         * You can override the filled variables below this line.
         * You should also return relationship from here
         */

        if(!$is_response_return){
            return $inputs;
        }

        $response['success'] = true;
        $response['data']['fill'] = $inputs;
        return $response;
    }

    //-------------------------------------------------
    //-------------------------------------------------
    //-------------------------------------------------


}
