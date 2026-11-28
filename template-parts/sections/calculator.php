<?php
/**
 * Homepage Section 6: Angebotskalkulation & Flexibler Beispiel-Rechner (#F4F7FB)
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$section_title = lh_field( 'calc_section_title' );
$factors       = lh_field( 'calc_factors', array() );
$calc_note     = lh_field( 'calc_note' );
$enable_calc   = (bool) lh_field( 'calc_enable_interactive', true );

$badge_text    = lh_field( 'calc_example_badge', 'Beispiel' );
$formula_head  = lh_field( 'calc_formula_heading' );
$formula_disp  = lh_field( 'calc_formula_display' );
$tickets_lbl   = lh_field( 'calc_tickets_label' );
$t_min         = max( 50, (int) lh_field( 'calc_tickets_min', 100 ) );
$t_max         = max( $t_min + 100, (int) lh_field( 'calc_tickets_max', 5000 ) );
$t_step        = max( 10, (int) lh_field( 'calc_tickets_step', 50 ) );
$t_default     = min( $t_max, max( $t_min, (int) lh_field( 'calc_tickets_default', 500 ) ) );
$t_unit        = lh_field( 'calc_tickets_unit', 'Tickets' );
$modes_lbl     = lh_field( 'calc_modes_label' );
$modes         = lh_field( 'calc_modes', array() );
$channels_lbl  = lh_field( 'calc_channels_label' );
$channels      = lh_field( 'calc_channels', array() );
$res_hrs_lbl   = lh_field( 'calc_result_hours_label' );
$res_fte_lbl   = lh_field( 'calc_result_fte_label' );
$res_cost_lbl  = lh_field( 'calc_result_cost_label' );
$disclaimer    = lh_field( 'calc_disclaimer' );
$cta_text      = lh_field( 'calc_cta_text' );
$cta_url       = lh_safe_url( lh_field( 'calc_cta_url', lh_page_url( 'erstgespraech-buchen' ) ), lh_page_url( 'erstgespraech-buchen' ) );
?>
<section id="kalkulation" class="section section--surface">
	<div class="container">
		<?php if ( $section_title ) : ?>
			<div class="section-header">
				<h2 class="section-heading"><?php echo esc_html( $section_title ); ?></h2>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $factors ) && is_array( $factors ) ) : ?>
			<div class="grid-3">
				<?php foreach ( $factors as $factor ) :
					$icon   = ! empty( $factor['icon'] ) ? $factor['icon'] : 'sliders';
					$ftitle = ! empty( $factor['title'] ) ? $factor['title'] : '';
					$ftext  = ! empty( $factor['text'] ) ? $factor['text'] : '';
					?>
					<article class="card">
						<div class="card-icon"><?php echo lh_icon( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<?php if ( $ftitle ) : ?>
							<h3 class="card-title"><?php echo esc_html( $ftitle ); ?></h3>
						<?php endif; ?>
						<?php if ( $ftext ) : ?>
							<p class="card-text"><?php echo esc_html( $ftext ); ?></p>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $calc_note ) : ?>
			<p class="calc-note-bar"><?php echo esc_html( $calc_note ); ?></p>
		<?php endif; ?>

		<?php if ( $enable_calc ) : ?>
			<div class="calc-panel" id="lh-cost-calculator">
				<div class="calc-controls">
					<?php if ( $badge_text ) : ?>
						<span class="calc-badge"><?php echo esc_html( $badge_text ); ?></span>
					<?php endif; ?>

					<!-- Tickets Slider -->
					<div>
						<div class="calc-label-row">
							<label for="lh-calc-tickets" class="calc-label"><?php echo esc_html( $tickets_lbl ); ?></label>
							<output for="lh-calc-tickets" id="lh-calc-tickets-out" class="calc-value-pill">
								<?php echo esc_html( number_format( $t_default, 0, ',', '.' ) . ' ' . $t_unit ); ?>
							</output>
						</div>
						<input
							type="range"
							id="lh-calc-tickets"
							class="calc-range-input"
							min="<?php echo esc_attr( (string) $t_min ); ?>"
							max="<?php echo esc_attr( (string) $t_max ); ?>"
							step="<?php echo esc_attr( (string) $t_step ); ?>"
							value="<?php echo esc_attr( (string) $t_default ); ?>"
						>
						<div class="calc-scale-marks" aria-hidden="true">
							<span><?php echo esc_html( number_format( $t_min, 0, ',', '.' ) . ' ' . $t_unit ); ?></span>
							<span><?php echo esc_html( number_format( (int) floor( ( $t_min + $t_max ) / 2 ), 0, ',', '.' ) . ' ' . $t_unit ); ?></span>
							<span><?php echo esc_html( number_format( $t_max, 0, ',', '.' ) . ' ' . $t_unit ); ?></span>
						</div>
					</div>

					<!-- Operating Hours Options -->
					<?php if ( ! empty( $modes ) && is_array( $modes ) ) : ?>
						<div>
							<span id="lh-calc-modes-heading" class="calc-label"><?php echo esc_html( $modes_lbl ); ?></span>
							<div class="calc-options-group" role="radiogroup" aria-labelledby="lh-calc-modes-heading">
								<?php foreach ( $modes as $idx => $mode ) :
									$mlabel  = ! empty( $mode['label'] ) ? $mode['label'] : '';
									$mfactor = isset( $mode['factor'] ) ? (float) $mode['factor'] : 1.0;
									if ( ! $mlabel ) {
										continue;
									}
									$active = ( 0 === $idx );
									?>
									<button
										type="button"
										class="calc-option-btn calc-mode-btn<?php echo $active ? ' is-active' : ''; ?>"
										role="radio"
										aria-checked="<?php echo $active ? 'true' : 'false'; ?>"
										data-label="<?php echo esc_attr( $mlabel ); ?>"
										data-factor="<?php echo esc_attr( (string) $mfactor ); ?>"
									>
										<span><?php echo esc_html( $mlabel ); ?></span>
										<span class="calc-option-factor">&times; <?php echo esc_html( number_format( $mfactor, 2, ',', '' ) ); ?></span>
									</button>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>

					<!-- Languages & Channels Options -->
					<?php if ( ! empty( $channels ) && is_array( $channels ) ) : ?>
						<div>
							<span id="lh-calc-channels-heading" class="calc-label"><?php echo esc_html( $channels_lbl ); ?></span>
							<div class="calc-options-group" role="radiogroup" aria-labelledby="lh-calc-channels-heading">
								<?php foreach ( $channels as $idx => $chan ) :
									$clabel  = ! empty( $chan['label'] ) ? $chan['label'] : '';
									$cfactor = isset( $chan['factor'] ) ? (float) $chan['factor'] : 1.0;
									if ( ! $clabel ) {
										continue;
									}
									$active = ( 0 === $idx );
									?>
									<button
										type="button"
										class="calc-option-btn calc-channel-btn<?php echo $active ? ' is-active' : ''; ?>"
										role="radio"
										aria-checked="<?php echo $active ? 'true' : 'false'; ?>"
										data-label="<?php echo esc_attr( $clabel ); ?>"
										data-factor="<?php echo esc_attr( (string) $cfactor ); ?>"
									>
										<span><?php echo esc_html( $clabel ); ?></span>
										<span class="calc-option-factor">&times; <?php echo esc_html( number_format( $cfactor, 2, ',', '' ) ); ?></span>
									</button>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>
				</div>

				<!-- Transparent Formula Output Card -->
				<div class="calc-result-card">
					<div>
						<?php if ( $formula_head ) : ?>
							<h3 class="card-title" style="color:#FFFFFF; margin-bottom:0.75rem;"><?php echo esc_html( $formula_head ); ?></h3>
						<?php endif; ?>

						<?php if ( $formula_disp ) : ?>
							<div class="calc-formula-box" id="lh-calc-formula-live">
								<?php echo esc_html( $formula_disp ); ?>
							</div>
						<?php endif; ?>

						<ul class="calc-metrics-list">
							<li class="calc-metric-row">
								<span class="calc-metric-label"><?php echo esc_html( $res_hrs_lbl ); ?></span>
								<strong class="calc-metric-val" id="lh-calc-out-hours">—</strong>
							</li>
							<li class="calc-metric-row">
								<span class="calc-metric-label"><?php echo esc_html( $res_fte_lbl ); ?></span>
								<strong class="calc-metric-val" id="lh-calc-out-fte">—</strong>
							</li>
							<li class="calc-metric-row">
								<span class="calc-metric-label"><?php echo esc_html( $res_cost_lbl ); ?></span>
								<strong class="calc-metric-val calc-metric-val--highlight" id="lh-calc-out-cost">—</strong>
							</li>
						</ul>

						<?php if ( $disclaimer ) : ?>
							<p class="calc-disclaimer"><?php echo esc_html( $disclaimer ); ?></p>
						<?php endif; ?>
					</div>

					<?php if ( $cta_text ) : ?>
						<a href="<?php echo esc_url( $cta_url ); ?>" id="lh-calc-apply-link" class="btn btn--light btn--block">
							<span><?php echo esc_html( $cta_text ); ?></span>
							<?php echo lh_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
