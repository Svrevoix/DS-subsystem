<?php

namespace App\Mail;

use App\Models\CORRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CORRequestCreated extends Mailable
{
    use Queueable, SerializesModels;

    public $corRequest;

    public function __construct(CORRequest $corRequest)
    {
        $this->corRequest = $corRequest;
    }

    public function build()
    {
        return $this->subject('Your Certificate of Residency Request')
                    ->view('emails.cor_request_submitted')
                    ->with([
                        'fullName' => $this->corRequest->full_name,
                        'referenceNumber' => $this->corRequest->reference_number,
                        'status' => $this->corRequest->status,
                    ]);
    }
}