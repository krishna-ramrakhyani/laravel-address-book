<?php

namespace App\Http\Requests;

use App\Models\Email;
use Illuminate\Database\Query\Builder;
// use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateContactRequest extends FormRequest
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
        $contact_id = $this->contact_id;
        return [
            'first_name' => 'required|min:4',
            'last_name' => 'required',
            'address' => 'required',
            'birthdate' => 'required',
            'emails' => 'array',
            'phones' => 'array',
            'phones.*' => 'required|max:10|min:10',
            'emails.*' => 'required|email',
            'primary_email' => ['required', 'email', Rule::in($this->emails), Rule::unique('emails', 'email_address')->where(fn (Builder $query) => $query->where('contact_id', '!=', $contact_id))],
            'primary_phone' => ['required', 'max:10', 'min:10', Rule::in($this->phones), Rule::unique('phones', 'number')->where(fn (Builder $query) => $query->where('contact_id', '!=', $contact_id))],
        ];
    }
    public function messages(): array
    {
        return [
            'emails.*.required' => 'Email Field :position is required',
            'phones.*.required' => 'Phone Field :position is required'
        ];
    }
}
