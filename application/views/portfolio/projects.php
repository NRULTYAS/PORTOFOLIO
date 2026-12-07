<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
	// Kumpulkan kategori unik dari array projects untuk tombol filter
	$categories = array('Semua');
	foreach ($projects as $proj) {
		if (!in_array($proj['category'], $categories, TRUE)) {
			$categories[] = $proj['category'];
		}
	}
?>
<section class="section" id="projects">
	<div class="container">
		<div class="section-header gs-reveal">
			<span class="section-kicker">03 // PORTOFOLIO</span>
			<h2 class="section-title">Proyek <span class="gradient-text">Pilihan</span></h2>
		</div>

		<!-- Filter Kategori -->
		<div class="project-filters gs-reveal" role="tablist" aria-label="Filter kategori proyek">
			<?php foreach ($categories as $index => $cat): ?>
				<button type="button"
						class="filter-btn<?php echo ($index === 0) ? ' active' : ''; ?>"
						data-filter="<?php echo html_escape($cat); ?>">
					<?php echo html_escape($cat); ?>
				</button>
			<?php endforeach; ?>
		</div>

		<!-- Grid 4 Project Card -->
		<div class="projects-grid" id="projects-grid">
			<?php $projectIndex = 1; ?>
			<?php foreach ($projects as $project): ?>
				<article class="glass-card project-card gs-reveal"
						 data-category="<?php echo html_escape($project['category']); ?>">
					<div class="project-media">
						<img src="<?php echo base_url($project['image']); ?>"
							 alt="<?php echo html_escape($project['title']); ?>"
							 loading="lazy"
							 width="400"
							 height="225"
							 onerror="this.onerror=null;this.src='<?php echo base_url('assets/img/project-' . $projectIndex . '.svg'); ?>';">
						<span class="project-badge"><?php echo html_escape($project['category']); ?></span>
					</div>

					<div class="project-body">
						<h3 class="project-title"><?php echo html_escape($project['title']); ?></h3>
						<p class="project-summary"><?php echo html_escape($project['summary']); ?></p>
						<div class="project-tech">
							<?php foreach ($project['tech'] as $tech): ?>
								<span class="tech-tag"><?php echo html_escape($tech); ?></span>
							<?php endforeach; ?>
						</div>
						<div class="project-links">
							<a href="<?php echo html_escape($project['demo_url']); ?>"
							   class="btn btn-sm btn-primary"
							   <?php echo (strpos($project['demo_url'], 'http') === 0) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>Lihat Demo</a>
							<a href="<?php echo html_escape($project['repo_url']); ?>"
							   class="btn btn-sm btn-outline"
							   target="_blank"
							   rel="noopener noreferrer">GitHub</a>
						</div>
					</div>
				</article>
				<?php $projectIndex++; ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
