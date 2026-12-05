<?php

namespace App\Jobs;

use App\Services\SMS\SmsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendSmsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        private readonly string $phone,
        private readonly string $message,
    ) {}

    public function handle(): void
    {
        $sms = new SmsService();

        if (!$sms->send($this->phone, $this->message)) {
            Log::warning("Failed to send SMS to {$this->phone}");
            throw new \Exception("Failed to send OTP SMS");
        }
    }
}