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
        Schema::table('zmt_character', function (Blueprint $table) {
            $table->string('scene_context', 500)->nullable()->after('story_usage')->comment('场景用途');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('zmt_character', function (Blueprint $table) {
            $table->dropColumn('scene_context');
        });
    }
};
