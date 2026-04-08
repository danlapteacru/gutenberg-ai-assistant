<?php

declare(strict_types=1);

namespace DanLapteacru\AiEditorAssistant\Security;

class KeyResolver
{
    public function resolve(): ?string
    {
        return $this->resolveFromConstant()
            ?? $this->resolveFromEnv()
            ?? $this->resolveFromOption();
    }

    public function resolveFromConstant(): ?string
    {
        if (defined('AI_EDITOR_ASSISTANT_ANTHROPIC_KEY')) {
            $value = constant('AI_EDITOR_ASSISTANT_ANTHROPIC_KEY');
            return is_string($value) && $value !== '' ? $value : null;
        }
        return null;
    }

    public function resolveFromEnv(): ?string
    {
        $value = getenv('AI_EDITOR_ASSISTANT_ANTHROPIC_KEY');
        return is_string($value) && $value !== '' ? $value : null;
    }

    public function resolveFromOption(): ?string
    {
        $value = get_option('ai_editor_assistant_api_key', '');
        return is_string($value) && $value !== '' ? $value : null;
    }
}
