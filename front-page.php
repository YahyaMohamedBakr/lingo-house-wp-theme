<?php
/**
 * Front Page Template (Startseite — Client Specification v2)
 * Strictly alternates #FFFFFF and #F4F7FB section backgrounds.
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

get_template_part( 'template-parts/sections/hero' );
get_template_part( 'template-parts/sections/pilot' );
get_template_part( 'template-parts/sections/workflow' );
get_template_part( 'template-parts/sections/services-preview' );
get_template_part( 'template-parts/sections/industries' );
get_template_part( 'template-parts/sections/calculator' );
get_template_part( 'template-parts/sections/why-us' );

if ( lh_field( 'home_show_faq', true ) ) {
	get_template_part( 'template-parts/sections/faq-accordion', null, array( 'bg_class' => 'section--surface' ) );
}

if ( lh_field( 'home_show_bottom_cta', true ) ) {
	get_template_part( 'template-parts/sections/bottom-cta' );
}

get_footer();
