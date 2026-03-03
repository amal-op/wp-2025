<?php

defined('ABSPATH') || exit;

/**
 * Template for displaying related courses.
 *
 * @author WebGeniusLab
 * @package lingplus\templates\learnpress
 * @since 1.0.0
 */

use WGL_Extensions\Templates\WGL_Courses;

if (
    !WGL_Framework::get_option('learnpress_related_posts')
    || !class_exists('Lingplus_Core')
    || !class_exists('\Elementor\Plugin')
) {
    return;
}

$related_columns = WGL_Framework::get_option('learnpress_column_r') ?: 3;
$related_items = WGL_Framework::get_option('learnpress_number_r') ?: 3;

$taxonomies = [];
$count = 0;

$cats = get_the_terms(get_the_id(), 'course_category') ?: [];
foreach ($cats as $cat) {
    $taxonomies[] = 'course_category:' . $cat->slug;
    if ($count < $related_items) $count += get_term_by('slug', $cat->slug, $cat->taxonomy)->count;
}
if ($count < 2) {
    return; // abort if no any related courses
}

$atts = [
    // General
    'course_layout' => 'carousel',
    'grid_columns' => $related_columns,
    'img_size_string' => '616x500',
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
    // Carousel
    'autoplay' => true,
    'autoplay_speed' => 5000,
    'slider_infinite' => false,
    'slide_per_single' => 1,
    'variable_width' => '',
    'center_mode' => '',
    'center_info' => '',
    'fade_animation' => false,
    // Carousel Pagination
    'use_pagination' => false,
    'pagination_type' => 'circle',
    // Carousel Navigation
    'use_navigation' => '',
    'navigation_position' => '',
    // Carousel Responsive
    'customize_responsive' => true,
    'widescreen_breakpoint' => 1601,
    'widescreen_slides' => '',
    'desktop_breakpoint' => 1201,
    'tablet_slides' => '',
    'tablet_breakpoint' => 768,
    'desktop_slides' => '',
    'mobile_breakpoint' => 280,
    'mobile_slides' => '',
    // Query
    'number_of_posts' => $related_items,
    'taxonomies' => $taxonomies,
    'by_posts' => [$post->post_name => $post->post_title], //* exclude current post
    'exclude_any' => 'true',
    'order_by' => 'rand',
    // Extra
    'caller' => 'related',
];

// Render ?>
<div class="related-courses">
    <div class="lingplus_module_title">
        <h4><?php
            esc_html_e('Related Courses', 'lingplus');
        ?></h4>
    </div><?php
    (new WGL_Courses($atts))->render(); ?>
</div><?php
