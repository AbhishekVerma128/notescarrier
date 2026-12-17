<?php
/**
 * Article: compact NotesCarrier app download card + free courses carousel.
 *
 * @package NotesCarrier
 */

if ( ! function_exists( 'notescarrier_get_app_download_url' ) ) {
	return;
}

$nc_apk_url  = notescarrier_get_app_download_url();
$nc_site_url = notescarrier_get_app_site_url( '/' );
$nc_totals   = notescarrier_get_app_course_totals();
?>
<section class="nc-app-article" aria-labelledby="nc-app-article-heading">
	<div class="nc-app-card">
		<div class="nc-app-card__icon" aria-hidden="true">NC</div>
		<div class="nc-app-card__text">
			<p class="nc-app-card__badge"><span class="nc-dot" aria-hidden="true"></span><?php esc_html_e( 'New · Android App', 'notescarrier' ); ?></p>
			<h2 class="nc-app-card__title" id="nc-app-article-heading"><?php esc_html_e( 'Get the NotesCarrier App — all courses FREE', 'notescarrier' ); ?></h2>
			<p class="nc-app-card__copy">
				<?php
				printf(
					/* translators: 1: course count, 2: video count, 3: pdf count. */
					esc_html__( '%1$s+ courses · %2$s videos · %3$s PDF notes, at ₹0.', 'notescarrier' ),
					esc_html( $nc_totals['courses'] ),
					esc_html( notescarrier_short_count( $nc_totals['videos'] ) ),
					esc_html( notescarrier_short_count( $nc_totals['pdfs'] ) )
				);
				?>
			</p>
		</div>
		<div class="nc-app-card__actions">
			<a class="nc-app-btn nc-app-btn--download nc-app-btn--sm" href="<?php echo esc_url( $nc_apk_url ); ?>" download>
				<span><?php esc_html_e( 'Download App', 'notescarrier' ); ?></span>
				<span class="nc-app-btn__arrow" aria-hidden="true">↓</span>
			</a>
			<a class="nc-app-card__web" href="<?php echo esc_url( $nc_site_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'or study on web ↗', 'notescarrier' ); ?></a>
		</div>
	</div>

	<?php get_template_part( 'template-parts/app-courses', 'carousel', array( 'variant' => 'article', 'heading_id' => 'nc-courses-heading-article' ) ); ?>
</section>
