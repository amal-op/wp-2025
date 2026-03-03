<?php
global $post, $authordata;
$profile_url       = tutor_utils()->profile_url( $authordata->ID, true );
$course_categories = get_tutor_course_categories();
$show_avatar       = $settings['course_list_avatar_settings'];
$show_author       = $settings['course_list_author_settings'];
$show_categories   = $settings['course_list_category_settings'];
?>

<?php if ( $show_avatar || $show_author || $show_categories ) : ?>
<div class="tutor-meta tutor-mt-auto">
	<?php if ( $show_avatar ) : ?>
	<div>
		<a href="<?php echo $profile_url; ?>" class="tutor-d-flex">
			<?php echo tutor_utils()->get_tutor_avatar( $post->post_author ); ?>
		</a>
	</div>
	<?php endif; ?>

	<div>
		<?php if ( $show_author ) : ?>
		<span class="etlms-course-author-meta tutor-meta-key"><?php esc_html_e( 'By', 'tutor-lms-elementor-addons' ); ?></span>
		<a class="etlms-course-author-meta tutor-meta-value" href="<?php echo $profile_url; ?>"><?php esc_html_e( get_the_author() ); ?></a>
		<?php endif; ?>
	</div>
</div>
<?php endif; ?>
