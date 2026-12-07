<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
	// Pemetaan label level ke panjang bar (scaleX 0..1) tanpa angka persen
	$level_scales = array(
		'Dasar'    => 0.40,
		'Menengah' => 0.65,
		'Mahir'    => 0.85,
	);
	$bar_index = 0;
?>
<section class="section" id="skills">
	<div class="container">
		<div class="section-header gs-reveal">
			<span class="section-kicker">02 // KEAHLIAN</span>
			<h2 class="section-title">Keahlian &amp; <span class="gradient-text">Teknologi</span></h2>
		</div>

		<div class="skills-grid">
			<?php foreach ($skills as $group): ?>
				<div class="glass-card skill-card gs-reveal">
					<h3 class="skill-card-title"><?php echo html_escape($group['category']); ?></h3>

					<div class="skill-list">
						<?php foreach ($group['items'] as $item): ?>
							<?php
								$level_label = isset($level_scales[$item['level']]) ? $item['level'] : 'Dasar';
								$scale_value = $level_scales[$level_label];
							?>
							<div class="skill-item">
								<div class="skill-top">
									<span class="skill-name"><?php echo html_escape($item['name']); ?></span>
									<span class="skill-level"><?php echo html_escape($level_label); ?></span>
								</div>
								<div class="skill-bar-track" aria-label="<?php echo html_escape($item['name'] . ': ' . $level_label); ?>">
									<div class="skill-bar-fill"
										 data-scale="<?php echo number_format($scale_value, 2, '.', ''); ?>"
										 data-index="<?php echo $bar_index++; ?>"></div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
