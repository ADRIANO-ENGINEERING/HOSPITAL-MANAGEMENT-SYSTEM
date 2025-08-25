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
       Schema::create('prescriptions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('patient_id')->constrained()->onDelete('cascade');
    $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
    $table->text('medicine');
    $table->text('instructions')->nullable();
    $table->timestamps();
});
        Schema::create('prescription_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescription_id')->constrained('prescriptions')->onDelete('cascade');
            $table->text('note'); // additional notes related to the prescription
            $table->timestamps();
        });
        Schema::create('prescription_refills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescription_id')->constrained('prescriptions')->onDelete('cascade');
            $table->integer('refill_count')->default(0); // number of refills allowed
            $table->timestamps();
        });
        Schema::create('prescription_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescription_id')->constrained('prescriptions')->onDelete('cascade');
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->text('feedback'); // feedback from the patient regarding the prescription
            $table->integer('rating')->nullable(); // rating given by the patient
            $table->timestamps();
        });
        Schema::create('prescription_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescription_id')->constrained('prescriptions')->onDelete    ('cascade');
            $table->dateTime('issued_at'); // when the prescription was issued
            $table->foreignId('issued_by')->constrained('users')->onDelete('cascade'); // who issued the prescription
            $table->string('status')->default('active'); // status of the prescription (active, expired, cancelled)
            $table->timestamps();
        });
        Schema::create('prescription_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescription_id')->constrained('prescriptions')->onDelete('cascade');
            $table->string('document_file'); // path to the uploaded document file related to the prescription
            $table->string('document_type'); // type of document (e.g., scanned prescription, lab report)
            $table->timestamps();
        });
        Schema::create('prescription_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescription_id')->constrained('prescriptions')->onDelete('cascade');
            $table->string('attachment_file'); // path to the uploaded attachment file
            $table->string('attachment_type'); // type of attachment (e.g., image, PDF)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};
