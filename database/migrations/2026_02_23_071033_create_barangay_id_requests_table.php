<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('barangay_id_requests', function (Illuminate\Database\Schema\Blueprint $table) {
        $table->id();
        
        // Personal Information
        $table->string('full_name');
        $table->string('contact_number');
        $table->date('date_of_birth');
        $table->enum('civil_status', ['Single', 'Married', 'Widowed', 'Separated'])->default('Single');
        $table->string('email_address')->nullable();
        
        // Address Information
        $table->string('purok_zone'); // e.g., "Purok/Zone 1"
        $table->text('street_address');
        
        // Emergency Contact
        $table->string('emergency_contact_name')->nullable();
        $table->string('emergency_contact_number')->nullable();
        
        // ID Details & Document
        $table->string('blood_type', 5); // e.g., "AB+"
        $table->string('valid_id_path')->nullable(); // Stores the path to the uploaded file
        
        // Tracking
        $table->string('status')->default('pending'); // pending, approved, rejected, ready_for_pickup
        $table->timestamps();
    });
}};
