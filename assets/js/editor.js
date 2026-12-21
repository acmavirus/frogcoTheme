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
