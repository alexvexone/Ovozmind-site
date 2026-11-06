<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class StoreContactLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $fields = ['name', 'company', 'email', 'phone', 'position', 'company_type', 'message', 'scenario', 'utm_source', 'utm_medium', 'utm_campaign'];
        foreach ($fields as $field) {
            if (is_string($this->input($field))) {
                $this->merge([$field => trim($this->input($field)) ?: null]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'company' => ['required', 'string', 'max:180'],
            'email' => ['nullable', 'required_without:phone', 'email:rfc', 'max:254'],
            'phone' => ['nullable', 'required_without:email', 'string', 'max:40', 'regex:/^\+?[\d\s().-]{7,40}$/', function ($attribute, $value, $fail) {
                $length = strlen(preg_replace('/\D/', '', $value));
                if ($length < 7 || $length > 15) {
                    $fail('Укажите телефон, содержащий от 7 до 15 цифр.');
                }
            }],
            'position' => ['nullable', 'string', 'max:120'],
            'company_type' => ['nullable', 'string', 'max:120'],
            'operators_count' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'message' => ['nullable', 'string', 'max:3000'],
            'scenario' => ['nullable', 'string', 'max:120'],
            'consent' => ['required', 'accepted'],
            'website' => ['nullable', 'string', 'max:0'],
            'locale' => ['required', Rule::in(array_keys(config('marketing.locales')))],
            'source_page' => ['required', Rule::in(['/ru', '/uz', '/en'])],
            'utm_source' => ['nullable', 'string', 'max:100'],
            'utm_medium' => ['nullable', 'string', 'max:100'],
            'utm_campaign' => ['nullable', 'string', 'max:100'],
            'submission_token' => ['required', 'string', 'max:2048', function ($attribute, $value, $fail) {
                try {
                    $token = json_decode(Crypt::decryptString($value), true, flags: JSON_THROW_ON_ERROR);
                    if (! isset($token['id'], $token['session'], $token['issued_at'])
                        || ! Str::isUuid($token['id'])
                        || ! hash_equals(hash('sha256', $this->session()->token()), $token['session'])
                        || $token['issued_at'] < now()->subHours(4)->timestamp
                        || $token['issued_at'] > now()->timestamp) {
                        $fail('Обновите страницу и отправьте заявку еще раз.');
                    }
                } catch (Throwable) {
                    $fail('Обновите страницу и отправьте заявку еще раз.');
                }
            }],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Заполните поле «:attribute».',
            'string' => 'Поле «:attribute» должно содержать текст.',
            'max' => 'Поле «:attribute» превышает допустимую длину (:max).',
            'integer' => 'Укажите целое число.', 'min' => 'Укажите значение не меньше :min.',
            'email.email' => 'Укажите корректный email.',
            'email.required_without' => 'Укажите email или телефон для обратной связи.',
            'phone.required_without' => 'Укажите телефон или email для обратной связи.',
            'phone.regex' => 'Укажите корректный номер телефона.',
            'consent.required' => 'Необходимо согласие на обработку персональных данных.',
            'consent.accepted' => 'Необходимо согласие на обработку персональных данных.',
            'website.max' => 'Не удалось отправить форму. Обновите страницу.',
            'in' => 'Недопустимое значение поля «:attribute».',
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'Имя', 'company' => 'Компания', 'email' => 'Email', 'phone' => 'Телефон', 'message' => 'Комментарий', 'submission_token' => 'Форма'];
    }
}
