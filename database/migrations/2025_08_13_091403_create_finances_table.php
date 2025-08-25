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
        Schema::create('finances', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('name');
    $table->string('email')->unique();
    $table->string('phone')->nullable();
    $table->timestamps();
});
        Schema::create('financial_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('finance_id')->constrained('finances')->onDelete('cascade');
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->string('transaction_type'); // e.g., 'payment', 'refund'
            $table->text('description')->nullable();
            $table->timestamps();
        });
        Schema::create('financial_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('finance_id')->constrained('finances')->onDelete('cascade');
            $table->date('report_date');
            $table->text('report_data'); // JSON or text field for detailed report data
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finances');
    }
};
