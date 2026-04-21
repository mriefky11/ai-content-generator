<?php

namespace App\Services;

use App\Repositories\ContentHistoriesRepository;

class ContentHistoryService
{
    public function __construct(
        private ContentHistoriesRepository $historyRepo
    ) {}

    public function store(array $payload)
    {
        return $this->historyRepo->store($payload);
    }

    public function getLatest(int $userId, int $limit = 10)
    {
        return $this->historyRepo->getLatest($userId, $limit);
    }

    public function paginateByUser(int $userId, ?string $search = null, int $perPage = 10)
    {
        return $this->historyRepo->paginateByUser($userId, $search, $perPage);
    }
}
