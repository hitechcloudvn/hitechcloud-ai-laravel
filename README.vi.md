# HiTechCloud AI Hub — AI Gateway cho Laravel

[English](README.md)

Gói tích hợp Laravel cho [SDK PHP HiTechCloud AI Hub — AI Gateway](https://github.com/hitechcloudvn/hitechcloud-ai-sdk) (`hitechcloud/ai-sdk`), xây trên [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Yêu cầu: PHP 8.2+, Laravel 10, 11 hoặc 12 (khuyên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép).

## Cài đặt

Khi gói chưa lên Packagist, thêm repositories vào `composer.json` của ứng dụng:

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

Service provider và facade `HiTechCloudAi` được đăng ký tự động.

## Cấu hình

| Biến | Ý nghĩa |
| --- | --- |
| `HITECHCLOUD_AI_URL` | Địa chỉ API (mặc định `https://ai-hub.hitechcloud.vn/gateway/v1`) |
| `HITECHCLOUD_AI_KEY` | Khoá API |
| `HITECHCLOUD_AI_TIMEOUT`, `HITECHCLOUD_AI_MAX_RETRIES` | Thời gian chờ (30 giây) và số lần thử lại (3) |

## Sử dụng

```php
use HiTechCloud\Laravel\Ai\Facades\Ai;

$result = Ai::client()->models->listModels();
```

Lỗi là lớp con của `HiTechCloud\Ai\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Lệnh Artisan

```bash
php artisan hitechcloud:ai:ping        # kiểm tra cấu hình và kết nối
php artisan hitechcloud:ai:endpoints   # liệt kê 23 endpoint
php artisan hitechcloud:about
```

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

## Giấy phép

MIT, xem [LICENSE](LICENSE).
