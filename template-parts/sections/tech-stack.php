<?php
/**
 * Section 7: Tool-Readiness (Tech-Stack)
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title = lh_field( 'tools_title' );
$tools = lh_field( 'tools_items', array() );

if ( empty( $tools ) || ! is_array( $tools ) ) {
	return;
}
?>
<section id="integrationen" class="tools-section" aria-label="<?php echo esc_attr( $title ); ?>">
	<div class="container">
		<?php if ( $title ) : ?>
			<p class="tools-heading"><?php echo esc_html( $title ); ?></p>
		<?php endif; ?>

		<ul class="tools-logo-strip">
			<?php foreach ( $tools as $tool ) :
				$name     = ! empty( $tool['tool_name'] ) ? $tool['tool_name'] : '';
				$svg_slug = ! empty( $tool['tool_svg_slug'] ) ? sanitize_key( $tool['tool_svg_slug'] ) : '';
				$img_id   = ! empty( $tool['tool_logo_image'] ) ? (int) $tool['tool_logo_image'] : 0;
				?>
				<li class="tool-logo-item">
					<?php
					if ( 'custom' === $svg_slug && $img_id ) :
						$img_url = wp_get_attachment_image_url( $img_id, 'medium' );
						if ( $img_url ) :
							?>
							<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $name ); ?>" class="tool-logo-img" loading="lazy">
							<?php
						endif;
					elseif ( $svg_slug && file_exists( get_theme_file_path( 'assets/images/tools/' . $svg_slug . '.svg' ) ) ) :
						// Render crisp inline SVG or local SVG asset
						?>
						<img
							src="<?php echo esc_url( get_theme_file_uri( 'assets/images/tools/' . $svg_slug . '.svg' ) ); ?>"
							alt="<?php echo esc_attr( $name ); ?>"
							class="tool-logo-img"
							loading="lazy"
						>
					<?php elseif ( $name ) : ?>
						<span class="tool-logo-text"><?php echo esc_html( $name ); ?></span>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
