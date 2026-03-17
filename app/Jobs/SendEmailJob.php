<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
    public function __construct(
        public ?string $email,
        public string $subject,
        public string $body
    ) {
    }

    public function handle()
    {
        if (!$this->email) {
            return;
        }
        Mail::raw($this->body, function ($message) {
            $message->to($this->email)
                ->subject($this->subject);
        });
    }

    public function failed(\Throwable $exception)
    {
        \Log::error("Send mail failed: " . $exception->getMessage());
    }
}
