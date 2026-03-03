<?php

defined( 'ABSPATH' ) || exit();

use WGL_Extensions\Templates\WGL_Courses;

/**
 * Template for displaying course content within the loop.
 *
 * This template is overridden by WGL team for fine customizing.
 *
 * @author   ThimPress
 * @package  LearnPress/Templates
 * @version  4.0.0
 */

if (!class_exists('WGL_Extensions\Templates\WGL_Courses')) {
	return;
}

$user = LP_Global::user();

$atts = [
	// General
    'course_layout' => 'grid',
    'img_size_string' => '684x500',
    'img_size_array' => '',
    'img_aspect_ratio' => '',
    'isotope_filter' => false,
    'filter_alignment' => 'left',
    'pagination' => false,
    'single_link_image' => true,
    'single_link_title' => true,
    // Appearance
    'hide_media' => false,
    'hide_tax' => false,
    'hide_tax_thumbnail' => false,
    'hide_price' => false,
    'hide_title' => false,
    'hide_instructor' => false,
    'hide_students' => true,
    'hide_lessons' => false,
    'hide_reviews' => true,
    'hide_excerpt' => true,
    'excerpt_chars' => '',
    // Query
	'excerpt_chars' => '',
	'item_tag' => 'li',
];

// Render
echo (new WGL_Courses())->_render_course_post($atts);