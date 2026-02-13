# QR Generate (endroid/qr-code)

## Cài đặt

**Cách 1 – đã có Composer:**

```bash
composer require endroid/qr-code
```

**Cách 2 – chưa cài Composer:** tải `composer.phar` rồi chạy bằng PHP:

```bash
curl -sS https://getcomposer.org/installer | php
php composer.phar require endroid/qr-code
```

Thư mục `uploads/qr` đã tạo. Nếu cần:

```bash
mkdir -p uploads/qr && chmod 777 uploads/qr
```

## Chạy local

```bash
php -S localhost:8000
```

Gọi API: `POST http://localhost:8000/generate.php`

## Test curl

```bash
curl -X POST http://localhost:8000/generate.php \
  -H "Content-Type: application/json" \
  -d '{"contents": "https://viadee.de", "size": 400, "format": "png"}'
```

Có logo:

```bash
curl -X POST http://localhost:8000/generate.php \
  -H "Content-Type: application/json" \
  -d '{"contents": "https://viadee.de", "size": 400, "logo": "https://example.com/logo.png", "format": "png"}'
```

Response: `{"path": "/uploads/qr/xxx.png"}`
