# Frogco cho WordPress.org

Từ thư mục gốc của theme, chạy `python release/wordpress-org/build.py` để tạo `dist/frogco-wordpress-org.zip`. Gói này có một thư mục gốc `frogco/`. Cài gói vào bản WordPress thử sạch, bật `WP_DEBUG` tại môi trường thử và chạy Theme Check cho theme vừa cài.

Bản WordPress.org dùng Site Editor và block lõi để tùy chỉnh đầu trang, chân trang, điều hướng và nội dung. Gói chỉ chứa mã cần để dựng giao diện. Builder thương mại, shortcode, tùy chọn SEO và can thiệp phần head, quản lý license và updater GitHub thuộc bản phát hành riêng.

Ảnh `release/wordpress-org/screenshot.png` được chụp từ bản WordPress.org chạy trên WordPress Playground. Khi cập nhật giao diện, dùng `python release/wordpress-org/build.py --preview --output <duong-dan-tam>.zip` để dựng bản chụp mới, rồi chạy lại lệnh build chính thức.

Website đã lưu template hoặc nội dung có shortcode của bản thương mại cần thử chuyển sang các block tương ứng trước khi dùng bản WordPress.org.
