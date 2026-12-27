<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Ai;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;
use HiTechCloud\Ai\AiClient;
use HiTechCloud\Ai\HttpSender;

/** Registers the HiTechCloud AI Hub — AI Gateway client, facade alias, commands. */
final class AiServiceProvider extends BaseServiceProvider
{
    public const VERSION = '0.1.0';

    protected function configKey(): string
    {
        return 'hitechcloud-ai';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/../config/hitechcloud-ai.php';
    }

    protected function clientClass(): string
    {
        return AiClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/ai-laravel';
    }

    protected function packageVersion(): string
    {
        return self::VERSION;
    }

    protected function commandClasses(): array
    {
        return [Console\PingCommand::class, Console\EndpointsCommand::class];
    }

    protected function makeClient(Application $app, array $config): object
    {
        $options = ConfigRepository::clientOptions($config);
        $options['userAgent'] = 'laravel/' . $app->version();
        $sender = $this->optional($app, HttpSender::class);
        if ($sender instanceof HttpSender) {
            $options['sender'] = $sender;
        }

        return new AiClient($options);
    }
}
