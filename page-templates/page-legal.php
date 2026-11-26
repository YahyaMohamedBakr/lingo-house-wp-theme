<?php
/**
 * Template Name: Rechtliche Seite (DSGVO / Impressum)
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$badge   = lh_field( 'legal_page_badge', 'Rechtliche Hinweise' );
$updated = lh_field( 'legal_last_updated', '' );
?>
<section class="legal-hero">
	<div class="container container--narrow">
		<?php if ( $badge ) : ?>
			<span class="badge-pill badge-pill--light"><?php echo esc_html( $badge ); ?></span>
		<?php endif; ?>
		<h1 class="legal-title"><?php the_title(); ?></h1>
		<?php if ( $updated ) : ?>
			<p class="legal-updated"><?php echo esc_html( $updated ); ?></p>
		<?php endif; ?>
	</div>
</section>

<section class="section section--white">
	<div class="container container--narrow">
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'legal-content' ); ?>>
				<?php the_content(); ?>
			</article>
		<?php endwhile; ?>
	</div>
</section>
<?php
get_footer();
