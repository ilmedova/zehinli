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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('league_id')->nullable();
            $table->foreignId('current_rank_id')->nullable();
            $table->string('surname')->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('phone')->unique()->nullable();
            $table->bigInteger('last_otp_id')->nullable();
            $table->integer('rank_progress')->nullable()->default(0);
            $table->string('password')->nullable();
            $table->integer('current_xp')->nullable()->default(0);
            $table->integer('total_xp')->nullable()->default(0);
            $table->enum('device',['android', 'ios', 'web'])->default('android');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
};
