<?php

namespace App\Services\SMS;

use App\Interfaces\SmsGatewayInterface;
use App\Services\SMS\RevesMsGatewayService;
use Illuminate\Support\Facades\App;

class SmsService
{
    protected SmsGatewayInterface $gateway;

    public function __construct()
    {
        $default = config('sms.default', 'revesms');
        $this->gateway = match ($default) {
            'revesms'  => App::make(RevesMsGatewayService::class),
            default    => App::make(RevesMsGatewayService::class),
        };
    }

    public function send($to, string $message): bool
    {
        return $this->gateway->send($to, $message);
    }
}
