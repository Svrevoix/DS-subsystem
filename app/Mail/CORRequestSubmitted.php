<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\COIRequest;
use App\Models\CORRequest;

class CORRequestSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public $corRequest;

    public function __construct(CORRequest $corRequest)
    {
        $this->corRequest = $corRequest;
    }

    public function build()
    {
        return $this->subject('Certificate of Residency Request Submitted')
                    ->view('emails.cor_request_submitted')
                    ->with([
                        'fullName' => $this->corRequest->full_name,
                        'referenceNumber' => $this->corRequest->reference_number,
                        'status' => $this->corRequest->status,
                    ]);
    }
}