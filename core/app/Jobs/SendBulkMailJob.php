<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendBulkMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $subject;
    protected $messageBody;

    public function __construct($user, $subject, $messageBody)
    {
        $this->user = $user;
        $this->subject = $subject;
        $this->messageBody = $messageBody;
    }

    public function handle()
    {
        Mail::send('emails.bulk_mail', [
            'user' => $this->user,
            'subject' => $this->subject,
            'messageBody' => $this->messageBody,
        ], function ($mail) {
            $mail->to($this->user->email)
                 ->subject($this->subject);
        });
    }
}
