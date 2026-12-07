/**
 * Editorial Minimalist Portfolio Script (Safari-Optimized)
 * Mengelola: Toggle Tema, Typing Nama, Hero Role Rotation + Parallax,
 * Pause Animasi Saat Off-Screen/Hidden, Scroll Progress (rAF),
 * Scroll-Spy & Reveal (IntersectionObserver), Counter, Skill Bar, Filter, & Form.
 */
(function () {
	'use strict';

	const THEME_STORAGE_KEY = 'portfolio-theme';
	const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	if ('scrollRestoration' in window.history) {
		window.history.scrollRestoration = 'manual';
	}

	window.addEventListener('load', function () {
		if (!window.location.hash) {
			window.scrollTo(0, 0);
		}
	});

	document.addEventListener('DOMContentLoaded', function () {
		initThemeToggle();
		initNameTyping();
		initHeroLifecycleAndEffects();
		initHeroMouseEffects();
		initNavbarMenu();
		initScrollProgressAndSticky();
		initScrollSpy();
		initRevealAnimations();
		initCounters();
		initSkillBars();
		initProjectFilters();
		initContactForm();
	});

	/* ------------------------------------------------------------------
	 * 1. Toggle Mode Terang / Gelap (data-theme + localStorage + system)
	 * ------------------------------------------------------------------ */
	function initThemeToggle() {
		const toggleBtn = document.getElementById('theme-toggle');
		const root = document.documentElement;

		function applyTheme(theme) {
			root.setAttribute('data-theme', theme);
			if (toggleBtn) {
				toggleBtn.setAttribute(
					'aria-label',
					theme === 'dark' ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'
				);
			}
		}

		const initialTheme = root.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
		applyTheme(initialTheme);

		if (toggleBtn) {
			toggleBtn.addEventListener('click', function () {
				const current = root.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
				const next = current === 'dark' ? 'light' : 'dark';
				applyTheme(next);
				try {
					localStorage.setItem(THEME_STORAGE_KEY, next);
				} catch (e) {
					// Abaikan jika localStorage tidak tersedia
				}
			});
		}

		if (window.matchMedia) {
			const media = window.matchMedia('(prefers-color-scheme: light)');
			const onSystemChange = function (e) {
				try {
					if (localStorage.getItem(THEME_STORAGE_KEY)) return;
				} catch (err) {
					// Lanjutkan
				}
				applyTheme(e.matches ? 'light' : 'dark');
			};
			if (media.addEventListener) {
				media.addEventListener('change', onSystemChange);
			}
		}
	}

	/* ------------------------------------------------------------------
	 * 2. Efek Typing Sederhana di Nama Hero
	 * ------------------------------------------------------------------ */
	function initNameTyping() {
		const el = document.getElementById('typing-name');
		if (!el || prefersReducedMotion) return;

		const fullText = el.dataset.text || el.textContent.trim();
		if (!fullText) return;

		let idx = 0;
		el.textContent = '\u200B';

		function typeNext() {
			idx++;
			el.textContent = fullText.slice(0, idx);
			if (idx < fullText.length) {
				window.setTimeout(typeNext, 68);
			}
		}

		window.setTimeout(typeNext, 260);
	}

	/* ------------------------------------------------------------------
	 * 3. Hero Effects: Rotating Role, Parallax Ringan, & Pause Saat Offscreen/Hidden
	 * ------------------------------------------------------------------ */
	function initHeroLifecycleAndEffects() {
		const hero = document.getElementById('hero');
		const roleEl = document.getElementById('rotating-role');
		const shapes = document.querySelectorAll('.hero-shape-parallax');
		if (!hero) return;

		let isHeroVisible = true;
		let isTabVisible = !document.hidden;

		function syncPauseState() {
			hero.classList.toggle('is-paused', !isHeroVisible || !isTabVisible);
		}

		document.addEventListener('visibilitychange', function () {
			isTabVisible = !document.hidden;
			syncPauseState();
		});

		if ('IntersectionObserver' in window) {
			const heroObserver = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					isHeroVisible = entry.isIntersecting;
					syncPauseState();
				});
			}, { threshold: 0.02 });
			heroObserver.observe(hero);
		}

		if (prefersReducedMotion) return;

		// Subjudul bergantian tiap 3 detik dengan fade in-out sederhana
		if (roleEl) {
			let roles = [];
			try {
				roles = JSON.parse(roleEl.dataset.roles || '[]');
			} catch (err) {
				roles = [];
			}

			if (Array.isArray(roles) && roles.length > 1) {
				let roleIdx = 0;
				window.setInterval(function () {
					if (!isHeroVisible || !isTabVisible) return;
					roleEl.classList.add('is-fading');
					window.setTimeout(function () {
						roleIdx = (roleIdx + 1) % roles.length;
						roleEl.textContent = roles[roleIdx];
						roleEl.classList.remove('is-fading');
					}, 320);
				}, 3000);
			}
		}

		// Parallax ringan pada bentuk dekoratif kini diikuti mouse (lihat initHeroMouseEffects)
	}

	/* ------------------------------------------------------------------
	 * 3b. Efek Mouse Hero: Petal Parallax, Glow Mengikuti Mouse, Geser
	 *     Judul, & Tombol Magnetik (satu rAF, transform & opacity saja)
	 * ------------------------------------------------------------------ */
	function initHeroMouseEffects() {
		const hero = document.getElementById('hero');
		if (!hero) return;

		const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		const isTouch = window.matchMedia('(pointer: coarse)').matches;
		if (reduced || isTouch) return;

		const title = document.querySelector('.hero-title');
		const cta = hero.querySelector('.btn-primary');
		const petals = Array.from(document.querySelectorAll('.hero-petal'));
		const glowCore = document.querySelector('.hero-glow-core');
		if (!title && !cta && !petals.length && !glowCore) return;

		let heroVisible = true;
		let tabVisible = !document.hidden;
		let active = false;

		function setActive() {
			active = heroVisible && tabVisible;
			if (active) startLoop();
		}

		document.addEventListener('visibilitychange', function () {
			tabVisible = !document.hidden;
			setActive();
		});

		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					heroVisible = entry.isIntersecting;
					setActive();
				});
			}, { threshold: 0.02 }).observe(hero);
		}

		let target = { x: 0, y: 0 };
		let pos = { x: 0, y: 0 };
		let btnPos = { x: 0, y: 0 };
		let btnTarget = { x: 0, y: 0 };
		const LERP = 0.08;
		const MAGNET = 150;
		const MAX_SHIFT = 8;
		const MAX_PETAL_SHIFT = 24;
		let cx = 0;
		let cy = 0;
		let running = false;

		function clamp(v, a, b) { return Math.max(a, Math.min(b, v)); }

		function updateCenter() {
			var r = hero.getBoundingClientRect();
			cx = r.width / 2;
			cy = r.height / 2;
			target = { x: cx, y: cy };
		}
		updateCenter();
		pos = { x: cx, y: cy };
		window.addEventListener('resize', updateCenter);

		hero.addEventListener('mousemove', function (e) {
			var r = hero.getBoundingClientRect();
			target.x = e.clientX - r.left;
			target.y = e.clientY - r.top;
			startLoop();
		}, { passive: true });

		function clearTransforms() {
			petals.forEach(function (p) { p.style.transform = ''; });
			if (glowCore) glowCore.style.transform = 'translate(-50%, -50%) scale(0)';
			if (title) title.style.transform = '';
			if (cta) cta.style.transform = '';
		}

		function startLoop() {
			if (running) return;
			running = true;
			window.requestAnimationFrame(tick);
		}

		function tick() {
			running = false;
			if (!active) {
				clearTransforms();
				return;
			}

			pos.x += (target.x - pos.x) * LERP;
			pos.y += (target.y - pos.y) * LERP;

			// Petal parallax (kedalaman berbeda per data-speed)
			petals.forEach(function (petal) {
				var speed = parseFloat(petal.dataset.speed || '0');
				var dx = clamp((pos.x - cx) * speed, -MAX_PETAL_SHIFT, MAX_PETAL_SHIFT);
				var dy = clamp((pos.y - cy) * speed, -MAX_PETAL_SHIFT, MAX_PETAL_SHIFT);
				petal.style.transform = 'translate(' + dx + 'px,' + dy + 'px)';
			});

			// Glow mengikuti mouse (lerp halus)
			if (glowCore) {
				glowCore.style.transform = 'translate(' + pos.x + 'px,' + pos.y + 'px) translate(-50%, -50%) scale(1)';
			}

			// Judul geser berlawanan arah mouse (maks 6-8px)
			if (title) {
				var tx = clamp((cx - pos.x) * 0.03, -MAX_SHIFT, MAX_SHIFT);
				var ty = clamp((cy - pos.y) * 0.025, -6, 6);
				title.style.transform = 'translate(' + tx + 'px,' + ty + 'px)';
			}

			// Tombol magnetik (tertarik ke mouse, kembali halus)
			if (cta) {
				var r = cta.getBoundingClientRect();
				var hr = hero.getBoundingClientRect();
				var bcx = r.left + r.width / 2 - hr.left;
				var bcy = r.top + r.height / 2 - hr.top;
				var dx = pos.x - bcx;
				var dy = pos.y - bcy;
				var dist = Math.hypot(dx, dy);
				var mx = 0;
				var my = 0;
				if (dist > 0 && dist < MAGNET) {
					var force = (1 - dist / MAGNET);
					mx = clamp(dx * force * 0.14, -MAX_SHIFT, MAX_SHIFT);
					my = clamp(dy * force * 0.14, -MAX_SHIFT, MAX_SHIFT);
				}
				btnTarget.x = mx;
				btnTarget.y = my;
				btnPos.x += (btnTarget.x - btnPos.x) * LERP;
				btnPos.y += (btnTarget.y - btnPos.y) * LERP;
				if (Math.abs(btnPos.x) > 0.5 || Math.abs(btnPos.y) > 0.5) {
					cta.style.transform = 'translate(' + btnPos.x + 'px,' + btnPos.y + 'px)';
				} else {
					cta.style.transform = '';
				}
			}

			window.requestAnimationFrame(tick);
		}
	}

	/* ------------------------------------------------------------------
	 * 4. Mobile Drawer Navbar & Back to Top Click
	 * ------------------------------------------------------------------ */
	function initNavbarMenu() {
		const navToggle = document.getElementById('nav-toggle');
		const navMenu = document.getElementById('nav-menu');
		const navLinks = document.querySelectorAll('.nav-link');
		const backToTop = document.getElementById('back-to-top');

		if (navToggle && navMenu) {
			navToggle.addEventListener('click', function () {
				const open = navMenu.classList.toggle('is-open');
				navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			});

			navLinks.forEach(function (link) {
				link.addEventListener('click', function () {
					navMenu.classList.remove('is-open');
					navToggle.setAttribute('aria-expanded', 'false');
				});
			});
		}

		if (backToTop) {
			backToTop.addEventListener('click', function () {
				window.scrollTo({
					top: 0,
					behavior: prefersReducedMotion ? 'auto' : 'smooth'
				});
			});
		}
	}

	/* ------------------------------------------------------------------
	 * 5. Scroll Progress Bar (transform: scaleX) & Sticky Navbar via rAF
	 * ------------------------------------------------------------------ */
	function initScrollProgressAndSticky() {
		const navbar = document.getElementById('navbar');
		const progressBar = document.getElementById('scroll-progress');
		const backToTop = document.getElementById('back-to-top');
		let ticking = false;

		function update() {
			ticking = false;
			const scrollY = window.scrollY || window.pageYOffset;
			const docHeight = document.documentElement.scrollHeight - window.innerHeight;

			if (navbar) {
				navbar.classList.toggle('is-scrolled', scrollY > 32);
			}
			if (backToTop) {
				backToTop.classList.toggle('is-visible', scrollY > 400);
			}
			if (progressBar && docHeight > 0) {
				const ratio = Math.min(1, Math.max(0, scrollY / docHeight));
				progressBar.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
			}
		}

		window.addEventListener('scroll', function () {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(update);
			}
		}, { passive: true });

		update();
	}

	/* ------------------------------------------------------------------
	 * 6. Scroll-Spy Menggunakan IntersectionObserver
	 * ------------------------------------------------------------------ */
	function initScrollSpy() {
		const sections = document.querySelectorAll('main section[id]');
		const navLinks = document.querySelectorAll('.nav-link');
		if (!sections.length || !navLinks.length || !('IntersectionObserver' in window)) return;

		const spyObserver = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (!entry.isIntersecting) return;
				const id = entry.target.id;
				navLinks.forEach(function (link) {
					link.classList.toggle('active', link.dataset.section === id);
				});
			});
		}, {
			rootMargin: '-35% 0px -55% 0px',
			threshold: 0
		});

		sections.forEach(function (section) {
			spyObserver.observe(section);
		});
	}

	/* ------------------------------------------------------------------
	 * 7. Scroll Reveal (Fade / Slide Sekali Saat Muncul)
	 * ------------------------------------------------------------------ */
	function initRevealAnimations() {
		const items = document.querySelectorAll('.gs-reveal');
		if (!items.length) return;

		if (prefersReducedMotion || !('IntersectionObserver' in window)) {
			items.forEach(function (el) {
				el.classList.add('is-visible');
			});
			return;
		}

		const revealObserver = new IntersectionObserver(function (entries, observer) {
			entries.forEach(function (entry) {
				if (!entry.isIntersecting) return;
				entry.target.classList.add('is-visible');
				observer.unobserve(entry.target);
			});
		}, {
			rootMargin: '0px 0px -10% 0px',
			threshold: 0.08
		});

		items.forEach(function (el) {
			revealObserver.observe(el);
		});
	}

	/* ------------------------------------------------------------------
	 * 8. Counter Angka (Jalan Sekali Saat Pertama Terlihat)
	 * ------------------------------------------------------------------ */
	function initCounters() {
		const counters = document.querySelectorAll('.counter');
		if (!counters.length) return;

		function animateCounter(el) {
			const target = parseInt(el.dataset.target || '0', 10);
			if (prefersReducedMotion || target <= 0) {
				el.textContent = String(target);
				return;
			}

			const duration = 900;
			const start = performance.now();

			function step(now) {
				const progress = Math.min(1, (now - start) / duration);
				const eased = 1 - Math.pow(1 - progress, 3);
				el.textContent = String(Math.round(target * eased));
				if (progress < 1) {
					window.requestAnimationFrame(step);
				}
			}

			window.requestAnimationFrame(step);
		}

		if (prefersReducedMotion || !('IntersectionObserver' in window)) {
			counters.forEach(animateCounter);
			return;
		}

		const counterObserver = new IntersectionObserver(function (entries, observer) {
			entries.forEach(function (entry) {
				if (!entry.isIntersecting) return;
				animateCounter(entry.target);
				observer.unobserve(entry.target);
			});
		}, { threshold: 0.3 });

		counters.forEach(function (el) {
			counterObserver.observe(el);
		});
	}

	/* ------------------------------------------------------------------
	 * 9. Skill Progress Bars (Transform scaleX, Stagger 80ms, Jalan Sekali)
	 * ------------------------------------------------------------------ */
	function initSkillBars() {
		const section = document.getElementById('skills');
		const bars = document.querySelectorAll('.skill-bar-fill');
		if (!section || !bars.length) return;

		function fillAllBars(withStagger) {
			bars.forEach(function (bar, index) {
				const scale = parseFloat(bar.dataset.scale || '0');
				if (withStagger) {
					bar.style.transitionDelay = (index * 80) + 'ms';
					window.setTimeout(function () {
						bar.style.transitionDelay = '';
					}, 900 + index * 80);
				}
				bar.style.transform = 'scaleX(' + scale + ')';
			});
		}

		if (prefersReducedMotion || !('IntersectionObserver' in window)) {
			fillAllBars(false);
			return;
		}

		const skillsObserver = new IntersectionObserver(function (entries, observer) {
			entries.forEach(function (entry) {
				if (!entry.isIntersecting) return;
				fillAllBars(true);
				observer.unobserve(entry.target);
			});
		}, { threshold: 0.15 });

		skillsObserver.observe(section);
	}

	/* ------------------------------------------------------------------
	 * 10. Filter Kategori Proyek
	 * ------------------------------------------------------------------ */
	function initProjectFilters() {
		const buttons = document.querySelectorAll('.filter-btn');
		const cards = document.querySelectorAll('.project-card');
		if (!buttons.length || !cards.length) return;

		buttons.forEach(function (btn) {
			btn.addEventListener('click', function () {
				const selected = btn.dataset.filter;
				buttons.forEach(function (b) {
					b.classList.toggle('active', b === btn);
				});

				cards.forEach(function (card) {
					const match = selected === 'Semua' || card.dataset.category === selected;
					card.classList.toggle('is-hidden', !match);
					if (match) {
						card.classList.add('is-visible');
					}
				});
			});
		});
	}

	/* ------------------------------------------------------------------
	 * 11. Validasi Form Kontak & Pengiriman via Web3Forms
	 * ------------------------------------------------------------------ */
	function initContactForm() {
		const form = document.getElementById('contact-form');
		if (!form) return;

		const submitBtn = document.getElementById('contact-submit');
		const submitLabel = submitBtn ? submitBtn.querySelector('.btn-label') : null;
		const replyToInput = document.getElementById('contact-replyto');
		const feedback = document.getElementById('form-feedback');
		let isSubmitting = false;
		let hideTimer = null;
		let clearTimer = null;

		const fields = {
			Nama: {
				input: form.elements['Nama'],
				error: document.getElementById('error-name'),
				validate: function (val) {
					return val.trim().length >= 2 ? '' : 'Nama minimal 2 karakter.';
				}
			},
			Email: {
				input: form.elements['Email'],
				error: document.getElementById('error-email'),
				validate: function (val) {
					return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val.trim()) ? '' : 'Format email belum valid.';
				}
			},
			Subjek: {
				input: form.elements['Subjek'],
				error: document.getElementById('error-subject'),
				validate: function (val) {
					return val.trim().length >= 3 ? '' : 'Subjek minimal 3 karakter.';
				}
			},
			Pesan: {
				input: form.elements['Pesan'],
				error: document.getElementById('error-message'),
				validate: function (val) {
					return val.trim().length >= 10 ? '' : 'Pesan minimal 10 karakter.';
				}
			}
		};

		function showFeedback(type, message) {
			if (!feedback) return;
			if (hideTimer) window.clearTimeout(hideTimer);
			if (clearTimer) window.clearTimeout(clearTimer);

			feedback.textContent = message;
			feedback.className = 'form-feedback is-' + type;

			if (prefersReducedMotion) {
				feedback.classList.add('is-visible');
			} else {
				window.requestAnimationFrame(function () {
					feedback.classList.add('is-visible');
				});
			}

			hideTimer = window.setTimeout(function () {
				feedback.classList.remove('is-visible');
				clearTimer = window.setTimeout(function () {
					feedback.textContent = '';
					feedback.className = 'form-feedback';
				}, prefersReducedMotion ? 0 : 260);
			}, 6000);
		}

		function validateField(key) {
			const field = fields[key];
			if (!field || !field.input) return true;
			const msg = field.validate(field.input.value);
			const group = field.input.closest('.form-group');

			if (group) group.classList.toggle('is-invalid', Boolean(msg));
			if (field.error) field.error.textContent = msg;
			return !msg;
		}

		Object.keys(fields).forEach(function (key) {
			const input = fields[key].input;
			if (!input) return;
			input.addEventListener('blur', function () { validateField(key); });
			input.addEventListener('input', function () {
				if (input.closest('.form-group').classList.contains('is-invalid')) {
					validateField(key);
				}
			});
		});

		form.addEventListener('submit', async function (e) {
			e.preventDefault();
			if (isSubmitting) return;

			let allValid = true;
			Object.keys(fields).forEach(function (key) {
				if (!validateField(key)) allValid = false;
			});

			if (!allValid) {
				showFeedback('error', 'Mohon periksa kembali kolom yang masih belum valid.');
				return;
			}

			isSubmitting = true;
			if (submitBtn) submitBtn.disabled = true;
			if (submitLabel) submitLabel.textContent = 'Mengirim...';

			try {
				const visitorEmail = fields.Email.input ? fields.Email.input.value.trim() : '';
				if (replyToInput) replyToInput.value = visitorEmail;

				const payload = Object.fromEntries(new FormData(form));
				payload.replyto = visitorEmail;

				const response = await fetch('https://api.web3forms.com/submit', {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
						'Accept': 'application/json'
					},
					body: JSON.stringify(payload)
				});

				const result = await response.json();

				if (response.ok && result && result.success === true) {
					showFeedback('success', 'Terima kasih! Pesanmu sudah terkirim.');
					form.reset();
					Object.keys(fields).forEach(function (key) {
						const input = fields[key].input;
						const err = fields[key].error;
						if (input && input.closest('.form-group')) {
							input.closest('.form-group').classList.remove('is-invalid');
						}
						if (err) err.textContent = '';
					});
				} else {
					showFeedback('error', 'Pesan gagal terkirim. Coba lagi atau hubungi lewat email.');
				}
			} catch (err) {
				showFeedback('error', 'Pesan gagal terkirim. Coba lagi atau hubungi lewat email.');
			} finally {
				isSubmitting = false;
				if (submitBtn) submitBtn.disabled = false;
				if (submitLabel) submitLabel.textContent = 'Kirim Pesan';
			}
		});
	}
})();
