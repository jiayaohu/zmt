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
        if (Schema::hasTable('zmt_script')) { return; }

        Schema::create('zmt_script', function (Blueprint $table) {
            $table->id()->comment('ID');
$table->integer('episode')->comment('集数');
$table->string('title', 200)->comment('标题');
$table->longText('content');
$table->string('character_ids', 200)->nullable()->comment('出场人物ID');
$table->string('summary', 500)->nullable()->comment('本集摘要');
$table->creatorId();
$table->createdAt();
$table->updatedAt();
$table->deletedAt();

$table->engine='InnoDB';
$table->comment('剧本');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('zmt_script');
    }
};
