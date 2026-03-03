<?php
/**
 * Template default for displaying content of archive courses page.
 * If you want to override layout default, please override via hook 'learn-press/list-courses/layout', or another hook inside.
 * Override file is will be soon not support on the feature. Because it is many risks.
 *
 * @author  ThimPress
 * @package LearnPress/Templates
 * @version 4.0.2
 */

//use LearnPress\TemplateHooks\Course\ListCoursesTemplate;

defined( 'ABSPATH' ) || exit;

use WGL_Framework as Lingplus;

// Sidebar parameters
$sb = Lingplus::get_sidebar_data('learnpress_archive');
$container_class = $sb['container_class'] ?? '';
$row_class = $sb['row_class'] ?? '';
$column = $sb['column'] ?? '';

$archive_columns = Lingplus::get_option('learnpress_archive_columns') ?: 3;

do_action( 'learn-press/template-header' );

/**
 * LP Hook
 */
do_action( 'learn-press/before-main-content' );

$page_title = learn_press_page_title( false );


$term_id = get_queried_object()->term_id ?? '';
if (!empty($term_id)) {
    $return = '';
    if (is_array($term_id)) {
        $count = count($term_id);
        $i = 0;
        foreach ($term_id as $value) {
            $item = get_term_by('id', (int) $value, $tax);
            $return .= $tax . ': ' . $item->slug . (++$i !== $count ? ', ' : '');
        }
    } else {
        $return = get_term_by('id', $term_id, $tax);
        $return = $tax . ': ' . $return->slug;
    }
    $term_slug[] = $return;
    $cat = get_term_by('id', (int) $term_id, $tax);
    $cat_descr = $cat->description;
}

echo '<div class="wgl-container wgl-archive-courses_wrapper', apply_filters('lingplus/container/class', $container_class), '">';
	echo '<div class="row', apply_filters('lingplus/row/class', $row_class), '">';
		echo '<div id="main-content" class="wgl_col-', apply_filters('lingplus/column/class', $column), '">';
            
            echo '<div class="lp-main-content">';
                if ( $page_title && apply_filters( 'lp/show-archive-course/title', true ) && !empty($term_id) ) : ?>
                    <div class="courses_archive-cat">
                        <h4 class="courses_archive-cat_title"><?php echo wp_kses_post( $page_title ); ?></h4>

                        <?php
                        if (!empty($cat_descr)){
                             echo '<div class="courses_archive-cat_descr">',
                                 esc_html($cat_descr),
                            '</div>';
                        }
                        ?>
                    </div>
                <?php endif;

                echo '<div class="archive-courses columns-' . absint((int)$archive_columns) . '"">';
                    do_action( 'learn-press/list-courses/layout' );
                echo '</div>';

            echo '</div>';

        echo '</div>';

        $sb && Lingplus::render_sidebar($sb);

    echo '</div>';
echo '</div>';

/**
 * LP Hook
 */
do_action( 'learn-press/after-main-content' );

/**
 * @since 4.0.0
 *
 * @see   LP_Template_General::template_footer()
 */
do_action( 'learn-press/template-footer' );