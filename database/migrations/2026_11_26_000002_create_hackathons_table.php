<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHackathonsTable extends Migration
{
    public function up()
    {
        Schema::create('hackathons', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable(); // краткое описание на карточке
            $table->longText('task_md')->nullable(); // полный текст задания (Markdown/HTML)
            $table->dateTime('start_time'); // UTC
            $table->dateTime('end_time');   // UTC
            $table->integer('max_team_size')->default(4);
            $table->enum('status', ['draft', 'registration_open', 'in_progress', 'evaluating', 'finished'])->default('draft');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hackathons');
    }
}
