<?php $animation_class  = $settings['card_hover_animation'] ? ' etlms-has-hover-animation' : ''; ?>
<div class="tutor-card tutor-course-card tutor-loop-course-container <?php echo esc_html( $animation_class ); ?>">
	<div class="tutor-row tutor-gx-0">
		<div class="tutor-col-lg-4">
			<?php
				require WGL_Tutor_Addons::lms_get_template( 'course/list/grid/parts/thumbnail' );
				require WGL_Tutor_Addons::lms_get_template( 'course/list/parts/wishlist' );
				require WGL_Tutor_Addons::lms_get_template( 'course/list/parts/level' );
			?>
		</div>

		<div class="tutor-col-lg-8 tutor-d-flex tutor-flex-column">
			<div class="tutor-card-body">
				<?php
					require WGL_Tutor_Addons::lms_get_template( 'course/list/parts/ratings' );
					require WGL_Tutor_Addons::lms_get_template( 'course/list/parts/title' );
					require WGL_Tutor_Addons::lms_get_template( 'course/list/parts/meta' );
					require WGL_Tutor_Addons::lms_get_template( 'course/list/parts/info' );
				?>
			</div>

			<?php require WGL_Tutor_Addons::lms_get_template( 'course/list/parts/footer' ); ?>
		</div>
	</div>
</div>
