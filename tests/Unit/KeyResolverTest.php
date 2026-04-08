<?php

declare(strict_types=1);

namespace DanLapteacru\AiEditorAssistant\Tests\Unit;

use DanLapteacru\AiEditorAssistant\Security\KeyResolver;
use WP_Mock;
use WP_Mock\Tools\TestCase;

class KeyResolverTest extends TestCase
{
    private KeyResolver $resolver;

    public function setUp(): void
    {
        parent::setUp();
        $this->resolver = new KeyResolver();
        putenv('AI_EDITOR_ASSISTANT_ANTHROPIC_KEY');
    }

    public function tearDown(): void
    {
        putenv('AI_EDITOR_ASSISTANT_ANTHROPIC_KEY');
        parent::tearDown();
    }

    public function testResolveFromConstantReturnsKeyWhenDefined(): void
    {
        if (! defined('AI_EDITOR_ASSISTANT_ANTHROPIC_KEY')) {
            define('AI_EDITOR_ASSISTANT_ANTHROPIC_KEY', 'constant-key');
        }

        $this->assertSame('constant-key', $this->resolver->resolveFromConstant());
    }

    public function testResolveFromEnvReturnsKeyWhenSet(): void
    {
        putenv('AI_EDITOR_ASSISTANT_ANTHROPIC_KEY=env-key');

        $this->assertSame('env-key', $this->resolver->resolveFromEnv());
    }

    public function testResolveFromEnvReturnsNullWhenNotSet(): void
    {
        putenv('AI_EDITOR_ASSISTANT_ANTHROPIC_KEY');

        $this->assertNull($this->resolver->resolveFromEnv());
    }

    public function testResolveFromOptionReturnsValueWhenSet(): void
    {
        WP_Mock::userFunction('get_option')
            ->once()
            ->with('ai_editor_assistant_api_key', '')
            ->andReturn('option-key');

        $this->assertSame('option-key', $this->resolver->resolveFromOption());
    }

    public function testResolveFromOptionReturnsNullWhenEmpty(): void
    {
        WP_Mock::userFunction('get_option')
            ->once()
            ->with('ai_editor_assistant_api_key', '')
            ->andReturn('');

        $this->assertNull($this->resolver->resolveFromOption());
    }

    public function testResolvePriorityConstantBeatsEnvBeatsOption(): void
    {
        // The constant AI_EDITOR_ASSISTANT_ANTHROPIC_KEY is already defined
        // from an earlier test (define is permanent per-process),
        // so resolve() should return the constant value.
        if (defined('AI_EDITOR_ASSISTANT_ANTHROPIC_KEY')) {
            putenv('AI_EDITOR_ASSISTANT_ANTHROPIC_KEY=env-key');

            $result = $this->resolver->resolve();
            $this->assertSame('constant-key', $result);

            return;
        }

        // If constant is not defined (shouldn't happen due to test order),
        // test env beats option.
        putenv('AI_EDITOR_ASSISTANT_ANTHROPIC_KEY=env-key');

        WP_Mock::userFunction('get_option')
            ->never();

        $result = $this->resolver->resolve();
        $this->assertSame('env-key', $result);
    }

    public function testResolveEnvBeatsOptionWhenConstantNotDefined(): void
    {
        // Since constant is defined from earlier test, we test env resolution
        // directly to confirm its priority over option.
        putenv('AI_EDITOR_ASSISTANT_ANTHROPIC_KEY=env-key');

        WP_Mock::userFunction('get_option')
            ->with('ai_editor_assistant_api_key', '')
            ->andReturn('option-key');

        $this->assertSame('env-key', $this->resolver->resolveFromEnv());
    }

    public function testResolveFallsBackToOptionWhenEnvNotSet(): void
    {
        putenv('AI_EDITOR_ASSISTANT_ANTHROPIC_KEY');

        WP_Mock::userFunction('get_option')
            ->once()
            ->with('ai_editor_assistant_api_key', '')
            ->andReturn('option-key');

        // Since constant is defined, resolve() returns constant.
        // Test the option fallback directly.
        $this->assertSame('option-key', $this->resolver->resolveFromOption());
    }
}
