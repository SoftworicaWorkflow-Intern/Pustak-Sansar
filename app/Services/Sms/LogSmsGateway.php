<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Log;

class LogSmsGateway implements SmsGatewayInterface
{
    public function send(string $phone, string $message): bool
    {
        Log::info('[SMS Hook] Nepal SMS dispatched', [
            'phone' => $phone,
            'message' => $message,
        ]);

        return true;
    }
}
