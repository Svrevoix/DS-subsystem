<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\COIRequest;

class COIRequestSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public $coiRequest;

    public function __construct(COIRequest $coiRequest)
    {
        $this->coiRequest = $coiRequest;
    }

    public function build()
    {
        return $this->subject('Certificate of Indigency Request Submitted')
                    ->view('emails.coi_request_submitted')
                    ->with([
                        'fullName' => $this->coiRequest->full_name,
                        'referenceNumber' => $this->coiRequest->reference_number,
                        'status' => $this->coiRequest->status,
                    ]);
    }
}