<?php
/**
 * Shared Section: Häufige Fragen für Entscheider (Accordion)
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$bg_class = ! empty( $args['bg_class'] ) ? $args['bg_class'] : 'section--surface';
$title    = lh_option( 'faq_section_title' );
$items    = lh_option( 'faq_items', array() );

if ( empty( $items ) || ! is_array( $items ) ) {
	return;
}
?>
<section id="faq" class="section <?php echo esc_attr( $bg_class ); ?>">
	<div class="container">
		<?php if ( $title ) : ?>
			<div class="section-header">
				<h2 class="section-heading"><?php echo esc_html( $title ); ?></h2>
			</div>
		<?php endif; ?>

		<div class="faq-list">
			<?php foreach ( $items as $idx => $item ) :
				$question = ! empty( $item['question'] ) ? $item['question'] : '';
				$answer   = ! empty( $item['answer'] ) ? $item['answer'] : '';
				if ( ! $question || ! $answer ) {
					continue;
				}
				$panel_id = 'lh-faq-panel-' . ( $idx + 1 );
				?>
				<div class="faq-item">
					<button
						type="button"
						class="faq-trigger"
						aria-expanded="false"
						aria-controls="<?php echo esc_attr( $panel_id ); ?>"
					>
						<span><?php echo esc_html( $question ); ?></span>
						<span class="faq-chevron" aria-hidden="true">
							<?php echo lh_icon( 'chevron-down' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
					</button>
					<div id="<?php echo esc_attr( $panel_id ); ?>" class="faq-panel" hidden>
						<p><?php echo esc_html( $answer ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
