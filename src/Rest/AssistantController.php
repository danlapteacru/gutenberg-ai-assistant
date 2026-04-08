<?php

declare(strict_types=1);

namespace DanLapteacru\AiEditorAssistant\Rest;

use DanLapteacru\AiEditorAssistant\Api\AnthropicClient;
use DanLapteacru\AiEditorAssistant\Api\PromptBuilder;
use DanLapteacru\AiEditorAssistant\Logging\UsageLogger;
use DanLapteacru\AiEditorAssistant\Security\KeyResolver;
use DanLapteacru\AiEditorAssistant\Security\RateLimiter;
use WP_Error;
use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;

class AssistantController
{
    private const NAMESPACE = 'ai-editor-assistant/v1';

    private KeyResolver $keyResolver;
    private RateLimiter $rateLimiter;
    private PromptBuilder $promptBuilder;
    private UsageLogger $usageLogger;

    public function __construct(
        KeyResolver $keyResolver,
        RateLimiter $rateLimiter,
        PromptBuilder $promptBuilder,
        UsageLogger $usageLogger,
    ) {
        $this->keyResolver = $keyResolver;
        $this->rateLimiter = $rateLimiter;
        $this->promptBuilder = $promptBuilder;
        $this->usageLogger = $usageLogger;
    }

    public function register(): void
    {
        register_rest_route(self::NAMESPACE, '/assist', [
            'methods'             => WP_REST_Server::CREATABLE,
            'callback'            => [$this, 'handleAssist'],
            'permission_callback' => [$this, 'checkPermission'],
            'args'                => [
                'action' => [
                    'required' => true,
                    'type'     => 'string',
                    'enum'     => ['rewrite', 'summarize', 'expand', 'tone'],
                ],
                'text'   => [
                    'required' => true,
                    'type'     => 'string',
                ],
                'tone'   => [
                    'required' => false,
                    'type'     => 'string',
                    'enum'     => ['professional', 'casual', 'friendly', 'formal'],
                ],
            ],
        ]);

        register_rest_route(self::NAMESPACE, '/usage', [
            'methods'             => WP_REST_Server::READABLE,
            'callback'            => [$this, 'handleUsage'],
            'permission_callback' => [$this, 'checkPermission'],
        ]);

        register_rest_route(self::NAMESPACE, '/settings', [
            [
                'methods'             => WP_REST_Server::READABLE,
                'callback'            => [$this, 'getSettings'],
                'permission_callback' => [$this, 'checkAdminPermission'],
            ],
            [
                'methods'             => WP_REST_Server::CREATABLE,
                'callback'            => [$this, 'updateSettings'],
                'permission_callback' => [$this, 'checkAdminPermission'],
            ],
        ]);
    }

    public function checkPermission(): bool
    {
        return current_user_can('edit_posts');
    }

    public function checkAdminPermission(): bool
    {
        return current_user_can('manage_options');
    }

    public function handleAssist(WP_REST_Request $request): WP_REST_Response|WP_Error
    {
        $userId = get_current_user_id();

        if (! $this->rateLimiter->isAllowed($userId)) {
            return new WP_Error(
                'rate_limit_exceeded',
                __('Rate limit exceeded. Please try again later.', 'ai-editor-assistant'),
                ['status' => 429]
            );
        }

        $apiKey = $this->keyResolver->resolve();
        if ($apiKey === null) {
            return new WP_Error(
                'api_key_missing',
                __('Anthropic API key is not configured.', 'ai-editor-assistant'),
                ['status' => 500]
            );
        }

        $action = $request->get_param('action');
        $text = $request->get_param('text');
        $tone = $request->get_param('tone');

        try {
            $prompt = $this->promptBuilder->build($action, $text, $tone);
        } catch (\InvalidArgumentException $e) {
            return new WP_Error(
                'invalid_request',
                $e->getMessage(),
                ['status' => 400]
            );
        }

        $model = apply_filters('ai_editor_assistant_model', get_option('ai_editor_assistant_model', 'claude-sonnet-4-6'));
        $maxTokens = (int) get_option('ai_editor_assistant_max_tokens', 2000);

        $client = new AnthropicClient($apiKey, $model, $maxTokens);
        $result = $client->sendMessage($prompt['system'], $prompt['messages']);

        if (is_wp_error($result)) {
            return $result;
        }

        $this->rateLimiter->increment($userId);
        $this->usageLogger->log(
            $userId,
            $action,
            $model,
            $result['input_tokens'],
            $result['output_tokens']
        );

        return new WP_REST_Response([
            'result' => $result['content'],
            'usage'  => [
                'input_tokens'  => $result['input_tokens'],
                'output_tokens' => $result['output_tokens'],
            ],
        ]);
    }

    public function handleUsage(WP_REST_Request $request): WP_REST_Response
    {
        $userId = get_current_user_id();
        $usage = $this->rateLimiter->getUsage($userId);

        return new WP_REST_Response($usage);
    }

    public function getSettings(WP_REST_Request $request): WP_REST_Response
    {
        $hasKey = $this->keyResolver->resolve() !== null;

        return new WP_REST_Response([
            'has_api_key'      => $hasKey,
            'model'            => get_option('ai_editor_assistant_model', 'claude-sonnet-4-6'),
            'rate_limit'       => (int) get_option('ai_editor_assistant_rate_limit', 30),
            'max_tokens'       => (int) get_option('ai_editor_assistant_max_tokens', 2000),
            'logging_enabled'  => (bool) get_option('ai_editor_assistant_logging_enabled', true),
        ]);
    }

    public function updateSettings(WP_REST_Request $request): WP_REST_Response
    {
        $params = $request->get_json_params();

        if (isset($params['api_key']) && $params['api_key'] !== '') {
            update_option('ai_editor_assistant_api_key', $params['api_key']);
        }

        if (isset($params['model'])) {
            update_option('ai_editor_assistant_model', sanitize_text_field($params['model']));
        }

        if (isset($params['rate_limit'])) {
            update_option('ai_editor_assistant_rate_limit', absint($params['rate_limit']));
        }

        if (isset($params['max_tokens'])) {
            update_option('ai_editor_assistant_max_tokens', absint($params['max_tokens']));
        }

        if (isset($params['logging_enabled'])) {
            update_option('ai_editor_assistant_logging_enabled', (bool) $params['logging_enabled']);
        }

        return $this->getSettings($request);
    }
}
