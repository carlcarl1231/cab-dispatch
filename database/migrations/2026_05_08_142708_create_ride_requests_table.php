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
    Schema::create('ride_requests', function (Blueprint $table) {
        $table->id();
        $table->foreignId('ride_id')->constrained()->onDelete('cascade');
        $table->foreignId('driver_id')->nullable()->constrained('drivers');
        $table->enum('status', ['pending', 'accepted', 'expired'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ride_requests');
    }
};
