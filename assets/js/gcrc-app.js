(function () {
	'use strict';

	var DIAMOND_SG = 3.52;

	function getConfig() {
		return window.gcrcData || {
			ringSizes: [],
			ringSystems: {},
			i18n: {
				diameterLabel: 'Diameter (mm)',
				lengthLabel: 'Length (mm)',
				widthSyncedHint: 'Synced to diameter',
				widthNormalHint: 'Measured width',
				mmUnit: 'mm'
			}
		};
	}

	function parsePositiveFloat(value) {
		var num = parseFloat(value);
		if (isNaN(num) || num < 0) {
			return 0;
		}
		return num;
	}

	function initCalculator(root) {
		if (!root || root.dataset.gcrcInitialized === '1') {
			return;
		}
		root.dataset.gcrcInitialized = '1';

		var config = getConfig();
		var i18n = config.i18n || {};

		/* Tabs */
		var tabButtons = root.querySelectorAll('[data-gcrc-tab]');
		var tabPanels = root.querySelectorAll('[data-gcrc-panel]');

		function activateTab(targetKey) {
			tabButtons.forEach(function (btn) {
				var isMatch = btn.getAttribute('data-gcrc-tab') === targetKey;
				btn.classList.toggle('is-active', isMatch);
				btn.setAttribute('aria-selected', isMatch ? 'true' : 'false');
			});

			tabPanels.forEach(function (panel) {
				var isMatch = panel.getAttribute('data-gcrc-panel') === targetKey;
				panel.classList.toggle('is-active', isMatch);
				if (isMatch) {
					panel.removeAttribute('hidden');
				} else {
					panel.setAttribute('hidden', 'hidden');
				}
			});
		}

		tabButtons.forEach(function (btn, index) {
			btn.addEventListener('click', function () {
				activateTab(btn.getAttribute('data-gcrc-tab'));
			});

			btn.addEventListener('keydown', function (event) {
				if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') {
					return;
				}
				event.preventDefault();
				var nextIndex = event.key === 'ArrowRight'
					? (index + 1) % tabButtons.length
					: (index - 1 + tabButtons.length) % tabButtons.length;
				var nextBtn = tabButtons[nextIndex];
				if (nextBtn) {
					nextBtn.focus();
					activateTab(nextBtn.getAttribute('data-gcrc-tab'));
				}
			});
		});

		/* Tab 1: Carat Weight Estimator */
		var gemstoneSelect = root.querySelector('[data-gcrc-gemstone]');
		var shapeSelect = root.querySelector('[data-gcrc-shape]');
		var lengthInput = root.querySelector('[data-gcrc-length]');
		var lengthLabel = root.querySelector('[data-gcrc-length-label]');
		var widthInput = root.querySelector('[data-gcrc-width]');
		var widthHint = root.querySelector('[data-gcrc-width-hint]');
		var depthInput = root.querySelector('[data-gcrc-depth]');
		var bulgeInput = root.querySelector('[data-gcrc-bulge]');
		var bulgeOutput = root.querySelector('[data-gcrc-bulge-value]');
		var caratOutput = root.querySelector('[data-gcrc-carat-output]');
		var gramOutput = root.querySelector('[data-gcrc-gram-output]');

		function isRoundSelected() {
			if (!shapeSelect || shapeSelect.selectedIndex < 0) {
				return false;
			}
			var option = shapeSelect.options[shapeSelect.selectedIndex];
			return option && option.getAttribute('data-round') === '1';
		}

		function syncShapeUI() {
			if (!lengthInput || !widthInput) {
				return;
			}
			var round = isRoundSelected();

			if (lengthLabel) {
				lengthLabel.textContent = round
					? (i18n.diameterLabel || 'Diameter (mm)')
					: (i18n.lengthLabel || 'Length (mm)');
			}

			if (round) {
				widthInput.value = lengthInput.value;
				widthInput.setAttribute('readonly', 'readonly');
				widthInput.classList.add('is-synced');
				if (widthHint) {
					widthHint.textContent = i18n.widthSyncedHint || 'Synced to diameter';
				}
			} else {
				widthInput.removeAttribute('readonly');
				widthInput.classList.remove('is-synced');
				if (widthHint) {
					widthHint.textContent = i18n.widthNormalHint || 'Measured width';
				}
			}
		}

		function updateCaratCalculation() {
			if (!gemstoneSelect || !shapeSelect || !lengthInput || !widthInput || !depthInput || !bulgeInput) {
				return;
			}

			if (isRoundSelected()) {
				widthInput.value = lengthInput.value;
			}

			var gemOption = gemstoneSelect.options[gemstoneSelect.selectedIndex];
			var shapeOption = shapeSelect.options[shapeSelect.selectedIndex];

			var sg = gemOption ? parsePositiveFloat(gemOption.getAttribute('data-sg')) : DIAMOND_SG;
			var shapeFactor = shapeOption ? parsePositiveFloat(shapeOption.getAttribute('data-factor')) : 0.0061;
			var length = parsePositiveFloat(lengthInput.value);
			var width = parsePositiveFloat(widthInput.value);
			var depth = parsePositiveFloat(depthInput.value);
			var bulgePercent = parsePositiveFloat(bulgeInput.value);

			if (bulgeOutput) {
				bulgeOutput.textContent = '+' + bulgePercent + '%';
			}

			var baseCarat = length * width * depth * shapeFactor * (sg / DIAMOND_SG);
			var estimatedCarat = baseCarat * (1 + bulgePercent / 100);
			var grams = estimatedCarat * 0.2;

			if (caratOutput) {
				caratOutput.textContent = estimatedCarat.toFixed(2);
			}
			if (gramOutput) {
				gramOutput.textContent = grams.toFixed(3);
			}
		}

		if (gemstoneSelect) {
			gemstoneSelect.addEventListener('change', updateCaratCalculation);
		}
		if (shapeSelect) {
			shapeSelect.addEventListener('change', function () {
				syncShapeUI();
				updateCaratCalculation();
			});
		}
		if (lengthInput) {
			lengthInput.addEventListener('input', updateCaratCalculation);
		}
		if (widthInput) {
			widthInput.addEventListener('input', updateCaratCalculation);
		}
		if (depthInput) {
			depthInput.addEventListener('input', updateCaratCalculation);
		}
		if (bulgeInput) {
			bulgeInput.addEventListener('input', updateCaratCalculation);
		}

		syncShapeUI();
		updateCaratCalculation();

		/* Tab 2: Ring Size Converter */
		var systemSelect = root.querySelector('[data-gcrc-ring-system]');
		var sizeSelect = root.querySelector('[data-gcrc-ring-size]');
		var ringCards = root.querySelectorAll('[data-gcrc-ring-card]');
		var ringOutFields = {
			us: root.querySelector('[data-gcrc-ring-out="us"]'),
			uk: root.querySelector('[data-gcrc-ring-out="uk"]'),
			eu: root.querySelector('[data-gcrc-ring-out="eu"]'),
			jp: root.querySelector('[data-gcrc-ring-out="jp"]'),
			in: root.querySelector('[data-gcrc-ring-out="in"]'),
			diameter: root.querySelector('[data-gcrc-ring-out="diameter"]'),
			circumference: root.querySelector('[data-gcrc-ring-out="circumference"]')
		};

		function populateSizeOptions(selectedSystem, preserveIndex) {
			if (!sizeSelect || !config.ringSizes || !config.ringSizes.length) {
				return;
			}

			var sysMeta = (config.ringSystems && config.ringSystems[selectedSystem]) || {
				field: 'us',
				suffix: ''
			};
			var fieldName = sysMeta.field || 'us';
			var suffix = sysMeta.suffix || '';
			var currentIndex = typeof preserveIndex === 'number' ? preserveIndex : parseInt(sizeSelect.value, 10);

			if (isNaN(currentIndex) || currentIndex < 0 || currentIndex >= config.ringSizes.length) {
				currentIndex = 0;
			}

			sizeSelect.innerHTML = '';
			config.ringSizes.forEach(function (row, idx) {
				var option = document.createElement('option');
				option.value = String(idx);
				option.textContent = (row[fieldName] || '') + suffix;
				if (idx === currentIndex) {
					option.selected = true;
				}
				sizeSelect.appendChild(option);
			});
		}

		function updateRingOutput() {
			if (!sizeSelect || !config.ringSizes || !config.ringSizes.length) {
				return;
			}

			var idx = parseInt(sizeSelect.value, 10);
			var row = config.ringSizes[idx] || config.ringSizes[0];
			var mmUnit = i18n.mmUnit || 'mm';

			if (!row) {
				return;
			}

			if (ringOutFields.us) {
				ringOutFields.us.textContent = row.us || '';
			}
			if (ringOutFields.uk) {
				ringOutFields.uk.textContent = row.uk || '';
			}
			if (ringOutFields.eu) {
				ringOutFields.eu.textContent = row.eu || '';
			}
			if (ringOutFields.jp) {
				ringOutFields.jp.textContent = row.jp || '';
			}
			if (ringOutFields.in) {
				ringOutFields.in.textContent = row.in || '';
			}
			if (ringOutFields.diameter) {
				ringOutFields.diameter.textContent = row.diameter ? row.diameter + ' ' + mmUnit : '';
			}
			if (ringOutFields.circumference) {
				ringOutFields.circumference.textContent = row.circumference ? row.circumference + ' ' + mmUnit : '';
			}

			var activeSystem = systemSelect ? systemSelect.value : 'us';
			ringCards.forEach(function (card) {
				var isMatch = card.getAttribute('data-gcrc-ring-card') === activeSystem;
				card.classList.toggle('is-highlighted', isMatch);
			});
		}

		if (systemSelect && sizeSelect) {
			systemSelect.addEventListener('change', function () {
				var prevIdx = parseInt(sizeSelect.value, 10);
				populateSizeOptions(systemSelect.value, isNaN(prevIdx) ? 0 : prevIdx);
				updateRingOutput();
			});

			sizeSelect.addEventListener('change', updateRingOutput);
			updateRingOutput();
		}
	}

	function initAll() {
		var instances = document.querySelectorAll('.gcrc-app');
		instances.forEach(initCalculator);
	}

	window.gcrcInitAll = initAll;

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initAll);
	} else {
		initAll();
	}

	/* Re-initialize when Gutenberg ServerSideRender updates DOM inside the editor */
	if (typeof MutationObserver === 'function' && document.body && document.body.classList.contains('wp-admin')) {
		var observer = new MutationObserver(function () {
			initAll();
		});
		observer.observe(document.body, { childList: true, subtree: true });
	}
})();
