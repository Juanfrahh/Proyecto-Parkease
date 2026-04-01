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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('parking_id')->constrained()->onDelete('cascade');
            $table->foreignId('parking_spot_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('type', ['punctual', 'recurring']);
            $table->date('date')->nullable();
            $table->json('days')->nullable();
            $table->time('start_time');
            $table->time('end_time');
            $table->decimal('total_price', 8, 2)->default(0);
            $table->enum('status', ['pending', 'active', 'cancelled', 'completed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
