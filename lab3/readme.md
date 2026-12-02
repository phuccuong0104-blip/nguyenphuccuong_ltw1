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