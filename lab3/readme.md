# Tìm hiểu các lệnh nhúng file trong PHP

## 1. include
Dùng để nhúng một file PHP vào file hiện tại.
Nếu file không tồn tại, PHP cảnh báo nhưng chương trình vẫn tiếp tục chạy.

## 2. require
Dùng để nhúng file PHP bắt buộc.
Nếu file không tồn tại, chương trình sẽ báo lỗi và dừng thực thi.

## 3. include_once
Nhúng file PHP tối đa một lần, tránh nhúng trùng lặp.

## 4. require_once
Nhúng file PHP bắt buộc và chỉ nhúng tối đa một lần.

## Nhận xét
- include và require khác nhau ở cách xử lý khi file không tồn tại.
- include_once và require_once giúp tránh nhúng một file nhiều lần.

## So sánh phương thức GET và POST (Lab 3 - Câu F)

- **Cách thức truyền dữ liệu:**
  - **GET:** Đính kèm dữ liệu trực tiếp vào chuỗi truy vấn (Query String) trên thanh địa chỉ URL (`?key=value&...`).
  - **POST:** Đóng gói dữ liệu bên trong phần thân của yêu cầu HTTP (**Request Body**), không hiển thị trực tiếp trên thanh địa chỉ URL.
- **Vị trí dữ liệu được truyền:**
  - **GET:** Truyền qua **URL (Query String)**.
  - **POST:** Truyền qua **Request Body**.
- **Trường hợp nên sử dụng:**
  - **Nên dùng GET:** Tìm kiếm, lọc dữ liệu, phân trang, chia sẻ đường dẫn có chứa tham số hoặc các thao tác chỉ đọc dữ liệu (không làm thay đổi trạng thái hệ thống).
  - **Nên dùng POST:** Gửi biểu mẫu đăng nhập/đăng ký, dữ liệu nhạy cảm, dữ liệu lớn/dài hoặc các thao tác thêm, sửa, xóa dữ liệu trên server.