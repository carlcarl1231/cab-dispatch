<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('rides', function (Blueprint $table) {
            $table->decimal('pickup_lat', 10, 7)->nullable()->change();
            $table->decimal('pickup_lng', 10, 7)->nullable()->change();
            $table->decimal('dropoff_lat', 10, 7)->nullable()->change();
            $table->decimal('dropoff_lng', 10, 7)->nullable()->change();
            $table->decimal('distance_km', 8, 2)->nullable()->change();
            $table->decimal('fare', 10, 2)->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('rides', function (Blueprint $table) {
            $table->decimal('pickup_lat', 10, 7)->nullable(false)->change();
            $table->decimal('pickup_lng', 10, 7)->nullable(false)->change();
            $table->decimal('dropoff_lat', 10, 7)->nullable(false)->change();
            $table->decimal('dropoff_lng', 10, 7)->nullable(false)->change();
            $table->decimal('distance_km', 8, 2)->nullable(false)->change();
            $table->decimal('fare', 10, 2)->nullable(false)->change();
        });
    }
};