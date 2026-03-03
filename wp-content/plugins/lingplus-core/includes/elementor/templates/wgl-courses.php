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
 * WGL Elementor Courses Template
 *
 *
 * @package lingplus-core\includes\elementor
 * @author WebGeniusLab <webgeniuslab@gmail.com>
 */
class WGL_Courses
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
        $_ = $this->attributes; // assign shorthand for attributes array
        $query = $this->formalize_query($_);
        if (!$query->have_posts()) {
            // Bailout, if nothing to render
            learn_press_display_message( __( 'Sorry, no any course found.', 'lingplus-core' ), 'error' );
            return;
        }

        echo '<section class="wgl-courses">';

        $this->_render_header_section();

        echo '<div class="wgl-courses__grid', $this->_get_wrapper_classes(), '">';

        if ('carousel' === $_['course_layout']) {
            ob_start();
        }

        while ($query->have_posts()) :
            $query->the_post();
            $this->_render_course_post($_);
        endwhile;
        wp_reset_postdata();

        if ('carousel' === $_['course_layout']) {
            $course_items = ob_get_clean();
            $course_items = $this->_apply_carousel_settings($course_items, $_);
            echo $course_items;
        }

        echo '</div>'; //* wgl-course__grid

        $this->_render_navigation_section($query);

        echo '</section>';
    }

    public function _render_course_post($attributes)
    {
        $_ = $attributes;
        $media_intro_url = get_post_meta(get_the_ID(), 'lingplus_course_media_intro', true);

        // item course tag in courses tab of user profile page.
        $tag = isset($_['item_tag']) && !empty($_['item_tag']) ? $_['item_tag'] : 'article';

        echo '<', $tag, ' class="wgl-course', $this->_get_item_classes($attributes), '">';
            echo '<div class="course__container">';

                // Featured Image
                $media_condition = !$_['hide_media'] && (has_post_thumbnail() || $media_intro_url);
                if ($media_condition) {
                    echo '<div class="course__media">';
                        echo $this->_render_featured_image($attributes);
                    echo '</div>';
                }

                echo '<div class="course__content">';

                    echo '<div class="course__content--info">';

                        // Title
                        $_['hide_tax'] || $this->_render_tax();
                        // Title
                        $_['hide_title'] || $this->_render_title($attributes);
                        // Excerpt|Content
                        $_['hide_excerpt'] || $this->_render_excerpt();
                        // Instructor
                        $_['hide_instructor'] || $this->_render_instructor();

                    echo '</div>'; // course content info

                    echo '<div class="course__content--meta">';

                        echo '<div class="course__content--meta_info">';

                            // Students
                            $_['hide_students'] || $this->_render_students();
                            // Lessons
                            $_['hide_lessons'] || $this->_render_lessons();
                            // Reviews
                            if (!$_['hide_reviews'] && class_exists('LP_Addon_Course_Review_Preload')) {
                                $this->_render_reviews();
                            }

                        echo '</div>';

                        echo '<div class="course__content--meta_info">';

                            echo (!$_['hide_price']) ? $this->_render_price_button() : '';

                        echo '</div>';

                    echo '</div>'; // course content meta

                echo '</div>'; // course content

            echo '</div>'; // course container
        echo '</', $tag, '>'; // course item

    }

    protected function formalize_query($_s)
    {
        list($query_args) = Wgl_Loop_Settings::buildQuery($_s);

        $query_args['post_type'] = 'lp_course';

        //* Add Page to Query
        global $paged;
        if (empty($paged)) {
            $paged = get_query_var('page') ?: 1;
        }
        $query_args['paged'] = $paged;

        return Wgl_Loop_Settings::cache_query($query_args);
    }

    protected function _get_wrapper_classes()
    {
        $_ = $this->attributes;

        $class = ' grid-col--' . $_['grid_columns'];
        $class .= $_['course_layout'] === 'carousel' ? ' carousel' : '';
        if ('masonry' === $_['course_layout'] || $_['isotope_filter']) {
            wp_enqueue_script('imagesloaded');
            wp_enqueue_script('isotope', WGL_EXTENSIONS_ELEMENTOR_URL . 'assets/js/isotope.pkgd.min.js', ['imagesloaded']);
            $class .= ' isotope';
        }

        return esc_attr($class);
    }

    protected function _get_item_classes($attributes)
    {
        $_ = $attributes;

        $class = $this->_cats_class();
        $class .= 'carousel' === $_['course_layout'] ? ' swiper-slide' : '';

        return esc_attr($class);
    }

    protected function _render_featured_image($attributes)
    {
        $_ = $attributes;
        $featured_image = '';
        $thumb_id = get_post_thumbnail_id(get_the_ID());
        $media_intro_url = get_post_meta(get_the_ID(), 'lingplus_course_media_intro', true);

        $image_full_size = wp_get_attachment_image_src($thumb_id, 'full');
        $attachment_url = !empty($image_full_size[0]) ? $image_full_size[0] : '';
        $thumb_alt = trim(strip_tags(get_post_meta($thumb_id, '_wp_attachment_image_alt', true)));

        $img_size_array = $_['img_size_array'] ?? '';
        $img_size_string = $_['img_size_string'] ?? '';
        $img_aspect_ratio = $_['img_aspect_ratio'] ?? '';

        $image_dims = WGL_Elementor_Helper::get_image_dimensions($img_size_array ?: $img_size_string, $img_aspect_ratio);

        if (null == $image_dims) {
            return;
        }

        $wgl_featured_image_url = aq_resize($attachment_url, $image_dims['width'], $image_dims['height'], true, true, true);

        if (!$wgl_featured_image_url) {
            $wgl_featured_image_url = $attachment_url;
        }

        if ($media_intro_url) {
            if (has_post_thumbnail()) {
                $featured_image .= '<div class="wgl-video_popup with_image">';
                $featured_image .= '<div class="videobox_content">';
                    $featured_image .= '<div class="videobox_background">';
                        $featured_image .= '<img src="' . esc_url($wgl_featured_image_url) . '" alt="' . esc_attr($thumb_alt) . '">';
                    $featured_image .= '</div>';

                    $featured_image .= '<div class="videobox_link_wrapper">';

                    $lightbox_url = \Elementor\Embed::get_embed_url( $media_intro_url, [], [] );

                    $lightbox_options = [
                        'type' => 'video',
                        'url' => $lightbox_url,
                        'modalOptions' => [
                            'id' => 'elementor-lightbox-' . uniqid(),
                        ],
                    ];

                    $this->add_render_attribute( 'video-lightbox', [
                        'class' => 'videobox_link videobox',
                        'data-elementor-open-lightbox' => 'yes',
                        'data-elementor-lightbox' =>  wp_json_encode( $lightbox_options ),
                    ] );

                    $featured_image .= '<div ' . $this->get_render_attribute_string( 'video-lightbox' ) . '>';
                        $featured_image .= '<svg class="videobox_icon" width="33%" height="33%" viewBox="0 0 232 232"><path d="M203,99L49,2.3c-4.5-2.7-10.2-2.2-14.5-2.2 c-17.1,0-17,13-17,16.6v199c0,2.8-0.07,16.6,17,16.6c4.3,0,10,0.4,14.5-2.2 l154-97c12.7-7.5,10.5-16.5,10.5-16.5S216,107,204,100z"/></svg>';
                    $featured_image .= '</div>';
                    $featured_image .= '</div>';

                $featured_image .= '</div>'; // videobox_content
                $featured_image .= '</div>';
            } else {
                $featured_image .= '<div class="course__media-video">';
                $featured_image .= rwmb_meta('lingplus_course_media_intro', 'type=oembed');
                $featured_image .= '</div>';
            }
        } else {
            $featured_image .= $_['single_link_image'] ? '<a class="course__media-link" href="' . esc_url(get_permalink()) . '">' : '';
            $featured_image .= '<img src="' . esc_url($wgl_featured_image_url) . '" alt="' . esc_attr($thumb_alt) . '" />';
            $featured_image .= $_['single_link_image'] ? '</a>' : '';
        }

        return $featured_image;
    }

    protected function _render_price_button()
    {
        ob_start();
        get_template_part('templates/learnpress/price');
        $button = ob_get_clean();

        return $button;
    }

    protected function _render_tax()
    {
        $postID = get_post()->ID;

        $tax_html = '';
        $terms = get_the_terms($postID, 'course_category');
        if (!empty($terms) && !is_wp_error($terms)) {
            foreach ($terms as $cat) {
                $resized_url = '';
                if(!$this->attributes['hide_tax_thumbnail']){
                    // Get thumbnail (assuming it's stored as term meta, e.g. 'category-icon-image-id')
                    $thumbnail_id = get_term_meta($cat->term_id, 'category-icon-image-id', true);
                    $full_url = $thumbnail_id ? wp_get_attachment_url($thumbnail_id) : '';
                    $alt  = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true) ?: $cat->name;
                    $resized_url = $full_url && function_exists('aq_resize') ? aq_resize(
                        $full_url,
                        '40',
                        '40',
                        true,
                        true,
                        true
                    ) : $full_url;                
                }
                $tax_html .= '<a href="' . get_term_link($cat, $cat->taxonomy) . '" rel="tag">';
                if ($resized_url){
                    $tax_html .= '<span class="category-image">';
                        $tax_html .= '<img src="'.esc_url($resized_url).'" alt="'.esc_attr($alt).'">';
                    $tax_html .= '</span>';
                }
                $tax_html .= $cat->name ;
                $tax_html .=  '</a>';
            }
        }

        if (!$tax_html) {
            //* Bailout, if nothing to render
            return;
        }

        printf('<div class="course__categories">%s</div>', $tax_html);
    }

    protected function _render_title($attributes)
    {
        $title = get_the_title();
        $_ = $attributes;

        if (!$title) {
            return;
        }

        $title_out = '';
        $title_out .= $_['single_link_title'] ? '<a class="course__media-link" href="' . esc_url(get_permalink()) . '">' : '';
        $title_out .= $title;
        $title_out .= $_['single_link_image'] ? '</a>' : '';

        printf(
            '<%1$s class="course__title">%2$s</%1$s>',
            esc_html($_['title_tag'] ?? 'h4'),
            $title_out
        );
    }

    protected function _render_excerpt()
    {
        $id = get_the_ID();
        if (has_excerpt($id)) :
            $excerpt = get_the_excerpt($id);
        else :
            $excerpt = get_the_content(null, false, $id);
        endif;

        if (!$excerpt) {
            //* Bailout, if nothing to render
            return;
        }

        $excerpt_limited = $this->attributes['excerpt_chars'] ?? true;

        $excerpt_stripped = strip_tags($excerpt);
        $excerpt = $excerpt_limited ? WGL_Framework::modifier_character($excerpt_stripped, $this->attributes['excerpt_chars']) : $excerpt;
        $excerpt = trim($excerpt);

        if ($excerpt) {
            printf('<div class="course__excerpt">%s</div>', $excerpt);
        }
    }

    protected function _render_instructor()
    {
        $course = \LP_Global::course();

        echo '<span class="course__author">',
            '<span class="author-data">',
                esc_html__( 'By', 'lingplus-core' ),
                $course->get_instructor_html(),
            '</span>',
        '</span>';
    }

    protected function _render_students()
    {
        $students = (int)learn_press_get_course()->count_students();
        $students_text = ('1' == $students) ? esc_html__('student', 'lingplus-core') : esc_html__('students', 'lingplus-core');
        printf(
            '<span class="course-students">%d %s</span>',
            $students,
            $students_text
        );
    }

    protected function _render_lessons()
    {
        $course = \LP_Global::course();
        $lessons = $course->get_items('lp_lesson', false) ? count($course->get_items('lp_lesson', false)) : 0;
        $lessons_text = ('1' == $lessons) ? esc_html__('lesson', 'lingplus-core') : esc_html__('lessons', 'lingplus-core');
        printf('<span class="course-lessons">%s %s</span>', $lessons, $lessons_text);
    }

    protected function _render_reviews()
    {
        $total_reviews = learn_press_get_course_rate_total(get_the_ID());
        $reviews_text = ('1' == $total_reviews) ? esc_html__('review', 'lingplus-core') : esc_html__('reviews', 'lingplus-core');
        $reviews_title = !empty($total_reviews) ? sprintf(_n('review is submitted', 'reviews are submitted', $total_reviews, 'lingplus-core'), number_format_i18n($total_reviews)) : esc_html__('No any reviews yet', 'lingplus-core');
        printf(
            '<span class="course-reviews" title="%1$s %2$s">%1$d %3$s</span>',
            $total_reviews,
            $reviews_title,
            $reviews_text
        );
    }

    protected function _apply_carousel_settings($course_items, $_)
    {
        $_['products_gap'] = !empty($_['products_gap']['size']) ? $_['products_gap'] : ['size' => '30'];
        $options = [
            // General
            'slides_per_row' => $_['grid_columns'],
            'autoplay' => $_['autoplay'],
            'autoplay_speed' => $_['autoplay_speed'],
            'slider_infinite' => $_['slider_infinite'],
            'slide_per_single' => $_['slide_per_single'],
            'fade_animation' => $_['fade_animation'],
            'center_mode' => $_['center_mode'],
            'adaptive_height' => true,
            // Pagination
            'use_pagination' => $_['use_pagination'],
            'pagination_type' => $_['pagination_type'],
            // Navigation
            'use_navigation' => $_['use_navigation'],
            'navigation_position' => $_['navigation_position'],
            // Responsive
            'customize_responsive' => $_['customize_responsive'],
            'widescreen_breakpoint' => $_['widescreen_breakpoint'],
            'widescreen_slides' => $_['widescreen_slides'],
            'desktop_breakpoint' => $_['desktop_breakpoint'],
            'desktop_slides' => $_['desktop_slides'],
            'tablet_breakpoint' => $_['tablet_breakpoint'],
            'tablet_slides' => $_['tablet_slides'],
            'mobile_breakpoint' => $_['mobile_breakpoint'],
            'mobile_slides' => $_['mobile_slides'],
            'responsive_gap' => [
                'desktop_gap' => $_['products_gap'],
                'tablet_gap' => !empty($_['products_gap_tablet']['size']) ? $_['products_gap_tablet'] : $_['products_gap'],
                'mobile_gap' => !empty($_['products_gap_mobile']['size']) ? $_['products_gap_mobile'] : $_['products_gap'],
            ],
        ];

        return WGL_Carousel_Settings::init($options, $course_items);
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

    protected function _render_filter()
    {
        $_ = $this->attributes;
        list($query_args) = WGL_Loop_Settings::buildQuery($_);
        $data_category = $query_args['tax_query'] ?? [];
        $include = $exclude = [];
        $class = $_['filter_counter_enabled'] ? ' has_filter_counter' : '';

        if ( isset($data_category[0]) ) {
            foreach ($data_category[0]['terms'] as $value) {
                $idObj = get_term_by( 'slug', $value, 'course_category' );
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
            'taxonomy' => 'course_category',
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
                $filter .= '<a class="swiper-slide" href="'.get_term_link($cat->term_id, 'course_category').'" data-filter=".course-'.$cat->slug.'">';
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

    private function _cats_class()
    {
        $p_cats = wp_get_post_terms(get_the_id(), 'course_category');
        $p_cats_class = '';
        for ($i = 0, $count = count($p_cats); $i < $count; $i++) {
            $p_cat_term = $p_cats[$i];
            $p_cats_class .= ' course-' . $p_cat_term->slug;
        }

        return $p_cats_class;
    }

    protected function _render_navigation_section($query)
    {
        if ($this->attributes['pagination']) {
            echo WGL_Framework::pagination($query, '');
        }
    }

    public function add_render_attribute($element, $key = null, $value = null, $overwrite = false)
    {
        if (is_array($element)) {
            foreach ($element as $element_key => $attributes) {
                $this->add_render_attribute($element_key, $attributes, null, $overwrite);
            }

            return $this;
        }

        if (is_array($key)) {
            foreach ($key as $attribute_key => $attributes) {
                $this->add_render_attribute($element, $attribute_key, $attributes, $overwrite);
            }

            return $this;
        }

        if (empty( $this->render_attributes[ $element ][ $key ] )) {
            $this->render_attributes[ $element ][ $key ] = [];
        }

        settype($value, 'array');

        if ($overwrite) {
            $this->render_attributes[ $element ][ $key ] = $value;
        } else {
            $this->render_attributes[ $element ][ $key ] = array_merge( $this->render_attributes[ $element ][ $key ], $value );
        }

        return $this;
    }

    public function get_render_attribute_string($element)
    {
        if (empty($this->render_attributes[$element])) {
            return '';
        }

        return ' ' . WGL_Framework::render_html_attributes( $this->render_attributes[ $element ] );
    }
}
