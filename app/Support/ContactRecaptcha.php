<?php

namespace App\Support;

use Google\ApiCore\ApiException;
use Google\ApiCore\ValidationException;
use Google\Cloud\RecaptchaEnterprise\V1\Assessment;
use Google\Cloud\RecaptchaEnterprise\V1\Client\RecaptchaEnterpriseServiceClient;
use Google\Cloud\RecaptchaEnterprise\V1\CreateAssessmentRequest;
use Google\Cloud\RecaptchaEnterprise\V1\Event;
use Illuminate\Support\Facades\Log;

class ContactRecaptcha
{
    public const ACTION = 'contact_submit';

    public function passes(string $token, string $hostname): bool
    {
        $siteKey = config('services.recaptcha.site_key');
        $project = config('services.recaptcha.project_id');
        $apiKey = config('services.recaptcha.api_key');
        $minScore = filter_var(config('services.recaptcha.min_score'), FILTER_VALIDATE_FLOAT, [
            'options' => ['min_range' => 0, 'max_range' => 1],
        ]);
        if (blank($siteKey) || blank($project) || blank($apiKey) || $minScore === false) {
            Log::warning('Contact reCAPTCHA configuration is incomplete or invalid.');

            return false;
        }

        $event = (new Event)
            ->setToken($token)
            ->setSiteKey($siteKey)
            ->setExpectedAction(self::ACTION);
        try {
            $request = (new CreateAssessmentRequest)
                ->setParent(RecaptchaEnterpriseServiceClient::projectName($project))
                ->setAssessment((new Assessment)->setEvent($event));
            $assessment = app(RecaptchaEnterpriseServiceClient::class)->createAssessment($request, [
                'timeoutMillis' => 5000,
                'transportOptions' => ['restOptions' => ['connect_timeout' => 2, 'allow_redirects' => false]],
            ]);
        } catch (ApiException|ValidationException $exception) {
            Log::warning('Contact reCAPTCHA assessment request failed.', ['code' => $exception->getCode()]);

            return false;
        }

        $properties = $assessment->getTokenProperties();
        $score = $assessment->getRiskAnalysis()?->getScore();

        return $properties?->getValid() === true
            && $properties->getHostname() === $hostname
            && $properties->getAction() === self::ACTION
            && $score !== null
            && round($score, 7) >= $minScore && $score <= 1;
    }
}
