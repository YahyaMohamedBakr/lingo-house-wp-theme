<?php
/**
 * 404 Error Template
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="section section--white">
	<div class="container container--narrow" style="text-align:center; padding-block: 4rem;">
		<h1 class="section-heading">404 – <?php esc_html_e( 'Seite nicht gefunden', 'lingohouse' ); ?></h1>
		<p class="section-lead" style="margin-inline: auto; margin-bottom: 2rem;">
			<?php esc_html_e( 'Die angeforderte Seite existiert leider nicht oder wurde verschoben.', 'lingohouse' ); ?>
		</p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary">
			<?php esc_html_e( 'Zurück zur Startseite', 'lingohouse' ); ?>
		</a>
	</div>
</section>
<?php
get_footer();
