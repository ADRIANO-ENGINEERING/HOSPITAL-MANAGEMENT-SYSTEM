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
       Schema::create('appointments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('patient_id')->constrained()->onDelete('cascade');
    $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
    $table->dateTime('appointment_date');
    $table->string('status')->default('pending');
    $table->timestamps();
});
        Schema::create('appointment_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained('appointments')->onDelete('cascade');
            $table->text('note'); // note related to the appointment
            $table->timestamps();
        });
        Schema::create('appointment_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained('appointments')->onDelete('cascade');
            $table->dateTime('reminder_time'); // time when the reminder should be sent
            $table->string('status')->default('pending'); // pending, sent, failed
            $table->timestamps();
        });
        Schema::create('appointment_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained('appointments')->onDelete('cascade');
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->text('feedback'); // feedback from the patient
            $table->integer('rating')->nullable(); // rating given by the patient
            $table->timestamps();
        });
        Schema::create('appointment_cancellations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained('appointments')->onDelete('cascade');
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->text('reason')->nullable(); // reason for cancellation
            $table->timestamps();
        });
        Schema::create('appointment_reschedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained('appointments')->onDelete('cascade');
            $table->dateTime('new_appointment_date'); // new date for the appointment
            $table->foreignId('rescheduled_by')->constrained('users')->onDelete('cascade'); // who rescheduled the appointment
            $table->string('status')->default('pending'); // pending, confirmed, cancelled
            $table->timestamps();
        });
        Schema::create('appointment_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained('appointments')->onDelete('cascade');
            $table->string('document_type'); // e.g., prescription, lab report
            $table->string('file_path'); // path to the uploaded document
            $table->timestamps();
        });
        Schema::create('appointment_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained('appointments')->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->string('payment_method'); // e.g., cash, card, online
            $table->string('status')->default('pending'); // pending, completed, failed
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
