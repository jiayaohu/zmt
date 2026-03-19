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
            $table->text('prompt')->nullable()->after('image_url')->comment('n8n 返回的生成提示词');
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
            $table->dropColumn('prompt');
        });
    }
};
