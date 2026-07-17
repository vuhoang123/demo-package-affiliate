# Demo Package Affiliate

Private Laravel package demo cho Affiliate Module. Package sở hữu database schema Affiliate, models, relationships, business services, backend routes/controllers và UI `affiliate-management`.

Bản demo hiện cung cấp hai màn dùng được ngay:

- `My Profile`: thông tin affiliate, rank, commission rate, balance, referral link và đổi mật khẩu.
- `Order List`: danh sách order đã gắn với affiliate, search, filter status và pagination server-side.

Package sở hữu UI dành cho affiliate tại `affiliate-management`. UI quản trị affiliate dành cho nhân viên trong admin của project host không thuộc demo này; phần đó sẽ được agent skill triển khai sau theo design system của từng project.

## 1. Kiến trúc

Package sở hữu ba bảng:

```text
affiliate_ranks
       |
       v
affiliates -------- affiliate_order_links -------- orders của host
    |
    v
users của host
```

`affiliate_order_links` được dùng thay vì thêm `affiliate_id` trực tiếp vào bảng `orders`. Vì vậy package không cần sửa migration order của host và có thể rollback an toàn hơn.

Package mặc định dùng:

- `App\Models\User` làm user model.
- `App\Models\Order` làm order model.
- Bảng `users` của host.
- Các cột order: `code`, `email`, `status`, `total`, `created_at`.

Tất cả mapping trên có thể đổi trong `config/affiliate.php`.

## 2. Yêu cầu

- PHP 8.1 trở lên.
- Laravel 10, 11 hoặc 12.
- User model dùng primary key dạng unsigned big integer.
- Order model kế thừa `Illuminate\Database\Eloquent\Model`.
- Host đã có authentication hoạt động.

Package không yêu cầu Tailwind, DataTables, QR library hoặc JavaScript framework.

## 3. Cài package

Chỉ chọn một trong hai cách dưới đây:

- Dùng mục 3.1 khi cài package vào target thông thường.
- Dùng mục 3.2 thay cho mục 3.1 khi đang phát triển package ở local.

Không thực hiện đồng thời cả hai cách.

### 3.1. Cài từ private GitHub repository

Thêm VCS repository vào project target:

```bash
composer config repositories.demo-package-affiliate vcs https://github.com/vuhoang123/demo-package-affiliate.git
```

Cài package từ branch `main`:

```bash
composer require vuhoang123/demo-package-affiliate:dev-main
```

Nếu repository là private, cấu hình GitHub token cho Composer:

```bash
composer config --global github-oauth.github.com YOUR_GITHUB_TOKEN
```

Không commit token vào `composer.json`, `.env` hoặc source code.

Laravel package discovery sẽ tự đăng ký:

```php
OneDigi\Affiliate\AffiliateServiceProvider::class
```

Chỉ thêm provider thủ công nếu project đã tắt package discovery.

### 3.2. Cài bằng local path để phát triển package

