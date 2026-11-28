<?php
/**
 * Footer Template Part (Impressum, Datenschutz, Cookie-Richtlinie, Kontakt on every page)
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tagline   = lh_option( 'footer_company_tagline', '' );
$copyright = lh_option( 'footer_copyright', '' );
?>
<footer id="colophon" class="site-footer">
	<div class="container footer-inner">
		<div class="footer-brand-col">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-link" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<?php echo lh_logo_html( 'light' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
			<?php if ( $tagline ) : ?>
				<p class="footer-tagline"><?php echo esc_html( $tagline ); ?></p>
			<?php endif; ?>
		</div>

		<div class="footer-meta-col">
			<?php if ( has_nav_menu( 'footer_legal' ) ) : ?>
				<?php
				wp_nav_menu( array(
					'theme_location'       => 'footer_legal',
					'container'            => 'nav',
					'container_class'      => 'footer-legal-nav',
					'container_aria_label' => __( 'Rechtliches und Kontakt', 'lingohouse' ),
					'menu_id'              => 'footer-legal-menu',
					'menu_class'           => 'footer-legal-list',
					'fallback_cb'          => false,
					'depth'                => 1,
				) );
				?>
			<?php endif; ?>

			<?php if ( $copyright ) : ?>
				<p class="footer-copyright"><?php echo esc_html( $copyright ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</footer>
