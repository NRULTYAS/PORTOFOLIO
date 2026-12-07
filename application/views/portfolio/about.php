<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<section class="section" id="about">
	<div class="container">
		<div class="section-header gs-reveal">
			<span class="section-kicker">01 // TENTANG SAYA</span>
			<h2 class="section-title">Mengenal <span class="gradient-text">Profil</span></h2>
		</div>

		<div class="about-grid">
			<div class="glass-card about-card gs-reveal">
				<div class="about-meta">
					<span class="meta-pill"><?php echo html_escape($profile['location']); ?></span>
					<span class="meta-pill"><?php echo html_escape($profile['roles'][0]); ?></span>
				</div>

				<h3 class="about-heading"><?php echo html_escape($profile['experience_note']); ?></h3>

				<p class="about-text"><?php echo html_escape($profile['bio']); ?></p>
				<p class="about-text"><?php echo html_escape($profile['bio_extra']); ?></p>
			</div>

			<div class="stats-grid">
				<?php foreach ($stats as $stat): ?>
					<div class="glass-card stat-card gs-reveal">
						<div class="stat-value">
							<span class="counter" data-target="<?php echo (int) $stat['value']; ?>">0</span><?php if ($stat['suffix'] !== ''): ?><span class="stat-suffix"><?php echo html_escape($stat['suffix']); ?></span><?php endif; ?>
						</div>
						<div class="stat-label"><?php echo html_escape($stat['label']); ?></div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
