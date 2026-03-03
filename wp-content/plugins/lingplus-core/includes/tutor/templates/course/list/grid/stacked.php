<?php $animation_class  = $settings['card_hover_animation'] ? ' etlms-has-hover-animation' : ''; ?>
<div class="tutor-course-card etlms-course-grid-stacked<?php echo $animation_class; ?>">
    <div class="tutor-row tutor-gx-0">
        <div class="tutor-col-lg-4">
            <?php
                include WGL_Tutor_Addons::lms_get_template( 'course/list/grid/parts/thumbnail' );
                include WGL_Tutor_Addons::lms_get_template( 'course/list/parts/wishlist' );
                include WGL_Tutor_Addons::lms_get_template( 'course/list/parts/level' );
            ?>
        </div>

        <div class="tutor-col-lg-8 tutor-d-flex tutor-flex-column">
            <div class="tutor-card tutor-course-wrapper">
                <div class="tutor-card-body">
                    <?php
                        include WGL_Tutor_Addons::lms_get_template( 'course/list/parts/ratings' );
                        include WGL_Tutor_Addons::lms_get_template( 'course/list/parts/title' );
                        include WGL_Tutor_Addons::lms_get_template( 'course/list/parts/meta' );
                        include WGL_Tutor_Addons::lms_get_template( 'course/list/parts/info' );
                    ?>
                </div>

                <?php include WGL_Tutor_Addons::lms_get_template( 'course/list/parts/footer' ); ?>
            </div>
        </div>
    </div>
</div>