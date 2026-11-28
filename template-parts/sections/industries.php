<?php
/**
 * Homepage Section 5: Branchen / Für Ihre Zielgruppe (3 Cards, #FFFFFF)
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title = lh_field( 'industries_title' );
$cards = lh_field( 'industries_cards', array() );

if ( empty( $cards ) || ! is_array( $cards ) ) {
	return;
}
?>
<section id="branchen" class="section section--white">
	<div class="container">
		<?php if ( $title ) : ?>
			<div class="section-header">
				<h2 class="section-heading"><?php echo esc_html( $title ); ?></h2>
			</div>
		<?php endif; ?>

		<div class="grid-3">
			<?php foreach ( $cards as $card ) :
				$icon    = ! empty( $card['icon'] ) ? $card['icon'] : 'shopping';
				$ctitle  = ! empty( $card['title'] ) ? $card['title'] : '';
				$example = ! empty( $card['example_text'] ) ? $card['example_text'] : '';
				?>
				<article class="card">
					<div class="card-icon"><?php echo lh_icon( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<?php if ( $ctitle ) : ?>
						<h3 class="card-title"><?php echo esc_html( $ctitle ); ?></h3>
					<?php endif; ?>
					<?php if ( $example ) : ?>
						<p class="card-example"><?php echo esc_html( $example ); ?></p>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
