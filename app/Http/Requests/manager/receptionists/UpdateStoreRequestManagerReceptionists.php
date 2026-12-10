<?php

namespace App\Http\Requests\manager\receptionists;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UpdateStoreRequestManagerReceptionists extends FormRequest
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
            "email" => [Rule::unique('users', 'email')->ignore($this->reception), "required"],
            "avater_image" => ["nullable", "image", "mimes:jpg,jpeg"],
            "password" => ["nullable", "min:6"],
        ];
    }
}
