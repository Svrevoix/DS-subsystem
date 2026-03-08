<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail; // <- import Mail
use App\Mail\COIRequestCreated;     // <- import your Mailable class

class COIRequest extends Model
{
    use HasFactory;

    // Explicit table name
    protected $table = 'coi_requests';

    protected $fillable = [
        'reference_number', // auto-generated
        'full_name',
        'contact_number',
        'date_of_birth',
        'civil_status',
        'email_address',
        'purok_zone',
        'street_address',
        'purpose_of_request',
        'specific_purpose',
        'uploaded_file',
        'status',
    ];

    // Booted method for model events
    protected static function booted()
    {
        // Auto-generate reference number before saving
        static::creating(function ($coiRequest) {
            $coiRequest->reference_number = self::generateReferenceNumber();
            $coiRequest->status = 'pending'; // default status
        });

        // Send email after the record is created
        static::created(function ($coiRequest) {
            if ($coiRequest->email_address) {
                Mail::to($coiRequest->email_address)
                    ->send(new COIRequestCreated($coiRequest));
            }
        });
    }

    // Generate unique reference number
    private static function generateReferenceNumber()
    {
        $prefix = 'COI';
        $year = date('Y');
        $lastId = self::max('id') ?? 0;
        $number = str_pad($lastId + 1, 5, '0', STR_PAD_LEFT);

        return "{$prefix}-{$year}-{$number}";
    }
}