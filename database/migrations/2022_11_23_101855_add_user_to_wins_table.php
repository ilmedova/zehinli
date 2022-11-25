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
        Schema::table('wins', function (Blueprint $table) {
            $table->enum('type', ['daily', 'weekly', 'monthly'])->nullable();;
            $table->foreignId('user_id')->nullable();
            $table->integer('earned_xp')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wins', function (Blueprint $table) {
            //
        });
    }
};
