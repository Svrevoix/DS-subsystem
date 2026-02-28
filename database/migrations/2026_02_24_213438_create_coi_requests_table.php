<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class COIRequest extends Model
{
    use HasFactory;

    protected $table = 'coi_requests'; // Explicit table name

    protected $fillable = [
        'full_name',
        'contact_number',
        'date_of_birth',
        'civil_status',
        'email_address',
        'purok_zone',
        'street_address',
        'purpose_of_request',
        'specific_purpose',
        'uploaded_file', // store the file name/path
    ];
}