<?php

namespace App\Services\SMS;

use App\Interfaces\SmsGatewayInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RevesMsGatewayService implements SmsGatewayInterface
{
    protected string $apiUrl;
    protected string $apiKey;
    protected string $secretKey;
    protected string $senderId;

    public function __construct()
    {
        $this->apiUrl    = config('sms.revesms.url', 'https://smpp.revesms.com:7790/sendtext');
        $this->apiKey    = config('sms.revesms.api_key');
        $this->secretKey = config('sms.revesms.secret_key');
        $this->senderId  = config('sms.revesms.sender_id');
    }

    public function send($to, string $message): bool
    {
        // RevesMS sendtext endpoint expects one number per call for a single
        // caller/message combo. For multiple recipients with the same
        // message, join them with a comma (per their "Multi Contact with
        // same content" example).
        $recipients = is_array($to) ? implode(',', $to) : $to;

        try {
            $response = Http::get($this->apiUrl, [
                'apikey'         => $this->apiKey,
                'secretkey'      => $this->secretKey,
                'callerID'       => $this->senderId,
                'toUser'         => $recipients,
                'messageContent' => $message,
            ]);

            if ($response->successful()) {
                return true;
            }

            Log::error('RevesMS SMS failed', [
                'to'          => $to,
                'status_code' => $response->status(),
                'body'        => $response->body(),
            ]);

            return false;

        } catch (\Throwable $e) {
            Log::error('RevesMS send exception', ['error' => $e->getMessage()]);
            return false;
        }
    }
}