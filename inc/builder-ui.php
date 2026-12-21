<?php
/**
 * UI renderers for the standalone Header/Body/Footer Studio Editor
 * and the 3-tab Layout Configuration inside WP Admin.
 *
 * @package FrogcoTheme
 * @since 1.2.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the simplified Header Editor panel inside the standalone Studio.
 * Contains ONLY: Kho phần tử Header + Sơ đồ Header.
 *
 * @param string $active_tab Active panel slug.
 */
function frogcotheme_render_header_editor_panel( $active_tab ) {
	$builder  = frogcotheme_get_builder_settings();
	$header   = $builder['header'];
	$elements = frogcotheme_get_header_elements();
	$row_meta = array(
		'top'    => __( 'Top Bar (Hàng trên)', 'frogcotheme' ),
		'main'   => __( 'Main Header (Hàng chính)', 'frogcotheme' ),
		'bottom' => __( 'Bottom Bar (Hàng dưới)', 'frogcotheme' ),
	);
	?>
	<section class="ft-panel <?php echo 'header_editor' === $active_tab ? 'is-active' : ''; ?>" data-panel="header_editor">
		<div class="ft-card">
			<div class="ft-card__head">
				<h3><?php esc_html_e( 'Kho phần tử Header', 'frogcotheme' ); ?></h3>
				<p><?php esc_html_e( 'Kéo các phần tử thả vào ô Trái / Giữa / Phải của bất kỳ hàng nào.', 'frogcotheme' ); ?></p>
			</div>
			<div class="ft-palette" data-palette="header">
				<?php foreach ( $elements as $el_key => $el ) : ?>
					<div class="ft-chip" draggable="true" data-drag-scope="header" data-element="<?php echo esc_attr( $el_key ); ?>">
						<span class="dashicons <?php echo esc_attr( $el['icon'] ); ?>" aria-hidden="true"></span>
						<span><?php echo esc_html( $el['label'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="ft-card ft-builder-canvas" id="ft-header-canvas">
			<div class="ft-card__head ft-card__head--row">
				<h3><?php esc_html_e( 'Sơ đồ Header', 'frogcotheme' ); ?></h3>
				<a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>" target="_blank" rel="noopener noreferrer" class="button button-small"><?php esc_html_e( 'Menu WP', 'frogcotheme' ); ?></a>
			</div>

			<?php foreach ( $row_meta as $row_key => $row_label ) : $row = $header['rows'][ $row_key ]; ?>
				<div class="ft-hbuilder-row <?php echo ! empty( $row['enabled'] ) ? 'is-enabled' : 'is-disabled'; ?>" data-hrow="<?php echo esc_attr( $row_key ); ?>">
					<div class="ft-hbuilder-row__bar">
						<label class="ft-hbuilder-row__toggle">
							<input type="checkbox" data-hrow-prop="enabled" <?php checked( ! empty( $row['enabled'] ) ); ?> />
							<strong><?php echo esc_html( $row_label ); ?></strong>
						</label>
						<div class="ft-hbuilder-row__opts">
							<label title="<?php esc_attr_e( 'Chiều cao (px)', 'frogcotheme' ); ?>">
								<span>H</span>
								<input type="number" min="28" max="160" data-hrow-prop="height" value="<?php echo esc_attr( (int) $row['height'] ); ?>" />
							</label>
							<label title="<?php esc_attr_e( 'Màu nền', 'frogcotheme' ); ?>">
								<span>BG</span>
								<input type="color" data-hrow-prop="bg" value="<?php echo esc_attr( $row['bg'] ); ?>" />
							</label>
							<label title="<?php esc_attr_e( 'Màu chữ', 'frogcotheme' ); ?>">
								<span>Text</span>
								<input type="color" data-hrow-prop="color" value="<?php echo esc_attr( $row['color'] ); ?>" />
							</label>
							<label class="ft-inline-check">
								<input type="checkbox" data-hrow-prop="border" <?php checked( ! empty( $row['border'] ) ); ?> />
								<span><?php esc_html_e( 'Viền', 'frogcotheme' ); ?></span>
							</label>
							<label class="ft-inline-check">
								<input type="checkbox" data-hrow-prop="sticky" <?php checked( ! empty( $row['sticky'] ) ); ?> />
								<span>Sticky</span>
							</label>
						</div>
					</div>
					<div class="ft-hbuilder-slots">
						<?php
						foreach ( array( 'left' => __( 'Trái', 'frogcotheme' ), 'center' => __( 'Giữa', 'frogcotheme' ), 'right' => __( 'Phải', 'frogcotheme' ) ) as $slot_key => $slot_label ) :
							$slot_items = $row['slots'][ $slot_key ] ?? array();
							?>
							<div class="ft-dropzone" data-scope="header" data-row="<?php echo esc_attr( $row_key ); ?>" data-slot="<?php echo esc_attr( $slot_key ); ?>">
								<span class="ft-dropzone__label"><?php echo esc_html( $slot_label ); ?></span>
								<div class="ft-dropzone__items">
									<?php foreach ( $slot_items as $el_id ) : if ( ! isset( $elements[ $el_id ] ) ) { continue; } ?>
										<div class="ft-chip ft-chip--placed" draggable="true" data-drag-scope="header" data-element="<?php echo esc_attr( $el_id ); ?>">
											<span class="dashicons <?php echo esc_attr( $elements[ $el_id ]['icon'] ); ?>" aria-hidden="true"></span>
											<span><?php echo esc_html( $elements[ $el_id ]['label'] ); ?></span>
											<button type="button" class="ft-chip__remove" aria-label="<?php esc_attr_e( 'Gỡ', 'frogcotheme' ); ?>">&times;</button>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
}

/**
 * Renders the simplified Body Editor panel inside the standalone Studio.
 * Contains ONLY: Sắp xếp khối trang chủ (<section>).
 *
 * @param string $active_tab Active panel slug.
 */
function frogcotheme_render_body_editor_panel( $active_tab ) {
	$builder      = frogcotheme_get_builder_settings();
	$body         = $builder['body'];
	$section_meta = frogcotheme_get_body_sections();
	?>
	<section class="ft-panel <?php echo 'body_editor' === $active_tab ? 'is-active' : ''; ?>" data-panel="body_editor">
		<div class="ft-card">
			<div class="ft-card__head">
				<h3><?php esc_html_e( 'Sắp xếp khối trang chủ (<section>)', 'frogcotheme' ); ?></h3>
				<p><?php esc_html_e( 'Dùng nút mũi tên để đổi thứ tự và công tắc để bật/tắt từng khối.', 'frogcotheme' ); ?></p>
			</div>
			<div class="ft-section-list" id="ft-body-sections">
				<?php foreach ( $body['home_sections'] as $sec ) : $sid = $sec['id']; if ( ! isset( $section_meta[ $sid ] ) ) { continue; } ?>
					<div class="ft-section-item" data-section-id="<?php echo esc_attr( $sid ); ?>">
						<label class="ft-section-item__left">
							<input type="checkbox" class="ft-section-toggle" <?php checked( ! empty( $sec['enabled'] ) ); ?> />
							<span>
								<strong><?php echo esc_html( $section_meta[ $sid ]['label'] ); ?></strong>
								<small><?php echo esc_html( $section_meta[ $sid ]['desc'] ); ?></small>
							</span>
						</label>
						<div class="ft-section-item__actions">
							<button type="button" class="button button-small ft-sec-up" aria-label="<?php esc_attr_e( 'Di chuyển lên', 'frogcotheme' ); ?>">&uarr;</button>
							<button type="button" class="button button-small ft-sec-down" aria-label="<?php esc_attr_e( 'Di chuyển xuống', 'frogcotheme' ); ?>">&darr;</button>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
}

/**
 * Renders the simplified Footer Editor panel inside the standalone Studio.
 * Contains ONLY: Kho phần tử Footer + Lưới cột Footer.
 *
 * @param string $active_tab Active panel slug.
 */
function frogcotheme_render_footer_editor_panel( $active_tab ) {
	$builder  = frogcotheme_get_builder_settings();
	$footer   = $builder['footer'];
	$elements = frogcotheme_get_footer_elements();
	$cols     = max( 1, min( 4, (int) $footer['columns'] ) );
	?>
	<section class="ft-panel <?php echo 'footer_editor' === $active_tab ? 'is-active' : ''; ?>" data-panel="footer_editor">
		<div class="ft-card">
			<div class="ft-card__head">
				<h3><?php esc_html_e( 'Kho phần tử Footer', 'frogcotheme' ); ?></h3>
				<p><?php esc_html_e( 'Kéo phần tử thả vào các cột hoặc thanh dưới cùng của Footer.', 'frogcotheme' ); ?></p>
			</div>
			<div class="ft-palette" data-palette="footer">
				<?php foreach ( $elements as $el_key => $el ) : ?>
					<div class="ft-chip" draggable="true" data-drag-scope="footer" data-element="<?php echo esc_attr( $el_key ); ?>">
						<span class="dashicons <?php echo esc_attr( $el['icon'] ); ?>" aria-hidden="true"></span>
						<span><?php echo esc_html( $el['label'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="ft-card ft-builder-canvas" id="ft-footer-canvas">
			<div class="ft-card__head">
				<h3><?php esc_html_e( 'Lưới cột Footer', 'frogcotheme' ); ?></h3>
			</div>
			<div class="ft-fbuilder-grid" id="ft-fbuilder-grid" data-cols="<?php echo esc_attr( (string) $cols ); ?>">
				<?php for ( $i = 1; $i <= $cols; $i++ ) : $ck = 'col_' . $i; $items = $footer['slots'][ $ck ] ?? array(); ?>
					<div class="ft-fbuilder-col" data-fcol="<?php echo esc_attr( $ck ); ?>">
						<input type="text" class="ft-fcol-title-input" data-fcol-title="<?php echo esc_attr( $ck ); ?>" value="<?php echo esc_attr( $footer['col_titles'][ $ck ] ?? '' ); ?>" placeholder="<?php echo esc_attr( sprintf( __( 'Tiêu đề cột %d', 'frogcotheme' ), $i ) ); ?>" />
						<div class="ft-dropzone" data-scope="footer" data-slot="<?php echo esc_attr( $ck ); ?>">
							<div class="ft-dropzone__items">
								<?php foreach ( $items as $el_id ) : if ( ! isset( $elements[ $el_id ] ) ) { continue; } ?>
									<div class="ft-chip ft-chip--placed" draggable="true" data-drag-scope="footer" data-element="<?php echo esc_attr( $el_id ); ?>">
										<span class="dashicons <?php echo esc_attr( $elements[ $el_id ]['icon'] ); ?>" aria-hidden="true"></span>
										<span><?php echo esc_html( $elements[ $el_id ]['label'] ); ?></span>
										<button type="button" class="ft-chip__remove" aria-label="<?php esc_attr_e( 'Gỡ', 'frogcotheme' ); ?>">&times;</button>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
						<textarea class="ft-fcol-html-input" rows="2" data-fcol-html="<?php echo esc_attr( $ck ); ?>" placeholder="<?php esc_attr_e( 'HTML tùy chỉnh cho cột này...', 'frogcotheme' ); ?>"><?php echo esc_textarea( $footer['col_html'][ $ck ] ?? '' ); ?></textarea>
					</div>
				<?php endfor; ?>
			</div>

			<div class="ft-fbuilder-bottom">
				<?php
				$bottom_slots = array(
					'bottom_left'   => __( 'Trái', 'frogcotheme' ),
					'bottom_center' => __( 'Giữa', 'frogcotheme' ),
					'bottom_right'  => __( 'Phải', 'frogcotheme' ),
				);
				foreach ( $bottom_slots as $slot_key => $slot_label ) :
					$items = $footer['slots'][ $slot_key ] ?? array();
					?>
					<div class="ft-dropzone" data-scope="footer" data-slot="<?php echo esc_attr( $slot_key ); ?>">
						<span class="ft-dropzone__label"><?php echo esc_html( $slot_label ); ?></span>
						<div class="ft-dropzone__items">
							<?php foreach ( $items as $el_id ) : if ( ! isset( $elements[ $el_id ] ) ) { continue; } ?>
								<div class="ft-chip ft-chip--placed" draggable="true" data-drag-scope="footer" data-element="<?php echo esc_attr( $el_id ); ?>">
									<span class="dashicons <?php echo esc_attr( $elements[ $el_id ]['icon'] ); ?>" aria-hidden="true"></span>
									<span><?php echo esc_html( $elements[ $el_id ]['label'] ); ?></span>
									<button type="button" class="ft-chip__remove" aria-label="<?php esc_attr_e( 'Gỡ', 'frogcotheme' ); ?>">&times;</button>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
}

/**
 * Renders Layout Config sub-tab: Header (inside WP Admin -> Cấu hình layout).
 */
function frogcotheme_render_layout_header_config() {
	$builder = frogcotheme_get_builder_settings();
	$header  = $builder['header'];
	?>
	<div class="ft-card">
		<div class="ft-card__head ft-card__head--row">
			<div>
				<h3><?php esc_html_e( 'Sơ đồ & Kéo thả Header', 'frogcotheme' ); ?></h3>
				<p><?php esc_html_e( 'Mở trình chỉnh sửa toàn màn hình để kéo thả các phần tử vào Top / Main / Bottom bar.', 'frogcotheme' ); ?></p>
			</div>
			<a href="<?php echo esc_url( frogcotheme_get_editor_url( 'header' ) ); ?>" class="button button-primary">
				<?php esc_html_e( 'Mở Header Editor', 'frogcotheme' ); ?> &rarr;
			</a>
		</div>
	</div>

	<div class="ft-card">
		<div class="ft-card__head">
			<h3><?php esc_html_e( 'Mẫu bố cục nhanh (Presets)', 'frogcotheme' ); ?></h3>
			<p><?php esc_html_e( 'Áp dụng nhanh bố cục Header kiểu Flatsome. Nhấn "Lưu bố cục" bên dưới để lưu.', 'frogcotheme' ); ?></p>
		</div>
		<div class="ft-preset-grid">
			<button type="button" class="ft-preset-btn" data-header-preset="classic">
				<strong><?php esc_html_e( 'Classic', 'frogcotheme' ); ?></strong>
				<small><?php esc_html_e( 'Logo trái · Menu & CTA phải', 'frogcotheme' ); ?></small>
			</button>
			<button type="button" class="ft-preset-btn" data-header-preset="centered">
				<strong><?php esc_html_e( 'Centered', 'frogcotheme' ); ?></strong>
				<small><?php esc_html_e( 'Logo giữa · Menu ở hàng dưới', 'frogcotheme' ); ?></small>
			</button>
			<button type="button" class="ft-preset-btn" data-header-preset="topbar_pro">
				<strong><?php esc_html_e( 'Topbar Pro', 'frogcotheme' ); ?></strong>
				<small><?php esc_html_e( 'Topbar liên hệ · Header dính Sticky', 'frogcotheme' ); ?></small>
			</button>
		</div>
	</div>

	<div class="ft-card">
		<div class="ft-card__head ft-card__head--row">
			<div>
				<h3><?php esc_html_e( 'Nội dung nút CTA & HTML Header', 'frogcotheme' ); ?></h3>
			</div>
			<button type="button" class="button button-primary ft-builder-save"><?php esc_html_e( 'Lưu cấu hình Header', 'frogcotheme' ); ?></button>
		</div>
		<div class="ft-field">
			<div class="ft-field__info"><label class="ft-field__label" for="ft-h-cta-label"><?php esc_html_e( 'Nhãn nút CTA', 'frogcotheme' ); ?></label></div>
			<div class="ft-field__control"><input type="text" id="ft-h-cta-label" data-header-field="cta_label" value="<?php echo esc_attr( $header['cta_label'] ); ?>" /></div>
		</div>
		<div class="ft-field">
			<div class="ft-field__info"><label class="ft-field__label" for="ft-h-cta-url"><?php esc_html_e( 'Đường dẫn nút CTA', 'frogcotheme' ); ?></label></div>
			<div class="ft-field__control"><input type="url" id="ft-h-cta-url" data-header-field="cta_url" value="<?php echo esc_attr( $header['cta_url'] ); ?>" placeholder="https://" /></div>
		</div>
		<div class="ft-field">
			<div class="ft-field__info">
				<label class="ft-field__label" for="ft-h-custom-html"><?php esc_html_e( 'Khối HTML Header', 'frogcotheme' ); ?></label>
				<p class="ft-field__desc"><?php esc_html_e( 'Hiển thị khi đặt phần tử "HTML tùy chỉnh" trong Header Editor.', 'frogcotheme' ); ?></p>
			</div>
			<div class="ft-field__control"><textarea id="ft-h-custom-html" rows="3" data-header-field="custom_html"><?php echo esc_textarea( $header['custom_html'] ); ?></textarea></div>
		</div>
	</div>
	<?php
}

/**
 * Renders Layout Config sub-tab: Body (inside WP Admin -> Cấu hình layout).
 */
function frogcotheme_render_layout_body_config() {
	$builder = frogcotheme_get_builder_settings();
	$body    = $builder['body'];
	?>
	<div class="ft-card">
		<div class="ft-card__head ft-card__head--row">
			<div>
				<h3><?php esc_html_e( 'Trình chỉnh sửa nội dung từng trang / bài viết', 'frogcotheme' ); ?></h3>
				<p><?php esc_html_e( 'Mở Trang hoặc Bài viết và nhấn "Sửa bằng Frogco Editor" để thiết kế và lưu trực tiếp nội dung của từng trang.', 'frogcotheme' ); ?></p>
			</div>
			<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>" class="button button-primary">
				<?php esc_html_e( 'Danh sách Trang', 'frogcotheme' ); ?> &rarr;
			</a>
		</div>
	</div>

	<div class="ft-card">
		<div class="ft-card__head ft-card__head--row">
			<div>
				<h3><?php esc_html_e( 'Khung trang & Bố cục <main>', 'frogcotheme' ); ?></h3>
			</div>
			<button type="button" class="button button-primary ft-builder-save"><?php esc_html_e( 'Lưu cấu hình Body', 'frogcotheme' ); ?></button>
		</div>
		<div class="ft-field">
			<div class="ft-field__info"><span class="ft-field__label"><?php esc_html_e( 'Chế độ khung (Site Layout)', 'frogcotheme' ); ?></span></div>
			<div class="ft-field__control ft-choice-cards" data-body-choice="site_layout">
				<?php foreach ( array( 'full' => 'Full Width', 'boxed' => 'Boxed', 'framed' => 'Framed' ) as $val => $lbl ) : ?>
					<button type="button" class="ft-choice-card <?php echo $body['site_layout'] === $val ? 'is-active' : ''; ?>" data-value="<?php echo esc_attr( $val ); ?>">
						<span class="ft-mini-layout ft-mini-layout--<?php echo esc_attr( $val ); ?>" aria-hidden="true"></span>
						<span><?php echo esc_html( $lbl ); ?></span>
					</button>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="ft-field">
			<div class="ft-field__info"><span class="ft-field__label"><?php esc_html_e( 'Vị trí Sidebar (<aside>)', 'frogcotheme' ); ?></span></div>
			<div class="ft-field__control ft-choice-cards" data-body-choice="sidebar_position">
				<?php foreach ( array( 'none' => __( 'Không Sidebar', 'frogcotheme' ), 'right' => __( 'Sidebar phải', 'frogcotheme' ), 'left' => __( 'Sidebar trái', 'frogcotheme' ) ) as $val => $lbl ) : ?>
					<button type="button" class="ft-choice-card <?php echo $body['sidebar_position'] === $val ? 'is-active' : ''; ?>" data-value="<?php echo esc_attr( $val ); ?>">
						<span class="ft-mini-sb ft-mini-sb--<?php echo esc_attr( $val ); ?>" aria-hidden="true"></span>
						<span><?php echo esc_html( $lbl ); ?></span>
					</button>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="ft-field">
			<div class="ft-field__info"><label class="ft-field__label" for="ft-b-boxed-bg"><?php esc_html_e( 'Màu nền ngoài (Boxed / Framed)', 'frogcotheme' ); ?></label></div>
			<div class="ft-field__control"><input type="color" id="ft-b-boxed-bg" data-body-field="boxed_bg" value="<?php echo esc_attr( $body['boxed_bg'] ); ?>" /></div>
		</div>
		<div class="ft-field">
			<div class="ft-field__info"><label class="ft-field__label" for="ft-b-sb-width"><?php esc_html_e( 'Độ rộng Sidebar', 'frogcotheme' ); ?></label></div>
			<div class="ft-field__control ft-range">
				<input type="range" id="ft-b-sb-width" min="220" max="440" data-body-field="sidebar_width" value="<?php echo esc_attr( (int) $body['sidebar_width'] ); ?>" class="ft-range__input" />
				<span class="ft-range__value"><strong data-range-for="ft-b-sb-width"><?php echo esc_html( (int) $body['sidebar_width'] ); ?></strong>px</span>
			</div>
		</div>
		<div class="ft-field">
			<div class="ft-field__info"><label class="ft-field__label" for="ft-b-main-py"><?php esc_html_e( 'Padding dọc vùng <main>', 'frogcotheme' ); ?></label></div>
			<div class="ft-field__control ft-range">
				<input type="range" id="ft-b-main-py" min="0" max="120" data-body-field="main_padding_y" value="<?php echo esc_attr( (int) $body['main_padding_y'] ); ?>" class="ft-range__input" />
				<span class="ft-range__value"><strong data-range-for="ft-b-main-py"><?php echo esc_html( (int) $body['main_padding_y'] ); ?></strong>px</span>
			</div>
		</div>
		<div class="ft-field ft-field--toggle">
			<div class="ft-field__info">
				<label class="ft-field__label" for="ft-b-breadcrumbs"><?php esc_html_e( 'Hiển thị Breadcrumbs HTML5', 'frogcotheme' ); ?></label>
				<p class="ft-field__desc"><?php esc_html_e( 'Xuất thanh điều hướng <nav aria-label="Breadcrumb"> ở các trang con.', 'frogcotheme' ); ?></p>
			</div>
			<div class="ft-field__control">
				<label class="ft-switch">
					<input type="checkbox" id="ft-b-breadcrumbs" data-body-field="show_breadcrumbs" <?php checked( ! empty( $body['show_breadcrumbs'] ) ); ?> />
					<span class="ft-switch__track" aria-hidden="true"></span>
				</label>
			</div>
		</div>
	</div>

	<div class="ft-card">
		<div class="ft-card__head">
			<h3><?php esc_html_e( 'Nội dung khối Hero & CTA Banner', 'frogcotheme' ); ?></h3>
		</div>
		<div class="ft-field">
			<div class="ft-field__info"><label class="ft-field__label" for="ft-b-hero-title"><?php esc_html_e( 'Tiêu đề Hero', 'frogcotheme' ); ?></label></div>
			<div class="ft-field__control"><input type="text" id="ft-b-hero-title" data-body-field="hero_title" value="<?php echo esc_attr( $body['hero_title'] ); ?>" /></div>
		</div>
		<div class="ft-field">
			<div class="ft-field__info"><label class="ft-field__label" for="ft-b-hero-sub"><?php esc_html_e( 'Mô tả Hero', 'frogcotheme' ); ?></label></div>
			<div class="ft-field__control"><textarea id="ft-b-hero-sub" rows="2" data-body-field="hero_subtitle"><?php echo esc_textarea( $body['hero_subtitle'] ); ?></textarea></div>
		</div>
		<div class="ft-field">
			<div class="ft-field__info"><label class="ft-field__label" for="ft-b-hero-btn"><?php esc_html_e( 'Nút Hero (Nhãn / URL)', 'frogcotheme' ); ?></label></div>
			<div class="ft-field__control ft-dual-input">
				<input type="text" id="ft-b-hero-btn" data-body-field="hero_cta_text" value="<?php echo esc_attr( $body['hero_cta_text'] ); ?>" />
				<input type="text" data-body-field="hero_cta_url" value="<?php echo esc_attr( $body['hero_cta_url'] ); ?>" placeholder="#main-content" />
			</div>
		</div>
		<div class="ft-field">
			<div class="ft-field__info"><label class="ft-field__label" for="ft-b-cta-title"><?php esc_html_e( 'Tiêu đề CTA Banner', 'frogcotheme' ); ?></label></div>
			<div class="ft-field__control"><input type="text" id="ft-b-cta-title" data-body-field="cta_title" value="<?php echo esc_attr( $body['cta_title'] ); ?>" /></div>
		</div>
		<div class="ft-field">
			<div class="ft-field__info"><label class="ft-field__label" for="ft-b-cta-btn"><?php esc_html_e( 'Nút CTA Banner (Nhãn / URL)', 'frogcotheme' ); ?></label></div>
			<div class="ft-field__control ft-dual-input">
				<input type="text" id="ft-b-cta-btn" data-body-field="cta_text" value="<?php echo esc_attr( $body['cta_text'] ); ?>" />
				<input type="text" data-body-field="cta_url" value="<?php echo esc_attr( $body['cta_url'] ); ?>" placeholder="#contact" />
			</div>
		</div>
	</div>
	<?php
}

/**
 * Renders Layout Config sub-tab: Footer (inside WP Admin -> Cấu hình layout).
 */
function frogcotheme_render_layout_footer_config() {
	$builder = frogcotheme_get_builder_settings();
	$footer  = $builder['footer'];
	$cols    = max( 1, min( 4, (int) $footer['columns'] ) );
	?>
	<div class="ft-card">
		<div class="ft-card__head ft-card__head--row">
			<div>
				<h3><?php esc_html_e( 'Sơ đồ & Kéo thả Footer', 'frogcotheme' ); ?></h3>
				<p><?php esc_html_e( 'Mở trình chỉnh sửa toàn màn hình để kéo thả phần tử vào các cột Footer.', 'frogcotheme' ); ?></p>
			</div>
			<a href="<?php echo esc_url( frogcotheme_get_editor_url( 'footer' ) ); ?>" class="button button-primary">
				<?php esc_html_e( 'Mở Footer Editor', 'frogcotheme' ); ?> &rarr;
			</a>
		</div>
	</div>

	<div class="ft-card">
		<div class="ft-card__head ft-card__head--row">
			<div>
				<h3><?php esc_html_e( 'Cấu hình chung Footer', 'frogcotheme' ); ?></h3>
			</div>
			<button type="button" class="button button-primary ft-builder-save"><?php esc_html_e( 'Lưu cấu hình Footer', 'frogcotheme' ); ?></button>
		</div>
		<div class="ft-field">
			<div class="ft-field__info"><span class="ft-field__label"><?php esc_html_e( 'Số cột Footer', 'frogcotheme' ); ?></span></div>
			<div class="ft-field__control ft-choice-cards" id="ft-footer-col-picker">
				<?php for ( $c = 1; $c <= 4; $c++ ) : ?>
					<button type="button" class="ft-choice-card <?php echo $cols === $c ? 'is-active' : ''; ?>" data-fcols="<?php echo esc_attr( (string) $c ); ?>">
						<span><?php echo esc_html( sprintf( __( '%d cột', 'frogcotheme' ), $c ) ); ?></span>
					</button>
				<?php endfor; ?>
			</div>
		</div>
		<div class="ft-field">
			<div class="ft-field__info"><label class="ft-field__label"><?php esc_html_e( 'Màu sắc Footer chính', 'frogcotheme' ); ?></label></div>
			<div class="ft-field__control ft-inline-colors">
				<label><span><?php esc_html_e( 'Nền', 'frogcotheme' ); ?></span> <input type="color" data-footer-field="bg" value="<?php echo esc_attr( $footer['bg'] ); ?>" /></label>
				<label><span><?php esc_html_e( 'Chữ', 'frogcotheme' ); ?></span> <input type="color" data-footer-field="color" value="<?php echo esc_attr( $footer['color'] ); ?>" /></label>
			</div>
		</div>
		<div class="ft-field">
			<div class="ft-field__info"><label class="ft-field__label"><?php esc_html_e( 'Màu sắc thanh dưới cùng', 'frogcotheme' ); ?></label></div>
			<div class="ft-field__control ft-inline-colors">
				<label><span><?php esc_html_e( 'Nền', 'frogcotheme' ); ?></span> <input type="color" data-footer-field="bottom_bg" value="<?php echo esc_attr( $footer['bottom_bg'] ); ?>" /></label>
				<label><span><?php esc_html_e( 'Chữ', 'frogcotheme' ); ?></span> <input type="color" data-footer-field="bottom_color" value="<?php echo esc_attr( $footer['bottom_color'] ); ?>" /></label>
			</div>
		</div>
		<div class="ft-field">
			<div class="ft-field__info"><label class="ft-field__label" for="ft-f-py"><?php esc_html_e( 'Padding dọc Footer', 'frogcotheme' ); ?></label></div>
			<div class="ft-field__control ft-range">
				<input type="range" id="ft-f-py" min="16" max="120" data-footer-field="padding_y" value="<?php echo esc_attr( (int) $footer['padding_y'] ); ?>" class="ft-range__input" />
				<span class="ft-range__value"><strong data-range-for="ft-f-py"><?php echo esc_html( (int) $footer['padding_y'] ); ?></strong>px</span>
			</div>
		</div>
	</div>
	<?php
}
