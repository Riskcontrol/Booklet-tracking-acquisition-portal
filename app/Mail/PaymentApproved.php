<?php

namespace App\Mail;

use App\Models\BookletEntry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentApproved extends Mailable
{
    use Queueable, SerializesModels;

    public BookletEntry $bookletEntry;
    public string $action;

    public function __construct(BookletEntry $bookletEntry, string $action = 'approved')
    {
        $this->bookletEntry = $bookletEntry;
        $this->action = $action;
    }

    public function build()
    {
        $subject = match($this->action) {
            'approved' => 'Payment Approved — ' . $this->bookletEntry->university->name,
            'reverted' => 'Payment Reverted — ' . $this->bookletEntry->university->name,
            default    => 'Payment Update — ' . $this->bookletEntry->university->name,
        };

        return $this->subject($subject)
            ->view('emails.payment-approved');
    }
}