<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateContactRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => 'required|min:4',
            'last_name' => 'required',
            'address' => 'required',
            'birthdate' => 'required',
            'emails' => 'array',
            'phones' => 'array',
            'phones.*' => 'required|max:10|min:10',
            'emails.*' => 'required|email',
            'primary_email' => ['required', 'email', Rule::in($this->emails)],
        ];
    }
    public function messages(): array
    {
        return [
            'emails.*.required' => 'Email :position is required',
        ];
    }
}
