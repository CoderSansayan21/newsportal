<?php

namespace App\Http\Requests;

use App\Rules\Recaptcha;
use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'website' => ['nullable', 'string', 'max:100'],
            'recaptcha_token' => [new Recaptcha],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(collect(['name', 'email', 'subject', 'message', 'website'])->mapWithKeys(fn (string $key) => [$key => is_string($this->input($key)) ? trim($this->input($key)) : $this->input($key)])->all());
    }
}
