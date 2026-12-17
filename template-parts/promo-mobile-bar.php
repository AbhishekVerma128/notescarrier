<?php
/**
 * Mobile sticky bottom bar: NotesCarrier Android app download.
 *
 * @package NotesCarrier
 */

if ( ! function_exists( 'notescarrier_get_app_download_url' ) ) {
	return;
}
$nc_apk_url = notescarrier_get_app_download_url();
?>
<div id="nc-mobile-lms-bar" class="nc-mobile-bar nc-mobile-bar--app" role="complementary" aria-label="<?php esc_attr_e( 'Download the NotesCarrier app', 'notescarrier' ); ?>" style="display:none;">
	<div class="nc-mobile-bar__inner">
		<div class="nc-mobile-bar__text">
			<span class="nc-mobile-bar__appicon" aria-hidden="true">NC</span>
			<div class="nc-mobile-bar__info">
				<strong><?php esc_html_e( 'NotesCarrier App', 'notescarrier' ); ?></strong>
				<span><?php esc_html_e( 'All courses FREE · Videos + PDFs', 'notescarrier' ); ?></span>
			</div>
		</div>
		<div class="nc-mobile-bar__actions">
			<a class="nc-mobile-bar__btn" href="<?php echo esc_url( $nc_apk_url ); ?>" download>
				<?php esc_html_e( 'Download', 'notescarrier' ); ?>
				<span aria-hidden="true">↓</span>
			</a>
			<button type="button" class="nc-mobile-bar__close" id="nc-close-mobile-bar" aria-label="<?php esc_attr_e( 'Close app download bar', 'notescarrier' ); ?>">
				<span aria-hidden="true">&times;</span>
			</button>
		</div>
	</div>
</div>
<script>
(function() {
	if (typeof window === "undefined" || typeof sessionStorage === "undefined") return;
	if (sessionStorage.getItem("nc_app_bar_dismissed")) return;
	var bar = document.getElementById("nc-mobile-lms-bar");
	if (bar && window.innerWidth <= 768) {
		bar.style.display = "block";
		document.body.classList.add("has-nc-mobile-bar");
	}
	var closeBtn = document.getElementById("nc-close-mobile-bar");
	if (closeBtn && bar) {
		closeBtn.addEventListener("click", function() {
			bar.style.display = "none";
			document.body.classList.remove("has-nc-mobile-bar");
			sessionStorage.setItem("nc_app_bar_dismissed", "1");
		});
	}
})();
</script>
