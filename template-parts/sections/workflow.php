<?php
/**
 * Homepage Section 3: So arbeiten wir zusammen (3 Circles Diagram + 3 Numbered Steps, #FFFFFF)
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title   = lh_field( 'workflow_title' );
$circles = lh_field( 'workflow_circles', array() );
$steps   = lh_field( 'workflow_steps', array() );

if ( empty( $steps ) && empty( $circles ) ) {
	return;
}
?>
<section id="zusammenarbeit" class="section section--white">
	<div class="container">
		<?php if ( $title ) : ?>
			<div class="section-header">
				<h2 class="section-heading"><?php echo esc_html( $title ); ?></h2>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $circles ) && is_array( $circles ) ) : ?>
			<div class="workflow-diagram" aria-label="<?php echo esc_attr( $title ); ?>">
				<?php foreach ( $circles as $idx => $circle ) :
					$icon = ! empty( $circle['icon'] ) ? $circle['icon'] : 'calendar';
					$word = ! empty( $circle['word'] ) ? $circle['word'] : '';
					if ( $idx > 0 ) : ?>
						<span class="workflow-arrow" aria-hidden="true">
							<?php echo lh_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
					<?php endif; ?>
					<div class="workflow-circle-node">
						<span class="workflow-circle-icon"><?php echo lh_icon( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<?php if ( $word ) : ?>
							<span class="workflow-circle-word"><?php echo esc_html( $word ); ?></span>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $steps ) && is_array( $steps ) ) : ?>
			<div class="grid-3">
				<?php foreach ( $steps as $idx => $step ) :
					$num    = ! empty( $step['step_number'] ) ? $step['step_number'] : (string) ( $idx + 1 );
					$stitle = ! empty( $step['title'] ) ? $step['title'] : '';
					$stext  = ! empty( $step['text'] ) ? $step['text'] : '';
					?>
					<article class="step-card">
						<span class="step-num-badge" aria-hidden="true"><?php echo esc_html( $num ); ?></span>
						<?php if ( $stitle ) : ?>
							<h3 class="card-title"><?php echo esc_html( $stitle ); ?></h3>
						<?php endif; ?>
						<?php if ( $stext ) : ?>
							<p class="card-text"><?php echo esc_html( $stext ); ?></p>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
