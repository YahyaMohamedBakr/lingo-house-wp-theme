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

$badge   = lh_field( 'legal_page_badge' );
$updated = lh_field( 'legal_last_updated' );
?>
<section class="page-hero section--white">
	<div class="container container--narrow">
		<?php if ( $badge ) : ?>
			<p style="font-weight: 700; color: var(--blue); margin-bottom: 0.45rem;"><?php echo esc_html( $badge ); ?></p>
		<?php endif; ?>
		<h1 class="page-title"><?php the_title(); ?></h1>
		<?php if ( $updated ) : ?>
			<p class="legal-updated"><?php echo esc_html( $updated ); ?></p>
		<?php endif; ?>
	</div>
</section>

<section class="section section--surface">
	<div class="container container--narrow">
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'legal-content card card--white' ); ?>>
				<?php the_content(); ?>
			</article>
		<?php endwhile; ?>
	</div>
</section>
<?php
get_footer();
