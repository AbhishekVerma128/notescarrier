<?php
/**
 * Free courses carousel (NotesCarrier course site).
 *
 * Args: 'variant' => 'home' | 'article', 'heading_id' => string.
 *
 * @package NotesCarrier
 */

if ( ! function_exists( 'notescarrier_get_app_courses' ) ) {
	return;
}

$nc_courses = notescarrier_get_app_courses();
if ( empty( $nc_courses ) ) {
	return;
}

$nc_variant    = isset( $args['variant'] ) ? $args['variant'] : 'home';
$nc_heading_id = isset( $args['heading_id'] ) ? $args['heading_id'] : 'nc-courses-heading-' . $nc_variant;
$nc_course_url = notescarrier_get_app_site_url( '/index.php#courses' );
$nc_palettes   = array( 'indigo', 'violet', 'emerald', 'amber', 'rose', 'sky' );
?>
<div class="nc-courses nc-courses--<?php echo esc_attr( $nc_variant ); ?>" data-nc-carousel>
	<div class="nc-courses__head">
		<div>
			<p class="nc-courses__eyebrow"><span class="nc-dot" aria-hidden="true"></span><?php esc_html_e( 'Abhi sab FREE hai', 'notescarrier' ); ?></p>
			<h2 class="nc-courses__title" id="<?php echo esc_attr( $nc_heading_id ); ?>"><?php esc_html_e( 'Free Courses on NotesCarrier', 'notescarrier' ); ?></h2>
		</div>
		<div class="nc-courses__nav">
			<button type="button" class="nc-courses__arrow" data-nc-prev aria-label="<?php esc_attr_e( 'Previous courses', 'notescarrier' ); ?>">&#8592;</button>
			<button type="button" class="nc-courses__arrow" data-nc-next aria-label="<?php esc_attr_e( 'Next courses', 'notescarrier' ); ?>">&#8594;</button>
		</div>
	</div>

	<ul class="nc-courses__track" data-nc-track aria-labelledby="<?php echo esc_attr( $nc_heading_id ); ?>">
		<?php foreach ( $nc_courses as $nc_i => $nc_course ) : ?>
			<?php
			$nc_hours   = (int) floor( (int) $nc_course['total_duration'] / HOUR_IN_SECONDS );
			$nc_palette = $nc_palettes[ $nc_i % count( $nc_palettes ) ];
			?>
			<li class="nc-course-card">
				<a class="nc-course-card__link" href="<?php echo esc_url( $nc_course_url ); ?>" target="_blank" rel="noopener">
					<div class="nc-course-card__media nc-course-card__media--<?php echo esc_attr( $nc_palette ); ?>">
						<span class="nc-course-card__initial" aria-hidden="true"><?php echo esc_html( mb_substr( $nc_course['title'], 0, 1 ) ); ?></span>
						<?php if ( ! empty( $nc_course['thumbnail'] ) ) : ?>
							<img src="<?php echo esc_url( $nc_course['thumbnail'] ); ?>" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer" onerror="this.remove()">
						<?php endif; ?>
						<span class="nc-course-card__free"><?php esc_html_e( 'FREE', 'notescarrier' ); ?></span>
					</div>
					<div class="nc-course-card__body">
						<h3 class="nc-course-card__title"><?php echo esc_html( $nc_course['title'] ); ?></h3>
						<ul class="nc-course-card__meta">
							<?php if ( $nc_course['total_videos'] ) : ?>
								<li>▶ <?php echo esc_html( number_format_i18n( $nc_course['total_videos'] ) ); ?> <?php esc_html_e( 'videos', 'notescarrier' ); ?></li>
							<?php endif; ?>
							<?php if ( $nc_course['total_pdfs'] ) : ?>
								<li>📄 <?php echo esc_html( number_format_i18n( $nc_course['total_pdfs'] ) ); ?> <?php esc_html_e( 'PDFs', 'notescarrier' ); ?></li>
							<?php endif; ?>
							<?php if ( $nc_hours ) : ?>
								<li>⏱ <?php echo esc_html( number_format_i18n( $nc_hours ) ); ?>h</li>
							<?php endif; ?>
						</ul>
						<div class="nc-course-card__foot">
							<span class="nc-course-card__price"><s>₹699</s> <strong>₹0</strong></span>
							<span class="nc-course-card__cta"><?php esc_html_e( 'Start Free', 'notescarrier' ); ?> <span aria-hidden="true">→</span></span>
						</div>
					</div>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
