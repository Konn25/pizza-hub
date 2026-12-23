<?php

namespace App\Http\Requests;

use App\Enums\MovementType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInventoryMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ingredient_id' => [
                'bail',
                'required',
                'integer',
                'exists:ingredients,id',
            ],

            'type' => [
                'required',
                Rule::enum(MovementType::class)
                    ->only([
                        MovementType::IN,
                        MovementType::OUT,
                    ]),
            ],

            'quantity' => [
                'bail',
                'required',
                'numeric',
                'min:0.001',
                'max:999999999.999',
                'regex:/^\d{1,9}(\.\d{1,3})?$/D',
            ],

            'note' => [
                'nullable',
                'string',
                'max:500',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'ingredient_id.required' =>
            'Please select an ingredient.',

            'ingredient_id.exists' =>
            'The selected ingredient does not exist.',

            'type.required' =>
            'Please select a movement type.',

            'type.enum' =>
            'Please select a valid movement type.',

            'quantity.required' =>
            'Please enter a quantity.',

            'quantity.min' =>
            'Quantity must be greater than zero.',

            'quantity.max' =>
            'The maximum allowed quantity has been exceeded.',

            'quantity.regex' =>
            'Quantity must contain at most three decimal places.',

            'note.max' =>
            'Note cannot exceed 500 characters.',
        ];
    }
}
