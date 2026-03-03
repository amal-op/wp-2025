<?php

defined( 'ABSPATH' ) || exit();

/**
 * Template for displaying course price within the loop.
 *
 * @author   WebGeniusLab
 * @package  Lingplus/templates/learnpress
 * @version  1.0
 */

$course = LP_Global::course();

// Render
echo '<span class="course-price">';
    echo wp_kses_post( $course->get_course_price_html() );
echo '</span>';
