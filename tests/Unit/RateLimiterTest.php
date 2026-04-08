<?php

declare(strict_types=1);

namespace DanLapteacru\AiEditorAssistant\Tests\Unit;

use DanLapteacru\AiEditorAssistant\Security\RateLimiter;
use WP_Mock;
use WP_Mock\Tools\TestCase;

class RateLimiterTest extends TestCase
{
    public function setUp(): void
    {
        WP_Mock::setUp();
    }

    public function tearDown(): void
    {
        WP_Mock::tearDown();
    }

    public function testIsAllowedReturnsTrueWhenUnderLimit(): void
    {
        WP_Mock::userFunction('get_transient', [
            'args'   => ['ai_assistant_rate_1'],
            'return' => 10,
        ]);

        $limiter = new RateLimiter(30);
        $this->assertTrue($limiter->isAllowed(1));
    }

    public function testIsAllowedReturnsFalseWhenAtLimit(): void
    {
        WP_Mock::userFunction('get_transient', [
            'args'   => ['ai_assistant_rate_1'],
            'return' => 30,
        ]);

        $limiter = new RateLimiter(30);
        $this->assertFalse($limiter->isAllowed(1));
    }

    public function testIncrementCreatesTransientWhenNoneExists(): void
    {
        WP_Mock::userFunction('get_transient', [
            'args'   => ['ai_assistant_rate_1'],
            'return' => false,
        ]);

        WP_Mock::userFunction('set_transient', [
            'args'  => ['ai_assistant_rate_1', 1, 3600],
            'times' => 1,
        ]);

        $limiter = new RateLimiter();
        $limiter->increment(1);

        $this->assertConditionsMet();
    }

    public function testIncrementIncrementsExistingCount(): void
    {
        WP_Mock::userFunction('get_transient', [
            'args'   => ['ai_assistant_rate_1'],
            'return' => 5,
        ]);

        WP_Mock::userFunction('set_transient', [
            'args'  => ['ai_assistant_rate_1', 6, 3600],
            'times' => 1,
        ]);

        $limiter = new RateLimiter();
        $limiter->increment(1);

        $this->assertConditionsMet();
    }

    public function testGetUsageReturnsCurrentCountAndLimit(): void
    {
        WP_Mock::userFunction('get_transient', [
            'args'   => ['ai_assistant_rate_1'],
            'return' => 15,
        ]);

        $limiter = new RateLimiter(30);
        $usage = $limiter->getUsage(1);

        $this->assertSame(15, $usage['used']);
        $this->assertSame(30, $usage['limit']);
        $this->assertArrayHasKey('resets_at', $usage);
    }

    public function testGetUsageReturnsZeroWhenNoTransientExists(): void
    {
        WP_Mock::userFunction('get_transient', [
            'args'   => ['ai_assistant_rate_1'],
            'return' => false,
        ]);

        $limiter = new RateLimiter(30);
        $usage = $limiter->getUsage(1);

        $this->assertSame(0, $usage['used']);
        $this->assertSame(30, $usage['limit']);
    }
}
