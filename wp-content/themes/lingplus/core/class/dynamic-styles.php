<?php

defined( 'ABSPATH' ) || exit;

use WGL_Extensions\Includes\WGL_Elementor_Helper;
use WGL_Extensions\WGL_Framework_Global_Variables;

/**
 * Dynamic Styles
 *
 *
 * @package lingplus\core\class
 * @author WebGeniusLab <webgeniuslab@gmail.com>
 * @since 1.0.0
 */
class WGL_Framework_Dynamic_Styles
{
    protected static $instance;

    private $template_directory_uri;
    private $use_minified;
    private $enqueued_stylesheets = [];
    private $header_page_id;
    private $header_building_tool;
    private $gradient_enabled;

    public function __construct()
    {
        // do nothing.
    }

    public static function instance()
    {
        if ( is_null( self::$instance ) ) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function construct()
    {
        $this->template_directory_uri = get_template_directory_uri();
        $this->use_minified = WGL_Framework::get_option('use_minified') ? '.min' : '';
        $this->header_building_tool = WGL_Framework::get_option('header_building_tool');
        $this->gradient_enabled = WGL_Framework::get_mb_option('use-gradient', 'mb_page_colors_switch', 'custom');

        $this->enqueue_styles_and_scripts();
        $this->add_body_classes();
    }

    public function enqueue_styles_and_scripts()
    {
        add_action( 'wp_enqueue_scripts', [ $this, 'frontend_stylesheets' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'frontend_scripts' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'wgl_wp_head_custom_css' ] );

        //* Elementor Compatibility
        add_action( 'wp_enqueue_scripts', [ $this, 'get_elementor_css_theme_builder' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'elementor_column_fix' ] );

        add_action( 'admin_enqueue_scripts', [ $this, 'admin_stylesheets' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'admin_scripts' ] );
    }

    public function get_elementor_css_theme_builder()
    {
        $current_post_id = get_the_ID();
        $css_files = [];

        $locations[] = $this->get_elementor_css_cache_header();
        $locations[] = $this->get_elementor_css_cache_header_sticky();
        $locations[] = $this->get_elementor_css_cache_footer();
        $locations[] = $this->get_elementor_css_cache_side_panel();
        $locations[] = $this->get_elementor_css_cache_mobile_drawer();

        foreach ($locations as $location) {
            //* Don't enqueue current post here (let the preview/frontend components to handle it)
            if ($location && $current_post_id !== $location) {
                $css_file = new \Elementor\Core\Files\CSS\Post($location);
                $css_files[] = $css_file;
            }
        }

        if (!empty($css_files)) {
            \Elementor\Plugin::$instance->frontend->enqueue_styles();
            \Elementor\Plugin::$instance->widgets_manager->enqueue_widgets_styles();
            foreach ($css_files as $css_file) {
                $css_file->enqueue();
            }
        }
    }

    public function get_elementor_css_cache_header()
    {
        if (
            ! apply_filters( 'wgl/header/enable', true )
            || ! class_exists( '\Elementor\Core\Files\CSS\Post' )
        ) {
            // Bailtout.
            return;
        }

        if (
            $this->RWMB_is_active()
            && 'custom' === rwmb_meta( 'mb_customize_header_layout' )
            && 'default' !== rwmb_meta( 'mb_header_content_type' )
        ) {
            $this->header_building_tool = 'elementor';
            $this->header_page_id = rwmb_meta( 'mb_customize_header' );
        } else {
            $this->header_page_id = WGL_Framework::get_option( 'header_page_select' );
        }

        // Shop Catalog custom header template
        if (
            function_exists('is_woocommerce') && is_woocommerce()
            || function_exists('is_cart') && is_cart()
            || function_exists('is_checkout') && is_checkout()
            || function_exists('is_account_page') && is_account_page()
        ) {
            if ('0' == WGL_Framework::get_option('shop_catalog_header_conditional')) {
                $this->header_page_id = WGL_Framework::get_option('shop_catalog_header_page_select') ?: $this->header_page_id;
            }
        }

        if ( 'elementor' === $this->header_building_tool ) {
            return $this->multi_language_support( $this->header_page_id, 'header' );
        }
    }

    public function get_elementor_css_cache_header_sticky()
    {
        if (
            ! apply_filters( 'wgl/header/enable', true )
            || 'elementor' !== $this->header_building_tool
            || ! class_exists( '\Elementor\Core\Files\CSS\Post' )
        ) {
            // Bailtout.
            return;
        }

        $header_sticky_page_id = '';

        if (
            $this->RWMB_is_active()
            && 'custom' === rwmb_meta( 'mb_customize_header_layout' )
            && 'default' !== rwmb_meta( 'mb_sticky_header_content_type' )
        ) {
            $header_sticky_page_id = rwmb_meta( 'mb_customize_sticky_header' );
        } elseif ( WGL_Framework::get_option( 'header_sticky' ) ) {
            $header_sticky_page_id = WGL_Framework::get_option( 'header_sticky_page_select' );
        }

        return $this->multi_language_support( $header_sticky_page_id, 'header' );
    }

    public function get_elementor_css_cache_footer()
    {
        $footer = apply_filters( 'wgl/footer/enable', true );
        $footer_switch = $footer[ 'footer_switch' ] ?? '';

        if (
            ! $footer_switch
            || 'elementor' !== WGL_Framework::get_mb_option( 'footer_building_tool', 'mb_footer_switch', 'on' )
            || ! class_exists( '\Elementor\Core\Files\CSS\Post' )
        ) {
            // Bailout.
            return;
        }

        $footer_page_id = WGL_Framework::get_mb_option( 'footer_page_select', 'mb_footer_switch', 'on' );

        return $this->multi_language_support( $footer_page_id, 'footer' );
    }

    public function get_elementor_css_cache_side_panel()
    {
        if (
            !WGL_Framework::get_option('side_panel_enabled')
            || 'elementor' !== WGL_Framework::get_mb_option('side_panel_building_tool', 'mb_customize_side_panel', 'custom')
            || !class_exists('\Elementor\Core\Files\CSS\Post')
        ) {
            // Bailout.
            return;
        }

        $sp_page_id = WGL_Framework::get_mb_option('side_panel_page_select', 'mb_customize_side_panel', 'custom');

        return $this->multi_language_support($sp_page_id, 'side_panel');
    }

    public function get_elementor_css_cache_mobile_drawer()
    {
        $mobile_header_custom = WGL_Framework::get_option('mobile_header');
        if (
            !empty($mobile_header_custom) && 'elementor' !==  WGL_Framework::get_option('mobile_drawer_header_building_tool')
            || !class_exists('\Elementor\Core\Files\CSS\Post')
        ) {
            // Bailout.
            return;
        }

        $header_drawer_settings = \Elementor\Core\Settings\Manager::get_settings_managers('page')->get_model($this->header_page_id)->get_data('settings')['mobile_drawer_template'] ?? '';
        $active_template = '';
        if(!empty($header_drawer_settings) && 'wgl_default_template_drawer' !== $header_drawer_settings){
            $active_template = (int) $header_drawer_settings;
        }else{
            $active_template = (int) WGL_Framework::get_option('mobile_drawer_header_page_select');
        }

        if(empty($active_template)){
            // Bailout.
            return;
        }

        return $this->multi_language_support($active_template, 'elementor_library');
    }

    public function multi_language_support($page_id, $page_type)
    {
        if (!$page_id) {
            // Bailout.
            return;
        }

        $page_id = intval($page_id);

        if (class_exists('Polylang') && function_exists('pll_current_language')) {
            $currentLanguage = pll_current_language();
            $translations = PLL()->model->post->get_translations($page_id);

            $polylang_id = $translations[$currentLanguage] ?? '';
            $page_id = $polylang_id ?: $page_id;
        }

        if (class_exists('SitePress')) {
            $wpml_id = wpml_object_id_filter($page_id, $page_type, false, ICL_LANGUAGE_CODE);
            if (
                $wpml_id
                && 'trash' !== get_post_status($wpml_id)
            ) {
                $page_id = $wpml_id;
            }
        }

        return $page_id;
    }

    public function elementor_column_fix()
    {
        $css = '.elementor-container > .elementor-row > .elementor-column > .elementor-element-populated,'
            . '.elementor-container > .elementor-column > .elementor-element-populated {'
                . 'padding-top: 0;'
                . 'padding-bottom: 0;'
            . '}';

        $css .= '.elementor-column-gap-default > .elementor-row > .elementor-column > .elementor-element-populated,'
            . '.elementor-column-gap-default > .elementor-column > .theiaStickySidebar > .elementor-element-populated,'
            . '.elementor-column-gap-default > .elementor-column > .elementor-element-populated {'
                . 'padding-left: 15px;'
                . 'padding-right: 15px;'
            . '}';

        wp_add_inline_style('elementor-frontend', $css);
    }

    public function frontend_stylesheets()
    {
        wp_enqueue_style(
            WGL_Framework_Global_Variables::get_theme_slug() . '-theme-info',
            get_bloginfo('stylesheet_url'),
            [],
            WGL_Framework_Global_Variables::get_theme_version()
        );

        $this->enqueue_css_variables();
        $this->enqueue_additional_styles();
        $this->enqueue_theme_stylesheet( 'main' . (is_rtl() ? '-rtl' : ''), '/css/' );
        $this->enqueue_pluggable_styles();
        $this->enqueue_theme_stylesheet( 'responsive' . (is_rtl() ? '-rtl' : ''), '/css/', $this->enqueued_stylesheets );
        $this->enqueue_theme_stylesheet( 'dynamic' . (is_rtl() ? '-rtl' : ''), '/css/', $this->enqueued_stylesheets );

        if (is_rtl()) {
            wp_enqueue_style(
                'rtl-mod',
                $this->template_directory_uri . '/css/rtl-mod.css',
                [],
                WGL_Framework_Global_Variables::get_theme_version()
            );
        }
    }

    public function enqueue_css_variables()
    {
        return wp_add_inline_style(
            WGL_Framework_Global_Variables::get_theme_slug() . '-theme-info',
            $this->retrieve_css_variables_and_extra_styles()
        );
    }

    public function enqueue_additional_styles()
    {
        wp_enqueue_style(
            'select2',
            $this->template_directory_uri . '/js/select2/css/select2.css',
            [],
            WGL_Framework_Global_Variables::get_theme_version()
        );

        wp_enqueue_style(
            'font-awesome-5-all',
            $this->template_directory_uri . '/css/font-awesome-5.min.css',
            [],
            WGL_Framework_Global_Variables::get_theme_version()
        );
    }

    public function wgl_wp_head_custom_css()
    {
        if (class_exists('WGL_Framework')) {
            $header_custom_code = WGL_Framework::get_option('custom_css');
        }
        echo isset($header_custom_code) ? '<style>'.$header_custom_code.'</style>' : '';
    }

    public function retrieve_css_variables_and_extra_styles()
    {
        if (class_exists('Redux')) {
            // Customizer
            if (!empty($GLOBALS['lingplus_set'])) {
                new WGL_Framework_Global_Variables();
            }
        }

        $root_vars = $extra_css = '';

        /**
         * Color Variables
         */
        if (
            class_exists('RWMB_Loader')
            && 'custom' === WGL_Framework::get_mb_option('page_colors_switch')
        ) {
            $theme_primary_color = WGL_Framework::get_mb_option('theme-primary-color');
            $theme_secondary_color = WGL_Framework::get_mb_option('theme-secondary-color');
            $theme_tertiary_color = WGL_Framework::get_mb_option('theme-tertiary-color');
            $theme_quaternary_color = WGL_Framework::get_mb_option('theme-quaternary-color');

            $main_font_color = WGL_Framework::get_mb_option( 'theme-content-color' );
            $h_font_color = WGL_Framework::get_mb_option( 'theme-headings-color' );

            $form_bg_color = WGL_Framework::get_mb_option( 'form-bg-color' );
            $form_border_color = WGL_Framework::get_mb_option( 'form-border-color' );

            $button_color_idle = WGL_Framework::get_mb_option( 'button-color-idle' );
            $button_bg_idle = WGL_Framework::get_mb_option( 'button-bg-idle' );
            $button_border_idle = WGL_Framework::get_mb_option( 'button-border-idle' );
            $button_color_hover = WGL_Framework::get_mb_option( 'button-color-hover' );
            $button_bg_hover = WGL_Framework::get_mb_option( 'button-bg-hover' );
            $button_border_hover = WGL_Framework::get_mb_option( 'button-border-hover' );

            $cursor_point_color = WGL_Framework::get_mb_option('cursor_color')['rgba'] ?? '';

            $scroll_up_arrow_color = WGL_Framework::get_mb_option('scroll_up_arrow_color');
            $scroll_up_arrow_color_bg = WGL_Framework::get_mb_option('scroll_up_arrow_color_bg');
            $scroll_up_arrow_color_border = WGL_Framework::get_mb_option('scroll_up_arrow_color_border');

            $this->gradient_enabled && $theme_gradient_from = WGL_Framework::get_mb_option('theme-gradient-from');
            $this->gradient_enabled && $theme_gradient_to = WGL_Framework::get_mb_option('theme-gradient-to');
        } else {
            $theme_primary_color = WGL_Framework_Global_Variables::get_primary_color();
            $theme_secondary_color = WGL_Framework_Global_Variables::get_secondary_color();
            $theme_tertiary_color = WGL_Framework_Global_Variables::get_tertiary_color();
            $theme_quaternary_color = WGL_Framework_Global_Variables::get_quaternary_color();

            $main_font_color = WGL_Framework_Global_Variables::get_main_font_color();
            $h_font_color = WGL_Framework_Global_Variables::get_h_font_color();

            $button_color_idle = WGL_Framework_Global_Variables::get_btn_color_idle();
            $button_bg_idle = WGL_Framework_Global_Variables::get_btn_bg_idle();
            $button_border_idle = WGL_Framework_Global_Variables::get_btn_border_idle();
            $button_color_hover = WGL_Framework_Global_Variables::get_btn_color_hover();
            $button_bg_hover = WGL_Framework_Global_Variables::get_btn_bg_hover();
            $button_border_hover = WGL_Framework_Global_Variables::get_btn_border_hover();

            $cursor_point_color = WGL_Framework_Global_Variables::get_cursor_point_color();

            $form_bg_color = WGL_Framework::get_option( 'form-bg-color' );
            $form_border_color = WGL_Framework::get_option( 'form-border-color' );

            $scroll_up_arrow_color = WGL_Framework::get_option('scroll_up_arrow_color');
            $scroll_up_arrow_color_bg = WGL_Framework::get_option('scroll_up_arrow_color_bg');
            $scroll_up_arrow_color_border = WGL_Framework::get_option('scroll_up_arrow_color_border');

            $this->gradient_enabled && $theme_gradient = WGL_Framework::get_option('theme-gradient');
        }

	    $root_vars .= '--lingplus-primary-color: ' . esc_attr( $theme_primary_color ?: 'unset' ) . ';';
	    $root_vars .= '--lingplus-secondary-color: ' . esc_attr( $theme_secondary_color ?: 'unset' ) . ';';
	    $root_vars .= '--lingplus-tertiary-color: ' . esc_attr( $theme_tertiary_color ?: 'unset' ) . ';';
	    $root_vars .= '--lingplus-quaternary-color: ' . esc_attr( $theme_quaternary_color ?: 'unset' ) . ';';

	    $root_vars .= '--lingplus-button-color-idle: ' . esc_attr( $button_color_idle ?: 'unset' ) . ';';
	    $root_vars .= '--lingplus-button-bg-idle: ' . esc_attr( $button_bg_idle ?: 'unset' ) . ';';
	    $root_vars .= '--lingplus-button-border-idle: ' . esc_attr( $button_border_idle ?: 'unset' ) . ';';
	    $root_vars .= '--lingplus-button-color-hover: ' . esc_attr( $button_color_hover ?: 'unset' ) . ';';
	    $root_vars .= '--lingplus-button-bg-hover: ' . esc_attr( $button_bg_hover ?: 'unset' ) . ';';
	    $root_vars .= '--lingplus-button-border-hover: ' . esc_attr( $button_border_hover ?: 'unset' ) . ';';

	    $root_vars .= '--lingplus-button-color-rgb-idle: ' . ( $button_color_idle ? esc_attr(WGL_Framework::hex_to_rgb($button_color_idle)) : 'unset' ) . ';';
	    $root_vars .= '--lingplus-button-bg-rgb-idle: ' . ( $button_bg_idle ? esc_attr(WGL_Framework::hex_to_rgb($button_bg_idle)) : 'unset' ) . ';';
	    $root_vars .= '--lingplus-button-border-rgb-idle: ' . ( $button_border_idle ? esc_attr(WGL_Framework::hex_to_rgb($button_border_idle)) : 'unset' ) . ';';
	    $root_vars .= '--lingplus-button-color-rgb-hover: ' . ( $button_color_hover ? esc_attr(WGL_Framework::hex_to_rgb($button_color_hover)) : 'unset' ) . ';';
	    $root_vars .= '--lingplus-button-bg-rgb-hover: ' . ( $button_bg_hover ? esc_attr(WGL_Framework::hex_to_rgb($button_bg_hover)) : 'unset' ) . ';';
	    $root_vars .= '--lingplus-button-border-rgb-hover: ' . ( $button_border_hover ? esc_attr(WGL_Framework::hex_to_rgb($button_border_hover)) : 'unset' ) . ';';

	    $root_vars .= '--lingplus-cursor-point-color: ' . ( $cursor_point_color ? esc_attr($cursor_point_color) : 'unset' ) . ';';

        $root_vars .= '--lingplus-form-bg-color: ' . ( $form_bg_color ? esc_attr($form_bg_color) : 'unset' ) . ';';
        $root_vars .= '--lingplus-form-bg-color-rgb: ' . ( $form_bg_color ? esc_attr(WGL_Framework::hex_to_rgb($form_bg_color)) : '255,255,255' ) . ';';
        $root_vars .= '--lingplus-form-border-color: ' . ( $form_border_color ? esc_attr($form_border_color) : 'unset' ) . ';';
        $root_vars .= '--lingplus-form-border-color-rgb: ' . ( $form_border_color ? esc_attr(WGL_Framework::hex_to_rgb($form_border_color)) : '255,255,255' ) . ';';

	    $root_vars .= '--lingplus-back-to-top-color: ' . ( $scroll_up_arrow_color ? esc_attr($scroll_up_arrow_color) : 'unset' ) . ';';
	    $root_vars .= '--lingplus-back-to-top-color-bg: ' . ( $scroll_up_arrow_color_bg ? esc_attr($scroll_up_arrow_color_bg) : 'unset' ) . ';';
        if (!empty($scroll_up_arrow_color_border)){
            $root_vars .= '--lingplus-back-to-top-border: 1px solid ' . esc_attr($scroll_up_arrow_color_border) . ';';
        }

        $root_vars .= '--lingplus-primary-rgb: ' . ( $theme_primary_color ? esc_attr(WGL_Framework::hex_to_rgb($theme_primary_color)) : 'unset' ) . ';';
        $root_vars .= '--lingplus-secondary-rgb: ' . ( $theme_secondary_color ? esc_attr(WGL_Framework::hex_to_rgb($theme_secondary_color)) : 'unset' ) . ';';
        $root_vars .= '--lingplus-tertiary-rgb: ' . ( $theme_tertiary_color ? esc_attr(WGL_Framework::hex_to_rgb($theme_tertiary_color)) : 'unset' ) . ';';
        $root_vars .= '--lingplus-quaternary-rgb: ' . ( $theme_quaternary_color ? esc_attr(WGL_Framework::hex_to_rgb($theme_quaternary_color)) : 'unset' ) . ';';
        $root_vars .= '--lingplus-content-rgb: ' . ( $main_font_color ? esc_attr(WGL_Framework::hex_to_rgb($main_font_color)) : 'unset' ) . ';';
        $root_vars .= '--lingplus-header-rgb: ' . ( $h_font_color ? esc_attr(WGL_Framework::hex_to_rgb($h_font_color)) : 'unset' ) . ';';
        $root_vars .= '--lingplus-form-bg-rgb: ' . ( $form_bg_color ? esc_attr(WGL_Framework::hex_to_rgb($form_bg_color)) : 'unset' ) . ';';

        $cart_overlay = WGL_Framework::get_option('cart_overlay_color')['rgba'] ?? '';
        if (!empty($cart_overlay)){
            $root_vars .= '--lingplus-cart-overlay: ' . esc_attr($cart_overlay) . ';';
        }else{
            $root_vars .= '--lingplus-cart-overlay-visibility: none;';
        }

        $body_bg = WGL_Framework::get_option('body_color_bg');
        $body_bg = !empty($body_bg['background-color']) ? $body_bg['background-color'] : '#fff';
        $root_vars .= '--body-background-color: ' . $body_bg . ';';

        $shop_products_overlay = WGL_Framework::get_option('shop_products_overlay')['rgba'] ?? 'transparent';
        $root_vars .= '--lingplus-shop-products-overlay: ' . ( !empty($shop_products_overlay) ? esc_attr($shop_products_overlay) : 'transparent' ) . ';';

        $body_lines_color = WGL_Framework::get_mb_option('body_lines_color', 'mb_body_lines_switch', 'on') ?? 'unset';
        $body_lines_color = is_array($body_lines_color) ? $body_lines_color['rgba'] : $body_lines_color;
        $root_vars .= '--lingplus-body-lines-color: ' . esc_attr($body_lines_color) . ';';
        //* ↑ color variables

        /**
         * Product Filter Columns Width
         */
        for ($i = 1; $i <= 8; $i++) { // Columns 1-8
            ${'col' . $i} = WGL_Framework::get_option('filters_columns_' . $i);
            if (isset(${'col' . $i})){
                $root_vars .= '--lingplus-filters-columns-'.$i.': ' . (${'col'.$i}['width'] ? esc_attr( ${'col'.$i}['width'] ) : '') . ';';
            }
        }
        //* ↑ product filter columns width

        /**
         * Headings Variables
         */
        $header_font = WGL_Framework::get_option( 'header-font' );
        $root_vars .= '--lingplus-header-font-family: ' . ( !empty($header_font['font-family']) ? esc_attr($header_font['font-family']) : 'unset' ) . ';';
        $root_vars .= '--lingplus-header-font-weight: ' . ( !empty($header_font['font-weight']) ? esc_attr($header_font['font-weight']) : 'unset' ) . ';';
        $root_vars .= '--lingplus-header-font-style: ' . ( !empty($header_font['font-style']) ? esc_attr($header_font['font-style']) : 'normal' ) . ';';
        $root_vars .= '--lingplus-header-font-color: ' . $h_font_color . ';';
        $root_vars .= '--lingplus-header-letter-spacing: ' . ( !empty($header_font['letter-spacing']) ? esc_attr(floatval($header_font['letter-spacing'])).'em' : 'normal' ) . ';';

        for ($i = 1; $i <= 6; $i++) { // H1 - H6
            ${'h' . $i} = WGL_Framework::get_option('header-h' . $i);

            $root_vars .= '--lingplus-h'.$i.'-font-family: ' . (!empty(${'h'.$i}['font-family']) ? esc_attr( ${'h'.$i}['font-family'] ) : 'unset') . ';';
            $root_vars .= '--lingplus-h'.$i.'-font-size: ' . (!empty(${'h'.$i}['font-size']) ? esc_attr( ${'h'.$i}['font-size'] ) : 'unset') . ';';
            $root_vars .= '--lingplus-h'.$i.'-line-height: ' . (!empty(${'h'.$i}['line-height']) ? esc_attr( ${'h'.$i}['line-height'] ) : 'unset') . ';';
            $root_vars .= '--lingplus-h'.$i.'-font-weight: ' . (!empty(${'h'.$i}['font-weight']) ? esc_attr( ${'h'.$i}['font-weight'] ) : 'unset') . ';';
            $root_vars .= '--lingplus-h'.$i.'-font-style: ' . (!empty(${'h'.$i}['font-style']) ? esc_attr( ${'h'.$i}['font-style'] ) : 'normal') . ';';
            $root_vars .= '--lingplus-h'.$i.'-text-transform: ' . (!empty(${'h'.$i}['text-transform']) ? esc_attr( ${'h'.$i}['text-transform'] ) : 'unset') . ';';
            $root_vars .= '--lingplus-h'.$i.'-letter-spacing: ' . (!empty(${'h'.$i}['letter-spacing']) ? esc_attr(floatval( ${'h'.$i}['letter-spacing'] )).'em' : 'normal') . ';';
        }
        //* ↑ headings variables

        /**
         * Content Variables
         */
        $main_font = WGL_Framework::get_option( 'main-font' );
        $content_line_height = !empty($main_font['line-height']) && !empty($main_font['font-size']) ? round(((int)$main_font['line-height'] / (int)$main_font['font-size']), 3) : '';

	    $root_vars .= '--lingplus-content-font-family: ' . ( !empty($main_font['font-family']) ? esc_attr($main_font['font-family']) : 'unset') . ';';
	    $root_vars .= '--lingplus-content-font-size: ' . ( !empty($main_font['font-size']) ? esc_attr($main_font['font-size']) : 'unset') . ';';
	    $root_vars .= '--lingplus-content-line-height: ' . esc_attr($content_line_height) . ';';
	    $root_vars .= '--lingplus-content-font-weight: ' . ( !empty($main_font['font-weight']) ? esc_attr($main_font['font-weight']) : 'unset') . ';';
        $root_vars .= '--lingplus-content-font-style: ' . ( !empty($main_font['font-style']) ? esc_attr($main_font['font-style']) : 'normal') . ';';
	    $root_vars .= '--lingplus-content-color: ' . ( $main_font_color ? esc_attr($main_font_color) : 'unset') . ';';
        $root_vars .= '--lingplus-content-letter-spacing: ' . ( !empty($main_font['letter-spacing']) ? esc_attr(floatval($main_font['letter-spacing'])).'em' : 'normal' ) . ';';
        //* ↑ content variables

        /**
         * Additional Variables
         */
        $extra_font = WGL_Framework::get_option('additional-font');
        $root_vars .= '--lingplus-additional-font-family: ' . ( !empty($extra_font['font-family']) ? esc_attr($extra_font['font-family']) : 'unset') . ';';
        $root_vars .= '--lingplus-additional-font-weight: ' . ( !empty($extra_font['font-weight']) ? esc_attr($extra_font['font-weight']) : 'unset') . ';';
        $root_vars .= '--lingplus-additional-font-style: ' . ( !empty($extra_font['font-style']) ? esc_attr($extra_font['font-style']) : 'normal') . ';';
        $root_vars .= '--lingplus-additional-letter-spacing: ' . ( !empty($extra_font['letter-spacing']) ? esc_attr(floatval($extra_font['letter-spacing'])).'em' : 'normal' ) . ';';
        //* ↑ additional variables

        /**
         * Button Variables
         */
        $button_font = WGL_Framework::get_option('button-font');
        $root_vars .= '--lingplus-button-font-family: ' . ( !empty($button_font['font-family']) ? esc_attr($button_font['font-family']) : 'unset') . ';';
        $root_vars .= '--lingplus-button-font-size: ' . ( !empty($button_font['font-size']) ? esc_attr($button_font['font-size']) : 'unset') . ';';
        $root_vars .= '--lingplus-button-font-weight: ' . ( !empty($button_font['font-weight']) ? esc_attr($button_font['font-weight']) : 'unset') . ';';
        $root_vars .= '--lingplus-button-font-style: ' . ( !empty($button_font['font-style']) ? esc_attr($button_font['font-style']) : 'normal') . ';';
        $root_vars .= '--lingplus-button-line-height: ' . ( !empty($button_font['line-height']) ? esc_attr($button_font['line-height']) : 'unset') . ';';
        $root_vars .= '--lingplus-button-letter-spacing: ' . ( !empty($button_font['letter-spacing']) ? esc_attr(floatval($button_font['letter-spacing'])).'em' : 'normal' ) . ';';

        $button_font_m = WGL_Framework::get_option('button-font-mobile');
        if(!empty($button_font_m['font-size'])) $root_vars .= '--lingplus-btn-fs-m: ' . esc_attr($button_font_m['font-size']) . ';';
        if(!empty($button_font_m['line-height'])) $root_vars .= '--lingplus-btn-lh-m: ' . esc_attr($button_font_m['line-height']) . ';';
        if(!empty($button_font_m['letter-spacing'])) $root_vars .= '--lingplus-btn-ls-m: ' . esc_attr($button_font_m['letter-spacing']) . ';';


        $btn_p = WGL_Framework::get_option('button-padding');
        $btn_p  = [
            $btn_p['padding-top'] ?? '0',
            $btn_p['padding-right'] ?? '0',
            $btn_p['padding-bottom'] ?? '0',
            $btn_p['padding-left'] ?? '0',
        ];
        if (array_sum(array_map('intval', $btn_p)) > 0) {
            $root_vars .= '--lingplus-button-padding:' . implode(' ', $btn_p) . ';';
        }

        $btn_p_m = WGL_Framework::get_option('button-padding-mobile');
        $btn_p_m  = [
            $btn_p_m['padding-top'] ?? '0',
            $btn_p_m['padding-right'] ?? '0',
            $btn_p_m['padding-bottom'] ?? '0',
            $btn_p_m['padding-left'] ?? '0',
        ];
        if (array_sum(array_map('intval', $btn_p_m)) > 0) {
            $root_vars .= '--lingplus-btn-p-m:' . implode(' ', $btn_p_m) . ';';
        }

        $root_vars .= '--lingplus-button-border-width:' . (int) WGL_Framework::get_option('button-border-width') . 'px;';
        $root_vars .= '--lingplus-button-border-radius:' . (int) WGL_Framework::get_option('button-radius') . 'px;';


        //* ↑ button variables

        /**
         * Menu Variables
         */
        $menu_font = WGL_Framework::get_option( 'menu-font' );
        $root_vars .= '--lingplus-menu-font-family: ' . ( !empty($menu_font['font-family']) ? esc_attr($menu_font['font-family']) : 'unset') . ';';
        $root_vars .= '--lingplus-menu-font-size: ' . ( !empty($menu_font['font-size']) ? esc_attr($menu_font['font-size']) : 'unset') . ';';
        $root_vars .= '--lingplus-menu-line-height: ' . ( !empty($menu_font['line-height']) ? esc_attr($menu_font['line-height']) : 'unset') . ';';
        $root_vars .= '--lingplus-menu-font-weight: ' . ( !empty($menu_font['font-weight']) ? esc_attr($menu_font['font-weight']) : 'unset') . ';';
        $root_vars .= '--lingplus-menu-font-style: ' . ( !empty($menu_font['font-style']) ? esc_attr($menu_font['font-style']) : 'normal') . ';';
        $root_vars .= '--lingplus-menu-letter-spacing: ' . ( !empty($menu_font['letter-spacing']) ? esc_attr(floatval($menu_font['letter-spacing'])) . 'em' : 'normal') . ';';
        //* ↑ menu variables

        /**
         * Submenu Variables
         */
        $sub_menu_font = WGL_Framework::get_option('sub-menu-font');
        $root_vars .= '--lingplus-submenu-font-family: ' . ( !empty($sub_menu_font['font-family']) ? esc_attr($sub_menu_font['font-family']) : 'unset') . ';';
        $root_vars .= '--lingplus-submenu-font-size: ' . ( !empty($sub_menu_font['font-size']) ? esc_attr($sub_menu_font['font-size']) : 'unset') . ';';
        $root_vars .= '--lingplus-submenu-line-height: ' . ( !empty($sub_menu_font['line-height']) ? esc_attr($sub_menu_font['line-height']) : 'unset') . ';';
        $root_vars .= '--lingplus-submenu-font-weight: ' . ( !empty($sub_menu_font['font-weight']) ? esc_attr($sub_menu_font['font-weight']) : 'normal') . ';';
        $root_vars .= '--lingplus-submenu-font-style: ' . ( !empty($sub_menu_font['font-style']) ? esc_attr($sub_menu_font['font-style']) : 'normal') . ';';
        $root_vars .= '--lingplus-submenu-letter-spacing: ' . ( !empty($sub_menu_font['letter-spacing']) ? esc_attr(floatval($sub_menu_font['letter-spacing'])) . 'em' : 'normal') . ';';

        $sub_menu_color = WGL_Framework::get_option('sub_menu_color')['color'] ?? 'unset';
        $sub_menu_bg = WGL_Framework::get_option('sub_menu_background')['rgba'] ?? 'unset';
        $root_vars .= '--lingplus-submenu-color: ' . ( $sub_menu_color ? esc_attr($sub_menu_color) : 'unset' ) . ';';
        $root_vars .= '--lingplus-submenu-color-rgb: ' . ( $sub_menu_color ? esc_attr(WGL_Framework::hex_to_rgb($sub_menu_color)) : 'unset' ) . ';';
        $root_vars .= '--lingplus-submenu-background: ' . ( $sub_menu_bg ? esc_attr($sub_menu_bg) : 'unset' ) . ';';

        $mob_sub_menu_color = WGL_Framework::get_option('mobile_sub_menu_color') ?? 'unset';
        $mob_sub_menu_color_active = WGL_Framework::get_option('mobile_sub_menu_color_active') ?? 'unset';
        $mob_sub_menu_bg = WGL_Framework::get_option('mobile_sub_menu_background')['rgba'] ?? 'unset';
        $mob_sub_menu_overlay = WGL_Framework::get_option('mobile_sub_menu_overlay')['rgba'] ?? 'unset';
        $root_vars .= '--lingplus-submenu-mobile-color: ' . esc_attr($mob_sub_menu_color) . ';';
        $root_vars .= '--lingplus-submenu-mobile-color-active: ' . esc_attr($mob_sub_menu_color_active) . ';';
        $root_vars .= '--lingplus-submenu-mobile-background: ' . esc_attr($mob_sub_menu_bg) . ';';
        $root_vars .= '--lingplus-submenu-mobile-overlay: ' . esc_attr($mob_sub_menu_overlay) . ';';

        $sub_menu_border = WGL_Framework::get_option('header_sub_menu_bottom_border');
        if ($sub_menu_border) {
            $sub_menu_border_height = WGL_Framework::get_option('header_sub_menu_border_height')['height'] ?? '0';
            $sub_menu_border_color = WGL_Framework::get_option('header_sub_menu_bottom_border_color')['rgba'] ?? 'unset';

            $extra_css .= '.primary-nav ul li ul li:not(:last-child),'
                . '.sitepress_container > .wpml-ls ul ul li:not(:last-child) {'
                    . ($sub_menu_border_height ? 'border-bottom-width: ' . esc_attr($sub_menu_border_height) . 'px;' : '')
                    . ($sub_menu_border_color ? 'border-bottom-color: ' . esc_attr($sub_menu_border_color) . ';' : '')
                    . 'border-bottom-style: solid;'
                . '}';
        }
        //* ↑ submenu variables

        /**
         * Header Mobile
         */
        $header_mobile_height = ((bool)WGL_Framework::get_option('mobile_header') && WGL_Framework::get_option('header_mobile_height')['height']) ? WGL_Framework::get_option('header_mobile_height')['height'] : '60px';

        $root_vars .= '--lingplus-header-mobile-height: ' . esc_attr($header_mobile_height) . ';';
        //* ↑ Header Mobile

        /**
         * Footer Variables
         */
        if (
            WGL_Framework::get_option('footer_switch')
            && 'widgets' === WGL_Framework::get_option('footer_building_tool')
        ) {
	        $footer_text_color = WGL_Framework::get_option('footer_text_color') ?? 'unset';
	        $footer_heading_color = WGL_Framework::get_option('footer_heading_color') ?? 'unset';
	        $copyright_text_color = WGL_Framework::get_mb_option('copyright_text_color', 'mb_copyright_switch', 'on') ?? 'unset';
            $root_vars .= '--lingplus-footer-content-color: ' . esc_attr($footer_text_color) . ';';
            $root_vars .= '--lingplus-footer-heading-color: ' . esc_attr($footer_heading_color) . ';';
            $root_vars .= '--lingplus-copyright-content-color: ' . esc_attr($copyright_text_color) . ';';
        }
        //* ↑ footer variables

        /**
         * Side Panel Variables
         */
        $sidepanel_title_color = WGL_Framework::get_mb_option('side_panel_title_color', 'mb_customize_side_panel', 'custom') ?? 'unset';
        $root_vars .= '--lingplus-sidepanel-title-color: ' . esc_attr($sidepanel_title_color) . ';';
        //* ↑ side panel variables

        /**
         * Encoded SVG variables
         */
        $svg_h_font_color = $h_font_color ? esc_attr($h_font_color) : '#000';
        $root_vars .= '--lingplus-bg-caret-h: url(\'data:image/svg+xml; utf8, '.$this->bg_caret($svg_h_font_color).'\');';
        $root_vars .= '--lingplus-bg-caret-h2: url(\'data:image/svg+xml; utf8, '.$this->bg_caret($svg_h_font_color, 0.5).'\');';
        $root_vars .= '--lingplus-bg-caret-q: url(\'data:image/svg+xml; utf8, '.$this->bg_caret($svg_h_font_color).'\');';
        $root_vars .= '--lingplus-bg-caret-w: url(\'data:image/svg+xml; utf8, '.$this->bg_caret($theme_tertiary_color ? esc_attr($theme_tertiary_color) : '#fff').'\');';
        $root_vars .= '--lingplus-button-loading: url(\'data:image/svg+xml; utf8, '.$this->wgl_button_loading($theme_tertiary_color ? esc_attr($theme_tertiary_color) : '#fff').'\');';
        $root_vars .= '--lingplus-button-loading-h: url(\'data:image/svg+xml; utf8, '.$this->wgl_button_loading($h_font_color ? esc_attr($h_font_color) : '#000').'\');';
        $root_vars .= '--lingplus-button-loading-btn-h: url(\'data:image/svg+xml; utf8, '.$this->wgl_button_loading($button_color_hover ? esc_attr($button_color_hover) : '#000').'\');';
        $root_vars .= '--lingplus-button-success: url(\'data:image/svg+xml; utf8, '.$this->wgl_button_success($theme_tertiary_color ? esc_attr($theme_tertiary_color) : '#fff').'\');';
        $root_vars .= '--lingplus-button-success-h: url(\'data:image/svg+xml; utf8, '.$this->wgl_button_success($h_font_color ? esc_attr($h_font_color) : '#000').'\');';
        $root_vars .= '--lingplus-button-success-btn-h: url(\'data:image/svg+xml; utf8, '.$this->wgl_button_success($button_color_hover ? esc_attr($button_color_hover) : '#000').'\');';
        $root_vars .= '--lingplus-notice-info: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['notice-info'].'\');';
        $root_vars .= '--lingplus-notice-warning: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['notice-warning'].'\');';
        $root_vars .= '--lingplus-notice-success: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['notice-success'].'\');';
        $root_vars .= '--lingplus-notice-error: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['notice-error'].'\');';
        $root_vars .= '--lingplus-search: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['search'].'\');';
        $root_vars .= '--lingplus-arrow-right-h: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['arrow-right'].'\');';
        $root_vars .= '--lingplus-link-h: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['link'].'\');';
        $root_vars .= '--lingplus-quote-blog-h: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['quote-blog'].'\');';
        $root_vars .= '--lingplus-quote-h: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['quote'].'\');';
        $root_vars .= '--lingplus-search-h: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['search'].'\');';
        $root_vars .= '--lingplus-check-h: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['check'].'\');';
        $root_vars .= '--lingplus-check-circle-h: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['check-circle'].'\');';
        $root_vars .= '--lingplus-share-h: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['share'].'\');';
        $root_vars .= '--lingplus-close-h: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['close'].'\');';
        $root_vars .= '--lingplus-cart-h: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['cart'].'\');';
        $root_vars .= '--lingplus-heart-h: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['heart'].'\');';
        $root_vars .= '--lingplus-compare-h: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['compare'].'\');';
        $root_vars .= '--lingplus-caret-down-fill: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['caret-down-fill'].'\');';
        $root_vars .= '--lingplus-heart-pulse: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['heart-pulse'].'\');';
        $root_vars .= '--lingplus-like: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['like'].'\');';
         $root_vars .= '--lingplus-liked: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['liked'].'\');';
        $root_vars .= '--lingplus-like-curved: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg('#ffffff', 1, true)['like-curved'].'\');';
        $root_vars .= '--lingplus-chevron-down: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['chevron-down'].'\');';
        $root_vars .= '--lingplus-plus: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg('#ffffff', 1, true)['plus'].'\');';
        $root_vars .= '--lingplus-dblh: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg('#ffffff', 1, true)['dblh'].'\');';
        $root_vars .= '--lingplus-dots: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($theme_primary_color, 1, true)['dots'].'\');';
        $root_vars .= '--lingplus-level: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['level'].'\');';
        $root_vars .= '--lingplus-alarm: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['alarm'].'\');';
        $root_vars .= '--lingplus-students: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['students'].'\');';
        $root_vars .= '--lingplus-document: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['document'].'\');';
        $root_vars .= '--lingplus-language: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['language'].'\');';
        $root_vars .= '--lingplus-certificate: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['certificate'].'\');';
        $root_vars .= '--lingplus-quizzes: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['quizzes'].'\');';
        $root_vars .= '--lingplus-pencil: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['pencil'].'\');';
        $root_vars .= '--lingplus-resources: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['resources'].'\');';
        $root_vars .= '--lingplus-stars: url(\'data:image/svg+xml; utf8, '.$this->wgl_theme_svg($svg_h_font_color, 1, true)['stars'].'\');';
        //* ↑ encoded SVG variables
	    /**
	     * Title variables
	     */
	    $root_vars .= '--wgl_price_label: "' . esc_html__( 'Price:', 'lingplus' ) . '";';
	    $root_vars .= '--wgl_cart_change_address: "' . esc_html__( 'Change address', 'lingplus' ) . '";';

	    //* ↑ encoded Title variables

        /**
         * Cart variables
         */

        $cart_offset = WGL_Framework::get_option('cart_offset');
        $root_vars .= !empty($cart_offset['top']) ? '--wgl-positioning-cart-top:' . (int) $cart_offset['top'] . ';' : '';
        $root_vars .= !empty($cart_offset['right']) ? '--wgl-positioning-cart-right:' . (int) $cart_offset['right'] . ';' : '';

        $cart_offset_m = WGL_Framework::get_option('cart_offset_m');
        $root_vars .= !empty($cart_offset_m['top']) ? '--wgl-m-positioning-cart-top:' . (int) $cart_offset_m['top'] . ';' : '';
        $root_vars .= !empty($cart_offset_m['right']) ? '--wgl-m-positioning-cart-right:' . (int) $cart_offset_m['right'] . ';' : '';

        //* ↑ encoded Cart variables


        if (class_exists('WGL_Real_Estate')) {
            /**
             * Property
             */

            $root_vars .= '--lingplus-property-color: ' . esc_attr(WGL_Framework::get_option('theme-primary-color') ?? '#232323') . ';';
            $root_vars .= '--lingplus-property-rgb: ' . esc_attr(WGL_Framework::hex_to_rgb(WGL_Framework::get_option('theme-primary-color') ?? '#232323')) . ';';

            foreach(['status', 'type', 'location', 'categories', 'button'] as $v){
                ${'col_top' . $v} = WGL_Framework::get_option($v . '_top_column');
                if(${'col_top' . $v}){
                    $root_vars .= '--lingplus-property-top-columns-'.$v.': ' . (${'col_top' . $v}['width'] ? esc_attr( ${'col_top' . $v}['width'] ) : '') . ';';
                }
            }
            //* ↑ Property
            /**
             * Property Advanced Filter Columns Width
             */
            foreach(['price', 'area', 'bedrooms', 'bathroom', 'floor', 'year', 'categories', 'type', 'ameneties'] as $v){
                ${'col_bottom' . $v} = WGL_Framework::get_option($v . '_bottom_column');
                if(${'col_bottom' . $v}){
                    $root_vars .= '--lingplus-property-bottom-columns-'.$v.': ' . (${'col_bottom' . $v}['width'] ? esc_attr( ${'col_bottom' . $v}['width'] ) : '') . ';';
                }
            }

            $root_vars .= '--lingplus-bg-caret: url(\'data:image/svg+xml; utf8, '.$this->bg_caret($main_font_color).'\');';
            //* ↑ Property advanced filter columns width
        }

	    /**
         * Elementor Container
         */
        $root_vars .= '--lingplus-elementor-container-width: ' . $this->get_elementor_container_width() . 'px;';
        //* ↑ elementor container

        $css_variables = ':root {' . $root_vars . '}';

        $extra_css .= $this->get_mobile_header_extra_css();
        $extra_css .= $this->get_page_title_responsive_extra_css();
        if (
            class_exists('\Elementor\Plugin')
            && version_compare(ELEMENTOR_VERSION, '3.4', '>')
        ) {
            $extra_css .= $this->init_additional_breakpoints();
        }
        return $css_variables . $this->minify_css($extra_css);
    }

    public function bg_caret($fill = '#000', $opacity = '1'){
        $output = '<svg width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg" style="opacity: '.esc_attr($opacity).';"><path d="M1 1L5 5L9 1" stroke="'.esc_attr($fill).'" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/></svg>';
        return $this->get_data_from_svg( $output );
    }

    public function wgl_button_loading($fill = '#fff', $opacity = '1'){
        $output = '<svg xmlns="http://www.w3.org/2000/svg" width="489.698px" height="489.698px" viewBox="0 0 489.698 489.698" preserveAspectRatio="none" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path d="M468.999,227.774c-11.4,0-20.8,8.3-20.8,19.8c-1,74.9-44.2,142.6-110.3,178.9c-99.6,54.7-216,5.6-260.6-61l62.9,13.1    c10.4,2.1,21.8-4.2,23.9-15.6c2.1-10.4-4.2-21.8-15.6-23.9l-123.7-26c-7.2-1.7-26.1,3.5-23.9,22.9l15.6,124.8    c1,10.4,9.4,17.7,19.8,17.7c15.5,0,21.8-11.4,20.8-22.9l-7.3-60.9c101.1,121.3,229.4,104.4,306.8,69.3    c80.1-42.7,131.1-124.8,132.1-215.4C488.799,237.174,480.399,227.774,468.999,227.774z"/><path d="M20.599,261.874c11.4,0,20.8-8.3,20.8-19.8c1-74.9,44.2-142.6,110.3-178.9c99.6-54.7,216-5.6,260.6,61l-62.9-13.1    c-10.4-2.1-21.8,4.2-23.9,15.6c-2.1,10.4,4.2,21.8,15.6,23.9l123.8,26c7.2,1.7,26.1-3.5,23.9-22.9l-15.6-124.8    c-1-10.4-9.4-17.7-19.8-17.7c-15.5,0-21.8,11.4-20.8,22.9l7.2,60.9c-101.1-121.2-229.4-104.4-306.8-69.2    c-80.1,42.6-131.1,124.8-132.2,215.3C0.799,252.574,9.199,261.874,20.599,261.874z"/></svg>';
        return $this->get_data_from_svg( $output );
    }

    public function wgl_button_success($fill = '#fff', $opacity = '1'){
        $output = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" preserveAspectRatio="none" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path d="M0 7.44669L4.79421 12.2501L14 3.05337L12.6784 1.75L4.79421 9.62499L1.30334 6.13414L0 7.44669Z"/></svg>';
        return $this->get_data_from_svg( $output );
    }

    public function get_data_from_svg( $svg ) {
        return str_replace( [ '<', '>', '#' ], [ '%3C', '%3E', '%23' ], $svg );
    }

    /**
     * @param string $fill
     * @param string $opacity
     * @param boolean $clear
     * @return array
     */
    public function wgl_theme_svg($fill = 'currentColor', $opacity = '1', $clear = false){
        $output['notice-info'] = '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="'.esc_attr($fill).'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="opacity: '.esc_attr($opacity).';"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>';

        $output['notice-warning'] = '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="'.esc_attr($fill).'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="opacity: '.esc_attr($opacity).';"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>';

        $output['notice-success'] = '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="'.esc_attr($fill).'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="opacity: '.esc_attr($opacity).';"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>';

        $output['notice-error'] = '<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="'.esc_attr($fill).'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="opacity: '.esc_attr($opacity).';"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>';

        $output['like'] = '<svg width="1em" height="1em" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path d="M0 0h24v24H0z" fill="none"/><path d="M16.5 3c-1.74 0-3.41.81-4.5 2.09C10.91 3.81 9.24 3 7.5 3 4.42 3 2 5.42 2 8.5c0 3.78 3.4 6.86 8.55 11.54L12 21.35l1.45-1.32C18.6 15.36 22 12.28 22 8.5 22 5.42 19.58 3 16.5 3zm-4.4 15.55l-.1.1-.1-.1C7.14 14.24 4 11.39 4 8.5 4 6.5 5.5 5 7.5 5c1.54 0 3.04.99 3.57 2.36h1.87C13.46 5.99 14.96 5 16.5 5c2 0 3.5 1.5 3.5 3.5 0 2.89-3.14 5.74-7.9 10.05z"/></svg>';

        $output['liked'] = '<svg width="1em" height="1em" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path d="M0 0h24v24H0z" fill="none"/><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>';

        $output['link'] = '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="'.esc_attr($fill).'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="opacity: '.esc_attr($opacity).';"><path d="M15 7h3a5 5 0 0 1 5 5 5 5 0 0 1-5 5h-3m-6 0H6a5 5 0 0 1-5-5 5 5 0 0 1 5-5h3"></path><line x1="8" y1="12" x2="16" y2="12"></line></svg>';

        $output['chevron-down'] = '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="'.esc_attr($fill).'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="opacity: '.esc_attr($opacity).';"><polyline points="6 9 12 15 18 9"></polyline></svg>';

        $output['quote-blog'] = '<svg width="1em" height="1em" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path d="M12 12a1 1 0 0 0 1-1V8.558a1 1 0 0 0-1-1h-1.388q0-.527.062-1.054.093-.558.31-.992t.559-.683q.34-.279.868-.279V3q-.868 0-1.52.372a3.3 3.3 0 0 0-1.085.992 4.9 4.9 0 0 0-.62 1.458A7.7 7.7 0 0 0 9 7.558V11a1 1 0 0 0 1 1zm-6 0a1 1 0 0 0 1-1V8.558a1 1 0 0 0-1-1H4.612q0-.527.062-1.054.094-.558.31-.992.217-.434.559-.683.34-.279.868-.279V3q-.868 0-1.52.372a3.3 3.3 0 0 0-1.085.992 4.9 4.9 0 0 0-.62 1.458A7.7 7.7 0 0 0 3 7.558V11a1 1 0 0 0 1 1z"/></svg>';

        $output['heart-pulse'] = '<svg width="1em" height="1em" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path d="M1.475 9C2.702 10.84 4.779 12.871 8 15c3.221-2.129 5.298-4.16 6.525-6H12a.5.5 0 0 1-.464-.314l-1.457-3.642-1.598 5.593a.5.5 0 0 1-.945.049L5.889 6.568l-1.473 2.21A.5.5 0 0 1 4 9z"/><path d="M.88 8C-2.427 1.68 4.41-2 7.823 1.143q.09.083.176.171a3 3 0 0 1 .176-.17C11.59-2 18.426 1.68 15.12 8h-2.783l-1.874-4.686a.5.5 0 0 0-.945.049L7.921 8.956 6.464 5.314a.5.5 0 0 0-.88-.091L3.732 8z"/></svg>';

        $output['quote'] = '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path d="M16 2a2 2 0 0 0-2-2H2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h9.586a1 1 0 0 1 .707.293l2.853 2.853a.5.5 0 0 0 .854-.353zM7.194 4.766q.13.188.227.401c.428.948.393 2.377-.942 3.706a.446.446 0 0 1-.612.01.405.405 0 0 1-.011-.59c.419-.416.672-.831.809-1.22-.269.165-.588.26-.93.26C4.775 7.333 4 6.587 4 5.667S4.776 4 5.734 4c.271 0 .528.06.756.166l.008.004c.169.07.327.182.469.324q.128.125.227.272M11 7.073c-.269.165-.588.26-.93.26-.958 0-1.735-.746-1.735-1.666S9.112 4 10.069 4c.271 0 .528.06.756.166l.008.004c.17.07.327.182.469.324q.128.125.227.272.131.188.228.401c.428.948.392 2.377-.942 3.706a.446.446 0 0 1-.613.01.405.405 0 0 1-.011-.59c.42-.416.672-.831.81-1.22z"/></svg>';

        $output['check'] = '<svg width="1em" height="1em" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425z"/></svg>';

        $output['check-circle'] = '<svg width="1em" height="1em" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/></svg>';

        $output['close'] = '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="'.esc_attr($fill).'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="opacity: '.esc_attr($opacity).';"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';

        $output['delete'] = '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5"/></svg>';

        $output['cart'] = '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="'.esc_attr($fill).'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="opacity: '.esc_attr($opacity).';"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>';

        $output['share'] = '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="'.esc_attr($fill).'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="opacity: '.esc_attr($opacity).';"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line></svg>';

        $output['search'] = '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="'.esc_attr($fill).'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="opacity: '.esc_attr($opacity).';"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>';

        $output['heart'] = '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="'.esc_attr($fill).'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="opacity: '.esc_attr($opacity).';"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>';

        $output['arrow-right'] = '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 18 16" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path fill-rule="evenodd" clip-rule="evenodd" d="M0 7.99999C0 7.70162 0.118527 7.41547 0.329505 7.20449C0.540484 6.99351 0.826631 6.87499 1.125 6.87499H14.1593L9.3285 2.04649C9.11726 1.83524 8.99858 1.54873 8.99858 1.24999C8.99858 0.951242 9.11726 0.664732 9.3285 0.453487C9.53974 0.242242 9.82625 0.123566 10.125 0.123566C10.4237 0.123566 10.7103 0.242242 10.9215 0.453487L17.6715 7.20349C17.7763 7.30799 17.8594 7.43213 17.9161 7.56881C17.9728 7.70549 18.002 7.85201 18.002 7.99999C18.002 8.14796 17.9728 8.29449 17.9161 8.43116C17.8594 8.56784 17.7763 8.69199 17.6715 8.79649L10.9215 15.5465C10.7103 15.7577 10.4237 15.8764 10.125 15.8764C9.82625 15.8764 9.53974 15.7577 9.3285 15.5465C9.11726 15.3352 8.99858 15.0487 8.99858 14.75C8.99858 14.4512 9.11726 14.1647 9.3285 13.9535L14.1593 9.12499H1.125C0.826631 9.12499 0.540484 9.00646 0.329505 8.79548C0.118527 8.58451 0 8.29836 0 7.99999Z"/></svg>';

        $output['caret-down-fill'] = '<svg width="1em" height="1em" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path d="M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z"/></svg>';

        $output['compare'] = '<svg width="1em" height="1em" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path d="M0.83 6.67C0.83 6.45 0.92 6.23 1.08 6.08C1.23 5.92 1.45 5.83 1.67 5.83H7.99L6.08 3.92C5.99 3.85 5.93 3.75 5.89 3.65C5.85 3.55 5.82 3.44 5.82 3.33C5.82 3.22 5.84 3.11 5.89 3.01C5.93 2.91 5.99 2.81 6.07 2.73C6.15 2.66 6.24 2.59 6.34 2.55C6.44 2.51 6.55 2.49 6.66 2.49C6.77 2.49 6.88 2.51 6.99 2.56C7.09 2.6 7.18 2.66 7.26 2.74L10.59 6.08C10.75 6.23 10.83 6.45 10.83 6.67C10.83 6.89 10.75 7.1 10.59 7.26L7.26 10.59C7.18 10.67 7.09 10.73 6.99 10.78C6.88 10.82 6.77 10.84 6.66 10.84C6.55 10.84 6.44 10.82 6.34 10.78C6.24 10.74 6.15 10.68 6.07 10.6C5.99 10.52 5.93 10.43 5.89 10.33C5.84 10.22 5.82 10.11 5.82 10C5.82 9.89 5.85 9.78 5.89 9.68C5.93 9.58 5.99 9.49 6.08 9.41L7.99 7.5H1.67C1.45 7.5 1.23 7.41 1.08 7.26C0.92 7.1 0.83 6.89 0.83 6.67ZM18.33 12.5H12.01L13.92 10.59C14.07 10.43 14.16 10.22 14.16 10C14.15 9.78 14.07 9.58 13.91 9.42C13.76 9.27 13.55 9.18 13.33 9.18C13.11 9.18 12.9 9.26 12.74 9.41L9.41 12.74C9.25 12.9 9.17 13.11 9.17 13.33C9.17 13.55 9.25 13.77 9.41 13.92L12.74 17.26C12.9 17.41 13.11 17.49 13.33 17.49C13.55 17.49 13.76 17.4 13.91 17.25C14.07 17.09 14.15 16.88 14.16 16.66C14.16 16.45 14.07 16.23 13.92 16.08L12.01 14.17H18.33C18.55 14.17 18.77 14.08 18.92 13.92C19.08 13.77 19.17 13.55 19.17 13.33C19.17 13.11 19.08 12.9 18.92 12.74C18.77 12.59 18.55 12.5 18.33 12.5Z"/></svg>';

        $output['user'] = '<svg width="1em" height="1em" viewBox="0 0 300 300" xmlns="http://www.w3.org/2000/svg" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path d="M288.38 275C288.38 281.9 282.79 287.5 275.88 287.5S263.38 281.9 263.38 275C263.38 230.89 237.99 191.84 198.4 173.37C184.7 182.27 168.41 187.5 150.89 187.5C133.31 187.5 116.95 182.24 103.22 173.27C91.4 178.85 80.45 186.36 71.34 195.47C50.09 216.72 38.38 244.97 38.38 275C38.38 281.9 32.79 287.5 25.88 287.5S13.38 281.9 13.38 275C13.38 238.29 27.69 203.77 53.66 177.79C62.35 169.09 72.46 161.64 83.29 155.49C70.87 140.38 63.39 121.05 63.39 100C63.39 51.75 102.65 12.5 150.89 12.5S238.39 51.75 238.39 100C238.39 121 230.95 140.28 218.57 155.37C261.48 179.53 288.38 224.67 288.38 275zM150.89 37.5C116.43 37.5 88.39 65.54 88.39 100S116.43 162.5 150.89 162.5S213.39 134.46 213.39 100S185.35 37.5 150.89 37.5z"/></svg>';

        $output['like-curved'] = '<svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg" style="opacity: '.esc_attr($opacity).';"><path fill="'.esc_attr($fill).'" d="M8.29681 20C6.80061 17.5027 4.82009 15.3415 3.1464 12.9621C1.47271 10.5826 0.073194 7.85936 0.00247995 4.94093C-0.0300203 3.60113 0.252465 2.19324 1.11365 1.17399C1.97483 0.154742 3.5117 -0.347722 4.68898 0.269392C5.49599 0.692448 5.99789 1.53204 6.38441 2.3636C7.18208 4.07967 7.66698 5.94361 7.80767 7.83409C8.96989 5.62051 9.92879 1.58895 13.2621 2.37005C14.4639 2.65169 15.4535 3.69666 15.8108 4.87622C16.5989 7.47927 14.7554 10.0448 13.3956 12.0686C11.658 14.6549 9.69974 17.2023 8.29681 20Z"/></svg>';

        $output['plus'] = '<svg width="1em" height="1em" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="'.esc_attr($fill).'"  style="opacity: '.esc_attr($opacity).';" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="9" y1="2" x2="9" y2="16"></line><line x1="2" y1="9" x2="16" y2="9"></line></svg>';

        $output['dblh'] = '<svg width="1em" height="1em" viewBox="0 0 28 28" xmlns="http://www.w3.org/2000/svg" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path d="M26.0441 18.5947L26.14 18.4989C28.6213 16.0176 28.6213 11.9792 26.14 9.49791L26.0441 9.40204C24.4966 7.85458 22.3451 7.27356 20.3413 7.65515C20.7229 5.65324 20.1419 3.49983 18.5944 1.95237L18.5005 1.85841C16.0192 -0.622889 11.9808 -0.622889 9.4995 1.85841L9.40363 1.95429C7.85617 3.50175 7.27515 5.65324 7.65674 7.65515C5.65482 7.27356 3.50334 7.85458 1.95588 9.40204L1.86 9.496C-0.621302 11.9773 -0.621302 16.0157 1.86 18.497L1.95396 18.5909C3.50142 20.1384 5.65291 20.7194 7.65482 20.3378C7.27323 22.3416 7.85425 24.4931 9.40171 26.0387L9.49759 26.1345C11.9789 28.6158 16.0172 28.6158 18.4985 26.1345L18.5944 26.0387C20.1419 24.4912 20.7229 22.3397 20.3413 20.3359C22.3432 20.7175 24.4966 20.1365 26.0441 18.589V18.5947ZM24.4928 17.0435C22.8667 18.6695 20.2224 18.6695 18.5963 17.0435L18.5484 16.9955L16.9971 18.5468L17.045 18.5947C18.6711 20.2208 18.6711 22.8651 17.045 24.4912L16.9511 24.5871C15.325 26.2132 12.6788 26.2132 11.0546 24.5871L10.9588 24.4912C9.33268 22.8651 9.33268 20.2208 10.9588 18.5947L11.0067 18.5468L9.4554 16.9955L9.40746 17.0435C7.78138 18.6695 5.13517 18.6695 3.51101 17.0435L3.41705 16.9495C1.79097 15.3234 1.79097 12.6791 3.41705 11.053L3.51293 10.9591C5.139 9.33301 7.7833 9.33301 9.40938 10.9591L9.45732 11.007L11.0086 9.45573L10.9607 9.40779C9.33459 7.78171 9.33459 5.13742 10.9607 3.51134L11.0546 3.41738C12.6807 1.7913 15.325 1.7913 16.9511 3.41738L17.045 3.51134C18.6711 5.13742 18.6711 7.78171 17.045 9.40779L16.9971 9.45573L18.5484 11.007L18.5963 10.9591C20.2224 9.33301 22.8667 9.33301 24.4928 10.9591L24.5887 11.055C26.2147 12.681 26.2147 15.3253 24.5887 16.9514L24.4928 17.0473V17.0435Z"/><path d="M12.2149 17.2694L14.0001 15.4841L15.7853 17.2694L17.3366 15.7181L15.5514 13.9328L17.3366 12.1476L15.7853 10.5963L14.0001 12.3815L12.2149 10.5963L10.6636 12.1476L12.4488 13.9328L10.6636 15.7181L12.2149 17.2694Z"/></svg>';

        $output['dots'] = '<svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="4" cy="4" r="4" fill="'.esc_attr($fill).'"/></svg>';

        $output['level'] = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path fill-rule="evenodd" d="M11.5 2a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3M9.05 3a2.5 2.5 0 0 1 4.9 0H16v1h-2.05a2.5 2.5 0 0 1-4.9 0H0V3zM4.5 7a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3M2.05 8a2.5 2.5 0 0 1 4.9 0H16v1H6.95a2.5 2.5 0 0 1-4.9 0H0V8zm9.45 4a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3m-2.45 1a2.5 2.5 0 0 1 4.9 0H16v1h-2.05a2.5 2.5 0 0 1-4.9 0H0v-1z"/></svg>';

        $output['alarm'] = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path d="M8.5 5.5a.5.5 0 0 0-1 0v3.362l-1.429 2.38a.5.5 0 1 0 .858.515l1.5-2.5A.5.5 0 0 0 8.5 9z"/><path d="M6.5 0a.5.5 0 0 0 0 1H7v1.07a7.001 7.001 0 0 0-3.273 12.474l-.602.602a.5.5 0 0 0 .707.708l.746-.746A6.97 6.97 0 0 0 8 16a6.97 6.97 0 0 0 3.422-.892l.746.746a.5.5 0 0 0 .707-.708l-.601-.602A7.001 7.001 0 0 0 9 2.07V1h.5a.5.5 0 0 0 0-1zm1.038 3.018a6 6 0 0 1 .924 0 6 6 0 1 1-.924 0M0 3.5c0 .753.333 1.429.86 1.887A8.04 8.04 0 0 1 4.387 1.86 2.5 2.5 0 0 0 0 3.5M13.5 1c-.753 0-1.429.333-1.887.86a8.04 8.04 0 0 1 3.527 3.527A2.5 2.5 0 0 0 13.5 1"/></svg>';

        $output['students'] = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1zm-7.978-1L7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002-.014.002zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4m3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0M6.936 9.28a6 6 0 0 0-1.23-.247A7 7 0 0 0 5 9c-4 0-5 3-5 4q0 1 1 1h4.216A2.24 2.24 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816M4.92 10A5.5 5.5 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275ZM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0m3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4"/></svg>';

        $output['document'] = '<svg  width="32" height="32" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path d="m28.072 5.765-3.815-3.815c-.548-.548-1.276-.85-2.05-.85h-15.228c-2.15 0-3.9 1.75-3.9 3.9v22c0 2.15 1.75 3.9 3.9 3.9h18.043c2.15 0 3.9-1.75 3.9-3.9v-19.185c-.001-.775-.302-1.503-.85-2.05zm-5.087-2.543 3.815 3.815c.208.208.322.484.322.778v.718h-4.525c-.606 0-1.1-.494-1.1-1.1v-4.533h.711c.289 0 .572.118.777.322zm2.036 25.878h-18.042c-1.158 0-2.1-.942-2.1-2.1v-22c0-1.158.942-2.1 2.1-2.1h12.718v4.533c0 1.599 1.301 2.9 2.9 2.9h4.525v16.667c0 1.158-.943 2.1-2.101 2.1z"/><path d="m21.934 15.299-2.168 1.747-.569-.725c-.306-.391-.872-.459-1.263-.153s-.46.872-.153 1.263l1.131 1.443c.148.189.367.312.606.339.034.004.068.006.102.006.205 0 .404-.069.564-.199l2.878-2.319c.387-.312.448-.878.136-1.265-.311-.387-.878-.448-1.264-.137z"/><path d="m15.165 16.535h-5.663c-.497 0-.9.403-.9.9s.403.9.9.9h5.663c.497 0 .9-.403.9-.9s-.403-.9-.9-.9z"/><path d="m21.934 20.414-2.168 1.747-.569-.725c-.306-.391-.872-.46-1.263-.153s-.46.872-.153 1.263l1.131 1.443c.148.189.367.312.606.339.034.004.068.006.102.006.205 0 .404-.069.564-.199l2.878-2.319c.387-.312.448-.878.136-1.265-.311-.388-.878-.449-1.264-.137z"/><path d="m15.165 21.649h-5.663c-.497 0-.9.403-.9.9s.403.9.9.9h5.663c.497 0 .9-.403.9-.9s-.403-.9-.9-.9z"/></svg>';

        $output['language'] = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m7.5-6.923c-.67.204-1.335.82-1.887 1.855q-.215.403-.395.872c.705.157 1.472.257 2.282.287zM4.249 3.539q.214-.577.481-1.078a7 7 0 0 1 .597-.933A7 7 0 0 0 3.051 3.05q.544.277 1.198.49zM3.509 7.5c.036-1.07.188-2.087.436-3.008a9 9 0 0 1-1.565-.667A6.96 6.96 0 0 0 1.018 7.5zm1.4-2.741a12.3 12.3 0 0 0-.4 2.741H7.5V5.091c-.91-.03-1.783-.145-2.591-.332M8.5 5.09V7.5h2.99a12.3 12.3 0 0 0-.399-2.741c-.808.187-1.681.301-2.591.332zM4.51 8.5c.035.987.176 1.914.399 2.741A13.6 13.6 0 0 1 7.5 10.91V8.5zm3.99 0v2.409c.91.03 1.783.145 2.591.332.223-.827.364-1.754.4-2.741zm-3.282 3.696q.18.469.395.872c.552 1.035 1.218 1.65 1.887 1.855V11.91c-.81.03-1.577.13-2.282.287zm.11 2.276a7 7 0 0 1-.598-.933 9 9 0 0 1-.481-1.079 8.4 8.4 0 0 0-1.198.49 7 7 0 0 0 2.276 1.522zm-1.383-2.964A13.4 13.4 0 0 1 3.508 8.5h-2.49a6.96 6.96 0 0 0 1.362 3.675c.47-.258.995-.482 1.565-.667m6.728 2.964a7 7 0 0 0 2.275-1.521 8.4 8.4 0 0 0-1.197-.49 9 9 0 0 1-.481 1.078 7 7 0 0 1-.597.933M8.5 11.909v3.014c.67-.204 1.335-.82 1.887-1.855q.216-.403.395-.872A12.6 12.6 0 0 0 8.5 11.91zm3.555-.401c.57.185 1.095.409 1.565.667A6.96 6.96 0 0 0 14.982 8.5h-2.49a13.4 13.4 0 0 1-.437 3.008M14.982 7.5a6.96 6.96 0 0 0-1.362-3.675c-.47.258-.995.482-1.565.667.248.92.4 1.938.437 3.008zM11.27 2.461q.266.502.482 1.078a8.4 8.4 0 0 0 1.196-.49 7 7 0 0 0-2.275-1.52c.218.283.418.597.597.932m-.488 1.343a8 8 0 0 0-.395-.872C9.835 1.897 9.17 1.282 8.5 1.077V4.09c.81-.03 1.577-.13 2.282-.287z"/></svg>';

        $output['certificate'] = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path d="M9.669.864 8 0 6.331.864l-1.858.282-.842 1.68-1.337 1.32L2.6 6l-.306 1.854 1.337 1.32.842 1.68 1.858.282L8 12l1.669-.864 1.858-.282.842-1.68 1.337-1.32L13.4 6l.306-1.854-1.337-1.32-.842-1.68zm1.196 1.193.684 1.365 1.086 1.072L12.387 6l.248 1.506-1.086 1.072-.684 1.365-1.51.229L8 10.874l-1.355-.702-1.51-.229-.684-1.365-1.086-1.072L3.614 6l-.25-1.506 1.087-1.072.684-1.365 1.51-.229L8 1.126l1.356.702z"/><path d="M4 11.794V16l4-1 4 1v-4.206l-2.018.306L8 13.126 6.018 12.1z"/></svg>';

        $output['quizzes'] = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/><path d="M5.255 5.786a.237.237 0 0 0 .241.247h.825c.138 0 .248-.113.266-.25.09-.656.54-1.134 1.342-1.134.686 0 1.314.343 1.314 1.168 0 .635-.374.927-.965 1.371-.673.489-1.206 1.06-1.168 1.987l.003.217a.25.25 0 0 0 .25.246h.811a.25.25 0 0 0 .25-.25v-.105c0-.718.273-.927 1.01-1.486.609-.463 1.244-.977 1.244-2.056 0-1.511-1.276-2.241-2.673-2.241-1.267 0-2.655.59-2.75 2.286m1.557 5.763c0 .533.425.927 1.01.927.609 0 1.028-.394 1.028-.927 0-.552-.42-.94-1.029-.94-.584 0-1.009.388-1.009.94"/></svg>';

        $output['pencil'] = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" width="32" height="32" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path d="m29.378 2.623c-2.027-2.026-5.324-2.026-7.352 0l-18.568 18.568c-.588.588-1.001 1.327-1.195 2.137l-1.096 4.593c-.196.823.044 1.671.642 2.27.461.461 1.07.709 1.702.709.188 0 .379-.022.568-.067l4.594-1.096c.81-.194 1.549-.607 2.137-1.195l18.568-18.568c.981-.982 1.522-2.287 1.522-3.676 0-1.388-.541-2.694-1.522-3.675zm-5.389 10.193-4.805-4.805 1.319-1.319 4.805 4.805zm-20.328 16.266c-.305.074-.505-.091-.579-.164-.073-.074-.236-.277-.164-.579l.958-4.014 3.799 3.799zm5.876-1.813c-.029.029-.068.046-.098.074l-4.782-4.782c.028-.03.045-.069.074-.098l13.18-13.179 4.805 4.805zm18.567-18.568-1.523 1.523-4.805-4.805 1.524-1.523c.662-.663 1.532-.994 2.402-.994s1.74.331 2.402.994c.643.642.996 1.495.996 2.402.001.908-.353 1.761-.996 2.403z"/></svg>';

        $output['resources'] = '<svg xmlns="http://www.w3.org/2000/svg" height="512" viewBox="0 0 64 64" width="512" data-name="Line Expand"><path d="m10 3v58h45v-58zm43 56h-41v-54h41z"/><path d="m21 30h-6v6h6zm-2 4h-2v-2h2z"/><path d="m21 40h-6v6h6zm-2 4h-2v-2h2z"/><path d="m21 50h-6v6h6zm-2 4h-2v-2h2z"/><path d="m47 14h2v-2h2v-2h-2v-2h-2v2h-2v2h2z"/><path d="m16 24h33v2h-33z"/><path d="m25 32h24v2h-24z"/><path d="m25 37h20v2h-20z"/><path d="m25 42h24v2h-24z"/><path d="m25 47h24v2h-24z"/><path d="m25 52h14v2h-14z"/><path d="m41.7441 8h-2.4882l-3.45 11.5h2.0882l.85-2.833h3.5116l.85 2.833h2.0882zm-2.4 6.667 1.1559-3.8535 1.1559 3.8535z"/></svg>';

        $output['stars'] = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="'.esc_attr($fill).'" style="opacity: '.esc_attr($opacity).';"><path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"/></svg>';

        $output = apply_filters('wgl_filter_theme_svg', $output);
        return $clear ? $this->get_data_from_svg( $output ) : $output;
    }


    public function init_additional_breakpoints()
    {
        $extra_css = '';
        $breakpoints = array_reverse(\Elementor\Plugin::$instance->breakpoints->get_active_breakpoints());
        $extra_css .= $this->content_alignment_responsive();
        $extra_css .= $this->media_content_responsive();
        $extra_css .= $this->hide_element_responsive(false, '-desktop');
        foreach ( $breakpoints as $breakpoint_name => $breakpoint ) {
            $extra_css .= $this->content_alignment_responsive($breakpoints[$breakpoint_name]->get_value(), '-'. $breakpoint_name);
            $extra_css .= $this->media_content_responsive($breakpoints[$breakpoint_name]->get_value(), '-'. $breakpoint_name);
            $extra_css .= $this->media_alignment_responsive($breakpoints[$breakpoint_name]->get_value(), '-'. $breakpoint_name);
            $extra_css .= $this->hide_element_responsive($breakpoints[$breakpoint_name]->get_value(), '-'. $breakpoint_name);
		}
        return $extra_css;
    }

    public function hide_element_responsive( $value = false, $media = '' )
    {
        $resolution = '-widescreen' === $media ? 'min' : 'max';
        $extra_css = $value ? '@media ('.$resolution.'-width: '.$value.'px) {' : '';
        $extra_css .= '
            .wgl-hidden'.$media.' {
                display: none;
            }';
        $extra_css .= $value ? '}' : '';

        return $extra_css;
    }

    public function content_alignment_responsive( $value = false, $media = '' )
    {
        $resolution = '-widescreen' === $media ? 'min' : 'max';
        $extra_css = $value ? '@media ('.$resolution.'-width: '.$value.'px) {' : '';
        $extra_css .= '
            body .a'.$media.'left {
                text-align: left;
            }
            body .a'.$media.'center {
                text-align: center;
            }
            body .a'.$media.'right {
                text-align: right;
            }
            body .a'.$media.'justify {
                text-align: justify;
            }';
        $extra_css .= $value ? '}' : '';

        return $extra_css;
    }

    public function media_alignment_responsive( $value = false, $media = '' )
    {
        $resolution = '-widescreen' === $media ? 'min' : 'max';
        $extra_css = $value ? '@media ('.$resolution.'-width: '.$value.'px) {' : '';
        $extra_css .= '
            body .a'.$media.'center .wgl-layout-left{
                justify-content: center;
            }
            body .a'.$media.'center .wgl-layout-right{
                justify-content: center;
            }
            body .a'.$media.'left .wgl-layout-left {
                justify-content: flex-start;
            }
            body .a'.$media.'left .wgl-layout-right {
                justify-content: flex-end;
            }

            body .a'.$media.'right .wgl-layout-left{
                justify-content: flex-end;
            }
            body .a'.$media.'right .wgl-layout-right{
                justify-content: flex-start;
            }';
        $extra_css .= $value ? '}' : '';

        return $extra_css;
    }

    public function media_content_responsive( $value = false, $media = '' )
    {
        $resolution = '-widescreen' === $media ? 'min' : 'max';
        $extra_css = $value ? '@media ('.$resolution.'-width: '.$value.'px) {' : '';
        $extra_css .= '
            body .wgl-layout'.$media.'-top {
                flex-direction: column;
            }
            body .wgl-layout'.$media.'-bottom {
                flex-direction: column-reverse;
            }
            body .wgl-layout'.$media.'-left {
                flex-direction: row;
            }
            body .wgl-layout'.$media.'-right {
                flex-direction: row-reverse;
            }';
        $extra_css .= $value ? '}' : '';

        return $extra_css;
    }

    public function get_elementor_container_width()
    {
        if (
            did_action('elementor/loaded')
            && defined('ELEMENTOR_VERSION')
        ) {
            if (version_compare(ELEMENTOR_VERSION, '3.0', '<')) {
                $container_width = get_option('elementor_container_width') ?: 1140;
            } else {
                $kit_id = (new \Elementor\Core\Kits\Manager())->get_active_id();
                $meta_key = \Elementor\Core\Settings\Page\Manager::META_KEY;
                $kit_settings = get_post_meta($kit_id, $meta_key, true);
                $container_width = $kit_settings['container_width']['size'] ?? 1140;
            }
        }

        return $container_width ?? 1170;
    }

    protected function get_mobile_header_extra_css()
    {
        $extra_css = '';

        $this->get_elementor_css_cache_header();

        if (WGL_Framework::get_option('mobile_header') && 'elementor' !== WGL_Framework::get_option('mobile_header_building_tool')) {
            $mobile_background = WGL_Framework::get_option('mobile_background')['rgba'] ?? '';
            $mobile_color = WGL_Framework::get_option('mobile_color');
            $mobile_border_color = WGL_Framework::get_option('mobile_border_color')['rgba'] ?? '';

            $extra_css .= '.wgl-theme-header {'
                    . 'background-color: ' . esc_attr($mobile_background) . ' !important;'
                    . 'color: ' . esc_attr($mobile_color) . ' !important;'
                    . 'border-bottom: 1px solid ' . esc_attr($mobile_border_color) . ' !important;'
                . '}';
        }

        if ('elementor' !== WGL_Framework::get_option('mobile_header_building_tool')) {
            $extra_css .= 'header.wgl-theme-header .wgl-mobile-header {'
                    . 'display: block;'
                . '}'
                . '.wgl-site-header,'
                . '.wgl-theme-header .primary-nav {'
                    . 'display: none;'
                . '}'
                . '.wgl-theme-header .hamburger-box {'
                    . 'display: inline-flex;'
                . '}'
                . 'header.wgl-theme-header .mobile_nav_wrapper .primary-nav {'
                    . 'display: block;'
                . '}';
        }else{
            $extra_css .= '.wgl-menu-outer_content .elementor-mobile-breakpoint .primary-nav,
            body.single-header.elementor-editor-active .wgl-site-header .wgl-menu-outer_content .elementor-mobile-breakpoint .primary-nav{
                display:block;
            }
            .elementor-mobile-breakpoint .hamburger-box,
            body.single-header.elementor-editor-active .wgl-site-header .elementor-mobile-breakpoint .hamburger-box{
                display:block;
            }
            .wgl-menu-outer_content .elementor-mobile-breakpoint .hamburger-box,
            body.single-header.elementor-editor-active .wgl-site-header .wgl-menu-outer_content .elementor-mobile-breakpoint .hamburger-box{
                display:none;
            }
            body .wgl-mobile-header{
                display:block;
            }
            .wgl-theme-header .hamburger-box{
                display:inline-flex;
            }
            body .wgl-mobile-header .wgl-header-row{
                display: none;
            }';
        }

        $extra_css .= '.wgl-theme-header .wgl-sticky-header {'
                . 'display: none;'
            . '}'
            . '.wgl-page-socials {'
                . 'display: none;'
            . '}'
            . '.wgl-body-bg {'
                . 'top: var(--lingplus-header-mobile-height) !important;'
            . '}';

        $mobile_sticky = WGL_Framework::get_option('mobile_sticky');
        $mobile_over_content = WGL_Framework::get_option('mobile_over_content');

        if ('elementor' === WGL_Framework::get_option('mobile_header_building_tool')) {
            if (
                !empty($this->header_page_id)
                && did_action('elementor/loaded')
            ) {
                // Get the page settings manager
                $page_settings_manager = \Elementor\Core\Settings\Manager::get_settings_managers('page');

                // Get the settings model for header post
                $page_settings_model = $page_settings_manager->get_model($this->header_page_id);

                $mobile_sticky = $page_settings_model->get_data('settings')['mobile_sticky'] ?? '';
                $mobile_over_content = $page_settings_model->get_data('settings')['header_on_bg'] ?? '';
            }
        }

        if ($mobile_over_content) {
            $extra_css .= 'body .wgl-theme-header {'
                    . 'position: absolute;'
                    . 'z-index: 1001;'
                    . 'width: 100%;'
                    . 'left: 0;'
                    . 'top: 0;'
                . '}';

            if ($mobile_sticky) {
                $extra_css .= 'body .wgl-theme-header .wgl-mobile-header {'
                        . 'position: absolute;'
                        . 'left: 0;'
                        . 'width: 100%;'
                    . '}';
            }

        }

        if ( $mobile_sticky ) {
            $extra_css .= 'body .wgl-theme-header,'
                . 'body .wgl-theme-header.header_overlap {'
                .   'position: sticky;'
                .   'top: 0;'
                . '}'
                . '.admin-bar .wgl-theme-header{'
                .   'top: var(--admin-bar-height);'
                . '}'
                . 'body.mobile_switch_on{'
                .   'position: static !important;'
                . '}'
                . 'body.admin-bar .sticky_mobile .wgl-menu_outer{'
                .   'top: 0px;'
                .   'height: 100vh;'
                . '}'
                . '.wgl-theme-header .wgl_notices_wrapper{'
                .   'transform: translateY(calc(var(--height) + var(--admin-bar-height))) !important;'
                . '}';
        }

        $extra_css .= 'body{'
            . '--lingplus-button-padding-mobile: var(--lingplus-btn-p-m);'
            . '--lingplus-button-font-size-mobile: var(--lingplus-btn-fs-m);'
            . '--lingplus-button-line-height-mobile: var(--lingplus-btn-lh-m);'
            . '--lingplus-button-letter-spacing-mobile: var(--lingplus-btn-ls-m);'
            . '}';

        $extra_css .= 'body .wgl-theme-header .mini_cart-overlay{'
                . 'top: calc(-1px * var(--wgl-m-positioning-cart-top, var(--positioning-size)));'
                . 'right: calc(-1px * var(--wgl-m-positioning-cart-right, var(--positioning-size)));'
            . '}';
        $extra_css .= 'body .wgl-theme-header .wgl_notices_wrapper{'
                . '--positioning-size: 0;'
                . 'max-width: calc(100% - calc(var(--wgl-m-positioning-cart-right, var(--positioning-size)) * 2px));'
                . 'padding-right: 0;'
                . 'top: calc(1px * var(--wgl-m-positioning-cart-top, var(--positioning-size)));'
                . 'right: calc(1px * var(--wgl-m-positioning-cart-right, var(--positioning-size)));'
            . '}';
        $extra_css .= 'body div.wc-block-components-notice-banner{'
                . 'margin-bottom: calc(1px * var(--wgl-m-positioning-cart-right, var(--positioning-size)));'
            . '}';
        $extra_css .= 'body .wgl-theme-header .wgl_notices_wrapper.stick_top{'
                . 'top: max(1px * var(--wgl-m-positioning-cart-top, var(--positioning-size)), 0px);'
            . '}';

        $extra_css2 = '.wgl-theme-header .wgl-sticky-header.sticky_active ~ .wgl_notices_wrapper {'
                . 'transform: translateY(calc(var(--sticky-height) + var(--admin-bar-height)));'
            . '}';

        return '@media only screen and (max-width: ' . $this->get_header_mobile_breakpoint() . 'px) {' . $extra_css . '}'.
            '@media only screen and (min-width: ' . ((int)$this->get_header_mobile_breakpoint() + 1) . 'px) {' . $extra_css2 . '}';
    }

    protected function get_header_mobile_breakpoint()
    {
        $elementor_breakpoint = '';

        if (
            'elementor' === $this->header_building_tool
            && $this->header_page_id
            && did_action('elementor/loaded')
        ) {
            $settings_manager = \Elementor\Core\Settings\Manager::get_settings_managers('page');
            $settings_model = $settings_manager->get_model($this->header_page_id);

            $elementor_breakpoint = $settings_model->get_data('settings')['mobile_breakpoint'] ?? '';
        }

        return $elementor_breakpoint ?: (int) WGL_Framework::get_option('header_mobile_queris');
    }

    protected function get_page_title_responsive_extra_css()
    {
        $queried_post_type = get_post_type();
        $responsive_disabled = ! WGL_Framework::get_option( 'page_title_resp_switch' );

        if (
            $this->RWMB_is_active()
            && 'on' === rwmb_meta('mb_page_title_switch')
            && rwmb_meta('mb_page_title_resp_switch')
        ) {
            $responsive_disabled = false;
        }

        if ( $responsive_disabled ) {
            // Bailout.
            return;
        }

        $pt_padding = WGL_Framework::get_mb_option('page_title_resp_padding', 'mb_page_title_resp_switch', true);
        $pt_margin = WGL_Framework::get_mb_option('page_title_resp_margin', 'mb_page_title_resp_switch', true);

        $extra_css = '.page-header {'
            . (!empty($pt_padding['padding-top']) ? 'padding-top: ' . esc_attr((int) $pt_padding['padding-top']) . 'px !important;' : '')
            . (!empty($pt_padding['padding-bottom']) ? 'padding-bottom: ' . esc_attr((int) $pt_padding['padding-bottom']) . 'px !important;' : '')
            . (!empty($pt_margin['margin-bottom']) ? 'margin-bottom: ' . esc_attr((int) $pt_margin['margin-bottom']) . 'px !important;' : '')
            . 'min-height: auto !important;'
        . '}';

        $breadcrumbs_switch = WGL_Framework::get_mb_option('page_title_resp_breadcrumbs_switch', 'mb_page_title_resp_switch', true);

        //* Title
        $pt_font = WGL_Framework::get_mb_option('page_title_resp_font', 'mb_page_title_resp_switch', true);
        $pt_color = !empty($pt_font['color']) ? 'color: ' . esc_attr($pt_font['color']) . ' !important;' : '';
        $pt_f_size = !empty($pt_font['font-size']) ? ' font-size: ' . esc_attr((int) $pt_font['font-size']) . 'px !important;' : '';
        $pt_line_height = !empty($pt_font['line-height']) ? ' line-height: ' . esc_attr((int) $pt_font['line-height']) . 'px !important;' : '';
        $pt_additional_style = !(bool) $breadcrumbs_switch ? ' margin-bottom: 0 !important;' : '';
        $title_style = $pt_color . $pt_f_size . $pt_line_height . $pt_additional_style;

        $extra_css .= '.page-header_content .page-header_title {' . $title_style . '}';

        //* Breadcrumbs
        $breadcrumbs_font = WGL_Framework::get_mb_option('page_title_resp_breadcrumbs_font', 'mb_page_title_resp_switch', true);
        $breadcrumbs_color = !empty($breadcrumbs_font['color']) ? 'color: ' . esc_attr($breadcrumbs_font['color']) . ' !important;' : '';
        $breadcrumbs_f_size = !empty($breadcrumbs_font['font-size']) ? 'font-size: ' . esc_attr((int) $breadcrumbs_font['font-size']) . 'px !important;' : '';
        $breadcrumbs_line_height = !empty($breadcrumbs_font['line-height']) ? 'line-height: ' . esc_attr((int) $breadcrumbs_font['line-height']) . 'px !important;' : '';
        $breadcrumbs_display = !(bool) $breadcrumbs_switch ? 'display: none !important;' : '';
        $breadcrumbs_style = $breadcrumbs_color . $breadcrumbs_f_size . $breadcrumbs_line_height . $breadcrumbs_display;

        $extra_css .= '.page-header_content .page-header_breadcrumbs {' . $breadcrumbs_style . '}';

        //* Blog Single Type 3
        if (
            is_single()
            && 'post' === get_post_type()
            && '3' === WGL_Framework::get_mb_option('post_single_type_layout', 'mb_post_layout_conditional', 'custom')
        ) {
            $blog_t3_padding = WGL_Framework::get_option('single_padding_layout_3');
            $blog_t3_p_top = $blog_t3_padding[ 'padding-top' ] ?? '';
            $blog_t3_p_bottom = $blog_t3_padding[ 'padding-bottom' ] ?? '';
            $blog_t3_p_top_responsive = $blog_t3_p_top > $blog_t3_p_bottom ? 80 + (int) $blog_t3_p_bottom : (int) $blog_t3_p_top;
            $blog_t3_p_top_responsive = $blog_t3_p_top_responsive > 200 ? 200 : $blog_t3_p_top_responsive;
            $blog_t3_style = 'padding-top: ' . $blog_t3_p_top_responsive . 'px !important;';
            $blog_t3_style .= 'padding-bottom: 50px !important;';

            $extra_css .= '.single-post .post_featured_bg > .blog-post {' . esc_attr( $blog_t3_style ) . '}';
        }

        $pt_breakpoint = (int) WGL_Framework::get_mb_option('page_title_resp_resolution', 'mb_page_title_resp_switch', true);

        return '@media (max-width: ' . $pt_breakpoint . 'px) {' . $extra_css . '}';
    }

    /**
     * Enqueue theme stylesheets
     *
     * Function keeps track of already enqueued stylesheets and stores them in `enqueued_stylesheets[]`
     *
     * @param string   $tag      Unprefixed handle.
     * @param string   $file_dir Optional. Path to stylesheet folder, relative to theme root folder.
     * @param string[] $deps     Optional. An array of registered stylesheet handles this stylesheet depends on.
     */
    public function enqueue_theme_stylesheet( String $tag, $file_dir = '/css/pluggable/', $deps = [] )
    {
        $prefixed_tag = WGL_Framework_Global_Variables::get_theme_slug() . '-' . $tag;

        wp_enqueue_style(
            $prefixed_tag,
            $this->template_directory_uri . $file_dir . $tag . $this->use_minified . '.css',
            $deps,
            WGL_Framework_Global_Variables::get_theme_version()
        );

        $this->enqueued_stylesheets[] = $prefixed_tag;
    }

    public function enqueue_pluggable_styles()
    {
        //* Preloader
        WGL_Framework::get_option( 'preloader' ) && $this->enqueue_theme_stylesheet( 'preloader' . (is_rtl() ? '-rtl' : '') );

        //* Page 404|Search
        ( is_404() || is_search() ) && $this->enqueue_theme_stylesheet( 'page-404' . (is_rtl() ? '-rtl' : '') );

        //* Gutenberg
        WGL_Framework::get_option( 'disable_wp_gutenberg' )
            ? wp_dequeue_style( 'wp-block-library' )
            : $this->enqueue_theme_stylesheet( 'gutenberg' . (is_rtl() ? '-rtl' : '') );

        //* Post Single
        if ( is_single() ) {
            $post_type = get_post()->post_type;
            if (
                'post' === $post_type
                || 'portfolio' === $post_type
                || 'courses' === $post_type
                || 'lp_course' === $post_type
            ) {
                $this->enqueue_theme_stylesheet( 'blog-post-single' . (is_rtl() ? '-rtl' : '') );
            } elseif ( 'team' === $post_type ) {
                $this->enqueue_theme_stylesheet( 'team-post-single' . (is_rtl() ? '-rtl' : '') );
            }
        }

        //* WooCommerce Plugin
        class_exists( 'WooCommerce' ) && $this->enqueue_theme_stylesheet( 'woocommerce' . (is_rtl() ? '-rtl' : '') );

        //* Tutor Plugin
        class_exists( 'TUTOR\Tutor' ) && $this->enqueue_theme_stylesheet( 'tutor' . (is_rtl() ? '-rtl' : '') );

        //* Side Panel
        if (
            WGL_Framework::get_option( 'side_panel_enabled' )
            || 'side_panel' === ( get_queried_object()->post_type ?? '' )
            || (class_exists('RWMB_Loader') && 'default' != rwmb_meta('mb_customize_side_panel'))
        ) {
            $this->enqueue_theme_stylesheet( 'side-panel' . (is_rtl() ? '-rtl' : '') );
        }

        //* LearnPress Plugin
        class_exists( 'LearnPress' ) && $this->enqueue_theme_stylesheet( 'learnpress' );

        //* WPML plugin
        class_exists( 'SitePress' ) && $this->enqueue_theme_stylesheet( 'wpml' . (is_rtl() ? '-rtl' : '') );

        //* Polylang plugin
        if (function_exists('pll_the_languages')) {
            $this->enqueue_theme_stylesheet('polylang' . (is_rtl() ? '-rtl' : ''));
        }

        if (class_exists('WGL_Real_Estate')) {

            $this->enqueue_theme_stylesheet('wgl-real-estate-widgets' . (is_rtl() ? '-rtl' : ''));

            global $post;

            if(is_post_type_archive('property') || is_archive() && ! empty($post->post_type) && 'property' === $post->post_type) {
                $this->enqueue_theme_stylesheet('wgl-real-estate-archive' . (is_rtl() ? '-rtl' : '') , '/css/pluggable/', ['wgl-real-estate-react-addons'], true);
            }

            $admin_dashboard_page = (int) WGL_Framework::get_option('user_properties_page_select');

            if(!empty($admin_dashboard_page) && is_page($admin_dashboard_page)) {
                $this->enqueue_theme_stylesheet('wgl-real-estate-dashboard' . (is_rtl() ? '-rtl' : ''), '/css/pluggable/', ['wgl-real-estate-react-addons'], true);
                $this->enqueue_theme_stylesheet('wgl-real-estate-single' . (is_rtl() ? '-rtl' : ''), '/css/pluggable/', ['wgl-real-estate-react-addons'], true);
            }

            if(is_singular('property')){
                $this->enqueue_theme_stylesheet('wgl-real-estate-single' . (is_rtl() ? '-rtl' : ''), '/css/pluggable/', ['wgl-real-estate-react-addons'], true);
            }
        }

        //* LearnPress Course Review plugin
        if(class_exists('LP_Addon_Course_Review_Preload') && function_exists('is_learnpress') && is_learnpress() && learn_press_is_course()){
            wp_enqueue_script( 'course-review' );
		    wp_enqueue_style( 'course-review' );
        }

        if (
            did_action('elementor/loaded')
        ) {
            $id = get_the_ID();
            $p_s = get_post_meta($id, '_elementor_page_settings');
            if (isset($p_s[0]) && is_array($p_s[0]) && isset($p_s[0]['use_webgl_fluid'])){
                $fluid_animation = $p_s[0]['use_webgl_fluid'];
                if (!!$fluid_animation) {
                    $this->enqueue_theme_stylesheet( 'webgl_fluid' );
                }
            }
        }
    }

    public function frontend_scripts()
    {

        wp_enqueue_script(
            'select2',
            $this->template_directory_uri . '/js/select2/js/select2.full.min.js',
            ['jquery'],
            WGL_Framework_Global_Variables::get_theme_version(),
            true
        );

        wp_enqueue_script(
            WGL_Framework_Global_Variables::get_theme_slug() . '-theme-addons',
            $this->template_directory_uri . '/js/theme-addons' . $this->use_minified . '.js',
            ['jquery'],
            WGL_Framework_Global_Variables::get_theme_version(),
            true
        );

        wp_enqueue_script(
            WGL_Framework_Global_Variables::get_theme_slug() . '-theme',
            $this->template_directory_uri . '/js/theme.js',
            ['jquery'],
            WGL_Framework_Global_Variables::get_theme_version(),
            true
        );

        wp_localize_script(
            WGL_Framework_Global_Variables::get_theme_slug() . '-theme',
            'wgl_core',
            [
                'ajaxurl' => esc_url(admin_url('admin-ajax.php')),
                'nonce' => esc_js( wp_create_nonce('wgl_ajax_nonce') )
            ]
        );

        if (is_singular() && comments_open() && get_option('thread_comments')) {
            wp_enqueue_script('comment-reply');
        }
    }

    public function admin_stylesheets()
    {
        wp_enqueue_style(
            WGL_Framework_Global_Variables::get_theme_slug() . '-admin',
            $this->template_directory_uri . '/core/admin/css/admin.css',
            [],
            WGL_Framework_Global_Variables::get_theme_version()
        );

        $this->enqueue_additional_styles();

        wp_enqueue_style( 'wp-color-picker' );
    }

    public function admin_scripts()
    {
        wp_enqueue_media();

        wp_enqueue_script('wp-color-picker');
	    wp_localize_script('wp-color-picker', 'wpColorPickerL10n', [
		    'clear' => esc_html__('Clear', 'lingplus'),
		    'clearAriaLabel' => esc_html__('Clear color', 'lingplus'),
		    'defaultString' => esc_html__('Default', 'lingplus'),
		    'defaultAriaLabel' => esc_html__('Select default color', 'lingplus'),
		    'pick' => esc_html__('Select', 'lingplus'),
		    'defaultLabel' => esc_html__('Color value', 'lingplus'),
        ]);

        wp_enqueue_script(
            WGL_Framework_Global_Variables::get_theme_slug() . '-admin',
            $this->template_directory_uri . '/core/admin/js/admin.js',
            [],
            WGL_Framework_Global_Variables::get_theme_version()
        );

        $currentTheme = wp_get_theme();
        $theme_name = false == $currentTheme->parent()
            ? wp_get_theme()->get('Name')
            : wp_get_theme()->parent()->get('Name');
        $theme_name = trim($theme_name);

        $purchase_code = $email = '';
        if (WGL_Framework::wgl_theme_activated()) {
            $theme_details = get_option('wgl_licence_validated');
            $purchase_code = $theme_details['purchase'] ?? '';
            $email = $theme_details['email'] ?? '';
        }

        wp_localize_script(
            WGL_Framework_Global_Variables::get_theme_slug() . '-admin',
            'wgl_verify',
            [
                'ajaxurl' => esc_js(admin_url('admin-ajax.php')),
                'wglUrlActivate' => esc_js(WGL_Theme_Verify::get_instance()->api . 'verification'),
                'wglUrlReset' => esc_js(WGL_Theme_Verify::get_instance()->api . 'reset_activation'),
                'wglUrlDeactivate' => esc_js(WGL_Theme_Verify::get_instance()->api . 'deactivate'),
                'domainUrl' => esc_js(site_url('/')),
                'themeName' => esc_js($theme_name),
                'purchaseCode' => esc_js($purchase_code),
                'email' => esc_js($email),
                'message' => esc_js(esc_html__('Thank you, your license has been validated', 'lingplus')),
                'ajax_nonce' => esc_js(wp_create_nonce('_notice_nonce')),
                'titleCodeRigistered' => esc_js(esc_html__('This purchase code has been registered', 'lingplus')),
                'messageCodeRigistered' => esc_js(esc_html__('Please go to your previous working environment and deactivate the purchase code to use it again (WP dashboard -> WebGeniusLab -> Activate Theme -> click on the button "Deactivate" )', 'lingplus')),
                'messageLostCode' => esc_js(esc_html__('Lost access to your previous site?', 'lingplus')),
                'activate_plugin_btn_text' => esc_js(esc_html__( 'Activate', 'lingplus' )),
                'update_plugin_btn_text' => esc_js(esc_html__( 'Update', 'lingplus' )),
                'deactivate_plugin_btn_text' => esc_js(esc_html__( 'Deactivate', 'lingplus' )),
                'install_plugin_btn_text' => esc_js(esc_html__( 'Install', 'lingplus' )),
                'activate_process_plugin_btn_text'  => esc_js(esc_html__( 'Activating', 'lingplus' )),
                'update_process_plugin_btn_text' => esc_js(esc_html__( 'Updating', 'lingplus' )),
                'deactivate_process_plugin_btn_text' => esc_js(esc_html__( 'Deactivating', 'lingplus' )),
                'install_process_plugin_btn_text' => esc_js(esc_html__( 'Installing', 'lingplus' )),
                'install_activation_error' => esc_js(sprintf(
                    '<p><a href="%s" target="_blank">%s</a></p>',
                    admin_url('themes.php?page=tgmpa-install-plugins'),
                    esc_html__('Something went wrong.', 'lingplus'),
                )),
            ]
        );
    }

    protected function add_body_classes()
    {
        add_filter( 'body_class', function ( Array $classes ) {
            if ( !WGL_Framework::get_option('wgl_input_style') ) {
                $classes[] = 'wgl-style-input';
            }

            if ( $this->gradient_enabled ) {
                $classes[] = 'theme-gradient';
            }

            if (
                is_single()
                && 'post' === get_post_type( get_queried_object_id() )
                && '3' === WGL_Framework::get_mb_option( 'post_single_type_layout', 'mb_post_layout_conditional', 'custom' )
            ) {
                $classes[] = WGL_Framework_Global_Variables::get_theme_slug() . '-blog-type-overlay';
            }

            return $classes;
        } );

        add_filter( 'wgl/header/mobile_width', function ($data) {
            return $this->get_header_mobile_breakpoint();
        } );
    }

    public function RWMB_is_active()
    {
        $id = ! is_archive() ? get_queried_object_id() : 0;

        return class_exists( 'RWMB_Loader' ) && 0 !== $id;
    }

    public function minify_css($css = null)
    {
        $css = str_replace(',{', '{', $css);
        $css = str_replace(', ', ',', $css);
        $css = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $css);
        $css = str_replace(array("\r\n", "\r", "\n", "\t", '  ', '    ', '    '), '', $css);
        $css = trim($css);

        return $css;
    }
}

function wgl_dynamic_styles()
{
    return WGL_Framework_Dynamic_Styles::instance();
}

wgl_dynamic_styles()->construct();
