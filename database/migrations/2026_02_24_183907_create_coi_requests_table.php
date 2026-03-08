<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('coi_requests', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('contact_number');
            $table->date('date_of_birth');
            $table->string('civil_status');
            $table->string('email_address')->nullable();
            $table->string('purok_zone')->nullable();
            $table->string('street_address')->nullable();
            $table->string('purpose_of_request');
            $table->string('specific_purpose')->nullable();
            $table->string('uploaded_file')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coi_requests');
    }
};