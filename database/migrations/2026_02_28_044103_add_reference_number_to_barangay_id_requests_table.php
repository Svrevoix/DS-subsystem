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
    Schema::table('barangay_id_requests', function (Blueprint $table) {
        $table->string('reference_number', 20)->unique()->after('id');
    });
}

public function down(): void
{
    Schema::table('barangay_id_requests', function (Blueprint $table) {
        $table->dropColumn('reference_number');
    });
}
};
