<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRecetpinRequest extends FormRequest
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
            "national_id" => [Rule::unique('users', 'national_id')->ignore($this->reception), "required", "min:7"],
            "email" => [Rule::unique('users', 'email')->ignore($this->reception), "required"],
            "avater_image" => ["nullable", "image", "mimes:jpg,jpeg"],
            "password" => ["nullable", "min:6"],
        ];
    }
}
