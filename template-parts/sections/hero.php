<?php
/**
 * Homepage Section 1: Hero (#FFFFFF)
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title       = lh_field( 'hero_title' );
$subtitle    = lh_field( 'hero_subtitle' );
$btn_text    = lh_field( 'hero_primary_btn_text' );
$btn_url     = lh_safe_url( lh_field( 'hero_primary_btn_url', lh_page_url( 'erstgespraech-buchen' ) ), lh_page_url( 'erstgespraech-buchen' ) );
$link_text   = lh_field( 'hero_secondary_link_text' );
$link_url    = lh_safe_url( lh_field( 'hero_secondary_link_url', lh_page_url( 'leistungen' ) ), lh_page_url( 'leistungen' ) );
$dsgvo_note  = lh_field( 'hero_dsgvo_note' );
?>
<section id="hero" class="hero-section">
	<div class="container">
		<div class="hero-content">
			<?php if ( $title ) : ?>
				<h1 class="hero-title"><?php echo esc_html( $title ); ?></h1>
			<?php endif; ?>

			<?php if ( $subtitle ) : ?>
				<p class="hero-subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>

			<div class="hero-actions">
				<?php if ( $btn_text ) : ?>
					<a href="<?php echo esc_url( $btn_url ); ?>" class="btn btn--primary">
						<span><?php echo esc_html( $btn_text ); ?></span>
						<?php echo lh_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endif; ?>

				<?php if ( $link_text ) : ?>
					<a href="<?php echo esc_url( $link_url ); ?>" class="text-link">
						<span><?php echo esc_html( $link_text ); ?></span>
						<?php echo lh_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endif; ?>
			</div>

			<?php if ( $dsgvo_note ) : ?>
				<p class="hero-dsgvo-note">
					<span class="hero-dsgvo-icon"><?php echo lh_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span><?php echo esc_html( $dsgvo_note ); ?></span>
				</p>
			<?php endif; ?>
		</div>
	</div>
</section>
