<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;

class PostStoreRequest extends FormRequest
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
            "name" => ["min:3", "required"],
            "national_id" => ["unique:users", "required", "min:7"],
            "email" => ["unique:users", "required"],
            "avater_image" => ["nullable", "image", "mimes:jpg,jpeg"],
            "password" => ["min:6", "required"],
        ];
    }
}
