/* global frogcoAdmin, wp, jQuery */
(function ($) {
	'use strict';

	var $root = $('#frogcotheme-admin');
	if (!$root.length || typeof frogcoAdmin === 'undefined') {
		return;
	}

	var $form = $('#ft-settings-form');
	var $toast = $('#ft-toast');
	var $saveButtons = $('.ft-btn-save');
	var $formFooter = $('#ft-form-footer');
	var $dirtyHint = $('#ft-dirty-hint');
	var toastTimer = null;
	var isDirty = false;
	var editors = {};

	function showToast(message, type) {
		if (!message) {
			return;
		}
		clearTimeout(toastTimer);
		$toast
			.removeClass('is-success is-error is-visible')
			.addClass(type === 'error' ? 'is-error' : 'is-success')
			.text(message);

		// Trigger reflow for smooth transition.
		void $toast[0].offsetWidth;
		$toast.addClass('is-visible');

		toastTimer = setTimeout(function () {
			$toast.removeClass('is-visible');
		}, 3500);
	}

	function setDirty(dirty) {
		isDirty = dirty;
		$dirtyHint.toggleClass('is-visible', dirty);
	}

	function setSaving(saving) {
		$saveButtons.prop('disabled', saving);
		$saveButtons.find('.ft-btn-save__text').text(
			saving ? frogcoAdmin.i18n.saving : 'Lưu thay đổi'
		);
	}

	function initCodeEditors() {
		if (!wp || !wp.codeEditor) {
			return;
		}
		$('.ft-code-editor').each(function () {
			var id = this.id;
			if (!id || editors[id]) {
				return;
			}
			var mode = $(this).data('mode');
			var config = mode === 'css' ? frogcoAdmin.cssEditor : frogcoAdmin.htmlEditor;
			if (!config) {
				return;
			}
			var instance = wp.codeEditor.initialize(this, config);
			if (instance && instance.codemirror) {
				editors[id] = instance.codemirror;
				instance.codemirror.on('change', function () {
					instance.codemirror.save();
					setDirty(true);
				});
			}
		});
	}

	function refreshCodeEditors() {
		Object.keys(editors).forEach(function (id) {
			if (editors[id] && typeof editors[id].refresh === 'function') {
				editors[id].refresh();
			}
		});
	}

	function syncFormFooter(tabKey) {
		var $navItem = $('.ft-nav__item[data-tab="' + tabKey + '"]');
		var isFormTab = $navItem.data('is-form') === 1 || $navItem.attr('data-is-form') === '1';
		$formFooter.toggleClass('is-visible', isFormTab);
		$('#ft-save-top').toggle(isFormTab);
	}

	function switchTab(tabKey, pushUrl) {
		var $target = $('.ft-panel[data-panel="' + tabKey + '"]');
		if (!$target.length) {
			return;
		}

		$('.ft-nav__item').removeClass('is-active');
		$('.ft-nav__item[data-tab="' + tabKey + '"]').addClass('is-active');
		$('.ft-panel').removeClass('is-active');
		$target.addClass('is-active');
		$root.attr('data-active-tab', tabKey);

		syncFormFooter(tabKey);

		if (tabKey === 'code') {
			setTimeout(refreshCodeEditors, 40);
		}

		if (pushUrl && window.history && window.history.replaceState) {
			var url = new URL(window.location.href);
			url.searchParams.set('tab', tabKey);
			window.history.replaceState({}, '', url.toString());
		}
	}

	function updateLivePreview() {
		var $preview = $('#ft-live-preview');
		if (!$preview.length) {
			return;
		}
		var primary = $('#ft-color_primary').val();
		var base = $('#ft-color_base').val();
		var contrast = $('#ft-color_contrast').val();
		var surface = $('#ft-color_surface').val();
		var muted = $('#ft-color_muted').val();
		var radius = $('#ft-border_radius').val();
		var fontSize = $('#ft-base_font_size').val();
		var lineHeight = $('#ft-base_line_height').val();
		var headingWeight = $('#ft-heading_weight').val();

		$preview.css({
			background: base,
			color: contrast,
			borderRadius: radius + 'px'
		});
		$preview.find('.ft-live-preview__surface').css({
			background: surface,
			borderRadius: radius + 'px'
		});
		$preview.find('h4').css({
			color: contrast,
			fontWeight: headingWeight
		});
		$preview.find('p').css({
			color: muted,
			fontSize: fontSize + 'px',
			lineHeight: lineHeight
		});
		$preview.find('.ft-live-preview__btn').css({
			background: primary,
			borderRadius: radius + 'px'
		});
	}

	function saveSettings() {
		Object.keys(editors).forEach(function (id) {
			if (editors[id] && typeof editors[id].save === 'function') {
				editors[id].save();
			}
		});

		setSaving(true);

		var reqSettings = $.ajax({
			url: frogcoAdmin.ajaxUrl,
			type: 'POST',
			dataType: 'json',
			data: {
				action: 'frogcotheme_save_options',
				nonce: frogcoAdmin.nonce,
				settings: $form.serialize()
			}
		});

		var requests = [reqSettings];

		// Save layout builder fields in the same single click (safe partial merge).
		if (typeof window.frogcoCollectBuilder === 'function') {
			var builderPartial = window.frogcoCollectBuilder();
			if (builderPartial && Object.keys(builderPartial).length > 0) {
				requests.push(
					$.ajax({
						url: frogcoAdmin.ajaxUrl,
						type: 'POST',
						dataType: 'json',
						data: {
							action: 'frogcotheme_save_builder',
							nonce: frogcoAdmin.nonce,
							builder: JSON.stringify(builderPartial)
						}
					})
				);
			}
		}

		$.when.apply($, requests)
			.done(function () {
				setDirty(false);
				showToast(frogcoAdmin.i18n.saved, 'success');
			})
			.fail(function (xhr) {
				var msg = frogcoAdmin.i18n.saveError;
				if (xhr && xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
					msg = xhr.responseJSON.data.message;
				}
				showToast(msg, 'error');
			})
			.always(function () {
				setSaving(false);
			});
	}

	function copyText(text) {
		if (navigator.clipboard && window.isSecureContext) {
			navigator.clipboard.writeText(text).then(function () {
				showToast(frogcoAdmin.i18n.copied, 'success');
			}).catch(function () {
				showToast(frogcoAdmin.i18n.copyFailed, 'error');
			});
			return;
		}
		var temp = document.createElement('textarea');
		temp.value = text;
		temp.style.position = 'fixed';
		temp.style.opacity = '0';
		document.body.appendChild(temp);
		temp.select();
		try {
			document.execCommand('copy');
			showToast(frogcoAdmin.i18n.copied, 'success');
		} catch (e) {
			showToast(frogcoAdmin.i18n.copyFailed, 'error');
		}
		document.body.removeChild(temp);
	}

	// Initialize tab UI.
	syncFormFooter($root.attr('data-active-tab') || 'dashboard');
	initCodeEditors();
	if ($root.attr('data-active-tab') === 'code') {
		setTimeout(refreshCodeEditors, 60);
	}

	// Tab switching.
	$root.on('click', '.ft-nav__item', function (e) {
		e.preventDefault();
		switchTab($(this).data('tab'), true);
	});

	$root.on('click', '[data-jump-tab]', function (e) {
		e.preventDefault();
		switchTab($(this).data('jump-tab'), true);
	});

	// Color pickers.
	$('.ft-color-picker').wpColorPicker({
		change: function () {
			setDirty(true);
			setTimeout(updateLivePreview, 10);
		},
		clear: function () {
			setDirty(true);
			setTimeout(updateLivePreview, 10);
		}
	});

	// Range sliders.
	$root.on('input change', '.ft-range__input', function () {
		var id = this.id;
		$('[data-range-for="' + id + '"]').text(this.value);
		setDirty(true);
		updateLivePreview();
	});

	// Track form & layout builder changes.
	$form.on('change input', 'input, select, textarea', function () {
		setDirty(true);
		if ($(this).is('[data-preview-key]')) {
			updateLivePreview();
		}
	});
	$(document).on('frogco:dirty', function () {
		setDirty(true);
	});

	// Save actions.
	$form.on('submit', function (e) {
		e.preventDefault();
		saveSettings();
	});

	$('#ft-save-top').on('click', function () {
		saveSettings();
	});

	// Warn on unsaved exit.
	window.addEventListener('beforeunload', function (e) {
		if (!isDirty) {
			return;
		}
		e.preventDefault();
		e.returnValue = frogcoAdmin.i18n.unsavedWarning;
		return frogcoAdmin.i18n.unsavedWarning;
	});

	// Media uploader.
	$root.on('click', '.ft-media__select', function (e) {
		e.preventDefault();
		var $wrap = $(this).closest('.ft-media');
		var $input = $wrap.find('.ft-media__input');
		var $preview = $wrap.find('.ft-media__preview');
		var $remove = $wrap.find('.ft-media__remove');

		var frame = wp.media({
			title: frogcoAdmin.i18n.selectImage,
			button: { text: frogcoAdmin.i18n.useImage },
			library: { type: 'image' },
			multiple: false
		});

		frame.on('select', function () {
			var attachment = frame.state().get('selection').first().toJSON();
			var thumbUrl = attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url;
			$input.val(attachment.id);
			$preview.addClass('has-image').html($('<img>', { src: thumbUrl, alt: '' }));
			$remove.removeClass('is-hidden');
			setDirty(true);
		});

		frame.open();
	});

	$root.on('click', '.ft-media__remove', function (e) {
		e.preventDefault();
		var $wrap = $(this).closest('.ft-media');
		$wrap.find('.ft-media__input').val('0');
		$wrap.find('.ft-media__preview').removeClass('has-image').html('<span class="dashicons dashicons-format-image" aria-hidden="true"></span>');
		$(this).addClass('is-hidden');
		setDirty(true);
	});

	// Copy shortcodes.
	$root.on('click', '.ft-copy-btn', function () {
		copyText($(this).attr('data-copy') || '');
	});

	// Copy system info report.
	$('#ft-copy-sysinfo').on('click', function () {
		var lines = ['FrogcoTheme System Info'];
		$('#ft-sysinfo-table tr').each(function () {
			var key = $(this).find('th').text().trim();
			var val = $(this).find('td').text().trim();
			lines.push(key + ': ' + val);
		});
		copyText(lines.join('\n'));
	});

	// Import JSON.
	$('#ft-import-btn').on('click', function () {
		var fileInput = document.getElementById('ft-import-file');
		if (!fileInput || !fileInput.files || !fileInput.files.length) {
			showToast(frogcoAdmin.i18n.importNoFile, 'error');
			return;
		}

		var formData = new FormData();
		formData.append('action', 'frogcotheme_import_json');
		formData.append('nonce', frogcoAdmin.nonce);
		formData.append('import_file', fileInput.files[0]);

		var $btn = $(this).prop('disabled', true);

		$.ajax({
			url: frogcoAdmin.ajaxUrl,
			type: 'POST',
			data: formData,
			processData: false,
			contentType: false,
			dataType: 'json'
		})
			.done(function (response) {
				if (response && response.success) {
					setDirty(false);
					showToast(frogcoAdmin.i18n.importSuccess, 'success');
					setTimeout(function () {
						window.location.reload();
					}, 900);
				} else {
					showToast(response && response.data && response.data.message ? response.data.message : frogcoAdmin.i18n.importError, 'error');
				}
			})
			.fail(function (xhr) {
				var msg = frogcoAdmin.i18n.importError;
				if (xhr && xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
					msg = xhr.responseJSON.data.message;
				}
				showToast(msg, 'error');
			})
			.always(function () {
				$btn.prop('disabled', false);
			});
	});

	// Reset options.
	$('#ft-reset-btn').on('click', function () {
		if (!window.confirm(frogcoAdmin.i18n.resetConfirm)) {
			return;
		}

		var $btn = $(this).prop('disabled', true);

		$.ajax({
			url: frogcoAdmin.ajaxUrl,
			type: 'POST',
			dataType: 'json',
			data: {
				action: 'frogcotheme_reset_options',
				nonce: frogcoAdmin.nonce
			}
		})
			.done(function (response) {
				if (response && response.success) {
					setDirty(false);
					showToast(frogcoAdmin.i18n.resetSuccess, 'success');
					setTimeout(function () {
						window.location.reload();
					}, 900);
				} else {
					showToast(response && response.data && response.data.message ? response.data.message : frogcoAdmin.i18n.saveError, 'error');
				}
			})
			.fail(function () {
				showToast(frogcoAdmin.i18n.saveError, 'error');
			})
			.always(function () {
				$btn.prop('disabled', false);
			});
	});

	// Manual GitHub update check.
	$('#ft-check-update').on('click', function () {
		var $btn = $(this).prop('disabled', true);
		var $status = $('#ft-update-status');
		var $latest = $('#ft-latest-version');

		$status.text('Đang kiểm tra...');

		$.ajax({
			url: frogcoAdmin.ajaxUrl,
			type: 'POST',
			dataType: 'json',
			data: {
				action: 'frogcotheme_check_update',
				nonce: frogcoAdmin.nonce
			}
		})
			.done(function (response) {
				if (!response || !response.success || !response.data) {
					var errMsg = response && response.data && response.data.message ? response.data.message : frogcoAdmin.i18n.saveError;
					$status.text(errMsg);
					showToast(errMsg, 'error');
					return;
				}
				var data = response.data;
				if (data.latest_version) {
					$latest.text('v' + data.latest_version);
				} else {
					$latest.text('Chưa có release');
				}
				if (data.state === 'update_available' && data.updates_url) {
					$status.empty().append(
						document.createTextNode(data.message + ' '),
						$('<a>', { href: data.updates_url, text: 'Mở trang Updates' })
					);
				} else {
					$status.text(data.message || '');
				}
				showToast(data.message || '', data.state === 'no_release' ? 'success' : 'success');
			})
			.fail(function (xhr) {
				var msg = frogcoAdmin.i18n.saveError;
				if (xhr && xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
					msg = xhr.responseJSON.data.message;
				}
				$status.text(msg);
				showToast(msg, 'error');
			})
			.always(function () {
				$btn.prop('disabled', false);
			});
	});

	// License activation.
	$('#ft-license-activate').on('click', function () {
		var key = $('#ft-license-input').val().trim();
		if (!key) {
			showToast(frogcoAdmin.i18n.licenseEmpty, 'error');
			return;
		}

		var $btn = $(this).prop('disabled', true);

		$.ajax({
			url: frogcoAdmin.ajaxUrl,
			type: 'POST',
			dataType: 'json',
			data: {
				action: 'frogcotheme_activate_license',
				nonce: frogcoAdmin.nonce,
				license_key: key
			}
		})
			.done(function (response) {
				if (response && response.success) {
					showToast(response.data && response.data.message ? response.data.message : '', 'success');
					setTimeout(function () {
						window.location.reload();
					}, 900);
				} else {
					showToast(response && response.data && response.data.message ? response.data.message : frogcoAdmin.i18n.licenseRequired, 'error');
				}
			})
			.fail(function (xhr) {
				var msg = frogcoAdmin.i18n.licenseRequired;
				if (xhr && xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
					msg = xhr.responseJSON.data.message;
				}
				showToast(msg, 'error');
			})
			.always(function () {
				$btn.prop('disabled', false);
			});
	});

	// License deactivation.
	$('#ft-license-deactivate').on('click', function () {
		var $btn = $(this).prop('disabled', true);

		$.ajax({
			url: frogcoAdmin.ajaxUrl,
			type: 'POST',
			dataType: 'json',
			data: {
				action: 'frogcotheme_deactivate_license',
				nonce: frogcoAdmin.nonce
			}
		})
			.done(function (response) {
				if (response && response.success) {
					showToast(response.data && response.data.message ? response.data.message : '', 'success');
					setTimeout(function () {
						window.location.reload();
					}, 900);
				} else {
					showToast(frogcoAdmin.i18n.saveError, 'error');
				}
			})
			.fail(function () {
				showToast(frogcoAdmin.i18n.saveError, 'error');
			})
			.always(function () {
				$btn.prop('disabled', false);
			});
	});
})(jQuery);
