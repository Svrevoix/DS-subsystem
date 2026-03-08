<?php

namespace App\Mail;

use App\Models\BarangayIdRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BarangayIdRequestCreated extends Mailable
{
    use Queueable, SerializesModels;

    public $bidRequest;

    public function __construct(BarangayIdRequest $bidRequest)
    {
        $this->bidRequest = $bidRequest;
    }

    public function build()
    {
        return $this->subject('Your Barangay ID Request')
                    ->view('emails.bid_request_submitted')
                    ->with([
                        'fullName' => $this->bidRequest->full_name,
                        'referenceNumber' => $this->bidRequest->reference_number,
                        'status' => $this->bidRequest->status,
                    ]);
    }
}