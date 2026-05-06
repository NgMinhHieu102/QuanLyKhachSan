# HƯỚNG DẪN CÀI ĐẶT DỰ ÁN QUẢN LÝ KHÁCH SẠN

## YÊU CẦU HỆ THỐNG
- PHP 7.4+ (khuyến nghị PHP 8.0+)
- MySQL 5.7+ hoặc MariaDB 10.3+
- Web server (Apache/Nginx) hoặc PHP built-in server

## CÁCH 1: SỬ DỤNG XAMPP (KHUYẾN NGHỊ CHO NGƯỜI MỚI)

### Bước 1: Tải và cài đặt XAMPP
```bash
# Tải XAMPP từ: https://www.apachefriends.org/download.html
# Cài đặt theo hướng dẫn của từng hệ điều hành
```

### Bước 2: Khởi động XAMPP
```bash
# Mở XAMPP Control Panel
# Bật Apache và MySQL
```

### Bước 3: Copy dự án
```bash
# Copy thư mục dự án vào htdocs của XAMPP
# Windows: C:\xampp\htdocs\khachsan\
# macOS: /Applications/XAMPP/xamppfiles/htdocs/khachsan/
# Linux: /opt/lampp/htdocs/khachsan/
```

### Bước 4: Import database
```bash
# Truy cập: http://localhost/phpmyadmin
# Tạo database mới tên "khachsan"
# Import file: DATABASE_FILE/khachsan.sql
```

### Bước 5: Truy cập website
```bash
# Trang chủ: http://localhost/khachsan/
# Admin: http://localhost/khachsan/admin/
```

## CÁCH 2: SỬ DỤNG PHP BUILT-IN SERVER (CHO DEVELOPER)

### Bước 1: Cài đặt PHP và MySQL

#### Windows:
```bash
# Tải PHP từ: https://windows.php.net/download/
# Tải MySQL từ: https://dev.mysql.com/downloads/mysql/
```

#### macOS (sử dụng Homebrew):
```bash
# Cài đặt Homebrew nếu chưa có
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"

# Cài đặt PHP và MySQL
brew install php mysql

# Khởi động MySQL
brew services start mysql
```

#### Ubuntu/Debian:
```bash
# Cập nhật package list
sudo apt update

# Cài đặt PHP và MySQL
sudo apt install php php-mysql mysql-server

# Khởi động MySQL
sudo systemctl start mysql
sudo systemctl enable mysql
```

### Bước 2: Tạo và import database
```bash
# Kết nối MySQL
mysql -u root -p

# Tạo database
CREATE DATABASE khachsan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit

# Import dữ liệu
mysql -u root -p khachsan < DATABASE_FILE/khachsan.sql
```

### Bước 3: Chạy PHP server
```bash
# Di chuyển vào thư mục dự án
cd /path/to/khachsan

# Chạy PHP server
php -S localhost:8000
```

### Bước 4: Truy cập website
```bash
# Trang chủ: http://localhost:8000
# Admin: http://localhost:8000/admin/
```

## CẤU HÌNH DATABASE (NẾU CẦN THAY ĐỔI)

Chỉnh sửa file: `admin/inc/db_config.php`

```php
<?php 
  $hname = 'localhost';     // Host MySQL
  $uname = 'root';          // Username MySQL
  $pass = '';               // Password MySQL (để trống nếu không có)
  $db = 'khachsan';         // Tên database
?>
```

## KHẮC PHỤC SỰ CỐ THƯỜNG GẶP

### Lỗi kết nối MySQL:
```bash
# Kiểm tra MySQL có chạy không
# Windows: Kiểm tra trong Task Manager
# macOS: brew services list | grep mysql
# Linux: sudo systemctl status mysql

# Khởi động MySQL nếu chưa chạy
# macOS: brew services start mysql
# Linux: sudo systemctl start mysql
```

### Lỗi 404 Not Found:
```bash
# Kiểm tra đường dẫn file có đúng không
# Đảm bảo file index.php ở thư mục gốc
```

### Lỗi Permission (Linux/macOS):
```bash
# Cấp quyền cho thư mục
chmod -R 755 /path/to/khachsan
chown -R www-data:www-data /path/to/khachsan  # Ubuntu
```

### Lỗi PHP Extensions:
```bash
# Cài đặt extension cần thiết
# Ubuntu: sudo apt install php-mysqli php-gd php-mbstring
# macOS: Thường đã có sẵn với Homebrew
```

## THÔNG TIN ĐĂNG NHẬP ADMIN MẶC ĐỊNH

Sau khi import database, sử dụng thông tin sau để đăng nhập admin:

```
URL: http://localhost:8000/admin/ (hoặc http://localhost/khachsan/admin/)
Username: admin
Password: 12345
```

## CẤU TRÚC THỦ MỤC DỰ ÁN

```
khachsan/
├── admin/              # Trang quản trị
├── ajax/              # Xử lý AJAX
├── css/               # File CSS
├── images/            # Hình ảnh
├── inc/               # File include chung
├── DATABASE_FILE/     # File database SQL
├── index.php          # Trang chủ
├── rooms.php          # Trang phòng
├── contact.php        # Trang liên hệ
└── ...
```

## HỖ TRỢ

Nếu gặp vấn đề, hãy kiểm tra:
1. PHP và MySQL đã cài đặt và chạy chưa
2. Database đã import thành công chưa
3. Cấu hình database trong `db_config.php` có đúng không
4. Quyền truy cập file/folder có đủ không

---
**Lưu ý**: Đây là dự án demo, không nên sử dụng trực tiếp trong môi trường production mà không có bảo mật bổ sung.