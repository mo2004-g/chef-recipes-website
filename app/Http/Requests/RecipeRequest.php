<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RecipeRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
    'name' => 'required|string|min:5|max:255',
    'type' => 'required|in:food,dessert,juice',
    'ingredients' => 'required|string|min:30',
    'steps' => 'required|string|min:50',
    'image' => 'required',
    'video' => 'required|url',
];

    }
}

