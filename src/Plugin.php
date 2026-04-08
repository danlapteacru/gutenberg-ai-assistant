<?php

declare(strict_types=1);

namespace DanLapteacru\AiEditorAssistant;

use DanLapteacru\AiEditorAssistant\Api\PromptBuilder;
use DanLapteacru\AiEditorAssistant\Logging\UsageLogger;
use DanLapteacru\AiEditorAssistant\Rest\AssistantController;
use DanLapteacru\AiEditorAssistant\Security\KeyResolver;
use DanLapteacru\AiEditorAssistant\Security\RateLimiter;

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
        add_action('rest_api_init', [$this, 'registerRestRoutes']);
        add_action('enqueue_block_editor_assets', [$this, 'enqueueEditorAssets']);

        if (is_admin()) {
            (new Admin\SettingsPage())->register();
            (new Admin\UsageLogPage())->register();
        }
    }

    public function registerRestRoutes(): void
    {
        $rateLimit = (int) get_option('ai_editor_assistant_rate_limit', 30);

        $controller = new AssistantController(
            new KeyResolver(),
            new RateLimiter($rateLimit),
            new PromptBuilder(),
            new UsageLogger(),
        );

        $controller->register();
    }

    public function enqueueEditorAssets(): void
    {
        $assetFile = AI_EDITOR_ASSISTANT_DIR . 'assets/build/index.asset.php';

        if (! file_exists($assetFile)) {
            return;
        }

        $asset = require $assetFile;

        wp_enqueue_script(
            'ai-editor-assistant',
            AI_EDITOR_ASSISTANT_URL . 'assets/build/index.js',
            $asset['dependencies'],
            $asset['version'],
            true
        );

        wp_enqueue_style(
            'ai-editor-assistant',
            AI_EDITOR_ASSISTANT_URL . 'assets/build/style-index.css',
            [],
            $asset['version']
        );
    }
}
