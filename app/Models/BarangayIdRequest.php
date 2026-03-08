<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail; // <- import Mail
use App\Mail\BarangayIdRequestCreated; // <- import your Mailable

class BarangayIdRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'contact_number',
        'age',
        'gender',
        'date_of_birth',
        'civil_status',
        'email_address',
        'purok_zone',
        'street_address',
        'emergency_contact_name',
        'emergency_contact_number',
        'blood_type',
        'valid_id_file_path',
        'status',
        'reference_number',
    ];

    // Auto-generate reference number and send email
    protected static function booted()
    {
        // Generate reference number before saving
        static::creating(function ($bidRequest) {
            $bidRequest->reference_number = self::generateReferenceNumber();
        });

        // Send email after the record is created
        static::created(function ($bidRequest) {
            Mail::to($bidRequest->email_address)
                ->send(new BarangayIdRequestCreated($bidRequest));
        });
    }

    private static function generateReferenceNumber()
    {
        $prefix = 'BID';
        $year = date('Y');
        $lastId = self::max('id') ?? 0;
        $number = str_pad($lastId + 1, 5, '0', STR_PAD_LEFT);

        return "{$prefix}-{$year}-{$number}";
    }
}