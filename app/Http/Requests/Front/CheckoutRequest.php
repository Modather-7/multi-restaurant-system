<?php

namespace App\Http\Requests\Front;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'order_type' => ['required', 'in:delivery,pickup'],
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'digits_between:11,15'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'delivery_area_id' => [
                'exclude_unless:order_type,delivery',
                'required',
                Rule::exists('delivery_areas', 'id')->where('branch_id', $this->route('branch')->id),
            ],
            'street_address' => ['exclude_unless:order_type,delivery', 'required', 'string', 'max:255'],
            'payment_method' => ['required', 'in:cod'],
        ];
    }
}
