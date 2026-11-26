<?php
/**
 * Section 2: Trust Bar (Die 4 Kernfakten)
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$items = lh_field( 'trust_bar_items', array() );
if ( empty( $items ) || ! is_array( $items ) ) {
	return;
}
?>
<section id="fakten" class="trust-bar-section" aria-label="<?php esc_attr_e( 'Kernfakten', 'lingohouse' ); ?>">
	<div class="container">
		<div class="trust-bar-grid">
			<?php foreach ( $items as $item ) :
				$icon  = ! empty( $item['icon'] ) ? $item['icon'] : 'shield';
				$title = ! empty( $item['title'] ) ? $item['title'] : '';
				$text  = ! empty( $item['text'] ) ? $item['text'] : '';
				?>
				<div class="trust-bar-item">
					<div class="trust-bar-icon">
						<?php echo lh_icon( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
					<div class="trust-bar-body">
						<?php if ( $title ) : ?>
							<h2 class="trust-bar-title"><?php echo esc_html( $title ); ?></h2>
						<?php endif; ?>
						<?php if ( $text ) : ?>
							<p class="trust-bar-text"><?php echo esc_html( $text ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
