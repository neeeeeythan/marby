<?php

namespace App\Http\Requests;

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
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:50', 'regex:/^[0-9+()\-\s.]*$/'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            // Honeypot: real visitors never see or fill this.
            'website' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number.',
            'message.min' => 'Please tell us a little more (at least 10 characters).',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(collect($this->only(['name', 'email', 'phone', 'subject']))
            ->map(fn ($v) => is_string($v) ? trim($v) : $v)
            ->all());
    }

    /** After validation errors, land back on the form instead of the top of the page. */
    protected function getRedirectUrl(): string
    {
        return route('contact').'#contact-form';
    }

    public function isSpam(): bool
    {
        return filled($this->input('website'));
    }
}
