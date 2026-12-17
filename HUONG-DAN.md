# PhoneStore Omnichannel System

Website bán điện thoại đa kênh: PHP 8 + PDO + MySQL (MariaDB), HTML, CSS và JavaScript thuần.

## Chạy web

- **Cách 1, trên máy này:** bấm đúp `ChayWeb.bat`. Web mở tại http://localhost:8080. Tắt bằng cách đóng cửa sổ đó rồi chạy `TatWeb.bat`.
- **Cách 2, dùng XAMPP:** chép thư mục này vào `htdocs/phonestore` (bỏ qua `runtime` và `data`), sửa `db_port` thành `3306` trong `config.php`, tạo CSDL `phonestore_omnichannel` trong phpMyAdmin rồi nhập tệp `database/phonestore_omnichannel.sql`. Mở http://localhost/phonestore.

Đưa dữ liệu về ban đầu (xoá hết đơn đã đặt thử), khi web đang chạy:

    runtime\php\php.exe -c runtime\php\php.ini database\setup.php --reset

## Tài khoản dùng thử

| Vai trò | Email | Mật khẩu |
|---|---|---|
| Quản trị viên | admin@phonestore.test | Admin@123 |
| Nhân viên | nhanvien@phonestore.test | Staff@123 |
| Khách hàng | khach@phonestore.test | Khach@123 |

Đổi các mật khẩu này trước khi đưa web lên mạng thật.

## 7 bước trong báo cáo nằm ở đâu

| Bước trong báo cáo | Trên web |
|---|---|
| 1. Đăng nhập / FaceID | `?p=login`, bật FaceID ở Tài khoản > Thông tin và FaceID |
| 2. Tìm theo chi nhánh | `?p=shop`, bộ lọc "Nơi còn hàng"; nút "Xem hàng tại" trên đầu trang |
| 3. Chi tiết và hình thức nhận | `?p=product&id=1` |
| 4. Giỏ hàng và lịch hẹn | `?p=cart`, `?p=booking` |
| 5. Thanh toán, QR check-in | `?p=checkout`, `?p=order`; nhân viên quét ở Quản trị > Quét mã QR |
| 6. Hoá đơn điện tử | Nút Hoá đơn trong trang đơn hàng |
| 7. Giấy bảo hành | `?p=warranty`, ví dụ mã `WAR-30012` |

Kịch bản trình bày: đăng nhập khách, đặt giữ máy, bấm "Mô phỏng đã chuyển khoản", chép mã CHECKIN, đăng nhập nhân viên, quét mã và giao máy, rồi mở hoá đơn và thẻ bảo hành.

## Phần mô phỏng

- **FaceID:** camera chỉ để hiển thị. Hệ thống nhận ra thiết bị bằng một khoá bí mật lưu trên trình duyệt, CSDL giữ mã băm trong `users.face_data_hash`. Không so khớp khuôn mặt thật.
- **Thanh toán QR, trả góp:** không nối ngân hàng. Hàm `do_pay_demo` trong `app/actions.php` là chỗ thay bằng webhook VNPay hoặc MoMo. Phải bỏ hàm này khi bán thật.
- **Hoá đơn:** không có giá trị kê khai thuế.
- **Dữ liệu:** địa chỉ, số điện thoại chi nhánh, giá, đơn hàng và đánh giá có sẵn đều là dữ liệu mẫu.

## Cấu trúc

    index.php            điểm vào duy nhất
    config.php           kết nối CSDL
    app/core.php         kết nối PDO, phiên, bảo mật, giỏ hàng, nghiệp vụ đơn hàng
    app/actions.php      xử lý biểu mẫu
    app/api.php          API JSON (gợi ý, tồn kho, khung giờ, FaceID)
    app/views/           trang khách hàng
    app/admin/           trang quản trị
    database/            tệp SQL và script nhập dữ liệu
    assets/              CSS, JS, hình ảnh
