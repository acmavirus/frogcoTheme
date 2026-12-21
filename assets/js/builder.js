/* global frogcoAdmin, jQuery */
(function ($) {
	'use strict';

	var $root = $('#frogcotheme-admin');
	if (!$root.length || typeof frogcoAdmin === 'undefined' || !frogcoAdmin.builder) {
		return;
	}

	var headerEls = frogcoAdmin.headerEls || {};
	var footerEls = frogcoAdmin.footerEls || {};
	var $toast = $('#ft-toast');
	var dragState = null;

	var headerPresets = {
		classic: {
			top: { enabled: false, height: 36, bg: '#111827', color: '#FFFFFF', border: false, sticky: false, slots: { left: ['topbar_text'], center: [], right: ['phone', 'email'] } },
			main: { enabled: true, height: 72, bg: '#FFFFFF', color: '#111827', border: true, sticky: false, slots: { left: ['logo'], center: [], right: ['nav', 'cta'] } },
			bottom: { enabled: false, height: 46, bg: '#F3F4F6', color: '#111827', border: true, sticky: false, slots: { left: ['nav'], center: [], right: ['search'] } }
		},
		centered: {
			top: { enabled: false, height: 36, bg: '#111827', color: '#FFFFFF', border: false, sticky: false, slots: { left: ['topbar_text'], center: [], right: ['social'] } },
			main: { enabled: true, height: 84, bg: '#FFFFFF', color: '#111827', border: true, sticky: false, slots: { left: ['phone'], center: ['logo'], right: ['cta'] } },
			bottom: { enabled: true, height: 48, bg: '#F9FAFB', color: '#111827', border: true, sticky: true, slots: { left: [], center: ['nav'], right: [] } }
		},
		topbar_pro: {
			top: { enabled: true, height: 36, bg: '#111827', color: '#FFFFFF', border: false, sticky: false, slots: { left: ['topbar_text'], center: [], right: ['phone', 'email', 'social'] } },
			main: { enabled: true, height: 72, bg: '#FFFFFF', color: '#111827', border: true, sticky: true, slots: { left: ['logo'], center: ['nav'], right: ['search', 'cta'] } },
			bottom: { enabled: false, height: 44, bg: '#F3F4F6', color: '#111827', border: false, sticky: false, slots: { left: [], center: [], right: [] } }
		}
	};

	function notify(msg, type) {
		if (!msg) {
			return;
		}
		$toast.removeClass('is-success is-error is-visible')
			.addClass(type === 'error' ? 'is-error' : 'is-success')
			.text(msg);
		void $toast[0].offsetWidth;
		$toast.addClass('is-visible');
		setTimeout(function () {
			$toast.removeClass('is-visible');
		}, 3200);
	}

	function createChip(scope, elId) {
		var dict = scope === 'header' ? headerEls : footerEls;
		var meta = dict[elId];
		if (!meta) {
			return null;
		}
		return $('<div>', {
			'class': 'ft-chip ft-chip--placed',
			draggable: true,
			'data-drag-scope': scope,
			'data-element': elId
		}).append(
			$('<span>', { 'class': 'dashicons ' + meta.icon, 'aria-hidden': 'true' }),
			$('<span>').text(meta.label),
			$('<button>', { type: 'button', 'class': 'ft-chip__remove', 'aria-label': 'Gỡ' }).html('&times;')
		);
	}

	function applyHeaderPreset(presetKey) {
		var preset = headerPresets[presetKey];
		if (!preset) {
			return;
		}
		['top', 'main', 'bottom'].forEach(function (rowKey) {
			var cfg = preset[rowKey];
			var $row = $('.ft-hbuilder-row[data-hrow="' + rowKey + '"]');
			$row.find('[data-hrow-prop="enabled"]').prop('checked', !!cfg.enabled);
			$row.toggleClass('is-enabled', !!cfg.enabled).toggleClass('is-disabled', !cfg.enabled);
			$row.find('[data-hrow-prop="height"]').val(cfg.height);
			$row.find('[data-hrow-prop="bg"]').val(cfg.bg);
			$row.find('[data-hrow-prop="color"]').val(cfg.color);
			$row.find('[data-hrow-prop="border"]').prop('checked', !!cfg.border);
			$row.find('[data-hrow-prop="sticky"]').prop('checked', !!cfg.sticky);
			['left', 'center', 'right'].forEach(function (slotKey) {
				var $items = $row.find('.ft-dropzone[data-slot="' + slotKey + '"] .ft-dropzone__items').empty();
				(cfg.slots[slotKey] || []).forEach(function (elId) {
					var $chip = createChip('header', elId);
					if ($chip) {
						$items.append($chip);
					}
				});
			});
		});
		notify('Đã áp dụng mẫu Header. Nhấn "Lưu bố cục" để cập nhật trang chủ.', 'success');
	}

	function collectBuilder() {
		// Header.
		var header = {
			preset: 'custom',
			cta_label: $('[data-header-field="cta_label"]').val() || '',
			cta_url: $('[data-header-field="cta_url"]').val() || '',
			custom_html: $('[data-header-field="custom_html"]').val() || '',
			rows: {}
		};
		['top', 'main', 'bottom'].forEach(function (rowKey) {
			var $row = $('.ft-hbuilder-row[data-hrow="' + rowKey + '"]');
			var slots = { left: [], center: [], right: [] };
			['left', 'center', 'right'].forEach(function (slotKey) {
				$row.find('.ft-dropzone[data-slot="' + slotKey + '"] .ft-chip--placed').each(function () {
					slots[slotKey].push($(this).attr('data-element'));
				});
			});
			header.rows[rowKey] = {
				enabled: $row.find('[data-hrow-prop="enabled"]').is(':checked'),
				height: parseInt($row.find('[data-hrow-prop="height"]').val(), 10) || 60,
				bg: $row.find('[data-hrow-prop="bg"]').val() || '#FFFFFF',
				color: $row.find('[data-hrow-prop="color"]').val() || '#111827',
				border: $row.find('[data-hrow-prop="border"]').is(':checked'),
				sticky: $row.find('[data-hrow-prop="sticky"]').is(':checked'),
				slots: slots
			};
		});

		// Body.
		var homeSections = [];
		$('#ft-body-sections .ft-section-item').each(function () {
			homeSections.push({
				id: $(this).attr('data-section-id'),
				enabled: $(this).find('.ft-section-toggle').is(':checked')
			});
		});
		var body = {
			site_layout: $('[data-body-choice="site_layout"] .ft-choice-card.is-active').attr('data-value') || 'full',
			boxed_bg: $('[data-body-field="boxed_bg"]').val() || '#E5E7EB',
			sidebar_position: $('[data-body-choice="sidebar_position"] .ft-choice-card.is-active').attr('data-value') || 'none',
			sidebar_width: parseInt($('[data-body-field="sidebar_width"]').val(), 10) || 300,
			sidebar_gap: 36,
			main_padding_y: parseInt($('[data-body-field="main_padding_y"]').val(), 10) || 48,
			show_breadcrumbs: $('[data-body-field="show_breadcrumbs"]').is(':checked'),
			home_sections: homeSections,
			hero_title: $('[data-body-field="hero_title"]').val() || '',
			hero_subtitle: $('[data-body-field="hero_subtitle"]').val() || '',
			hero_cta_text: $('[data-body-field="hero_cta_text"]').val() || '',
			hero_cta_url: $('[data-body-field="hero_cta_url"]').val() || '',
			cta_title: $('[data-body-field="cta_title"]').val() || '',
			cta_text: $('[data-body-field="cta_text"]').val() || '',
			cta_url: $('[data-body-field="cta_url"]').val() || ''
		};

		// Footer.
		var cols = parseInt($('#ft-fbuilder-grid').attr('data-cols'), 10) || 3;
		var colTitles = {};
		var colHtml = {};
		var fSlots = {};
		['col_1', 'col_2', 'col_3', 'col_4'].forEach(function (ck) {
			colTitles[ck] = $('[data-fcol-title="' + ck + '"]').val() || '';
			colHtml[ck] = $('[data-fcol-html="' + ck + '"]').val() || '';
			fSlots[ck] = [];
			$('.ft-dropzone[data-scope="footer"][data-slot="' + ck + '"] .ft-chip--placed').each(function () {
				fSlots[ck].push($(this).attr('data-element'));
			});
		});
		['bottom_left', 'bottom_right'].forEach(function (sk) {
			fSlots[sk] = [];
			$('.ft-dropzone[data-scope="footer"][data-slot="' + sk + '"] .ft-chip--placed').each(function () {
				fSlots[sk].push($(this).attr('data-element'));
			});
		});

		var footer = {
			columns: cols,
			bg: $('[data-footer-field="bg"]').val() || '#FFFFFF',
			color: $('[data-footer-field="color"]').val() || '#111827',
			padding_y: parseInt($('[data-footer-field="padding_y"]').val(), 10) || 56,
			border_top: true,
			bottom_bg: $('[data-footer-field="bottom_bg"]').val() || '#F9FAFB',
			bottom_color: $('[data-footer-field="bottom_color"]').val() || '#4B5563',
			col_titles: colTitles,
			col_html: colHtml,
			slots: fSlots
		};

		return { header: header, body: body, footer: footer };
	}

	// HTML5 Drag & Drop.
	$root.on('dragstart', '.ft-chip', function (e) {
		var $chip = $(this);
		dragState = {
			scope: $chip.attr('data-drag-scope'),
			element: $chip.attr('data-element'),
			placedEl: $chip.hasClass('ft-chip--placed') ? this : null
		};
		if (e.originalEvent && e.originalEvent.dataTransfer) {
			e.originalEvent.dataTransfer.effectAllowed = 'move';
			e.originalEvent.dataTransfer.setData('text/plain', dragState.element);
		}
	});

	$root.on('dragover', '.ft-dropzone', function (e) {
		if (!dragState || $(this).attr('data-scope') !== dragState.scope) {
			return;
		}
		e.preventDefault();
		$(this).addClass('is-dragover');
	});

	$root.on('dragleave', '.ft-dropzone', function () {
		$(this).removeClass('is-dragover');
	});

	$root.on('drop', '.ft-dropzone', function (e) {
		var $zone = $(this).removeClass('is-dragover');
		if (!dragState || $zone.attr('data-scope') !== dragState.scope) {
			dragState = null;
			return;
		}
		e.preventDefault();
		var $items = $zone.find('.ft-dropzone__items');
		// Prevent duplicates in same zone.
		if ($items.find('.ft-chip--placed[data-element="' + dragState.element + '"]').length && !(dragState.placedEl && $.contains($items[0], dragState.placedEl))) {
			dragState = null;
			return;
		}
		if (dragState.placedEl) {
			$items.append(dragState.placedEl);
		} else {
			var $chip = createChip(dragState.scope, dragState.element);
			if ($chip) {
				$items.append($chip);
			}
		}
		dragState = null;
	});

	// Remove placed chip.
	$root.on('click', '.ft-chip__remove', function (e) {
		e.preventDefault();
		$(this).closest('.ft-chip--placed').remove();
	});

	// Toggle header row enabled appearance.
	$root.on('change', '[data-hrow-prop="enabled"]', function () {
		var $row = $(this).closest('.ft-hbuilder-row');
		$row.toggleClass('is-enabled', this.checked).toggleClass('is-disabled', !this.checked);
	});

	// Header presets.
	$root.on('click', '[data-header-preset]', function () {
		applyHeaderPreset($(this).attr('data-header-preset'));
	});

	// Body choice cards.
	$root.on('click', '[data-body-choice] .ft-choice-card', function () {
		$(this).siblings().removeClass('is-active');
		$(this).addClass('is-active');
	});

	// Body section ordering.
	$root.on('click', '.ft-sec-up', function () {
		var $item = $(this).closest('.ft-section-item');
		var $prev = $item.prev('.ft-section-item');
		if ($prev.length) {
			$item.insertBefore($prev);
		}
	});
	$root.on('click', '.ft-sec-down', function () {
		var $item = $(this).closest('.ft-section-item');
		var $next = $item.next('.ft-section-item');
		if ($next.length) {
			$item.insertAfter($next);
		}
	});

	// Footer columns selector.
	$root.on('click', '#ft-footer-col-picker [data-fcols]', function () {
		var cols = parseInt($(this).attr('data-fcols'), 10) || 3;
		$(this).siblings().removeClass('is-active');
		$(this).addClass('is-active');
		$('#ft-fbuilder-grid').attr('data-cols', String(cols));
		$('.ft-fbuilder-col').each(function (idx) {
			$(this).toggleClass('is-hidden', idx + 1 > cols);
		});
	});

	// Save builder via AJAX.
	$root.on('click', '.ft-builder-save', function () {
		var $btns = $('.ft-builder-save').prop('disabled', true);
		$.ajax({
			url: frogcoAdmin.ajaxUrl,
			type: 'POST',
			dataType: 'json',
			data: {
				action: 'frogcotheme_save_builder',
				nonce: frogcoAdmin.nonce,
				builder: JSON.stringify(collectBuilder())
			}
		})
			.done(function (res) {
				if (res && res.success) {
					notify(res.data && res.data.message ? res.data.message : 'Đã lưu bố cục.', 'success');
				} else {
					notify(res && res.data && res.data.message ? res.data.message : 'Không thể lưu bố cục.', 'error');
				}
			})
			.fail(function () {
				notify('Không thể lưu bố cục. Vui lòng thử lại.', 'error');
			})
			.always(function () {
				$btns.prop('disabled', false);
			});
	});

	// Reset builder via AJAX.
	$root.on('click', '.ft-builder-reset', function () {
		if (!window.confirm('Khôi phục toàn bộ bố cục Header / Body / Footer về mặc định?')) {
			return;
		}
		var $btns = $('.ft-builder-reset').prop('disabled', true);
		$.ajax({
			url: frogcoAdmin.ajaxUrl,
			type: 'POST',
			dataType: 'json',
			data: {
				action: 'frogcotheme_reset_builder',
				nonce: frogcoAdmin.nonce
			}
		})
			.done(function (res) {
				if (res && res.success) {
					notify(res.data && res.data.message ? res.data.message : 'Đã khôi phục mặc định.', 'success');
					setTimeout(function () {
						window.location.reload();
					}, 700);
				} else {
					notify('Không thể khôi phục mặc định.', 'error');
				}
			})
			.fail(function () {
				notify('Không thể khôi phục mặc định.', 'error');
			})
			.always(function () {
				$btns.prop('disabled', false);
			});
	});
})(jQuery);
