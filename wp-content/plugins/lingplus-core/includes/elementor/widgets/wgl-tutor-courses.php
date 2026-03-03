<?php
/*
 * This template can be overridden by copying it to `yourtheme[-child]/wgl-extensions/elementor/widgets/wgl-tutor-courses.php`.
*/
namespace WGL_Extensions\Widgets;

defined('ABSPATH') || exit; // Abort, if called directly.
use Elementor\{
    Widget_Base,
    Controls_Manager,
    Group_Control_Border,
    Group_Control_Typography,
    Group_Control_Background,
    Group_Control_Box_Shadow,
    Group_Control_Image_Size,
    Group_Control_Css_Filter,
    Group_Control_Text_Shadow
};
use WGL_Extensions\{
    WGL_Framework_Global_Variables as WGL_Globals,
    Includes\WGL_Loop_Settings,
    Includes\WGL_Carousel_Settings,
    Templates\WGL_Tutor_Courses as Courses_Template
};

class WGL_Tutor_Courses extends Widget_Base
{
    private static $prefix_class_layout    = 'elementor-layout-';
	private static $prefix_class_alignment = 'enroll-button-align-';

    public function get_name() {
        return 'wgl-tutor-courses';
    }

    public function get_title() {
        return esc_html__('WGL Tutor Courses', 'lingplus-core');
    }

    public function get_icon() {
        return 'wgl-tutor-courses';
    }

    public function get_categories() {
        return [ 'wgl-modules' ];
    }

    public function get_style_depends()
    {
		return [ 'swiper' ];
	}

    public function get_script_depends()
    {
        return [
            'swiper',
            'jarallax',
            'jarallax-video',
            'imagesloaded',
            'isotope',
            'wgl-widgets',
        ];
    }

