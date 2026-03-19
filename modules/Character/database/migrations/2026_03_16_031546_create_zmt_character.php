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
        if (Schema::hasTable('zmt_character')) { return; }

        Schema::create('zmt_character', function (Blueprint $table) {
            $table->id()->comment('ID');
$table->string('somatotype', 500)->nullable()->comment('体型');
$table->string('coloration', 100)->nullable()->comment('肤色');
$table->string('costume', 500)->nullable()->comment('服装');
$table->string('signature_props', 500)->nullable()->comment('标志道具');
$table->string('facial_features', 500)->nullable()->comment('五官特点');
$table->string('expression_set', 500)->nullable()->comment('表情包');
$table->string('entrance_pose', 500)->nullable()->comment('出场姿态');
$table->string('identity', 500)->nullable()->comment('身份');
$table->string('personality', 500)->nullable()->comment('性格');
$table->string('character_highlight', 500)->nullable()->comment('标志动作');
$table->string('product_relation', 500)->nullable()->comment('产品关系');
$table->string('story_role', 500)->nullable()->comment('故事角色');
$table->string('story_usage', 500)->nullable()->comment('故事用途');
$table->creatorId();
$table->createdAt();
$table->updatedAt();
$table->deletedAt();

$table->engine='InnoDB';
$table->comment('人物形象');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('zmt_character');
    }
};
