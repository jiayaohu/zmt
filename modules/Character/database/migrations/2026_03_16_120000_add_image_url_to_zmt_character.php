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
            $table->string('image_url', 500)->nullable()->after('scene_context')->comment('人物形象图片URL');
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
            $table->dropColumn('image_url');
        });
    }
};
