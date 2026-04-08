<?php

declare(strict_types=1);

namespace DanLapteacru\AiEditorAssistant\Security;

class RateLimiter
{
    private int $limit;

    public function __construct(int $limit = 30)
    {
        $this->limit = $limit;
    }

    public function isAllowed(int $userId): bool
    {
        $count = $this->getCurrentCount($userId);
        return $count < $this->limit;
    }

    public function increment(int $userId): void
    {
        $count = $this->getCurrentCount($userId);
        set_transient($this->getKey($userId), $count + 1, HOUR_IN_SECONDS);
    }

    /**
     * @return array{used: int, limit: int, resets_at: string}
     */
    public function getUsage(int $userId): array
    {
        return [
            'used'      => $this->getCurrentCount($userId),
            'limit'     => $this->limit,
            'resets_at' => gmdate('Y-m-d\TH:i:s\Z', (int) ceil(time() / 3600) * 3600),
        ];
    }

    private function getCurrentCount(int $userId): int
    {
        $count = get_transient($this->getKey($userId));
        return $count === false ? 0 : (int) $count;
    }

    private function getKey(int $userId): string
    {
        return "ai_assistant_rate_{$userId}";
    }
}
