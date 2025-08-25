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
        Schema::create('receptionists', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('name');
    $table->string('email')->unique();
    $table->string('phone')->nullable();
    $table->timestamps();
});
        Schema::create('receptionist_appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receptionist_id')->constrained('receptionists')->onDelete('cascade');
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->dateTime('appointment_time');
            $table->string('status')->default('pending'); // pending, confirmed, cancelled
            $table->timestamps();
        });
        Schema::create('receptionist_bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receptionist_id')->constrained('receptionists')->onDelete('cascade');
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->string('description')->nullable();
            $table->timestamps();
        });
        Schema::create('receptionist_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receptionist_id')->constrained('receptionists')->onDelete('cascade');
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->string('payment_method'); // e.g., cash, card, online
            $table->string('status')->default('pending'); // pending, completed, failed
            $table->timestamps();
        });
        Schema::create('receptionist_lab_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receptionist_id')->constrained('receptionists')->onDelete('cascade');
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->string('test_name');
            $table->string('result_file')->nullable(); // path to the uploaded file
            $table->timestamps();
        });
        Schema::create('receptionist_prescriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receptionist_id')->constrained('receptionists')->onDelete('cascade');
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->text('medications'); // JSON or text field for medications
            $table->text('instructions')->nullable(); // additional instructions for the patient
            $table->timestamps();
        });
        Schema::create('receptionist_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receptionist_id')->constrained('receptionists')->onDelete('cascade');
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->text('report_details'); // details of the report
            $table->string('report_file')->nullable(); // path to the uploaded report file
            $table->timestamps();
        });
        Schema::create('receptionist_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receptionist_id')->constrained('receptionists')->onDelete('cascade');
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->string('message'); // notification message
            $table->boolean('is_read')->default(false); // whether the notification has been read
            $table->timestamps();
        });
        Schema::create('receptionist_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receptionist_id')->constrained('receptionists')->onDelete('cascade');
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->text('message'); // message content
            $table->boolean('is_read')->default(false); // whether the message has been read
            $table->timestamps();
        });
        Schema::create('receptionist_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receptionist_id')->constrained('receptionists')->onDelete('cascade');
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->text('feedback'); // feedback content
            $table->integer('rating')->nullable(); // rating out of 5
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receptionists');
    }
};
