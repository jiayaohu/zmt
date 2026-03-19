<?php

declare(strict_types=1);

namespace Modules\Character\Http\Controllers;

use Catch\Base\CatchController as Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Modules\Character\Models\ZmtCharacter;
use Modules\Character\Services\N8nImageService;

/**
 * @class ZmtCharacterController
 */
class ZmtCharacterController extends Controller
{
    /**
     * @param ZmtCharacter $model
     */
    public function __construct(
        protected readonly ZmtCharacter $model,
    ) {
    }

    /**
     * 列表
     *
     * @return mixed
     */
    public function index(): mixed
    {
        return $this->model->getList();
    }

    /**
     * 保存数据
     *
     * @param Request $request
     * @return mixed
     */
    public function store(Request $request): mixed
    {
        return $this->model->storeBy($request->all());
    }

    /**
     * 展示数据
     *
     * @param mixed $id
     * @return mixed
     */
    public function show(mixed $id): mixed
    {
        return $this->model->firstBy($id, columns: $this->model->getForm());
    }

    /**
     * 更新数据
     *
     * @param mixed $id
     * @param Request $request
     * @return mixed
     */
    public function update(mixed $id, Request $request): mixed
    {
        return $this->model->updateBy($id, $request->all());
    }

    /**
     * 删除数据
     *
     * @param mixed $id
     * @return mixed
     */
    public function destroy(mixed $id): mixed
    {
        return $this->model->deleteBy($id);
    }

    /**
     * 查询所有人物形象信息，不同人物用4个空格间隔，不同字段用2个空格间隔
     *
     * @return JsonResponse
     */
    public function listAsText(): JsonResponse
    {
        $characters = ZmtCharacter::query()
            ->where('deleted_at', 0)
            ->orderBy('id')
            ->get();

        $parts = [];
        foreach ($characters as $character) {
            $name = $character->name ?? '未命名';
            try {
                $desc = $character->toImagePrompt();
            } catch (\Throwable) {
                $desc = '';
            }
            $fields = preg_split('/[\r\n]+/u', trim($desc), -1, PREG_SPLIT_NO_EMPTY);
            $desc = implode('  ', $fields);
            $parts[] = "{$name}:{$desc}";
        }

        $text = implode('    ', $parts);

        return response()->json([
            'code' => 200,
            'message' => 'success',
            'data' => $text,
        ]);
    }

    /**
     * 根据人物ID调用 n8n webhook 文生图
     *
     * @param  mixed  $id  人物形象ID
     * @return JsonResponse
     */
    public function generateImage(mixed $id): JsonResponse
    {
        set_time_limit(0);
        try {
            $character = ZmtCharacter::query()
                ->where('id', $id)
                ->where('deleted_at', 0)
                ->first();
            if (! $character) {
                return response()->json([
                    'code' => 422,
                    'message' => '人物形象不存在或已删除',
                ], 422);
            }

            $prompt = $character->toImagePrompt();
            $result = app(N8nImageService::class)->generate(['prompt' => $prompt]);
            $imageUrl = $result['data'][0]['url'] ?? null;
            $newPrompt = $result['data'][0]['prompt'] ?? null;
            if ($imageUrl) {
                $character->image_url = $imageUrl;
                $character->prompt = $newPrompt;
                $character->save();
            }

            return response()->json([
                'code' => 200,
                'message' => '生成成功',
                'data' => [['url' => $imageUrl]],
            ]);
        } catch (\RuntimeException $e) {
            return response()->json([
                'code' => 422,
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'code' => 500,
                'message' => '生成失败：' . $e->getMessage(),
            ], 500);
        }
    }
}
