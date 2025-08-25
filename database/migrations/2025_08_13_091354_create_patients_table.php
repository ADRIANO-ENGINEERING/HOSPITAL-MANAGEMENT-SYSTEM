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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone');
            $table->date('dob')->nullable();
            $table->string('gender');
            $table->string('address')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop child tables first
        Schema::dropIfExists('patient_reports');
        Schema::dropIfExists('patient_prescriptions');
        Schema::dropIfExists('patient_lab_tests');
        Schema::dropIfExists('patient_payments');
        Schema::dropIfExists('patient_bills');
        Schema::dropIfExists('patient_appointments');
        Schema::dropIfExists('patient_medical_records');
        Schema::dropIfExists('patients');
    }
};
