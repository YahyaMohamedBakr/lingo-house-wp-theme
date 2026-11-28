<?php
/**
 * Homepage Section 7: Warum Lingo House (3 Cards, #FFFFFF)
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title = lh_field( 'why_title' );
$cards = lh_field( 'why_cards', array() );

if ( empty( $cards ) || ! is_array( $cards ) ) {
	return;
}
?>
<section id="vorteile" class="section section--white">
	<div class="container">
		<?php if ( $title ) : ?>
			<div class="section-header">
				<h2 class="section-heading"><?php echo esc_html( $title ); ?></h2>
			</div>
		<?php endif; ?>

		<div class="grid-3">
			<?php foreach ( $cards as $card ) :
				$icon   = ! empty( $card['icon'] ) ? $card['icon'] : 'shield';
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
	</div>
</section>
