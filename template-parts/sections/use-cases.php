<?php
/**
 * Section 5: Einsatzbereiche (Use Cases)
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title = lh_field( 'usecases_title' );
$cards = lh_field( 'usecases_items', array() );

if ( empty( $cards ) || ! is_array( $cards ) ) {
	return;
}
?>
<section id="einsatzbereiche" class="section section--surface">
	<div class="container">
		<?php if ( $title ) : ?>
			<div class="section-header">
				<h2 class="section-heading"><?php echo esc_html( $title ); ?></h2>
			</div>
		<?php endif; ?>

		<div class="usecases-grid">
			<?php foreach ( $cards as $index => $card ) :
				$icon       = ! empty( $card['icon'] ) ? $card['icon'] : 'headset';
				$card_title = ! empty( $card['card_title'] ) ? $card['card_title'] : '';
				$bullets    = ! empty( $card['bullets'] ) && is_array( $card['bullets'] ) ? $card['bullets'] : array();
				$num_label  = sprintf( '%02d', $index + 1 );
				?>
				<article class="usecase-card">
					<div class="usecase-card-top">
						<div class="usecase-icon">
							<?php echo lh_icon( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
						<span class="usecase-index" aria-hidden="true"><?php echo esc_html( $num_label ); ?></span>
					</div>

					<?php if ( $card_title ) : ?>
						<h3 class="usecase-title"><?php echo esc_html( $card_title ); ?></h3>
					<?php endif; ?>

					<?php if ( ! empty( $bullets ) ) : ?>
						<ul class="usecase-list">
							<?php foreach ( $bullets as $bullet ) :
								$b_text = isset( $bullet['bullet_text'] ) ? $bullet['bullet_text'] : '';
								if ( ! $b_text ) {
									continue;
								}
								?>
								<li>
									<span class="usecase-bullet-icon" aria-hidden="true"><?php echo lh_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<span><?php echo esc_html( $b_text ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
