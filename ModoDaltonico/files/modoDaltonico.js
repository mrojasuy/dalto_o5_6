/**
 * ModoDaltonico - Lógica del cliente (cumple CSP: sin inline, solo
 * addEventListener).
 *
 * La configuración llega desde PHP en <meta name="modo-daltonico-config">
 * y se expone como window.ModoDaltonicoConfig con las claves:
 *   initialActive (bool), contrastType (string), toggleUrl (string),
 *   csrfField (string), csrfToken (string), activeLabel (string),
 *   inactiveLabel (string), strings (objeto).
 *
 * Estado persistido en localStorage: md_active ('1'|'0'), md_mode.
 */
(function modoDaltonico(window, document) {
	'use strict';

	const STORAGE_ACTIVE = 'md_active';
	const STORAGE_MODE = 'md_mode';
	const MODES = ['protanopia', 'deuteranopia', 'tritanopia'];
	const SVG_NS = 'http://www.w3.org/2000/svg';

	/*
	 * Matrices de daltonización (RGB 3x3): M = I + S * (I - Sim).
	 * Desplazan la información que el usuario no percibe hacia canales que
	 * sí percibe. Cada fila suma 1 => los grises (texto/fondos) no cambian.
	 */
	const MATRICES = {
		protanopia: [
			[1, 0, 0],
			[-0.2549, 1.2549, 0],
			[0.3031, -0.5451, 1.242],
		],
		deuteranopia: [
			[1, 0, 0],
			[-0.4375, 1.4375, 0],
			[0.2625, -0.5625, 1.3],
		],
		tritanopia: [
			[1.05, -0.3825, 0.3325],
			[0, 1.2345, -0.2345],
			[0, 0, 1],
		],
	};

	const root = document.documentElement;
	const ui = {};
	const state = { active: false, mode: MODES[0] };
	let config = {};
	let requestQueue = Promise.resolve();

	/* ---------------------------------------------------------------------
	 * Almacenamiento seguro (fallback en memoria si localStorage falla)
	 * ------------------------------------------------------------------ */
	const memoryStore = {};
	const storage = {
		get(key) {
			try {
				return window.localStorage.getItem(key);
			} catch (e) {
				return Object.prototype.hasOwnProperty.call(memoryStore, key) ? memoryStore[key] : null;
			}
		},
		set(key, value) {
			try {
				window.localStorage.setItem(key, value);
			} catch (e) {
				memoryStore[key] = value;
			}
		},
	};

	function isValidMode(mode) {
		return MODES.indexOf(mode) !== -1;
	}

	function readConfig() {
		const meta = document.querySelector('meta[name="modo-daltonico-config"]');
		let parsed = {};
		if (meta) {
			try {
				parsed = JSON.parse(meta.getAttribute('content')) || {};
			} catch (e) {
				parsed = {};
			}
		}
		const defaults = {
			initialActive: false,
			contrastType: MODES[0],
			toggleUrl: '',
			csrfField: '',
			csrfToken: '',
			activeLabel: 'Color blind mode active',
			inactiveLabel: 'Color blind mode inactive',
			strings: {},
		};
		window.ModoDaltonicoConfig = Object.assign(defaults, window.ModoDaltonicoConfig || {}, parsed);
		return window.ModoDaltonicoConfig;
	}

	function text(key, fallback) {
		const value = config.strings && config.strings[key];
		return typeof value === 'string' && value !== '' ? value : fallback;
	}

	function cssLoaded() {
		return window.getComputedStyle(root).getPropertyValue('--md-loaded').trim() === '1';
	}

	function supportsSvgFilter() {
		return !!(window.CSS && window.CSS.supports && window.CSS.supports('filter', 'url(#md)'));
	}

	/* ---------------------------------------------------------------------
	 * Construcción de SVG y UI
	 * ------------------------------------------------------------------ */
	function matrixValues(m) {
		return [
			m[0][0], m[0][1], m[0][2], 0, 0,
			m[1][0], m[1][1], m[1][2], 0, 0,
			m[2][0], m[2][1], m[2][2], 0, 0,
			0, 0, 0, 1, 0,
		].join(' ');
	}

	function injectFilters() {
		if (document.getElementById('md-svg-defs')) {
			return;
		}
		const svg = document.createElementNS(SVG_NS, 'svg');
		svg.setAttribute('id', 'md-svg-defs');
		svg.setAttribute('class', 'md-svg-defs');
		svg.setAttribute('aria-hidden', 'true');
		svg.setAttribute('focusable', 'false');
		const defs = document.createElementNS(SVG_NS, 'defs');
		MODES.forEach((mode) => {
			const filter = document.createElementNS(SVG_NS, 'filter');
			filter.setAttribute('id', `md-filter-${mode}`);
			filter.setAttribute('color-interpolation-filters', 'sRGB');
			const matrix = document.createElementNS(SVG_NS, 'feColorMatrix');
			matrix.setAttribute('type', 'matrix');
			matrix.setAttribute('values', matrixValues(MATRICES[mode]));
			filter.appendChild(matrix);
			defs.appendChild(filter);
		});
		svg.appendChild(defs);
		document.body.insertBefore(svg, document.body.firstChild);
	}

	function buildUi() {
		const container = document.createElement('div');
		container.className = 'md-ui noprint';
		container.setAttribute('role', 'group');
		container.setAttribute('aria-label', text('grupo', 'Color blind mode'));

		const button = document.createElement('button');
		button.type = 'button';
		button.className = 'md-toggle';
		button.id = 'md-toggle';
		button.title = text('ayudaBoton', '');
		const icon = document.createElement('i');
		icon.className = 'fa fa-eye ace-icon';
		icon.setAttribute('aria-hidden', 'true');
		const label = document.createElement('span');
		label.textContent = text('boton', 'Color blind mode');
		button.appendChild(icon);
		button.appendChild(label);

		const selectLabel = document.createElement('label');
		selectLabel.className = 'md-sr-only';
		selectLabel.setAttribute('for', 'md-select');
		selectLabel.textContent = text('tipoContraste', 'Contrast type');

		const select = document.createElement('select');
		select.className = 'md-select';
		select.id = 'md-select';
		select.title = text('tipoContraste', 'Contrast type');
		MODES.forEach((mode) => {
			const option = document.createElement('option');
			option.value = mode;
			option.textContent = text(mode, mode);
			select.appendChild(option);
		});

		const badge = document.createElement('span');
		badge.className = 'md-badge';
		badge.id = 'md-badge';
		const badgeIcon = document.createElement('i');
		badgeIcon.className = 'fa fa-check ace-icon';
		badgeIcon.setAttribute('aria-hidden', 'true');
		const badgeText = document.createElement('span');
		badgeText.className = 'md-badge-text';
		badge.appendChild(badgeIcon);
		badge.appendChild(badgeText);

		const live = document.createElement('span');
		live.className = 'md-sr-only';
		live.setAttribute('aria-live', 'polite');

		container.appendChild(button);
		container.appendChild(selectLabel);
		container.appendChild(select);
		container.appendChild(badge);
		container.appendChild(live);
		document.body.appendChild(container);
		document.body.classList.add('md-has-ui');

		ui.button = button;
		ui.select = select;
		ui.badgeText = badgeText;
		ui.live = live;
	}

	/* ---------------------------------------------------------------------
	 * Estado
	 * ------------------------------------------------------------------ */
	function loadState() {
		let storedActive = storage.get(STORAGE_ACTIVE);
		if (storedActive !== '1' && storedActive !== '0') {
			storedActive = config.initialActive ? '1' : '0';
			storage.set(STORAGE_ACTIVE, storedActive);
		}
		state.active = storedActive === '1';

		const storedMode = storage.get(STORAGE_MODE);
		if (isValidMode(storedMode)) {
			state.mode = storedMode;
		} else {
			state.mode = isValidMode(config.contrastType) ? config.contrastType : MODES[0];
			storage.set(STORAGE_MODE, state.mode);
		}
	}

	function saveState() {
		storage.set(STORAGE_ACTIVE, state.active ? '1' : '0');
		storage.set(STORAGE_MODE, state.mode);
	}

	function apply(announce) {
		const useSvg = supportsSvgFilter();
		MODES.forEach((mode) => {
			root.classList.toggle(`md-${mode}`, useSvg && state.mode === mode);
		});
		root.classList.toggle('md-fallback', !useSvg);
		root.classList.toggle('md-active', state.active);

		if (!ui.button) {
			return;
		}
		const modeLabel = text(state.mode, state.mode);
		ui.button.setAttribute('aria-pressed', state.active ? 'true' : 'false');
		ui.select.value = state.mode;
		ui.badgeText.textContent = `${text('indicadorActivo', config.activeLabel)}: ${modeLabel}`;
		if (announce) {
			ui.live.textContent = state.active
				? `${config.activeLabel} (${modeLabel})`
				: config.inactiveLabel;
		}
	}

	function notifyServer() {
		if (!config.toggleUrl || !config.csrfField || !window.fetch || !window.URLSearchParams) {
			return;
		}
		const activo = state.active ? 'on' : 'off';
		requestQueue = requestQueue
			.then(() => {
				const body = new URLSearchParams();
				body.append('activo', activo);
				body.append(config.csrfField, config.csrfToken);
				return window.fetch(config.toggleUrl, {
					method: 'POST',
					credentials: 'same-origin',
					headers: { 'X-Requested-With': 'XMLHttpRequest' },
					body,
				});
			})
			.then((response) => response.json())
			.then((data) => {
				if (data && typeof data.token === 'string') {
					config.csrfToken = data.token;
				}
			})
			.catch(() => {
				/* El estado ya está en localStorage; el servidor es opcional. */
			});
	}

	function toggleActive() {
		state.active = !state.active;
		saveState();
		apply(true);
		notifyServer();
	}

	function setMode(mode) {
		if (!isValidMode(mode)) {
			return;
		}
		state.mode = mode;
		saveState();
		apply(true);
	}

	function onStorage(event) {
		if (event.key !== STORAGE_ACTIVE && event.key !== STORAGE_MODE && event.key !== null) {
			return;
		}
		loadState();
		apply(false);
	}

	/* ---------------------------------------------------------------------
	 * Inicio
	 * ------------------------------------------------------------------ */
	function init() {
		try {
			config = readConfig();
			if (!cssLoaded()) {
				/* Fallback seguro: sin estilos no se altera la página. */
				return;
			}
			loadState();
			injectFilters();
			buildUi();
			apply(false);

			ui.button.addEventListener('click', toggleActive);
			ui.select.addEventListener('change', (event) => setMode(event.target.value));
			window.addEventListener('storage', onStorage);

			window.ModoDaltonico = {
				toggleActive,
				setMode,
				getState: () => Object.assign({}, state),
			};
		} catch (e) {
			/* Fallback seguro: se retira cualquier clase aplicada. */
			root.classList.remove('md-active', 'md-fallback');
			MODES.forEach((mode) => root.classList.remove(`md-${mode}`));
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
}(window, document));
