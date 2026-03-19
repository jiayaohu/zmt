<?php

declare(strict_types=1);

namespace Modules\Script\Models;

use Catch\Base\CatchModel as Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * @property int $id ID
 * @property string|null $script_name 剧本名称
 * @property int $episode 集数
 * @property string $title 标题
 * @property string $content
 * @property string|null $character_ids 出场人物ID
 * @property string|null $summary 本集摘要
 * @property int $creator_id 创建人ID
 * @property int $created_at 创建时间
 * @property int $updated_at 更新时间
 * @property int $deleted_at 软删除
 */
class ZmtScript extends Model
{
    /** 表名 */
    protected $table = 'zmt_script';

    /** 允许填充字段 */
    protected $fillable = [
        'id',
        'script_name',
        'episode',
        'title',
        'content',
        'character_ids',
        'summary',
        'creator_id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /** 列表显示字段 */
    protected array $fields = ['id', 'script_name', 'episode', 'title', 'content', 'character_ids', 'summary', 'created_at', 'updated_at'];

    /** 表单填充字段 */
    protected array $form = ['script_name', 'episode', 'title', 'content', 'character_ids', 'summary'];

    /** 搜索字段 */
    public array $searchable = [
        'script_name' => 'like',
    ];
}
