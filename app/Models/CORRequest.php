<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CORRequest extends Model
{
    use HasFactory;

    protected $table = 'cor_requests';

    protected $fillable = [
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
    ];
}