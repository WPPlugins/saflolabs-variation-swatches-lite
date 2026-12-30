/**
 * SafloLabs Variation Swatches Lite - Storefront Logic
 */
(function ($) {
	'use strict';

	var KEY = { LEFT: 37, UP: 38, RIGHT: 39, DOWN: 40, ENTER: 13, SPACE: 32, ESC: 27 };

	function escapeSelector(str) {
		if (window.CSS && typeof window.CSS.escape === 'function') {
			return window.CSS.escape(str);
		}
		return String(str).replace(/([ !"#$%&'()*+,.\/:;<=>?@[\\\]^`{|}~])/g, '\\$1');
	}

	function getSetting(key, fallback) {
		if (window.saflovsl_front_vars && typeof window.saflovsl_front_vars[key] !== 'undefined') {
			return window.saflovsl_front_vars[key];
		}
		return fallback;
	}

	function canDeselect() {
		return getSetting('enableDeselection', 'yes') !== 'no';
	}

	function showSelectedLabel() {
		return getSetting('showSelectedLabel', 'yes') !== 'no';
	}

	function updateLabelText($group, text) {
		var $attr = $group.closest('.saflovsl-attribute');
		var $select = $attr.find('select').first();
		var selectId = $select.attr('id');
		var $nativeLabel = $();

		if (selectId) {
			$nativeLabel = $attr.closest('tr, .variations, form').find('label[for="' + escapeSelector(selectId) + '"]').first();
			if (!$nativeLabel.length) {
				$nativeLabel = $('label[for="' + escapeSelector(selectId) + '"]').first();
			}
		}
		if (!$nativeLabel.length) {
			$nativeLabel = $attr.closest('tr').find('th.label label, .label label').first();
		}
		if (!$nativeLabel.length) {
			return;
		}

		var $indicator = $nativeLabel.find('.saflovsl-label-value');
		if (!showSelectedLabel()) {
			$indicator.remove();
			return;
		}
		if (!$indicator.length) {
			$indicator = $('<span class="saflovsl-label-value"></span>');
			$nativeLabel.append($indicator);
		}
		$indicator.text(text ? ': ' + text : '');
	}

	function setSelected($group, value) {
		var $items = $group.find('.saflovsl-swatch');
		var selectedLabel = '';
		var targetVal = value === null || typeof value === 'undefined' ? '' : String(value);

		$items.each(function () {
			var $swatch = $(this);
			var swatchVal = String($swatch.attr('data-value') || '');
			var on = targetVal !== '' && (swatchVal === targetVal || swatchVal.toLowerCase() === targetVal.toLowerCase());
			$swatch
				.toggleClass('is-selected', on)
				.attr('aria-checked', on ? 'true' : 'false')
				.attr('tabindex', on ? '0' : '-1');

			if (on) {
				selectedLabel = $swatch.attr('data-tooltip') || $swatch.attr('aria-label') || '';
			}
		});

		if (!$items.filter('.is-selected').length) {
			$items.filter(':not(.is-disabled):first').attr('tabindex', '0');
			if (!$items.filter('[tabindex="0"]').length) {
				$items.first().attr('tabindex', '0');
			}
		}

		updateLabelText($group, selectedLabel);
	}

	function evaluateStock($form, currentAttrName, candidateValue) {
		var variations = $form.data('product_variations');
		if (!Array.isArray(variations) || !variations.length) {
			return { comboInStock: true };
		}

		var currentSelections = {};
		$form.find('.saflovsl-attribute select, .variations select').each(function () {
			var $sel = $(this);
			var attrName = $sel.attr('data-attribute_name') || $sel.attr('name') || '';
			var val = $sel.val();
			if (attrName && val && attrName !== currentAttrName) {
				currentSelections[attrName] = String(val);
			}
		});

		var candLower = String(candidateValue).toLowerCase();
		var comboInStock = false;

		for (var i = 0; i < variations.length; i++) {
			var v = variations[i];
			if (!v || !v.attributes) {
				continue;
			}

			var vAttrVal = v.attributes[currentAttrName];
			if (typeof vAttrVal !== 'undefined' && vAttrVal !== '' && String(vAttrVal).toLowerCase() !== candLower) {
				continue;
			}

			var compatible = true;
			for (var otherKey in currentSelections) {
				if (Object.prototype.hasOwnProperty.call(currentSelections, otherKey)) {
					var expected = currentSelections[otherKey].toLowerCase();
					var actual = v.attributes[otherKey];
					if (typeof actual !== 'undefined' && actual !== '' && String(actual).toLowerCase() !== expected) {
						compatible = false;
						break;
					}
				}
			}

			if (compatible && v.variation_is_active !== false && v.is_in_stock !== false && v.is_purchasable !== false) {
				comboInStock = true;
				break;
			}
		}

		return { comboInStock: comboInStock };
	}

	function syncAvailability($form) {
		$form.find('.saflovsl-attribute').each(function () {
			var $wrap = $(this);
			var $select = $wrap.find('select').first();
			var $group = $wrap.find('.saflovsl-swatches');
			var attrName = $select.attr('data-attribute_name') || $select.attr('name') || ('attribute_' + ($group.attr('data-attribute') || ''));

			$group.find('.saflovsl-swatch').each(function () {
				var $swatch = $(this);
				var val = String($swatch.attr('data-value') || '');
				var state = evaluateStock($form, attrName, val);
				$swatch.toggleClass('is-disabled', !state.comboInStock);
				$swatch.attr('aria-disabled', !state.comboInStock ? 'true' : 'false');
			});
		});
	}

	function setSelectValue($select, value) {
		if (!value) {
			$select.val('');
			return true;
		}
		var target = String(value);
		var targetLower = target.toLowerCase();
		var matched = null;

		$select.find('option').each(function () {
			var optVal = String($(this).val() || '');
			if (optVal !== '' && (optVal === target || optVal.toLowerCase() === targetLower)) {
				matched = optVal;
				return false;
			}
		});

		if (matched !== null) {
			$select.val(matched);
			return true;
		}
		return false;
	}

	function chooseSwatch($form, $group, $swatch) {
		if ($swatch.hasClass('is-disabled')) {
			return;
		}

		var $select = $group.closest('.saflovsl-attribute').find('select').first();
		if ($swatch.hasClass('is-selected') && canDeselect()) {
			$select.val('').trigger('change');
			setSelected($group, '');
			return;
		}

		var value = String($swatch.attr('data-value') || '');
		if (setSelectValue($select, value)) {
			$select.trigger('change');
			$form.trigger('check_variations');
			setSelected($group, value);
		}
	}

	function selectByOffset($group, $current, offset) {
		var $enabled = $group.find('.saflovsl-swatch:not(.is-disabled)');
		if (!$enabled.length) {
			return;
		}
		var idx = $enabled.index($current);
		if (idx < 0) {
			idx = 0;
		}
		var next = ($enabled.length + idx + offset) % $enabled.length;
		$enabled.eq(next).trigger('focus');
	}

	function syncGroupSelection($group) {
		var $select = $group.closest('.saflovsl-attribute').find('select').first();
		var val = $select.val();
		if ((!val || val === '') && !$group.data('saflovslDefSynced')) {
			var $phpDef = $group.find('.saflovsl-swatch.is-selected').first();
			if ($phpDef.length) {
				var defVal = $phpDef.attr('data-value');
				setSelectValue($select, defVal);
				val = $select.val() || defVal;
			}
		}
		$group.data('saflovslDefSynced', true);
		setSelected($group, val);
	}

	function enhanceForm($form) {
		if ($form.data('saflovslBound')) {
			syncAvailability($form);
			$form.find('.saflovsl-swatches').each(function () {
				syncGroupSelection($(this));
			});
			return;
		}
		$form.data('saflovslBound', true);

		$form.find('.saflovsl-swatches').each(function () {
			var $group = $(this);
			var $select = $group.closest('.saflovsl-attribute').find('select').first();

			$select.attr('aria-hidden', 'true').addClass('saflovsl-native-select');
			syncGroupSelection($group);

			$group.off('.saflovsl');

			$group.on('click.saflovsl', '.saflovsl-swatch', function (e) {
				e.preventDefault();
				chooseSwatch($form, $group, $(this));
			});

			$group.on('keydown.saflovsl', '.saflovsl-swatch', function (e) {
				var $swatch = $(this);
				if (e.which === KEY.ENTER || e.which === KEY.SPACE) {
					e.preventDefault();
					chooseSwatch($form, $group, $swatch);
				} else if (e.which === KEY.ESC && canDeselect()) {
					e.preventDefault();
					$select.val('').trigger('change');
					setSelected($group, '');
				} else if (e.which === KEY.LEFT || e.which === KEY.UP) {
					e.preventDefault();
					selectByOffset($group, $swatch, -1);
				} else if (e.which === KEY.RIGHT || e.which === KEY.DOWN) {
					e.preventDefault();
					selectByOffset($group, $swatch, 1);
				}
			});

			$select.off('change.saflovsl').on('change.saflovsl', function () {
				setSelected($group, $select.val());
			});
		});

		if ($form.find('.saflovsl-swatch.is-selected').length) {
			window.setTimeout(function () {
				$form.trigger('check_variations');
			}, 20);
		}

		$form.off('.saflovslForm').on(
			'woocommerce_update_variation_values.saflovslForm check_variations.saflovslForm reset_data.saflovslForm hide_variation.saflovslForm show_variation.saflovslForm found_variation.saflovslForm',
			function () {
				window.setTimeout(function () {
					syncAvailability($form);
					$form.find('.saflovsl-swatches').each(function () {
						var $g = $(this);
						setSelected($g, $g.closest('.saflovsl-attribute').find('select').first().val());
					});
				}, 15);
			}
		);

		syncAvailability($form);
	}

	$(function () {
		$('.variations_form').each(function () {
			enhanceForm($(this));
		});
		$(document).on('wc_variation_form', '.variations_form', function () {
			enhanceForm($(this));
		});
		$(document).on('qv_loader_stop woodmart-quick-view-displayed flatsome_quickview_open', function () {
			$('.variations_form').each(function () {
				enhanceForm($(this));
			});
		});
	});
})(jQuery);