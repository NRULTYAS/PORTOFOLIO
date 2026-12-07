<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo html_escape($profile['name']); ?> — Portofolio</title>
	<meta name="description" content="<?php echo html_escape($profile['tagline']); ?>">

	<!-- Terapkan tema sebelum render untuk mencegah flash (FOUC) -->
	<script>
		(function () {
			try {
				var saved = localStorage.getItem('portfolio-theme');
				var preferred = (saved === 'light' || saved === 'dark')
					? saved
					: (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark');
				document.documentElement.setAttribute('data-theme', preferred);
			} catch (e) {
				document.documentElement.setAttribute('data-theme', 'dark');
			}
		})();
	</script>

	<!-- Google Fonts: Cormorant Garamond (Heading Serif) & Inter (Body Sans) -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;1,400;1,500&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

	<!-- Tailwind CSS (no preflight) -->
	<script src="https://cdn.tailwindcss.com/3.4.17"></script>
	<script>
		tailwind.config = {
			corePlugins: {
				preflight: false,
			},
		};
	</script>

	<!-- Stylesheet Utama -->
	<link rel="stylesheet" href="<?php echo base_url('assets/css/style.css?v=' . filemtime(FCPATH . 'assets/css/style.css')); ?>">
</head>
<body>
	<!-- Scroll Progress Bar -->
	<div class="scroll-progress" id="scroll-progress" aria-hidden="true"></div>

	<!-- Navbar Sticky -->
	<header class="navbar" id="navbar">
		<div class="container navbar-inner">
			<a href="#hero" class="nav-brand">
				<span><?php echo html_escape($profile['brand']); ?></span>
			</a>

			<div class="navbar-actions">
				<nav class="nav-menu" id="nav-menu" aria-label="Navigasi utama">
					<a href="#hero" class="nav-link active" data-section="hero">Home</a>
					<a href="#about" class="nav-link" data-section="about">About</a>
					<a href="#skills" class="nav-link" data-section="skills">Skills</a>
					<a href="#projects" class="nav-link" data-section="projects">Projects</a>
					<a href="#contact" class="nav-link" data-section="contact">Contact</a>
				</nav>

				<!-- Toggle Mode Terang / Gelap -->
				<button class="theme-toggle" id="theme-toggle" type="button" aria-label="Aktifkan mode terang">
					<svg class="icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<circle cx="12" cy="12" r="4"></circle>
						<path d="M12 2v2"></path>
						<path d="M12 20v2"></path>
						<path d="M4.93 4.93l1.41 1.41"></path>
						<path d="M17.66 17.66l1.41 1.41"></path>
						<path d="M2 12h2"></path>
						<path d="M20 12h2"></path>
						<path d="M6.34 17.66l-1.41 1.41"></path>
						<path d="M19.07 4.93l-1.41 1.41"></path>
					</svg>
					<svg class="icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
					</svg>
				</button>

				<button class="nav-toggle" id="nav-toggle" type="button" aria-label="Buka navigasi" aria-expanded="false">
					<span></span>
					<span></span>
					<span></span>
				</button>
			</div>
		</div>
	</header>

	<!-- Konten Utama per Section -->
	<main id="main-content">
		<?php $this->load->view('portfolio/hero'); ?>
		<?php $this->load->view('portfolio/about'); ?>
		<?php $this->load->view('portfolio/skills'); ?>
		<?php $this->load->view('portfolio/projects'); ?>
		<?php $this->load->view('portfolio/contact'); ?>
	</main>

	<!-- Footer -->
	<footer class="site-footer">
		<div class="container footer-inner">
			<div class="footer-brand">
				<span class="footer-mark"><?php echo html_escape($profile['brand']); ?></span>
				<p>&copy; <?php echo date('Y'); ?> <?php echo html_escape($profile['name']); ?>. Dibangun dengan CodeIgniter 3.</p>
			</div>
			<div class="footer-links">
				<?php foreach ($socials as $social): ?>
					<a href="<?php echo html_escape($social['url']); ?>"
					   class="footer-link"
					   <?php echo (strpos($social['url'], 'http') === 0) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
						<?php echo html_escape($social['label']); ?>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</footer>

	<!-- Tombol Back to Top -->
	<button class="back-to-top" id="back-to-top" type="button" aria-label="Kembali ke atas">
		<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
			<path d="M12 19V5"></path>
			<path d="M5 12l7-7 7 7"></path>
		</svg>
	</button>

	<!-- Script Interaksi Ringan -->
	<script src="<?php echo base_url('assets/js/main.js?v=' . filemtime(FCPATH . 'assets/js/main.js')); ?>"></script>
</body>
</html>
