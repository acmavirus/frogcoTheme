/* global frogcoPageEditor, jQuery */
(function ($) {
	'use strict';

	if (typeof frogcoPageEditor === 'undefined' || !$('#frogco-page-studio').length) {
		return;
	}

	var cfg = frogcoPageEditor;
	var tree = Array.isArray(cfg.blocks) ? cfg.blocks : [];
	var elTypes = cfg.blockTypes || {};
	var editMode = 'blocks';
	var htmlBaseline = '';
	var expanded = {};
	var selectedPath = null; // e.g. "0.0.1"
	var modalCtx = null;
	var liveTimer = null;
	var dragLayerPath = null;

	var $viewTree = $('#ft-pe-view-tree');
	var $viewInsp = $('#ft-pe-view-inspector');
	var $inspTitle = $('#ft-pe-insp-title');
	var $inspBody = $('#ft-pe-insp-body');
	var $list = $('#ft-pe-block-list');
	var $count = $('#ft-pe-tree-count');
	var $modal = $('#ft-pe-element-modal');
	var $modalTitle = $('#ft-pe-modal-title');
	var $modalGrid = $('#ft-pe-modal-grid');
	var $modalSearch = $('#ft-pe-modal-search');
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
		setTimeout(function () { $toast.removeClass('is-visible'); }, 3200);
	}

	function escapeHtml(s) {
		return String(s == null ? '' : s)
			.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;').replace(/'/g, '&#39;');
	}

	function safeUrl(u) {
		u = String(u || '').trim();
		return (!u || !/^(https?:|mailto:|tel:|#|\/)/i.test(u)) ? '#' : u;
	}

	function getNodeByPath(path) {
		var cur = tree;
		var node = null;
		for (var i = 0; i < path.length; i++) {
			node = cur[path[i]];
			if (!node) { return null; }
			cur = node.children || [];
		}
		return node;
	}

	function getParentArray(path) {
		if (path.length === 1) { return tree; }
		var parent = getNodeByPath(path.slice(0, -1));
		return parent && Array.isArray(parent.children) ? parent.children : null;
	}

	function pathKey(path) { return path.join('.'); }

	function makeCol(span) {
		return { type: 'col', data: { span: span || 12, align: 'left', bg: '', padding: 0 }, children: [] };
	}
	function makeRow(spans) {
		return { type: 'row', data: { gap: 24, align: 'top' }, children: (spans || [12]).map(makeCol) };
	}
	function makeSection(label, spans, extraData) {
		return {
			type: 'section',
			data: $.extend({ label: label || 'Section', bg: '', color: '', padding_y: 40, width: 'boxed' }, extraData || {}),
			children: [makeRow(spans || [12])]
		};
	}
	function makeElement(type) {
		var defaults = {
			heading: { text: 'Tiêu đề mới', level: 'h2', align: 'left' },
			text: { content: 'Nhập nội dung văn bản tại đây...' },
			image: { url: '', alt: '', caption: '' },
			button: { label: 'Liên hệ ngay', url: '#contact', align: 'left' },
			card: { title: 'Tiêu đề thẻ', desc: 'Mô tả ngắn về nội dung.', link_lbl: 'Xem thêm', link_url: '#' },
			divider: {},
			html: { content: '' }
		};
		return { type: type, data: defaults[type] || {} };
	}

	function getNodeLabel(node) {
		if (node.type === 'section') { return (node.data && node.data.label) || 'Section'; }
		if (node.type === 'row') { return 'Row'; }
		if (node.type === 'col') { return 'Col ' + ((node.data && node.data.span) || 12) + '/12'; }
		return (elTypes[node.type] && elTypes[node.type].label) || node.type;
	}

	function getNodeMeta(node) {
		if (node.type === 'section') { return (node.data && node.data.width === 'full') ? 'Full' : ''; }
		if (node.type === 'row') { return ((node.children || []).length) + ' col'; }
		if (node.type === 'col') { return ((node.children || []).length) ? ((node.children || []).length) + ' el' : ''; }
		var d = node.data || {};
		return (d.text || d.title || d.label || d.alt || '').slice(0, 22);
	}

	function getNodeIcon(node) {
		if (node.type === 'section') { return 'dashicons-cover-image'; }
		if (node.type === 'row') { return 'dashicons-table-row-before'; }
		if (node.type === 'col') { return 'dashicons-columns'; }
		return (elTypes[node.type] && elTypes[node.type].icon) || 'dashicons-block-default';
	}

	function compileLeaf(el, pKey) {
		var d = el.data || {};
		var attr = pKey ? ' data-ft-path="' + escapeHtml(pKey) + '"' : '';
		if (el.type === 'heading') {
			var tag = (d.level === 'h3' || d.level === 'h4') ? d.level : 'h2';
			var al = (d.align === 'center' || d.align === 'right') ? d.align : 'left';
			return '<' + tag + attr + ' style="text-align:' + al + ';">' + escapeHtml(d.text || '') + '</' + tag + '>';
		}
		if (el.type === 'text') {
			var t = String(d.content || '').trim();
			if (!t) { return ''; }
			var inner = t.indexOf('<') !== -1 ? t : '<p>' + escapeHtml(t).replace(/\n\n+/g, '</p><p>').replace(/\n/g, '<br />') + '</p>';
			return pKey ? '<div' + attr + '>' + inner + '</div>' : inner;
		}
		if (el.type === 'image') {
			if (!d.url) { return ''; }
			return '<figure' + attr + ' class="ft-figure"><img src="' + escapeHtml(safeUrl(d.url)) + '" alt="' + escapeHtml(d.alt || '') + '" style="max-width:100%;height:auto;border-radius:var(--ft-radius,6px);" />' + (d.caption ? '<figcaption>' + escapeHtml(d.caption) + '</figcaption>' : '') + '</figure>';
		}
		if (el.type === 'button') {
			if (!d.label) { return ''; }
			var ba = (d.align === 'center' || d.align === 'right') ? d.align : 'left';
			return '<p' + attr + ' style="text-align:' + ba + ';"><a class="wp-element-button" href="' + escapeHtml(safeUrl(d.url)) + '">' + escapeHtml(d.label) + '</a></p>';
		}
		if (el.type === 'card') {
			var link = d.link_lbl ? '<p><a class="ft-card-article__link" href="' + escapeHtml(safeUrl(d.link_url)) + '">' + escapeHtml(d.link_lbl) + ' &rarr;</a></p>' : '';
			return '<article' + attr + ' class="ft-feature-card ft-card-article"><h3>' + escapeHtml(d.title || '') + '</h3><p>' + escapeHtml(d.desc || '') + '</p>' + link + '</article>';
		}
		if (el.type === 'divider') { return '<hr' + attr + ' class="wp-block-separator" />'; }
		if (el.type === 'html') {
			var h = String(d.content || '');
			return pKey ? '<div' + attr + '>' + h + '</div>' : h;
		}
		return '';
	}

	function compileTree(sections, forPreview) {
		return sections.map(function (sec, sIdx) {
			var sd = sec.data || {};
			var sPath = forPreview ? String(sIdx) : '';
			var sAttr = sPath ? ' data-ft-path="' + sPath + '"' : '';
			var sStyle = 'padding:' + (parseInt(sd.padding_y, 10) || 0) + 'px 0;';
			if (sd.bg) { sStyle += 'background:' + escapeHtml(sd.bg) + ';'; }
			if (sd.color) { sStyle += 'color:' + escapeHtml(sd.color) + ';'; }
			var aria = sd.label ? ' aria-label="' + escapeHtml(sd.label) + '"' : '';
			var innerCls = sd.width === 'full' ? 'ft-section-inner ft-section-inner--full' : 'ft-section-inner';

			var rowsHtml = (sec.children || []).map(function (row, rIdx) {
				var rd = row.data || {};
				var rPath = forPreview ? (sPath + '.' + rIdx) : '';
				var rAttr = rPath ? ' data-ft-path="' + rPath + '"' : '';
				var va = rd.align === 'center' ? 'center' : (rd.align === 'bottom' ? 'end' : 'start');
				var colsHtml = (row.children || []).map(function (col, cIdx) {
					var cd = col.data || {};
					var cPath = forPreview ? (rPath + '.' + cIdx) : '';
					var cAttr = cPath ? ' data-ft-path="' + cPath + '"' : '';
					var cStyle = 'text-align:' + escapeHtml(cd.align || 'left') + ';';
					if (cd.bg) { cStyle += 'background:' + escapeHtml(cd.bg) + ';border-radius:var(--ft-radius,6px);'; }
					if (cd.padding) { cStyle += 'padding:' + (parseInt(cd.padding, 10) || 0) + 'px;'; }
					var elsHtml = (col.children || []).map(function (el, eIdx) {
						return compileLeaf(el, forPreview ? (cPath + '.' + eIdx) : '');
					}).join('');
					return '<div' + cAttr + ' class="ft-col ft-col--' + (parseInt(cd.span, 10) || 12) + '" style="' + cStyle + '">' + elsHtml + '</div>';
				}).join('');
				return '<div' + rAttr + ' class="ft-row" style="gap:' + (parseInt(rd.gap, 10) || 0) + 'px;align-items:' + va + ';">' + colsHtml + '</div>';
			}).join('');

			return '<section' + sAttr + ' class="ft-section-wrap" style="' + sStyle + '"' + aria + '><div class="' + innerCls + '">' + rowsHtml + '</div></section>';
		}).join('\n\n');
	}

	function bindIframeInspector(doc) {
		if (!doc || doc.getElementById('ft-pe-iframe-style')) { return; }
		var style = doc.createElement('style');
		style.id = 'ft-pe-iframe-style';
		style.textContent = '[data-ft-path]{cursor:pointer;transition:outline-color .1s ease;}[data-ft-path]:hover{outline:1.5px dashed #16a34a;outline-offset:2px;}[data-ft-path].ft-is-picked{outline:2px solid #16a34a;outline-offset:2px;}';
		doc.head.appendChild(style);

		doc.addEventListener('click', function (e) {
			if (editMode !== 'blocks') { return; }
			var target = e.target && e.target.closest ? e.target.closest('[data-ft-path]') : null;
			if (!target) { return; }
			e.preventDefault();
			e.stopPropagation();
			var path = target.getAttribute('data-ft-path');
			if (path) {
				doc.querySelectorAll('.ft-is-picked').forEach(function (n) { n.classList.remove('ft-is-picked'); });
				target.classList.add('ft-is-picked');
				showInspector(path);
			}
		}, true);
	}

	function pushLivePreview() {
		var el = $iframe[0];
		if (!el) { return; }
		var doc;
		try { doc = el.contentDocument || (el.contentWindow && el.contentWindow.document); } catch (e) { return; }
		if (!doc || !doc.body) { return; }
		bindIframeInspector(doc);
		var titleEl = doc.querySelector('.wp-block-post-title, main h1, #main-content h1');
		if (titleEl) { titleEl.textContent = $('#ft-pe-title').val() || ''; }
		var contentEl = doc.querySelector('.wp-block-post-content, .entry-content');
		if (contentEl) {
			contentEl.innerHTML = editMode === 'html' ? $rawHtml.val() : compileTree(tree, true);
		}
	}

	function schedulePreview() {
		clearTimeout(liveTimer);
		liveTimer = setTimeout(pushLivePreview, 60);
	}

	function reloadPreview() {
		$loader.addClass('is-visible');
		var sep = cfg.previewUrl.indexOf('?') === -1 ? '?' : '&';
		$iframe.attr('src', cfg.previewUrl + sep + 'ft_ts=' + Date.now());
	}

	$iframe.on('load', function () {
		$loader.removeClass('is-visible');
		pushLivePreview();
	});

	function renderLayer(node, path, depth) {
		var pKey = pathKey(path);
		var isContainer = node.type === 'section' || node.type === 'row' || node.type === 'col';
		var hasChildren = isContainer && (node.children || []).length > 0;
		var isOpen = !!expanded[pKey];
		var isSelected = selectedPath === pKey;

		var $wrap = $('<div>', { 'class': 'ft-layer', 'data-kind': isContainer ? node.type : 'el', 'data-depth': depth });
		var $row = $('<div>', { 'class': 'ft-layer__row' + (isSelected ? ' is-selected' : ''), 'data-select': pKey, draggable: true })
			.css({ paddingLeft: (depth * 14 + 8) + 'px', '--depth': depth });

		if (isContainer && hasChildren) {
			$row.append($('<button>', { type: 'button', 'class': 'ft-layer__toggle', 'data-toggle': pKey }).html(isOpen ? '&#9662;' : '&#9656;'));
		} else {
			$row.append($('<span>', { 'class': 'ft-layer__spacer' }));
		}

		var meta = getNodeMeta(node);
		$row.append(
			$('<span>', { 'class': 'dashicons ft-layer__icon ' + getNodeIcon(node), 'aria-hidden': 'true' }),
			$('<span>', { 'class': 'ft-layer__name' }).text(getNodeLabel(node)),
			meta ? $('<span>', { 'class': 'ft-layer__meta' }).text(meta) : $('<span>', { 'class': 'ft-layer__meta' })
		);

		var $actions = $('<div>', { 'class': 'ft-layer__actions' });
		if (node.type === 'section') {
			$actions.append($('<button>', { type: 'button', 'class': 'ft-pe-act ft-pe-act--add', 'data-open-modal': 'row', 'data-parent': pKey, title: 'Thêm Row' }).text('+'));
		} else if (node.type === 'row') {
			$actions.append($('<button>', { type: 'button', 'class': 'ft-pe-act ft-pe-act--add', 'data-add-col': pKey, title: 'Thêm Column' }).text('+'));
		} else if (node.type === 'col') {
			$actions.append($('<button>', { type: 'button', 'class': 'ft-pe-act ft-pe-act--add', 'data-open-modal': 'el', 'data-parent': pKey, title: 'Thêm Element' }).text('+'));
		}
		$actions.append(
			$('<button>', { type: 'button', 'class': 'ft-pe-act', 'data-dup': pKey, title: 'Nhân bản' }).html('&#x29C9;'),
			$('<button>', { type: 'button', 'class': 'ft-pe-act', 'data-move': 'up', 'data-target': pKey, title: 'Lên' }).html('&uarr;'),
			$('<button>', { type: 'button', 'class': 'ft-pe-act', 'data-move': 'down', 'data-target': pKey, title: 'Xuống' }).html('&darr;'),
			$('<button>', { type: 'button', 'class': 'ft-pe-act ft-pe-act--del', 'data-del': pKey, title: 'Xóa' }).html('&times;')
		);

		$row.append($actions);
		$wrap.append($row);

		if (isContainer && isOpen && hasChildren) {
			node.children.forEach(function (child, idx) {
				$wrap.append(renderLayer(child, path.concat([idx]), depth + 1));
			});
		}

		return $wrap;
	}

	function renderTree() {
		$count.text(tree.length ? (tree.length + ' section') : '0');
		$list.empty();
		if (!tree.length) {
			$list.append($('<div>', { 'class': 'ft-pe-empty' }).text('Trang chưa có Section nào. Nhấn "+ Thêm Section" bên dưới.'));
			return;
		}
		tree.forEach(function (sec, idx) {
			$list.append(renderLayer(sec, [idx], 0));
		});
	}

	function showTreeView() {
		selectedPath = null;
		$viewInsp.removeClass('is-active');
		$viewTree.addClass('is-active');
		renderTree();
	}

	function showInspector(pKey) {
		var node = getNodeByPath(pKey.split('.').map(Number));
		if (!node) { return; }
		selectedPath = pKey;
		var d = node.data || {};
		$inspTitle.text(getNodeLabel(node));
		$inspBody.empty();

		function addInput(lbl, k, type, extra) {
			var $inp = $('<input>', $.extend({ type: type || 'text', 'data-prop': k, value: d[k] == null ? '' : d[k] }, extra || {}));
			$inspBody.append($('<label>', { 'class': 'ft-pe-label' }).text(lbl).append($inp));
		}
		function addSelect(lbl, k, opts) {
			var $s = $('<select>', { 'data-prop': k });
			opts.forEach(function (o) { $s.append($('<option>', { value: o[0], text: o[1] })); });
			$s.val(String(d[k] == null ? opts[0][0] : d[k]));
			$inspBody.append($('<label>', { 'class': 'ft-pe-label' }).text(lbl).append($s));
		}
		function addArea(lbl, k, rows) {
			$inspBody.append($('<label>', { 'class': 'ft-pe-label' }).text(lbl).append($('<textarea>', { rows: rows || 4, 'data-prop': k }).val(d[k] || '')));
		}

		if (node.type === 'section') {
			addInput('Tên Section', 'label', 'text');
			addSelect('Chiều rộng', 'width', [['boxed', 'Boxed (Giới hạn)'], ['full', 'Full Width']]);
			addInput('Padding dọc (px)', 'padding_y', 'number', { min: 0, max: 140 });
			$inspBody.append(
				$('<div>', { 'class': 'ft-pe-row2' }).append(
					$('<label>', { 'class': 'ft-pe-label' }).text('Màu nền').append($('<input>', { type: 'color', 'data-prop': 'bg', value: d.bg || '#ffffff' })),
					$('<label>', { 'class': 'ft-pe-label' }).text('Màu chữ').append($('<input>', { type: 'color', 'data-prop': 'color', value: d.color || '#111827' }))
				),
				$('<button>', { type: 'button', 'class': 'ft-pe-insp-child-btn', 'data-open-modal': 'row', 'data-parent': pKey }).text('+ Thêm Row vào Section này')
			);
		} else if (node.type === 'row') {
			addInput('Khoảng cách cột (px)', 'gap', 'number', { min: 0, max: 64 });
			addSelect('Căn dọc', 'align', [['top', 'Trên'], ['center', 'Giữa'], ['bottom', 'Dưới']]);
			$inspBody.append($('<button>', { type: 'button', 'class': 'ft-pe-insp-child-btn', 'data-add-col': pKey }).text('+ Thêm Column vào Row này'));
		} else if (node.type === 'col') {
			addSelect('Độ rộng cột (Lưới 12)', 'span', [[12, '12/12 (Full)'], [9, '9/12 (3/4)'], [8, '8/12 (2/3)'], [6, '6/12 (1/2)'], [4, '4/12 (1/3)'], [3, '3/12 (1/4)']]);
			addSelect('Căn chữ', 'align', [['left', 'Trái'], ['center', 'Giữa'], ['right', 'Phải']]);
			$inspBody.append(
				$('<div>', { 'class': 'ft-pe-row2' }).append(
					$('<label>', { 'class': 'ft-pe-label' }).text('Màu nền').append($('<input>', { type: 'color', 'data-prop': 'bg', value: d.bg || '#ffffff' })),
					$('<label>', { 'class': 'ft-pe-label' }).text('Padding (px)').append($('<input>', { type: 'number', min: 0, max: 64, 'data-prop': 'padding', value: d.padding || 0 }))
				),
				$('<button>', { type: 'button', 'class': 'ft-pe-insp-child-btn', 'data-open-modal': 'el', 'data-parent': pKey }).text('+ Thêm Element vào Column này')
			);
		} else if (node.type === 'heading') {
			addInput('Nội dung tiêu đề', 'text', 'text');
			addSelect('Cấp độ', 'level', [['h2', 'H2'], ['h3', 'H3'], ['h4', 'H4']]);
			addSelect('Căn lề', 'align', [['left', 'Trái'], ['center', 'Giữa'], ['right', 'Phải']]);
		} else if (node.type === 'text') {
			addArea('Nội dung', 'content', 7);
		} else if (node.type === 'image') {
			addInput('URL hình ảnh', 'url', 'url', { placeholder: 'https://...' });
			addInput('Alt text', 'alt', 'text');
			addInput('Chú thích', 'caption', 'text');
		} else if (node.type === 'button') {
			addInput('Nhãn nút', 'label', 'text');
			addInput('Đường dẫn', 'url', 'url', { placeholder: 'https://...' });
			addSelect('Căn lề', 'align', [['left', 'Trái'], ['center', 'Giữa'], ['right', 'Phải']]);
		} else if (node.type === 'card') {
			addInput('Tiêu đề thẻ', 'title', 'text');
			addArea('Mô tả', 'desc', 3);
			addInput('Nhãn liên kết', 'link_lbl', 'text');
			addInput('URL liên kết', 'link_url', 'url');
		} else if (node.type === 'html') {
			addArea('Mã HTML / Shortcode', 'content', 10);
		} else if (node.type === 'divider') {
			$inspBody.append($('<p>', { style: 'margin:0;font-size:12px;color:#64748b;' }).text('Đường kẻ ngang phân cách nội dung (<hr>).'));
		}

		$viewTree.removeClass('is-active');
		$viewInsp.addClass('is-active');
	}

	function openModal(kind, parentPath) {
		modalCtx = { kind: kind, path: parentPath || [] };
		$modalSearch.val('');
		$modalGrid.empty();

		var items = [];
		if (kind === 'section') {
			$modalTitle.text('Thêm Section');
			items = [
				{ id: 'sec_1', title: '1 cột', desc: 'Section 1/1', icon: 'dashicons-align-full-width' },
				{ id: 'sec_2', title: '2 cột', desc: '1/2 + 1/2', icon: 'dashicons-columns' },
				{ id: 'sec_3', title: '3 cột', desc: '1/3 + 1/3 + 1/3', icon: 'dashicons-grid-view' },
				{ id: 'sec_hero', title: 'Hero Section', desc: 'Heading + Text + Button căn giữa', icon: 'dashicons-cover-image' }
			];
		} else if (kind === 'row') {
			$modalTitle.text('Thêm Row');
			items = [
				{ id: 'row_12', title: '1 cột', desc: '12/12', icon: 'dashicons-align-full-width' },
				{ id: 'row_66', title: '2 cột', desc: '6/12 + 6/12', icon: 'dashicons-columns' },
				{ id: 'row_444', title: '3 cột', desc: '4/12 × 3', icon: 'dashicons-grid-view' },
				{ id: 'row_3333', title: '4 cột', desc: '3/12 × 4', icon: 'dashicons-screenoptions' },
				{ id: 'row_48', title: '1/3 + 2/3', desc: '4/12 + 8/12', icon: 'dashicons-align-pull-left' }
			];
		} else {
			$modalTitle.text('Thêm Element');
			Object.keys(elTypes).forEach(function (k) {
				items.push({ id: k, title: elTypes[k].label, desc: elTypes[k].desc || '', icon: elTypes[k].icon });
			});
		}

		items.forEach(function (it) {
			$modalGrid.append(
				$('<button>', { type: 'button', 'class': 'ft-pe-modal-item', 'data-pick': it.id, 'data-search': (it.title + ' ' + it.desc + ' ' + it.id).toLowerCase() }).append(
					$('<span>', { 'class': 'ft-pe-modal-item__icon' }).append($('<span>', { 'class': 'dashicons ' + it.icon, 'aria-hidden': 'true' })),
					$('<span>', { 'class': 'ft-pe-modal-item__text' }).append(
						$('<strong>').text(it.title),
						$('<small>').text(it.desc)
					)
				)
			);
		});

		$modal.prop('hidden', false);
		setTimeout(function () { $modalSearch.trigger('focus'); }, 25);
	}

	function closeModal() {
		$modal.prop('hidden', true);
		modalCtx = null;
	}

	// Events.
	$('#ft-pe-title').on('input', function () {
		$('#ft-pe-root-title').text($(this).val() || 'Nội dung trang');
		schedulePreview();
	});

	$('#ft-pe-open-section-modal').on('click', function () { openModal('section', []); });
	$('#ft-pe-insp-back').on('click', showTreeView);

	function duplicateNode(pKey) {
		var p = pKey.split('.').map(Number);
		var arr = getParentArray(p);
		var idx = p[p.length - 1];
		if (!arr || !arr[idx]) { return; }
		var clone = JSON.parse(JSON.stringify(arr[idx]));
		arr.splice(idx + 1, 0, clone);
		var newKey = p.slice(0, -1).concat([idx + 1]).join('.');
		if (clone.children && clone.children.length) { expanded[newKey] = true; }
		return newKey;
	}

	$('#ft-pe-insp-dup').on('click', function () {
		if (!selectedPath) { return; }
		var newKey = duplicateNode(selectedPath);
		if (newKey) {
			showInspector(newKey);
			schedulePreview();
			notify('Đã nhân bản.', 'success');
		}
	});

	$list.on('click', '[data-dup]', function (e) {
		e.stopPropagation();
		duplicateNode($(this).attr('data-dup'));
		renderTree();
		schedulePreview();
		notify('Đã nhân bản.', 'success');
	});

	// Drag & drop reorder within the same parent level on Layers tree.
	$list.on('dragstart', '.ft-layer__row', function (e) {
		dragLayerPath = $(this).attr('data-select');
		$(this).addClass('is-dragging');
		if (e.originalEvent && e.originalEvent.dataTransfer) {
			e.originalEvent.dataTransfer.effectAllowed = 'move';
			e.originalEvent.dataTransfer.setData('text/plain', dragLayerPath);
		}
	});

	$list.on('dragend', '.ft-layer__row', function () {
		dragLayerPath = null;
		$list.find('.ft-layer__row').removeClass('is-dragging is-drop-before is-drop-after');
	});

	$list.on('dragover', '.ft-layer__row', function (e) {
		if (!dragLayerPath) { return; }
		var targetPath = $(this).attr('data-select');
		if (!targetPath || targetPath === dragLayerPath) { return; }
		// Only allow reordering siblings (same parent path).
		var a = dragLayerPath.split('.');
		var b = targetPath.split('.');
		if (a.length !== b.length || a.slice(0, -1).join('.') !== b.slice(0, -1).join('.')) { return; }
		e.preventDefault();
		var rect = this.getBoundingClientRect();
		var before = (e.originalEvent.clientY - rect.top) < rect.height / 2;
		$(this).toggleClass('is-drop-before', before).toggleClass('is-drop-after', !before);
	});

	$list.on('dragleave', '.ft-layer__row', function () {
		$(this).removeClass('is-drop-before is-drop-after');
	});

	$list.on('drop', '.ft-layer__row', function (e) {
		var $t = $(this);
		var before = $t.hasClass('is-drop-before');
		$t.removeClass('is-drop-before is-drop-after');
		if (!dragLayerPath) { return; }
		var targetPath = $t.attr('data-select');
		if (!targetPath || targetPath === dragLayerPath) { return; }
		var a = dragLayerPath.split('.').map(Number);
		var b = targetPath.split('.').map(Number);
		if (a.length !== b.length || a.slice(0, -1).join('.') !== b.slice(0, -1).join('.')) { return; }
		e.preventDefault();
		var arr = getParentArray(a);
		if (!arr) { return; }
		var fromIdx = a[a.length - 1];
		var toIdx = b[b.length - 1];
		var item = arr.splice(fromIdx, 1)[0];
		if (fromIdx < toIdx) { toIdx -= 1; }
		var insertIdx = before ? toIdx : toIdx + 1;
		arr.splice(insertIdx, 0, item);
		dragLayerPath = null;
		renderTree();
		schedulePreview();
	});

	$('#ft-pe-insp-del').on('click', function () {
		if (!selectedPath) { return; }
		var p = selectedPath.split('.').map(Number);
		var arr = getParentArray(p);
		if (arr) { arr.splice(p[p.length - 1], 1); }
		showTreeView();
		schedulePreview();
	});

	$(document).on('click', '#frogco-page-studio [data-open-modal]', function (e) {
		e.stopPropagation();
		openModal($(this).attr('data-open-modal'), ($(this).attr('data-parent') || '').split('.').map(Number));
	});

	$(document).on('click', '#frogco-page-studio [data-add-col]', function (e) {
		e.stopPropagation();
		var p = $(this).attr('data-add-col').split('.').map(Number);
		var row = getNodeByPath(p);
		if (!row) { return; }
		row.children = row.children || [];
		row.children.push(makeCol(6));
		expanded[pathKey(p)] = true;
		renderTree();
		schedulePreview();
	});

	$list.on('click', '[data-toggle]', function (e) {
		e.stopPropagation();
		var k = $(this).attr('data-toggle');
		expanded[k] = !expanded[k];
		renderTree();
	});

	$list.on('click', '[data-select]', function () {
		showInspector($(this).attr('data-select'));
	});

	$inspBody.on('input change', '[data-prop]', function () {
		if (!selectedPath) { return; }
		var node = getNodeByPath(selectedPath.split('.').map(Number));
		if (!node) { return; }
		node.data = node.data || {};
		node.data[$(this).attr('data-prop')] = $(this).val();
		$inspTitle.text(getNodeLabel(node));
		schedulePreview();
	});

	$list.on('click', '[data-move]', function (e) {
		e.stopPropagation();
		var dir = $(this).attr('data-move');
		var p = $(this).attr('data-target').split('.').map(Number);
		var arr = getParentArray(p);
		var idx = p[p.length - 1];
		if (!arr) { return; }
		var target = dir === 'up' ? idx - 1 : idx + 1;
		if (target < 0 || target >= arr.length) { return; }
		var tmp = arr[target];
		arr[target] = arr[idx];
		arr[idx] = tmp;
		renderTree();
		schedulePreview();
	});

	$list.on('click', '[data-del]', function (e) {
		e.stopPropagation();
		var p = $(this).attr('data-del').split('.').map(Number);
		var arr = getParentArray(p);
		if (!arr) { return; }
		arr.splice(p[p.length - 1], 1);
		renderTree();
		schedulePreview();
	});

	$modal.on('click', '[data-pe-close-modal]', closeModal);
	$(document).on('keydown', function (e) {
		if (e.key === 'Escape' && !$modal.prop('hidden')) { closeModal(); }
	});
	$modalSearch.on('input', function () {
		var q = $(this).val().trim().toLowerCase();
		$modalGrid.find('.ft-pe-modal-item').each(function () {
			$(this).prop('hidden', q !== '' && $(this).attr('data-search').indexOf(q) === -1);
		});
	});

	$modal.on('click', '[data-pick]', function () {
		if (!modalCtx) { return; }
		var pick = $(this).attr('data-pick');
		var kind = modalCtx.kind;
		var p = modalCtx.path;

		if (kind === 'section') {
			var sec;
			if (pick === 'sec_hero') {
				sec = makeSection('Hero', [12], { bg: '#f3f4f6', padding_y: 56 });
				sec.children[0].children[0].data.align = 'center';
				sec.children[0].children[0].children = [
					{ type: 'heading', data: { text: 'Tiêu đề Hero', level: 'h2', align: 'center' } },
					{ type: 'text', data: { content: 'Mô tả ngắn gọn về sản phẩm hoặc dịch vụ của bạn.' } },
					{ type: 'button', data: { label: 'Khám phá ngay', url: '#contact', align: 'center' } }
				];
			} else if (pick === 'sec_2') {
				sec = makeSection('Section 2 cột', [6, 6]);
			} else if (pick === 'sec_3') {
				sec = makeSection('Section 3 cột', [4, 4, 4]);
			} else {
				sec = makeSection('Section', [12]);
			}
			tree.push(sec);
			var sIdx = tree.length - 1;
			expanded[sIdx] = true;
			expanded[sIdx + '.0'] = true;
			closeModal();
			showTreeView();
		} else if (kind === 'row') {
			var parentSec = getNodeByPath(p);
			if (parentSec) {
				var map = { row_12: [12], row_66: [6, 6], row_444: [4, 4, 4], row_3333: [3, 3, 3, 3], row_48: [4, 8] };
				parentSec.children.push(makeRow(map[pick] || [12]));
				expanded[pathKey(p)] = true;
				expanded[pathKey(p.concat([parentSec.children.length - 1]))] = true;
			}
			closeModal();
			showTreeView();
		} else if (kind === 'el') {
			var col = getNodeByPath(p);
			if (col) {
				col.children = col.children || [];
				col.children.push(makeElement(pick));
				var newPath = pathKey(p.concat([col.children.length - 1]));
				expanded[pathKey(p)] = true;
				closeModal();
				showInspector(newPath);
			}
		}

		schedulePreview();
	});

	// Switch Layers <-> HTML.
	$('[data-pe-mode]').on('click', function () {
		var next = $(this).attr('data-pe-mode');
		if (next === editMode) { return; }
		if (next === 'html') {
			htmlBaseline = compileTree(tree, false);
			$rawHtml.val(htmlBaseline);
		} else if ($rawHtml.val() !== htmlBaseline) {
			var html = $rawHtml.val();
			tree = [];
			if (html.trim()) {
				var section = makeSection('HTML', [12], { padding_y: 0 });
				section.children[0].data.gap = 0;
				section.children[0].children[0].children.push({ type: 'html', data: { content: html } });
				tree.push(section);
			}
			expanded = { '0': true, '0.0': true, '0.0.0': true };
			showTreeView();
		}
		editMode = next;
		$('[data-pe-mode]').removeClass('is-active');
		$(this).addClass('is-active');
		$('.ft-pe-pane').removeClass('is-active');
		$('#ft-pe-pane-' + next).addClass('is-active');
		schedulePreview();
	});

	$rawHtml.on('input', schedulePreview);

	$('.ft-device-btn').on('click', function () {
		var device = $(this).attr('data-device');
		$('.ft-device-btn').removeClass('is-active');
		$(this).addClass('is-active');
		$('.ft-studio__canvas').attr('data-device', device);
	});

	$('#ft-pe-save').on('click', function () {
		var $btn = $(this).prop('disabled', true);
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
				blocks: JSON.stringify(tree),
				raw_html: $rawHtml.val()
			}
		})
			.done(function (res) {
				if (res && res.success) {
					if (res.data && Array.isArray(res.data.blocks)) { tree = res.data.blocks; }
					if (res.data && typeof res.data.raw_html === 'string') {
						htmlBaseline = res.data.raw_html;
						$rawHtml.val(htmlBaseline);
					}
					if (res.data && res.data.previewUrl) { cfg.previewUrl = res.data.previewUrl; }
					if (res.data && res.data.status) { $('#ft-pe-status').val(res.data.status); }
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
			.always(function () { $btn.prop('disabled', false); });
	});

	// Page Templates Library Modal ("Import mẫu").
	var templates = Array.isArray(cfg.templates) ? cfg.templates : [];
	var $tplModal = $('#ft-pe-template-modal');
	var $tplSearch = $('#ft-pe-tpl-search');
	var $tplMode = $('#ft-pe-tpl-import-mode');

	function openTplModal() {
		$tplSearch.val('');
		$('.ft-pe-tpl-card').prop('hidden', false);
		$tplMode.val(tree.length ? 'replace' : 'replace');
		$tplModal.prop('hidden', false);
		setTimeout(function () { $tplSearch.trigger('focus'); }, 25);
	}

	function closeTplModal() {
		$tplModal.prop('hidden', true);
	}

	$('#ft-pe-open-tpl-modal').on('click', openTplModal);
	$tplModal.on('click', '[data-pe-close-tpl]', closeTplModal);
	$(document).on('keydown', function (e) {
		if (e.key === 'Escape' && !$tplModal.prop('hidden')) { closeTplModal(); }
	});

	$tplSearch.on('input', function () {
		var q = $(this).val().trim().toLowerCase();
		$('.ft-pe-tpl-card').each(function () {
			$(this).prop('hidden', q !== '' && $(this).attr('data-tpl-search').indexOf(q) === -1);
		});
	});

	$tplModal.on('click', '[data-import-tpl]', function () {
		var id = $(this).attr('data-import-tpl');
		var found = null;
		for (var i = 0; i < templates.length; i++) {
			if (templates[i].id === id) { found = templates[i]; break; }
		}
		if (!found || !Array.isArray(found.tree)) { return; }

		var cloned = JSON.parse(JSON.stringify(found.tree));
		var mode = $tplMode.val();
		if (mode === 'append' && tree.length) {
			var startIdx = tree.length;
			tree = tree.concat(cloned);
			expanded[String(startIdx)] = true;
		} else {
			tree = cloned;
			expanded = {};
			if (tree.length) {
				expanded['0'] = true;
				if (tree[0].children && tree[0].children.length) { expanded['0.0'] = true; }
			}
		}

		editMode = 'blocks';
		$('[data-pe-mode]').removeClass('is-active');
		$('[data-pe-mode="blocks"]').addClass('is-active');
		$('.ft-pe-pane').removeClass('is-active');
		$('#ft-pe-pane-blocks').addClass('is-active');

		closeTplModal();
		showTreeView();
		schedulePreview();
		notify('Đã import mẫu "' + found.name + '". Nhấn "Lưu nội dung" để áp dụng.', 'success');
	});

	if (tree.length) {
		expanded['0'] = true;
		if (tree[0].children && tree[0].children.length) {
			expanded['0.0'] = true;
		}
	}
	renderTree();
})(jQuery);
