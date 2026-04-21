<?php

namespace App\Repositories;

class ContentRepository
{
    public function buildPrompt(array $data): string
    {
        $wordLimitInstruction = empty($data['max_words'])
            ? 'No strict word limit, but keep it concise and useful.'
            : "Keep the output within approximately {$data['max_words']} words.";

        return implode("\n", [
            "Create {$data['content_type']} content.",
            "Topic: {$data['topic']}",
            'Keywords to include: ' . ($data['keywords'] ?: 'No specific keywords'),
            "Target audience: {$data['target_audience']}",
            "Preferred tone: {$data['tone']}",
            $wordLimitInstruction,
            'Output must be well-structured and directly usable.',
        ]);
    }
}
