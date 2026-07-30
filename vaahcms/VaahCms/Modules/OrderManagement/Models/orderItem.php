<?php namespace VaahCms\Modules\OrderManagement\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Faker\Factory;
use WebReinvent\VaahCms\Models\VaahModel;
use WebReinvent\VaahCms\Traits\CrudWithUuidObservantTrait;
use WebReinvent\VaahCms\Models\User;
use WebReinvent\VaahCms\Libraries\VaahSeeder;

class orderItem extends VaahModel
{

    use SoftDeletes;
    use CrudWithUuidObservantTrait;

    //-------------------------------------------------
    protected $table = 'vh_order_items';
    //-------------------------------------------------
    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];
    //-------------------------------------------------
    protected $fillable = [
        'uuid',
        'order_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_price',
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
    public function order()
    {
        return $this->belongsTo(order::class,
            'order_id', 'id'
        );
    }

    //-------------------------------------------------
    public function product()
    {
        return $this->belongsTo(product::class,
            'product_id', 'id'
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
            return $validation;
        }

        try{

            $item = new self();
            $item->fill($inputs);
            $item->save();

            $response['success'] = true;
            $response['data'] = $item;

            return $response;

        }catch (\Exception $e){
            $response['success'] = false;
            $response['errors'][] = $e->getMessage();
            return $response;
        }

    }

    //-------------------------------------------------
    public static function updateItem($request, $id)
    {
        $inputs = $request->all();

        $validation = self::validation($inputs, $id);
        if (!$validation['success']) {
            return $validation;
        }

        try{

            $item = self::find($id);

            if(!$item){
                $response['success'] = false;
                $response['errors'][] = 'Record not found';
                return $response;
            }

            $item->fill($inputs);
            $item->save();

            $response['success'] = true;
            $response['data'] = $item;

            return $response;

        }catch (\Exception $e){
            $response['success'] = false;
            $response['errors'][] = $e->getMessage();
            return $response;
        }

    }

    //-------------------------------------------------
    public static function deleteItem($id)
    {

        try{

            $item = self::find($id);

            if(!$item){
                $response['success'] = false;
                $response['errors'][] = 'Record not found';
                return $response;
            }

            $item->delete();

            $response['success'] = true;
            $response['message'] = 'Record deleted successfully';

            return $response;

        }catch (\Exception $e){
            $response['success'] = false;
            $response['errors'][] = $e->getMessage();
            return $response;
        }

    }

    //-------------------------------------------------
    public static function validation($inputs, $id = null)
    {

        $rules = array(
            'order_id' => 'required|exists:vh_orders,id',
            'product_id' => 'required|exists:vh_products,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0.01',
            'total_price' => 'required|numeric|min:0.01',
        );

        $validator = \Validator::make($inputs, $rules);
        if ($validator->fails()) {

            $errors = errorsToArray($validator->errors());
            $response['success'] = false;
            $response['errors'] = $errors;
            return $response;
        }

        $response['success'] = true;
        return $response;

    }

    //-------------------------------------------------

}
