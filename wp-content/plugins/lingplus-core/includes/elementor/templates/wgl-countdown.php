<?php
/**
 * This template can be overridden by copying it to `yourtheme[-child]/wgl-extensions/elementor/templates/wgl-countdown.php`.
 */
namespace WGL_Extensions\Templates;

defined('ABSPATH') || exit; // Abort, if called directly.

/**
 * WGL Elementor Countdown Template
 *
 *
 * @author WebGeniusLab <webgeniuslab@gmail.com>
 * @since 1.0.0
 */
class WGLCountDown
{
	private static $instance ;

	public static function get_instance()
	{
		if (is_null(self::$instance)) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	public function render($self, $atts)
	{
		extract($atts);

		wp_enqueue_script(
			'jquery-countdown',
			get_template_directory_uri() . '/js/jquery.countdown.min.js',
			[],
			false,
			false
		);

		// Module unique id
		$cd_attr = ' id=' . uniqid("countdown_");

		$cd_class = isset($show_separating) && $show_separating ? ' has-dots' : '';

		$f = ! $hide_day ? 'd' : '';
		$f .= ! $hide_hours ? 'H' : '';
		$f .= ! $hide_minutes ? 'M' : '';
		$f .= ! $hide_seconds ? 'S' : '';

		// Countdown data attribute http://keith-wood.name/countdown.html
		$data['format'] = !empty($f) ? esc_attr($f) : '';

        if (!$demo){
            $data['year'] = esc_attr($countdown_year);
            $data['month'] = esc_attr($countdown_month);
            $data['day'] = esc_attr($countdown_day);
            $data['hours'] = esc_attr($countdown_hours);
            $data['minutes'] = esc_attr($countdown_min);
        }else{
            $data['year'] = (int)date('Y') + 1;
            $data['month'] = 1;
            $data['day'] = 1;
            $data['hours'] = 0;
            $data['minutes'] = 0;
        }

		$data['labels'][]  = esc_html__('Years', 'lingplus-core');
		$data['labels'][]  = esc_html__('Months', 'lingplus-core');
		$data['labels'][]  = esc_html__('Weeks', 'lingplus-core');
		$data['labels'][]  = esc_html__('Days', 'lingplus-core');
		$data['labels'][]  = esc_html__('Hours', 'lingplus-core');
		$data['labels'][]  = esc_html__('Minutes', 'lingplus-core');
		$data['labels'][]  = esc_html__('Seconds', 'lingplus-core');
		$data['labels1'][] = esc_html__('Year', 'lingplus-core');
		$data['labels1'][] = esc_html__('Month', 'lingplus-core');
		$data['labels1'][] = esc_html__('Week', 'lingplus-core');
		$data['labels1'][] = esc_html__('Day', 'lingplus-core');
		$data['labels1'][] = esc_html__('Hour', 'lingplus-core');
		$data['labels1'][] = esc_html__('Minute', 'lingplus-core');
		$data['labels1'][] = esc_html__('Second', 'lingplus-core');

		$attrs = json_encode($data, JSON_UNESCAPED_UNICODE);
		$output = '<div'.$cd_attr.' class="wgl-countdown'.esc_attr($cd_class).'" data-atts="'.esc_js($attrs).'"></div>';
		echo \WGL_Framework::render_html($output);

	}

}