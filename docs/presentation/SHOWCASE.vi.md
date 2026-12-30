<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud AI Gateway cho Laravel"></p>

# Showcase: HiTechCloud AI Gateway cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Gọi mô hình của HiTechCloud AI Hub từ controller, job và lệnh Artisan trong Laravel.

Tải về: [PowerPoint](hitechcloud-ai-laravel-vi.pptx) · [PDF](hitechcloud-ai-laravel-vi.pdf)

## Bớt nối dây, vẫn client đó

| Trước đây | Với dự án này |
| --- | --- |
| Khoá AI và địa chỉ API lặp lại ở nhiều service | Một tệp cấu hình và một client dùng chung cho cả ứng dụng |
| Nơi nào cần là lại tự khởi tạo client PHP | Một singleton dùng qua dependency injection, facade hoặc container |
| Không biết cấu hình trên máy chủ mới đã đúng chưa | hitechcloud:ai:ping kiểm tra cấu hình và kết nối |

## Gói thêm gì vào Laravel

<img src="images/features-vi.png" alt="Chat và Responses; Ảnh và giọng nói; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan">

## Từ Composer đến lời gọi đầu tiên

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi">

## Các gói và tệp liên quan

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/ai-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/ai-sdk | Client PHP với 23 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-ai.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Cài đặt và kiểm tra

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Thêm khoá vào .env
3. Chạy lệnh ping
4. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/ai-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-ai-config

# .env
HITECHCLOUD_AI_KEY=...

php artisan hitechcloud:ai:ping
php artisan hitechcloud:ai:endpoints
```

## Cần lưu ý

- **Đang triển khai.** Gateway vẫn đang triển khai, hãy kiểm tra khoá của bạn dùng được mô hình nào trước khi phụ thuộc vào nó
- **Chưa có trong SDK.** Sửa ảnh, chép lời và dịch âm thanh chưa được sinh; hãy dùng phương thức request chung
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-ai-laravel-vi.pdf)
