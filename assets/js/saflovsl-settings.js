/**
 * SafloLabs Variation Swatches Lite - Live Storefront Preview Script
 */
(function ($) {
	'use strict';

	$(function () {
		var $preview = $('#saflovsl-live-preview');
		if (!$preview.length) {
			return;
		}

		function syncPreview() {
			var shape = $('#saflovsl_swatch_shape').val() || 'circle';
			var size = $('#saflovsl_swatch_size').val() || 'medium';
			var oos = $('#saflovsl_oos_behavior').val() || 'crossed';
			var tooltip = $('#saflovsl_tooltip').is(':checked');
			var showLabel = $('#saflovsl_show_selected_label').is(':checked');

			$preview.find('.saflovsl-preview-selected').toggle(showLabel);
			$preview.find('.saflovsl-swatches').each(function () {
				var $group = $(this);
				var typeClass = $group.hasClass('saflovsl-swatches--color') ? 'saflovsl-swatches--color' : 'saflovsl-swatches--label';
				var classes = [
					'saflovsl-swatches',
					'saflovsl-shape-' + shape,
					'saflovsl-size-' + size,
					'saflovsl-border-thin',
					'saflovsl-selected-ring',
					'saflovsl-oos-' + oos,
					typeClass
				];
				if (tooltip) {
					classes.push('saflovsl-tooltips-on');
				}
				$group.attr('class', classes.join(' '));
			});
		}

		$(document).on(
			'change.saflovslPreview',
			'#saflovsl_swatch_shape, #saflovsl_swatch_size, #saflovsl_oos_behavior, #saflovsl_tooltip, #saflovsl_show_selected_label',
			syncPreview
		);
		syncPreview();

		$preview.on('click', '.saflovsl-swatch', function (e) {
			e.preventDefault();
			var $btn = $(this);
			if ($btn.hasClass('is-disabled')) {
				return;
			}
			var $group = $btn.closest('.saflovsl-swatches');
			var canDeselect = $('#saflovsl_enable_deselection').is(':checked');

			if ($btn.hasClass('is-selected') && canDeselect) {
				$btn.removeClass('is-selected').attr('aria-checked', 'false');
				$btn.closest('.saflovsl-preview-group').find('.saflovsl-preview-selected').text('None');
				return;
			}

			$group.find('.saflovsl-swatch').removeClass('is-selected').attr('aria-checked', 'false');
			$btn.addClass('is-selected').attr('aria-checked', 'true');
			$btn.closest('.saflovsl-preview-group').find('.saflovsl-preview-selected').text($btn.attr('data-tooltip') || $btn.text().trim());

			var color = $btn.attr('data-preview-color');
			if (color) {
				$('#saflovsl-preview-shirt').attr('fill', color);
			}
		});

		$('#saflovsl-preview-toggle-oos').on('click', function () {
			var $c2 = $preview.find('.saflovsl-swatches--color .saflovsl-swatch').eq(1);
			var $s3 = $preview.find('.saflovsl-swatches--label .saflovsl-swatch').eq(2);
			var turnOn = !$c2.hasClass('is-disabled');

			[$c2, $s3].forEach(function ($target) {
				$target.toggleClass('is-disabled', turnOn).attr('aria-disabled', turnOn ? 'true' : 'false');
				if (turnOn && $target.hasClass('is-selected')) {
					$target.removeClass('is-selected').attr('aria-checked', 'false');
					var $group = $target.closest('.saflovsl-swatches');
					var $fallback = $group.find('.saflovsl-swatch:not(.is-disabled)').first();
					if ($fallback.length) {
						$fallback.addClass('is-selected').attr('aria-checked', 'true');
						$group.closest('.saflovsl-preview-group').find('.saflovsl-preview-selected').text($fallback.attr('data-tooltip') || $fallback.text().trim());
						var fbColor = $fallback.attr('data-preview-color');
						if (fbColor) {
							$('#saflovsl-preview-shirt').attr('fill', fbColor);
						}
					} else {
						$group.closest('.saflovsl-preview-group').find('.saflovsl-preview-selected').text('None');
					}
				}
			});

			var $badge = $('#saflovsl-preview-badge');
			if (turnOn) {
				$badge.text('Low Stock').css({ background: '#fee2e2', color: '#b91c1c' });
			} else {
				$badge.text('In Stock').css({ background: '#dcfce7', color: '#15803d' });
			}
		});
	});
})(jQuery);