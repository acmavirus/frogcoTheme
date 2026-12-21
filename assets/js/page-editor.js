/* global frogcoPageEditor, jQuery */
(function ($) {
	'use strict';

	if (typeof frogcoPageEditor === 'undefined' || !$('#frogco-page-studio').length) {
		return;
	}

	var cfg = frogcoPageEditor;
	var blocks = Array.isArray(cfg.blocks) ? cfg.blocks : [];
	var blockTypes = cfg.blockTypes || {};
	var editMode = 'blocks';
	var $list = $('#ft-pe-block-list');
	var $iframe = $('#ft-preview-iframe');
	var $loader = $('#ft-preview-loader');
	var $toast = $('#ft-toast');
	var $rawHtml = $('#ft-pe-raw-html');

	function notify(msg, type) {
		$toast.removeClass('is-success is-error is-visible')
			.addClass(type === 'error' ? 'is-error' : 'is-success')
			.text(msg || '');
		void $toast[0].offsetWidth;
		$toast.addClass('is-visible');
		setTimeout(function () {
			$toast.removeClass('is-visible');
		}, 3200);
	}

	function reloadPreview() {
		$loader.addClass('is-visible');
		var sep = cfg.previewUrl.indexOf('?') === -1 ? '?' : '&';
		$iframe.attr('src', cfg.previewUrl + sep + 'ft_ts=' + Date.now());
	}

	$iframe.on('load', function () {
		$loader.removeClass('is-visible');
	});

	function defaultData(type) {
		switch (type) {
			case 'hero':
				return { title: 'Tiêu đề Hero', subtitle: 'Mô tả ngắn gọn về nội dung chính.', cta_text: 'Khám phá ngay', cta_url: '#contact', bg: '#F3F4F6' };
			case 'heading':
				return { text: 'Tiêu đề mới', level: 'h2', align: 'left' };
			case 'text':
				return { content: 'Nhập nội dung văn bản tại đây...' };
			case 'features':
				return {
					items: [
						{ title: 'Tính năng 1', desc: 'Mô tả ngắn.' },
						{ title: 'Tính năng 2', desc: 'Mô tả ngắn.' },
						{ title: 'Tính năng 3', desc: 'Mô tả ngắn.' }
					]
				};
			case 'button':
				return { label: 'Liên hệ ngay', url: '#contact', align: 'left' };
			case 'image':
				return { url: '', alt: '', caption: '' };
			case 'html':
				return { content: '' };
			default:
				return {};
		}
	}

	function inputField(label, val, cls, extra) {
		var $l = $('<label>', { 'class': 'ft-pe-label' }).text(label);
		var $inp = $('<input>', $.extend({ type: 'text', 'class': cls, value: val || '' }, extra || {}));
		return $l.append($inp);
	}

	function textareaField(label, val, cls, rows) {
		var $l = $('<label>', { 'class': 'ft-pe-label' }).text(label);
		var $ta = $('<textarea>', { 'class': cls, rows: rows || 3 }).val(val || '');
		return $l.append($ta);
	}

	function renderBlockBody(block) {
		var d = block.data || {};
		var $b = $('<div>', { 'class': 'ft-pe-block__body' });

		if (block.type === 'hero') {
			$b.append(
				inputField('Tiêu đề', d.title, 'ft-d', { 'data-k': 'title' }),
				textareaField('Mô tả', d.subtitle, 'ft-d', 2).find('textarea').attr('data-k', 'subtitle').end(),
				$('<div>', { 'class': 'ft-pe-row2' }).append(
					inputField('Nhãn nút', d.cta_text, 'ft-d', { 'data-k': 'cta_text' }),
					inputField('URL nút', d.cta_url, 'ft-d', { 'data-k': 'cta_url' })
				),
				inputField('Màu nền', d.bg || '#F3F4F6', 'ft-d', { type: 'color', 'data-k': 'bg' })
			);
		} else if (block.type === 'heading') {
			var $lvl = $('<select>', { 'class': 'ft-d', 'data-k': 'level' }).append(
				$('<option>', { value: 'h2', text: 'H2' }),
				$('<option>', { value: 'h3', text: 'H3' }),
				$('<option>', { value: 'h4', text: 'H4' })
			).val(d.level || 'h2');
			var $aln = $('<select>', { 'class': 'ft-d', 'data-k': 'align' }).append(
				$('<option>', { value: 'left', text: 'Trái' }),
				$('<option>', { value: 'center', text: 'Giữa' }),
				$('<option>', { value: 'right', text: 'Phải' })
			).val(d.align || 'left');
			$b.append(
				inputField('Nội dung tiêu đề', d.text, 'ft-d', { 'data-k': 'text' }),
				$('<div>', { 'class': 'ft-pe-row2' }).append(
					$('<label>', { 'class': 'ft-pe-label' }).text('Cấp độ').append($lvl),
					$('<label>', { 'class': 'ft-pe-label' }).text('Căn lề').append($aln)
				)
			);
		} else if (block.type === 'text') {
			$b.append(textareaField('Nội dung (hỗ trợ HTML cơ bản)', d.content, 'ft-d', 5).find('textarea').attr('data-k', 'content').end());
		} else if (block.type === 'features') {
			var items = Array.isArray(d.items) ? d.items : [];
			for (var i = 0; i < 3; i++) {
				var it = items[i] || { title: '', desc: '' };
				$b.append(
					$('<div>', { 'class': 'ft-pe-feature-box' }).append(
						inputField('Mục ' + (i + 1) + ' — Tiêu đề', it.title, 'ft-f-item', { 'data-fi': i, 'data-fk': 'title' }),
						inputField('Mô tả', it.desc, 'ft-f-item', { 'data-fi': i, 'data-fk': 'desc' })
					)
				);
			}
		} else if (block.type === 'button') {
			var $ba = $('<select>', { 'class': 'ft-d', 'data-k': 'align' }).append(
				$('<option>', { value: 'left', text: 'Trái' }),
				$('<option>', { value: 'center', text: 'Giữa' }),
				$('<option>', { value: 'right', text: 'Phải' })
			).val(d.align || 'left');
			$b.append(
				$('<div>', { 'class': 'ft-pe-row2' }).append(
					inputField('Nhãn nút', d.label, 'ft-d', { 'data-k': 'label' }),
					inputField('Đường dẫn', d.url, 'ft-d', { 'data-k': 'url' })
				),
				$('<label>', { 'class': 'ft-pe-label' }).text('Căn lề').append($ba)
			);
		} else if (block.type === 'image') {
			$b.append(
				inputField('URL hình ảnh', d.url, 'ft-d', { type: 'url', 'data-k': 'url', placeholder: 'https://...' }),
				$('<div>', { 'class': 'ft-pe-row2' }).append(
					inputField('Alt text', d.alt, 'ft-d', { 'data-k': 'alt' }),
					inputField('Chú thích', d.caption, 'ft-d', { 'data-k': 'caption' })
				)
			);
		} else if (block.type === 'divider') {
			$b.append($('<small>', { style: 'color:#64748b;' }).text('Đường kẻ ngang phân cách nội dung (<hr>).'));
		} else if (block.type === 'html') {
			$b.append(textareaField('Mã HTML / Shortcode', d.content, 'ft-d', 6).find('textarea').attr('data-k', 'content').end());
		}

		return $b;
	}

	function renderList() {
		$list.empty();
		if (!blocks.length) {
			$list.append($('<div>', { 'class': 'ft-pe-empty' }).text('Chưa có khối nội dung nào. Nhấn vào các khối phía trên để thêm.'));
			return;
		}
		blocks.forEach(function (block, idx) {
			var meta = blockTypes[block.type] || { label: block.type, icon: 'dashicons-block-default' };
			var $card = $('<div>', { 'class': 'ft-pe-block', 'data-idx': idx });
			var $head = $('<div>', { 'class': 'ft-pe-block__head' }).append(
				$('<span>', { 'class': 'ft-pe-block__title' }).append(
					$('<span>', { 'class': 'dashicons ' + meta.icon, 'aria-hidden': 'true' }),
					$('<span>').text(meta.label)
				),
				$('<div>', { 'class': 'ft-pe-block__actions' }).append(
					$('<button>', { type: 'button', 'class': 'ft-pe-act ft-pe-up', title: 'Lên' }).html('&uarr;'),
					$('<button>', { type: 'button', 'class': 'ft-pe-act ft-pe-down', title: 'Xuống' }).html('&darr;'),
					$('<button>', { type: 'button', 'class': 'ft-pe-act ft-pe-act--del ft-pe-del', title: 'Xóa' }).html('&times;')
				)
			);
			$card.append($head, renderBlockBody(block));
			$list.append($card);
		});
	}

	function syncFromDom() {
		var updated = [];
		$list.find('.ft-pe-block').each(function () {
			var idx = parseInt($(this).attr('data-idx'), 10);
			var orig = blocks[idx];
			if (!orig) {
				return;
			}
			var data = $.extend(true, {}, orig.data);
			$(this).find('.ft-d').each(function () {
				var k = $(this).attr('data-k');
				if (k) {
					data[k] = $(this).val();
				}
			});
			if (orig.type === 'features') {
				var items = [{ title: '', desc: '' }, { title: '', desc: '' }, { title: '', desc: '' }];
				$(this).find('.ft-f-item').each(function () {
					var fi = parseInt($(this).attr('data-fi'), 10);
					var fk = $(this).attr('data-fk');
					if (items[fi] && fk) {
						items[fi][fk] = $(this).val();
					}
				});
				data.items = items;
			}
			updated.push({ type: orig.type, data: data });
		});
		blocks = updated;
	}

	// Mode switch: Blocks <-> Raw HTML.
	$('[data-pe-mode]').on('click', function () {
		var next = $(this).attr('data-pe-mode');
		if (next === editMode) {
			return;
		}
		if (editMode === 'blocks') {
			syncFromDom();
		}
		editMode = next;
		$('[data-pe-mode]').removeClass('is-active');
		$(this).addClass('is-active');
		$('.ft-pe-pane').removeClass('is-active');
		$('#ft-pe-pane-' + next).addClass('is-active');
	});

	// Responsive preview buttons.
	$('.ft-device-btn').on('click', function () {
		var device = $(this).attr('data-device');
		$('.ft-device-btn').removeClass('is-active');
		$(this).addClass('is-active');
		$('.ft-studio__canvas').attr('data-device', device);
	});

	// Add block.
	$('[data-add-block]').on('click', function () {
		syncFromDom();
		var type = $(this).attr('data-add-block');
		blocks.push({ type: type, data: defaultData(type) });
		renderList();
	});

	// Block actions.
	$list.on('click', '.ft-pe-up', function () {
		syncFromDom();
		var idx = parseInt($(this).closest('.ft-pe-block').attr('data-idx'), 10);
		if (idx > 0) {
			var tmp = blocks[idx - 1];
			blocks[idx - 1] = blocks[idx];
			blocks[idx] = tmp;
			renderList();
		}
	});

	$list.on('click', '.ft-pe-down', function () {
		syncFromDom();
		var idx = parseInt($(this).closest('.ft-pe-block').attr('data-idx'), 10);
		if (idx < blocks.length - 1) {
			var tmp = blocks[idx + 1];
			blocks[idx + 1] = blocks[idx];
			blocks[idx] = tmp;
			renderList();
		}
	});

	$list.on('click', '.ft-pe-del', function () {
		syncFromDom();
		var idx = parseInt($(this).closest('.ft-pe-block').attr('data-idx'), 10);
		blocks.splice(idx, 1);
		renderList();
	});

	// Save content directly into wp_posts.post_content.
	$('#ft-pe-save').on('click', function () {
		var $btn = $(this).prop('disabled', true);
		if (editMode === 'blocks') {
			syncFromDom();
		}

		$.ajax({
			url: cfg.ajaxUrl,
			type: 'POST',
			dataType: 'json',
			data: {
				action: 'frogcotheme_save_page_content',
				nonce: cfg.nonce,
				post_id: cfg.postId,
				edit_mode: editMode,
				title: $('#ft-pe-title').val(),
				post_status: $('#ft-pe-status').val(),
				blocks: JSON.stringify(blocks),
				raw_html: $rawHtml.val()
			}
		})
			.done(function (res) {
				if (res && res.success) {
					if (res.data) {
						if (Array.isArray(res.data.blocks)) {
							blocks = res.data.blocks;
						}
						if (typeof res.data.raw_html === 'string') {
							$rawHtml.val(res.data.raw_html);
						}
					}
					notify(res.data && res.data.message ? res.data.message : 'Đã lưu nội dung.', 'success');
					reloadPreview();
				} else {
					notify(res && res.data && res.data.message ? res.data.message : 'Không thể lưu nội dung.', 'error');
				}
			})
			.fail(function (xhr) {
				var msg = 'Không thể lưu nội dung.';
				if (xhr && xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
					msg = xhr.responseJSON.data.message;
				}
				notify(msg, 'error');
			})
			.always(function () {
				$btn.prop('disabled', false);
			});
	});

	renderList();
})(jQuery);
