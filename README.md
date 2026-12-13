# PHP-Lab03: CRUD PDO, Authentication, Authorization, File Upload

| Mục | Thông tin |
|---|---|
| Môn học | PHP / Web Back-end Fundamentals |
| Bài thực hành | PHPLab03 (CRUD PDO and Auth) |
| Sinh viên | Nguyễn Thị Diễm Trang |
| MSSV | 24110261 |
| GitHub | https://github.com/ntdtrang/PHPLab03 |

## Nội dung repository

```
PHP-Lab03/
├── minishop/          Phần 1A: chạy lại ứng dụng MiniShop theo Instruction
├── foundit/           Phần 1B: ứng dụng FoundIt - Campus Lost & Found 
├── .gitignore
└── README.md
```

| Phần | Trạng thái |
|---|---|
| 1A - MiniShop | Hoàn thành chức năng |
| 1B - FoundIt | Hoàn thành chức năng |
| Problem Solving, Interview | Thực hiện trong report PDF |


## Cách chạy MiniShop

1. Chép repository vào `C:\xampp\htdocs\PHP-Lab03` (hoặc thư mục `htdocs` tương ứng).
2. Mở XAMPP Control Panel, bấm **Start** cho **Apache** và **MySQL**.
3. Mở `http://localhost/phpmyadmin`, vào tab **SQL**, dán toàn bộ `minishop/database/schema.sql` rồi bấm **Go**. Script tạo database `minishop`, 2 bảng `users`, `products` và dữ liệu mẫu.
4. Tạo file cấu hình từ bản mẫu:
   ```bash
   cd minishop
   copy config.example.php config.php      # Windows
   # cp config.example.php config.php      # macOS / Linux
   ```
   Sửa mục `db` trong `config.php` nếu máy bạn khác mặc định XAMPP (`root`, mật khẩu rỗng, cổng 3306).
5. Mở `http://localhost/PHP-Lab03/minishop/db_test.php` để kiểm tra kết nối PDO.
6. Mở `http://localhost/PHP-Lab03/minishop/index.php`.

Nếu chạy bằng PHP built-in server:

```bash
cd minishop
php -S localhost:8000
```

### Tài khoản mẫu 

| Username | Mật khẩu | Vai trò |
|---|---|---|
| `admin` | `Admin@123` | admin |
| `student` | `Student@123` | user |

## Chức năng MiniShop

- Kết nối MySQL bằng PDO, lỗi kết nối không lộ chi tiết (ghi `error_log`).
- Danh sách sản phẩm: tìm theo tên (`LIKE`), sắp xếp theo whitelist, phân trang 6 sản phẩm/trang.
- Đăng ký, đăng nhập, đăng xuất: `password_hash` / `password_verify`, `session_regenerate_id(true)`, đăng xuất bằng POST + CSRF.
- Phân quyền: `require_login()` (chưa đăng nhập về `login.php`), `require_role('admin')` (sai vai trò trả 403).
- Admin thêm, sửa, xoá sản phẩm kèm ảnh; xoá chỉ nhận POST + CSRF (GET trả 405).
- Upload ảnh an toàn qua 5 cửa: kiểm tra lỗi upload, dung lượng, kiểu thật bằng `finfo`, tên ngẫu nhiên bằng `random_bytes`, `move_uploaded_file`.
- Hồ sơ cá nhân và avatar; admin quản lý vai trò người dùng.

## Bảo mật đã áp dụng

- Mọi câu SQL có dữ liệu người dùng dùng prepared statement; tên cột `ORDER BY` dùng whitelist.
- Mọi dữ liệu in ra HTML qua hàm `e()` (`htmlspecialchars`).
- Mọi hành động thay đổi dữ liệu là POST kèm CSRF token.
- Mật khẩu chỉ lưu dạng hash; đăng nhập sai username hay sai mật khẩu cùng một thông báo.
- `uploads/.htaccess` chặn chạy script trong thư mục upload.
- `config.php` không được đẩy lên GitHub (đã có trong `.gitignore`), chỉ có `config.example.php`.

## Ghi chú

- `db_test.php` chỉ dùng để kiểm tra kết nối khi phát triển, cần xoá khi deploy lên server thật.
- Thư mục `minishop/sample-images/` chứa ảnh dùng để thử upload, gồm `shell.jpg` (file PHP đổi đuôi, phải bị từ chối) và `big-photo.jpg` (lớn hơn 2 MB, phải bị từ chối).
- Ảnh do người dùng upload (`uploads/products/*`, `uploads/avatars/*`) không được commit.

## Cách chạy FoundIt

1. Import `foundit/database/schema.sql` trong phpMyAdmin, sau đó (tuỳ chọn) `seed_demo.sql`.
2. Chép `foundit/config.example.php` thành `foundit/config.php`, sửa thông số DB nếu cần.
3. Nếu dùng dữ liệu mẫu, chép `minishop/sample-images/usb.jpg` thành `foundit/uploads/items/sample.jpg`.
4. Mở `http://localhost/PHP-Lab03/foundit/index.php`.

Tài khoản admin: `admin` / `Admin@123`.

## Minh chứng và báo cáo

- Report PDF: `24110261_NguyenThiDiemTrang_PHP-Lab03.pdf`

## Lịch sử thực hiện

Xem commit history bằng:

```bash
git log --oneline
```