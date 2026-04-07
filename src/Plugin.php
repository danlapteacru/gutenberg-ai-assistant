<?php

declare(strict_types=1);

namespace DanLapteacru\AiEditorAssistant;

class Plugin
{
    private static ?self $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
    }

    public function boot(): void
    {
        // Hook registrations will be added as components are built.
    }
}
