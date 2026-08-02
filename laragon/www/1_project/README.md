# DuAn1 hoàn chỉnh

Bản này đã gộp chức năng quản trị tài khoản của `DA` với giỏ hàng/đặt hàng của `DuAn1-main`.

## Cài đặt trên XAMPP

1. Chép thư mục dự án vào `htdocs`.
2. Mở phpMyAdmin, chọn **Import** và nhập file `project_1.sql`.
3. Kiểm tra cấu hình MySQL trong `commons/env.php`:
   - Database: `du_an1`
   - User: `root`
   - Password: để trống theo cấu hình XAMPP mặc định.
4. Nếu đang dùng database cũ, có thể chạy `update_variants.sql` thay cho việc import lại toàn bộ dữ liệu.
5. Truy cập địa chỉ theo tên thư mục, ví dụ:
   - `http://localhost/DuAn1-hoan-chinh/`

`BASE_URL` được tự nhận theo tên thư mục, không cần sửa khi đổi tên dự án.

## Tài khoản mẫu

- Admin: `admin@gmail.com` / `admin123`
- Nhân viên: `staff@gmail.com` / `staff123`
- Khách hàng: `a@gmail.com` / `123456`

## Biến thể sản phẩm

Trong trang thêm/sửa sản phẩm, mỗi dòng biến thể là một tổ hợp độc lập:

- Màu
- Dung lượng
- Giá bán
- Tồn kho
- SKU

Ở trang chi tiết, khách chọn **màu** và **dung lượng** tách riêng. Hệ thống tìm đúng tổ hợp để cập nhật giá, tồn kho và đưa đúng `variant_id` vào giỏ hàng/đơn hàng.
