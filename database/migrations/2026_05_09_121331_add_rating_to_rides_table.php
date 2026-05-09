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
    Schema::table('rides', function (Blueprint $table) {
        if (!Schema::hasColumn('rides', 'driver_rating')) {
            $table->decimal('driver_rating', 2, 1)->nullable();
        }
        if (!Schema::hasColumn('rides', 'customer_review')) {
            $table->text('customer_review')->nullable();
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rides', function (Blueprint $table) {
            //
        });
    }
};
