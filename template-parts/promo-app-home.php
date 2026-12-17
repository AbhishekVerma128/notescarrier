<?php
/**
 * Homepage: NotesCarrier Android app launch promo + free courses carousel.
 *
 * @package NotesCarrier
 */

if ( ! function_exists( 'notescarrier_get_app_download_url' ) ) {
	return;
}

$nc_apk_url  = notescarrier_get_app_download_url();
$nc_site_url = notescarrier_get_app_site_url( '/' );
$nc_totals   = notescarrier_get_app_course_totals();
$nc_preview  = array_slice( notescarrier_get_app_courses(), 0, 3 );
?>
<section class="nc-app" aria-labelledby="nc-app-heading">
	<div class="container">
		<div class="nc-app__hero">
			<div class="nc-app__glow" aria-hidden="true"></div>
			<div class="nc-app__content">
				<p class="nc-app__badge"><span class="nc-dot" aria-hidden="true"></span><?php esc_html_e( 'New launch · Android App', 'notescarrier' ); ?></p>
				<h2 class="nc-app__title" id="nc-app-heading">
					<?php esc_html_e( 'NotesCarrier App is live.', 'notescarrier' ); ?>
					<span><?php esc_html_e( 'Every course is FREE.', 'notescarrier' ); ?></span>
				</h2>
				<p class="nc-app__copy"><?php esc_html_e( 'Video lectures, topic-wise PDF notes and complete exam batches — all in one app. Download now and start studying at ₹0.', 'notescarrier' ); ?></p>

				<ul class="nc-app__stats">
					<li><strong><?php echo esc_html( $nc_totals['courses'] ); ?>+</strong><span><?php esc_html_e( 'Courses', 'notescarrier' ); ?></span></li>
					<li><strong><?php echo esc_html( notescarrier_short_count( $nc_totals['videos'] ) ); ?></strong><span><?php esc_html_e( 'Videos', 'notescarrier' ); ?></span></li>
					<li><strong><?php echo esc_html( notescarrier_short_count( $nc_totals['pdfs'] ) ); ?></strong><span><?php esc_html_e( 'PDF Notes', 'notescarrier' ); ?></span></li>
					<li><strong>₹0</strong><span><?php esc_html_e( 'Price', 'notescarrier' ); ?></span></li>
				</ul>

				<div class="nc-app__actions">
					<a class="nc-app-btn nc-app-btn--download" href="<?php echo esc_url( $nc_apk_url ); ?>" download>
						<svg class="nc-app-btn__icon" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M17.6 9.48l1.84-3.18a.5.5 0 10-.87-.5l-1.86 3.22A11.4 11.4 0 0012 8c-1.7 0-3.3.37-4.71 1.02L5.43 5.8a.5.5 0 10-.87.5L6.4 9.48A10.8 10.8 0 001 18h22a10.8 10.8 0 00-5.4-8.52zM7 15.25a1.25 1.25 0 110-2.5 1.25 1.25 0 010 2.5zm10 0a1.25 1.25 0 110-2.5 1.25 1.25 0 010 2.5z"/></svg>
						<span class="nc-app-btn__text"><small><?php esc_html_e( 'Free download for', 'notescarrier' ); ?></small><?php esc_html_e( 'Android App', 'notescarrier' ); ?></span>
						<span class="nc-app-btn__arrow" aria-hidden="true">↓</span>
					</a>
					<a class="nc-app-btn nc-app-btn--ghost" href="<?php echo esc_url( $nc_site_url ); ?>" target="_blank" rel="noopener">
						<?php esc_html_e( 'Study on web', 'notescarrier' ); ?> <span aria-hidden="true">↗</span>
					</a>
				</div>
				<p class="nc-app__note"><?php esc_html_e( 'Direct APK · Allow "Install unknown apps" once if your phone asks.', 'notescarrier' ); ?></p>
			</div>

			<div class="nc-app__visual" aria-hidden="true">
				<div class="nc-phone">
					<div class="nc-phone__notch"></div>
					<div class="nc-phone__screen">
						<div class="nc-phone__top">
							<span class="nc-phone__logo">NC</span>
							<span class="nc-phone__brand">NotesCarrier</span>
							<span class="nc-phone__pill"><?php esc_html_e( 'FREE', 'notescarrier' ); ?></span>
						</div>
						<div class="nc-phone__banner">
							<small><?php esc_html_e( 'All courses', 'notescarrier' ); ?></small>
							<strong>₹0</strong>
						</div>
						<?php foreach ( $nc_preview as $nc_p ) : ?>
							<div class="nc-phone__row">
								<span class="nc-phone__thumb">
									<?php if ( ! empty( $nc_p['thumbnail'] ) ) : ?>
										<img src="<?php echo esc_url( $nc_p['thumbnail'] ); ?>" alt="" loading="lazy" referrerpolicy="no-referrer" onerror="this.remove()">
									<?php endif; ?>
								</span>
								<span class="nc-phone__lines">
									<span class="nc-phone__name"><?php echo esc_html( $nc_p['title'] ); ?></span>
									<span class="nc-phone__sub">▶ <?php echo esc_html( number_format_i18n( $nc_p['total_videos'] ) ); ?> · 📄 <?php echo esc_html( number_format_i18n( $nc_p['total_pdfs'] ) ); ?></span>
								</span>
							</div>
						<?php endforeach; ?>
						<div class="nc-phone__play">▶ <?php esc_html_e( 'Continue watching', 'notescarrier' ); ?></div>
					</div>
				</div>
				<span class="nc-app__float nc-app__float--one">📄 <?php esc_html_e( 'PDF Notes', 'notescarrier' ); ?></span>
				<span class="nc-app__float nc-app__float--two">▶ <?php esc_html_e( 'HD Lectures', 'notescarrier' ); ?></span>
			</div>
		</div>

		<?php get_template_part( 'template-parts/app-courses', 'carousel', array( 'variant' => 'home' ) ); ?>
	</div>
</section>
