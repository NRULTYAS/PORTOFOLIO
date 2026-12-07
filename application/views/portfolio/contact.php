<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<section class="section" id="contact">
	<div class="container">
		<div class="section-header gs-reveal">
			<span class="section-kicker">04 // KONEKSI</span>
			<h2 class="section-title">Mari <span class="gradient-text">Terhubung</span></h2>
		</div>

		<div class="contact-grid">
			<!-- Informasi & Link Sosial -->
			<div class="glass-card contact-info gs-reveal">
				<h3 class="contact-heading">Mari Terhubung</h3>
				<p class="contact-desc">
					Terbuka untuk diskusi, kesempatan magang, atau pekerjaan sebagai Frontend Developer.
				</p>

				<div class="social-list">
					<?php foreach ($socials as $social): ?>
						<a href="<?php echo html_escape($social['url']); ?>"
						   class="social-item"
						   <?php echo (strpos($social['url'], 'http') === 0) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
							<span class="social-icon" aria-hidden="true">
								<?php if ($social['icon'] === 'github'): ?>
									<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path></svg>
								<?php elseif ($social['icon'] === 'linkedin'): ?>
									<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
								<?php elseif ($social['icon'] === 'instagram'): ?>
									<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
								<?php else: ?>
									<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
								<?php endif; ?>
							</span>
							<span class="social-meta">
								<strong><?php echo html_escape($social['label']); ?></strong>
								<small><?php echo html_escape($social['handle']); ?></small>
							</span>
						</a>
					<?php endforeach; ?>
				</div>
			</div>

			<!-- Form Kontak dengan Floating Label, Validasi Klien, & Web3Forms -->
			<form class="glass-card contact-form gs-reveal" id="contact-form" novalidate>
				<input type="hidden" name="access_key" value="<?php echo html_escape($web3forms_key); ?>">
				<input type="hidden" name="from_name" value="Portofolio Website">
				<input type="hidden" name="subject" value="Pesan baru dari portofolio">
				<input type="hidden" name="replyto" id="contact-replyto" value="">
				<input type="checkbox" name="botcheck" style="display: none;" tabindex="-1" autocomplete="off" aria-hidden="true">

				<div class="form-group">
					<input type="text" id="contact-name" name="Nama" placeholder=" " required minlength="2" autocomplete="name">
					<label for="contact-name">Nama Lengkap</label>
					<span class="field-error" id="error-name"></span>
				</div>

				<div class="form-group">
					<input type="email" id="contact-email" name="Email" placeholder=" " required autocomplete="email">
					<label for="contact-email">Alamat Email</label>
					<span class="field-error" id="error-email"></span>
				</div>

				<div class="form-group">
					<input type="text" id="contact-subject" name="Subjek" placeholder=" " required minlength="3">
					<label for="contact-subject">Subjek Pesan</label>
					<span class="field-error" id="error-subject"></span>
				</div>

				<div class="form-group form-group-message">
					<textarea id="contact-message" name="Pesan" rows="4" placeholder=" " required minlength="10"></textarea>
					<label for="contact-message">Tulis Pesan Anda</label>
					<span class="field-error" id="error-message"></span>
				</div>

				<button type="submit" class="btn btn-primary btn-full" id="contact-submit">
					<span class="btn-label">Kirim Pesan</span>
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
						<line x1="22" y1="2" x2="11" y2="13"></line>
						<polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
					</svg>
				</button>

				<div class="form-feedback" id="form-feedback" role="status" aria-live="polite"></div>
			</form>
		</div>
	</div>
</section>
