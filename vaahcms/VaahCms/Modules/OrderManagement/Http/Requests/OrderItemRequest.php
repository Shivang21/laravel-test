<?php namespace VaahCms\Modules\OrderManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderItemRequest extends FormRequest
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
            'order_id' => 'required|exists:vh_orders,id',
            'product_id' => 'required|exists:vh_products,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0.01',
            'total_price' => 'required|numeric|min:0.01',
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
            'order_id.required' => 'Order is required',
            'order_id.exists' => 'Selected order does not exist',
            'product_id.required' => 'Product is required',
            'product_id.exists' => 'Selected product does not exist',
            'quantity.required' => 'Quantity is required',
            'quantity.min' => 'Quantity must be at least 1',
            'unit_price.required' => 'Unit price is required',
            'unit_price.min' => 'Unit price must be greater than 0',
            'total_price.required' => 'Total price is required',
            'total_price.min' => 'Total price must be greater than 0',
        ];
    }
}
