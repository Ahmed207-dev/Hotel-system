<?php

namespace App\Http\Requests\manager;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;

class PostStoreRequestManager extends FormRequest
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
            "country" => "required",
            "gender" => "required",
            "email" => ["unique:users", "required"],
            "avater_image" => ["required", "image", "mimes:jpg,jpeg"],
            "password" => ["min:6", "required"],
            'number' => ['required', 'string', 'regex:/^([0-9\s\-\+\(\)]*)$/', 'min:10', 'max:15', 'unique:users'],
        ];
    }
}
