/**
 * SafloLabs Variation Swatches Lite - Admin Term Meta Script
 */
(function ($) {
	'use strict';

	var COLOR_MAP = (window.saflovsl_admin_vars && window.saflovsl_admin_vars.colorDictionary) ? window.saflovsl_admin_vars.colorDictionary : {};

	function guessHex(name) {
		if (!name || typeof name !== 'string') return '';
		var clean = name.trim().toLowerCase().replace(/[-_/]+/g, ' ').replace(/\s+/g, ' ');
		if (COLOR_MAP[clean]) return COLOR_MAP[clean];
		var words = clean.split(' ');
		for (var i = words.length - 1; i >= 0; i--) {
			if (COLOR_MAP[words[i]]) return COLOR_MAP[words[i]];
		}
		return '';
	}

	function initColorPickers() {
		var $inputs = $('.saflovsl-color-picker');
		if (!$inputs.length || typeof $.fn.wpColorPicker !== 'function') return;

		var isAutoFilling = false;

		$inputs.each(function () {
			var $input = $(this);
			if ($input.data('saflovslPicker')) return;
			$input.data('saflovslPicker', true);
			$input.wpColorPicker({
				change: function (event, ui) {
					$input.val(ui.color.toString());
					if (!isAutoFilling) {
						$input.data('saflovslUserEdited', true);
					}
				},
				clear: function () {
					$input.val('');
					if (!isAutoFilling) {
						$input.data('saflovslUserEdited', true);
					}
				}
			});
		});

		var $tagName = $('#tag-name');
		var $color = $('#saflovsl_color');
		if ($tagName.length && $color.length) {
			$tagName.on('blur input', function () {
				if ($color.data('saflovslUserEdited')) return;
				var hex = guessHex($tagName.val());
				if (hex) {
					isAutoFilling = true;
					try {
						if ($color.data('wpWpColorPicker')) {
							$color.wpColorPicker('color', hex);
						} else {
							$color.val(hex);
						}
					} finally {
						isAutoFilling = false;
					}
				}
			});
		}
	}

	function initMediaUploader() {
		$(document.body).on('click', '.saflovsl-upload-image', function (e) {
			e.preventDefault();
			if (typeof wp === 'undefined' || !wp.media) return;

			var $field = $(this).closest('.saflovsl-image-field');
			var frame = $field.data('saflovslFrame');
			if (frame) {
				frame.open();
				return;
			}

			frame = wp.media({
				title: (window.saflovsl_admin_vars && window.saflovsl_admin_vars.chooseImage) || 'Choose swatch image',
				library: { type: 'image' },
				button: { text: (window.saflovsl_admin_vars && window.saflovsl_admin_vars.useImage) || 'Use image' },
				multiple: false
			});

			frame.on('select', function () {
				var sel = frame.state().get('selection').first();
				if (!sel) return;
				var att = sel.toJSON();
				var url = (att.sizes && att.sizes.thumbnail && att.sizes.thumbnail.url) || att.url || '';
				$field.find('.saflovsl-image-id').val(parseInt(att.id, 10) || '');
				var $preview = $field.find('.saflovsl-image-preview').empty();
				if (url) {
					$preview.addClass('has-image').append($('<img>', { src: url, alt: att.alt || '' }));
				}
				$field.find('.saflovsl-remove-image').removeAttr('hidden');
			});

			$field.data('saflovslFrame', frame);
			frame.open();
		});

		$(document.body).on('click', '.saflovsl-remove-image', function (e) {
			e.preventDefault();
			var $field = $(this).closest('.saflovsl-image-field');
			$field.find('.saflovsl-image-id').val('');
			$field.find('.saflovsl-image-preview').removeClass('has-image').empty();
			$(this).attr('hidden', 'hidden');
		});
	}

	function initAjaxReset() {
		$(document).ajaxComplete(function (event, xhr, settings) {
			if (settings && typeof settings.data === 'string' && settings.data.indexOf('action=add-tag') !== -1) {
				var $form = $('#addtag');
				if ($form.length) {
					$form.find('.saflovsl-color-picker').each(function () {
						var $p = $(this);
						var $clearBtn = $p.closest('.wp-picker-container').find('.wp-picker-clear');
						if ($clearBtn.length) {
							$clearBtn.trigger('click');
						} else if ($p.data('wpWpColorPicker')) {
							$p.wpColorPicker('color', '');
						} else {
							$p.val('');
						}
						$p.removeData('saflovslUserEdited');
					});
					$form.find('.saflovsl-image-id').val('');
					$form.find('.saflovsl-image-preview').removeClass('has-image').empty();
					$form.find('.saflovsl-remove-image').attr('hidden', 'hidden');
				}
			}
		});
	}

	$(function () {
		initColorPickers();
		initMediaUploader();
		initAjaxReset();
	});
})(jQuery);