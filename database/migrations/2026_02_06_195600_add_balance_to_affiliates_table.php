<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBalanceToAffiliatesTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('affiliates', function (Blueprint $table) {
            $table->decimal('balance', 15, 2)->default(0)->after('payment_info');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('affiliates', function (Blueprint $table) {
            $table->dropColumn('balance');
        });
    }
}
