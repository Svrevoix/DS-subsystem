<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail; // if you want email
use App\Mail\CORRequestSubmitted; // if you want email
class CORRequest extends Model
{
    use HasFactory;

    protected $table = 'cor_requests';

    protected $fillable = [
        'age',
        'gender',
        'reference_number', // auto-generated
        'full_name',
        'contact_number',
        'date_of_birth',
        'civil_status',
        'email_address',
        'purok_zone',
        'street_address',
        'purpose_of_request',
        'years_of_residency',
        'uploaded_file',
        'status', // optional: if you want to track pending/approved
    ];

    protected static function booted()
    {
        // Auto-generate reference number and set default status
        static::creating(function ($corRequest) {
            $corRequest->reference_number = self::generateReferenceNumber();
            $corRequest->status = 'pending'; // default, optional
        });

        // Send email after creation (optional)
        static::created(function ($corRequest) {
            if ($corRequest->email_address) {
                Mail::to($corRequest->email_address)
                    ->send(new CORRequestSubmitted($corRequest));
            }
        });
    }

    // Generate unique reference number like COIRequest
    private static function generateReferenceNumber()
    {
        $prefix = 'COR';
        $year = date('Y');
        $lastId = self::max('id') ?? 0;
        $number = str_pad($lastId + 1, 5, '0', STR_PAD_LEFT);

        return "{$prefix}-{$year}-{$number}";
    }
}