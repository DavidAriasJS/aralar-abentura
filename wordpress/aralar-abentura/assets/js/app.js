/**
 * Aralar Abentura — comportamiento de la interfaz.
 *
 * Réplica de los componentes SmoothScroll, HomeClient y ActivityClient del
 * proyecto Next.js: scroll suave con Lenis y revelados con GSAP ScrollTrigger.
 * Los mismos selectores, duraciones, easings y umbrales de disparo.
 */
(function () {
	'use strict';

	var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* ── Header: fondo sólido al pasar de 64px de scroll ─────────────────── */

	var header = document.querySelector('.ab-header');

	if (header) {
		var syncHeader = function () {
			header.classList.toggle('is-scrolled', window.scrollY > 64);
		};

		window.addEventListener('scroll', syncHeader, { passive: true });
		syncHeader();
	}

	/* ── A partir de aquí, solo animación ───────────────────────────────── */

	if (prefersReducedMotion) {
		return;
	}

	if (typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') {
		return;
	}

	var gsap = window.gsap;
	var ScrollTrigger = window.ScrollTrigger;

	gsap.registerPlugin(ScrollTrigger);

	/* ── Scroll suave (Lenis) ───────────────────────────────────────────── */

	if (typeof window.Lenis !== 'undefined') {
		var lenis = new window.Lenis({ duration: 0.9 });

		lenis.on('scroll', function () {
			ScrollTrigger.update();
		});

		gsap.ticker.add(function (time) {
			lenis.raf(time * 1000);
		});
		gsap.ticker.lagSmoothing(0);
	}

	/* ── Revelados ──────────────────────────────────────────────────────── */

	var PLAY_ONCE = 'play none none none';

	/** Anima cada coincidencia por separado, disparada por sí misma. */
	function revealEach(selector, from, to, options) {
		gsap.utils.toArray(selector).forEach(function (el) {
			gsap.fromTo(
				el,
				from,
				Object.assign({}, to, {
					scrollTrigger: {
						trigger: el,
						start: options.start,
						toggleActions: PLAY_ONCE
					}
				})
			);
		});
	}

	/**
	 * Anima un grupo en cascada, disparado por un contenedor común.
	 * No hace nada si el contenedor no está en esta página.
	 */
	function revealGroup(triggerSelector, itemSelector, from, to, options) {
		var trigger = document.querySelector(triggerSelector);

		if (!trigger || !document.querySelector(itemSelector)) {
			return;
		}

		gsap.fromTo(
			itemSelector,
			from,
			Object.assign({}, to, {
				stagger: { each: options.stagger },
				scrollTrigger: {
					trigger: trigger,
					start: options.start,
					toggleActions: PLAY_ONCE
				}
			})
		);
	}

	// Común a portada y páginas de actividad.
	revealEach(
		'[data-reveal]',
		{ opacity: 0, y: 32 },
		{ opacity: 1, y: 0, duration: 0.65, ease: 'power2.out' },
		{ start: 'top 88%' }
	);

	// Portada: bloques de actividad entrando por su lado.
	revealEach(
		'.anim-slide-left',
		{ opacity: 0, x: -60 },
		{ opacity: 1, x: 0, duration: 0.9, ease: 'power2.out' },
		{ start: 'top 86%' }
	);
	revealEach(
		'.anim-slide-right',
		{ opacity: 0, x: 60 },
		{ opacity: 1, x: 0, duration: 0.9, ease: 'power2.out' },
		{ start: 'top 86%' }
	);

	// Portada: chips de público.
	revealGroup(
		'.anim-chips',
		'.anim-chip',
		{ opacity: 0, y: 20, scale: 0.86 },
		{ opacity: 1, y: 0, scale: 1, duration: 0.45, ease: 'back.out(1.7)' },
		{ start: 'top 88%', stagger: 0.07 }
	);

	// Actividad: banda de datos.
	revealGroup(
		'.anim-facts',
		'.anim-fact',
		{ opacity: 0, y: 28 },
		{ opacity: 1, y: 0, duration: 0.55, ease: 'power2.out' },
		{ start: 'top 90%', stagger: 0.1 }
	);

	// Actividad: galería.
	revealGroup(
		'.anim-gallery',
		'.anim-gallery-item',
		{ opacity: 0, scale: 0.93 },
		{ opacity: 1, scale: 1, duration: 0.5, ease: 'power2.out' },
		{ start: 'top 88%', stagger: 0.07 }
	);

	// Actividad: enlace a la siguiente aventura.
	revealEach(
		'.anim-next',
		{ opacity: 0, x: -30 },
		{ opacity: 1, x: 0, duration: 0.7, ease: 'power2.out' },
		{ start: 'top 88%' }
	);
})();
