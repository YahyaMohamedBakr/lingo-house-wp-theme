<?php
/**
 * Section 4: Interaktiver Einsparungs-Rechner (ROI-Calculator)
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title         = lh_field( 'roi_title' );
$slider_label  = lh_field( 'roi_slider_label' );
$min_fte       = max( 1, (int) lh_field( 'roi_min_fte', 1 ) );
$max_fte       = max( $min_fte + 1, (int) lh_field( 'roi_max_fte', 25 ) );
$default_fte   = min( $max_fte, max( $min_fte, (int) lh_field( 'roi_default_fte', 5 ) ) );
$unit_singular = lh_field( 'roi_unit_singular', 'Agent' );
$unit_plural   = lh_field( 'roi_unit_plural', 'Agenten' );
$mode_label    = lh_field( 'roi_mode_label' );
$modes         = lh_field( 'roi_modes', array() );
$result_label  = lh_field( 'roi_result_label' );
$result_value  = lh_field( 'roi_result_value' );
$result_sub    = lh_field( 'roi_result_subtext' );
$cta_text      = lh_field( 'roi_cta_text' );

$initial_unit  = ( 1 === $default_fte ) ? $unit_singular : $unit_plural;
$first_mode    = ( ! empty( $modes ) && ! empty( $modes[0]['mode_label'] ) ) ? $modes[0]['mode_label'] : '';
?>
<section id="rechner" class="section section--white">
	<div class="container">
		<?php if ( $title ) : ?>
			<div class="section-header">
				<h2 class="section-heading"><?php echo esc_html( $title ); ?></h2>
			</div>
		<?php endif; ?>

		<div class="roi-panel" id="lh-roi-calculator">
			<div class="roi-controls">
				<!-- Control 1: FTE Range Slider -->
				<div class="roi-control-block">
					<div class="roi-label-row">
						<label for="lh-roi-slider" class="roi-label"><?php echo esc_html( $slider_label ); ?></label>
						<output for="lh-roi-slider" id="lh-roi-fte-output" class="roi-fte-badge" aria-live="polite">
							<?php echo esc_html( $default_fte . ' ' . $initial_unit ); ?>
						</output>
					</div>

					<div class="roi-slider-wrap">
						<input
							type="range"
							id="lh-roi-slider"
							class="roi-range-input"
							min="<?php echo esc_attr( (string) $min_fte ); ?>"
							max="<?php echo esc_attr( (string) $max_fte ); ?>"
							step="1"
							value="<?php echo esc_attr( (string) $default_fte ); ?>"
						>
						<div class="roi-scale-marks" aria-hidden="true">
							<span><?php echo esc_html( $min_fte . ' ' . $unit_singular ); ?></span>
							<span><?php echo esc_html( (string) floor( ( $min_fte + $max_fte ) / 2 ) . ' ' . $unit_plural ); ?></span>
							<span><?php echo esc_html( $max_fte . ' ' . $unit_plural ); ?></span>
						</div>
					</div>
				</div>

				<!-- Control 2: Operating Mode Selector -->
				<?php if ( ! empty( $modes ) && is_array( $modes ) ) : ?>
					<div class="roi-control-block">
						<span id="lh-roi-mode-heading" class="roi-label"><?php echo esc_html( $mode_label ); ?></span>
						<div class="roi-mode-group" role="radiogroup" aria-labelledby="lh-roi-mode-heading">
							<?php foreach ( $modes as $idx => $mode ) :
								$m_label = isset( $mode['mode_label'] ) ? $mode['mode_label'] : '';
								if ( ! $m_label ) {
									continue;
								}
								$is_active = ( 0 === $idx );
								?>
								<button
									type="button"
									class="roi-mode-btn<?php echo $is_active ? ' is-active' : ''; ?>"
									role="radio"
									aria-checked="<?php echo $is_active ? 'true' : 'false'; ?>"
									data-mode-label="<?php echo esc_attr( $m_label ); ?>"
								>
									<?php echo esc_html( $m_label ); ?>
								</button>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>

			<!-- Dynamic Output Card -->
			<div class="roi-result-card">
				<div class="roi-result-top">
					<?php if ( $result_label ) : ?>
						<span class="roi-result-kicker"><?php echo esc_html( $result_label ); ?></span>
					<?php endif; ?>

					<div class="roi-selection-summary" id="lh-roi-selection-summary" aria-live="polite">
						<?php echo esc_html( $default_fte . ' ' . $initial_unit . ( $first_mode ? ' · ' . $first_mode : '' ) ); ?>
					</div>

					<?php if ( $result_value ) : ?>
						<div class="roi-result-metric"><?php echo esc_html( $result_value ); ?></div>
					<?php endif; ?>

					<?php if ( $result_sub ) : ?>
						<p class="roi-result-subtext"><?php echo esc_html( $result_sub ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( $cta_text ) : ?>
					<a href="#termin" id="lh-roi-apply-btn" class="btn btn--primary btn--block roi-apply-btn">
						<span><?php echo esc_html( $cta_text ); ?></span>
						<?php echo lh_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
