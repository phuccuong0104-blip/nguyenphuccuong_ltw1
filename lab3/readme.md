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
  # Lab 4 - PHP & MySQL (MySQLi Object-Oriented)

## 1. Phân biệt MySQL và phpMyAdmin
- **MySQL:** Hệ quản trị cơ sở dữ liệu quan hệ (RDBMS) lưu trữ, truy vấn và quản lý dữ liệu bằng SQL.
- **phpMyAdmin:** Ứng dụng web viết bằng PHP dùng giao diện trực quan để quản lý MySQL (tạo database/table, chạy SQL, import/export) dễ dàng hơn.

## 2. Phân biệt Database, Table, Record và Field
- **Database:** Cơ sở dữ liệu chứa tập hợp các bảng liên quan (ví dụ: `nguyenphuccuong_mydb1`).
- **Table:** Bảng dữ liệu gồm các hàng và cột (ví dụ: bảng `students`).
- **Record:** Một bản ghi/hàng dữ liệu đại diện cho một đối tượng cụ thể (ví dụ: thông tin của một sinh viên).
- **Field:** Một cột/trường dữ liệu đại diện cho một thuộc tính của bản ghi (ví dụ: `studentcode`, `fullname`, `phone`, `gender`).

## 3. Giải thích PRIMARY KEY, AUTO_INCREMENT và UNIQUE
- **PRIMARY KEY:** Khóa chính xác định duy nhất mỗi bản ghi trong bảng, không nhận `NULL` và không trùng lặp.
- **AUTO_INCREMENT:** Tự động tăng giá trị số nguyên (thường dùng cho `id`) mỗi khi thêm bản ghi mới.
- **UNIQUE:** Ràng buộc đảm bảo giá trị trong cột không bị trùng lặp giữa các bản ghi (nhưng vẫn có thể có `NULL` tùy cấu hình).

## 4. Phân biệt MySQLi Procedural và MySQLi Object-Oriented
- **MySQLi Procedural:** Gọi các hàm thủ tục và truyền biến kết nối `$conn` làm tham số đầu tiên (ví dụ: `mysqli_query($conn, $sql)`).
- **MySQLi Object-Oriented:** Làm việc theo hướng đối tượng thông qua instance của lớp `mysqli` và `mysqli_stmt` (ví dụ: `$this->conn->prepare($sql)`).

## 5. Phân biệt `fetch_assoc()` và `fetch_all()`
- **`fetch_assoc()`:** Lấy **một** dòng kết quả tiếp theo dưới dạng mảng kết hợp (`['tencot' => giatri]`), trả về `null` khi hết dữ liệu.
- **`fetch_all()`:** Lấy **tất cả** các dòng kết quả cùng lúc thành một mảng nhiều chiều (mặc định `MYSQLI_NUM`, hoặc `MYSQLI_ASSOC` nếu chỉ định).

## 6. Mục đích của Export và Import cơ sở dữ liệu
- **Export:** Xuất cấu trúc và dữ liệu CSDL ra file (thường là `.sql`) để sao lưu, chia sẻ hoặc nộp bài.
- **Import:** Nạp file `.sql` có sẵn vào hệ thống CSDL mới để khôi phục hoặc dựng lại dữ liệu nhanh chóng.