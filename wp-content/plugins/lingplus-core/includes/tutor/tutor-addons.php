<?php

if (!class_exists('WGL_Tutor_Addons')) {
    /**
     * WGL Tutor Addons
     *
     *
     * @package lingplus-core\includes\tutor
     * @author WebGeniusLab <webgeniuslab@gmail.com>
     * @since 1.0.0
     */
    class WGL_Tutor_Addons
    {
        private static $instance;

        /**
         * Creates and returns an instance of the class
         *
         * @return object
         */
        public static function get_instance()
        {
            if (is_null(self::$instance)) {
                self::$instance = new self;
            }

            return self::$instance;
        }

        public function __construct()
        {
            // do nothing.
        }

        public function construct()
        {
            if(function_exists('elementor_tutor_lms_init')){
                add_action( 'wp_enqueue_scripts', [$this, 'disable_eicons'], 110 );
            }
        }

        public function disable_eicons() {
            if(!get_option( 'elementor_load_fa4_shim' )){
                wp_dequeue_style( 'font-awesome-4-shim' );
                wp_deregister_style( 'font-awesome-4-shim' );                
            }
        }

        public static function lms_get_template( $template_path )
        {

            $template = str_replace( '.', DIRECTORY_SEPARATOR, $template_path );

            $template_dir      = apply_filters( 'wgl_lms_template_dir', WGL_CORE_PATH . 'includes/tutor' );
            $template_location = trailingslashit( $template_dir ) . "templates/{$template}.php";

            if ( file_exists( $template_location ) ) {
                return apply_filters( 'wgl_lms_get_template_path', $template_location, $template );
            }

            return function_exists('etlms_get_template') ? etlms_get_template($template_path) : '';
        }

    }
}

if (!function_exists('wgl_lms_tutor_addons')) {
    function wgl_lms_tutor_addons()
    {
        return WGL_Tutor_Addons::get_instance();
    }
    wgl_lms_tutor_addons()->construct();
}