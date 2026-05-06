# 🏨 Hệ Thống Quản Lý Khách Sạn

Dự án quản lý khách sạn được phát triển bằng PHP và MySQL, cung cấp đầy đủ tính năng cho việc quản lý đặt phòng, khách hàng và vận hành khách sạn.

## ✨ Tính Năng Chính

### 👥 Dành cho Khách Hàng
- 🔐 Đăng ký/Đăng nhập tài khoản
- 🏠 Xem danh sách phòng và tiện nghi
- 📅 Đặt phòng trực tuyến
- 💳 Thanh toán qua MoMo
- ⭐ Đánh giá và nhận xét
- 📱 Quản lý thông tin cá nhân

### 🛠️ Dành cho Quản Trị Viên
- 📊 Dashboard tổng quan
- 🏨 Quản lý phòng và loại phòng
- 👤 Quản lý khách hàng
- 📋 Quản lý đặt phòng
- 🎠 Quản lý carousel/banner
- ⚙️ Cài đặt hệ thống
- 📈 Báo cáo doanh thu

## 🚀 Cài Đặt Nhanh

### Yêu Cầu
- PHP 7.4+ (khuyến nghị PHP 8.0+)
- MySQL 5.7+ hoặc MariaDB 10.3+
- Web server hoặc PHP built-in server

### Cài Đặt

1. **Clone repository**
```bash
git clone https://github.com/NgMinhHieu102/QuanLyKhachSan.git
cd QuanLyKhachSan
```

2. **Cài đặt PHP và MySQL** (macOS)
```bash
brew install php mysql
brew services start mysql
```

3. **Tạo và import database**
```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS khachsan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root khachsan < DATABASE_FILE/khachsan.sql
```

4. **Chạy ứng dụng**
```bash
php -S localhost:8000
```

5. **Truy cập**
- 🌐 Website: http://localhost:8000
- 🔧 Admin: http://localhost:8000/admin/

## 🔑 Thông Tin Đăng Nhập

**Admin Panel:**
- Username: `admin`
- Password: `12345`

## 📁 Cấu Trúc Dự Án

```
QuanLyKhachSan/
├── admin/              # Trang quản trị
│   ├── ajax/          # Xử lý AJAX admin
│   ├── css/           # CSS admin
│   ├── inc/           # Include files admin
│   └── scripts/       # JavaScript admin
├── ajax/              # Xử lý AJAX frontend
├── css/               # CSS frontend
├── images/            # Hình ảnh
│   ├── carousel/      # Banner slides
│   ├── facilities/    # Tiện nghi
│   ├── rooms/         # Hình phòng
│   └── users/         # Avatar người dùng
├── inc/               # Include files chung
├── DATABASE_FILE/     # File SQL database
├── index.php          # Trang chủ
└── ...
```

## 🛠️ Công Nghệ Sử Dụng

- **Backend**: PHP 8.x
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework CSS**: Bootstrap 5
- **Icons**: Bootstrap Icons
- **Payment**: MoMo API
- **Email**: SendGrid API

## 📱 Responsive Design

Giao diện được thiết kế responsive, tương thích với:
- 💻 Desktop
- 📱 Mobile
- 📟 Tablet

## 🔧 Cấu Hình

### Database
Chỉnh sửa `admin/inc/db_config.php`:
```php
$hname = 'localhost';
$uname = 'root';
$pass = '';
$db = 'khachsan';
```

### Email (SendGrid)
Cấu hình trong `admin/inc/essentials.php`:
```php
define('SENDGRID_API_KEY', "your_api_key");
define('SENDGRID_EMAIL', "your_email");
```

## 📋 Hướng Dẫn Chi Tiết

- 📖 [Hướng dẫn cài đặt chi tiết](HUONG_DAN_CAI_DAT.md)
- 🚀 [Hướng dẫn chạy nhanh](CHAY_DU_AN.md)

## 🤝 Đóng Góp

1. Fork dự án
2. Tạo branch tính năng (`git checkout -b feature/AmazingFeature`)
3. Commit thay đổi (`git commit -m 'Add some AmazingFeature'`)
4. Push lên branch (`git push origin feature/AmazingFeature`)
5. Mở Pull Request

## 📄 License

Dự án này được phát hành dưới [MIT License](LICENSE).

## 📞 Liên Hệ

- 👨‍💻 Developer: Nguyễn Minh Hiếu
- 📧 Email: your.email@example.com
- 🔗 GitHub: [@NgMinhHieu102](https://github.com/NgMinhHieu102)

---

⭐ Nếu dự án hữu ích, hãy cho một star nhé!