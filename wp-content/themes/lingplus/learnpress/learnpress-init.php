<?php
defined('ABSPATH') || exit;

use WGL_Extensions\Templates\WGL_Courses;
use LearnPress\Helpers\Template;

if (!class_exists('Lingplus_LearnPress')) {
    /**
     * LearnPress plugin configuration for Lingplus theme

     * @package lingplus\learnpress
     * @author WebGeniusLab <webgeniuslab@gmail.com>
     * @since 1.0.0
     */
    class Lingplus_LearnPress
    {
        public function __construct()
        {
            if (version_compare( LEARNPRESS_VERSION,'4','>=' )) {
                $this->learnpress_plugin_configuration();
            }
        }

        public function learnpress_plugin_configuration()
        {
            add_filter('lp/course/meta-box/fields/general', [$this, 'add_extra_course_meta']);

            $this->single_page_configuration();
            $this->become_a_teacher_page_configuration();
        }

        protected function single_page_configuration()
        {
            $course = LP()->template( 'course' );
            $general = LP()->template( 'general' );

            add_filter( 'learn-press/override-templates', function(){ return true; } );

            // Remove action.
            remove_action( 'learn-press/before-main-content', $general->func( 'breadcrumb' ) );
            remove_action( 'learn-press/course-summary-sidebar', $course->func( 'course_sidebar_preview' ), 10 );
            remove_action( 'learn-press/course-summary-sidebar', $course->func( 'course_featured_review' ), 20 );
            remove_action( 'learn-press/course-summary-sidebar', $course->func( 'course_sidebar_preview' ), 10 );
            remove_action( 'learn-press/course-summary-sidebar', $course->func( 'course_featured_review' ), 20 );
            remove_action( 'learn-press/course-content-summary', $course->func( 'course_comment_template' ), 75 );
            // Remove callback function.
            $course->remove_callback( 'learn-press/course-content-summary', 'single-course/sidebar', 85 );
            $course->remove_callback( 'learn-press/course-content-summary', 'single-course/meta-secondary', 10 );
            $course->remove_callback( 'learn-press/course-content-summary', 'single-course/meta-primary', 10 );
            $course->remove_callback( 'learn-press/course-content-summary', 'single-course/title', 10 );
            // Remove hooked callable method.
            $course->remove(
                'learn-press/before-main-content',
                [ $general, 'lp-archive-courses-open' ],
                - 100
            );
            $course->remove(
                'learn-press/after-main-content',
                [ $general, 'lp-archive-courses-close' ],
                100
            );
            $course->remove(
                'learn-press/course-content-summary',
                [ $course, 'entry-content-left-open' ],
                35
            );
            $course->remove(
                'learn-press/course-content-summary',
                [ $course, 'entry-content-left-close' ],
                80
            );
            $course->remove(
                'learn-press/course-content-summary',
                [ $course, 'course-info-left-open' ],
                10
            );
            $course->remove(
                'learn-press/course-content-summary',
                [ $course, 'course-info-left-close' ],
                15
            );
            add_action('learn-press/course-content-summary', [$this, 'render_course_media_begin'], 1);
            add_action('learn-press/course-content-summary', [$this, 'render_course_meta_begin'], 3);
            add_action('learn-press/course-content-summary', [$this, 'course_title'], 7);
            add_action('learn-press/course-content-summary', [$this, 'render_course_meta_secondary'], 9);
            add_action('learn-press/course-content-summary', [$this, 'render_course_meta_end'], 11);
            add_action('learn-press/course-content-summary', [$this, 'single_course_thumbnail'], 13);
            add_action('learn-press/course-content-summary', [$this, 'render_course_media_end'], 15);
            add_filter('learn-press/course-tabs', [$this, 'rename_default_tab']);
            add_filter('learn-press/single-instructor/courses/sections', [$this, 'custom_instructor_courses_sections'], 10, 3);
            add_filter('learn-press/layout/list-courses/item/section/bottom', [$this, 'courses_meta_info_wrapper'], 10, 3);
            add_filter('learn-press/single-course/offline/section-left', [$this, 'lp_single_offline_course'], 10, 3);
            add_filter('learn-press/list-courses/related/sections', [$this, 'lp_single_offline_related'], 10, 4);
            if (
                '0' === WGL_Framework::get_option('learnpress_offline_related_posts')
                && class_exists('\LearnPress\TemplateHooks\Course\ListCoursesRelatedTemplate')
            ) {
                remove_action(
                    'learn-press/single-course/courses-related/layout',
                    [\LearnPress\TemplateHooks\Course\ListCoursesRelatedTemplate::instance(), 'layout_courses'],
                    10
                );
            }
            add_filter('learn-press/single-course/offline/sections', [$this, 'lp_single_offline_wrapper_main'], 10, 1);
            $this->course_essentials();
        }

        protected function become_a_teacher_page_configuration()
        {
            add_action('learn-press/before-become-teacher-form', [$this, 'become_teacher_form_wrapper'], 2);
        }

        /**
         * Display a course title
         */
        public function course_title()
        {
            return the_title('<h1 class="course-title">', '</h1>');
        }

        /**
         * Course media begin
         */
        public function render_course_media_begin()
        {
            echo '<div class="course-media">';
        }

        /**
         * Course media end
         */
        public function render_course_media_end()
        {
            echo '</div>';
        }

        /**
         * Course meta data begin
         */
        public function render_course_meta_begin()
        {
            echo '<div class="course-meta">';
        }
        /**
         * Course meta data end
         */
        public function render_course_meta_end()
        {
            echo '</div>';
        }
        /**
         * Build a course meta data secondary
         */
        public function render_course_meta_secondary()
        {
            echo '<div class="meta_data">';
                $this->meta_instructor();
                $this->meta_categories();
                $this->meta_ratings();
            echo '</div>';
        }

        /**
         * Display a course instructor
         */
        protected function meta_instructor()
        {
            $course = LP_Global::course();
            $author_link = learn_press_user_profile_link(get_post_field('post_author', $course->get_id()));

            echo '<span class="course-author">',
                '<a href="', esc_url($author_link), '" class="author-img">',
                    $course->get_instructor()->get_profile_picture(),
                '</a>',
                '<span class="author-data">',
                    esc_html__( 'By', 'lingplus' ),
                    $course->get_instructor_html(),
                '</span>',
            '</span>';
        }

        /**
         * Display list of course categories
         */
        protected function meta_categories()
        {
            $terms = get_the_terms( get_the_ID(), 'course_category' );

            if ( empty( $terms ) || is_wp_error( $terms ) ) {
                return;
            }

            $cat_links = array();
            foreach ( $terms as $term ) {
                $cat_links[] = sprintf(
                    '<a href="%s">%s</a>',
                    esc_url( get_term_link( $term ) ),
                    esc_html( $term->name )
                );
            }

            $cats_text = implode( ', ', $cat_links );
            ?>
            <span class="course-category">
                <?php echo ( count( $terms ) > 1 ) 
                ? esc_html__( 'Categories: ', 'lingplus' ) 
                : esc_html__( 'Category: ', 'lingplus' ); ?>
                <span class="cat_data"><?php echo wp_kses_post( $cats_text ); ?></span>
            </span>
            <?php
        }

        /**
         * Display rating and reviews amount for a course
         */
        protected function meta_ratings()
        {
            if (!class_exists('LP_Addon_Course_Review_Preload')) { return; }

            $course_rate = learn_press_get_course_rate( get_the_ID(), false )['rated'];
            $total_reviews = learn_press_get_course_rate_total(get_the_ID());

            echo '<span class="course-review">';
                learn_press_get_template( 'rating-stars.php', ['rated' => $course_rate], learn_press_template_path() . '/addons/course-review/', LP_ADDON_COURSE_REVIEW_TMPL );
                echo '<span class="reviews-total">';
                    !empty($total_reviews)
                        ? printf(_n('(%s review)', '(%s reviews)', $total_reviews, 'lingplus'), number_format_i18n($total_reviews))
                        : esc_html_e('0 reviews', 'lingplus');
                echo '</span>';

            echo '</span>';
        }

        /**
         * Display featured image for a single course
         */
        public function single_course_thumbnail()
        {
            add_filter('learn_press_single_course_image_html', [$this, 'wgl_single_thumbnail']);
            learn_press_get_template('single-course/thumbnail.php');
        }

        /**
         * Retrieve featured image out of a link
         */
        public function wgl_single_thumbnail($link)
        {

            if (empty($link)) {
                // Bailout
                return;
            }

            preg_match('/<img.*?>/', $link, $match);
            $img = $match[0];

            return $img;
        }

        public function custom_instructor_courses_sections($sections, $courses, $instructor)
        {
            $archive_limit = \LP_Settings::get_option( 'archive_course_limit', 20 );
            $userId[] = $instructor->get_id();

            $atts = [
                // General
                'course_layout' => 'grid',
                'grid_columns' => 3,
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
                'number_of_posts' => $archive_limit,
                'author' => $userId,
            ];
            ob_start();
            if (class_exists( '\WGL_Extensions\Templates\WGL_Courses' )) {
                (new WGL_Courses($atts))->render();
            }
            $courses_html = ob_get_clean();

            $sections['courses']['text_html'] = $courses_html;

            return $sections;
        }

        public function rename_default_tab($tabs_list)
        {
            if (
                isset($tabs_list['overview']['title'])
                && 'Overview' === $tabs_list['overview']['title']
            ) {
                $tabs_list['overview']['title'] = esc_html__('Description', 'lingplus');
            }

            return $tabs_list;
        }

        /**
         * Add extra meta fields on LearnPress back-end
         */
        public function add_extra_course_meta($meta_box)
        {

            $meta_box_new['lingplus_course_language'] =
                new LP_Meta_Box_Text_Field(
					esc_html__('Language', 'lingplus'),
					esc_html__('Language(s) used for communication.', 'lingplus'),
					esc_html__('English', 'lingplus')
            );

            $meta_box_new['lingplus_course_resources'] =
                new LP_Meta_Box_Text_Field(
					esc_html__('Resources Items', 'lingplus'),
					esc_html__('Items to be downloaded within studying (if any).', 'lingplus')
            );

            $meta_box_new['lingplus_course_certificate'] =
                new LP_Meta_Box_Text_Field(
					esc_html__('Certificate', 'lingplus'),
					esc_html__('Evidance of completion.', 'lingplus')
            );

            $meta_box_new['lingplus_course_description'] =
                new LP_Meta_Box_Textarea_Field(
					esc_html__('Description', 'lingplus'),
					esc_html__('Additional explanations.', 'lingplus')
            );

            $meta_box_new['lingplus_course_media_intro'] =
                new LP_Meta_Box_Text_Field(
					esc_html__('oEmbed URL', 'lingplus'),
					esc_html__('Featured Image will be replaced by the video.', 'lingplus')
            );

            $result = array_merge($meta_box, $meta_box_new);

            return $result;
        }

        /**
         * Display course essentials
         */
        public function course_essentials()
        {
            $sidebar_layout = WGL_Framework::get_option('learnpress_single_sidebar_layout');
            $info_in_sidebar = WGL_Framework::get_option('learnpress_single_sidebar_course_essentials_switch');

            if ($sidebar_layout != 'none' && $info_in_sidebar) {
                $hook = 'lingplus/wgl-framework/render-sidebar/before-widgets';
            } else {
                $hook = 'lingplus/learn-press/last-in-tab-panel-overview';
            }

            add_action($hook, [$this, 'render_course_essentials']);
        }

        /**
         * Build course essentials
         */
        public function render_course_essentials()
        {
            if (
                function_exists('learn_press_is_course')
                && !learn_press_is_course()
            ) {
                // Bailout, if not a Course Single
                return;
            }

            get_template_part('templates/learnpress/single_course-essentials');
        }

        /**
         * Get html of course price
         */
        public static function course_price_html()
        {
            ob_start();
                get_template_part('templates/learnpress/price');
            return ob_get_clean();
        }

        /**
         * Insert form-wrapper for "Become a teacher" page
         */
        public function become_teacher_form_wrapper()
        {
            $messages = LP_Shortcode_Become_A_Teacher::get_messages();
            if ($messages) {
                return;
            }

            echo '<div class="form__inner-wrap">';
        }

        /**
         * Modify meta info on archive courses
         */
        public function courses_meta_info_wrapper( $section_bottom, $course, $settings  )
        {
            $singleCourseTemplate = \LearnPress\TemplateHooks\Course\SingleCourseTemplate::instance();
            
            if ( isset( $section_bottom['meta'] ) ) {
                $price = $singleCourseTemplate->html_price( $course );
                $section_bottom['meta'] = '<div class="wgl-course-meta_wrapper">'
                    . $section_bottom['meta']
                    . '<div class="course-wrap-meta price_info">'.$price.'</div></div>';
            }

            if ( isset( $section_bottom['title'] ) ) {
                $html_categories = $this->_render_tax($course);
                if ( ! empty( $html_categories ) ) {
                    $html_categories = sprintf(
                        '<div class="course__categories">%s</div>',
                        $html_categories
                    );
                }

                $section_bottom['title'] = $html_categories . $section_bottom['title'];
            }

            return $section_bottom;
        }

        protected function _render_tax($course)
        {
            $postID = $course->ID;

            $tax_html = '';
            $terms = get_the_terms($postID, 'course_category');
            if (!empty($terms) && !is_wp_error($terms)) {
                foreach ($terms as $cat) {
                    $resized_url = '';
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
                    $tax_html .= '<a href="' . get_term_link($cat, $cat->taxonomy) . '" rel="tag">';
                    if ($resized_url) {
                        $tax_html .= '<span class="category-image">';
                        $tax_html .= '<img src="' . esc_url($resized_url) . '" alt="' . esc_attr($alt) . '">';
                        $tax_html .= '</span>';
                    }
                    $tax_html .= $cat->name;
                    $tax_html .=  '</a>';
                }
            }

            if (!$tax_html) {
                //* Bailout, if nothing to render
                return;
            }

            return $tax_html;
        }

        public function lp_single_offline_course( $section_left, $course, $user ) {
            if ( isset( $section_left['breadcrumb'] ) ) {
                unset( $section_left['breadcrumb'] );
            }
            if(isset( $section_left['image'] )){
                $singleCourseTemplate = \LearnPress\TemplateHooks\Course\SingleCourseTemplate::instance();
                $section_left['image'] = $singleCourseTemplate->html_image( $course, [ 'size' => 'full' ] );
            }

            return $section_left;
        }

        public function lp_single_offline_related( $sections, $courseModelCurrent, $courses, $settings ) {
            if(isset($sections['courses'])){
                $columns = WGL_Framework::get_option('learnpress_offline_column_r');
                $sections['courses'] = '<div class="wgl-related-wrapper columns-'.esc_attr($columns).'">' . $sections['courses'] . '</div>';
            }
            return $sections;
        }

        public function lp_single_offline_wrapper_main($sections){
            // Change wrapper_main
            if(isset($sections['wrapper_main'])){
                $columns = WGL_Framework::get_option('learnpress_single_offline_sidebar_def_width') ?? '8';
                $layout =  WGL_Framework::get_option('learnpress_single_offline_sidebar_layout') ?? 'right';
                $sections['wrapper_main'] = '<div class="lp-single-offline-course-main sidebar-design-'.esc_attr($columns).' layout-'.esc_attr($layout).'">';
            }
            return $sections;
        }
    }

    new Lingplus_LearnPress();

}
