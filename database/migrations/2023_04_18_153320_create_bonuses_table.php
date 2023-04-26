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
        Schema::create('bonuses', function (Blueprint $table) {
            $table->id();
            $table->text('title');
            $table->enum('bonus_type',['xp', 'coin', 'bomba', 'jocker', '5050', 'audience_help']);
            $table->double('bonus_type_value');
            $table->enum('user_bonus_type',['xp', 'coins', 'bomba_count', 'rocket_count', '5050_count','jocker_count','audience_help_count']);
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
        Schema::dropIfExists('bonuses');
    }
};