Giả sử package và target project cùng nằm trong `E:\Workspaces`:

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "../demo-package-affiliate",
            "options": {
                "symlink": true
            }
        }
    ]
}
```

Sau đó chạy:

```bash
composer require vuhoang123/demo-package-affiliate:@dev
```

## 4. Publish config và assets

Phải publish config trước khi migrate để package đọc đúng user table và model của target:

```bash
php artisan vendor:publish --tag=affiliate-config
php artisan vendor:publish --tag=affiliate-assets --force
```

Kết quả:

```text
config/affiliate.php
public/vendor/affiliate/affiliate.css
public/vendor/affiliate/affiliate.js
```

Views vẫn nằm trong package và được version cùng package. Package không publish views sang host để tránh view cũ bị lệch sau khi update.

## 5. Config bắt buộc

Mở `config/affiliate.php` và kiểm tra tối thiểu các phần sau.

### 5.1. Models

```php
'models' => [
    'user' => App\Models\User::class,
    'order' => App\Models\Order::class,
],
```

### 5.2. Tables

```php
'tables' => [
    'users' => 'users',
    'affiliate_ranks' => 'affiliate_ranks',
    'affiliates' => 'affiliates',
    'affiliate_order_links' => 'affiliate_order_links',
],
```

`tables.users` phải đúng trước khi chạy migration vì `affiliates.user_id` có foreign key đến bảng này.

### 5.3. User columns

```php
'user_columns' => [
    'name' => 'name',
    'email' => 'email',
    'phone' => 'phone',
    'password' => 'password',
],
```

`password` được dùng bởi form đổi mật khẩu trên My Profile.

### 5.4. Order columns

```php
'order_columns' => [
    'code' => 'code',
    'email' => 'email',
    'status' => 'status',
    'amount' => 'total',
    'created_at' => 'created_at',
],
```

Nếu target dùng `paid_amount` thay cho `total`, đổi:

```php
'amount' => 'paid_amount',
```

### 5.5. Order statuses

```php
'order_statuses' => [
    1 => 'Pending payment',
    2 => 'In progress',
    3 => 'Completed',
    4 => 'Canceled',
    5 => 'Refunded',
],
```

Keys phải giống giá trị thực tế trong cột status của target.

### 5.6. Middleware và auth guard

Mặc định:

```php
'middleware' => ['web', 'auth'],
'auth_guard' => null,
```

Nếu target dùng guard riêng:

```php
'middleware' => ['web', 'auth:affiliate'],
'auth_guard' => 'affiliate',
```

### 5.7. Referral URL

Thêm vào `.env`:

```dotenv
AFFILIATE_CLIENT_URL=https://client.example.com
```

Config mặc định tạo URL dạng:

```text
https://client.example.com/ref/AFFILIATE_CODE
```

Có thể thay đổi path:

```php
'referral_path' => '/partner/{code}',
```

### 5.8. Branding UI

Có thể config qua `.env`:

```dotenv
AFFILIATE_BRAND="Skyservice Affiliate"
AFFILIATE_LOGO_URL=https://example.com/logo.png
AFFILIATE_PRIMARY_COLOR=#e73121
AFFILIATE_CURRENCY=USD
```

UI `My Profile` và `Order List` giữ cùng cấu trúc với Affiliate Portal của eVisa. Project host chỉ cần cấu hình logo và primary color; toàn bộ vị trí dùng màu thương hiệu sẽ lấy từ `AFFILIATE_PRIMARY_COLOR`.

## 6. Chạy migrations và seed rank demo

Sau khi hoàn tất config:

```bash
php artisan migrate
```

Migrations tạo:

- `affiliate_ranks`.
- `affiliates`.
- `affiliate_order_links`.

Seed rank mặc định từ `config('affiliate.default_ranks')`:

```bash
php artisan db:seed --class="OneDigi\Affiliate\Database\Seeders\AffiliateRankSeeder"
```

Giá trị rank trong package chỉ là dữ liệu demo. Hãy sửa `default_ranks` theo nghiệp vụ target trước khi seed.

## 7. Thêm relationships vào model host

### 7.1. User model

```php
<?php

namespace App\Models;

use OneDigi\Affiliate\Concerns\HasAffiliate;

class User extends Authenticatable
{
    use HasAffiliate;
}
```

Sau đó có thể dùng:

```php
$user->affiliate;
```

### 7.2. Order model

```php
<?php

namespace App\Models;

use OneDigi\Affiliate\Concerns\HasAffiliateAttribution;

class Order extends Model
{
    use HasAffiliateAttribution;
}
```

Sau đó có thể dùng:

```php
$order->affiliateLink;
$order->affiliate;
```

Nếu target đã có method `affiliate()`, không thêm trait này. Package vẫn hoạt động thông qua `AffiliateManager` và màn Order List vẫn đọc từ `affiliate_order_links`.

## 8. Tạo affiliate cho user

Inject hoặc resolve `AffiliateManager`:

```php
use OneDigi\Affiliate\Services\AffiliateManager;

$affiliate = app(AffiliateManager::class)->createForUser($user, [
    'rank_id' => $rankId,
    'company_name' => 'Demo Company',
    'company_website' => 'https://example.com',
    'bonus_rate' => 1.5,
    'is_active' => true,
]);
```

Function này:

- Tạo một affiliate cho user nếu chưa tồn tại.
- Sinh `ref_code` unique.
- Dùng active rank có `min_earned` thấp nhất nếu không truyền `rank_id`.
- Update các field được truyền nếu affiliate đã tồn tại.
- Chạy trong database transaction.

Mỗi user chỉ có tối đa một affiliate do unique constraint trên `affiliates.user_id`.

## 9. Resolve referral code

Khi client gửi referral code lên backend:

```php
use OneDigi\Affiliate\Services\AffiliateManager;

$manager = app(AffiliateManager::class);
$affiliate = $manager->findActiveByRefCode($request->string('ref_code'));
```

Function chỉ trả về affiliate đang active.

Package demo không tự quản lý cookie hoặc click tracking. Target frontend chịu trách nhiệm giữ referral code và gửi lại khi tạo order.

## 10. Link order với affiliate

Sau khi order đã được lưu:

```php
if ($affiliate) {
    app(AffiliateManager::class)->linkOrder($affiliate, $order);
}
```

Một order chỉ được link với một affiliate. Nếu gọi lại với affiliate khác, record link hiện tại sẽ được cập nhật.

Khi cần xóa attribution:

```php
app(AffiliateManager::class)->unlinkOrder($order);
```

Nên đặt `linkOrder()` tại service tạo order hoặc nơi backend đã xác nhận referral code hợp lệ. Không tin `affiliate_id` do client gửi trực tiếp.

## 11. Commission calculator

Package demo cung cấp hai công thức dùng chung.

### 11.1. Commission lần đầu

```text
commission = (paid_amount - government_fee) x (rank_rate - discount_rate)
             ----------------------------------------------------------
                              (1 - discount_rate)
