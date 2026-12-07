<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<section class="hero-section" id="hero">
	<!-- Organik kelopak + cahaya lembut (Tailwind + CSS variables) -->
	<div class="hero-petals" aria-hidden="true">
		<svg class="hero-petal hero-petal-1" data-speed="0.14" viewBox="0 0 100 100" preserveAspectRatio="none">
			<path d="M50 10 Q70 30 50 70 Q30 30 50 10" fill="none" stroke="var(--accent)" stroke-width="1" opacity="0.15" />
		</svg>
		<svg class="hero-petal hero-petal-2" data-speed="-0.10" viewBox="0 0 100 100" preserveAspectRatio="none">
			<path d="M50 10 Q70 30 50 70 Q30 30 50 10" fill="none" stroke="var(--accent)" stroke-width="1" opacity="0.12" />
		</svg>
		<svg class="hero-petal hero-petal-3" data-speed="0.06" viewBox="0 0 100 100" preserveAspectRatio="none">
			<path d="M50 10 Q70 30 50 70 Q30 30 50 10" fill="none" stroke="var(--accent)" stroke-width="1" opacity="0.10" />
		</svg>
		<svg class="hero-petal hero-petal-4" data-speed="-0.08" viewBox="0 0 100 100" preserveAspectRatio="none">
			<path d="M50 10 Q70 30 50 70 Q30 30 50 10" fill="none" stroke="var(--accent)" stroke-width="1" opacity="0.18" />
		</svg>
		<svg class="hero-petal hero-petal-5" data-speed="0.09" viewBox="0 0 100 100" preserveAspectRatio="none">
			<path d="M50 10 Q70 30 50 70 Q30 30 50 10" fill="none" stroke="var(--accent)" stroke-width="1" opacity="0.14" />
		</svg>
	</div>

	<div class="hero-glow" aria-hidden="true">
		<div class="hero-glow-core"></div>
	</div>

	<div class="container hero-content">
		<div class="hero-badge hero-enter" style="--enter-delay: 0ms;">
			<span class="status-dot" aria-hidden="true"></span>
			<span><?php echo html_escape($profile['availability']); ?></span>
		</div>

		<p class="hero-greeting hero-enter" style="--enter-delay: 110ms;">PORTOFOLIO PERSONAL</p>

		<h1 class="hero-title hero-enter" style="--enter-delay: 220ms;">
			<span class="hero-intro">Halo, saya </span><span id="typing-name" class="hero-name-italic" data-text="<?php echo html_escape($profile['name']); ?>"><?php echo html_escape($profile['name']); ?></span><span class="typing-caret" aria-hidden="true"></span>
		</h1>

		<p class="hero-role hero-enter" style="--enter-delay: 330ms;">
			<span id="rotating-role"
				  class="rotating-role"
				  data-roles="<?php echo html_escape(json_encode($profile['roles'])); ?>"><?php echo html_escape($profile['roles'][0]); ?></span>
		</p>

		<p class="hero-tagline hero-enter" style="--enter-delay: 440ms;">
			<?php echo html_escape($profile['tagline']); ?>
		</p>

		<div class="hero-actions hero-enter" style="--enter-delay: 550ms;">
			<a href="#projects" class="btn btn-primary">
				<span>Jelajahi Proyek</span>
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
					<path d="M5 12h14"></path>
					<path d="M13 5l7 7-7 7"></path>
				</svg>
			</a>
			<a href="#contact" class="btn btn-outline">
				<span>Hubungi Saya</span>
			</a>
		</div>
	</div>

	<a href="#about" class="scroll-indicator" aria-label="Gulir ke bagian About">
		<span class="scroll-label">GULIR</span>
		<span class="scroll-arrow" aria-hidden="true">↓</span>
	</a>
</section>
