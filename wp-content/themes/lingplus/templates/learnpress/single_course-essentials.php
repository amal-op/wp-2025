<?php

defined( 'ABSPATH' ) || exit();

/**
 * Template for displaying course essentials.
 *
 * @author   WebGeniusLab
 * @package  Lingplus/templates/learnpress
 * @version  1.0
 */


$course = LP_Global::course();
$course_id = get_the_ID();

$title = Lingplus_LearnPress::course_price_html();

$duration = get_post_meta( $course_id, '_lp_duration', true );
$skill_level = get_post_meta( $course_id, '_lp_level', true );

$meta_fields = [
	'language',
	'resources',
	'certificate',
	'description'
];

foreach ($meta_fields as $meta)
	${$meta} = get_post_meta( $course_id, 'lingplus_course_'.$meta, true );
?>
<div class="wgl-course-essentials">
	<h3 class="title"><?php echo apply_filters( 'lingplus/learn-press/render-course-essentials/title', $title ) ; ?></h3>
	<ul>
		<li class="lectures">
			<span class="label"><?php esc_html_e( 'Lessons', 'lingplus' ); ?></span>
			<span class="value"><?php printf('%s', $course->get_items( 'lp_lesson' ) ? count( $course->get_items( 'lp_lesson' ) ) : 0); ?></span>
		</li><?php
		if ( $skill_level ) : ?>
			<li class="skill">
				<span class="label"><?php esc_html_e( 'Level', 'lingplus' ); ?></span>
				<span class="value"><?php echo esc_html( $skill_level ); ?></span>
			</li><?php
		endif;
		if ( $v = (int)$duration ) :
			preg_match('/\d (\w*)/', $duration, $match);
			if (isset($match[1])) {
				switch ($match[1]) {
					case 'minute': $s = _n( 'Minute', 'Minutes', $v, 'lingplus' ); break;
					case 'hour': $s = _n( 'Hour', 'Hours', $v, 'lingplus' ); break;
					case 'day': $s = _n( 'Day', 'Days', $v, 'lingplus' ); break;
					case 'week': $s = _n( 'Week', 'Weeks', $v, 'lingplus' ); break;
				}
				$duration = sprintf( '%d %s', $v, $s);
			}
			?>
			<li class="duration">
				<span class="label"><?php esc_html_e( 'Duration', 'lingplus' ); ?></span>
				<span class="value"><?php printf('%s', $duration); ?></span>
			</li><?php
		endif;
		if ( $language ) : ?>
			<li class="language">
				<span class="label"><?php esc_html_e( 'Language', 'lingplus' ); ?></span>
				<span class="value"><?php echo esc_html($language); ?></span>
			</li><?php
		endif;
		if ( $certificate ) : ?>
			<li class="certificate">
				<span class="label"><?php esc_html_e( 'Certificate', 'lingplus' ); ?></span>
				<span class="value"><?php echo esc_html($certificate); ?></span>
			</li><?php
		endif;?>
		<li class="students">
			<?php $users = $course->get_users_enrolled(); ?>
			<span class="label"><?php esc_html_e( 'Students', 'lingplus' ); ?></span>
			<span class="value"><?php $users ? printf('%s', $users) : esc_html_e( '0', 'lingplus' ); ?></span>
		</li><?php
		if ( $quizzes = $course->get_items( 'lp_quiz' ) ) : ?>
			<li class="quizzes">
				<span class="label"><?php esc_html_e( 'Quizzes', 'lingplus' ); ?></span>
				<span class="value"><?php printf('%s', $quizzes ? count($quizzes) : 0); ?></span>
			</li><?php
		endif;
		if ( $resources ) : ?>
			<li class="resources">
				<span class="label"><?php esc_html_e( 'Resources', 'lingplus' ); ?></span>
				<span class="value"><?php echo esc_html($resources); ?></span>
			</li><?php
		endif;
		if ( $description ) : ?>
			<li class="description">
				<span class="value"><?php echo esc_html($description); ?></span>
			</li><?php
		endif; ?>
	</ul><?php

	LP()->template( 'course' )->user_time();

	LP()->template( 'course' )->user_progress();

	learn_press_get_template( 'single-course/buttons.php' );?>

</div><?php
