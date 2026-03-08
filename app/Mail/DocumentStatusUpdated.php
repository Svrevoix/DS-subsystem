<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DocumentStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public $full_name;
    public $reference_number;
    public $status;
    public $documentType;

    /**
     * Create a new message instance.
     */
    public function __construct($full_name, $reference_number, $status, $documentType)
    {
        $this->full_name = $full_name;
        $this->reference_number = $reference_number;
        $this->status = $status;
        $this->documentType = $documentType;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Your Document Status Has Been Updated')
                    ->view('emails.document_status_updated')
                    ->with([
                        'full_name' => $this->full_name,
                        'reference_number' => $this->reference_number,
                        'status' => $this->status,
                        'documentType' => $this->documentType,
                    ]);
    }
}