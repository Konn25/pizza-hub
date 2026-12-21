<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Enums\IngredientUnit;
use Illuminate\Validation\Rule;

class UpdateIngredientRequest extends FormRequest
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
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],

            'name' => [
                'required',
                'string',
                'min:3',
                'max:150',
                Rule::unique('ingredients', 'name')
                    ->where('category_id', $this->input('category_id'))
                    ->ignore($this->route('ingredient')),
            ],

            'description' => [
                'nullable',
                'string',
                'max:500',
            ],

            'quantity' => [
                'required',
                'numeric',
                'min:0',
                'max:999999999.999',
                'decimal:0,3',
            ],

            'min_quantity' => [
                'required',
                'numeric',
                'min:0',
                'max:999999999.999',
                'decimal:0,3',
            ],

            'unit' => [
                'required',
                Rule::enum(IngredientUnit::class),
            ],

            'purchase_price' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999.99',
                'decimal:0,2',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'The selected category does not exist.',
            'name.unique' => 'This ingredient already exists in the selected category.',
            'quantity.min' => 'Quantity cannot be negative.',
            'min_quantity.min' => 'Minimum quantity cannot be negative.',
            'purchase_price.min' => 'Purchase price cannot be negative.',
            'unit.enum' => 'Please select a valid unit.',
        ];
    }
}
