<?php
/**
 * Dismissible community popup with administrator-configurable channel links.
 *
 * @package NotesCarrier
 */
$telegram_url = trim( (string) get_theme_mod( 'notescarrier_telegram_url', 'https://t.me/notescarrier3' ) );
if ( '' === $telegram_url ) {
	$telegram_url = 'https://t.me/notescarrier3';
}
?>
<a class="telegram-float" href="<?php echo esc_url( $telegram_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Join NotesCarrier on Telegram', 'notescarrier' ); ?>">
	<span class="telegram-float__icon" aria-hidden="true">
		<svg viewBox="0 0 24 24" focusable="false">
			<path d="M21.7 4.4 18.5 19c-.2 1-.8 1.2-1.6.7l-4.5-3.3-2.2 2.1c-.2.2-.4.4-.8.4l.3-4.6 8.4-7.6c.4-.3-.1-.5-.6-.2L7.1 13.2l-4.4-1.4c-1-.3-1-1 .2-1.5L20 4.1c.8-.3 1.9.2 1.7.3Z"></path>
		</svg>
	</span>
	<span class="telegram-float__label"><?php esc_html_e( 'Join us on Telegram', 'notescarrier' ); ?></span>
</a>
<?php
if ( ! get_theme_mod( 'notescarrier_popup_enabled', true ) ) {
	return;
}

$youtube_url  = trim( (string) get_theme_mod( 'notescarrier_youtube_url', '' ) );
$delay        = min( 60, max( 0, absint( get_theme_mod( 'notescarrier_popup_delay', 6 ) ) ) );
$notification_url = notescarrier_latest_notification_url();
?>
<div class="community-popup" data-community-popup data-delay="<?php echo esc_attr( (string) $delay ); ?>" hidden>
	<div class="community-popup__dialog" role="dialog" aria-modal="true" aria-labelledby="community-popup-title" aria-describedby="community-popup-description" tabindex="-1">
		<button class="community-popup__close" type="button" data-popup-close aria-label="<?php esc_attr_e( 'Close community popup', 'notescarrier' ); ?>">
			<span aria-hidden="true">&times;</span>
		</button>
		<div class="community-popup__symbol" aria-hidden="true">
			<span class="community-popup__symbol-orbit"></span>
			<span class="community-popup__symbol-mark">n</span>
		</div>
		<p class="eyebrow"><?php esc_html_e( 'हमसे जुड़ें', 'notescarrier' ); ?></p>
		<h2 id="community-popup-title"><?php esc_html_e( 'नोट्स और परीक्षा अपडेट पाएं', 'notescarrier' ); ?></h2>
		<p class="community-popup__description" id="community-popup-description"><?php esc_html_e( 'अध्ययन सामग्री और परीक्षा-संबंधी नई सूचनाओं के लिए हमारी कम्युनिटी से जुड़ें।', 'notescarrier' ); ?></p>
		<div class="community-popup__actions">
			<?php if ( $telegram_url ) : ?>
				<a class="community-popup__action community-popup__action--telegram" href="<?php echo esc_url( $telegram_url ); ?>" target="_blank" rel="noopener noreferrer" data-popup-action>
					<span class="community-popup__action-icon" aria-hidden="true">↗</span>
					<?php esc_html_e( 'Telegram चैनल से जुड़ें', 'notescarrier' ); ?>
				</a>
			<?php endif; ?>
			<?php if ( $youtube_url ) : ?>
				<a class="community-popup__action community-popup__action--youtube" href="<?php echo esc_url( $youtube_url ); ?>" target="_blank" rel="noopener noreferrer" data-popup-action>
					<span class="community-popup__action-icon community-popup__action-icon--play" aria-hidden="true">▶</span>
					<?php esc_html_e( 'YouTube पर सब्सक्राइब करें', 'notescarrier' ); ?>
				</a>
			<?php endif; ?>
			<?php if ( ! $telegram_url && ! $youtube_url ) : ?>
				<a class="community-popup__action community-popup__action--telegram" href="<?php echo esc_url( $notification_url ); ?>" data-popup-action>
					<span class="community-popup__action-icon" aria-hidden="true">↗</span>
					<?php esc_html_e( 'ताज़ा सूचनाएँ देखें', 'notescarrier' ); ?>
				</a>
			<?php endif; ?>
		</div>
		<p class="community-popup__note" lang="hi"><?php esc_html_e( 'कम्युनिटी से जुड़ना पूरी तरह आपकी पसंद है। आप बिना जुड़े भी इस पेज को पढ़ना जारी रख सकते हैं।', 'notescarrier' ); ?></p>
	</div>
</div>
