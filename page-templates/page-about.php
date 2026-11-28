<?php
/**
 * Template Name: Über uns (About — No Personal Names or Portraits)
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$intro         = lh_field( 'about_intro' );
$loc_label     = lh_field( 'about_location_label' );
$loc_value     = lh_field( 'about_location_value' );
$promise_title = lh_field( 'about_promise_title' );
$promises      = lh_field( 'about_promises', array() );
$how_title     = lh_field( 'about_how_title' );
$how_text      = lh_field( 'about_how_text' );
$privacy_title = lh_field( 'about_privacy_title' );
$privacy_text  = lh_field( 'about_privacy_text' );
?>
<!-- 1. Page Hero (#FFFFFF) -->
<section class="page-hero section--white">
	<div class="container">
		<div class="section-header" style="margin-bottom: 0;">
			<h1 class="page-title"><?php the_title(); ?></h1>
			<?php if ( $intro ) : ?>
				<p class="section-lead"><?php echo esc_html( $intro ); ?></p>
			<?php endif; ?>
			<?php if ( $loc_value ) : ?>
				<div class="location-pill">
					<span style="color: var(--blue);"><?php echo lh_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span><?php echo esc_html( ( $loc_label ? $loc_label . ': ' : '' ) . $loc_value ); ?></span>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

<!-- 2. Unser Versprechen (#F4F7FB) -->
<?php if ( ! empty( $promises ) && is_array( $promises ) ) : ?>
<section class="section section--surface">
	<div class="container">
		<?php if ( $promise_title ) : ?>
			<div class="section-header">
				<h2 class="section-heading"><?php echo esc_html( $promise_title ); ?></h2>
			</div>
		<?php endif; ?>

		<div class="grid-3">
			<?php foreach ( $promises as $item ) :
				$icon   = ! empty( $item['icon'] ) ? $item['icon'] : 'check';
				$ptitle = ! empty( $item['title'] ) ? $item['title'] : '';
				$ptext  = ! empty( $item['text'] ) ? $item['text'] : '';
				?>
				<article class="card">
					<div class="card-icon"><?php echo lh_icon( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<?php if ( $ptitle ) : ?>
						<h3 class="card-title"><?php echo esc_html( $ptitle ); ?></h3>
					<?php endif; ?>
					<?php if ( $ptext ) : ?>
						<p class="card-text"><?php echo esc_html( $ptext ); ?></p>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- 3. Wie wir arbeiten & Datenschutz (#FFFFFF) -->
<section class="section section--white">
	<div class="container">
		<div class="grid-2">
			<article class="card">
				<div class="card-icon"><?php echo lh_icon( 'bar-chart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php if ( $how_title ) : ?>
					<h2 class="card-title" style="font-size: 1.4rem; margin-bottom: 0.75rem;"><?php echo esc_html( $how_title ); ?></h2>
				<?php endif; ?>
				<?php if ( $how_text ) : ?>
					<p class="card-text"><?php echo esc_html( $how_text ); ?></p>
				<?php endif; ?>
			</article>

			<article class="card">
				<div class="card-icon"><?php echo lh_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php if ( $privacy_title ) : ?>
					<h2 class="card-title" style="font-size: 1.4rem; margin-bottom: 0.75rem;"><?php echo esc_html( $privacy_title ); ?></h2>
				<?php endif; ?>
				<?php if ( $privacy_text ) : ?>
					<p class="card-text"><?php echo esc_html( $privacy_text ); ?></p>
				<?php endif; ?>
			</article>
		</div>
	</div>
</section>

<!-- 4. Bottom Navy CTA (#0B2A4A) -->
<?php
if ( lh_field( 'about_show_cta', true ) ) {
	get_template_part( 'template-parts/sections/bottom-cta' );
}

get_footer();
