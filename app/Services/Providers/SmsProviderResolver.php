<?php

namespace App\Services\Providers;

use App\Contracts\MessageProviderInterface;
use App\Models\Setting;

class SmsProviderResolver
{
    public static function resolve(): MessageProviderInterface
    {
        return match (Setting::getValue('sms_driver', 'twilio')) {
            'fast2sms' => app(Fast2SmsProvider::class),
            'twilio' => app(TwilioSmsProvider::class),
            default => throw new \RuntimeException('Unknown SMS provider.'),
        };
    }
}
