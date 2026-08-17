(function () {
	/* ---- Scroll-reveal ---- */
	function initReveal() {
		/* Default fade-up targets */
		var fadeUp = document.querySelectorAll(
			'.powercon-vm-card, .powercon-stat-tile, .powercon-history-item, ' +
			'.powercon-industry-card, .powercon-about-products-grid > div, ' +
			'.powercon-intro, .powercon-contact-item'
		);

		/* Flip cards get their own class for the scale+fade variant */
		var flipCards = document.querySelectorAll('.powercon-flip-card');

		/* Section titles */
		var sectionTitles = document.querySelectorAll('.powercon-section-title');

		/* VC rows (alternating content/image sections, facility row, CTA row) */
		var vcRows = document.querySelectorAll('.vc_row');

		if (!fadeUp.length && !flipCards.length && !sectionTitles.length && !vcRows.length) return;

		if (!('IntersectionObserver' in window)) return;

		document.documentElement.classList.add('js-reveal-ready');

		/* Tag each target with the right reveal class */
		fadeUp.forEach(function (el) { el.classList.add('pc-reveal'); });
		flipCards.forEach(function (el) { el.classList.add('pc-reveal'); });
		sectionTitles.forEach(function (el) { el.classList.add('pc-reveal'); });
		vcRows.forEach(function (el) { el.classList.add('pc-reveal'); });

		/* Merge all and observe */
		var all = [].concat(
			Array.prototype.slice.call(fadeUp),
			Array.prototype.slice.call(flipCards),
			Array.prototype.slice.call(sectionTitles),
			Array.prototype.slice.call(vcRows)
		);

		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					var el = entry.target;
					/* Stagger siblings within the same parent row */
					var siblings = el.parentElement ? el.parentElement.children : [];
					var idx = Array.prototype.indexOf.call(siblings, el);
					var delay = (idx % 8) * 90;
					setTimeout(function () { el.classList.add('pc-in'); }, delay);
					observer.unobserve(el);
				}
			});
		}, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

		all.forEach(function (el) { observer.observe(el); });
	}

	/* ---- Floating gear icon in hero slider (subtle continuous motion) ---- */
	function initHeroFloat() {
		var hero = document.querySelector('#rev_slider_2_2_wrapper');
		if (!hero) return;
		var icons = hero.querySelectorAll('.tp-caption i, rs-layer i');
		icons.forEach(function (icon) {
			icon.style.animation = 'pcFloat 3s ease-in-out infinite';
		});
	}

	/* ---- Touch-device flip cards ---- */
	function isTouchDevice() {
		return window.matchMedia('(hover: none)').matches || 'ontouchstart' in window;
	}

	function initFlipCards() {
		var cards = document.querySelectorAll('.powercon-flip-card');
		if (!cards.length) return;
		if (!isTouchDevice()) return;

		cards.forEach(function (card) {
			card.addEventListener('click', function (e) {
				if (card.classList.contains('is-flipped')) {
					if (e.target.closest('a')) return;
					card.classList.remove('is-flipped');
				} else {
					e.preventDefault();
					cards.forEach(function (c) { if (c !== card) c.classList.remove('is-flipped'); });
					card.classList.add('is-flipped');
				}
			});
		});

		document.addEventListener('click', function (e) {
			if (!e.target.closest('.powercon-flip-card')) {
				cards.forEach(function (c) { c.classList.remove('is-flipped'); });
			}
		});
	}

	/* ---- Init ---- */
	function init() {
		initReveal();
		initHeroFloat();
		initFlipCards();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
