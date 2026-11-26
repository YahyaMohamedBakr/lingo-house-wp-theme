<?php
/**
 * Section 1: Hero & Immediate Conversion
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$badge       = lh_field( 'hero_badge' );
$title       = lh_field( 'hero_title' );
$subtitle    = lh_field( 'hero_subtitle' );
$email_label = lh_field( 'hero_email_label', 'Geschäftliche E-Mail-Adresse' );
$placeholder = lh_field( 'hero_email_placeholder', 'Ihre geschäftliche E-Mail-Adresse' );
$cta_text    = lh_field( 'hero_cta_text' );
$micro_trust = lh_field( 'hero_micro_trust', array() );
?>
<section id="hero" class="hero-section">
	<div class="container hero-container">
		<div class="hero-content">
			<?php if ( $badge ) : ?>
				<div class="hero-badge-wrap">
					<span class="signal-dot" aria-hidden="true"></span>
					<span class="hero-badge-text"><?php echo esc_html( $badge ); ?></span>
				</div>
			<?php endif; ?>

			<?php if ( $title ) : ?>
				<h1 class="hero-title"><?php echo esc_html( $title ); ?></h1>
			<?php endif; ?>

			<?php if ( $subtitle ) : ?>
				<p class="hero-subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>

			<form id="lh-hero-form" class="hero-cta-box" novalidate>
				<div class="hero-input-group">
					<label for="lh-hero-email" class="screen-reader-text"><?php echo esc_html( $email_label ); ?></label>
					<input
						type="email"
						id="lh-hero-email"
						name="email"
						class="hero-email-input"
						placeholder="<?php echo esc_attr( $placeholder ); ?>"
						autocomplete="email"
						required
					>
					<div class="lh-hp-wrap" aria-hidden="true">
						<label for="lh-hero-hp">Website</label>
						<input type="text" id="lh-hero-hp" name="website_url" tabindex="-1" autocomplete="off">
					</div>
					<?php if ( $cta_text ) : ?>
						<button type="submit" class="btn btn--primary hero-submit-btn">
							<span class="btn-label"><?php echo esc_html( $cta_text ); ?></span>
							<?php echo lh_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</button>
					<?php endif; ?>
				</div>
				<div id="lh-hero-feedback" class="form-feedback" role="status" aria-live="polite" hidden></div>
			</form>

			<?php if ( ! empty( $micro_trust ) && is_array( $micro_trust ) ) : ?>
				<ul class="hero-micro-trust">
					<?php foreach ( $micro_trust as $trust_item ) :
						$item_text = isset( $trust_item['item_text'] ) ? $trust_item['item_text'] : '';
						if ( ! $item_text ) {
							continue;
						}
						?>
						<li>
							<span class="micro-check" aria-hidden="true"><?php echo lh_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span><?php echo esc_html( $item_text ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</section>
