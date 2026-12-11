<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class StoreProductRequest extends FormRequest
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
            "name" => "required|string|max:50",
            "stock" => "required|integer|min:0",
            "price" => "required|numeric|min:0",
            "type" => "nullable|string|max:255",
        ];
    }
    #[Override]
    public function messages(): array
    {
        return ["name.max" => "El nombre no puede superar los 50 caracteres"];
    }
}
