<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubmissionsTable extends Migration
{
    public function up()
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hackathon_id')->constrained()->onDelete('cascade');
            $table->foreignId('team_id')->constrained()->onDelete('cascade');
            $table->dateTime('started_at')->nullable(); // когда команда открыла задание
            $table->dateTime('submitted_at')->nullable(); // время финальной отправки
            $table->string('repository_url')->nullable(); // ссылка на Git
            $table->string('archive_file_path')->nullable(); // путь к .zip на сервере
            $table->text('team_comment')->nullable(); // комментарий команды
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('submissions');
    }
}
