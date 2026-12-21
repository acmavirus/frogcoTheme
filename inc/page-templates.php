<?php
/**
 * Built-in Page Template Library for Frogco Page/Post Editor.
 *
 * Every template uses the native 4-level HTML5 tree structure:
 * Section -> Row -> Column -> Element
 * so imported content is 100% editable in Layers, Inspector, and iframe preview.
 *
 * @package FrogcoTheme
 * @since 1.4.3
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the list of ready-to-import page templates.
 *
 * @return array<int, array{id: string, name: string, category: string, desc: string, wireframe: string, tree: array<int,array<string,mixed>>}>
 */
function frogcotheme_get_page_templates() {
	return array(
		array(
			'id'        => 'home-agency',
			'name'      => __( 'Trang chủ Doanh nghiệp', 'frogcotheme' ),
			'category'  => __( 'Trang chủ', 'frogcotheme' ),
			'desc'      => __( 'Hero căn giữa + 3 cột Dịch vụ + 2 cột Giới thiệu + CTA.', 'frogcotheme' ),
			'wireframe' => 'hero-3-2-cta',
			'tree'      => array(
				array(
					'type'     => 'section',
					'data'     => array( 'label' => 'Hero', 'bg' => '#f0fdf4', 'color' => '#111827', 'padding_y' => 72, 'width' => 'boxed' ),
					'children' => array(
						array(
							'type'     => 'row',
							'data'     => array( 'gap' => 24, 'align' => 'center' ),
							'children' => array(
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 12, 'align' => 'center', 'bg' => '', 'padding' => 0 ),
									'children' => array(
										array( 'type' => 'heading', 'data' => array( 'text' => 'Giải pháp số toàn diện cho doanh nghiệp', 'level' => 'h2', 'align' => 'center' ) ),
										array( 'type' => 'text', 'data' => array( 'content' => 'Xây dựng website nhanh, chuẩn SEO và tối ưu tỷ lệ chuyển đổi trên mọi thiết bị.' ) ),
										array( 'type' => 'button', 'data' => array( 'label' => 'Nhận tư vấn miễn phí', 'url' => '#contact', 'align' => 'center' ) ),
									),
								),
							),
						),
					),
				),
				array(
					'type'     => 'section',
					'data'     => array( 'label' => 'Dịch vụ', 'bg' => '#ffffff', 'color' => '#111827', 'padding_y' => 56, 'width' => 'boxed' ),
					'children' => array(
						array(
							'type'     => 'row',
							'data'     => array( 'gap' => 24, 'align' => 'top' ),
							'children' => array(
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 12, 'align' => 'center', 'bg' => '', 'padding' => 0 ),
									'children' => array(
										array( 'type' => 'heading', 'data' => array( 'text' => 'Dịch vụ nổi bật', 'level' => 'h2', 'align' => 'center' ) ),
									),
								),
							),
						),
						array(
							'type'     => 'row',
							'data'     => array( 'gap' => 24, 'align' => 'top' ),
							'children' => array(
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 4, 'align' => 'left', 'bg' => '', 'padding' => 0 ),
									'children' => array(
										array( 'type' => 'card', 'data' => array( 'title' => 'Thiết kế Website', 'desc' => 'Giao diện hiện đại, chuẩn HTML5, tốc độ tải vượt trội.', 'link_lbl' => 'Chi tiết', 'link_url' => '#' ) ),
									),
								),
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 4, 'align' => 'left', 'bg' => '', 'padding' => 0 ),
									'children' => array(
										array( 'type' => 'card', 'data' => array( 'title' => 'Tối ưu SEO', 'desc' => 'Cấu trúc heading và schema chuẩn giúp tăng thứ hạng bền vững.', 'link_lbl' => 'Chi tiết', 'link_url' => '#' ) ),
									),
								),
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 4, 'align' => 'left', 'bg' => '', 'padding' => 0 ),
									'children' => array(
										array( 'type' => 'card', 'data' => array( 'title' => 'Vận hành & Bảo trì', 'desc' => 'Cập nhật định kỳ, sao lưu tự động và hỗ trợ kỹ thuật nhanh.', 'link_lbl' => 'Chi tiết', 'link_url' => '#' ) ),
									),
								),
							),
						),
					),
				),
				array(
					'type'     => 'section',
					'data'     => array( 'label' => 'Giới thiệu ngắn', 'bg' => '#f8fafc', 'color' => '#111827', 'padding_y' => 56, 'width' => 'boxed' ),
					'children' => array(
						array(
							'type'     => 'row',
							'data'     => array( 'gap' => 32, 'align' => 'center' ),
							'children' => array(
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 6, 'align' => 'left', 'bg' => '', 'padding' => 0 ),
									'children' => array(
										array( 'type' => 'heading', 'data' => array( 'text' => 'Đồng hành phát triển dài hạn', 'level' => 'h2', 'align' => 'left' ) ),
										array( 'type' => 'text', 'data' => array( 'content' => 'Chúng tôi tập trung vào hiệu quả thực tế, mã nguồn gọn nhẹ dễ mở rộng và trải nghiệm mượt mà cho cả người quản trị lẫn khách hàng.' ) ),
										array( 'type' => 'button', 'data' => array( 'label' => 'Xem hồ sơ năng lực', 'url' => '#', 'align' => 'left' ) ),
									),
								),
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 6, 'align' => 'center', 'bg' => '#e2e8f0', 'padding' => 40 ),
									'children' => array(
										array( 'type' => 'text', 'data' => array( 'content' => 'Chèn hình ảnh giới thiệu bằng cách thay element này thành Hình ảnh.' ) ),
									),
								),
							),
						),
					),
				),
				array(
					'type'     => 'section',
					'data'     => array( 'label' => 'CTA', 'bg' => '#111827', 'color' => '#ffffff', 'padding_y' => 56, 'width' => 'boxed' ),
					'children' => array(
						array(
							'type'     => 'row',
							'data'     => array( 'gap' => 24, 'align' => 'center' ),
							'children' => array(
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 12, 'align' => 'center', 'bg' => '', 'padding' => 0 ),
									'children' => array(
										array( 'type' => 'heading', 'data' => array( 'text' => 'Sẵn sàng bắt đầu dự án của bạn?', 'level' => 'h2', 'align' => 'center' ) ),
										array( 'type' => 'button', 'data' => array( 'label' => 'Liên hệ ngay', 'url' => '#contact', 'align' => 'center' ) ),
									),
								),
							),
						),
					),
				),
			),
		),
		array(
			'id'        => 'landing-sales',
			'name'      => __( 'Landing Page & Bảng giá', 'frogcotheme' ),
			'category'  => __( 'Landing', 'frogcotheme' ),
			'desc'      => __( 'Hero bán hàng + 3 điểm nổi bật + Bảng giá 3 gói.', 'frogcotheme' ),
			'wireframe' => 'hero-pricing',
			'tree'      => array(
				array(
					'type'     => 'section',
					'data'     => array( 'label' => 'Hero Bán hàng', 'bg' => '#111827', 'color' => '#ffffff', 'padding_y' => 72, 'width' => 'boxed' ),
					'children' => array(
						array(
							'type'     => 'row',
							'data'     => array( 'gap' => 24, 'align' => 'center' ),
							'children' => array(
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 12, 'align' => 'center', 'bg' => '', 'padding' => 0 ),
									'children' => array(
										array( 'type' => 'heading', 'data' => array( 'text' => 'Tăng tốc triển khai website trong vài giờ', 'level' => 'h2', 'align' => 'center' ) ),
										array( 'type' => 'text', 'data' => array( 'content' => 'Chọn gói phù hợp, cài đặt nhanh chóng và toàn quyền tùy biến theo thương hiệu riêng.' ) ),
										array( 'type' => 'button', 'data' => array( 'label' => 'Chọn gói ngay', 'url' => '#pricing', 'align' => 'center' ) ),
									),
								),
							),
						),
					),
				),
				array(
					'type'     => 'section',
					'data'     => array( 'label' => 'Bảng giá', 'bg' => '#ffffff', 'color' => '#111827', 'padding_y' => 60, 'width' => 'boxed' ),
					'children' => array(
						array(
							'type'     => 'row',
							'data'     => array( 'gap' => 24, 'align' => 'top' ),
							'children' => array(
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 12, 'align' => 'center', 'bg' => '', 'padding' => 0 ),
									'children' => array(
										array( 'type' => 'heading', 'data' => array( 'text' => 'Bảng giá dịch vụ', 'level' => 'h2', 'align' => 'center' ) ),
									),
								),
							),
						),
						array(
							'type'     => 'row',
							'data'     => array( 'gap' => 24, 'align' => 'top' ),
							'children' => array(
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 4, 'align' => 'left', 'bg' => '#f8fafc', 'padding' => 24 ),
									'children' => array(
										array( 'type' => 'heading', 'data' => array( 'text' => 'Cơ bản', 'level' => 'h3', 'align' => 'left' ) ),
										array( 'type' => 'text', 'data' => array( 'content' => 'Dành cho website cá nhân hoặc trang giới thiệu nhỏ gọn.' ) ),
										array( 'type' => 'button', 'data' => array( 'label' => 'Đăng ký', 'url' => '#', 'align' => 'left' ) ),
									),
								),
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 4, 'align' => 'left', 'bg' => '#f0fdf4', 'padding' => 24 ),
									'children' => array(
										array( 'type' => 'heading', 'data' => array( 'text' => 'Chuyên nghiệp', 'level' => 'h3', 'align' => 'left' ) ),
										array( 'type' => 'text', 'data' => array( 'content' => 'Đầy đủ tính năng cho doanh nghiệp đang mở rộng.' ) ),
										array( 'type' => 'button', 'data' => array( 'label' => 'Chọn gói này', 'url' => '#', 'align' => 'left' ) ),
									),
								),
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 4, 'align' => 'left', 'bg' => '#f8fafc', 'padding' => 24 ),
									'children' => array(
										array( 'type' => 'heading', 'data' => array( 'text' => 'Doanh nghiệp', 'level' => 'h3', 'align' => 'left' ) ),
										array( 'type' => 'text', 'data' => array( 'content' => 'Tùy biến theo yêu cầu và ưu tiên hỗ trợ kỹ thuật.' ) ),
										array( 'type' => 'button', 'data' => array( 'label' => 'Liên hệ báo giá', 'url' => '#', 'align' => 'left' ) ),
									),
								),
							),
						),
					),
				),
			),
		),
		array(
			'id'        => 'about-us',
			'name'      => __( 'Trang Giới thiệu', 'frogcotheme' ),
			'category'  => __( 'Nội dung', 'frogcotheme' ),
			'desc'      => __( 'Tiêu đề + 2 cột Câu chuyện + 3 cột Giá trị cốt lõi.', 'frogcotheme' ),
			'wireframe' => 'about-2-3',
			'tree'      => array(
				array(
					'type'     => 'section',
					'data'     => array( 'label' => 'Mở đầu', 'bg' => '#f8fafc', 'color' => '#111827', 'padding_y' => 56, 'width' => 'boxed' ),
					'children' => array(
						array(
							'type'     => 'row',
							'data'     => array( 'gap' => 24, 'align' => 'center' ),
							'children' => array(
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 12, 'align' => 'center', 'bg' => '', 'padding' => 0 ),
									'children' => array(
										array( 'type' => 'heading', 'data' => array( 'text' => 'Về chúng tôi', 'level' => 'h2', 'align' => 'center' ) ),
										array( 'type' => 'text', 'data' => array( 'content' => 'Chúng tôi tạo ra những sản phẩm số gọn gàng, đáng tin cậy và dễ sử dụng.' ) ),
									),
								),
							),
						),
					),
				),
				array(
					'type'     => 'section',
					'data'     => array( 'label' => 'Câu chuyện', 'bg' => '#ffffff', 'color' => '#111827', 'padding_y' => 52, 'width' => 'boxed' ),
					'children' => array(
						array(
							'type'     => 'row',
							'data'     => array( 'gap' => 32, 'align' => 'top' ),
							'children' => array(
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 6, 'align' => 'left', 'bg' => '', 'padding' => 0 ),
									'children' => array(
										array( 'type' => 'heading', 'data' => array( 'text' => 'Sứ mệnh', 'level' => 'h3', 'align' => 'left' ) ),
										array( 'type' => 'text', 'data' => array( 'content' => 'Đơn giản hóa việc xây dựng và quản trị website giúp mọi doanh nghiệp tiết kiệm thời gian và chi phí.' ) ),
									),
								),
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 6, 'align' => 'left', 'bg' => '', 'padding' => 0 ),
									'children' => array(
										array( 'type' => 'heading', 'data' => array( 'text' => 'Tầm nhìn', 'level' => 'h3', 'align' => 'left' ) ),
										array( 'type' => 'text', 'data' => array( 'content' => 'Trở thành nền tảng giao diện WordPress nhẹ, ổn định và dễ tùy biến cho đội ngũ thiết kế lẫn chủ doanh nghiệp.' ) ),
									),
								),
							),
						),
					),
				),
				array(
					'type'     => 'section',
					'data'     => array( 'label' => 'Giá trị cốt lõi', 'bg' => '#f8fafc', 'color' => '#111827', 'padding_y' => 52, 'width' => 'boxed' ),
					'children' => array(
						array(
							'type'     => 'row',
							'data'     => array( 'gap' => 24, 'align' => 'top' ),
							'children' => array(
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 4, 'align' => 'left', 'bg' => '', 'padding' => 0 ),
									'children' => array(
										array( 'type' => 'card', 'data' => array( 'title' => 'Tối giản', 'desc' => 'Chỉ giữ lại những thành phần thật sự hữu ích.', 'link_lbl' => '', 'link_url' => '' ) ),
									),
								),
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 4, 'align' => 'left', 'bg' => '', 'padding' => 0 ),
									'children' => array(
										array( 'type' => 'card', 'data' => array( 'title' => 'Minh bạch', 'desc' => 'Mã nguồn rõ ràng, dễ bảo trì và nâng cấp.', 'link_lbl' => '', 'link_url' => '' ) ),
									),
								),
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 4, 'align' => 'left', 'bg' => '', 'padding' => 0 ),
									'children' => array(
										array( 'type' => 'card', 'data' => array( 'title' => 'Hiệu quả', 'desc' => 'Tối ưu trải nghiệm người dùng và tốc độ thực tế.', 'link_lbl' => '', 'link_url' => '' ) ),
									),
								),
							),
						),
					),
				),
			),
		),
		array(
			'id'        => 'services',
			'name'      => __( 'Trang Dịch vụ', 'frogcotheme' ),
			'category'  => __( 'Nội dung', 'frogcotheme' ),
			'desc'      => __( 'Banner + 2 hàng × 3 thẻ Dịch vụ + CTA.', 'frogcotheme' ),
			'wireframe' => 'grid-6',
			'tree'      => array(
				array(
					'type'     => 'section',
					'data'     => array( 'label' => 'Danh sách Dịch vụ', 'bg' => '#ffffff', 'color' => '#111827', 'padding_y' => 56, 'width' => 'boxed' ),
					'children' => array(
						array(
							'type'     => 'row',
							'data'     => array( 'gap' => 24, 'align' => 'center' ),
							'children' => array(
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 12, 'align' => 'center', 'bg' => '', 'padding' => 0 ),
									'children' => array(
										array( 'type' => 'heading', 'data' => array( 'text' => 'Dịch vụ của chúng tôi', 'level' => 'h2', 'align' => 'center' ) ),
										array( 'type' => 'text', 'data' => array( 'content' => 'Linh hoạt lựa chọn từng hạng mục phù hợp nhu cầu thực tế.' ) ),
									),
								),
							),
						),
						array(
							'type'     => 'row',
							'data'     => array( 'gap' => 24, 'align' => 'top' ),
							'children' => array(
								array( 'type' => 'col', 'data' => array( 'span' => 4, 'align' => 'left', 'bg' => '', 'padding' => 0 ), 'children' => array( array( 'type' => 'card', 'data' => array( 'title' => 'Tư vấn giải pháp', 'desc' => 'Khảo sát và đề xuất kiến trúc phù hợp.', 'link_lbl' => 'Xem thêm', 'link_url' => '#' ) ) ) ),
								array( 'type' => 'col', 'data' => array( 'span' => 4, 'align' => 'left', 'bg' => '', 'padding' => 0 ), 'children' => array( array( 'type' => 'card', 'data' => array( 'title' => 'Thiết kế giao diện', 'desc' => 'Tối ưu UX trên desktop và mobile.', 'link_lbl' => 'Xem thêm', 'link_url' => '#' ) ) ) ),
								array( 'type' => 'col', 'data' => array( 'span' => 4, 'align' => 'left', 'bg' => '', 'padding' => 0 ), 'children' => array( array( 'type' => 'card', 'data' => array( 'title' => 'Lập trình tính năng', 'desc' => 'Phát triển module riêng theo yêu cầu.', 'link_lbl' => 'Xem thêm', 'link_url' => '#' ) ) ) ),
							),
						),
						array(
							'type'     => 'row',
							'data'     => array( 'gap' => 24, 'align' => 'top' ),
							'children' => array(
								array( 'type' => 'col', 'data' => array( 'span' => 4, 'align' => 'left', 'bg' => '', 'padding' => 0 ), 'children' => array( array( 'type' => 'card', 'data' => array( 'title' => 'Tối ưu hiệu năng', 'desc' => 'Cải thiện tốc độ tải và Core Web Vitals.', 'link_lbl' => 'Xem thêm', 'link_url' => '#' ) ) ) ),
								array( 'type' => 'col', 'data' => array( 'span' => 4, 'align' => 'left', 'bg' => '', 'padding' => 0 ), 'children' => array( array( 'type' => 'card', 'data' => array( 'title' => 'Bảo trì hệ thống', 'desc' => 'Theo dõi, cập nhật và sao lưu định kỳ.', 'link_lbl' => 'Xem thêm', 'link_url' => '#' ) ) ) ),
								array( 'type' => 'col', 'data' => array( 'span' => 4, 'align' => 'left', 'bg' => '', 'padding' => 0 ), 'children' => array( array( 'type' => 'card', 'data' => array( 'title' => 'Đào tạo quản trị', 'desc' => 'Hướng dẫn đội ngũ vận hành website dễ dàng.', 'link_lbl' => 'Xem thêm', 'link_url' => '#' ) ) ) ),
							),
						),
					),
				),
			),
		),
		array(
			'id'        => 'contact-page',
			'name'      => __( 'Trang Liên hệ', 'frogcotheme' ),
			'category'  => __( 'Liên hệ', 'frogcotheme' ),
			'desc'      => __( 'Tự động lấy thông tin liên hệ & mạng xã hội từ FrogcoTheme Admin.', 'frogcotheme' ),
			'wireframe' => 'contact-2',
			'tree'      => array(
				array(
					'type'     => 'section',
					'data'     => array( 'label' => 'Liên hệ', 'bg' => '#f8fafc', 'color' => '#111827', 'padding_y' => 56, 'width' => 'boxed' ),
					'children' => array(
						array(
							'type'     => 'row',
							'data'     => array( 'gap' => 32, 'align' => 'top' ),
							'children' => array(
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 6, 'align' => 'left', 'bg' => '', 'padding' => 0 ),
									'children' => array(
										array( 'type' => 'heading', 'data' => array( 'text' => 'Liên hệ với chúng tôi', 'level' => 'h2', 'align' => 'left' ) ),
										array( 'type' => 'text', 'data' => array( 'content' => 'Thông tin dưới đây được đồng bộ tự động từ cài đặt FrogcoTheme.' ) ),
										array( 'type' => 'html', 'data' => array( 'content' => '[frogco_contact_list]' ) ),
										array( 'type' => 'html', 'data' => array( 'content' => '[frogco_social]' ) ),
									),
								),
								array(
									'type'     => 'col',
									'data'     => array( 'span' => 6, 'align' => 'left', 'bg' => '#ffffff', 'padding' => 28 ),
									'children' => array(
										array( 'type' => 'heading', 'data' => array( 'text' => 'Gửi yêu cầu tư vấn', 'level' => 'h3', 'align' => 'left' ) ),
										array( 'type' => 'text', 'data' => array( 'content' => 'Dán shortcode form liên hệ (Contact Form 7, WPForms...) vào khối HTML bên dưới.' ) ),
										array( 'type' => 'html', 'data' => array( 'content' => '' ) ),
									),
								),
							),
						),
					),
				),
			),
		),
	);
}
