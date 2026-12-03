<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PasswordResetCode extends Notification implements ShouldBeEncrypted, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 30;

    public function __construct(public string $code)
    {
        $this->afterCommit();
    }

    public function shouldSend(object $notifiable, string $channel): bool
    {
        $record = DB::table('password_reset_tokens')->where('email', $notifiable->email)->first();

        return $record
            && $record->created_at
            && Carbon::parse($record->created_at)->addMinutes(10)->isFuture()
            && str_starts_with($record->token, 'code:')
            && Hash::check($this->code, substr($record->token, 5));
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Kode Reset Password')
            ->greeting('Halo '.$notifiable->name.',')
            ->line('Kode reset password Anda: '.$this->code)
            ->line('Kode berlaku selama 10 menit dan hanya dapat digunakan sekali.')
            ->line('Abaikan email ini jika Anda tidak meminta reset password.');
    }
}
