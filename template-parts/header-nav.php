<?php
/**
 * Header Navigation Template Part
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cta_text   = lh_option( 'header_cta_text', '' );
$cta_url    = lh_safe_url( lh_option( 'header_cta_url', '#termin' ), '#termin' );
$menu_label = lh_option( 'header_mobile_menu_label', 'Menü' );

// Resolve anchor URLs cleanly on inner legal pages back to Front Page
if ( ! is_front_page() && 0 === strpos( $cta_url, '#' ) ) {
	$cta_url = home_url( '/' ) . $cta_url;
}
?>
<header id="masthead" class="site-header">
	<div class="container header-inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-link" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<?php echo lh_logo_html( 'dark' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>

		<?php if ( has_nav_menu( 'primary' ) ) : ?>
			<?php
			wp_nav_menu( array(
				'theme_location'       => 'primary',
				'container'            => 'nav',
				'container_id'         => 'site-navigation',
				'container_class'      => 'primary-nav',
				'container_aria_label' => __( 'Hauptnavigation', 'lingohouse' ),
				'menu_id'              => 'primary-menu',
				'menu_class'           => 'primary-menu',
				'fallback_cb'          => false,
				'depth'                => 1,
			) );
			?>
		<?php endif; ?>

		<div class="header-actions">
			<?php if ( $cta_text ) : ?>
				<a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn--primary btn--sm header-cta">
					<?php echo esc_html( $cta_text ); ?>
				</a>
			<?php endif; ?>

			<?php if ( has_nav_menu( 'primary' ) ) : ?>
				<button
					type="button"
					class="mobile-menu-toggle"
					aria-controls="lh-mobile-drawer"
					aria-expanded="false"
					aria-label="<?php echo esc_attr( $menu_label ); ?>"
				>
					<span class="toggle-icon-open"><?php echo lh_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="toggle-icon-close" hidden><?php echo lh_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</button>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( has_nav_menu( 'primary' ) ) : ?>
		<div id="lh-mobile-drawer" class="mobile-drawer" hidden>
			<div class="container mobile-drawer-inner">
				<?php
				wp_nav_menu( array(
					'theme_location'       => 'primary',
					'container'            => 'nav',
					'container_class'      => 'mobile-nav',
					'container_aria_label' => __( 'Mobile Navigation', 'lingohouse' ),
					'menu_id'              => 'mobile-primary-menu',
					'menu_class'           => 'mobile-menu-list',
					'fallback_cb'          => false,
					'depth'                => 1,
				) );
				?>
				<?php if ( $cta_text ) : ?>
					<a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn--primary btn--block mobile-drawer-cta">
						<?php echo esc_html( $cta_text ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>
</header>
