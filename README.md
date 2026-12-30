<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud AI Gateway for Laravel: Call HiTechCloud AI Hub models from controllers, jobs and commands in Laravel"></p>

# HiTechCloud AI Gateway for Laravel

**English** · [Tiếng Việt](README.vi.md)

Laravel package for HiTechCloud AI Gateway. It registers the PHP client `hitechcloud/ai-sdk` in the container and adds a config file, a facade and Artisan commands. For Laravel developers who do not want to wire the client by hand. Needs PHP 8.2 or newer and Laravel 10, 11 or 12, plus an API key.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-ai-laravel-en.pptx), [PDF](docs/presentation/hitechcloud-ai-laravel-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="What the package adds to Laravel: Chat and responses; Images and speech; Client from the container; One config file; Typed exceptions; Artisan commands"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Install → Configure → Call → Handle errors"></p>

## Requirements

[![CI](https://github.com/hitechcloudvn/hitechcloud-ai-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-ai-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/ai-laravel)](https://packagist.org/packages/hitechcloud/ai-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 or newer
- Laravel 10, 11 or 12. Use Laravel 12 if you can: versions 10 and 11 are end of life and have unpatched security advisories, so Composer blocks them unless you allow it.
- [`hitechcloud/ai-sdk`](https://github.com/hitechcloudvn/hitechcloud-ai-sdk) and [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core), both installed by Composer.

## Installation

The package is on [Packagist](https://packagist.org/packages/hitechcloud/ai-laravel) and is discovered automatically by Laravel:

```bash
composer require hitechcloud/ai-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-ai-config
```

The service provider and the `HiTechCloudAi` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_AI_URL` | API base URL (default `https://ai-hub.hitechcloud.vn/gateway/v1`) |
| `HITECHCLOUD_AI_KEY` | API key |
| `HITECHCLOUD_AI_TIMEOUT`, `HITECHCLOUD_AI_MAX_RETRIES` | Timeout (30 s) and retries (3) |

Other keys in `config/hitechcloud-ai.php`: `max_retry_delay` (longest wait before a retry, 30 s) and `headers` (sent with every request).

## Usage

```php
use HiTechCloud\Ai\AiClient;
use HiTechCloud\Laravel\Ai\Facades\Ai;

$result = Ai::client()->models->listModels();

// or inject the client
public function show(AiClient $client) { return $client->models->listModels(); }
```

Errors are `HiTechCloud\Ai\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Available endpoint groups

| Group | Endpoints | Examples |
| --- | --- | --- |
| `models` | 2 | List models this API key may use; Retrieve one model |
| `chat` | 3 | OpenAI-compatible chat completion; Legacy text completion; Anthropic Claude Messages API format |
| `responses` | 3 | OpenAI Responses API; Retrieve a response; Responses compaction |
| `embeddings` | 1 | Create embeddings |
| `images` | 1 | Generate images |
| `audio` | 1 | Text to speech |
| `moderations` | 1 | Moderation check |
| `rerank` | 1 | Rerank documents against a query |
| `videos` | 6 | Create a video generation task; Get a video task; Download generated video content; Remix an existing video |
| `tasks` | 4 | Submit an async plugin task; Get async task; List task artifacts; Download task artifact |

Each group is a property of the client, for example `Ai::client()->models`. `php artisan hitechcloud:ai:endpoints` prints every method with its path. Limits and error codes are described in the [SDK README](https://github.com/hitechcloudvn/hitechcloud-ai-sdk#readme).

## Artisan

```bash
php artisan hitechcloud:ai:ping        # check configuration and connectivity
php artisan hitechcloud:ai:endpoints   # list the 23 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\Ai\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
