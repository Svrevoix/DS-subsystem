<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cor_requests', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('contact_number');
            $table->date('date_of_birth');
            $table->string('gender')->nullable(); // added gender
            $table->string('civil_status');
            $table->string('email_address')->nullable();
            $table->string('purok_zone');
            $table->string('street_address');
            $table->string('purpose_of_request');
            $table->integer('years_of_residency');
            $table->string('uploaded_file')->nullable(); // store filename
            $table->string('status')->default('pending'); // added status
            $table->string('reference_number')->unique(); // unique reference
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cor_requests');
    }
};