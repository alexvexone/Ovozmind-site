<?php

namespace App\Support;

use ReCaptcha\RequestMethod;
use ReCaptcha\RequestParameters;

class RecaptchaSiteVerify implements RequestMethod
{
    public function __construct(private readonly RequestMethod $transport) {}

    public function submit(RequestParameters $params): string
    {
        $response = $this->transport->submit($params);
        $data = json_decode($response, true, 16);

        // Google can return success with a quota error. Require an actual verification.
        if (($data['success'] ?? false) === true && ! empty($data['error-codes'])) {
            $data['success'] = false;

            return json_encode($data, JSON_THROW_ON_ERROR);
        }

        return $response;
    }
}
