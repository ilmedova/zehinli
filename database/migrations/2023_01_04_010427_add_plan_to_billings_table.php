<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('billings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('quiz_id');
        });
        Schema::table('billings', function (Blueprint $table) {
            $table->foreignId('quiz_id')->nullable();
            $table->enum('payment_type', ['pp', 'ot']); // pricing-plan or one-time
            $table->foreignId('plan_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('billings', function (Blueprint $table) {
            //
        });
    }
};
