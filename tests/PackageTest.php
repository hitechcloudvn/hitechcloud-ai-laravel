<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Ai\Tests;

use HiTechCloud\Laravel\Ai\Console\EndpointsCommand;
use HiTechCloud\Laravel\Ai\Facades\Ai;
use HiTechCloud\Ai\AiClient;
use HiTechCloud\Ai\Exception\NotFoundError;

final class PackageTest extends TestCase
{
    public function testClientIsBoundFromConfig(): void
    {
        $client = $this->app->make(AiClient::class);
        self::assertSame($client, $this->app->make('hitechcloud-ai'));
        self::assertSame($client, Ai::client());
        self::assertSame('https://api.example.test/v1', $client->transport->baseUrl);
    }

    public function testRequestsGoThroughTheFakeSender(): void
    {
        Ai::client()->models->listModels();
        self::assertSame('/v1/models', parse_url($this->sender->calls[0]['url'], PHP_URL_PATH));
        self::assertSame('GET', $this->sender->calls[0]['method']);
        self::assertStringContainsString('laravel/', $this->sender->calls[0]['headers']['User-Agent']);
        self::assertSame('Bearer test_key', $this->sender->calls[0]['headers']['Authorization']);
    }

    public function testApiErrorsAreTyped(): void
    {
        $this->useSender(new MockSender(404, '{"error":{"code":"not_found","message":"missing"}}'));
        $this->expectException(NotFoundError::class);
        Ai::request('GET', '/missing');
    }

    public function testEndpointsCommand(): void
    {
        self::assertCount(23, EndpointsCommand::ENDPOINTS);
        $this->artisan('hitechcloud:ai:endpoints')
            ->expectsOutputToContain('/models')
            ->assertExitCode(0);
    }

    public function testPingCommand(): void
    {
        $this->artisan('hitechcloud:ai:ping')->expectsOutputToContain('https://api.example.test/v1')->assertExitCode(0);
        self::assertCount(1, $this->sender->calls);
    }

    public function testPingCommandFailsOnApiError(): void
    {
        $this->useSender(new MockSender(401, '{"error":"invalid_signature"}'));
        $this->artisan('hitechcloud:ai:ping')->assertExitCode(1);
    }

    public function testAboutCommandListsThePackage(): void
    {
        $this->artisan('hitechcloud:about')->expectsOutputToContain('hitechcloud/ai-laravel')->assertExitCode(0);
    }
}
