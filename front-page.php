<?php
/**
 * Front Page Template (9-Section Nearshore CX Conversion Architecture)
 *
 * @package LingoHouse
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

get_template_part( 'template-parts/sections/hero' );
get_template_part( 'template-parts/sections/trust-bar' );
get_template_part( 'template-parts/sections/problem-solution' );
get_template_part( 'template-parts/sections/roi-calculator' );
get_template_part( 'template-parts/sections/use-cases' );
get_template_part( 'template-parts/sections/compliance' );
get_template_part( 'template-parts/sections/tech-stack' );
get_template_part( 'template-parts/sections/onboarding' );
get_template_part( 'template-parts/sections/cta-booking' );

get_footer();
