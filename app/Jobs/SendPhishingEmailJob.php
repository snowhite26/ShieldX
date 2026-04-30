<?php

namespace App\Jobs;

use App\Models\PhishingResult;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendPhishingEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public PhishingResult $result) {}

    public function handle(): void
    {
        $result   = $this->result->load(['campaign.emails', 'user']);
        $template = $result->campaign->emails->first();
        $user     = $result->user;

        if (!$template || !$user) {
            return;
        }

        $token      = $result->tracking_token;
        $appUrl     = config('app.url');
        $trackingPixel = "{$appUrl}/phishing/track/open/{$token}";
        $clickUrl      = "{$appUrl}/phishing/track/click/{$token}";

        $body = str_replace(
            ['{{name}}', '{{click_url}}'],
            [$user->name, $clickUrl],
            $template->body
        );

        // Append invisible tracking pixel
        $body .= "<img src=\"{$trackingPixel}\" width=\"1\" height=\"1\" style=\"display:none\" />";

        Mail::html($body, function ($message) use ($template, $user) {
            $message->to($user->email, $user->name)
                    ->subject($template->subject)
                    ->from($template->sender_email, $template->sender_name);
        });

        $result->update(['email_sent_at' => now()]);
    }
}
