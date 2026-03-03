<?php
/*
 * This template can be overridden by copying it to `yourtheme[-child]/wgl-extensions/elementor/templates/wgl-courses.php`.
*/
namespace WGL_Extensions\Templates;

defined('ABSPATH') || exit; // Abort, if called directly.

use WGL_Extensions\Includes\{
    WGL_Loop_Settings,
    WGL_Elementor_Helper,
    WGL_Carousel_Settings
};
use WGL_Framework;

/**
 * WGL Elementor Tutor Courses Template
 *
 *
 * @package lingplus-core\includes\elementor
 * @author WebGeniusLab <webgeniuslab@gmail.com>
 */
class WGL_Tutor_Courses
{
    private $attributes;

    public function __construct(
        $attributes = null,
        $self = null,
        $ajax_qeury = null
    ) {
        $this->attributes = $attributes;
    }

    public function render()
    {
        $settings = $this->attributes;

        // the query
        $the_query = $this->formalize_query($settings);
        ob_start();
        ?>
            <?php
            /*
            * get settings from elementor
            */
            $course_list_column  = $settings['course_list_column'];
            $courseColumns    = (isset($settings['course_list_column']) && $settings['course_list_column']) ? (int) $settings['course_list_column'] : 3;

            do_action( 'tutor_elementor/before/course_list' );

            if ( $the_query->have_posts() ) :
                ?>
                <?php
                    $layout = isset($settings['course_list_skin']) ? $settings['course_list_skin'] : 'card';
                    $path = $courseColumns > 1 ? 'list' : 'list/grid';
                ?>
                    <?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
                        <div class="etlms-course-list-col wgl-course<?php echo (  $this->_get_item_classes($settings) );?>">
                            <?php include $this->lms_get_template( 'course/' . $path . '/' . $layout ); ?>
                        </div>
                    <?php endwhile; ?>

                <?php
            else :
                /**
                 * No course found
                 */
                tutor_load_template( 'course-none' );
            endif;

            do_action( 'tutor_elementor/after/course_list' );
            wp_reset_postdata();
            ?>
        <?php
        if ( ! is_user_logged_in() && !is_singular( 'courses' ) ) {
            tutor_load_template_from_custom_path( tutor()->path . '/views/modal/login.php', false );
        }
        $posts_html = ob_get_clean();
        $wrapper_classes = '';
        if ('carousel' === $settings['course_layout']) {
            $wrapper_classes .= ' carousel';
            $posts_html = $this->apply_carousel_settings($posts_html);
        }
        
        echo '<section class="wgl_module_tutor_courses">',
            '<div class="', tutor_container_classes() , esc_attr($wrapper_classes), ' etlms-course-list-main-wrap wgl-courses">',
                $this->_render_header_section(),
                '<div class="etlms-course-list-loop-wrap tutor-course-list tutor-grid tutor-grid-', esc_attr( $courseColumns ) , $this->_get_wrapper_classes() , '">',
                $posts_html,
                '</div>',
            '</div>';
            if ( 'yes' == $settings['course_list_pagination_settings'] ){
                echo WGL_Framework::pagination($the_query, $this->attributes['remainings_loading_alignment']);
            }
        echo '</section>';
    }

    private function _cats_class()
    {
        $p_cats = wp_get_post_terms(get_the_id(), 'course-category');
        $p_cats_class = '';
        for ($i = 0, $count = count($p_cats); $i < $count; $i++) {
            $p_cat_term = $p_cats[$i];
            $p_cats_class .= ' course-' . $p_cat_term->slug;
        }

        return $p_cats_class;
    }

    protected function _get_item_classes($attributes)
    {
        $_ = $attributes;

        $class = $this->_cats_class();
        $class .= 'carousel' === $_['course_layout'] ? ' swiper-slide' : '';

        return esc_attr($class);
    }

    protected function _get_wrapper_classes()
    {
        $_ = $this->attributes;

        $class = '';
        $class .= $_['course_layout'] === 'carousel' ? ' carousel' : '';
        if ('masonry' === $_['course_layout'] || $_['isotope_filter']) {
            $class .= ' isotope';
        }

        return esc_attr($class);
    }

    public function _render_double_headings()
    {
        $module_title = $this->attributes['course_title'] ?? '';
        $module_subtitle = $this->attributes['course_subtitle'] ?? '';

        if (!$module_title && !$module_subtitle) {
            // Bailout.
            return;
        }

        echo '<div class="item_title wgl-double-heading">';

        if ($module_subtitle) {
            echo '<div class="dblh__subtitle">', $module_subtitle, '</div>';
        }

        if ($module_title) {
            echo '<h3 class="dblh__title-wrapper">', $module_title, '</h3>';
        }

        echo '</div>';
    }

    protected function _render_filter()
    {
        $_ = $this->attributes;
        list($query_args) = WGL_Loop_Settings::buildQuery($_);
        $data_category = $query_args['tax_query'] ?? [];
        $include = $exclude = [];
        $class = $_['filter_counter_enabled'] ? ' has_filter_counter' : '';

        if ( isset($data_category[0]) ) {
            foreach ($data_category[0]['terms'] as $value) {
                $idObj = get_term_by( 'slug', $value, 'course-category' );
                $id_list[] = $idObj ? $idObj->term_id : '';
            }
            switch ($data_category[0]['operator']) {
                case 'NOT IN':
                    $exclude = implode(',', $id_list);
                    break;
                case 'IN':
                    $include = implode(',', $id_list);
                    break;
            }
        }
        $cats = get_terms( [
            'taxonomy' => 'course-category',
            'include' => $include,
            'exclude' => $exclude,
            'hide_empty' => true
        ] );
        $filter = '<div class="wgl-filter_wrapper course__filter isotope-filter'. esc_attr($class) . '">';
        $filter .= '<div class="swiper wgl-filter_swiper_wrapper">';
        $filter .= '<div class="swiper-wrapper">';
        $filter .= '<a href="#" data-filter=".wgl-course" class="swiper-slide active">'.esc_html__( 'All', 'lingplus-core' ).'<span class="filter_counter"></span></a>';
        foreach ( $cats as $cat ) {
            if ( $cat->count > 0 ) {
                $filter .= '<a class="swiper-slide" href="'.get_term_link($cat->term_id, 'course-category').'" data-filter=".course-'.$cat->slug.'">';
                $filter .= $cat->name;
                $filter .= '<span class="filter_counter"></span>';
                $filter .= '</a>';
            }
        }
        $filter .= '</div>';
        $filter .= '</div>';
        $filter .= '</div>';

        return $filter;
    }

