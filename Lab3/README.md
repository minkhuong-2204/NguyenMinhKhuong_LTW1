1. Mục đích và lợi ích của Function
- Mục đích: Đóng gói một khối lệnh thực hiện một nhiệm vụ cụ thể.
- Lợi ích: Tái sử dụng mã nguồn, giúp chương trình rõ ràng, dễ đọc, dễ bảo trì và sửa lỗi.

2. Các loại Function đã sử dụng
- Hàm có sẵn của PHP (Built-in functions): number_format().
- Hàm tự định nghĩa (User-defined functions):
  + Hàm có giá trị trả về: getTotalQuantity(), getTotalPrice(), formatPrice().
  + Hàm không có giá trị trả về (in trực tiếp giao diện): showProductTable().

3. Phân biệt Parameter và Argument
- Parameter (Tham số): Là biến được khai báo trong phần định nghĩa hàm (Ví dụ: $price, $currency, $decimals trong function formatPrice($price, $currency, $decimals)).
- Argument (Đối số): Là giá trị thực tế được truyền vào khi gọi hàm (Ví dụ: $product['price'], "VNĐ", 2 khi gọi formatPrice($product['price'], "VNĐ", 2)).

4. Xác định hàm sử dụng tham số mặc định
- formatPrice($price, $currency = 'đ', $decimals = 0): Mặc định đơn vị là 'đ' và `0` chữ số thập phân.
- showProductTable($products, $tableTitle, $currency = 'đ', $decimals = 0): Mặc định truyền 'đ' và `0` chữ số thập phân vào formatPrice().

5. Phân biệt return và echo
- return: Trả kết quả về cho nơi gọi hàm để tiếp tục tính toán hoặc lưu trữ, đồng thời kết thúc thực thi hàm.
- echo: Xuất trực tiếp dữ liệu ra màn hình trình duyệt, không trả về giá trị để tái sử dụng trong biểu thức khác.

6. Lợi ích của việc tổ chức các hàm dùng chung trong file riêng
- Tách biệt phần xử lý logic và phần giao diện hiển thị giúp mã nguồn gọn gàng.
- Dễ dàng nhúng (include/require) và tái sử dụng ở nhiều trang khác nhau mà không cần viết lại.
- Thuận tiện nâng cấp, chỉnh sửa tập trung tại một nơi duy nhất.

7. Khi nào nên sử dụng Function, khi nào nên sử dụng Class và Object?
- Nên dùng Function: Khi xử lý các tác vụ độc lập, tính toán nhỏ lẻ, định dạng dữ liệu hoặc các hàm tiện ích dùng chung không cần lưu giữ trạng thái.
- Nên dùng Class và Object: Khi mô hình hóa các thực thể thực tế có nhiều thuộc tính đi kèm hành vi riêng biệt, cần quản lý trạng thái và mở rộng hệ thống lớn.

8. Ý nghĩa của từ khóa $this trong lớp
$this là biến giả đại diện cho chính đối tượng hiện tại đang gọi phương thức hoặc truy cập thuộc tính bên trong lớp.

9. Ý nghĩa của toán tử mũi tên (->)
Toán tử -> dùng để truy cập thuộc tính hoặc gọi phương thức của một đối tượng.

10. Lợi ích của việc tái sử dụng phương thức trong OOP
- Tránh lặp lại mã nguồn: Viết logic một lần và gọi lại ở nhiều nơi khác nhau.
- Dễ bảo trì và nâng cấp: Khi công thức thay đổi, chỉ cần sửa ở một phương thức duy nhất, mọi phương thức phụ thuộc sẽ tự động cập nhật theo.
- Giảm thiểu sai sót: Đảm bảo tính nhất quán dữ liệu trong toàn bộ chương trình.

11. Cách thức truyền dữ liệu & Vị trí dữ liệu
- GET:  Dữ liệu được nối trực tiếp vào  URL (Query String)  dưới dạng cặp `key=value` sau dấu `?`. Dữ liệu hiển thị công khai trên thanh địa chỉ, bị giới hạn độ dài và có thể lưu trong lịch sử trình duyệt/cache.
- POST:  Dữ liệu được đóng gói và gửi ngầm bên trong  Request Body  của gói tin HTTP. Dữ liệu không hiển thị trên URL, không bị giới hạn dung lượng và bảo mật hơn khi truyền thông tin nhạy cảm.

12. Các trường hợp nên sử dụng
- Dùng GET khi: 
  + Lấy/truy xuất dữ liệu từ server mà không làm thay đổi trạng thái hệ thống (xem danh sách, đọc bài viết).
  + Tìm kiếm, lọc dữ liệu hoặc phân trang.
- Dùng POST khi: 
  + Gửi dữ liệu nhạy cảm (đăng nhập, mật khẩu, thông tin cá nhân).
  + Tạo mới hoặc thay đổi dữ liệu trên server (đăng ký tài khoản, thêm sản phẩm, gửi form liên hệ).
  + Gửi dữ liệu có dung lượng lớn hoặc tải tệp tin (upload hình ảnh, tài liệu).
