<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;
use ReCaptcha\ReCaptcha;
use ReCaptcha\RequestMethod;

class ContactRecaptcha
{
    public const ACTION = 'contact_submit';

    public function __construct(private readonly RequestMethod $transport) {}

    public function passes(string $token, string $hostname): bool
    {
        $secret = config('services.recaptcha.secret_key');
        $minScore = filter_var(config('services.recaptcha.min_score'), FILTER_VALIDATE_FLOAT, [
            'options' => ['min_range' => 0, 'max_range' => 1],
        ]);

        if (blank($secret) || $minScore === false) {
            Log::warning('Contact reCAPTCHA configuration is incomplete or invalid.');

            return false;
        }

        $result = (new ReCaptcha($secret, $this->transport))
            ->setExpectedHostname($hostname)
            ->setExpectedAction(self::ACTION)
            ->setScoreThreshold($minScore)
            ->setChallengeTimeout(120)
            ->verify($token);

        return $result->isSuccess();
    }
}
