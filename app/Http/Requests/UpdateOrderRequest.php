<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string|max:500',
            'notes' => 'nullable|string',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1|max:100',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_name.required' => 'El nombre del cliente es obligatorio.',
            'customer_email.required' => 'El email del cliente es obligatorio.',
            'customer_email.email' => 'Debe ingresar un email válido.',
            'customer_phone.required' => 'El teléfono del cliente es obligatorio.',
            'customer_address.required' => 'La dirección del cliente es obligatoria.',
            'products.required' => 'Debe agregar al menos un producto al pedido.',
            'products.*.product_id.exists' => 'Uno de los productos seleccionados no existe.',
            'products.*.quantity.min' => 'La cantidad mínima por producto es 1.',
        ];
    }
}
