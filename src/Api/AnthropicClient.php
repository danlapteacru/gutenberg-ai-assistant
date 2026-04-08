<?php

declare(strict_types=1);

namespace DanLapteacru\AiEditorAssistant\Api;

use WP_Error;

class AnthropicClient
{
    private const API_URL = 'https://api.anthropic.com/v1/messages';
    private const API_VERSION = '2023-06-01';
    private const TIMEOUT = 30;

    private string $apiKey;
    private string $model;
    private int $maxTokens;

    public function __construct(string $apiKey, string $model = 'claude-sonnet-4-6', int $maxTokens = 2000)
    {
        $this->apiKey = $apiKey;
        $this->model = $model;
        $this->maxTokens = $maxTokens;
    }

    /**
     * Send a message to the Anthropic API.
     *
     * @param string $system   System prompt.
     * @param array  $messages Messages array.
     *
     * @return array{content: string, input_tokens: int, output_tokens: int}|WP_Error
     */
    public function sendMessage(string $system, array $messages): array|WP_Error
    {
        $body = wp_json_encode([
            'model'      => $this->model,
            'max_tokens' => $this->maxTokens,
            'system'     => $system,
            'messages'   => $messages,
        ]);

        if ($body === false) {
            return new WP_Error(
                'ai_assistant_encode_error',
                __('Failed to encode request body.', 'ai-editor-assistant')
            );
        }

        $response = wp_remote_post(self::API_URL, [
            'timeout' => self::TIMEOUT,
            'headers' => [
                'Content-Type'     => 'application/json',
                'x-api-key'        => $this->apiKey,
                'anthropic-version' => self::API_VERSION,
            ],
            'body'    => $body,
        ]);

        if (is_wp_error($response)) {
            return new WP_Error(
                'ai_assistant_request_failed',
                __('Failed to connect to AI service.', 'ai-editor-assistant')
            );
        }

        $code = wp_remote_retrieve_response_code($response);
        $responseBody = wp_remote_retrieve_body($response);
        $data = json_decode($responseBody, true);

        if ($code !== 200 || ! is_array($data)) {
            $message = $data['error']['message'] ?? __('Unknown API error.', 'ai-editor-assistant');
            return new WP_Error('ai_assistant_api_error', $message);
        }

        $content = $data['content'][0]['text'] ?? '';
        $inputTokens = $data['usage']['input_tokens'] ?? 0;
        $outputTokens = $data['usage']['output_tokens'] ?? 0;

        return [
            'content'       => $content,
            'input_tokens'  => (int) $inputTokens,
            'output_tokens' => (int) $outputTokens,
        ];
    }
}
