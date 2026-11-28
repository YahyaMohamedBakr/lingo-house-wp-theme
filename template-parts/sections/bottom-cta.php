<?php
/**
 * Shared Section: Abschluss-Banner (Navy #0B2A4A)
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title    = lh_option( 'bottom_cta_title' );
$text     = lh_option( 'bottom_cta_text' );
$btn_text = lh_option( 'bottom_cta_btn_text' );
$btn_url  = lh_safe_url( lh_option( 'bottom_cta_btn_url', lh_page_url( 'erstgespraech-buchen' ) ), lh_page_url( 'erstgespraech-buchen' ) );

if ( ! $title && ! $text ) {
	return;
}
?>
<section id="kontakt-cta" class="section section--navy">
	<div class="container bottom-cta-inner">
		<div class="bottom-cta-copy">
			<?php if ( $title ) : ?>
				<h2 class="section-heading section-heading--light"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>
			<?php if ( $text ) : ?>
				<p class="section-lead section-lead--light"><?php echo esc_html( $text ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( $btn_text ) : ?>
			<div class="bottom-cta-action">
				<a href="<?php echo esc_url( $btn_url ); ?>" class="btn btn--light">
					<span><?php echo esc_html( $btn_text ); ?></span>
					<?php echo lh_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</section>
