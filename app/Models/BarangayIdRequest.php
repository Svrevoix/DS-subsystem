<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangayIdRequest extends Model
{
    // This allows Laravel to fill these columns in the DB
    protected $fillable = [
        'full_name',
        'contact_number',
        'date_of_birth',
        'civil_status',
        'email_address',
        'purok_zone',
        'street_address',
        'emergency_contact_name',
        'emergency_contact_number',
        'blood_type',
        'valid_id_path',
        'status',
    ];
}