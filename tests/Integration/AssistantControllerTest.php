<?php

declare(strict_types=1);

namespace DanLapteacru\AiEditorAssistant\Tests\Integration;

use WP_REST_Request;
use WP_REST_Server;
use WP_UnitTestCase;

class AssistantControllerTest extends WP_UnitTestCase
{
    private WP_REST_Server $server;

    public function set_up(): void
    {
        parent::set_up();

        global $wp_rest_server;
        $this->server = $wp_rest_server = new WP_REST_Server();
        do_action('rest_api_init');
    }

    public function tear_down(): void
    {
        global $wp_rest_server;
        $wp_rest_server = null;
        parent::tear_down();
    }

    public function test_assist_requires_authentication(): void
    {
        wp_set_current_user(0);

        $request = new WP_REST_Request('POST', '/ai-editor-assistant/v1/assist');
        $request->set_body_params([
            'action' => 'rewrite',
            'text'   => 'Test text.',
        ]);

        $response = $this->server->dispatch($request);
        $this->assertSame(403, $response->get_status());
    }

    public function test_assist_requires_edit_posts_capability(): void
    {
        $subscriber = self::factory()->user->create(['role' => 'subscriber']);
        wp_set_current_user($subscriber);

        $request = new WP_REST_Request('POST', '/ai-editor-assistant/v1/assist');
        $request->set_body_params([
            'action' => 'rewrite',
            'text'   => 'Test text.',
        ]);

        $response = $this->server->dispatch($request);
        $this->assertSame(403, $response->get_status());
    }

    public function test_usage_endpoint_returns_usage_data(): void
    {
        $editor = self::factory()->user->create(['role' => 'editor']);
        wp_set_current_user($editor);

        $request = new WP_REST_Request('GET', '/ai-editor-assistant/v1/usage');
        $response = $this->server->dispatch($request);

        $this->assertSame(200, $response->get_status());
        $data = $response->get_data();
        $this->assertArrayHasKey('used', $data);
        $this->assertArrayHasKey('limit', $data);
        $this->assertArrayHasKey('resets_at', $data);
    }

    public function test_settings_requires_admin(): void
    {
        $editor = self::factory()->user->create(['role' => 'editor']);
        wp_set_current_user($editor);

        $request = new WP_REST_Request('GET', '/ai-editor-assistant/v1/settings');
        $response = $this->server->dispatch($request);

        $this->assertSame(403, $response->get_status());
    }
}
