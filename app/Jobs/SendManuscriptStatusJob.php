<?php

namespace App\Jobs;

use App\Models\Manuscript;
use App\Services\Sms\SmsGatewayInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendManuscriptStatusJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Manuscript $manuscript,
        public ?string $customMessage = null
    ) {
    }

    public function handle(SmsGatewayInterface $sms): void
    {
        $statusLabel = str($this->manuscript->status)->replace('_', ' ')->title();
        $subject = "Pustak Sansar Manuscript Update [{$this->manuscript->tracking_code}]";
        $body = "Namaste {$this->manuscript->author_name},\n\n"
            . "Your manuscript \"{$this->manuscript->title_en}\" ({$this->manuscript->tracking_code}) status is now: {$statusLabel}.\n"
            . ($this->customMessage ? "\nEditorial Note:\n{$this->customMessage}\n" : '')
            . "\nTrack anytime at " . route('manuscripts.track', ['code' => $this->manuscript->tracking_code]) . "\n\n"
            . "Warm regards,\nPustak Sansar Editorial Board";

        try {
            Mail::raw($body, function ($message) use ($subject) {
                $message->to($this->manuscript->email, $this->manuscript->author_name)
                    ->subject($subject);
            });
        } catch (\Throwable $e) {
            Log::warning('Manuscript email failed: ' . $e->getMessage());
        }

        if ($this->manuscript->phone) {
            $sms->send(
                $this->manuscript->phone,
                "Pustak Sansar Manuscript {$this->manuscript->tracking_code}: {$statusLabel}"
            );
        }
    }
}
