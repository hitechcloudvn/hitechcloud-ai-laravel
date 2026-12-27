# HiTechCloud AI Hub — AI Gateway for Laravel

[Tiếng Việt](README.vi.md)

Laravel integration for the [HiTechCloud AI Hub — AI Gateway PHP SDK](https://github.com/hitechcloudvn/hitechcloud-ai-sdk) (`hitechcloud/ai-sdk`), built on [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Requirements: PHP 8.2+, Laravel 10, 11 or 12 (Laravel 12 recommended: 10 and 11 are end-of-life and have unpatched security advisories, so Composer blocks them unless you allow it).

## Installation

Until the packages are published on Packagist, add the repositories to your application's `composer.json`:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-ai-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-ai-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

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

## Usage

```php
use HiTechCloud\Ai\AiClient;
use HiTechCloud\Laravel\Ai\Facades\Ai;

$result = Ai::client()->models->listModels();

// or inject the client
public function show(AiClient $client) { return $client->models->listModels(); }
```

Errors are `HiTechCloud\Ai\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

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
