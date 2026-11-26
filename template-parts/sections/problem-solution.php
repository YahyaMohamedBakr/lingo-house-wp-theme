<?php
/**
 * Section 3: Problem vs. Lösung (Der direkte Vergleich)
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title     = lh_field( 'comp_title' );
$col_left  = lh_field( 'comp_col_left' );
$col_right = lh_field( 'comp_col_right' );
$rows      = lh_field( 'comp_rows', array() );

if ( empty( $rows ) || ! is_array( $rows ) ) {
	return;
}
?>
<section id="vergleich" class="section section--surface">
	<div class="container">
		<?php if ( $title ) : ?>
			<div class="section-header">
				<h2 class="section-heading"><?php echo esc_html( $title ); ?></h2>
			</div>
		<?php endif; ?>

		<div class="comparison-wrap">
			<table class="comparison-table">
				<thead>
					<tr>
						<th scope="col" class="comp-th comp-th--status">
							<span class="comp-th-dot comp-th-dot--muted" aria-hidden="true"></span>
							<?php echo esc_html( $col_left ); ?>
						</th>
						<th scope="col" class="comp-th comp-th--solution">
							<span class="comp-th-dot comp-th-dot--brand" aria-hidden="true"></span>
							<?php echo esc_html( $col_right ); ?>
						</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $rows as $row ) :
						$challenge = isset( $row['challenge_text'] ) ? $row['challenge_text'] : '';
						$solution  = isset( $row['solution_text'] ) ? $row['solution_text'] : '';
						?>
						<tr>
							<td class="comp-td comp-td--status" data-label="<?php echo esc_attr( $col_left ); ?>">
								<span class="comp-cell-icon comp-cell-icon--minus" aria-hidden="true">
									<?php echo lh_icon( 'minus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
								<span class="comp-cell-text"><?php echo wp_kses_post( $challenge ); ?></span>
							</td>
							<td class="comp-td comp-td--solution" data-label="<?php echo esc_attr( $col_right ); ?>">
								<span class="comp-cell-icon comp-cell-icon--check" aria-hidden="true">
									<?php echo lh_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
								<span class="comp-cell-text"><?php echo wp_kses_post( $solution ); ?></span>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</section>
