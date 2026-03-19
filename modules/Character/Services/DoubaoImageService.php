<?php

declare(strict_types=1);

namespace Modules\Character\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DoubaoImageService
{
    protected string $apiUrl = 'https://ark.cn-beijing.volces.com/api/v3/images/generations';

    protected string $model = 'doubao-seedream-5-0-260128';

    /**
     * 调用豆包文生图接口
     *
     * @param  array{model?: string, prompt: string, size?: string, response_format?: string}  $options
     */
    public function generate(array $options): array
    {
        $apiKey = config('services.doubao.ark_api_key');
        if (empty($apiKey)) {
            throw new \RuntimeException('请配置 ARK_API_KEY 或 services.doubao.ark_api_key');
        }

        $payload = [
            'model' => $options['model'] ?? $this->model,
            'prompt' => $options['prompt'],
            'sequential_image_generation' => 'disabled',
            'response_format' => $options['response_format'] ?? 'url',
            'size' => $options['size'] ?? '2K',
            'stream' => false,
            'watermark' => true,
        ];
        return $payload;

        // die;

        // $response = Http::withHeaders([
        //     'Content-Type' => 'application/json',
        //     'Authorization' => 'Bearer ' . $apiKey,
        // ])
        //     ->timeout(120)
        //     ->post($this->apiUrl, $payload);

        if (! $response->successful()) {
            Log::error('Doubao image generation failed', [
                'status' => $response->status(),
                'body' => $response->json(),
            ]);
            throw new \RuntimeException(
                '豆包文生图请求失败：' . ($response->json('error.message') ?? $response->body())
            );
        }

        return $response->json();
    }
}
