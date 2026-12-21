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

	function savePayload(payload, successMsg) {
		var $btns = $('.ft-builder-save').prop('disabled', true);
		return $.ajax({
			url: frogcoAdmin.ajaxUrl,
			type: 'POST',
			dataType: 'json',
			data: {
				action: 'frogcotheme_save_builder',
				nonce: frogcoAdmin.nonce,
				builder: JSON.stringify(payload)
			}
		})
			.done(function (res) {
				if (res && res.success) {
					if (res.data && res.data.builder) {
						frogcoAdmin.builder = res.data.builder;
					}
					notify(successMsg || (res.data && res.data.message ? res.data.message : 'Đã lưu cấu hình.'), 'success');
				} else {
					notify(res && res.data && res.data.message ? res.data.message : 'Không thể lưu cấu hình.', 'error');
				}
			})
			.fail(function (xhr) {
				var msg = 'Không thể lưu cấu hình. Vui lòng thử lại.';
				if (xhr && xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
					msg = xhr.responseJSON.data.message;
				} else if (xhr && xhr.status) {
					msg = 'Lỗi lưu cấu hình (HTTP ' + xhr.status + ').';
				}
				notify(msg, 'error');
			})
			.always(function () {
				$btns.prop('disabled', false);
			});
	}

	/**
	 * Collects ONLY fields present in the current DOM so Studio saves
	 * never wipe Config tab values and Config saves never wipe drag-drop slots.
	 */
	function collectBuilderPartial() {
		var payload = {};

		// Header fields (Config tab).
		var headerData = {};
		var hasHeaderData = false;
		['cta_label', 'cta_url', 'custom_html'].forEach(function (field) {
			var $el = $('[data-header-field="' + field + '"]');
			if ($el.length) {
				headerData[field] = $el.val() || '';
				hasHeaderData = true;
			}
		});
		// Header rows (Studio Editor).
		if ($('#ft-header-canvas').length) {
			headerData.rows = {};
			['top', 'main', 'bottom'].forEach(function (rowKey) {
				var $row = $('.ft-hbuilder-row[data-hrow="' + rowKey + '"]');
				if (!$row.length) {
					return;
				}
				var slots = { left: [], center: [], right: [] };
				['left', 'center', 'right'].forEach(function (slotKey) {
					$row.find('.ft-dropzone[data-slot="' + slotKey + '"] .ft-chip--placed').each(function () {
						slots[slotKey].push($(this).attr('data-element'));
					});
				});
				headerData.rows[rowKey] = {
					enabled: $row.find('[data-hrow-prop="enabled"]').is(':checked'),
					height: parseInt($row.find('[data-hrow-prop="height"]').val(), 10) || 60,
					bg: $row.find('[data-hrow-prop="bg"]').val() || '#FFFFFF',
					color: $row.find('[data-hrow-prop="color"]').val() || '#111827',
					border: $row.find('[data-hrow-prop="border"]').is(':checked'),
					sticky: $row.find('[data-hrow-prop="sticky"]').is(':checked'),
					slots: slots
				};
			});
			hasHeaderData = true;
		}
		if (hasHeaderData) {
			payload.header = headerData;
		}

		// Body fields (Config tab + Studio section order).
		var bodyData = {};
		var hasBodyData = false;
		if ($('#ft-body-sections').length) {
			var homeSections = [];
			$('#ft-body-sections .ft-section-item').each(function () {
				homeSections.push({
					id: $(this).attr('data-section-id'),
					enabled: $(this).find('.ft-section-toggle').is(':checked')
				});
			});
			bodyData.home_sections = homeSections;
			hasBodyData = true;
		}
		if ($('[data-body-choice="site_layout"]').length) {
			bodyData.site_layout = $('[data-body-choice="site_layout"] .ft-choice-card.is-active').attr('data-value') || 'full';
			hasBodyData = true;
		}
		if ($('[data-body-choice="sidebar_position"]').length) {
			bodyData.sidebar_position = $('[data-body-choice="sidebar_position"] .ft-choice-card.is-active').attr('data-value') || 'none';
			hasBodyData = true;
		}
		['boxed_bg', 'hero_title', 'hero_subtitle', 'hero_cta_text', 'hero_cta_url', 'cta_title', 'cta_text', 'cta_url'].forEach(function (field) {
			var $el = $('[data-body-field="' + field + '"]');
			if ($el.length) {
				bodyData[field] = $el.val() || '';
				hasBodyData = true;
			}
		});
		if ($('[data-body-field="sidebar_width"]').length) {
			bodyData.sidebar_width = parseInt($('[data-body-field="sidebar_width"]').val(), 10) || 300;
			hasBodyData = true;
		}
		if ($('[data-body-field="main_padding_y"]').length) {
			bodyData.main_padding_y = parseInt($('[data-body-field="main_padding_y"]').val(), 10) || 48;
			hasBodyData = true;
		}
		if ($('[data-body-field="show_breadcrumbs"]').length) {
			bodyData.show_breadcrumbs = $('[data-body-field="show_breadcrumbs"]').is(':checked');
			hasBodyData = true;
		}
		if (hasBodyData) {
			payload.body = bodyData;
		}

		// Footer fields (Config tab + Studio grid).
		var footerData = {};
		var hasFooterData = false;
		if ($('#ft-footer-col-picker').length) {
			footerData.columns = parseInt($('#ft-footer-col-picker .ft-choice-card.is-active').attr('data-fcols'), 10) || 3;
			hasFooterData = true;
		}
		['bg', 'color', 'bottom_bg', 'bottom_color'].forEach(function (field) {
			var $el = $('[data-footer-field="' + field + '"]');
			if ($el.length) {
				footerData[field] = $el.val() || '';
				hasFooterData = true;
			}
		});
		if ($('[data-footer-field="padding_y"]').length) {
			footerData.padding_y = parseInt($('[data-footer-field="padding_y"]').val(), 10) || 56;
			hasFooterData = true;
		}
		if ($('#ft-footer-canvas').length) {
			footerData.col_titles = {};
			footerData.col_html = {};
			footerData.slots = {};
			['col_1', 'col_2', 'col_3', 'col_4'].forEach(function (ck) {
				var $col = $('.ft-fbuilder-col[data-fcol="' + ck + '"]');
				if (!$col.length) {
					return; // Do not wipe columns hidden by current layout column count.
				}
				footerData.col_titles[ck] = $('[data-fcol-title="' + ck + '"]').val() || '';
				footerData.col_html[ck] = $('[data-fcol-html="' + ck + '"]').val() || '';
				footerData.slots[ck] = [];
				$('.ft-dropzone[data-scope="footer"][data-slot="' + ck + '"] .ft-chip--placed').each(function () {
					footerData.slots[ck].push($(this).attr('data-element'));
				});
			});
			['bottom_left', 'bottom_center', 'bottom_right'].forEach(function (sk) {
				footerData.slots[sk] = [];
				$('.ft-dropzone[data-scope="footer"][data-slot="' + sk + '"] .ft-chip--placed').each(function () {
					footerData.slots[sk].push($(this).attr('data-element'));
				});
			});
			hasFooterData = true;
		}
		if (hasFooterData) {
			payload.footer = footerData;
		}

		return payload;
	}

	// Sub-tabs inside Cấu hình layout (Header | Body | Footer).
	$root.on('click', '.ft-subtab', function () {
		var target = $(this).attr('data-subtab');
		var $parent = $(this).closest('.ft-panel');
		$parent.find('.ft-subtab').removeClass('is-active').attr('aria-selected', 'false');
		$(this).addClass('is-active').attr('aria-selected', 'true');
		$parent.find('.ft-subpanel').removeClass('is-active');
		$parent.find('.ft-subpanel[data-subpanel="' + target + '"]').addClass('is-active');
	});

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

	// Header presets (save straight to DB when clicked inside Cấu hình layout -> Header).
	$root.on('click', '[data-header-preset]', function () {
		var key = $(this).attr('data-header-preset');
		var preset = headerPresets[key];
		if (!preset) {
			return;
		}
		savePayload({ header: { preset: key, rows: preset } }, 'Đã áp dụng mẫu Header "' + key + '".');
	});

	// Mark dirty on layout config controls inside WP Admin.
	$root.on('click', '[data-body-choice] .ft-choice-card, #ft-footer-col-picker [data-fcols]', function () {
		$(document).trigger('frogco:dirty');
	});
	$root.on('input change', '[data-header-field], [data-body-field], [data-footer-field]', function () {
		$(document).trigger('frogco:dirty');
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
		$(this).siblings().removeClass('is-active');
		$(this).addClass('is-active');
	});

	// Save builder (partial merge safe).
	$root.on('click', '.ft-builder-save', function () {
		savePayload(collectBuilderPartial());
	});

	// Expose partial collector so the single unified Save button in WP Admin saves both settings & layout.
	window.frogcoCollectBuilder = collectBuilderPartial;

	// Reset builder.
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
