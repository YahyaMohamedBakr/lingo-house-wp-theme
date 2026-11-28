<?php
/**
 * Homepage Section 4: Leistungen Preview (4 Cards + Link, #F4F7FB)
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title     = lh_field( 'home_services_title' );
$cards     = lh_field( 'home_services_cards', array() );
$link_text = lh_field( 'home_services_link_text' );
$link_url  = lh_safe_url( lh_field( 'home_services_link_url', lh_page_url( 'leistungen' ) ), lh_page_url( 'leistungen' ) );

if ( empty( $cards ) || ! is_array( $cards ) ) {
	return;
}
?>
<section id="leistungen" class="section section--surface">
	<div class="container">
		<?php if ( $title ) : ?>
			<div class="section-header">
				<h2 class="section-heading"><?php echo esc_html( $title ); ?></h2>
			</div>
		<?php endif; ?>

		<div class="grid-4">
			<?php foreach ( $cards as $card ) :
				$icon   = ! empty( $card['icon'] ) ? $card['icon'] : 'phone';
				$ctitle = ! empty( $card['title'] ) ? $card['title'] : '';
				$ctext  = ! empty( $card['text'] ) ? $card['text'] : '';
				?>
				<article class="card">
					<div class="card-icon"><?php echo lh_icon( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<?php if ( $ctitle ) : ?>
						<h3 class="card-title"><?php echo esc_html( $ctitle ); ?></h3>
					<?php endif; ?>
					<?php if ( $ctext ) : ?>
						<p class="card-text"><?php echo esc_html( $ctext ); ?></p>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>

		<?php if ( $link_text ) : ?>
			<div class="section-footer-link">
				<a href="<?php echo esc_url( $link_url ); ?>" class="text-link">
					<span><?php echo esc_html( $link_text ); ?></span>
					<?php echo lh_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</section>
