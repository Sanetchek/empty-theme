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
	var COMPLETE_HOLD_MS = 200;
	var hideScheduled = false;

	function getPreloader() {
		return document.getElementById('preloader');
	}

	function getProgressBar(preloader) {
		return preloader ? preloader.querySelector('.preloader-progress-bar') : null;
	}

	function readDelayMs(preloader) {
		var seconds = parseInt(preloader.getAttribute('data-delay') || '0', 10);
		if (isNaN(seconds) || seconds < 0) {
			seconds = 0;
		}
		if (seconds > 60) {
			seconds = 60;
		}
		return seconds * 1000;
	}

	function setBarWidth(bar, percent, durationMs) {
		if (!bar) {
			return;
		}
		bar.style.transitionDuration = Math.max(0, durationMs) + 'ms';
		bar.style.width = percent + '%';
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
		if (!frequency || frequency === 'always' || frequency === 'for_styling') {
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
		if (!frequency || frequency === 'always' || frequency === 'for_styling') {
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

	function completeAndHide(preloader, frequency) {
		var bar = getProgressBar(preloader);
		setBarWidth(bar, 100, 150);
		markSeen(frequency);
		window.setTimeout(hidePreloader, COMPLETE_HOLD_MS);
	}

	function showForStyling(preloader) {
		var bar = getProgressBar(preloader);
		var delayMs = readDelayMs(preloader);
		var fillMs = delayMs > 0 ? delayMs : 2000;

		preloader.classList.remove('hidden', 'removed');
		preloader.style.display = 'flex';
		setBarWidth(bar, 0, 0);

		window.requestAnimationFrame(function () {
			setBarWidth(bar, 100, fillMs);
		});
	}

	function showUntilLoad(preloader) {
		var bar = getProgressBar(preloader);
		var delayMs = readDelayMs(preloader);
		var startedAt = Date.now();
		var loaded = false;
		var finished = false;
		var frequency = preloader.getAttribute('data-frequency') || 'always';

		preloader.classList.remove('hidden', 'removed');
		preloader.style.display = 'flex';
		setBarWidth(bar, 0, 0);

		window.requestAnimationFrame(function () {
			var waitMs = Math.max(delayMs, 800);
			setBarWidth(bar, 85, waitMs);
		});

		function tryFinish() {
			if (finished || !loaded) {
				return;
			}
			var elapsed = Date.now() - startedAt;
			var remaining = delayMs - elapsed;
			if (remaining > 0) {
				window.setTimeout(tryFinish, remaining);
				return;
			}
			finished = true;
			completeAndHide(preloader, frequency);
		}

		function onLoad() {
			loaded = true;
			tryFinish();
		}

		if (document.readyState === 'complete') {
			onLoad();
		} else {
			window.addEventListener('load', onLoad);
		}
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

		if (frequency === 'for_styling') {
			showForStyling(preloader);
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
