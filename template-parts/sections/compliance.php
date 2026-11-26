<?php
/**
 * Section 6: Compliance & Technische Infrastruktur
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title   = lh_field( 'compliance_title' );
$columns = lh_field( 'compliance_items', array() );

if ( empty( $columns ) || ! is_array( $columns ) ) {
	return;
}
?>
<section id="compliance" class="section section--navy">
	<div class="container">
		<?php if ( $title ) : ?>
			<div class="section-header section-header--dark">
				<h2 class="section-heading section-heading--light"><?php echo esc_html( $title ); ?></h2>
			</div>
		<?php endif; ?>

		<div class="compliance-grid">
			<?php foreach ( $columns as $col ) :
				$icon      = ! empty( $col['icon'] ) ? $col['icon'] : 'lock';
				$col_title = ! empty( $col['col_title'] ) ? $col['col_title'] : '';
				$col_text  = ! empty( $col['col_text'] ) ? $col['col_text'] : '';
				?>
				<article class="compliance-card">
					<div class="compliance-icon">
						<?php echo lh_icon( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
					<?php if ( $col_title ) : ?>
						<h3 class="compliance-title"><?php echo esc_html( $col_title ); ?></h3>
					<?php endif; ?>
					<?php if ( $col_text ) : ?>
						<p class="compliance-text"><?php echo esc_html( $col_text ); ?></p>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