    public function _render_header_section() {

        $_ = $this->attributes;
        $class = '';
        ob_start();
            $this->_render_double_headings();
        $double_headings = ob_get_clean();

        switch ($_['filter_alignment']) {
            case 'left':
                $class .= ' aright';
                break;
            case 'right':
                $class .= ' aleft';
                break;
            default:
                $class .= ' acenter';
                break;
        }
        $class .= $_['filter_alignment'] ? ' filter-' . $_['filter_alignment'] : '';
        $class .= !empty($double_headings) ? ' dh_enabled' : '';
        $class .= !empty($double_headings) ? ' elementor-widget-wgl-double-heading divider-yes' : '';

        if ($_['isotope_filter'] || !empty($double_headings)) {
            echo '<div class="wgl-courses_header', esc_attr($class), '">',
                !empty($double_headings) ? $double_headings : '';
                if ($_['isotope_filter'] && $_['course_layout'] != 'carousel') {
                    echo $this->_render_filter();
                }
            echo '</div>';
        }
    }
    
    public function lms_get_template( $template_path )
    {

        $template = str_replace( '.', DIRECTORY_SEPARATOR, $template_path );

		$template_dir      = apply_filters( 'wgl_lms_template_dir', WGL_CORE_PATH . 'includes/tutor' );
		$template_location = trailingslashit( $template_dir ) . "templates/{$template}.php";

        if ( file_exists( $template_location ) ) {
            return apply_filters( 'wgl_lms_get_template_path', $template_location, $template );
        }

        return function_exists('etlms_get_template') ? etlms_get_template($template_path) : '';
    }

    public function is_bundle_enabled() {
        $basename   = plugin_basename( TUTOR_COURSE_BUNDLE_FILE );
        $is_enabled = tutor_utils()->is_addon_enabled( $basename );
        return $is_enabled;
    }

    protected function formalize_query($_s)
    {

        list($query_args) = Wgl_Loop_Settings::buildQuery($_s);

        if(in_array('tutor-pro/tutor-pro.php', apply_filters('active_plugins', get_option('active_plugins'))) && $this->is_bundle_enabled() ){ 
                //plugin is activated
            $listing_postype = ['courses','course-bundle'];
        }
        else{
            $listing_postype = tutor()->course_post_type;
        }

        $query_args['post_type'] = $listing_postype;

        //* Add Page to Query
        global $paged;
        if (empty($paged)) {
            $paged = get_query_var('page') ?: 1;
        }
        $query_args['paged'] = $paged;

        return Wgl_Loop_Settings::cache_query($query_args);
    }

    protected function apply_carousel_settings($posts_html)
    {
        $this->attributes['course_list_columns_gap'] = !empty($this->attributes['course_list_columns_gap']['size']) ? $this->attributes['course_list_columns_gap'] : ['size' => '30'];
        $options = [
            'slides_per_row' => $this->attributes['course_list_column'],
            'slide_per_single'  => $this->attributes['slide_per_single'],
            'slider_infinite' => $this->attributes['slider_infinite'],
            'center_mode' => $this->attributes['center_mode'],
            'autoplay' => $this->attributes['autoplay'],
            'autoplay_speed' => $this->attributes['autoplay_speed'],
            // Pagination
            'use_pagination' => $this->attributes['use_pagination'],
            'pagination_type' => $this->attributes['pagination_type'],
            // Navigation
            'use_navigation' => $this->attributes['use_navigation'],
            'navigation_position' => $this->attributes['navigation_position'] ?? '',
            // Responsive
            'customize_responsive' => $this->attributes['customize_responsive'],
            'widescreen_breakpoint' => $this->attributes['widescreen_breakpoint'],
            'widescreen_slides' => $this->attributes['widescreen_slides'],
            'desktop_breakpoint' => $this->attributes['desktop_breakpoint'],
            'desktop_slides' => $this->attributes['desktop_slides'],
            'tablet_breakpoint' => $this->attributes['tablet_breakpoint'],
            'tablet_slides' => $this->attributes['tablet_slides'],
            'mobile_breakpoint' => $this->attributes['mobile_breakpoint'],
            'mobile_slides' => $this->attributes['mobile_slides'],
            'responsive_gap' => [
                'desktop_gap' => $this->attributes['course_list_columns_gap'],
                'tablet_gap' => !empty($this->attributes['course_list_columns_gap_tablet']['size']) ? $this->attributes['course_list_columns_gap_tablet'] : $this->attributes['course_list_columns_gap'],
                'mobile_gap' => !empty($this->attributes['course_list_columns_gap_mobile']['size']) ? $this->attributes['course_list_columns_gap_mobile'] : $this->attributes['course_list_columns_gap'],
            ],
        ];

        return WGL_Carousel_Settings::init($options, $posts_html);
    }
}
