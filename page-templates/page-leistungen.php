<?php
/**
 * Template Name: Leistungen (Services)
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$intro          = lh_field( 'leistungen_intro' );
$channels_title = lh_field( 'leistungen_channels_title' );
$channels       = lh_field( 'leistungen_channels', array() );
$sys_title      = lh_field( 'leistungen_systems_title' );
$systems        = lh_field( 'leistungen_systems', array() );
$sys_note       = lh_field( 'leistungen_systems_note' );
$hours_title    = lh_field( 'leistungen_hours_title' );
$hours_text     = lh_field( 'leistungen_hours_text' );
$langs_title    = lh_field( 'leistungen_languages_title' );
$languages      = lh_field( 'leistungen_languages', array() );
$langtest_title = lh_field( 'leistungen_langtest_title' );
$langtest_text  = lh_field( 'leistungen_langtest_text' );
$sec_title      = lh_field( 'leistungen_security_title' );
$sec_text       = lh_field( 'leistungen_security_text' );
$avail_title    = lh_field( 'leistungen_availability_title' );
$avail_text     = lh_field( 'leistungen_availability_text' );
$start_text     = lh_field( 'leistungen_start_text' );
?>
<!-- 1. Page Hero (#FFFFFF) -->
<section class="page-hero section--white">
	<div class="container">
		<div class="section-header" style="margin-bottom:0;">
			<h1 class="page-title"><?php the_title(); ?></h1>
			<?php if ( $intro ) : ?>
				<p class="section-lead"><?php echo esc_html( $intro ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>

<!-- 2. Kanäle (#F4F7FB) -->
<?php if ( ! empty( $channels ) && is_array( $channels ) ) : ?>
<section class="section section--surface">
	<div class="container">
		<?php if ( $channels_title ) : ?>
			<div class="section-header">
				<h2 class="section-heading"><?php echo esc_html( $channels_title ); ?></h2>
			</div>
		<?php endif; ?>

		<div class="grid-2">
			<?php foreach ( $channels as $ch ) :
				$icon   = ! empty( $ch['icon'] ) ? $ch['icon'] : 'phone';
				$ctitle = ! empty( $ch['title'] ) ? $ch['title'] : '';
				$ctext  = ! empty( $ch['text'] ) ? $ch['text'] : '';
				?>
				<article class="card">
					<div class="card-icon"><?php echo lh_icon( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<?php if ( $ctitle ) : ?>
						<h3 class="card-title"><?php echo esc_html( $ctitle ); ?></h3>
					<?php endif; ?>
					<?php if ( $ctext ) : ?>
						<p class="card-text"><?php echo esc_html( $ctext ); ?></p>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- 3. Allgemeine Systemkategorien (#FFFFFF) - Ohne Logos/Markennamen -->
<?php if ( ! empty( $systems ) && is_array( $systems ) ) : ?>
<section class="section section--white">
	<div class="container">
		<?php if ( $sys_title ) : ?>
			<div class="section-header">
				<h2 class="section-heading"><?php echo esc_html( $sys_title ); ?></h2>
			</div>
		<?php endif; ?>

		<div class="grid-4">
			<?php foreach ( $systems as $sys ) :
				$icon   = ! empty( $sys['icon'] ) ? $sys['icon'] : 'layers';
				$stitle = ! empty( $sys['title'] ) ? $sys['title'] : '';
				$stext  = ! empty( $sys['text'] ) ? $sys['text'] : '';
				?>
				<article class="card">
					<div class="card-icon"><?php echo lh_icon( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<?php if ( $stitle ) : ?>
						<h3 class="card-title"><?php echo esc_html( $stitle ); ?></h3>
					<?php endif; ?>
					<?php if ( $stext ) : ?>
						<p class="card-text"><?php echo esc_html( $stext ); ?></p>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>

		<?php if ( $sys_note ) : ?>
			<p class="calc-note-bar" style="background-color: var(--surface);"><?php echo esc_html( $sys_note ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<!-- 4. Betriebszeiten (#F4F7FB) -->
<?php if ( $hours_title || $hours_text ) : ?>
<section class="section section--surface">
	<div class="container">
		<div class="card">
			<div class="card-icon"><?php echo lh_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php if ( $hours_title ) : ?>
				<h2 class="section-heading" style="font-size: clamp(1.4rem, 2.5vw, 1.85rem); margin-bottom: 0.75rem;"><?php echo esc_html( $hours_title ); ?></h2>
			<?php endif; ?>
			<?php if ( $hours_text ) : ?>
				<p class="card-text"><?php echo esc_html( $hours_text ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- 5. Sprachen & Sprachtest (#FFFFFF) -->
<section class="section section--white">
	<div class="container">
		<div class="grid-2">
			<article class="card">
				<div class="card-icon"><?php echo lh_icon( 'language' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php if ( $langs_title ) : ?>
					<h2 class="card-title" style="font-size: 1.4rem; margin-bottom: 1rem;"><?php echo esc_html( $langs_title ); ?></h2>
				<?php endif; ?>
				<?php if ( ! empty( $languages ) && is_array( $languages ) ) : ?>
					<ul class="info-list">
						<?php foreach ( $languages as $lang ) :
							$lname = ! empty( $lang['language_name'] ) ? $lang['language_name'] : '';
							$lnote = ! empty( $lang['language_note'] ) ? $lang['language_note'] : '';
							if ( ! $lname ) {
								continue;
							}
							?>
							<li>
								<span class="info-list-icon"><?php echo lh_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<span>
									<strong><?php echo esc_html( $lname ); ?></strong>
									<?php echo $lnote ? ' — ' . esc_html( $lnote ) : ''; ?>
								</span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</article>

			<article class="card">
				<div class="card-icon"><?php echo lh_icon( 'file-check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php if ( $langtest_title ) : ?>
					<h2 class="card-title" style="font-size: 1.4rem; margin-bottom: 0.75rem;"><?php echo esc_html( $langtest_title ); ?></h2>
				<?php endif; ?>
				<?php if ( $langtest_text ) : ?>
					<p class="card-text"><?php echo esc_html( $langtest_text ); ?></p>
				<?php endif; ?>
			</article>
		</div>
	</div>
</section>

<!-- 6. Sicherheit, Datenschutz & Verfügbarkeit (#F4F7FB) -->
<section class="section section--surface">
	<div class="container">
		<div class="grid-2">
			<article class="card">
				<div class="card-icon"><?php echo lh_icon( 'lock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php if ( $sec_title ) : ?>
					<h2 class="card-title" style="font-size: 1.4rem; margin-bottom: 0.75rem;"><?php echo esc_html( $sec_title ); ?></h2>
				<?php endif; ?>
				<?php if ( $sec_text ) : ?>
					<p class="card-text"><?php echo esc_html( $sec_text ); ?></p>
				<?php endif; ?>
			</article>

			<article class="card">
				<div class="card-icon"><?php echo lh_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php if ( $avail_title ) : ?>
					<h2 class="card-title" style="font-size: 1.4rem; margin-bottom: 0.75rem;"><?php echo esc_html( $avail_title ); ?></h2>
				<?php endif; ?>
				<?php if ( $avail_text ) : ?>
					<p class="card-text" style="margin-bottom: 0.75rem;"><?php echo esc_html( $avail_text ); ?></p>
				<?php endif; ?>
				<?php if ( $start_text ) : ?>
					<p class="card-text"><strong><?php echo esc_html( $start_text ); ?></strong></p>
				<?php endif; ?>
			</article>
		</div>
	</div>
</section>

<!-- 7. FAQ Accordion (#FFFFFF) -->
<?php
if ( lh_field( 'leistungen_show_faq', true ) ) {
	get_template_part( 'template-parts/sections/faq-accordion', null, array( 'bg_class' => 'section--white' ) );
}

// 8. Bottom Navy CTA (#0B2A4A)
if ( lh_field( 'leistungen_show_cta', true ) ) {
	get_template_part( 'template-parts/sections/bottom-cta' );
}

get_footer();
