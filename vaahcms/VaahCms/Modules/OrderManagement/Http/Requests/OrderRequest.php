<?php namespace VaahCms\Modules\OrderManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'customer_id' => 'required|exists:vh_customers,id',
            'order_number' => 'required|string|unique:vh_orders,order_number',
            'status' => 'required|in:pending,confirmed,cancelled',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:vh_products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0.01',
        ];
    }

    /**
     * Get custom messages for validation errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'customer_id.required' => 'Customer is required',
            'customer_id.exists' => 'Selected customer does not exist',
            'order_number.required' => 'Order number is required',
            'order_number.unique' => 'This order number already exists',
            'status.required' => 'Order status is required',
            'status.in' => 'Invalid status. Allowed: pending, confirmed, cancelled',
            'items.required' => 'At least one order item is required',
            'items.min' => 'Order must contain at least one item',
            'items.*.product_id.required' => 'Product is required for each item',
            'items.*.product_id.exists' => 'Selected product does not exist',
            'items.*.quantity.required' => 'Quantity is required for each item',
            'items.*.quantity.min' => 'Quantity must be at least 1',
            'items.*.unit_price.required' => 'Unit price is required for each item',
            'items.*.unit_price.min' => 'Unit price must be greater than 0',
        ];
    }
}
