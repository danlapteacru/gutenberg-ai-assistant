<?php

declare(strict_types=1);

namespace DanLapteacru\AiEditorAssistant\Logging;

class UsageLogger
{
    public function log(int $userId, string $action, string $model, int $inputTokens, int $outputTokens): void
    {
        if (! $this->isEnabled()) {
            return;
        }

        global $wpdb;
        $table = Schema::getTableName();

        $wpdb->insert(
            $table,
            [
                'user_id'       => $userId,
                'action'        => $action,
                'model'         => $model,
                'input_tokens'  => $inputTokens,
                'output_tokens' => $outputTokens,
            ],
            ['%d', '%s', '%s', '%d', '%d']
        );
    }

    private function isEnabled(): bool
    {
        return (bool) get_option('ai_editor_assistant_logging_enabled', true);
    }
}
