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
 Schema::create('payments', function (Blueprint $table) {
 $table->id();
 // Deleting a booking also deletes its payments
 $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
 $table->decimal('amount', 10, 2);
 // cash, gcash or bank_transfer
 $table->string('method');
 // GCash / bank reference number (empty for cash)
 $table->string('reference_number')->nullable();
 $table->date('paid_on');
 // pending (submitted by the tenant), verified or rejected (by the admin)
 $table->string('status')->default('pending');
 $table->timestamps();
 });
 }
 /**
 * Reverse the migrations.
 */
 public function down(): void
 {
 Schema::dropIfExists('payments');
 }
};