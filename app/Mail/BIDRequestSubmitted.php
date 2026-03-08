<?php

namespace App\Mail;

use App\Models\BarangayIdRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BIDRequestSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public $bidRequest;

    public function __construct(BarangayIdRequest $bidRequest)
    {
        $this->bidRequest = $bidRequest;
    }

    public function build()
    {
        return $this->subject('Barangay ID Request Submitted')
                    ->view('emailAddress');
    }
}