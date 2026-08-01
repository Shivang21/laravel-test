<?php namespace VaahCms\Modules\OrderManagement\Http\Controllers\Backend;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use VaahCms\Modules\OrderManagement\Models\order;


class ordersController extends Controller
{


    //----------------------------------------------------------
    public function __construct()
    {

    }

    //----------------------------------------------------------

    public function getAssets(Request $request)
    {

        try{

            $data = [];

            $data['permission'] = [];
            $data['rows'] = config('vaahcms.per_page');

            $data['fillable']['columns'] = order::getFillableColumns();
            $data['fillable']['except'] = order::getUnFillableColumns();
            $data['empty_item'] = order::getEmptyItem();

            $data['actions'] = [];

            $response['success'] = true;
            $response['data'] = $data;

        }catch (\Exception $e){
            $response = [];
            $response['success'] = false;
            if(env('APP_DEBUG')){
                $response['errors'][] = $e->getMessage();
                $response['hint'] = $e->getTrace();
            } else{
                $response['errors'][] = trans("vaahcms-general.something_went_wrong");
            }
        }

        return response()->json($response, $response['success'] ? 200 : 500);
    }

    //----------------------------------------------------------
    public function getList(Request $request)
    {
        try{
            $result = order::getList($request);
            return response()->json($result, 200);
        }catch (\Exception $e){
            $response = [];
            $response['success'] = false;
            if(env('APP_DEBUG')){
                $response['errors'][] = $e->getMessage();
                $response['hint'] = $e->getTrace();
            } else{
                $response['errors'][] = trans("vaahcms-general.something_went_wrong");
            }
            return response()->json($response, 500);
        }
    }
    //----------------------------------------------------------
    public function updateList(Request $request)
    {
        try{
            $result = order::updateList($request);
            return response()->json($result, 200);
        }catch (\Exception $e){
            $response = [];
            $response['success'] = false;
            if(env('APP_DEBUG')){
                $response['errors'][] = $e->getMessage();
                $response['hint'] = $e->getTrace();
            } else{
                $response['errors'][] = trans("vaahcms-general.something_went_wrong");

            }
            return response()->json($response, 500);
        }
    }
    //----------------------------------------------------------
    public function listAction(Request $request, $type)
    {


        try{
            $result = order::listAction($request, $type);
            return response()->json($result, 200);
        }catch (\Exception $e){
            $response = [];
            $response['success'] = false;
            if(env('APP_DEBUG')){
                $response['errors'][] = $e->getMessage();
                $response['hint'] = $e->getTrace();
            } else{
                $response['errors'][] = trans("vaahcms-general.something_went_wrong");
            }
            return response()->json($response, 500);

        }
    }
    //----------------------------------------------------------
    public function deleteList(Request $request)
    {
        try{
            $result = order::deleteList($request);
            return response()->json($result, 200);
        }catch (\Exception $e){
            $response = [];
            $response['success'] = false;
            if(env('APP_DEBUG')){
                $response['errors'][] = $e->getMessage();
                $response['hint'] = $e->getTrace();
            } else{
                $response['errors'][] = trans("vaahcms-general.something_went_wrong");
            }
            return response()->json($response, 500);
        }
    }
    //----------------------------------------------------------
    public function fillItem(Request $request)
    {
        try{
            $result = order::fillItem($request);
            return response()->json($result, 200);
        }catch (\Exception $e){
            $response = [];
            $response['success'] = false;
            if(env('APP_DEBUG')){
                $response['errors'][] = $e->getMessage();
                $response['hint'] = $e->getTrace();
            } else{
                $response['errors'][] = trans("vaahcms-general.something_went_wrong");
            }
            return response()->json($response, 500);
        }
    }
    //----------------------------------------------------------
    public function createItem(Request $request)
    {
        try{
            $result = order::createItem($request);
            $statusCode = $result['status_code'] ?? 201;
            return response()->json($result, $statusCode);
        }catch (\Exception $e){
            $response = [];
            $response['success'] = false;
            if(env('APP_DEBUG')){
                $response['errors'][] = $e->getMessage();
                $response['hint'] = $e->getTrace();
            } else{
                $response['errors'][] = trans("vaahcms-general.something_went_wrong");
            }
            return response()->json($response, 500);
        }
    }
    //----------------------------------------------------------
    public function getItem(Request $request, $id)
    {
        try{
            $result = order::getItem($id);
            $statusCode = $result['status_code'] ?? 200;
            return response()->json($result, $statusCode);
        }catch (\Exception $e){
            $response = [];
            $response['success'] = false;
            if(env('APP_DEBUG')){
                $response['errors'][] = $e->getMessage();
                $response['hint'] = $e->getTrace();
            } else{
                $response['errors'][] = trans("vaahcms-general.something_went_wrong");
            }
            return response()->json($response, 500);
        }
    }
    //----------------------------------------------------------
    public function updateItem(Request $request,$id)
    {
        try{
            $result = order::updateItem($request,$id);
            $statusCode = $result['status_code'] ?? 200;
            return response()->json($result, $statusCode);
        }catch (\Exception $e){
            $response = [];
            $response['success'] = false;
            if(env('APP_DEBUG')){
                $response['errors'][] = $e->getMessage();
                $response['hint'] = $e->getTrace();
            } else{
                $response['errors'][] = trans("vaahcms-general.something_went_wrong");
            }
            return response()->json($response, 500);
        }
    }
    //----------------------------------------------------------
    public function deleteItem(Request $request,$id)
    {
        try{
            $result = order::deleteItem($request,$id);
            $statusCode = $result['status_code'] ?? 200;
            return response()->json($result, $statusCode);
        }catch (\Exception $e){
            $response = [];
            $response['success'] = false;
            if(env('APP_DEBUG')){
                $response['errors'][] = $e->getMessage();
                $response['hint'] = $e->getTrace();
            } else{
                $response['errors'][] = trans("vaahcms-general.something_went_wrong");
            }
            return response()->json($response, 500);
        }
    }
    //----------------------------------------------------------
    public function itemAction(Request $request,$id,$action)
    {
        try{
            $result = order::itemAction($request,$id,$action);
            $statusCode = $result['status_code'] ?? 200;
            return response()->json($result, $statusCode);
        }catch (\Exception $e){
            $response = [];
            $response['success'] = false;
            if(env('APP_DEBUG')){
                $response['errors'][] = $e->getMessage();
                $response['hint'] = $e->getTrace();
            } else{
                $response['errors'][] = trans("vaahcms-general.something_went_wrong");
            }
            return response()->json($response, 500);
        }
    }
    //----------------------------------------------------------
    public function getTopSellingProductsReport(Request $request)
    {
        try {
            $limit = $request->get('limit', 5);

            $topProducts = \VaahCms\Modules\OrderManagement\Models\orderItem::select(
                'vh_products.name as product_name',
                \DB::raw('SUM(vh_order_items.quantity) as quantity_sold')
            )
                ->join('vh_products', 'vh_order_items.product_id', '=', 'vh_products.id')
                ->join('vh_orders', 'vh_order_items.order_id', '=', 'vh_orders.id')
                ->where('vh_orders.status', 'confirmed')
                ->groupBy('vh_products.id', 'vh_products.name')
                ->orderBy('quantity_sold', 'desc')
                ->limit($limit)
                ->get();

            $response['success'] = true;
            $response['data'] = $topProducts;
            $response['status_code'] = 200;
            return response()->json($response, 200);
        } catch (\Exception $e) {
            $response = [];
            $response['success'] = false;
            $response['errors'][] = $e->getMessage();
            $response['status_code'] = 500;
            return response()->json($response, 500);
        }
    }

    //----------------------------------------------------------
    public function getLowStockProductsReport(Request $request)
    {
        try {
            $threshold = $request->get('threshold', 10);

            $lowStockProducts = \VaahCms\Modules\OrderManagement\Models\product::select(
                'id', 'name', 'sku', 'stock'
            )
                ->where('stock', '<', $threshold)
                ->where('is_active', 1)
                ->orderBy('stock', 'asc')
                ->get();

            $response['success'] = true;
            $response['data'] = $lowStockProducts;
            $response['status_code'] = 200;
            return response()->json($response, 200);
        } catch (\Exception $e) {
            $response = [];
            $response['success'] = false;
            $response['errors'][] = $e->getMessage();
            $response['status_code'] = 500;
            return response()->json($response, 500);
        }
    }

    //----------------------------------------------------------
}