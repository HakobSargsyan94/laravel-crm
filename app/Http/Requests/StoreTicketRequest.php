<?php

namespace App\Http\Requests;

use App\Services\TicketRateLimitService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreTicketRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^\+[1-9]\d{1,14}$/'],
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:5000'],
            'attachments' => ['sometimes', 'array'],
            'attachments.*' => ['file', 'max:10240'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $email = (string) $this->input('email');
            $phone = (string) $this->input('phone');

            if ($email === '' || $phone === '') {
                return;
            }

            $rateLimiter = app(TicketRateLimitService::class);

            if ($rateLimiter->reachedLimit($email, $phone)) {
                $validator->errors()->add('email', 'Only one ticket per day is allowed for this email or phone.');
            }
        });
    }
}
