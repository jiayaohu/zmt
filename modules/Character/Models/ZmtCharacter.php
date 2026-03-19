<?php

declare(strict_types=1);

namespace Modules\Character\Models;

use Catch\Base\CatchModel as Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * @property int $id ID
 * @property string|null $name 人物名称
 * @property string|null $type 类型
 * @property string|null $somatotype 体型
 * @property string|null $coloration 肤色
 * @property string|null $costume 服装
 * @property string|null $signature_props 标志道具
 * @property string|null $facial_features 五官特点
 * @property string|null $expression_set 表情包
 * @property string|null $entrance_pose 出场姿态
 * @property string|null $identity 身份
 * @property string|null $personality 性格
 * @property string|null $character_highlight 标志动作
 * @property string|null $product_relation 产品关系
 * @property string|null $story_role 故事角色
 * @property string|null $story_usage 故事用途
 * @property string|null $scene_context 场景用途
 * @property string|null $image_url 人物形象图片URL
 * @property string|null $prompt n8n 返回的生成提示词
 * @property int $creator_id 创建人ID
 * @property int $created_at 创建时间
 * @property int $updated_at 更新时间
 * @property int $deleted_at 软删除
 */
class ZmtCharacter extends Model
{
    /** 表名 */
    protected $table = 'zmt_character';

    /** 允许填充字段 */
    protected $fillable = [
        'id',
        'name',
        'type',
        'somatotype',
        'coloration',
        'costume',
        'signature_props',
        'facial_features',
        'expression_set',
        'entrance_pose',
        'identity',
        'personality',
        'character_highlight',
        'product_relation',
        'story_role',
        'story_usage',
        'scene_context',
        'image_url',
        'prompt',
        'creator_id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /** 列表显示字段 */
    protected array $fields = [
        'id',
        'name',
        'type',
        'somatotype',
        'coloration',
        'costume',
        'signature_props',
        'facial_features',
        'expression_set',
        'entrance_pose',
        'identity',
        'personality',
        'character_highlight',
        'product_relation',
        'story_role',
        'story_usage',
        'scene_context',
        'image_url',
        'prompt',
        'created_at',
        'updated_at',
    ];

    /** 表单填充字段 */
    protected array $form = [
        'name',
        'type',
        'somatotype',
        'coloration',
        'costume',
        'signature_props',
        'facial_features',
        'expression_set',
        'entrance_pose',
        'identity',
        'personality',
        'character_highlight',
        'product_relation',
        'story_role',
        'story_usage',
        'scene_context',
    ];

    /**
     * 将人物形象数据拼接为文生图 prompt
     */
    public function toImagePrompt(): string
    {
        $fields = [
            'name' => '角色名称',
            'somatotype' => '体型',
            'coloration' => '肤色外观',
            'costume' => '服装',
            'signature_props' => '标志道具',
            'facial_features' => '五官特点',
            'expression_set' => '表情',
            'entrance_pose' => '姿态',
            'identity' => '身份',
            'personality' => '性格',
            'character_highlight' => '标志动作',
        ];

        $parts = [];
        foreach ($fields as $key => $label) {
            $value = $this->{$key} ?? '';
            if (is_string($value) && trim($value) !== '') {
                $parts[] = "{$label}：{$value}。";
            }
        }

        if (empty($parts)) {
            throw new \RuntimeException('该人物形象无有效描述，无法生成 prompt');
        }

        $prompt = implode("\n", $parts);
        $prompt .= "\n拟人化动物角色，动漫插画风格，细腻质感，高清。";

        return $prompt;
    }
}
