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
    {Schema::create('rooms', function (Blueprint $table) {
    $table->id();
    $table->string('room_number');
    $table->string('type');
    $table->boolean('is_available')->default(true);
    $table->timestamps();
});
        Schema::create('room_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->dateTime('assigned_at');
            $table->dateTime('discharged_at')->nullable(); // null if still assigned
            $table->timestamps();
        });
        Schema::create('room_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            $table->string('service_name');
            $table->decimal('cost', 10, 2);
            $table->timestamps();
        });
        Schema::create('room_maintenance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            $table->string('maintenance_type'); // e.g., 'cleaning', 'repair'
            $table->text('description')->nullable();
            $table->dateTime('maintenance_date');
            $table->string('status')->default('pending'); // e.g., 'pending', 'completed', 'cancelled'
            $table->timestamps();
        });
        Schema::create('room_equipment', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            $table->string('equipment_name');
            $table->string('equipment_type'); // e.g., 'bed', 'monitor', 'ventilator'
            $table->boolean('is_functional')->default(true); // whether the equipment is functional
            $table->timestamps();
        });
        Schema::create('room_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            $table->text('note'); // additional notes about the room
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
