<?php
namespace App\Jobs;

use App\Models\GoogleNotificationToken;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Kreait\Firebase\Exception\Messaging\NotFound;

class SendPushNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $message;
    public $tokens;

    public function __construct($message, array $tokens)
    {
        $this->message = $message;
        $this->tokens  = $tokens;
    }

    public function handle()
    {
        if (empty($this->tokens)) {
            return;
        }

        $messaging = app('firebase.messaging');

        $result = $messaging->sendMulticast($this->message, $this->tokens);

        \Log::info('Firebase send result1', [
            'success_count' => $result->successes()->count(),
            'failure_count' => $result->failures()->count(),
        ]);

        $invalidTokens = [];

        foreach ($result->failures() as $failure) {
            $error  = $failure->error();
            $target = $failure->target()?->value();

            \Log::error('Firebase send failure', [
                'target' => $target,
                'error'  => $error->getMessage(),
            ]);

            // Delete ONLY permanently invalid tokens
            if (
                $target &&
                (
                    $error instanceof NotFound ||
                    str_contains($error->getMessage(), 'registration-token-not-registered') ||
                    str_contains($error->getMessage(), 'invalid-registration-token')
                )
            ) {
                $invalidTokens[] = $target;
            }
        }

        if (! empty($invalidTokens)) {
            GoogleNotificationToken::whereIn('token', $invalidTokens)->delete();
        }
    }
}
