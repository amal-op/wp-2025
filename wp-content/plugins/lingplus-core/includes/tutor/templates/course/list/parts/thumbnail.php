<?php
use WGL_Extensions\Includes\{
    WGL_Elementor_Helper
};
?>

<?php if ( 'yes' == $settings['course_list_image'] ) : ?>
    <?php
        $thumb_id = get_post_thumbnail_id(get_the_ID());
        $media_intro_url = get_post_meta(get_the_ID(), 'lingplus_course_media_intro', true);

        $image_full_size = wp_get_attachment_image_src($thumb_id, 'full');
        $attachment_url = !empty($image_full_size[0]) ? $image_full_size[0] : '';
        $thumb_alt = trim(strip_tags(get_post_meta($thumb_id, '_wp_attachment_image_alt', true)));

        $img_size_array = $settings['img_size_array'] ?? '';
        $img_size_string = $settings['img_size_string'] ?? '';
        $img_aspect_ratio = $settings['img_aspect_ratio'] ?? '';

        $image_dims = WGL_Elementor_Helper::get_image_dimensions($img_size_array ?: $img_size_string, $img_aspect_ratio);

        if (null == $image_dims) {
            return;
        }
        $wgl_featured_image_url = aq_resize($attachment_url, $image_dims['width'], $image_dims['height'], true, true, true);

        if (!$wgl_featured_image_url) {
            $wgl_featured_image_url = $attachment_url;
        }
    if($wgl_featured_image_url):
    ?>
    <div class="tutor-course-thumbnail">
        <a href="<?php the_permalink(); ?>" class="tutor-d-block">
            <div class="tutor-ratio tutor-ratio-<?php echo $settings['course_list_skin'] == 'overlayed' ? '1x1' : '16x9'; ?>">
                <img class="tutor-card-image-top" src="<?php echo $wgl_featured_image_url; ?>" alt="<?php esc_attr($thumb_alt); ?>">
            </div>
        </a>
    </div>
    <?php endif; ?>
<?php endif; ?>