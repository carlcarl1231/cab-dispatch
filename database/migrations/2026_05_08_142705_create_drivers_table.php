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
    Schema::create('drivers', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('phone')->unique();
        $table->string('vehicle_model');
        $table->string('license_plate')->unique();
        $table->string('color')->nullable();
        $table->decimal('current_lat', 10, 7)->nullable();
        $table->decimal('current_lng', 10, 7)->nullable();
        $table->enum('status', ['online', 'offline', 'busy'])->default('offline');
        $table->decimal('rating', 2, 1)->default(5.0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
