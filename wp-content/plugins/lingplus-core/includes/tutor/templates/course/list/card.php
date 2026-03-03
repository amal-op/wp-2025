<?php $animation_class  = $settings['card_hover_animation'] ? ' etlms-has-hover-animation' : ''; ?>
<div class="tutor-card tutor-course-card tutor-loop-course-container <?php echo esc_html( $animation_class ); ?>">
	<?php
		require WGL_Tutor_Addons::lms_get_template( 'course/list/parts/thumbnail' );
		require WGL_Tutor_Addons::lms_get_template( 'course/list/parts/wishlist' );
		require WGL_Tutor_Addons::lms_get_template( 'course/list/parts/level' );
	?>
	<div class="tutor-card-body">
		<?php
			include WGL_Tutor_Addons::lms_get_template( 'course/list/parts/categories' );
			require WGL_Tutor_Addons::lms_get_template( 'course/list/parts/ratings' );
			require WGL_Tutor_Addons::lms_get_template( 'course/list/parts/title' );
			require WGL_Tutor_Addons::lms_get_template( 'course/list/parts/info' );
		?>
	</div>

	<?php require WGL_Tutor_Addons::lms_get_template( 'course/list/parts/footer' ); ?>
</div>
