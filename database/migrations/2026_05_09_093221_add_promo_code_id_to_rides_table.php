<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('rides', function (Blueprint $table) {
            $table->foreignId('promo_code_id')->nullable()->constrained();
            $table->decimal('discount_amount', 8, 2)->default(0);
        });
    }

    public function down()
    {
        Schema::table('rides', function (Blueprint $table) {
            $table->dropForeign(['promo_code_id']);
            $table->dropColumn(['promo_code_id', 'discount_amount']);
        });
    }
};
