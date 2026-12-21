<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJuryFeedbacksTable extends Migration
{
    public function up()
    {
        Schema::create('jury_feedbacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->onDelete('cascade');
            $table->foreignId('jury_user_id')->constrained('users')->onDelete('cascade');
            $table->text('comment'); // общий вердикт / замечания
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('jury_feedbacks');
    }
}