	public function register_controls() {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	protected function register_content_controls() {
		$content_selector = '{{WRAPPER}} .etlms-course-list-main-wrap ';

		$meta_content_selector = $content_selector . '.tutor-meta';
		$this->start_controls_section(
			'course_list_content_section',
			array(
				'label' => __( 'Layout', 'lingplus-core' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
            'course_title',
            [
                'label' => esc_html__('Title', 'lingplus-core'),
                'type' => Controls_Manager::TEXT,
			    'dynamic' => [  'active' => true],
                'label_block' => true,
            ]
        );

        $this->add_control(
            'course_subtitle',
            [
                'label' => esc_html__('Subitle', 'lingplus-core'),
                'type' => Controls_Manager::TEXT,
			    'dynamic' => [  'active' => true],
                'separator' => 'after',
                'label_block' => true,
            ]
        );

		$this->add_control(
            'course_layout',
            [
                'type' => 'wgl-radio-image',
                'options' => [
                    'grid' => [
                        'title' => esc_html__('Grid', 'lingplus-core'),
                        'image' => WGL_EXTENSIONS_ELEMENTOR_URL . 'assets/img/wgl_elementor_addon/icons/layout_grid.png',
                    ],
					'masonry' => [
                        'title' => esc_html__('Masonry', 'lingplus-core'),
                        'image' => WGL_EXTENSIONS_ELEMENTOR_URL . 'assets/img/wgl_elementor_addon/icons/layout_masonry.png',
                    ],
                    'carousel' => [
                        'title' => esc_html__('Carousel', 'lingplus-core'),
                        'image' => WGL_EXTENSIONS_ELEMENTOR_URL . 'assets/img/wgl_elementor_addon/icons/layout_carousel.png',
                    ],
                ],
                'default' => 'grid',
            ]
        );

		$this->add_control(
			'course_list_skin',
			array(
				'label'   => __( 'Skin', 'lingplus-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'stacked',
				'options' => array(
					'card'      => __( 'Card', 'lingplus-core' ),
					'stacked'   => __( 'Stacked', 'lingplus-core' ),
					'overlayed' => __( 'Overlayed', 'lingplus-core' ),
				),

			)
		);

		$this->add_control(
			'course_list_column',
			array(
				'label'   => __( 'Columns', 'lingplus-core' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '3',
				'options' => array(
					'1' => __( '1', 'lingplus-core' ),
					'2' => __( '2', 'lingplus-core' ),
					'3' => __( '3', 'lingplus-core' ),
					'4' => __( '4', 'lingplus-core' ),
				),
			)
		);

		$this->add_control(
            'isotope_filter',
            [
                'label' => esc_html__('Use Filter?', 'lingplus-core'),
                'type' => Controls_Manager::SWITCHER,
                'condition' => [ 'course_layout!' => 'carousel' ],
            ]
        );

        $this->add_control(
            'filter_alignment',
            [
                'label' => esc_html__('Filter Alignment', 'lingplus-core'),
                'type' => Controls_Manager::CHOOSE,
                'condition' => ['isotope_filter' => 'yes'],
                'options' => [
                    'left' => [
                        'title' => esc_html__('Left', 'lingplus-core'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'lingplus-core'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'lingplus-core'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'left',
            ]
        );

        $this->add_control(
            'filter_counter_enabled',
            [
                'label' => esc_html__('Show Number of Categories', 'lingplus-core'),
                'type' => Controls_Manager::SWITCHER,
                'condition' => ['isotope_filter' => 'yes'],
            ]
        );

		$this->add_control(
			'card_hover_animation',
			array(
				'label'        => __( 'Hover Animation', 'lingplus-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'lingplus-core' ),
				'label_off'    => __( 'No', 'lingplus-core' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
            'section_content_appearance',
            [ 'label' => esc_html__('Appearance', 'lingplus-core') ]
        );

		$this->add_control(
			'course_list_image',
			array(
				'label'        => __( 'Show Image', 'lingplus-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'lingplus-core' ),
				'label_off'    => __( 'Hide', 'lingplus-core' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
            'img_size_string',
            [
                'type' => Controls_Manager::SELECT,
                'label' => esc_html__('Image Size', 'lingplus-core'),
                'options' => [
                    '150' => 'Thumbnail - 150x150',
                    '300' => 'Medium - 300x300',
                    '768' => 'Medium Large - 768x768',
                    '1024' => 'Large - 1024x1024',
                    '740x600' => '740x600', // 3col
                    '684x500' => '684x500', // 4col
                    'full' => 'Full',
                    'custom' => 'Custom',
                ],
				'condition' => array(
					'course_list_image' => 'yes',
				),
                'default' => '740x600', // 3col
            ]
        );

        $this->add_control(
            'img_size_array',
            [
                'label' => esc_html__('Image Dimension', 'lingplus-core'),
                'type' => Controls_Manager::IMAGE_DIMENSIONS,
                'description' => esc_html__('You can crop the original image size to any custom size. You can also set a single value for height or width in order to keep the original size ratio.', 'lingplus-core'),
                'condition' => [
                    'img_size_string' => 'custom',
					'course_list_image' => 'yes',
                ],
                'default' => [
                    'width' => '740',
                    'height' => '600',
                ]
            ]
        );

        $this->add_control(
            'img_aspect_ratio',
            [
                'type' => Controls_Manager::SELECT,
                'label' => esc_html__('Image Aspect Ratio', 'lingplus-core'),
                'options' => [
                    '1:1' => '1:1',
                    '3:2' => '3:2',
                    '4:3' => '4:3',
                    '6:5' => '6:5',
                    '9:16' => '9:16',
                    '16:9' => '16:9',
                    '21:9' => '21:9',
                    '' => 'Not Crop',
                ],
				'condition' => [
                    'img_size_string' => 'custom',
					'course_list_image' => 'yes',
                ],
                'default' => '',
            ]
        );

		$this->add_control(
			'course_list_meta_data',
			array(
				'label'        => __( 'Meta Data', 'lingplus-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'lingplus-core' ),
				'label_off'    => __( 'Hide', 'your-plugin' ),
				'return_value' => 'yes',
				'default'      => 'no',
			)
		);

		$this->add_control(
			'course_list_meta_space',
			array(
				'label'      => __( 'Space Between' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'default'    => array(
					'size' => 10,
					'unit' => 'px',
				),
				'condition'  => array(
					'course_list_meta_data' => 'yes',
				),
				'selectors'  => array(
					$meta_content_selector => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);
		
		$this->add_control(
			'course_list_meta_divider',
			array(
				'type' => Controls_Manager::DIVIDER,
			)
		);

		$this->add_control(
			'course_list_rating_settings',
			array(
				'label'        => __( 'Rating', 'lingplus-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'lingplus-core' ),
				'label_off'    => __( 'Hide', 'lingplus-core' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'course_list_avatar_settings',
			array(
				'label'        => __( 'Avatar', 'lingplus-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'lingplus-core' ),
				'label_off'    => __( 'Hide', 'lingplus-core' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'course_list_author_settings',
			array(
				'label'        => __( 'Author', 'lingplus-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'lingplus-core' ),
				'label_off'    => __( 'Hide', 'lingplus-core' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'course_list_difficulty_settings',
			array(
				'label'        => __( 'Difficulty Level', 'lingplus-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'lingplus-core' ),
				'label_off'    => __( 'Hide', 'lingplus-core' ),
				'return_value' => 'yes',
				'condition' => array(
					'course_list_skin!' => 'overlayed'
				),
			)
		);

		$this->add_control(
			'course_list_category_settings',
			array(
				'label'        => __( 'Category', 'lingplus-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'lingplus-core' ),
				'label_off'    => __( 'Hide', 'lingplus-core' ),
				'return_value' => 'yes'
			)
		);

		$this->add_control(
			'course_list_category_image_settings',
			array(
				'label'        => __( 'Image Category', 'lingplus-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'lingplus-core' ),
				'label_off'    => __( 'Hide', 'lingplus-core' ),
				'return_value' => 'yes'
			)
		);

		$this->add_control(
			'course_list_wishlist_settings',
			array(
				'label'        => __( 'Wishlist', 'lingplus-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'lingplus-core' ),
				'label_off'    => __( 'Hide', 'lingplus-core' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition' => array(
					'course_list_skin!' => 'overlayed'
				),
			)
		);

		$this->add_control(
			'course_list_footer_settings',
			array(
				'label'        => __( 'Footer', 'lingplus-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'lingplus-core' ),
				'label_off'    => __( 'Hide', 'lingplus-core' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'course_list_pagination_settings',
			array(
				'label'        => __( 'Pagination', 'lingplus-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'lingplus-core' ),
				'label_off'    => __( 'Hide', 'lingplus-core' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition' => [ 'course_layout!' => 'carousel' ],
			)
		);

        $this->add_control(
            'remainings_loading_alignment',
            [
                'label' => esc_html__('Pagination Alignment', 'lingplus-core'),
                'type' => Controls_Manager::CHOOSE,
                'condition' => [ 'course_list_pagination_settings' => 'yes', 'course_layout!' => 'carousel' ],
                'toggle' => false,
                'options' => [
                    'left' => [
                        'title' => esc_html__('Left', 'lingplus-core'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'lingplus-core'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'lingplus-core'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'left',
            ]
        );

		$this->add_control(
            'navigation_offset',
            [
                'label' => esc_html__('Navigation Margin Top', 'lingplus-core'),
                'type' => Controls_Manager::SLIDER,
			    'dynamic' => ['active' => true],
                'condition' => [
                    'navigation_type' => 'pagination',
                    'blog_layout' => ['grid', 'masonry']
                ],
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => ['min' => -100, 'max' => 240],
                ],
				'condition' => [ 'course_list_pagination_settings' => 'yes', 'course_layout!' => 'carousel' ],
                'selectors' => [
                    '{{WRAPPER}} .wgl-pagination' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
		
		$this->end_controls_section();

        /*-----------------------------------------------------------------------------------*/
        /*  CONTENT -> CAROUSEL OPTIONS
        /*-----------------------------------------------------------------------------------*/

        $this->start_controls_section(
            'section_content_carousel',
            [
                'label' => esc_html__('Carousel Options', 'lingplus-core'),
                'condition' => ['course_layout' => 'carousel']
            ]
        );

        WGL_Carousel_Settings::add_general_controls($this);

        $this->add_control(
            'pagination_divider',
            [
                'type' => Controls_Manager::DIVIDER,
                'condition' => ['use_pagination!' => ''],
            ]
        );

        WGL_Carousel_Settings::add_pagination_controls($this, [
            'use_pagination' => [
                'default' => 'yes',
            ],
	        'pagination_type' => [
		        'default' => 'square',
	        ],
            'pagination_margin' => [
                'range' => [
                    'px' => ['min' => -50, 'max' => 150],
                ],
	            'default' => [
		            'size' => 47
	            ],
            ],
        ]);

        $this->add_control(
            'pagination_navigation_divider',
            [
                'type' => Controls_Manager::DIVIDER,
                'conditions' => [
                    'relation' => 'or',
                    'terms' => [[
                        'terms' => [[
                            'name' => 'use_pagination',
                            'operator' => '!=',
                            'value' => '',
                        ]]
                    ], [
                        'terms' => [[
                            'name' => 'use_navigation',
                            'operator' => '!=',
                            'value' => '',
                        ]]
                    ],],
                ],
            ]
        );

        WGL_Carousel_Settings::add_navigation_controls($this);

        $this->add_control(
            'navigation_responsive_divider',
            [
                'type' => Controls_Manager::DIVIDER,
                'conditions' => [
                    'relation' => 'or',
                    'terms' => [[
                        'terms' => [[
                            'name' => 'use_navigation',
                            'operator' => '!=',
                            'value' => '',
                        ]]
                    ], [
                        'terms' => [[
                            'name' => 'customize_responsive',
                            'operator' => '!=',
                            'value' => '',
                        ]]
                    ],],
                ],
            ]
        );

        WGL_Carousel_Settings::add_responsive_controls($this);

        $this->end_controls_section();

        /*-----------------------------------------------------------------------------------*/
        /*  SETTINGS -> QUERY
        /*-----------------------------------------------------------------------------------*/
        if(in_array('tutor-pro/tutor-pro.php', apply_filters('active_plugins', get_option('active_plugins'))) && $this->is_bundle_enabled() ){ 
                //plugin is activated
            $listing_postype = ['courses','course-bundle'];
        }
        else{
            $listing_postype = tutor()->course_post_type;
        }

        WGL_Loop_Settings::add_controls(
            $this,
            [
                'post_type' => $listing_postype,
                'hide_cats' => true,
                'hide_tags' => true
            ]
        );
	}

    function is_bundle_enabled() {
        $basename   = plugin_basename( TUTOR_COURSE_BUNDLE_FILE );
        $is_enabled = tutor_utils()->is_addon_enabled( $basename );
        return $is_enabled;
    }
    

	protected function register_style_controls() {

		$wrapper 					= '{{WRAPPER}} .etlms-course-list-main-wrap ';
		$card 					   	= $wrapper . '.tutor-course-card';

		$footer_separator 			= $wrapper . '.tutor-loop-course-footer';
		$badge            			= $wrapper . '.tutor-course-difficulty-level';

		$avatar           		   	= $card . ' .tutor-avatar';
		$course_title     			= $card . ' .tutor-course-name';
		$meta             			= $card . ' .etlms-course-duration-meta';
		$author         			= $card . ' .etlms-course-author-meta';
		$category         			= $card . ' .tutor-course-category-item a';
		$ratings             		= $card . ' .tutor-ratings';
		$footer           			= $card . ' .tutor-card-footer';
		$price            			= $card . ' .tutor-course-price .list-item-price';
		$booked                     = $card . ' .tutor-course-booking-progress .tutor-fw-medium';
		$cart_button      			= $card . ' .tutor-card-footer .tutor-btn-outline-primary';
		$row_selector              	= $wrapper . '.tutor-course-list';
		$column_selector           	= $wrapper . '.etlms-course-list-col';
		$column_selector_parent     = $wrapper . '.etlms-course-list-loop-wrap';
		/*
		@card selector change as per skin style
		*/

		/**
         * STYLE -> MODULE TITLE
         */

        $this->start_controls_section(
            'section_style_module_title',
            [
                'label' => esc_html__('Module Title', 'lingplus-core'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => ['course_title!' => ''],
            ]
        );

        $this->add_control(
            'heading_course_title',
            [
                'label' => esc_html__('Title', 'lingplus-core'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'module_title',
                'selector' => '{{WRAPPER}} .dblh__title-wrapper',
            ]
        );

        $this->add_control(
            'heading_course_title_color',
            [
                'label' => esc_html__('Title Color', 'lingplus-core'),
                'type' => Controls_Manager::COLOR,
			    'dynamic' => [  'active' => true],
                'selectors' => [
                    '{{WRAPPER}} .dblh__title-wrapper' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'course_title_margin',
            [
                'label' => esc_html__('Margin', 'lingplus-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .dblh__title-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'heading_course_subtitle',
            [
                'label' => esc_html__('Subtitle', 'lingplus-core'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'module_subtitle',
                'selector' => '{{WRAPPER}} .dblh__subtitle',
            ]
        );

        $this->add_control(
            'heading_course_subtitle_color',
            [
                'label' => esc_html__('Subtitle Color', 'lingplus-core'),
                'type' => Controls_Manager::COLOR,
			    'dynamic' => [  'active' => true],
                'selectors' => [
                    '{{WRAPPER}} .dblh__subtitle' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'course_subtitle_margin',
            [
                'label' => esc_html__('Margin', 'lingplus-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .dblh__subtitle' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'heading_course_divider_color',
            [
                'label' => esc_html__('Subtitle Color', 'lingplus-core'),
                'type' => Controls_Manager::COLOR,
			    'dynamic' => [  'active' => true],
                'separator' => 'before',
                'selectors' => [
                    '{{WRAPPER}} .dblh__subtitle:before' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->end_controls_section();


		$this->start_controls_section(
			'course_list_layout_style',
			array(
				'label' => __( 'Layout' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'course_list_columns_gap',
			array(
				'label'     => __( 'Columns Gap', 'lingplus-core' ),
				'type'      => Controls_Manager::SLIDER,
				'size_unit' => array( 'px' ),
				'range'     => array(
					'px' => array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					),
				),
				'default'   => array(
					'unit' => 'px',
					'size' => 32,
				),
				'condition' => array(
					'course_layout!' => 'masonry',
					'isotope_filter!' => 'yes',
				),
				'selectors' => array(
					$row_selector => 'column-gap: {{SIZE}}{{UNIT}};',
				),
                'render_type' => 'template',
			)
		);
		$this->add_responsive_control(
			'course_list_columns_gap_masonry',
			array(
				'label'     => __( 'Columns Gap', 'lingplus-core' ),
				'type'      => Controls_Manager::SLIDER,
				'size_unit' => array( 'px' ),
				'range'     => array(
					'px' => array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					),
				),
				'default'   => array(
					'unit' => 'px',
					'size' => 15,
				),
				'conditions' => [
					'relation' => 'or',
					'terms'    => [
						[
							'name'     => 'course_layout',
							'operator' => '==',
							'value'    => 'masonry',
						],
						[
							'name'     => 'isotope_filter',
							'operator' => '==',
							'value'    => 'yes', 
						],
					],
				],
				'selectors' => array(
					$column_selector => 'padding: {{SIZE}}{{UNIT}};',
					$column_selector_parent => 'margin: -{{SIZE}}{{UNIT}};',
				),
                'render_type' => 'template',
			)
		);

		$this->add_control(
			'course_list_rows_gap',
			array(
				'label'     => __( 'Rows Gap', 'lingplus-core' ),
				'type'      => Controls_Manager::SLIDER,
				'size_unit' => array( 'px' ),
				'range'     => array(
					'px' => array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					),
				),
				'default'   => array(
					'unit' => 'px',
					'size' => 32,
				),
				'condition' => array(
					'course_layout!' => 'masonry',
					'isotope_filter!' => 'yes',
				),

				'selectors' => array(
					$row_selector => 'row-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'course_list_style_section',
			array(
				'label' => __( 'Card', 'lingplus-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'course_list_card_background_color',
			array(
				'label'      => __( 'Background Color', 'lingplus-core' ),
				'type'       => Controls_Manager::COLOR,
				'conditions' => array(
					'relation' => 'or',
					'terms'    => array(
						array(
							'name'     => 'course_list_skin',
							'operator' => 'in',
							'value'    => array( 'classic', 'card' ),
						),
					),
				),
				'selectors'  => array(
					$card => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'course_list_stacked_background_color',
			array(
				'label'     => __( 'Background Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'condition' => array(
					'course_list_skin' => 'stacked',

				),
				'selectors' => array(
					$card . ' .tutor-course-wrapper' => 'background-color: {{VALUE}};',
				),
			)
		);

		// border tabs
		$this->start_controls_tabs( 'course_list_card_border_tabs' );

		// normal tab start
		$this->start_controls_tab(
			'course_list_card_normal_tab',
			array(
				'label' => __( 'Normal', 'lingplus-core' ),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'course_list_card_border',
				'label'     => __( 'Border', 'lingplus-core' ),
				'condition' => array(
					'course_list_skin!' => 'stacked',
				),
				'selector'  => $card,
			)
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'course_list_stacked_border',
				'label'     => __( 'Border', 'lingplus-core' ),
				'condition' => array(
					'course_list_skin' => 'stacked',
				),
				'selector'  => $card . ' .tutor-course-wrapper',
			)
		);

		$this->add_control(
			'course_list_card_border_radius',
			array(
				'label'      => __( 'Border Radius', 'lingplus-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'default'    => array(
					'size' => 30,
					'unit' => 'px',
				),
				'condition'  => array(
					'course_list_skin' => array( 'classic', 'card' ),

				),
				'selectors'  => array(
					$card => 'border-radius: {{SIZE}}{{UNIT}} ;',
				),
			)
		);
		$this->add_control(
			'course_list_stacked_border_radius',
			array(
				'label'      => __( 'Border Radius', 'lingplus-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'default'    => array(
					'size' => 30,
					'unit' => 'px',
				),
				'condition'  => array(
					'course_list_skin' => 'stacked',

				),
				'selectors'  => array(
					$card . ' .tutor-course-wrapper' => 'border-radius: {{SIZE}}{{UNIT}} ;',
				),
			)
		);

		$this->add_control(
			'course_list_overlayed_border_radius',
			array(
				'label'      => __( 'Border Radius', 'lingplus-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'default'    => array(
					'size' => 30,
					'unit' => 'px',
				),
				'condition'  => array(
					'course_list_skin' => 'overlayed',

				),
				'selectors'  => array(
					$card => 'border-radius: {{SIZE}}{{UNIT}}; overflow: hidden;',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'carousel_card_box_shadow_control',
				'label'     => __( 'Box Shadow', 'lingplus-core' ),
				'condition' => array(
					'course_list_skin!' => 'stacked',
				),
				'selector'  => $card,
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'carousel_stacked_box_shadow_control',
				'label'     => __( 'Box Shadow', 'lingplus-core' ),
				'condition' => array(
					'course_list_skin' => 'stacked',
				),
				'selector'  => $card . ' .tutor-course-wrapper',
			)
		);

		$this->end_controls_tab();
		// normal tab end

		// hover tab start
		$this->start_controls_tab(
			'course_list_card_hover_tab_alt',
			array(
				'label' => __( 'Hover', 'lingplus-core' ),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'course_list_card_hover_border',
				'label'     => __( 'Border', 'lingplus-core' ),
				'condition' => array(
					'course_list_skin!' => 'stacked',
				),
				'selector'  => $card . ':hover',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'course_list_stacked_hover_border',
				'label'     => __( 'Border', 'lingplus-core' ),
				'condition' => array(
					'course_list_skin' => 'stacked',
				),
				'selector'  => $card . ':hover .tutor-course-wrapper',
			)
		);

		$this->add_control(
			'course_list_card_hover_border_radius',
			array(
				'label'      => __( 'Border Radius', 'lingplus-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'default'    => array(
					'size' => 30,
					'unit' => 'px',
				),
				'condition'  => array(
					'course_list_skin' => array( 'classic', 'card' ),

				),
				'selectors'  => array(
					$card . ':hover' => 'border-radius: {{SIZE}}{{UNIT}} ;',
				),
			)
		);
		$this->add_control(
			'course_list_stacked_hover_border_radius',
			array(
				'label'      => __( 'Border Radius', 'lingplus-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'default'    => array(
					'size' => 30,
					'unit' => 'px',
				),
				'condition'  => array(
					'course_list_skin' => 'stacked',

				),
				'selectors'  => array(
					$card . ':hover .tutor-course-wrapper' => 'border-radius: {{SIZE}}{{UNIT}} ;',
				),
			)
		);
		$this->add_control(
			'course_list_overlayed_hover_border_radius',
			array(
				'label'      => __( 'Border Radius', 'lingplus-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'default'    => array(
					'size' => 30,
					'unit' => 'px',
				),
				'condition'  => array(
					'course_list_skin' => 'overlayed',

				),
				'selectors'  => array(
					$card . ':hover .tutor-course-wrapper' => 'border-radius: {{SIZE}}{{UNIT}} ;',
				),
			)
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'carousel_card_hover_box_shadow_control',
				'label'     => __( 'Box Shadow', 'lingplus-core' ),
				'condition' => array(
					'course_list_skin!' => 'stacked',
				),
				'selector'  => $card . ':hover',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'carousel_stacked_hover_box_shadow_control',
				'label'     => __( 'Box Shadow', 'lingplus-core' ),
				'condition' => array(
					'course_list_skin' => 'stacked',
				),
				'selector'  => $card . ':hover .tutor-course-wrapper',
			)
		);

		$this->end_controls_tab();
		// hover tab end

		$this->end_controls_tabs();
		// border tabs end

		$this->add_control(
			'course_list_card_padding',
			array(
				'label'      => __( 'Padding', 'lingplus-core' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					$card . ' .tutor-card-body' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		/* Start Tabs */
		$this->start_controls_tabs( 'course_list_card_tabs' );
		/* Normal Tab */
		$this->start_controls_tab(
			'course_list_card_normal_tab_alt',
			array(
				'label' => __( 'Normal', 'lingplus-core' ),
			)
		);

		$this->add_control(
			'course_footer_separator_color',
			array(
				'label'     => __( 'Footer Separator Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$card . ' .tutor-card-footer > .tutor-d-flex' => 'border-top-color : {{VALUE}};',
				)
			)
		);

		$this->add_control(
			'course_list_footer_width',
			array(
				'label'      => __( 'Footer Separator Width', 'lingplus-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 100,

					),
					'%'  => array(
						'min' => 0,
						'max' => 100,
					),
				),

				'selectors'  => array(
					$card . ' .tutor-card-footer > .tutor-d-flex' => 'border-top-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();

		/* Hovered Tab */
		$this->start_controls_tab(
			'course_list_card_hover_tab',
			array(
				'label' => __( 'Hover', 'lingplus-core' ),
			)
		);
		$this->add_control(
			'course_box_hover_shadow',
			array(
				'label'        => __( 'Box Shadow', 'lingplus-core' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'lingplus-core' ),
				'label_off'    => __( 'No', 'lingplus-core' ),
				'return_value' => 'yes',
				'conditions'   => array(
					'relation' => 'or',
					'terms'    => array(
						array(
							'name'     => 'course_list_skin',
							'operator' => 'in',
							'value'    => array( 'card', 'stacked' ),
						),
					),
				),
				'default'      => 'yes',

			)
		);

		$this->add_control(
			'course_footer_separator_hover_color',
			array(
				'label'     => __( 'Footer Separator Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$card . ':hover .tutor-card-footer > .tutor-d-flex' => 'border-color : {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'course_list_footer_hover_width',
			array(
				'label'      => __( 'Footer Separator Width', 'lingplus-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 100,

					),
					'%'  => array(
						'min' => 0,
						'max' => 100,
					),
				),

				'selectors'  => array(
					$card . ':hover .tutor-card-footer > .tutor-d-flex' => 'border-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();

		// card section end

		// image section start
		$this->start_controls_section(
			'course_list_image_settings',
			array(
				'label' => __( 'Image', 'lingplus-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		// start tabs
		$this->start_controls_tabs(
			'course_list_image_tabs'
		);
		// normal tab
		$this->start_controls_tab(
			'course_list_normal_tab',
			array(
				'label' => __( 'Normal', 'lingplus-core' ),
			)
		);

		// for classic,card,stacked
		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'      => 'course_list_overlay_classic_card_stacked_normal',
				'label'     => __( 'Overlay', 'lingplus-core' ),
				'types'     => array( 'classic', 'gradient' ),
				'condition' => array(
					'course_list_skin!' => 'overlayed',
				),
				'selector'  => $card . ' .tutor-course-thumbnail:after',
			)
		);

		// for overlayed skin only
		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'      => 'course_list_overlay_normal',
				'label'     => __( 'Overlay', 'lingplus-core' ),
				'types'     => array( 'classic', 'gradient' ),
				'condition' => array(
					'course_list_skin' => 'overlayed',
				),
				'selector'  => $card . ' .tutor-course-thumbnail:after',
			)
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			array(
				'label'    => __( 'CSS Filters', 'lingplus-core' ),
				'name'     => 'course_list_image_overlayed_normal_filters',
				'selector' => $card . ' .tutor-course-thumbnail',
			)
		);

		$this->end_controls_tab();

		// hover tab
		$this->start_controls_tab(
			'course_course_image_hover_tab',
			array(
				'label' => __( 'Hover', 'lingplus-core' ),
			)
		);
		// for classic,card,stacked
		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'      => 'course_list_overlay_classic_card_stacked_hover',
				'label'     => __( 'Overlay', 'lingplus-core' ),
				'types'     => array( 'classic', 'gradient' ),
				'condition' => array(
					'course_list_skin!' => 'overlayed',
				),
				'selector'  => $card . ':hover .tutor-course-thumbnail:after',
			)
		);

		// for overlayed skin only
		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'      => 'course_list_overlay_hover',
				'label'     => __( 'Overlay', 'lingplus-core' ),
				'types'     => array( 'classic', 'gradient' ),
				'condition' => array(
					'course_list_skin' => 'overlayed',
				),
				'selector'  => $card . ':hover .tutor-course-thumbnail:after',
			)
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			array(
				'label'    => __( 'CSS Filters', 'lingplus-core' ),
				'name'     => 'course_list_image_overlayed_hover_filters',
				'selector' => $card . ':hover .tutor-course-thumbnail',
			)
		);

		$this->add_control(
			'course_list_card_hover_animation',
			array(

				'label' => __( 'Hover Animation', 'lingplus-core' ),
				'type'  => Controls_Manager::HOVER_ANIMATION,

			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'course_list_image_separator',
			array(
				'type' => Controls_Manager::DIVIDER,
			)
		);

		// badge
		$this->add_control(
			'course_list_badge_heading',
			array(
				'label' => __( 'Badge', 'lingplus-core' ),
				'type'  => Controls_Manager::HEADING,
				'conditions' => array(
					'relation' => 'and',
					'terms' => array(
						array(
							'name' => 'course_list_skin',
							'operator' => '!=',
							'value' => 'overlayed'
						),
						array(
							'name' => 'course_list_difficulty_settings',
							'operator' => '==',
							'value' => 'yes'
						)
					)
				),
			)
		);

		$this->add_control(
			'course_list_badge_background_color',
			array(
				'label'     => __( 'Background Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$badge => 'background-color:{{VALUE}};',
				),
				'conditions' => array(
					'relation' => 'and',
					'terms' => array(
						array(
							'name' => 'course_list_skin',
							'operator' => '!=',
							'value' => 'overlayed'
						),
						array(
							'name' => 'course_list_difficulty_settings',
							'operator' => '==',
							'value' => 'yes'
						)
					)
				),
			)
		);

		$this->add_control(
			'course_list_badge_text_color',
			array(
				'label'     => __( 'Text Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$badge => 'color:{{VALUE}};',
				),
				'conditions' => array(
					'relation' => 'and',
					'terms' => array(
						array(
							'name' => 'course_list_skin',
							'operator' => '!=',
							'value' => 'overlayed'
						),
						array(
							'name' => 'course_list_difficulty_settings',
							'operator' => '==',
							'value' => 'yes'
						)
					)
				),
			)
		);

		$this->add_control(
			'course_list_border_radius',
			array(
				'label'      => __( 'Border Radius', 'elementor' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					$badge => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),

				'conditions' => array(
					'relation' => 'and',
					'terms' => array(
						array(
							'name' => 'course_list_skin',
							'operator' => '!=',
							'value' => 'overlayed'
						),
						array(
							'name' => 'course_list_difficulty_settings',
							'operator' => '==',
							'value' => 'yes'
						)
					)
				),
			)
		);

		$this->add_control(
			'course_list_badge_size',
			array(
				'label'      => __( 'Size', 'lingplus-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 5,
						'max' => 200,
					),
				),
				'selectors'  => array(
					$badge => 'width: {{SIZE}}{{UNIT}};',
				),
				'conditions' => array(
					'relation' => 'and',
					'terms' => array(
						array(
							'name' => 'course_list_skin',
							'operator' => '!=',
							'value' => 'overlayed'
						),
						array(
							'name' => 'course_list_difficulty_settings',
							'operator' => '==',
							'value' => 'yes'
						)
					)
				),
			)
		);

		$this->add_control(
			'course_list_badge_margin',
			array(
				'label'      => __( 'Margin', 'lingplus-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 5,
						'max' => 200,
					),
				),
				'selectors'  => array(
					$badge => 'margin: {{SIZE}}{{UNIT}};',
				),
				'conditions' => array(
					'relation' => 'and',
					'terms' => array(
						array(
							'name' => 'course_list_skin',
							'operator' => '!=',
							'value' => 'overlayed'
						),
						array(
							'name' => 'course_list_difficulty_settings',
							'operator' => '==',
							'value' => 'yes'
						)
					)
				),
			)
		);

		$this->add_control(
			'course_list_badge_separator',
			array(
				'type' => Controls_Manager::DIVIDER,
				'conditions' => array(
					'relation' => 'and',
					'terms' => array(
						array(
							'name' => 'course_list_skin',
							'operator' => '!=',
							'value' => 'overlayed'
						),
						array(
							'name' => 'course_list_difficulty_settings',
							'operator' => '==',
							'value' => 'yes'
						)
					)
				),
			)
		);

		// avatar
		$this->add_control(
			'course_list_avatar_heading',
			array(
				'label' => __( 'Avatar', 'lingplus-core' ),
				'type'  => Controls_Manager::HEADING,
				'condition'	=> array(
					'course_list_avatar_settings' => 'yes'
				)
			)
		);

		$this->add_control(
			'course_list_avatar_size',
			array(
				'label'      => __( 'Size', 'lingplus-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 5,
						'max' => 200,
					),
				),
				'selectors'  => array(
					$avatar      => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;'
				),
			)
		);

		$this->add_control(
			'course_list_avatar_border_radius',
			array(
				'label'      => __( 'Border Radius', 'lingplus-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 5,
						'max' => 200,
					),
				),
				'selectors'  => array(
					$avatar      => 'border-radius: {{SIZE}}{{UNIT}};'
				),
			)
		);

		$this->end_controls_section();
		// image section end

		// content section start

		$this->start_controls_section(
			'course_list_content_styles',
			array(
				'label' => __( 'Content', 'lingplus-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'course_list_content_title',
			array(
				'label' => __( 'Title', 'lingplus-core' ),
				'type'  => Controls_Manager::HEADING,
			)
		);

		$this->add_control(
			'course_list_content_color',
			array(
				'label'     => __( 'Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$course_title . ', ' . $course_title . ' a' => 'color:{{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'course_list_content_typo',
				'label'    => __( 'Typography', 'lingplus-core' ),
				'selector' => $course_title,
			)
		);

		$this->add_control(
			'course_list_content_spacing',
			array(
				'label'      => __( 'Space', 'lingplus-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 300,
					),
				),
				'selectors'  => array(
					$course_title => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
				'separator'  => 'after',
			)
		);

		$this->add_control(
			'course_list_meta_title',
			array(
				'label' => __( 'Meta', 'lingplus-core' ),
				'type'  => Controls_Manager::HEADING,
			)
		);

		$this->add_control(
			'course_list_meta_key_color',
			array(
				'label'     => __( 'Key Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$meta . ' .tutor-meta-key, ' . $meta . ' .tutor-meta-icon' => 'color:{{VALUE}} !important;',
				),
				'condition' => array(
					'course_list_meta_data'	=> 'yes'
				)
			)
		);

		$this->add_control(
			'course_list_meta_color',
			array(
				'label'     => __( 'Value Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$meta . '>*, ' . $meta . ' .tutor-meta-value, ' . $meta . ' a' => 'color:{{VALUE}} !important;',
				),
				'condition' => array(
					'course_list_meta_data'	=> 'yes'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'course_list_meta_typo',
				'label'    => __( 'Typography', 'lingplus-core' ),
				'selector' => $meta,
				'condition' => array(
					'course_list_meta_data'	=> 'yes'
				)
			)
		);

		// Author
		$this->add_control(
			'course_list_author_meta_divider',
			array(
				'type' => Controls_Manager::DIVIDER,
			)
		);

		$this->add_control(
			'course_list_author_title',
			array(
				'label' => __( 'Author', 'lingplus-core' ),
				'type'  => Controls_Manager::HEADING,
				'condition'	=> array(
					'course_list_author_settings' => 'yes'
				)
			)
		);

		$this->add_control(
			'course_list_author_key_color',
			array(
				'label'     => __( 'Key Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$author . '.tutor-meta-key' => 'color:{{VALUE}};',
				),
			)
		);

		$this->add_control(
			'course_list_author_color',
			array(
				'label'     => __( 'Value Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$author . '.tutor-meta-value' => 'color:{{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'course_list_author_typo',
				'label'    => __( 'Typography', 'lingplus-core' ),
				'selector' => $author,
			)
		);

		// Category
		$this->add_control(
			'course_list_meta_divider_alt',
			array(
				'type' => Controls_Manager::DIVIDER,
			)
		);

		$this->add_control(
			'course_list_category_title',
			array(
				'label' => __( 'Category', 'lingplus-core' ),
				'type'  => Controls_Manager::HEADING,
				'condition'	=> array(
					'course_list_category_settings' => 'yes'
				)
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'course_list_category_typo',
				'label'    => __( 'Typography', 'lingplus-core' ),
				'selector' => $category,
				'condition'	=> array(
					'course_list_category_settings' => 'yes'
				)
			)
		);

		$this->start_controls_tabs(
			'course_list_category_tabs',
			[
				'condition' => [
					'course_list_category_settings' => 'yes',
				],
			]
		);
		// normal tab
		$this->start_controls_tab(
			'course_list_category_normal_tab',
			array(
				'label' => __( 'Normal', 'lingplus-core' ),
			)
		);

		$this->add_control(
			'course_list_category_color',
			array(
				'label'     => __( 'Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$category => 'color:{{VALUE}};',
				),
			)
		);

		$this->add_control(
			'course_list_category_background',
			array(
				'label'     => __( 'Background Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$category => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'course_list_category_border',
				'label'     => __( 'Border', 'lingplus-core' ),
				'selector'  => $category,
			)
		);

		$this->add_control(
			'course_list_category_border_radius',
			array(
				'label'      => __( 'Border Radius', 'lingplus-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					$category => 'border-radius: {{SIZE}}{{UNIT}} ;',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'carousel_card_category_box_shadow_control',
				'label'     => __( 'Box Shadow', 'lingplus-core' ),
				'selector'  => $category,
			)
		);

		$this->end_controls_tab();
		// hover tab
		$this->start_controls_tab(
			'course_list_category_hover_tab',
			array(
				'label' => __( 'Hover', 'lingplus-core' ),
			)
		);

		$this->add_control(
			'course_list_category_color_hover',
			array(
				'label'     => __( 'Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$category => 'color:{{VALUE}};',
				),
			)
		);

		$this->add_control(
			'course_list_category_background_hover',
			array(
				'label'     => __( 'Background Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$category => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'      => 'course_list_category_border_hover',
				'label'     => __( 'Border', 'lingplus-core' ),
				'selector'  => $category . ':hover',
			)
		);

		$this->add_control(
			'course_list_category_border_radius_hover',
			array(
				'label'      => __( 'Border Radius', 'lingplus-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					$category. ':hover' => 'border-radius: {{SIZE}}{{UNIT}} ;',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'      => 'carousel_card_category_box_shadow_control_hover',
				'label'     => __( 'Box Shadow', 'lingplus-core' ),
				'selector'  => $category. ':hover',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();

		// content section end

		// rating section start
		$this->start_controls_section(
			'course_list_rating_styles',
			array(
				'label' => __( 'Rating', 'lingplus-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'course_list_star_color',
			array(
				'label'     => __( 'Star Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$ratings . ' .tutor-ratings-stars' => 'color: {{VALUE}};',
				),
			)
		);
		$this->add_control(
			'course_list_star_size',
			array(
				'label'      => __( 'Star Size', 'lingplus-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 300,
					),
				),
				'selectors'  => array(
					$ratings . ' .tutor-ratings-stars' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'course_carouse_rating__typo',
				'label'    => __( 'Typography', 'lingplus-core' ),
				'selector' => $ratings . ' .tutor-ratings-average, '. $ratings . ' .tutor-ratings-count',
			)
		);

		$this->add_control(
			'course_list_star_text_color',
			array(
				'label'     => __( 'Text Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$ratings . ' .tutor-ratings-average, '. $ratings . ' .tutor-ratings-count' => 'color: {{VALUE}};',
				),
			)
		);
		$this->add_responsive_control(
			'course_list_star_gap',
			array(
				'label'      => __( 'Gap', 'lingplus-core' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 300,
					),
				),
				'selectors'  => array(
					$ratings . ' .tutor-ratings-average' => 'margin-left: {{SIZE}}{{UNIT}};',
				),
			)
		);
		$this->end_controls_section();
		// rating section end

		// footer section start
		$this->start_controls_section(
			'course_list_footer_styles',
			array(
				'label' => __( 'Footer', 'lingplus-core' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_control(
			'course_carouse_footer_background_color',
			array(
				'label'     => __( 'Background Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$footer => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'course_list_footer_padding',
			array(
				'label'      => __( 'Padding', 'lingplus-core' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					$footer => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'course_list_footer_padding_divider',
			array(
				'type' => Controls_Manager::DIVIDER,
			)
		);

		$this->add_control(
			'course_list_price_title',
			array(
				'label' => __( 'Price', 'lingplus-core' ),
				'type'  => Controls_Manager::HEADING,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'course_carouse_price_typo',
				'label'    => __( 'Typography', 'lingplus-core' ),
				'selector' => $price,
			)
		);

		$this->add_control(
			'course_list_price_text_color',
			array(
				'label'     => __( 'Text Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$price => 'color: {{VALUE}};',
				),
				'separator' => 'after',
			)
		);

		$this->add_control(
			'course_list_booked_title',
			array(
				'label' => __( 'Booked', 'lingplus-core' ),
				'type'  => Controls_Manager::HEADING,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'course_carouse_booked_typo',
				'label'    => __( 'Typography', 'lingplus-core' ),
				'selector' => $booked,
			)
		);

		$this->add_control(
			'course_list_booked_text_color',
			array(
				'label'     => __( 'Text Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$booked => 'color: {{VALUE}};',
				),
				'separator' => 'after',
			)
		);


		$this->add_control(
			'course_list_cart_title',
			array(
				'label' => __( 'Cart Button', 'lingplus-core' ),
				'type'  => Controls_Manager::HEADING,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'course_list_cart_typo',
				'label'    => __( 'Typography', 'lingplus-core' ),
				'selector' => $cart_button,
			)
		);

		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'course_list_car_button_text_shadow',
				'label'    => __( 'Text Shadow', 'lingplus-core' ),
				'selector' => $cart_button,
			)
		);

		$this->start_controls_tabs(
			'course_list_cart_tabs'
		);
		// normal tab
		$this->start_controls_tab(
			'course_list_text_normal_tab',
			array(
				'label' => __( 'Normal', 'lingplus-core' ),
			)
		);

		$this->add_control(
			'course_list_cart_btn_bg_color',
			array(
				'label'     => __( 'Background Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$cart_button => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'course_list_cart_btn_text_color',
			array(
				'label'     => __( 'Text Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$cart_button => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
            'course_list_cart_btn_border_color',
            [
                'label' => esc_html__( 'Border Color', 'lingplus-core' ),
                'type' => Controls_Manager::COLOR,
                'dynamic' => ['active' => true],
                'condition' => [
                    'course_list_cart_border_border!' => ['', 'none']
                ],
                'selectors' => [
					$cart_button => 'border-color: {{VALUE}};',
                ],
            ]
        );

		$this->add_control(
			'course_course_cart_icon_color',
			array(
				'label'     => __( 'Icon Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$cart_button . ' [class^="tutor-icon-"]' => 'color: {{VALUE}} !important;',
				),
			)
		);

		$this->end_controls_tab();
		// hover tab
		$this->start_controls_tab(
			'course_list_cart_hover_tab',
			array(
				'label' => __( 'Hover', 'lingplus-core' ),
			)
		);

		$this->add_control(
			'course_list_cart_btn_bg_color_hover',
			array(
				'label'     => __( 'Background Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$cart_button . ':hover' => 'background-color: {{VALUE}};',
				),
			)
		);
		
		$this->add_control(
			'course_list_cart_btn_text_color_hover',
			array(
				'label'     => __( 'Text Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$cart_button . ':hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'course_course_cart_icon_hover_color',
			array(
				'label'     => __( 'Icon Color', 'lingplus-core' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$cart_button . ':hover [class^="tutor-icon-"]' => 'color: {{VALUE}} !important;',
				),
			)
		);

		$this->add_control(
            'course_list_cart_btn_border_hover_color',
            [
                'label' => esc_html__( 'Border Color', 'lingplus-core' ),
                'type' => Controls_Manager::COLOR,
                'dynamic' => ['active' => true],
                'condition' => [
                    'course_list_cart_border_border!' => ['', 'none']
                ],
                'selectors' => [
					$cart_button . ':hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'course_list_footer_tab_divider',
			array(
				'type' => Controls_Manager::DIVIDER,
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'course_list_cart_border',
				'label'    => __( 'Border Type', 'lingplus-core' ),
				'selector' => $cart_button,
				'fields_options' => [
                    'width' => [ 'label' => esc_html__( 'Border Width', 'lingplus-core' ) ],
                    'color' => [ 'type' => Controls_Manager::HIDDEN ],
                ],
			)
		);

		$this->add_control(
			'course_list_cart_border_radius',
			array(
				'label'     => __( 'Border Radius', 'lingplus-core' ),
				'type'      => Controls_Manager::DIMENSIONS,
				'selectors' => array(
					$cart_button => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'course_list_cart_box_shadow',
				'label'    => __( 'Box Shadow', 'lingplus-core' ),
				'selector' => $cart_button,
			)
		);

		$this->end_controls_section();
		// footer section end
	}

	protected function render() {
        $atts = $this->get_settings_for_display();
        (new Courses_Template($atts, $this))->render();
	}

    public function wpml_support_module() {
        add_filter( 'wpml_elementor_widgets_to_translate',  [$this, 'wpml_widgets_to_translate_filter']);
    }

    public function wpml_widgets_to_translate_filter( $widgets ){
        return \WGL_Extensions\Includes\WGL_WPML_Settings::get_translate(
            $this, $widgets
        );
    }
}
