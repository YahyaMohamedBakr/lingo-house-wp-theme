<?php
/**
 * Section 8: Onboarding-Prozess
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title = lh_field( 'onboarding_title' );
$steps = lh_field( 'onboarding_steps', array() );

if ( empty( $steps ) || ! is_array( $steps ) ) {
	return;
}
?>
<section id="onboarding" class="section section--white">
	<div class="container">
		<?php if ( $title ) : ?>
			<div class="section-header">
				<h2 class="section-heading"><?php echo esc_html( $title ); ?></h2>
			</div>
		<?php endif; ?>

		<ol class="onboarding-steps">
			<?php foreach ( $steps as $idx => $step ) :
				$num   = ! empty( $step['step_number'] ) ? $step['step_number'] : (string) ( $idx + 1 );
				$st    = ! empty( $step['step_title'] ) ? $step['step_title'] : '';
				$sdesc = ! empty( $step['step_text'] ) ? $step['step_text'] : '';
				?>
				<li class="onboarding-step">
					<div class="step-marker-row">
						<span class="step-badge" aria-hidden="true"><?php echo esc_html( $num ); ?></span>
						<span class="step-connector" aria-hidden="true"></span>
					</div>
					<?php if ( $st ) : ?>
						<h3 class="step-title"><?php echo esc_html( $st ); ?></h3>
					<?php endif; ?>
					<?php if ( $sdesc ) : ?>
						<p class="step-text"><?php echo esc_html( $sdesc ); ?></p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
