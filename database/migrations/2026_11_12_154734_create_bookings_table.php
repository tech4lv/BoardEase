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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
 // The tenant (client) who made the booking. Deleting the user deletes their bookings.
 $table->foreignId('user_id')->constrained()->cascadeOnDelete();
 // The room being booked. A room that still has bookings cannot be deleted.
 $table->foreignId('room_id')->constrained()->restrictOnDelete();
 // The date the tenant plans to move in
 $table->date('move_in_date');
 // Message from the tenant, for example "I will arrive in the evening"
 $table->text('notes');
 // pending, approved, rejected or cancelled
 $table->string('status')->default('pending');
 $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
