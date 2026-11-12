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
        Schema::create('rooms', function (Blueprint $table) {
             $table->id();
            // Room label shown to tenants, for example "R-101"
            $table->string('room_number')->unique();
            // single, double or shared
            $table->string('type');
            // How many tenants the room can hold
             $table->unsignedTinyInteger('capacity');
            // Monthly rent in pesos
            $table->decimal('monthly_rate', 10, 2);
            // available, occupied or maintenance
            $table->string('status')->default('available');
             $table->text('description')->nullable();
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
