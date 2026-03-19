<?php

declare(strict_types=1);

namespace Modules\Character\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class N8nImageService
{
    protected string $webhookUrl = 'https://n8n.jimen.online/webhook/characterimage';

    /**
     * 调用 n8n webhook 生成人物形象图片
     *
     * @param  array{prompt: string}  $options
     * @return array 统一返回 { data: [{ url: "..." }] } 以便前端兼容
     */
    public function generate(array $options): array
    {
        $prompt = $options['prompt'] ?? '';
        if (empty($prompt)) {
            throw new \RuntimeException('prompt 不能为空');
        }

        $response = Http::timeout(600) // 工作流可能耗时较长，10 分钟
            ->connectTimeout(180)
            ->withQueryParameters(['prompt' => $prompt])
            ->post($this->webhookUrl);

        if (! $response->successful()) {
            Log::error('N8n image generation failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            throw new \RuntimeException(
                'n8n 文生图请求失败：' . ($response->json('message') ?? $response->body())
            );
        }

        $body = $response->json();
        if (! is_array($body)) {
            throw new \RuntimeException('n8n 返回格式异常');
        }

        // n8n 返回格式：{ code: 200, url: "...", message: "获取成功" }
        if (($body['code'] ?? 0) !== 200) {
            throw new \RuntimeException($body['message'] ?? 'n8n 请求失败');
        }

        $url = $body['url'] ?? null;
        if (empty($url)) {
            throw new \RuntimeException('n8n 返回格式异常，未获取到图片 URL');
        }

        $prompt = $body['prompt'] ?? null;

        return ['data' => [['url' => $url, 'prompt' => $prompt]]];
    }
}
