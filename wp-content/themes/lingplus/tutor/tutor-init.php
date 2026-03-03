<?php
defined('ABSPATH') || exit;
use WGL_Extensions\Templates\WGL_Tutor_Courses;

if (!class_exists('Lingplus_Tutor')) {
    /**
     * Tutor plugin configuration for Lingplus theme

     * @package lingplus\tutor
     * @author WebGeniusLab <webgeniuslab@gmail.com>
     * @since 1.0.0
     */
    class Lingplus_Tutor
    {
        public $nav_items = [];

        public function __construct()
        {
            $this->plugin_configuration();
        }

        public function plugin_configuration()
        {
            // ↓ General Settings
            add_action( 'tutor_course/loop/start_content_wrap', [$this, 'course_loop_header_categories']);
            add_action( 'tutor_course/loop/after_header', [$this, 'course_loop_wrapper_open'] );
            add_action( 'tutor_course/loop/footer', [$this, 'course_loop_wrapper_close'] );

            if(WGL_Framework::get_option('tutor_archive_rating')){
                add_filter('tutor_show_course_ratings', '__return_false');
            }

            if(!function_exists('elementor_tutor_lms_init')){
                add_action( 'tutor_course/single/after/inner-wrap', [$this, 'single_after_content'] );
            }
        }

        public function course_loop_header_categories() {
            global $post;

            $course_id          = $post->ID;
            $course_categories  = get_tutor_course_categories($course_id);
            $course_duration    = get_tutor_course_duration_context($course_id, true);
            $course_students    = apply_filters('tutor_course_students', tutor_utils()->count_enrolled_users_by_course($course_id), $course_id);

            $has_categories     = !empty($course_categories) && is_array($course_categories);
            $show_enrolled      = tutor_utils()->get_option('enable_course_total_enrolled');
            $has_meta           = $show_enrolled || !empty($course_duration);

            $categories_enabled = WGL_Framework::get_option('tutor_archive_categories');
            $meta_enabled       = WGL_Framework::get_option('tutor_archive_meta');

            // Render block only if at least one type is enabled and data exists
            if ((!$categories_enabled || !$meta_enabled) && ($has_categories || $has_meta)) :
                ?>
                <div class="tutor-course-meta-wrapper">

                    <?php if (!$categories_enabled && $has_categories) : ?>
                        <div class="tutor-course-categories">
                            <?php foreach ($course_categories as $category) :
                                $name      = $category->name;
                                $link      = get_term_link($category->term_id);
                                $image_url = '';
                                $alt       = $name;

                                if (!WGL_Framework::get_option('tutor_archive_avatar_categories')) {
                                    $thumb_id = get_term_meta($category->term_id, 'thumbnail_id', true);
                                    $full_url = $thumb_id ? wp_get_attachment_url($thumb_id) : '';
                                    $alt      = get_post_meta($thumb_id, '_wp_attachment_image_alt', true) ?: $name;

                                    $image_url = $full_url && function_exists('aq_resize')
                                        ? aq_resize($full_url, 40, 40, true, true, true)
                                        : $full_url;
                                }
                                ?>
                                <div class="tutor-course-category-item">
                                    <a href="<?php echo esc_url($link); ?>">
                                        <?php if ($image_url) : ?>
                                            <span class="category-image">
                                                <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($alt); ?>">
                                            </span>
                                        <?php endif; ?>
                                        <?php echo esc_html($name); ?>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!$meta_enabled && $has_meta) : ?>
                        <div class="tutor-meta tutor-mt-12 tutor-mb-20">
                            <?php if ($show_enrolled) : ?>
                                <div>
                                    <span class="tutor-meta-icon tutor-icon-user-line" aria-hidden="true"></span>
                                    <span class="tutor-meta-value"><?php echo esc_html($course_students); ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($course_duration)) : ?>
                                <div>
                                    <span class="tutor-icon-clock-line tutor-meta-icon" aria-hidden="true"></span>
                                    <span class="tutor-meta-value">
                                        <?php echo tutor_utils()->clean_html_content($course_duration); ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                </div>
                <?php
            endif;
        }

        public function course_loop_wrapper_open()
        {
            if(!WGL_Framework::get_option('tutor_archive_level')){
                echo '<span class="tutor-course-difficulty-level">';
                    echo get_tutor_course_level();
                echo '</span>';
            }
            echo '<div class="tutor-course-wrapper">';
        }

        public function course_loop_wrapper_close()
        {
            echo '</div>';
        }

        public function load_script_dependancy()
        {                    
            wp_enqueue_script('swiper', get_template_directory_uri() . '/js/swiper/js/swiper-bundle.min.js', array(), false, false);
            wp_enqueue_style('swiper', get_template_directory_uri() . '/js/swiper/css/swiper-bundle.min.css');
        }

        public function single_after_content(){
            //* Navigation
            get_template_part('templates/post/post-navigation');

            //* ↓ Related Posts
            global $post;
            $related_posts_enabled = WGL_Framework::get_option('tutor_related_posts');

            if (
                $related_posts_enabled
                && class_exists('\WGL_Extensions\Templates\WGL_Tutor_Courses')
                && class_exists('\Elementor\Plugin')
            ) {
                
                global $wgl_related_posts;
                $wgl_related_posts = true;


                //* Get Cats_Slug
                $cats = get_the_terms(get_the_id(), 'course-category') ?: [];
                $cat_slugs = [];
                foreach ($cats as $cat) {
                    $cat_slugs[] = 'course-category:' . $cat->slug;
                }
                
                //* Render
                echo '<section class="single related_posts">';

                    echo '<div class="lingplus_module_title">',
                        '<h3>',
                            esc_html__('Related Posts', 'lingplus'),
                        '</h3>',
                    '</div>';

                    $columns_amount = WGL_Framework::get_option('tutor_column_r');
                    $posts_amount = WGL_Framework::get_option('tutor_number_r');

                    $related_posts_atts = [
                        'course_list_meta_data'                 => '',
                        'course_list_image_size_size'           => 'custom',
                        'course_layout'                         => 'carousel',
                        'course_list_difficulty_settings'       => 'yes',
                        'course_list_category_settings'         => 'yes',
                        'course_list_skin'             => 'stacked',
                        'course_list_column'           => $columns_amount,
                        'card_hover_animation'         => 'yes',
                        'course_list_image'            => 'yes',
                        'img_size_string'              => '830x600',
                        'course_list_rating_settings'  => '',
                        'course_list_avatar_settings'  => 'yes',
                        'course_list_author_settings'  => 'yes',
                        'course_list_wishlist_settings' => '',
                        'course_list_footer_settings'  => 'yes',
                        'course_list_category_image_settings' => 'yes',
                        'course_list_pagination_settings' => false,
                        'isotope_filter' => false,
                        'filter_alignment' => 'left',
                        // Carousel General
                        'autoplay' => '',
                        'center_mode' => '',
                        'carousel_appear_animation' => false,
                        'autoplay_speed' => 3000,
                        'slider_infinite' => false,
                        'animation_triggered_by_mouse' => false,
                        'slide_per_single' => 1,
                        'slides_transition' => 800,
                        'animation_style' => 'default',
                        'fade_animation' => '',
                        // Carousel Pagination
                        'use_pagination' => '',
                        'pagination_type' => 'square',
                        'pagination_dynamic' => false,
                        // Carousel Navigation
                        'use_navigation' => '',
                        'navigation_position' => '',
                        // Carousel Responsive
                        'customize_responsive' => true,
                        'widescreen_breakpoint' => 1601,
                        'widescreen_slides' => '',
                        'desktop_breakpoint' => 1201,
                        'desktop_slides' => '',
                        'tablet_breakpoint' => 768,
                        'tablet_slides' => '',
                        'mobile_breakpoint' => 280,
                        'mobile_slides' => '',
                        // Query
                        'number_of_posts' => $posts_amount,
                        'order_by' => 'menu_order',
                        'taxonomies' => $cat_slugs,
                        'exclude_any' => 'yes',
                        'by_posts' => [$post->post_name => $post->post_title] //* exclude current post
                    ];

                    $this->load_script_dependancy();
                    (new WGL_Tutor_Courses($related_posts_atts, $this))->render();

                echo '</section>';

                unset($wgl_related_posts); // destroy globar var
            }
            //* ↑ related posts
        }
    }

    new Lingplus_Tutor();

}
