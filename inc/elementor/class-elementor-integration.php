<?php
/**
 * Elementor Free Integration for Huurbaken
 *
 * Registers the "Huurbaken" widget category, all 9 custom widgets
 * (including separate Header & Footer widgets for HFE templates),
 * Elementor Brand Kit syncing, and CPT support.
 *
 * @package Huurbaken
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Huurbaken_Elementor_Integration {

	public static function init() {
		add_action( 'elementor/elements/categories_registered', array( __CLASS__, 'register_widget_category' ) );
		add_action( 'elementor/widgets/register', array( __CLASS__, 'register_widgets' ) );
		add_action( 'elementor/theme/register_locations', array( __CLASS__, 'register_locations' ) );
		add_action( 'admin_post_huurbaken_sync_kit', array( __CLASS__, 'handle_sync_kit_request' ) );
	}

	/**
	 * Register "Huurbaken Theme" category inside Elementor Free.
	 *
	 * @param \Elementor\Elements_Manager $elements_manager Manager.
	 */
	public static function register_widget_category( $elements_manager ) {
		$elements_manager->add_category(
			'huurbaken',
			array(
				'title' => __( 'Huurbaken Theme', 'huurbaken' ),
				'icon'  => 'eicon-home-heart',
			)
		);
	}

	/**
	 * Register all custom Huurbaken Elementor widgets.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Manager.
	 */
	public static function register_widgets( $widgets_manager ) {
		$widget_files = array(
			'class-widget-header.php'          => 'Huurbaken_Header_Widget',
			'class-widget-footer.php'          => 'Huurbaken_Footer_Widget',
			'class-widget-hero.php'            => 'Huurbaken_Hero_Widget',
			'class-widget-comparison.php'      => 'Huurbaken_Comparison_Widget',
			'class-widget-what-we-buy.php'     => 'Huurbaken_What_We_Buy_Widget',
			'class-widget-process-steps.php'   => 'Huurbaken_Process_Steps_Widget',
			'class-widget-properties-grid.php' => 'Huurbaken_Properties_Grid_Widget',
			'class-widget-form-section.php'    => 'Huurbaken_Form_Section_Widget',
			'class-widget-faq.php'             => 'Huurbaken_FAQ_Widget',
		);

		foreach ( $widget_files as $file => $class_name ) {
			$path = HUURBAKEN_DIR . '/inc/elementor/widgets/' . $file;
			if ( file_exists( $path ) ) {
				require_once $path;
				if ( class_exists( $class_name ) ) {
					$widgets_manager->register( new $class_name() );
				}
			}
		}
	}

	/**
	 * Register Elementor core theme locations if available.
	 *
	 * @param object $elementor_theme_manager Manager.
	 */
	public static function register_locations( $elementor_theme_manager ) {
		$elementor_theme_manager->register_all_core_location();
	}

	/**
	 * Handle admin POST request to sync Elementor Brand Kit.
	 */
	public static function handle_sync_kit_request() {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_die( esc_html__( 'Unauthorized request.', 'huurbaken' ) );
		}
		check_admin_referer( 'huurbaken_sync_kit', 'huurbaken_kit_nonce' );
		self::sync_brand_kit();

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'      => 'huurbaken-setup',
					'hb_status' => 'kit_synced',
				),
				admin_url( 'themes.php' )
			)
		);
		exit;
	}

	/**
	 * Sync Huurbaken colors, typography, and CPT support into Elementor settings.
	 */
	public static function sync_brand_kit() {
		if ( ! class_exists( '\Elementor\Plugin' ) ) {
			return false;
		}

		$cpt_support = get_option( 'elementor_cpt_support', array( 'page', 'post' ) );
		if ( ! is_array( $cpt_support ) ) {
			$cpt_support = array( 'page', 'post' );
		}
		$needed = array( 'page', 'post', 'elementor-hf' );
		foreach ( $needed as $pt ) {
			if ( ! in_array( $pt, $cpt_support, true ) ) {
				$cpt_support[] = $pt;
			}
		}
		update_option( 'elementor_cpt_support', array_values( array_unique( $cpt_support ) ) );

		$kit_id = (int) get_option( 'elementor_active_kit', 0 );
		if ( ! $kit_id && isset( \Elementor\Plugin::$instance->kits_manager ) ) {
			$kit_id = (int) \Elementor\Plugin::$instance->kits_manager->get_active_id();
		}

		if ( $kit_id ) {
			$settings = get_post_meta( $kit_id, '_elementor_page_settings', true );
			if ( ! is_array( $settings ) ) {
				$settings = array();
			}

			$settings['system_colors'] = array(
				array( '_id' => 'primary', 'title' => 'Deep Forest', 'color' => '#132B23' ),
				array( '_id' => 'secondary', 'title' => 'Warm Cream', 'color' => '#F4F1EA' ),
				array( '_id' => 'text', 'title' => 'Ink', 'color' => '#16241F' ),
				array( '_id' => 'accent', 'title' => 'Muted Gold', 'color' => '#A68A5B' ),
			);

			$settings['system_typography'] = array(
				array(
					'_id'                    => 'primary',
					'title'                  => 'Headings (Cormorant Garamond)',
					'typography_typography'  => 'custom',
					'typography_font_family' => 'Cormorant Garamond',
					'typography_font_weight' => '500',
				),
				array(
					'_id'                    => 'secondary',
					'title'                  => 'Subheadings (Inter)',
					'typography_typography'  => 'custom',
					'typography_font_family' => 'Inter',
					'typography_font_weight' => '600',
				),
				array(
					'_id'                    => 'text',
					'title'                  => 'Body (Inter)',
					'typography_typography'  => 'custom',
					'typography_font_family' => 'Inter',
					'typography_font_weight' => '400',
				),
				array(
					'_id'                    => 'accent',
					'title'                  => 'Accent (Inter)',
					'typography_typography'  => 'custom',
					'typography_font_family' => 'Inter',
					'typography_font_weight' => '500',
				),
			);

			$settings['container_width'] = array( 'unit' => 'px', 'size' => 1440 );
			update_post_meta( $kit_id, '_elementor_page_settings', $settings );

			if ( isset( \Elementor\Plugin::$instance->files_manager ) ) {
				\Elementor\Plugin::$instance->files_manager->clear_cache();
			}
		}

		return true;
	}
}

Huurbaken_Elementor_Integration::init();
