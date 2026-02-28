<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class COIRequest extends Model
{
    use HasFactory;

    protected $table = 'coi_requests';

    protected $fillable = [
        'full_name',        // ✅ add this
        'contact_number',
        'date_of_birth',
        'civil_status',
        'email_address',
        'purok_zone',
        'street_address',
        'purpose_of_request',
        'specific_purpose',
        'valid_id_file_path',    // store uploaded file path
    ];
}