<?php $animation_class  = $settings['card_hover_animation'] ? ' etlms-has-hover-animation' : ''; ?>
<div class="tutor-course-card etlms-course-card-overlay <?php echo esc_html( $animation_class ); ?>">
    <?php
        include WGL_Tutor_Addons::lms_get_template( 'course/list/parts/thumbnail' );
    ?>

    <div class="tutor-card tutor-loop-course-container">
        <div class="tutor-card-body">
            <?php
                include WGL_Tutor_Addons::lms_get_template( 'course/list/parts/categories' );
                include WGL_Tutor_Addons::lms_get_template( 'course/list/parts/ratings' );
                include WGL_Tutor_Addons::lms_get_template( 'course/list/parts/title' );
                include WGL_Tutor_Addons::lms_get_template( 'course/list/parts/info' );
            ?>
        </div>

        <?php include WGL_Tutor_Addons::lms_get_template( 'course/list/parts/footer' ); ?>
    </div>
</div>