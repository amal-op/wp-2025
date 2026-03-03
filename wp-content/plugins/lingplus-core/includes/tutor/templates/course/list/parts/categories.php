<?php
global $post, $authordata;
$course_id = get_the_ID();
$course_categories = get_tutor_course_categories();
$show_categories   = $settings['course_list_category_settings'];
$show_image_categories   = $settings['course_list_category_image_settings'];
$course_duration = tutor_utils()->get_option( 'enable_course_duration' ) ? get_tutor_course_duration_context($course_id, true) : null;
$course_students = tutor_utils()->get_option( 'enable_course_total_enrolled' ) ? tutor_utils()->count_enrolled_users_by_course() : null;

$categories_enabled = $show_categories && (! empty($course_categories) && is_array($course_categories) && count($course_categories));
$meta_enabled = 'yes' === $settings['course_list_meta_data'] && ( !empty( $course_students ) || !empty( $course_duration ) );
if($categories_enabled || $meta_enabled):
    ?>
    <div class="tutor-course-meta-wrapper"><?php
    if ($categories_enabled) : ?>
        <div class="tutor-course-categories">
            <?php foreach ($course_categories as $course_category) :
                $category_name = $course_category->name;
                $category_link = get_term_link($course_category->term_id);

                $resized_url = '';
                if($show_image_categories){
                    // Get thumbnail (assuming it's stored as term meta, e.g. 'thumbnail_id')
                    $thumbnail_id = get_term_meta($course_category->term_id, 'thumbnail_id', true);
                    $full_url = $thumbnail_id ? wp_get_attachment_url($thumbnail_id) : '';
                    $alt  = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true) ?: $category_name;
                    $resized_url = $full_url && function_exists('aq_resize') ? aq_resize(
                        $full_url,
                        '40',
                        '40',
                        true,
                        true,
                        true
                    ) : $full_url;                
                }
            ?>
                <div class="tutor-course-category-item">
                    <a href="<?php echo esc_url($category_link); ?>">
                        <?php if ($resized_url) : ?>
                            <span class="category-image">
                                <img src="<?php echo esc_url($resized_url); ?>" alt="<?php echo esc_attr($alt); ?>">
                            </span>
                        <?php endif; ?>
                        <?php echo esc_html($category_name); ?>
                    </a>
                </div>
            <?php endforeach; ?>

        </div>
    <?php endif; ?>

    <?php if ($meta_enabled) : ?>
        <div class="tutor-meta etlms-course-duration-meta tutor-mb-20">
            <?php if( !empty( $course_students ) ) : ?>
                <div>
                    <span class="tutor-meta-icon tutor-icon-user-line"></span>
                    <span class="tutor-meta-value"><?php echo esc_html( $course_students ); ?></span>
                </div>
            <?php endif; ?>

            <?php if( !empty( $course_duration ) ) : ?>
                <div>
                    <span class="tutor-icon-clock-line tutor-meta-icon"></span>
                    <span class="tutor-meta-value"><?php echo tutor_utils()->clean_html_content( $course_duration ); ?></span>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    </div>
 <?php endif; ?>