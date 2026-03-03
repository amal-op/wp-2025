<?php

/**
 * Template for displaying thumbnail of single course.
 *
 * This template is overridden by WGL team for fine customizing.
 *
 * @author   ThimPress
 * @package  Learnpress/Templates
 * @version  3.0.0
 */

/**
 * Prevent loading this file directly
 */
defined('ABSPATH') || exit();

global $post;
$media_intro_url = get_post_meta($post->ID, 'lingplus_course_media_intro', true);
$media_intro = '';

if (!has_post_thumbnail() && !$media_intro_url) {
	return;
}

if (function_exists('rwmb_meta')) {
	$media_intro = rwmb_meta('lingplus_course_media_intro', 'type=oembed');
}

?>
<div class="course-thumbnail">
	<?php
	if ($media_intro_url) {
		printf('<div class="course-media-video">%s</div>', $media_intro);
	} elseif (has_post_thumbnail()) {
		$image_title   = get_the_title( get_post_thumbnail_id() ) ? esc_attr( get_the_title( get_post_thumbnail_id() ) ) : '';
		$image_caption = get_post( get_post_thumbnail_id() ) ? esc_attr( get_post( get_post_thumbnail_id() )->post_excerpt ) : '""';
		$image_link    = wp_get_attachment_url( get_post_thumbnail_id() );
		$image         = get_the_post_thumbnail(
			$post->ID,
			apply_filters( 'single_course_image_size', 'single_course' ),
			array(
				'title' => $image_title,
				'alt'   => $image_title,
			)
		);

		echo apply_filters(
			'learn_press_single_course_image_html',
			sprintf('%s', $image),
			$post->ID
		);
	}
	?>
</div>