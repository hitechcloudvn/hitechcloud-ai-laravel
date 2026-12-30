<p align="center"><img src="images/banner-en.png" alt="HiTechCloud AI Gateway for Laravel"></p>

# HiTechCloud AI Gateway for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Call HiTechCloud AI Hub models from controllers, jobs and commands in Laravel.

Download: [PowerPoint](hitechcloud-ai-laravel-en.pptx) · [PDF](hitechcloud-ai-laravel-en.pdf)

## Less wiring, same client

| Before | With this project |
| --- | --- |
| The AI key and base URL are repeated in several services | One config file and one shared client for the whole application |
| The PHP client is built by hand in every place that needs it | One singleton, available by injection, facade or container |
| Nobody knows if the settings on the new server are right | hitechcloud:ai:ping checks configuration and connection |

## What the package adds to Laravel

<img src="images/features-en.png" alt="Chat and responses; Images and speech; Client from the container; One config file; Typed exceptions; Artisan commands">

## From Composer to the first call

<img src="images/flow-en.png" alt="Install → Configure → Call → Handle errors">

## Packages and files involved

| Part | What it does |
| --- | --- |
| hitechcloud/ai-laravel | This package: provider, facade, config file and commands |
| hitechcloud/ai-sdk | PHP client with 23 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-ai.php | Published configuration, every value can come from .env |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Install and check

1. Require the package with Composer and publish the config file
2. Add the credentials to .env
3. Run the ping command
4. Inject the client where you need it

```bash
composer require hitechcloud/ai-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-ai-config

# .env
HITECHCLOUD_AI_KEY=...

php artisan hitechcloud:ai:ping
php artisan hitechcloud:ai:endpoints
```

## Keep in mind

- **Still in rollout.** The gateway is being rolled out, so check which models your key can use before you build on one
- **Not in the SDK.** Image editing, transcription and audio translation are not generated; use the generic request method
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-ai-laravel-en.pdf)
