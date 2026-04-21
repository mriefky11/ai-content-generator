<?php

namespace App\Services;

use App\Repositories\ContentRepository;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ContentService
{
    public function __construct(
        private ContentHistoryService $historyService,
        private ContentRepository $contentRepository
    ) {}

    public function generate(array $data, int $userId): string
    {
        try {
            $prompt = $this->contentRepository->buildPrompt($data);
            $this->ensureWithinOpenRouterLimits($userId);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.openrouter.key'),
                'HTTP-Referer' => config('app.url'),
                'X-Title' => 'AI Content Generator',
                'Content-Type' => 'application/json',
            ])
                ->retry(3, 1000)
                ->timeout(30)
                ->post(config('services.openrouter.base_url') . '/chat/completions', [
                    'model' => config('services.openrouter.model'),
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are a helpful writing assistant. Follow the requested format and tone precisely.',
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt,
                        ],
                    ],
                    'temperature' => 0.8,
                ]);

            if ($response->failed()) {
                Log::error('OpenRouter Error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                if ($response->status() === 429) {
                    throw new RuntimeException('Limit OpenRouter tercapai. Tunggu sebentar atau lanjut lagi besok.');
                }

                throw new RuntimeException('Layanan AI sedang bermasalah. Periksa API key OpenRouter atau coba lagi.');
            }

            $result = $response->json()['choices'][0]['message']['content'] ?? 'Tidak ada respons dari AI.';

            $this->historyService->store([
                'user_id' => $userId,
                'content_type' => $data['content_type'],
                'topic' => $data['topic'],
                'keywords' => $data['keywords'] ?? null,
                'target_audience' => $data['target_audience'],
                'tone' => $data['tone'],
                'max_words' => $data['max_words'] ?? null,
                'prompt' => $prompt,
                'result' => $result,
            ]);

            return $result;
        } catch (\Throwable $e) {
            Log::error('AI Exception', [
                'message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    private function ensureWithinOpenRouterLimits(int $userId): void
    {
        $dailyLimit = max((int) config('services.openrouter.daily_limit', 45), 1);
        $minuteLimit = max((int) config('services.openrouter.minute_limit', 15), 1);

        $dailyKey = sprintf('openrouter:user:%d:day:%s', $userId, now()->toDateString());
        $minuteKey = sprintf('openrouter:user:%d:minute:%s', $userId, now()->format('YmdHi'));

        $dailyHits = Cache::increment($dailyKey);
        if ($dailyHits === 1) {
            Cache::put($dailyKey, 1, now()->endOfDay());
        }

        $minuteHits = Cache::increment($minuteKey);
        if ($minuteHits === 1) {
            Cache::put($minuteKey, 1, now()->addMinute());
        }

        if ($dailyHits > $dailyLimit) {
            throw new RuntimeException("Batas aman harian tercapai ({$dailyLimit} request/hari). Coba lagi besok.");
        }

        if ($minuteHits > $minuteLimit) {
            throw new RuntimeException("Terlalu cepat. Maksimal {$minuteLimit} request/menit.");
        }
    }
}
