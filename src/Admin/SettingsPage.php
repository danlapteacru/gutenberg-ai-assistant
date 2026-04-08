<?php

declare(strict_types=1);

namespace DanLapteacru\AiEditorAssistant\Admin;

class SettingsPage
{
    public function register(): void
    {
        add_action('admin_menu', [$this, 'addMenuPage']);
        add_action('admin_init', [$this, 'registerSettings']);
    }

    public function addMenuPage(): void
    {
        add_options_page(
            __('AI Assistant Settings', 'ai-editor-assistant'),
            __('AI Assistant', 'ai-editor-assistant'),
            'manage_options',
            'ai-editor-assistant',
            [$this, 'renderPage']
        );
    }

    public function registerSettings(): void
    {
        register_setting('ai_editor_assistant', 'ai_editor_assistant_api_key', [
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        register_setting('ai_editor_assistant', 'ai_editor_assistant_model', [
            'type'              => 'string',
            'default'           => 'claude-sonnet-4-6',
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        register_setting('ai_editor_assistant', 'ai_editor_assistant_rate_limit', [
            'type'    => 'integer',
            'default' => 30,
        ]);
        register_setting('ai_editor_assistant', 'ai_editor_assistant_max_tokens', [
            'type'    => 'integer',
            'default' => 2000,
        ]);
        register_setting('ai_editor_assistant', 'ai_editor_assistant_logging_enabled', [
            'type'    => 'boolean',
            'default' => true,
        ]);

        add_settings_section(
            'ai_editor_assistant_main',
            __('API Configuration', 'ai-editor-assistant'),
            null,
            'ai-editor-assistant'
        );

        add_settings_field('api_key', __('API Key', 'ai-editor-assistant'), [$this, 'renderApiKeyField'], 'ai-editor-assistant', 'ai_editor_assistant_main');
        add_settings_field('model', __('Model', 'ai-editor-assistant'), [$this, 'renderModelField'], 'ai-editor-assistant', 'ai_editor_assistant_main');
        add_settings_field('rate_limit', __('Hourly Rate Limit (per user)', 'ai-editor-assistant'), [$this, 'renderRateLimitField'], 'ai-editor-assistant', 'ai_editor_assistant_main');
        add_settings_field('max_tokens', __('Max Output Tokens', 'ai-editor-assistant'), [$this, 'renderMaxTokensField'], 'ai-editor-assistant', 'ai_editor_assistant_main');
        add_settings_field('logging', __('Usage Logging', 'ai-editor-assistant'), [$this, 'renderLoggingField'], 'ai-editor-assistant', 'ai_editor_assistant_main');
    }

    public function renderPage(): void
    {
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            <form action="options.php" method="post">
                <?php
                settings_fields('ai_editor_assistant');
                do_settings_sections('ai-editor-assistant');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }

    public function renderApiKeyField(): void
    {
        $hasKey = get_option('ai_editor_assistant_api_key', '') !== '';
        if ($hasKey) {
            echo '<input type="password" name="ai_editor_assistant_api_key" value="" class="regular-text" placeholder="' . esc_attr__('key is set (enter new value to change)', 'ai-editor-assistant') . '" />';
            echo '<p class="description">' . esc_html__('A key is already configured. Enter a new value to replace it, or leave blank to keep the current key.', 'ai-editor-assistant') . '</p>';
        } else {
            echo '<input type="password" name="ai_editor_assistant_api_key" value="" class="regular-text" />';
            echo '<p class="description">' . esc_html__('You can also define AI_EDITOR_ASSISTANT_ANTHROPIC_KEY in wp-config.php or as an environment variable.', 'ai-editor-assistant') . '</p>';
        }
    }

    public function renderModelField(): void
    {
        $value = get_option('ai_editor_assistant_model', 'claude-sonnet-4-6');
        echo '<input type="text" name="ai_editor_assistant_model" value="' . esc_attr($value) . '" class="regular-text" />';
    }

    public function renderRateLimitField(): void
    {
        $value = get_option('ai_editor_assistant_rate_limit', 30);
        echo '<input type="number" name="ai_editor_assistant_rate_limit" value="' . esc_attr((string) $value) . '" min="1" max="1000" />';
        echo '<p class="description">' . esc_html__('Maximum API requests per user per hour.', 'ai-editor-assistant') . '</p>';
    }

    public function renderMaxTokensField(): void
    {
        $value = get_option('ai_editor_assistant_max_tokens', 2000);
        echo '<input type="number" name="ai_editor_assistant_max_tokens" value="' . esc_attr((string) $value) . '" min="100" max="8000" />';
    }

    public function renderLoggingField(): void
    {
        $value = get_option('ai_editor_assistant_logging_enabled', true);
        echo '<label><input type="checkbox" name="ai_editor_assistant_logging_enabled" value="1" ' . checked($value, true, false) . ' /> ';
        echo esc_html__('Log token usage for cost tracking', 'ai-editor-assistant') . '</label>';
    }
}
