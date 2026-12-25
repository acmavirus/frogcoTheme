# Rà soát Frogco

## Giao diện và bố cục

- Biến thể màu trong Site Editor quyết định bảng màu khi Frogco Admin đang dùng màu mặc định. Màu đã tùy chỉnh từ Frogco Admin áp dụng trên website. Logo sáng và tối dùng màu nền hiệu lực để chọn biến thể.
- Sidebar trái hoặc phải chỉ hiển thị khi sidebar chính có widget. Trên màn hình hẹp, sidebar nằm dưới nội dung. Header cố định và cuộn mượt sử dụng các tùy chọn giao diện hiện có.
- Các template có điểm đến cho liên kết bỏ qua điều hướng. Kết quả tìm kiếm và lưu trữ dùng tiêu đề cấp 1. Template bài viết hiển thị danh sách bình luận, phân trang và biểu mẫu khi WordPress cho phép.
- Pattern Hero lấy tên và mô tả của website. Khi website chưa có mô tả, pattern chỉ hiển thị tên.

## Trình chỉnh sửa

- Khi lưu, Frogco Editor giữ trạng thái hiện tại, bao gồm bài chờ duyệt hoặc đã lên lịch. Chuyển sang công khai hoặc riêng tư yêu cầu quyền xuất bản tương ứng với bài viết hoặc trang.
- Nội dung HTML, dữ liệu cây và tùy chỉnh CSS giữ dấu gạch chéo ngược. Yêu cầu lưu có JSON cấu trúc lỗi trả thông báo lỗi. Bản nháp dùng URL xem trước của WordPress.
- Studio Body sắp thứ tự các section dùng bởi shortcode `[frogco_home_sections]`. Có thể chèn shortcode này ở vị trí mong muốn trong trang đã chọn làm trang chủ.

## Kiểm tra lại

1. Trong Site Editor, chọn Dark và kiểm tra màu nền, màu chữ và logo phía ngoài website.
2. Chọn sidebar trái hoặc phải, thêm widget hiện có và kiểm tra ở chiều rộng máy tính lẫn điện thoại.
3. Mở một bài chờ duyệt bằng Frogco Editor, lưu rồi kiểm tra lại trạng thái và URL xem trước.
4. Mở một bài viết có bình luận hoặc đang mở bình luận và kiểm tra template Single.

Các template hoặc template part đã lưu trong Site Editor có thể được WordPress ưu tiên khi hiển thị. Kiểm tra các bản tùy chỉnh đó nếu website tiếp tục hiển thị bố cục cũ.
