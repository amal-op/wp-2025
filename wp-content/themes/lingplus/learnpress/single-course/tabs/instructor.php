<?php

defined( 'ABSPATH' ) || exit();

/**
 * Template for displaying instructor of single course.
 *
 * This template is overridden by WGL team for fine customizing.
 *
 * @author    ThimPress
 * @package   Learnpress/Templates
 * @version   3.3.0
 */


$course = LP_Global::course();

$author_link = learn_press_user_profile_link( get_post_field( 'post_author', $course->get_id() ));

?>
<div class="course-author">

    <?php do_action( 'learn-press/before-single-course-instructor' ); ?>

	<?php
	printf( '<a href="%s" class="author-avatar">%s</a>',
		$author_link,
		$course->get_instructor()->get_profile_picture()
	);
	?>

    <div class="author-meta">
		<?php
		printf( '<a href="%s" class="author-name">%s</a>',
			$author_link,
			$course->get_instructor_name()
		);
		printf( '<p class="author-bio">%s</p>',
			$course->get_author()->get_description()
		);

		$author_socials = learn_press_get_user_extra_profile_info( $course->get_author()->get_id() );
		$social_out = '';
		foreach ($author_socials as $k => $v) {
			if (empty($v)) {
        		continue;
    		}

			$social_html = '';
			switch ( $k ) {
				case 'facebook':
					$social_html = esc_html__( 'Facebook', 'lingplus' );
					break;
				case 'twitter':
					$social_html = esc_html__( 'Twitter', 'lingplus' );
					break;
				case 'googleplus':
					$social_html = esc_html__( 'Google', 'lingplus' );
					break;
				case 'youtube':
					$social_html = esc_html__( 'Youtube', 'lingplus' );
					break;
				case 'linkedin':
					$social_html = esc_html__( 'Linkedin', 'lingplus' );
					break;
				default:
					$social_html = ucfirst( $k );
			}

			$social_out .= !empty($v) ? '<a href="'.esc_url($v).'" class="author-info_social-link">'.apply_filters( 'wgl/learn-press/social-profile-name', $social_html, $k ).'</a>' : '';
		}
		$social_out = !empty($social_out) ? printf('<div class="author-info_social-wrapper"><span class="title_soc_share">%s</span></div>', $social_out) : '';
		?>
    </div>

	<?php do_action( 'learn-press/after-single-course-instructor' ); ?>

</div>