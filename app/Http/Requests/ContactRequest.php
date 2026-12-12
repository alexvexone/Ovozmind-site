<?php

namespace App\Http\Requests;

use App\Support\ContactRecaptcha;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ContactRequest extends FormRequest
{
    private const PHONE_PATTERN = '/\A\+(?:998[0-9]{9}|(?!998)[1-9][0-9]{6,14})\z/';

    public function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:120',
            'company' => 'required|string|max:180',
            'email' => 'bail|required_without:phone|nullable|string|max:254|email',
            'phone' => ['bail', 'nullable', 'string', 'max:40', 'regex:'.self::PHONE_PATTERN],
            'message' => 'nullable|string|max:3000',
            'scenario' => 'nullable|string|max:120',
            'utm_source' => 'nullable|string|max:100',
            'utm_medium' => 'nullable|string|max:100',
            'utm_campaign' => 'nullable|string|max:100',
            'consent' => 'accepted',
        ];

        if (config('services.recaptcha.enabled')) {
            $rules['recaptcha_token'] = 'required|string|max:4096';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required' => __('Укажите имя.'),
            'company.required' => __('Укажите компанию.'),
            'email.required_without' => __('Укажите хотя бы один способ связи: email или телефон.'),
            'email.email' => __('Проверьте адрес электронной почты.'),
            'phone.regex' => __('Введите номер с кодом страны, например +998 99 123 45 67.'),
            'consent.accepted' => __('Подтвердите согласие на обработку данных.'),
            'recaptcha_token' => __('Не удалось пройти проверку reCAPTCHA. Попробуйте отправить заявку ещё раз.'),
            'max' => __('Максимальная длина — :max символов.'),
            'string' => __('Проверьте формат введённых данных.'),
        ];
    }

    public function after(ContactRecaptcha $recaptcha): array
    {
        if (! config('services.recaptcha.enabled')) {
            return [];
        }

        return [
            function (Validator $validator) use ($recaptcha): void {
                if ($validator->errors()->isEmpty() && ! $recaptcha->passes($this->input('recaptcha_token'), $this->getHost())) {
                    $validator->errors()->add('recaptcha_token', __('Не удалось пройти проверку reCAPTCHA. Попробуйте отправить заявку ещё раз.'));
                }
            },
        ];
    }

    protected function prepareForValidation(): void
    {
        $phone = $this->input('phone');

        if (! is_string($phone) || mb_strlen($phone) > 40
            || ! preg_match('/\A\+?\p{Zs}*(?:(?:[0-9]|\([0-9]+\))[\p{Zs}\p{Pd}.]*)+\z/u', $phone)) {
            return;
        }

        $compact = preg_replace('/[\p{Zs}\p{Pd}().]/u', '', $phone);
        $normalized = match (true) {
            str_starts_with($compact, '00') => '+'.substr($compact, 2),
            preg_match('/\A[1-9][0-9]{8}\z/', $compact) === 1 => '+998'.$compact,
            preg_match('/\A998[0-9]{9}\z/', $compact) === 1 => '+'.$compact,
            default => $compact,
        };

        if (preg_match(self::PHONE_PATTERN, $normalized) === 1) {
            $this->merge(['phone' => $normalized]);
        }
    }

    protected function getRedirectUrl(): string
    {
        return route('landing', ['locale' => $this->route('locale')]).'#contact';
    }
}
