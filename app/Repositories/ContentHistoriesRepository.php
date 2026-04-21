<?php

namespace App\Repositories;

use App\Models\ContentHistory;

class ContentHistoriesRepository
{
    public function store(array $payload)
    {
        return ContentHistory::create($payload);
    }

    public function getLatest(int $userId, int $limit = 10)
    {
        return ContentHistory::query()
            ->where('user_id', $userId)
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function paginateByUser(int $userId, ?string $search = null, int $perPage = 10)
    {
        return ContentHistory::query()
            ->where('user_id', $userId)
            ->when($search, function ($query, $searchTerm) {
                $query->where(function ($nestedQuery) use ($searchTerm) {
                    $nestedQuery->where('topic', 'like', "%{$searchTerm}%")
                        ->orWhere('content_type', 'like', "%{$searchTerm}%")
                        ->orWhere('target_audience', 'like', "%{$searchTerm}%")
                        ->orWhere('tone', 'like', "%{$searchTerm}%")
                        ->orWhere('keywords', 'like', "%{$searchTerm}%")
                        ->orWhere('result', 'like', "%{$searchTerm}%");
                });
            })
            ->latest()
            ->paginate($perPage);
    }
}
