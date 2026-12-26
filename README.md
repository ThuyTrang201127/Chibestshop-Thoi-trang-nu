# ChiBestShop

ChiBestShop là website bán thời trang được xây dựng bằng PHP, MySQL, HTML, CSS và JavaScript. Dự án gồm khu vực mua sắm dành cho khách hàng và khu vực quản trị.

## Chức năng

### Khách hàng

- Xem trang chủ, danh mục và danh sách sản phẩm.
- Tìm kiếm và lọc sản phẩm.
- Xem chi tiết sản phẩm, hình ảnh, đánh giá và các biến thể như kích cỡ/màu sắc.
- Đăng ký, đăng nhập và quản lý thông tin/tài khoản.
- Thêm sản phẩm vào giỏ hàng, cập nhật số lượng và xóa sản phẩm.
- Thanh toán, tạo đơn hàng và xem thông tin đơn hàng.

### Quản trị

- Xem dashboard.
- Quản lý sản phẩm, biến thể, danh mục, kích cỡ và màu sắc.
- Quản lý kho hàng và tồn kho.
- Xem danh sách đơn hàng, xem chi tiết và cập nhật trạng thái.
- Quản lý khách hàng và nhân viên.
- Phân quyền khu vực quản trị theo vai trò tài khoản.

## Công nghệ và yêu cầu

- PHP 8.0 trở lên (dự án sử dụng cú pháp `match`).
- MySQL hoặc MariaDB.
- Apache; có thể chạy bằng XAMPP trên Windows.
- PHP extensions `PDO` và `pdo_mysql`.

## Cài đặt với XAMPP

1. Sao chép thư mục dự án vào `C:\xampp\htdocs\Chibestshop`.
2. Mở XAMPP Control Panel và khởi động **Apache** cùng **MySQL**.
3. Mở phpMyAdmin (`http://localhost/phpmyadmin/`) và chọn tab **Import** ở cấp máy chủ (không cần tạo/chọn database trước). Chọn file `chibestshop.sql` ở thư mục gốc dự án và bấm **Import**. File tự tạo/chọn database `chibestshop`, tạo các bảng và nạp dữ liệu.
   
   Có thể import bằng Command Prompt nếu tài khoản MySQL có quyền tạo database:

   ```cmd
   C:\xampp\mysql\bin\mysql.exe -u root < C:\xampp\htdocs\Chibestshop\chibestshop.sql
   ```

   Nếu tài khoản `root` có mật khẩu, thêm `-p` sau `-u root`.
5. Mở `config/database.php` và điều chỉnh thông tin kết nối cho khớp với MySQL trên máy:

   ```php
   return [
       'host' => 'localhost',
       'port' => 3306,
       'database' => 'chibestshop',
       'username' => 'root',
       'password' => '',
       'charset' => 'utf8mb4',
   ];
   ```

6. Truy cập `http://localhost/Chibestshop/`.
7. Đăng nhập khu vực quản trị bằng tài khoản demo:

   - Email: `admin@chibestshop.local`
   - Mật khẩu: `Admin123!`

   Đổi mật khẩu demo ngay sau khi đăng nhập. Khách hàng cũng có thể đăng ký tài khoản mới từ website.

> **Lưu ý:** File tự tạo database nếu chưa có, nhưng không xóa dữ liệu cũ. Nếu database `chibestshop` đã có bảng trùng tên, hãy sao lưu rồi xóa database đó trước khi import lại. Tài khoản MySQL cần quyền tạo database. File chứa dữ liệu từ bản sao lưu, bao gồm tài khoản, giỏ hàng, đơn hàng và các dữ liệu liên quan; chỉ chia sẻ nếu bạn được phép phân phối chúng. Tài khoản admin demo: `admin@chibestshop.local` / `Admin123!`.

## Cấu trúc thư mục chính

```text
admin/       Khu vực quản trị và các chức năng admin
assets/      CSS, JavaScript và hình ảnh giao diện
classes/     Các lớp dùng chung, bao gồm kết nối database
config/      Cấu hình ứng dụng và database
helpers/     Hàm tiện ích, router và xử lý request
layouts/     Layout dùng chung cho giao diện cửa hàng và admin
pages/       Các trang và chức năng phía khách hàng
uploads/     Hình ảnh sản phẩm được tải lên
```

## Đường dẫn sử dụng

- Trang cửa hàng: `http://localhost/Chibestshop/`
- Đăng nhập quản trị: `http://localhost/Chibestshop/admin/`
- phpMyAdmin: `http://localhost/phpmyadmin/`

## Kiểm tra nhanh sau khi cài đặt

1. Mở trang chủ và kiểm tra danh mục, sản phẩm.
2. Mở một sản phẩm, chọn biến thể còn hàng và thêm vào giỏ.
3. Thử cập nhật số lượng hoặc xóa sản phẩm khỏi giỏ.
4. Đăng nhập tài khoản khách hàng, nhập thông tin giao hàng và tạo đơn hàng.
5. Đăng nhập tài khoản quản trị, mở danh sách đơn, xem chi tiết và thử cập nhật trạng thái.
