<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEvaluationCriteriaTable extends Migration
{
    public function up()
    {
        Schema::create('evaluation_criteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hackathon_id')->constrained()->onDelete('cascade');
            $table->string('name'); // название критерия
            $table->integer('max_score')->default(10);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('evaluation_criteria');
    }
}
