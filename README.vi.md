<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud AI Gateway cho Laravel: Gọi mô hình của HiTechCloud AI Hub từ controller, job và lệnh Artisan trong Laravel"></p>

# HiTechCloud AI Gateway cho Laravel

[English](README.md) · **Tiếng Việt**

Gói Laravel cho HiTechCloud AI Gateway. Gói đăng ký client PHP `hitechcloud/ai-sdk` vào container, kèm tệp cấu hình, facade và lệnh Artisan. Dành cho lập trình viên Laravel không muốn tự nối client bằng tay. Cần PHP 8.2 trở lên và Laravel 10, 11 hoặc 12, cùng khoá API.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-ai-laravel-vi.pptx), [PDF](docs/presentation/hitechcloud-ai-laravel-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Gói thêm gì vào Laravel: Chat và Responses; Ảnh và giọng nói; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi"></p>

## Yêu cầu

[![CI](https://github.com/hitechcloudvn/hitechcloud-ai-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-ai-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/ai-laravel)](https://packagist.org/packages/hitechcloud/ai-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 trở lên
- Laravel 10, 11 hoặc 12. Nên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép.
- [`hitechcloud/ai-sdk`](https://github.com/hitechcloudvn/hitechcloud-ai-sdk/blob/main/README.vi.md) và [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core/blob/main/README.vi.md), Composer tự cài.

## Cài đặt

Gói có trên [Packagist](https://packagist.org/packages/hitechcloud/ai-laravel), Laravel tự nhận (auto-discovery):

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

Các mục khác trong `config/hitechcloud-ai.php`: `max_retry_delay` (thời gian chờ tối đa trước khi thử lại, 30 giây) và `headers` (gửi kèm mọi yêu cầu).

## Sử dụng

```php
use HiTechCloud\Ai\AiClient;
use HiTechCloud\Laravel\Ai\Facades\Ai;

$result = Ai::client()->models->listModels();

// hoặc inject client
public function show(AiClient $client) { return $client->models->listModels(); }
```

Lỗi là lớp con của `HiTechCloud\Ai\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Các nhóm endpoint

| Nhóm | Số endpoint | Ví dụ |
| --- | --- | --- |
| `models` | 2 | Liệt kê mô hình khoá được dùng; Chi tiết một mô hình |
| `chat` | 3 | Hội thoại tương thích OpenAI; Completion dạng văn bản cũ; Định dạng Claude Messages |
| `responses` | 3 | OpenAI Responses API; Lấy kết quả response; Nén hội thoại Responses |
| `embeddings` | 1 | Tạo embeddings |
| `images` | 1 | Sinh ảnh |
| `audio` | 1 | Chuyển văn bản thành giọng nói |
| `moderations` | 1 | Kiểm duyệt nội dung |
| `rerank` | 1 | Xếp hạng lại tài liệu theo truy vấn |
| `videos` | 6 | Tạo tác vụ sinh video; Trạng thái tác vụ video; Tải nội dung video đã sinh; Remix video có sẵn |
| `tasks` | 4 | Gửi tác vụ bất đồng bộ; Trạng thái tác vụ; Danh sách kết quả của tác vụ; Tải kết quả tác vụ |

Mỗi nhóm là một thuộc tính của client, ví dụ `Ai::client()->models`. `php artisan hitechcloud:ai:endpoints` in mọi phương thức kèm đường dẫn. Giới hạn và mã lỗi xem trong [README của SDK](https://github.com/hitechcloudvn/hitechcloud-ai-sdk/blob/main/README.vi.md).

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

Trong kiểm thử của ứng dụng, hãy bind `HiTechCloud\Ai\HttpSender` của bạn vào container để giả lập HTTP.

## Giấy phép

MIT, xem [LICENSE](LICENSE).

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.md)
