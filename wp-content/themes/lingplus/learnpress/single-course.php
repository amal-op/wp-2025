<?php
/**
 * Template for displaying content of single course.
 *
 * @author  ThimPress
 * @package LearnPress/Templates
 * @version 4.0.0
 */

defined( 'ABSPATH' ) || exit;

use WGL_Framework as Lingplus;

get_header( 'course' );

$sb = Lingplus::get_sidebar_data('learnpress_single');
$column = $sb['column'] ?? '';
$row_class = $sb['row_class'] ?? '';
$container_class = $sb['container_class'] ?? '';

//* Render
echo '<div class="wgl-container', apply_filters('lingplus/container/class', $container_class), '">';
	echo '<div class="row', apply_filters('lingplus/row/class', $row_class), '">';
		echo '<div id="main-content" class="wgl_col-', apply_filters('lingplus/column/class', $column), '">';
		echo '<div class="course_main-content">';

		while ( have_posts() ) {
			the_post();
			learn_press_get_template( 'content-single-course' );
		}

		//* Navigation
        get_template_part('templates/post/post-navigation');

		//* Related
		get_template_part('templates/learnpress/single_courses-related');

		//* Comments
        if (comments_open() || get_comments_number()) {
            comments_template();
        }

		echo '</div>'; //* #course_main-content
		echo '</div>'; //* #main-content

		$sb && Lingplus::render_sidebar($sb);

	echo '</div>';
echo '</div>';

get_footer( 'course' );
