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
        Schema::create('invoices', function (Blueprint $table) {
    $table->id();
    $table->foreignId('patient_id')->constrained()->onDelete('cascade');
    $table->decimal('amount', 10, 2);
    $table->string('status')->default('unpaid');
    $table->timestamps();
});
        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->string('description');
            $table->decimal('amount', 10, 2);
            $table->timestamps();
        });
        Schema::create('invoice_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->dateTime('payment_date');
            $table->string('payment_method'); // e.g., 'credit_card', 'cash'
            $table->timestamps();
        });
        Schema::create('invoice_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->string('status'); // e.g., 'created', 'paid', 'cancelled'
            $table->text('notes')->nullable(); // additional notes about the invoice
            $table->timestamps();
        });
        Schema::create('invoice_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->dateTime('reminder_date'); // when the reminder should be sent
            $table->string('status')->default('pending'); // pending, sent, failed
            $table->timestamps();
        });
        Schema::create('invoice_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->string('document_type'); // e.g., 'receipt', 'invoice_pdf'
            $table->string('file_path'); // path to the uploaded file
            $table->timestamps();
        });
        Schema::create('invoice_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->string('attachment_file'); // path to the uploaded attachment file
            $table->string('attachment_type'); // type of attachment (e.g., 'supporting_document', 'additional_info')
            $table->timestamps();
        });
        Schema::create('invoice_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->text('feedback'); // feedback from the patient regarding the invoice
            $table->integer('rating')->nullable(); // rating given by the patient
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
