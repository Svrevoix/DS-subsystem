<?php

namespace App\Mail;

use App\Models\COIRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class COIRequestCreated extends Mailable
{
    use Queueable, SerializesModels;

    public $coiRequest;

    public function __construct(COIRequest $coiRequest)
    {
        $this->coiRequest = $coiRequest;
    }

    public function build()
    {
        return $this->subject('Your Certificate of Indigency Request')
                    ->view('emails.coi_request_submitted')
                    ->with([
                        'fullName' => $this->coiRequest->full_name,
                        'referenceNumber' => $this->coiRequest->reference_number,
                        'status' => $this->coiRequest->status,
                    ]);
    }
}