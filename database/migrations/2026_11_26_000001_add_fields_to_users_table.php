<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('full_name')->nullable()->after('name');
            $table->string('group_or_organization')->nullable()->after('full_name');
            $table->unsignedBigInteger('team_id')->nullable()->after('group_or_organization');
            $table->string('role')->default('participant')->after('team_id'); // admin, jury, participant
            $table->foreign('team_id')->references('id')->on('teams')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['team_id']);
            $table->dropColumn(['full_name', 'group_or_organization', 'team_id', 'role']);
        });
    }
}
