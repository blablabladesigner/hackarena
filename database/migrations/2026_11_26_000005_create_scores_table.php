<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScoresTable extends Migration
{
    public function up()
    {
        Schema::create('scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->onDelete('cascade');
            $table->foreignId('jury_user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('criterion_id')->constrained('evaluation_criteria')->onDelete('cascade');
            $table->integer('points'); // 0 .. criterion.max_score
            $table->timestamps();

            $table->unique(['submission_id', 'jury_user_id', 'criterion_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('scores');
    }
}
