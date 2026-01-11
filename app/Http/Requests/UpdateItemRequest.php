<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->hasRole('Super Admin');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'status' => ['sometimes', 'required', Rule::in(['active', 'stock', 'unserviceable', 'expiring'])],
            'stock_quantity' => ['sometimes', 'required', 'integer', 'min:0'],
            'acquisition_date' => ['nullable', 'date'],
            'expiration_date' => ['nullable', 'date', 'after_or_equal:today'],
            'serial_number' => ['nullable', 'string', 'max:255'],
        ];
    }
}
