<?php

declare(strict_types=1);

namespace DanLapteacru\AiEditorAssistant\Api;

use InvalidArgumentException;

class PromptBuilder
{
    private const SYSTEM_PROMPTS = [
        'rewrite'   => 'You are an editor improving clarity and concision. Return only the rewritten text, no preamble, no quotes, no commentary. Preserve the original meaning, tone, and language.',
        'summarize' => 'Summarize the following text in 2–3 sentences. Return only the summary, no preamble or commentary.',
        'expand'    => 'Expand the following text with relevant detail and examples while preserving voice and intent. Return only the expanded text, no preamble or commentary.',
    ];

    private const TONE_TEMPLATE = 'Rewrite the following text in a %s tone. Preserve meaning and factual content. Return only the rewritten text, no preamble or commentary.';

    private const VALID_TONES = ['professional', 'casual', 'friendly', 'formal'];

    /**
     * Build the system prompt and messages array for the Anthropic API.
     *
     * @return array{system: string, messages: array<int, array{role: string, content: string}>}
     */
    public function build(string $action, string $text, ?string $tone = null): array
    {
        $system = $this->getSystemPrompt($action, $tone);

        return [
            'system'   => $system,
            'messages' => [
                [
                    'role'    => 'user',
                    'content' => $text,
                ],
            ],
        ];
    }

    private function getSystemPrompt(string $action, ?string $tone): string
    {
        if ($action === 'tone') {
            if ($tone === null || ! in_array($tone, self::VALID_TONES, true)) {
                throw new InvalidArgumentException(
                    sprintf('Tone shift requires a valid tone. Valid tones: %s', implode(', ', self::VALID_TONES))
                );
            }
            return sprintf(self::TONE_TEMPLATE, $tone);
        }

        if (! isset(self::SYSTEM_PROMPTS[$action])) {
            throw new InvalidArgumentException(
                sprintf('Invalid action: %s. Valid actions: %s', $action, implode(', ', array_keys(self::SYSTEM_PROMPTS)))
            );
        }

        return self::SYSTEM_PROMPTS[$action];
    }
}
