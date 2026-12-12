# LearnHub — Nền tảng học trực tuyến

> Hệ thống bán, quản lý và học khóa học trực tuyến bằng PHP thuần và MySQL/MariaDB.

[![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/) [![Database](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com/) [![Frontend](https://img.shields.io/badge/HTML%20%2F%20CSS%20%2F%20JS-E34F26?logo=html5&logoColor=white)](#công-nghệ) [![Payment](https://img.shields.io/badge/Payment-Sandbox%20%2F%20Demo-64748B)](#thanh-toán)

## Tổng quan

LearnHub hỗ trợ quy trình khám phá khóa học, đặt hàng, thanh toán, học video, làm bài kiểm tra và theo dõi tiến độ. Hệ thống gồm giao diện học viên và trang quản trị nội dung, tài khoản, đơn hàng. Đây là dự án học tập và trình diễn kỹ thuật full-stack; các cổng thanh toán mô phỏng không xử lý giao dịch tài chính thực tế.

## Mục lục

- [Tính năng](#tính-năng)
- [Công nghệ](#công-nghệ)
- [Kiến trúc](#kiến-trúc)
- [Cài đặt và chạy dự án](#cài-đặt-và-chạy-dự-án)
- [Phân quyền](#phân-quyền)
- [Quy trình nghiệp vụ](#quy-trình-nghiệp-vụ)
- [Thanh toán](#thanh-toán)
- [Cơ sở dữ liệu](#cơ-sở-dữ-liệu)
- [Cấu trúc mã nguồn](#cấu-trúc-mã-nguồn)
- [Kiểm tra và trình diễn](#kiểm-tra-và-trình-diễn)
- [Giới hạn và hướng phát triển](#giới-hạn-và-hướng-phát-triển)
- [Quy ước phát triển](#quy-ước-phát-triển)

## Tính năng

### Khách truy cập và học viên

| Module | Chức năng |
| --- | --- |
| Tài khoản | Đăng ký, đăng nhập, đăng xuất; cập nhật họ tên, số điện thoại, avatar URL. |
| Khám phá khóa học | Xem khóa đã xuất bản; tìm kiếm, lọc danh mục/cấp độ, sắp xếp, phân trang. |
| Chi tiết khóa học | Mô tả, giảng viên, giá, giảm giá, danh sách bài học, khóa liên quan, video học thử. |
| Giỏ hàng | Thêm, xóa, mua ngay; kiểm tra khóa đã sở hữu và mục trùng. |
| Đơn hàng | Checkout, chọn phương thức thanh toán, xem kết quả và lịch sử đơn. |
| Học trực tuyến | Truy cập với enrollment active; phát MP4, YouTube, Google Drive preview. |
| Tiến độ | Lưu vị trí video với trình phát hỗ trợ; theo dõi trạng thái bài học và tiến độ khóa. |
| Quiz | Làm trắc nghiệm, chấm điểm, xem kết quả, làm lại và cập nhật hoàn thành. |
| Ghi chú | Thêm, sửa, xóa ghi chú theo bài và mốc video; tìm kiếm, phân trang. |
| Giao diện | Responsive; trang giới thiệu, liên hệ, FAQ, điều khoản và chính sách. |

### Quản trị viên

| Module | Chức năng |
| --- | --- |
| Dashboard | Thống kê khóa học, học viên, doanh thu, đơn chờ; xử lý nhanh đơn hàng. |
| Khóa học | CRUD, xuất bản, tìm kiếm, phân trang, xóa hàng loạt. |
| Bài học | Quản lý nội dung, video, thời lượng, thứ tự, học thử; lọc, phân trang. |
| Quiz | CRUD quiz, bật/tắt, điểm đạt, quản lý câu hỏi và đáp án. |
| Đơn hàng | CRUD, tìm kiếm, lọc, duyệt/hủy và đồng bộ quyền học theo đơn hàng. |
| Người dùng | Quản lý tài khoản, trạng thái hoạt động, vai trò admin; xem và thu hồi quyền học; cấp quyền qua tạo/duyệt đơn. |

## Công nghệ

| Thành phần | Công nghệ |
| --- | --- |
| Backend | PHP 8.0+, page-controller |
| Database | MySQL/MariaDB, PDO, InnoDB, utf8mb4 |
| Frontend | HTML5, CSS3, JavaScript thuần |
| UI | CSS Grid, Flexbox, media queries, Lucide Icons, Plus Jakarta Sans |
| Web server | Apache (XAMPP hoặc tương đương) |
| Video | MP4 trực tiếp, YouTube, Google Drive preview |
| Thanh toán | Chuyển khoản thủ công, MoMo Sandbox, cổng mô phỏng |

## Kiến trúc

Ứng dụng dùng mô hình **page-controller**: trang PHP xử lý request, nghiệp vụ, truy vấn PDO và trả về HTML. Các thành phần dùng chung nằm trong `config/` và `includes/`. Đây không phải kiến trúc MVC hoặc REST API.

```mermaid
flowchart LR
    U[Khách truy cập / Học viên] --> W[Web PHP]
    A[Quản trị viên] --> W
    W --> H[Config và Helpers]
    W --> D[(MySQL / MariaDB)]
    W --> P[MoMo Sandbox]
    W --> V[Trình phát video]
    V --> E[MP4 / YouTube / Google Drive]
```

- Presentation: HTML, CSS, JavaScript, header/footer và trang người dùng/admin.
- Application: nghiệp vụ đăng nhập, khóa học, giỏ hàng, đơn hàng, học tập và quản trị.
- Data access: PDO, prepared statements tại nhiều truy vấn, khóa ngoại và ràng buộc dữ liệu.
- External services: MoMo Sandbox, video và tài nguyên giao diện bên ngoài.

## Cài đặt và chạy dự án

### 1. Yêu cầu môi trường

- Git (nếu clone mã nguồn).
- XAMPP hoặc Apache, PHP 8.0+, MySQL/MariaDB tương đương.
- PHP extensions: `pdo_mysql`, `curl` (MoMo), `mbstring`.
- Internet khi dùng video ngoài, CDN hoặc MoMo Sandbox.

### 2. Tải mã nguồn

Ví dụ Windows với XAMPP tại `C:\xampp`:

```powershell
cd C:\xampp\htdocs
git clone https://github.com/Khanggolder/BTL_Web.git
cd BTL_Web
```

Hoặc tải ZIP từ GitHub, giải nén thành thư mục `BTL_Web` trong `htdocs`.

### 3. Khởi tạo cơ sở dữ liệu

Bật Apache và MySQL trong XAMPP Control Panel. Mở [phpMyAdmin](http://localhost/phpmyadmin/) và import **một trong hai** file:

| File | Mục đích |
| --- | --- |
| [database.sql](database.sql) | Schema và dữ liệu mẫu. |
| [import_this_database.sql](import_this_database.sql) | Bản dữ liệu demo đầy đủ. |

Các script sử dụng database `elearning_db`. Nếu cần tạo trước:

```sql
CREATE DATABASE IF NOT EXISTS elearning_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

> [!WARNING]
> Chỉ import vào môi trường local/demo. `database.sql` có lệnh `DROP TABLE`. Sao lưu dữ liệu trước khi import vào database hiện có. Không import cả hai file liên tiếp.

### 4. Cấu hình môi trường

Tạo `.env` từ [`.env.example`](.env.example):

```powershell
Copy-Item .env.example .env
```

Điền cấu hình phù hợp:

```dotenv
DB_HOST=localhost
DB_USER=your_database_user
DB_PASS=your_database_password
DB_NAME=elearning_db

MOMO_ENDPOINT=https://test-payment.momo.vn/v2/gateway/api/create
MOMO_PARTNER_CODE=your_momo_partner_code
MOMO_ACCESS_KEY=your_momo_access_key
MOMO_SECRET_KEY=your_momo_secret_key
```

XAMPP mặc định thường dùng `root` và mật khẩu trống nếu chưa cấu hình; chỉ sử dụng ở local. Có thể dùng chuyển khoản hoặc cổng mô phỏng nếu chưa có credential MoMo. `.env` được loại trừ bởi [`.gitignore`](.gitignore); không commit credential thật.

### 5. Truy cập hệ thống

| Giao diện | URL local |
| --- | --- |
| Trang chủ | `http://localhost/BTL_Web/` |
| Đăng ký | `http://localhost/BTL_Web/signup.php` |
| Đăng nhập | `http://localhost/BTL_Web/login.php` |
| Khóa học | `http://localhost/BTL_Web/courses.php` |
| Admin | `http://localhost/BTL_Web/admin/dashboard.php` |

Nếu Apache chạy port khác, thay `localhost` bằng `localhost:8080` hoặc port tương ứng.

## Phân quyền

| Vai trò | Quyền truy cập |
| --- | --- |
| Khách | Trang công khai, khóa đã xuất bản, học thử, đăng ký. |
| `ROLE_USER` | Giỏ hàng, checkout, đơn hàng, hồ sơ và nội dung có quyền học. |
| `ROLE_ADMIN` | Trang quản trị và quản lý dữ liệu. |

Để tạo admin local, đăng ký tài khoản mới rồi chạy câu SQL sau bằng quyền quản trị database, thay email mẫu bằng email vừa đăng ký:

```sql
INSERT IGNORE INTO user_roles (user_id, role)
SELECT id, 'ROLE_ADMIN' FROM users
WHERE email = 'your-local-admin@example.com';
```

Đăng xuất và đăng nhập lại để cập nhật vai trò trong session. Không công khai mật khẩu quản trị.

## Quy trình nghiệp vụ

### Mua khóa học

```mermaid
flowchart TD
    A[Chọn khóa học] --> B[Đăng nhập / Giỏ hàng]
    B --> C[Checkout]
    C --> D[Đơn hàng PENDING]
    D --> E{Phương thức thanh toán}
    E -->|Chuyển khoản| F[Admin duyệt]
    E -->|MoMo Sandbox| G[Xác minh kết quả trả về]
    E -->|Cổng mô phỏng| H[Xác nhận demo]
    F --> I[COMPLETED]
    G -->|Thành công| I
    H --> I
    D -->|Admin hủy| J[CANCELLED]
    G -->|Thất bại| K[Không cấp quyền học]
    I --> L[Tạo quyền học / Enrollment]
```

Đơn hàng lưu tên và giá khóa học tại thời điểm đặt. Khi hoàn tất, hệ thống tạo enrollment tương ứng.

### Học và đánh giá

1. Kiểm tra đăng nhập và enrollment active.
2. Hiển thị bài theo thứ tự và khôi phục vị trí phát nếu được hỗ trợ.
3. Xem video, ghi chú và cập nhật trạng thái học.
4. Với bài có quiz active, kiểm tra kết quả đạt ngưỡng hoàn thành.
5. Lưu lần làm quiz, điểm và câu trả lời; cho phép làm lại.
6. Đồng bộ tiến độ theo số bài hoàn thành.

Tiến độ (%) = số bài hoàn thành / tổng số bài × 100; nếu chưa có bài, tiến độ là 0. Quiz được quản lý trong `admin/lessons.php`, điểm đạt mặc định 70, cấu hình từ 1 đến 100. Mỗi câu hỏi cần ít nhất hai đáp án và một đáp án đúng.

## Thanh toán

| Phương thức | Chế độ | Xử lý |
| --- | --- | --- |
| `BANK_TRANSFER` | Thủ công | Chờ admin duyệt. |
| `MOMO` | Sandbox | API thử nghiệm; kiểm tra chữ ký, số tiền, đơn hàng khi xử lý kết quả. |
| `PAYPAL` | Mô phỏng | Xác nhận tại cổng demo. |
| `VNPAY` | Mô phỏng | Xác nhận tại cổng demo. |
| `CREDIT_CARD` | Mô phỏng | Xác nhận tại cổng demo. |

Trạng thái: `PENDING`, `COMPLETED`, `CANCELLED`.

> [!NOTE]
> PayPal, VNPay và thẻ không phải tích hợp cổng thanh toán thật. Không nhập thông tin thẻ thật hoặc xử lý tiền thật. MoMo yêu cầu credential Sandbox hợp lệ; callback hiện phụ thuộc session người dùng và chưa được xác nhận cho IPN độc lập trong production.

## Cơ sở dữ liệu

Database `elearning_db` gồm 16 bảng chính:

| Nhóm | Bảng |
| --- | --- |
| Tài khoản | `users`, `user_roles` |
| Khóa học | `courses`, `lessons`, `enrollments` |
| Tiến độ | `lesson_progress`, `lesson_notes` |
| Quiz | `quizzes`, `quiz_questions`, `quiz_options`, `quiz_attempts`, `quiz_attempt_answers` |
| Giỏ hàng | `carts`, `cart_items` |
| Đơn hàng | `orders`, `order_items` |

### ERD rút gọn

```mermaid
erDiagram
    USERS ||--o{ USER_ROLES : has
    USERS ||--o| CARTS : owns
    CARTS ||--o{ CART_ITEMS : contains
    COURSES ||--o{ CART_ITEMS : selected
    USERS ||--o{ ORDERS : places
    ORDERS ||--o{ ORDER_ITEMS : contains
    COURSES ||--o{ ORDER_ITEMS : purchased
    USERS ||--o{ ENROLLMENTS : receives
    COURSES ||--o{ ENROLLMENTS : grants
    COURSES ||--o{ LESSONS : contains
    USERS ||--o{ LESSON_PROGRESS : tracks
    LESSONS ||--o{ LESSON_PROGRESS : records
    USERS ||--o{ LESSON_NOTES : writes
    LESSONS ||--o{ LESSON_NOTES : attaches
    LESSONS ||--o{ QUIZZES : contains
    QUIZZES ||--o{ QUIZ_QUESTIONS : includes
    QUIZ_QUESTIONS ||--o{ QUIZ_OPTIONS : offers
    USERS ||--o{ QUIZ_ATTEMPTS : submits
    QUIZZES ||--o{ QUIZ_ATTEMPTS : records
    QUIZ_ATTEMPTS ||--o{ QUIZ_ATTEMPT_ANSWERS : contains
    QUIZ_QUESTIONS ||--o{ QUIZ_ATTEMPT_ANSWERS : answered
    QUIZ_OPTIONS |o--o{ QUIZ_ATTEMPT_ANSWERS : selected
```

Xem [database.sql](database.sql) để biết schema chi tiết.

## Cấu trúc mã nguồn

```text
BTL_Web/
├── admin/                     # Dashboard, courses, lessons, orders, users
├── assets/                    # CSS, JavaScript, images
├── config/                    # .env và PDO
├── includes/                  # Auth, layout, pagination, quiz, video helpers
├── index.php                  # Trang chủ
├── courses.php                # Danh sách khóa học
├── course-detail.php          # Chi tiết khóa học
├── cart.php                   # Giỏ hàng
├── checkout.php               # Tạo đơn hàng
├── learning.php               # Video, quiz, ghi chú và tiến độ
├── profile.php                # Hồ sơ học viên
├── orders.php                 # Lịch sử đơn hàng
├── login.php / signup.php / logout.php
├── momo_payment.php / momo_callback.php
├── gateway_payment.php        # Thanh toán mô phỏng
├── order-success.php
├── database.sql
├── import_this_database.sql
├── .env.example
├── .gitignore
└── README.md
```

| Thành phần dùng chung | Trách nhiệm |
| --- | --- |
| [config/env.php](config/env.php) | Đọc biến môi trường. |
| [config/db.php](config/db.php) | PDO và timezone. |
| [includes/auth_check.php](includes/auth_check.php) | Kiểm tra đăng nhập và admin. |
| [header.php](includes/header.php), [footer.php](includes/footer.php) | Bố cục giao diện. |
| [includes/pagination.php](includes/pagination.php) | Phân trang. |
| [includes/video_helper.php](includes/video_helper.php) | Chuẩn hóa URL YouTube/Google Drive. |
| [includes/quiz_schema.php](includes/quiz_schema.php) | Khởi tạo schema quiz khi cần. |

## Kiểm tra và trình diễn

Kiểm tra cú pháp toàn bộ PHP trên PowerShell:

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object {
    & 'C:\xampp\php\php.exe' -l $_.FullName
    if ($LASTEXITCODE -ne 0) { throw "PHP lint failed: $($_.FullName)" }
}
```

### Checklist kiểm thử thủ công

Các kịch bản dưới đây là đề xuất, không phải kết quả kiểm thử đã chạy.

| ID | Kịch bản | Kết quả mong đợi |
| --- | --- | --- |
| SM-01 | Đăng ký và đăng nhập | Thành công với dữ liệu hợp lệ; từ chối email trùng. |
| SM-02 | Tìm kiếm/lọc/phân trang | Hiển thị khóa đã xuất bản phù hợp. |
| SM-03 | Thêm khóa trùng vào giỏ | Không tạo hai mục giống nhau. |
| SM-04 | Đặt đơn chuyển khoản | PENDING; chưa cấp quyền từ đơn đó. |
| SM-05 | Duyệt đơn hoặc thanh toán mô phỏng | Hoàn tất, cấp quyền học. |
| SM-06 | Truy cập nội dung chưa sở hữu | Từ chối truy cập. |
| SM-07 | Học video, ghi chú, quiz | Lưu dữ liệu và chấm theo ngưỡng. |
| SM-08 | User thường truy cập admin | Từ chối truy cập. |
| SM-09 | Desktop và mobile | Menu, biểu mẫu, bảng và phân trang sử dụng được. |

Ưu tiên chuyển khoản hoặc cổng mô phỏng khi demo offline phần thanh toán. Với MoMo, kiểm tra credential Sandbox và URL trả về. Kiểm tra giao diện trên Chrome ở zoom 100%.

## Giới hạn và hướng phát triển

Dự án hiện phục vụ học tập/demo; cần kiểm thử và đánh giá bảo mật trước khi xử lý dữ liệu hoặc tiền thật. Các cải tiến sau là đề xuất, chưa được tuyên bố đã triển khai:

- Tách nghiệp vụ và truy cập dữ liệu khỏi page-controller.
- Chuẩn hóa CSRF, session, phân quyền, validation và xử lý lỗi.
- Hoàn thiện callback/IPN độc lập, chống xử lý trùng và đối soát.
- Bổ sung kiểm thử tự động, CI và tài liệu triển khai.
- Tách schema/dữ liệu mẫu và rà soát thông tin nhạy cảm trước khi chia sẻ.

## Quy ước phát triển

Đề xuất [Conventional Commits](https://www.conventionalcommits.org/) cho các thay đổi tiếp theo:

```text
feat(learning): add lesson progress tracking
fix(cart): prevent duplicate course entries
refactor(auth): extract role validation
docs(readme): clarify local setup instructions
test(quiz): cover passing score validation
```

Với thay đổi chức năng, nên tạo branch riêng, kiểm tra cú pháp và kịch bản liên quan trước khi mở pull request vào `main`. Không commit `.env`, mật khẩu hoặc dữ liệu nhạy cảm.

---

**Repository:** [Khanggolder/BTL_Web](https://github.com/Khanggolder/BTL_Web)  
**Project:** LearnHub · PHP / MySQL · E-learning
