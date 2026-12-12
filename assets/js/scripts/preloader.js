/**
 * Preloader JavaScript
 *
 * @package emptytheme
 */

(function () {
	'use strict';

	var STORAGE_KEY = 'emptytheme_preloader_seen';
	var DAY_MS = 24 * 60 * 60 * 1000;
	var WEEK_MS = 7 * DAY_MS;
	var hideScheduled = false;

	function getPreloader() {
		return document.getElementById('preloader');
	}

	function readSeen() {
		try {
			var raw = window.localStorage.getItem(STORAGE_KEY);
			return raw ? JSON.parse(raw) : {};
		} catch (e) {
			return {};
		}
	}

	function writeSeen(data) {
		try {
			window.localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
		} catch (e) {
			// Ignore quota / private mode errors.
		}
	}

	function sessionSeen() {
		try {
			return window.sessionStorage.getItem(STORAGE_KEY) === '1';
		} catch (e) {
			return false;
		}
	}

	function markSessionSeen() {
		try {
			window.sessionStorage.setItem(STORAGE_KEY, '1');
		} catch (e) {
			// Ignore.
		}
	}

	function shouldSkip(frequency) {
		if (!frequency || frequency === 'always') {
			return false;
		}

		if (frequency === 'once_per_session') {
			return sessionSeen();
		}

		var seen = readSeen();
		var now = Date.now();

		if (frequency === 'once_ever') {
			return !!seen.ever;
		}

		if (frequency === 'once_per_day') {
			return typeof seen.day === 'number' && now - seen.day < DAY_MS;
		}

		if (frequency === 'once_per_week') {
			return typeof seen.week === 'number' && now - seen.week < WEEK_MS;
		}

		return false;
	}

	function markSeen(frequency) {
		if (!frequency || frequency === 'always') {
			return;
		}

		if (frequency === 'once_per_session') {
			markSessionSeen();
			return;
		}

		var seen = readSeen();
		var now = Date.now();

		if (frequency === 'once_ever') {
			seen.ever = true;
		} else if (frequency === 'once_per_day') {
			seen.day = now;
		} else if (frequency === 'once_per_week') {
			seen.week = now;
		}

		writeSeen(seen);
	}

	function removePreloader(preloader) {
		if (!preloader) {
			return;
		}
		preloader.classList.add('hidden', 'removed');
		preloader.style.display = 'none';
		preloader.setAttribute('aria-busy', 'false');
		if (preloader.parentNode) {
			preloader.parentNode.removeChild(preloader);
		}
	}

	function hidePreloader() {
		var preloader = getPreloader();

		if (!preloader || hideScheduled || preloader.classList.contains('hidden')) {
			return;
		}

		hideScheduled = true;
		preloader.setAttribute('aria-busy', 'false');
		preloader.classList.add('hidden');

		window.setTimeout(function () {
			preloader.classList.add('removed');
			preloader.style.display = 'none';
			if (preloader.parentNode) {
				preloader.parentNode.removeChild(preloader);
			}
		}, 400);
	}

	function showUntilLoad(preloader) {
		preloader.classList.remove('hidden', 'removed');
		preloader.style.display = 'flex';

		window.addEventListener('load', function () {
			markSeen(preloader.getAttribute('data-frequency') || 'always');
			hidePreloader();
		});

		window.setTimeout(function () {
			markSeen(preloader.getAttribute('data-frequency') || 'always');
			hidePreloader();
		}, 5000);
	}

	function initPreloader() {
		var preloader = getPreloader();

		if (!preloader) {
			return;
		}

		var frequency = preloader.getAttribute('data-frequency') || 'always';

		if (shouldSkip(frequency)) {
			removePreloader(preloader);
			return;
		}

		showUntilLoad(preloader);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initPreloader);
	} else {
		initPreloader();
	}

	window.emptythemePreloader = {
		hide: hidePreloader,
		forceHide: function () {
			removePreloader(getPreloader());
		}
	};
})();
