# 9MEAL9LIFE (`9meal9life-store`)

Hệ thống thương mại điện tử thực phẩm tươi sạch & mâm cơm sơ chế sẵn nấu nhanh **9 phút**, tích hợp **Trợ lý Bếp Trưởng AI (Groq / Gemini)**, **Tủ Lạnh Thông Minh** gợi ý món từ nguyên liệu sẵn có và **Node.js AI service (`server_ai/`)**.

![Trang chủ 9MEAL9LIFE](docs/screenshots/01-home.png)

---

## Tính năng chính

### Phía khách hàng
- **Trang chủ & Cửa hàng (`index.php`, `products.php`, `details.php`)**: hiển thị 157 sản phẩm thuộc 8 danh mục, lọc theo loại món/mức giá/từ khóa (`Ctrl K`), xem thông số Kcal & thời gian nấu.
- **Tủ Lạnh Thông Minh AI (`fridge.php`)**: chọn nguyên liệu sẵn có trong tủ để hệ thống gợi ý mâm cơm phù hợp, tách rõ nguyên liệu đã có và phần còn thiếu cần mua bù.
- **Chat AI Bếp Trưởng (`api/chat_ai.php` + `server_ai/`)**: tư vấn thực đơn và công thức nấu nhanh qua Groq/Gemini API (cấu hình qua `.env`).
- **Cẩm nang ẩm thực Recipe-To-Cart (`blog.php`)**: đọc công thức và gom nguyên liệu nhanh vào giỏ hàng.
- **Giỏ hàng, Yêu thích, Đặt hàng & Theo dõi đơn (`cart.php`, `wishlist.php`, `checkout.php`, `orders.php`)**: đầy đủ luồng mua sắm, mã giảm giá và đánh giá.
- **Tài khoản & Email (`login.php`, `register.php`, `forgot_password.php`, `change_password.php`)**: đăng nhập/đăng ký, xác thực captcha phép tính, gửi email SMTP.

### Phía quản trị (`admin.php` & `views/admin/`)
- Dashboard thống kê, quản lý sản phẩm, danh mục, đơn hàng, khách hàng, đánh giá, mã giảm giá, bài viết cẩm nang, phản hồi và nhật ký AI (`ai_logs.php`).

### Bảo mật tích hợp
- **Biến môi trường tách riêng**: API key (`GROQ_API_KEY`, `GEMINI_API_KEY`) và mật khẩu SMTP nạp từ `.env`.
- **Security Headers & `.htaccess`**: `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, HSTS khi chạy HTTPS; chặn truy cập trực tiếp vào `csdl/`, `config/`, `includes/`, `views/`, `server_ai/`, dotfiles và file `.sql/.env`.
- **CSRF Protection & PDO Prepared Statements**: bảo vệ form/API khỏi CSRF và SQL Injection.
- **Dữ liệu mẫu**: repo kèm `csdl/schema_and_catalog.sql` gồm cấu trúc 15 bảng và danh mục 157 sản phẩm (không kèm sẵn tài khoản người dùng hay đơn hàng).

---

## Công nghệ sử dụng

- **Web Backend:** PHP 8+, MySQL (`utf8mb4`), PDO, SMTP Mailer
- **AI Microservice (`server_ai/`):** Node.js, Express 5, `mysql2`, `cors`, Gemini API / Groq API
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Server:** Apache (XAMPP / Laragon hoặc hosting hỗ trợ PHP 8 + MySQL)

---

## Ảnh giao diện

### Cửa hàng thực phẩm & bộ lọc danh mục
![Cửa hàng 9MEAL9LIFE](docs/screenshots/02-products.png)

### Tủ lạnh thông minh gợi ý món 9 phút
![Tủ lạnh thông minh AI](docs/screenshots/03-fridge-ai.png)

### Cẩm nang ẩm thực Recipe-To-Cart
![Cẩm nang ẩm thực](docs/screenshots/04-blog.png)

### Đăng nhập hệ thống
![Đăng nhập 9MEAL9LIFE](docs/screenshots/05-login.png)

---

## Cấu trúc thư mục

```text
9meal9life-store/
├── api/                 # API JSON (giỏ hàng, wishlist, tìm kiếm, chat AI...)
├── config/              # Kết nối CSDL, nạp .env, bảo trì schema
├── csdl/                # schema_and_catalog.sql (cấu trúc 15 bảng + danh mục sạch)
├── css/, js/, images/   # Tài nguyên giao diện & hình ảnh sản phẩm
├── docs/screenshots/    # Ảnh chụp giao diện
├── includes/            # Hàm dùng chung & gửi mail SMTP
├── server_ai/           # Dịch vụ Node.js/Express hỗ trợ Bếp Trưởng AI (kèm .env.example)
├── views/               # Giao diện public & admin
├── .env.example         # Mẫu biến môi trường (PHP)
└── *.php                # Các trang chính (index, products, fridge, blog, cart, admin...)
```

---

## Hướng dẫn chạy local

1. **Clone mã nguồn** vào `C:\xampp\htdocs\web_9meal9life`:
   ```bash
   git clone https://github.com/junpuii/9meal9life-store.git web_9meal9life
   ```
2. **Import cơ sở dữ liệu:**
   - Bật Apache & MySQL trên XAMPP.
   - Mở `http://localhost/phpmyadmin`, tạo database **`csdl_9meal9life`** (`utf8mb4_unicode_ci`).
   - Import file **`csdl/schema_and_catalog.sql`**. *(File này không có sẵn dòng dữ liệu trong bảng `khachhang`; để truy cập `admin.php`, hãy đăng ký tài khoản rồi cấp quyền quản trị trong DB.)*
3. **Cấu hình biến môi trường:**
   - Copy `.env.example` → `.env` và điền `GROQ_API_KEY`, `SMTP_*`. Nếu khác mặc định XAMPP hoặc chạy production, cấu hình thêm `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `GEMINI_API_KEY`, `APP_ENV`, `APP_SECRET`.
   - Trong `server_ai/`: copy `.env.example` → `.env`, điền `GEMINI_API_KEY`, chạy `npm install` rồi `node server.js` (mặc định port `5000`).
4. **Mở trình duyệt:** `http://localhost/web_9meal9life/`

---

## Liên hệ

- **Tác giả:** Jun Bùi
- **GitHub:** [github.com/junpuii](https://github.com/junpuii)
- **Số điện thoại:** 0943786864
- **Email:** junbui1809@gmail.com
