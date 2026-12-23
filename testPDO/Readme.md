# LAB 5 - PDO MYSQL & SQLITE

## 1. Giống nhau
- Đều sử dụng PDO trong PHP để kết nối cơ sở dữ liệu.
- Đều sử dụng câu lệnh SQL để truy vấn dữ liệu.
- Đều có thể sử dụng `query()` và `fetchAll(PDO::FETCH_ASSOC)` để lấy dữ liệu.
- Đều có thể xử lý lỗi bằng `try...catch`.

## 2. Khác nhau
- MySQL cần máy chủ MySQL đang chạy.
- SQLite lưu dữ liệu trực tiếp trong file `.sqlite`, không cần máy chủ riêng.
- MySQL kết nối bằng host, database, username và password.
- SQLite kết nối bằng đường dẫn đến file cơ sở dữ liệu.

## 3. Kết luận
PDO hỗ trợ kết nối và truy vấn cả MySQL và SQLite. Hai loại cơ sở dữ liệu có cách kết nối khác nhau nhưng thao tác truy vấn dữ liệu tương tự nhau.