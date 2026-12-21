/* global frogcoAdmin, jQuery */
(function ($) {
	'use strict';

	var $studio = $('.ft-studio');
	if (!$studio.length || typeof frogcoAdmin === 'undefined') {
		return;
	}

	var $iframe = $('#ft-preview-iframe');
	var $loader = $('#ft-preview-loader');
	var $canvas = $('.ft-studio__canvas');

	function reloadPreview() {
		if (!$iframe.length || !frogcoAdmin.previewUrl) {
			return;
		}
		$loader.addClass('is-visible');
		var sep = frogcoAdmin.previewUrl.indexOf('?') === -1 ? '?' : '&';
		$iframe.attr('src', frogcoAdmin.previewUrl + sep + 'ft_ts=' + Date.now());
	}

	$iframe.on('load', function () {
		$loader.removeClass('is-visible');
	});

	// Switch Header / Body / Footer inside the Studio.
	$studio.on('click', '[data-mode-switch]', function () {
		var mode = $(this).attr('data-mode-switch');
		if (!mode) {
			return;
		}
		$('[data-mode-switch]').removeClass('is-active');
		$(this).addClass('is-active');

		$('.ft-panel').removeClass('is-active');
		$('.ft-panel[data-panel="' + mode + '_editor"]').addClass('is-active');

		$studio.attr('data-editor-mode', mode).attr('data-active-tab', mode + '_editor');

		if (window.history && window.history.replaceState) {
			var url = new URL(window.location.href);
			url.searchParams.set('mode', mode);
			window.history.replaceState({}, '', url.toString());
		}
	});

	// Responsive preview switcher.
	$studio.on('click', '[data-device]', function () {
		var device = $(this).attr('data-device');
		if (!device || $(this).is('.ft-studio__canvas')) {
			return;
		}
		$('.ft-device-btn').removeClass('is-active');
		$(this).addClass('is-active');
		$canvas.attr('data-device', device);
	});

	function applyLiveHeaderRowStyles() {
		var el = $iframe[0];
		if (!el) { return; }
		var doc;
		try {
			doc = el.contentDocument || (el.contentWindow && el.contentWindow.document);
		} catch (e) {
			return;
		}
		if (!doc) { return; }

		['top', 'main', 'bottom'].forEach(function (rowKey) {
			var $row = $('.ft-hbuilder-row[data-hrow="' + rowKey + '"]');
			var target = doc.querySelector('.ft-hrow--' + rowKey);
			if (!$row.length || !target) { return; }
			var enabled = $row.find('[data-hrow-prop="enabled"]').is(':checked');
			var h = parseInt($row.find('[data-hrow-prop="height"]').val(), 10) || 60;
			var bg = $row.find('[data-hrow-prop="bg"]').val() || '#FFFFFF';
			var color = $row.find('[data-hrow-prop="color"]').val() || '#111827';
			var border = $row.find('[data-hrow-prop="border"]').is(':checked');
			var sticky = $row.find('[data-hrow-prop="sticky"]').is(':checked');

			target.style.display = enabled ? '' : 'none';
			target.style.minHeight = h + 'px';
			target.style.background = bg;
			target.style.color = color;
			target.style.borderBottom = border ? '1px solid rgba(17,24,39,0.08)' : '0';
			target.style.position = sticky ? 'sticky' : '';
			target.style.top = sticky ? '0' : '';
			target.style.zIndex = sticky ? '50' : '';
		});
	}

	var previewTimer = null;

	function refreshServerLivePreview() {
		if (typeof window.frogcoCollectBuilder !== 'function') {
			return;
		}
		var el = $iframe[0];
		if (!el) { return; }
		var doc;
		try {
			doc = el.contentDocument || (el.contentWindow && el.contentWindow.document);
		} catch (e) {
			return;
		}
		if (!doc || !doc.body) { return; }

		$.ajax({
			url: frogcoAdmin.ajaxUrl,
			type: 'POST',
			dataType: 'json',
			data: {
				action: 'frogcotheme_preview_builder',
				nonce: frogcoAdmin.nonce,
				builder: JSON.stringify(window.frogcoCollectBuilder())
			}
		}).done(function (res) {
			if (!res || !res.success || !res.data) { return; }
			if (res.data.header) {
				var h = doc.querySelector('header.ft-site-header');
				if (h) { h.outerHTML = res.data.header; }
			}
			if (res.data.footer) {
				var f = doc.querySelector('footer.ft-site-footer');
				if (f) { f.outerHTML = res.data.footer; }
			}
			if (res.data.css) {
				var styleTag = doc.getElementById('ft-live-preview-css');
				if (!styleTag) {
					styleTag = doc.createElement('style');
					styleTag.id = 'ft-live-preview-css';
					doc.head.appendChild(styleTag);
				}
				styleTag.textContent = res.data.css;
			}
		});
	}

	function scheduleBuilderLivePreview() {
		clearTimeout(previewTimer);
		previewTimer = setTimeout(refreshServerLivePreview, 120);
	}

	// Trigger instant live preview on drag-drop, remove, row settings, footer titles/HTML changes.
	$studio.on('input change', '[data-hrow-prop], [data-fcol-title], [data-fcol-html]', scheduleBuilderLivePreview);
	$studio.on('drop', '.ft-dropzone', function () {
		setTimeout(scheduleBuilderLivePreview, 30);
	});
	$studio.on('click', '.ft-chip__remove', function () {
		setTimeout(scheduleBuilderLivePreview, 30);
	});

	// Sync live preview iframe whenever builder save succeeds.
	$(document).ajaxSuccess(function (_event, xhr, settings) {
		if (settings && typeof settings.data === 'string' && settings.data.indexOf('action=frogcotheme_save_builder') !== -1) {
			try {
				var json = xhr.responseJSON || JSON.parse(xhr.responseText);
				if (json && json.success) {
					reloadPreview();
				}
			} catch (e) {
				reloadPreview();
			}
		}
	});
})(jQuery);
