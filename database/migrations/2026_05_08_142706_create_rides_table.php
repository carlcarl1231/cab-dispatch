<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::create('rides', function (Blueprint $table) {
        $table->id();
        $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('driver_id')->nullable()->constrained('drivers')->onDelete('set null');
        $table->string('pickup_address');
        $table->string('dropoff_address');
        $table->decimal('pickup_lat', 10, 7);
        $table->decimal('pickup_lng', 10, 7);
        $table->decimal('dropoff_lat', 10, 7)->nullable();
        $table->decimal('dropoff_lng', 10, 7)->nullable();
        $table->decimal('distance_km', 8, 2)->nullable();
        $table->decimal('fare', 10, 2)->nullable();
        $table->enum('status', ['pending', 'accepted', 'arrived', 'started', 'completed', 'cancelled'])->default('pending');
        $table->timestamp('scheduled_at')->nullable();
        $table->timestamp('accepted_at')->nullable();
        $table->timestamp('completed_at')->nullable();
        $table->text('notes')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rides');
    }
};
