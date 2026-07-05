<?php

namespace App\Mail;

use App\Models\BookletEntry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentRequested extends Mailable
{
    use Queueable, SerializesModels;

    public BookletEntry $bookletEntry;

    public function __construct(BookletEntry $bookletEntry)
    {
        $this->bookletEntry = $bookletEntry;
    }

    public function build()
    {
        return $this->subject('Payment Request — ' . $this->bookletEntry->university->name . ' (' . $this->bookletEntry->session . ')')
            ->view('emails.payment-requested');
    }
}