```

```php
use OneDigi\Affiliate\Services\CommissionCalculator;

$commission = app(CommissionCalculator::class)->initialCommission(
    paidAmount: 100,
    governmentFee: 20,
    rankPercent: 10,
    discountPercent: 5,
);

// 4.21
```

### 11.2. Commission cho payment bổ sung

```text
commission = paid_amount x (rank_rate - discount_rate)
             -----------------------------------------
                         (1 - discount_rate)
```

```php
$commission = app(CommissionCalculator::class)->additionalPaymentCommission(
    paidAmount: 100,
    rankPercent: 10,
    discountPercent: 5,
);

// 5.26
```

`rankPercent` và `discountPercent` dùng percentage value: truyền `10` cho 10%, không truyền `0.10`.

Calculator chỉ trả về số tiền đã round theo `money_precision`. Việc tạo ledger và chống duplicate payment event chưa thuộc phạm vi demo này.

## 12. Affiliate-management UI

Sau khi login bằng user đã có affiliate:

```text
GET /affiliate-management
GET /affiliate-management/profile
PUT /affiliate-management/profile/password
GET /affiliate-management/orders
```

Named routes:

```text
affiliate-management.index
affiliate-management.profile.show
affiliate-management.profile.password
affiliate-management.orders.index
```

User đã login nhưng không có record trong `affiliates` sẽ nhận HTTP 403.

### My Profile

Hiển thị:

- Tên, email và phone từ user model.
- Rank và effective commission rate.
- Available balance.
- Referral link, copy link và QR code có thể download.
- Modal đổi mật khẩu có kiểm tra current password.

### Order List

Hiển thị order được map trong `affiliate_order_links`:

- Order ID/code.
- Customer email.
- Created date.
- Amount.
- Affiliate commission rate.
- Order status.
- Search theo ID, code hoặc email.
- Filter theo status.
- Pagination server-side.

Order List không nhận `affiliate_id` từ request. Affiliate luôn được resolve từ authenticated user.

## 13. Đổi route prefix

```php
'route_prefix' => 'partner',
'route_name_prefix' => 'partner.',
```

Khi đổi `route_name_prefix`, package views tự dùng prefix mới.

Sau khi đổi config:

```bash
php artisan optimize:clear
```

## 14. Update package

```bash
composer update vuhoang123/demo-package-affiliate
php artisan migrate
php artisan vendor:publish --tag=affiliate-assets --force
php artisan optimize:clear
```

Không cần publish lại views vì views được load trực tiếp từ package.

Nếu version mới thêm config key, so sánh file `vendor/vuhoang123/demo-package-affiliate/config/affiliate.php` với config đã publish trong target.

## 15. Chạy tests trong package

```bash
composer install
composer test
```

Test hiện tại kiểm tra:

- Công thức commission lần đầu.
- Công thức commission cho payment bổ sung.
- Trường hợp discount rate không hợp lệ.
- Package migrations trên SQLite test database.
- Quan hệ User, Affiliate và Order.
- My Profile route/view.
- Order List chỉ trả order đã link với affiliate đang login.

## 16. Checklist tích hợp target

- Cài package qua VCS hoặc local path.
- Publish `affiliate-config`.
- Map đúng User và Order model.
- Map đúng user columns và order columns.
- Config đúng order statuses.
- Config auth middleware/guard.
- Config client URL và referral path.
- Chạy migrations.
- Cấu hình và chạy AffiliateRankSeeder.
- Thêm `HasAffiliate` vào User nếu không bị trùng relation.
- Thêm `HasAffiliateAttribution` vào Order nếu không bị trùng relation.
- Gọi `createForUser()` khi duyệt/tạo affiliate.
- Gọi `findActiveByRefCode()` tại trust boundary backend.
- Gọi `linkOrder()` sau khi order được tạo thành công.
- Publish assets.
- Kiểm tra My Profile bằng affiliate account.
- Kiểm tra đổi mật khẩu.
- Kiểm tra Order List chỉ hiển thị order của affiliate hiện tại.
- Chạy `composer test` trong package.

## 17. Phạm vi chưa triển khai trong demo

- Affiliate request/approval workflow.
- Click tracking và referral cookie.
- Affiliate discounts.
- Commission ledger và payment idempotency.
- Refund adjustment.
- Payout và schedule.
- Reports và exports.
- Mail templates.
- UI Affiliate tích hợp native trong admin của host.
- Agent skill cài đặt/audit.

Các phần trên nên được bổ sung sau khi demo My Profile, Order List và integration contract được target xác nhận.
