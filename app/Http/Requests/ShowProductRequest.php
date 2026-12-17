<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ShowProductRequest extends FormRequest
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
<<<<<<< Updated upstream
            "per_page" => "sometimes|integer|min:1|max:100"
=======
            "per_page" => "sometimes|integer|min:1|max:100",
            "sort_by" => "sometimes|in:id,name,price,stock",
            "sort_direction" => "sometimes|in:asc,desc",
            "name" => "sometimes|string|max:50",
            "stock" => "sometimes|integer|min:0"
>>>>>>> Stashed changes
        ];
    }
}
