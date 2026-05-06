# CHẠY DỰ ÁN TRỰC TIẾP TRÊN TERMINAL VS CODE

## BƯỚC 1: CÀI ĐẶT PHP VÀ MYSQL

### Windows:
```bash
# Cài đặt PHP và MySQL qua Chocolatey
choco install php mysql

# Hoặc tải thủ công:
# PHP: https://windows.php.net/download/
# MySQL: https://dev.mysql.com/downloads/mysql/
```

### macOS:
```bash
# Cài đặt Homebrew (nếu chưa có)
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"

# Cài đặt PHP và MySQL
brew install php mysql
```

### Linux (Ubuntu/Debian):
```bash
sudo apt update
sudo apt install php php-mysql mysql-server
```

## BƯỚC 2: KHỞI ĐỘNG MYSQL

```bash
# macOS
brew services start mysql

# Linux
sudo systemctl start mysql

# Windows (nếu cài qua installer)
net start mysql
```

## BƯỚC 3: TẠO VÀ IMPORT DATABASE

```bash
# Tạo database
mysql -u root -e "CREATE DATABASE IF NOT EXISTS khachsan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Import dữ liệu
mysql -u root khachsan < DATABASE_FILE/khachsan.sql
```

## BƯỚC 4: CHẠY PHP SERVER

```bash
# Mở terminal trong VS Code (Ctrl + `)
# Di chuyển vào thư mục dự án
cd /path/to/khachsan

# Chạy PHP development server
php -S localhost:8000
```

## BƯỚC 5: TRUY CẬP WEBSITE

- **Trang chủ**: http://localhost:8000
- **Admin**: http://localhost:8000/admin/
- **Đăng nhập admin**: username: `admin`, password: `12345`

## LỆNH NHANH (COPY-PASTE)

```bash
# Khởi động MySQL (macOS)
brew services start mysql

# Tạo và import database
mysql -u root -e "CREATE DATABASE IF NOT EXISTS khachsan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root khachsan < DATABASE_FILE/khachsan.sql

# Chạy PHP server
php -S localhost:8000
```

## DỪNG DỰ ÁN

```bash
# Dừng PHP server: Ctrl + C trong terminal
# Dừng MySQL (nếu cần):
# macOS: brew services stop mysql
# Linux: sudo systemctl stop mysql
```

## KIỂM TRA NHANH

```bash
# Kiểm tra PHP
php --version

# Kiểm tra MySQL
mysql --version

# Kiểm tra kết nối database
mysql -u root -e "USE khachsan; SHOW TABLES;"
```

---
**Lưu ý**: Đảm bảo terminal VS Code đang ở đúng thư mục dự án trước khi chạy `php -S localhost:8000`