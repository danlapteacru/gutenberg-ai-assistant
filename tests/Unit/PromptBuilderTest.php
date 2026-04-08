<?php

declare(strict_types=1);

namespace DanLapteacru\AiEditorAssistant\Tests\Unit;

use DanLapteacru\AiEditorAssistant\Api\PromptBuilder;
use InvalidArgumentException;
use WP_Mock;
use WP_Mock\Tools\TestCase;

class PromptBuilderTest extends TestCase
{
    private PromptBuilder $builder;

    public function setUp(): void
    {
        WP_Mock::setUp();
        $this->builder = new PromptBuilder();
    }

    public function tearDown(): void
    {
        WP_Mock::tearDown();
    }

    public function testRewriteReturnsCorrectStructure(): void
    {
        $result = $this->builder->build('rewrite', 'Hello world');

        $this->assertArrayHasKey('system', $result);
        $this->assertArrayHasKey('messages', $result);
        $this->assertCount(1, $result['messages']);
        $this->assertSame('user', $result['messages'][0]['role']);
        $this->assertSame('Hello world', $result['messages'][0]['content']);
    }

    public function testSummarizeSystemContainsSummarize(): void
    {
        $result = $this->builder->build('summarize', 'Some text');

        $this->assertStringContainsString('ummarize', $result['system']);
    }

    public function testExpandSystemContainsExpand(): void
    {
        $result = $this->builder->build('expand', 'Some text');

        $this->assertStringContainsString('xpand', $result['system']);
    }

    public function testToneWithProfessionalContainsTone(): void
    {
        $result = $this->builder->build('tone', 'Some text', 'professional');

        $this->assertStringContainsString('professional', $result['system']);
    }

    public function testToneWithNullThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->builder->build('tone', 'Some text', null);
    }

    public function testInvalidActionThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->builder->build('invalid_action', 'Some text');
    }

    public function testUserContentIsNeverInSystemPrompt(): void
    {
        $marker = 'UNIQUE_MARKER_' . bin2hex(random_bytes(8));

        $actions = [
            ['rewrite', null],
            ['summarize', null],
            ['expand', null],
            ['tone', 'professional'],
        ];

        foreach ($actions as [$action, $tone]) {
            $result = $this->builder->build($action, $marker, $tone);
            $this->assertStringNotContainsString(
                $marker,
                $result['system'],
                sprintf('User content leaked into system prompt for action "%s"', $action)
            );
        }
    }
}
