<?php
/**
 * One-Click Starter Importer:
 * - Separate Elementor Header & Footer Templates (HFE: `elementor-hf`)
 * - Elementor-editable Home Page matching the exact Huurbaken screenshot
 * - Multi-column MetForm Confidential Valuation Form (`metform-form`)
 * - Elementor Home Page with Image Gallery & Lightbox Popup (`hb_properties_grid`)
 * - Primary & Footer Menus + Elementor Brand Kit
 *
 * @package Huurbaken
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Huurbaken_Demo_Importer {

	public static function init() {
		add_action( 'admin_post_huurbaken_run_import', array( __CLASS__, 'handle_import_request' ) );
	}

	/**
	 * Handle admin POST trigger.
	 */
	public static function handle_import_request() {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_die( esc_html__( 'Unauthorized request.', 'huurbaken' ) );
		}

		check_admin_referer( 'huurbaken_run_import', 'huurbaken_import_nonce' );

		if ( ! Huurbaken_Required_Plugins::all_required_active() ) {
			wp_safe_redirect(
				add_query_arg(
					array(
						'page'      => 'huurbaken-setup',
						'hb_status' => 'missing_plugins',
					),
					admin_url( 'themes.php' )
				)
			);
			exit;
		}

		self::run_full_import();

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'      => 'huurbaken-setup',
					'hb_status' => 'imported',
				),
				admin_url( 'themes.php' )
			)
		);
		exit;
	}

	/**
	 * Run complete starter setup idempotently.
	 */
	public static function run_full_import() {
		Huurbaken_Elementor_Integration::sync_brand_kit();

		// Clean default "My Blog" title if unchanged.
		$blogname = get_option( 'blogname', '' );
		if ( empty( $blogname ) || 'My Blog' === $blogname ) {
			update_option( 'blogname', 'Huurbaken' );
			update_option( 'blogdescription', 'Direct German Residential Property Buyer' );
		}

		$assessment_form_id = self::create_or_update_assessment_metform();
		update_option( 'huurbaken_assessment_form_id', $assessment_form_id );

		$media_map = self::import_theme_images();

		$home_id = self::create_elementor_home_page( $assessment_form_id, $media_map );
		self::create_privacy_policy_page();
		self::setup_menus();
		self::create_hfe_header_and_footer_templates( $media_map );

		if ( $home_id ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $home_id );
		}

		update_option( 'huurbaken_demo_imported', true );
		flush_rewrite_rules();

		if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
	}

	private static function el_id( $seed ) {
		return substr( md5( 'hb_v2_' . $seed ), 0, 8 );
	}

	/**
	 * Wrap a single widget inside a zero-padding full-width Elementor section.
	 */
	private static function wrap_widget_section( $seed, $widget_type, $settings = array() ) {
		return array(
			'id'       => self::el_id( $seed . '_s' ),
			'elType'   => 'section',
			'settings' => array(
				'layout'  => 'full_width',
				'gap'     => 'no',
				'padding' => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
			),
			'elements' => array(
				array(
					'id'       => self::el_id( $seed . '_c' ),
					'elType'   => 'column',
					'settings' => array(
						'_column_size' => 100,
						'padding'      => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
					),
					'elements' => array(
						array(
							'id'         => self::el_id( $seed . '_w' ),
							'elType'     => 'widget',
							'widgetType' => $widget_type,
							'settings'   => $settings,
						),
					),
				),
			),
		);
	}

	/**
	 * Create separate Elementor Header & Footer templates for HFE (`elementor-hf`).
	 *
	 * @param array $media_map Map of imported theme images & SVG logos.
	 */
	private static function create_hfe_header_and_footer_templates( $media_map = array() ) {
		if ( ! post_type_exists( 'elementor-hf' ) ) {
			return;
		}

			// Matches the live site header. The live site uses a custom uploaded logo;
			// the importer uses the bundled theme logo (logo_source = auto) instead.
			$header_settings = array(
				'logo_source' => 'auto',
				'brand_name'  => 'Huurbaken',
				'brand_sub'   => 'DIRECT PROPERTY BUYER - GERMANY',
				'cta_text'    => 'Sell Your Property',
				'logo_height' => array( 'unit' => 'px', 'size' => 55, 'sizes' => array() ),
			);

			// Matches the live site footer (text brand title, no footer logo image).
			$footer_settings = array(
				'brand_title'    => 'Huurbaken - Direct Property Acquisitions',
				'address_line'   => 'Ready to sell Contact us! - info@huurbaken.com - +49 30 5683 7890',
				'copyright_line' => '© 2026 Huurbaken GmbH. All rights reserved.',
				'footer_links'   => array(
					array( '_id' => '67afeb3', 'label' => 'What We Buy', 'url' => array( 'url' => '/#hb-what-we-buy' ) ),
					array( '_id' => '5a72b3b', 'label' => 'Properties', 'url' => array( 'url' => '/#hb-properties' ) ),
					array( '_id' => '8d4ce94', 'label' => 'Privacy Policy', 'url' => array( 'url' => '/privacy-policy/' ) ),
					array( '_id' => '9194ce6', 'label' => 'Imprint', 'url' => array( 'url' => '/#hb-assessment' ) ),
				),
				'social_links'   => array(
					array( '_id' => 'a8c6007', 'network' => 'linkedin', 'url' => array( 'url' => '#' ) ),
					array( '_id' => 'c533e79', 'network' => 'xing', 'url' => array( 'url' => '#' ) ),
					array( '_id' => '64b31e5', 'network' => 'facebook', 'url' => array( 'url' => '#' ) ),
					array( '_id' => 'dea8db0', 'network' => 'instagram', 'url' => array( 'url' => '#' ) ),
					array( '_id' => '088b4a9', 'network' => 'youtube', 'url' => array( 'url' => '#' ) ),
				),
			);

		$templates = array(
			array(
				'option_key' => 'huurbaken_hfe_header_id',
				'slug'       => 'huurbaken-global-header',
				'title'      => 'Huurbaken Global Header',
				'hf_type'    => 'type_header',
				'widget'     => 'hb_site_header',
				'settings'   => $header_settings,
			),
			array(
				'option_key' => 'huurbaken_hfe_footer_id',
				'slug'       => 'huurbaken-global-footer',
				'title'      => 'Huurbaken Global Footer',
				'hf_type'    => 'type_footer',
				'widget'     => 'hb_site_footer',
				'settings'   => $footer_settings,
			),
		);

		foreach ( $templates as $tpl ) {
			$existing_id = absint( get_option( $tpl['option_key'], 0 ) );
			if ( ! $existing_id || 'elementor-hf' !== get_post_type( $existing_id ) ) {
				$found       = get_page_by_path( $tpl['slug'], OBJECT, 'elementor-hf' );
				$existing_id = $found ? (int) $found->ID : 0;
			}

			$post_args = array(
				'post_title'  => $tpl['title'],
				'post_name'   => $tpl['slug'],
				'post_type'   => 'elementor-hf',
				'post_status' => 'publish',
			);

			if ( $existing_id ) {
				$post_args['ID'] = $existing_id;
				$post_id         = wp_update_post( $post_args );
			} else {
				$post_id = wp_insert_post( $post_args );
			}

			if ( ! is_wp_error( $post_id ) && $post_id ) {
				$widget_settings = ! empty( $tpl['settings'] ) ? $tpl['settings'] : array();
				$data            = array( self::wrap_widget_section( $tpl['slug'], $tpl['widget'], $widget_settings ) );

				update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
				update_post_meta( $post_id, '_elementor_template_type', 'wp-post' );
				update_post_meta( $post_id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.25.0' );
				update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );

				// HFE display targeting rules: Entire Website.
				update_post_meta( $post_id, 'ehf_template_type', $tpl['hf_type'] );
				update_post_meta(
					$post_id,
					'ehf_target_include_locations',
					array(
						'rule'     => array( 'basic-global' ),
						'specific' => array(),
					)
				);
				update_post_meta( $post_id, 'ehf_target_exclude_locations', array() );
				update_post_meta( $post_id, 'ehf_target_user_roles', array( 'all' ) );

				update_option( $tpl['option_key'], (int) $post_id );
			}
		}
	}

	/**
	 * Build the multi-column MetForm Valuation Form matching the screenshot.
	 *
	 * @return int
	 */
	private static function create_or_update_assessment_metform() {
		$existing_id = absint( get_option( 'huurbaken_assessment_form_id', 0 ) );
		$slug        = 'huurbaken-valuation-form';
		$title       = 'Huurbaken Confidential Valuation Form';

		$elementor_data = array(
			// Step 1 Heading + Property Type Radio Pills
			array(
				'id'       => self::el_id( 'mf_s1' ),
				'elType'   => 'section',
				'settings' => array( 'layout' => 'full_width', 'gap' => 'no' ),
				'elements' => array(
					array(
						'id'       => self::el_id( 'mf_s1_c' ),
						'elType'   => 'column',
						'settings' => array( '_column_size' => 100 ),
						'elements' => array(
							array(
								'id'         => self::el_id( 'mf_h1' ),
								'elType'     => 'widget',
								'widgetType' => 'heading',
								'settings'   => array(
									'title'       => '1. TELL US ABOUT YOUR PROPERTY',
									'header_size' => 'h5',
									'_css_classes'=> 'hb-mf-group-title',
								),
							),
							array(
								'id'         => self::el_id( 'mf_type' ),
								'elType'     => 'widget',
								'widgetType' => 'mf-radio',
								'settings'   => array(
									'mf_input_label'    => 'Property Type',
									'mf_input_name'     => 'hb_property_type',
									'mf_input_required' => 'yes',
									'mf_input_display_option' => 'inline-block',
									'_css_classes'      => 'hb-mf-pill-radio',
									'mf_input_list'     => array(
										array( 'mf_input_option_text' => 'Rented House', 'mf_input_option_value' => 'Rented House' ),
										array( 'mf_input_option_text' => 'Rented Flat', 'mf_input_option_value' => 'Rented Flat' ),
										array( 'mf_input_option_text' => 'Apartment Building', 'mf_input_option_value' => 'Apartment Building', 'mf_input_option_status' => 'checked' ),
										array( 'mf_input_option_text' => 'Multiple Properties', 'mf_input_option_value' => 'Multiple Properties' ),
									),
								),
							),
						),
					),
				),
			),
			// 3-Column Row: City | Units | Rental Income
			array(
				'id'       => self::el_id( 'mf_s2' ),
				'elType'   => 'section',
				'settings' => array( 'layout' => 'full_width', 'structure' => '30', '_css_classes' => 'hb-mf-row-3' ),
				'elements' => array(
					array(
						'id'       => self::el_id( 'mf_s2_c1' ),
						'elType'   => 'column',
						'settings' => array( '_column_size' => 33, '_column_size_tablet' => 33, '_column_size_mobile' => 100 ),
						'elements' => array(
							array(
								'id'         => self::el_id( 'mf_city' ),
								'elType'     => 'widget',
								'widgetType' => 'mf-text',
								'settings'   => array(
									'mf_input_label'       => 'City or Postal Code',
									'mf_input_name'        => 'hb_city',
									'mf_input_placeholder' => 'e.g., Berlin or 40477',
									'mf_input_required'    => 'yes',
								),
							),
						),
					),
					array(
						'id'       => self::el_id( 'mf_s2_c2' ),
						'elType'   => 'column',
						'settings' => array( '_column_size' => 33, '_column_size_tablet' => 33, '_column_size_mobile' => 100 ),
						'elements' => array(
							array(
								'id'         => self::el_id( 'mf_units' ),
								'elType'     => 'widget',
								'widgetType' => 'mf-number',
								'settings'   => array(
									'mf_input_label'       => 'Approx. Units',
									'mf_input_name'        => 'hb_units',
									'mf_input_placeholder' => 'e.g., 6',
								),
							),
						),
					),
					array(
						'id'       => self::el_id( 'mf_s2_c3' ),
						'elType'   => 'column',
						'settings' => array( '_column_size' => 33, '_column_size_tablet' => 33, '_column_size_mobile' => 100 ),
						'elements' => array(
							array(
								'id'         => self::el_id( 'mf_rent' ),
								'elType'     => 'widget',
								'widgetType' => 'mf-text',
								'settings'   => array(
									'mf_input_label'       => 'Annual Rent (Optional)',
									'mf_input_name'        => 'hb_annual_rent',
									'mf_input_placeholder' => 'e.g., €65,000',
								),
							),
						),
					),
				),
			),
			// Step 2 Heading
			array(
				'id'       => self::el_id( 'mf_s3' ),
				'elType'   => 'section',
				'settings' => array( 'layout' => 'full_width', 'gap' => 'no' ),
				'elements' => array(
					array(
						'id'       => self::el_id( 'mf_s3_c' ),
						'elType'   => 'column',
						'settings' => array( '_column_size' => 100 ),
						'elements' => array(
							array(
								'id'         => self::el_id( 'mf_h2' ),
								'elType'     => 'widget',
								'widgetType' => 'heading',
								'settings'   => array(
									'title'       => '2. YOUR CONTACT DETAILS',
									'header_size' => 'h5',
									'_css_classes'=> 'hb-mf-group-title hb-mf-group-divider',
								),
							),
						),
					),
				),
			),
			// 2-Column Row: Full Name | Phone
			array(
				'id'       => self::el_id( 'mf_s4' ),
				'elType'   => 'section',
				'settings' => array( 'layout' => 'full_width', 'structure' => '20', '_css_classes' => 'hb-mf-row-2' ),
				'elements' => array(
					array(
						'id'       => self::el_id( 'mf_s4_c1' ),
						'elType'   => 'column',
						'settings' => array( '_column_size' => 50, '_column_size_tablet' => 50, '_column_size_mobile' => 100 ),
						'elements' => array(
							array(
								'id'         => self::el_id( 'mf_name' ),
								'elType'     => 'widget',
								'widgetType' => 'mf-text',
								'settings'   => array(
									'mf_input_label'       => 'Full Name',
									'mf_input_name'        => 'hb_owner_name',
									'mf_input_placeholder' => 'Jan van Dijk',
									'mf_input_required'    => 'yes',
								),
							),
						),
					),
					array(
						'id'       => self::el_id( 'mf_s4_c2' ),
						'elType'   => 'column',
						'settings' => array( '_column_size' => 50, '_column_size_tablet' => 50, '_column_size_mobile' => 100 ),
						'elements' => array(
							array(
								'id'         => self::el_id( 'mf_phone' ),
								'elType'     => 'widget',
								'widgetType' => 'mf-telephone',
								'settings'   => array(
									'mf_input_label'       => 'Phone / WhatsApp',
									'mf_input_name'        => 'hb_phone',
									'mf_input_placeholder' => '+31 / +49 ...',
									'mf_input_required'    => 'yes',
								),
							),
						),
					),
				),
			),
			// 2-Column Row: Email | Preferred Language
			array(
				'id'       => self::el_id( 'mf_s5' ),
				'elType'   => 'section',
				'settings' => array( 'layout' => 'full_width', 'structure' => '20', '_css_classes' => 'hb-mf-row-2' ),
				'elements' => array(
					array(
						'id'       => self::el_id( 'mf_s5_c1' ),
						'elType'   => 'column',
						'settings' => array( '_column_size' => 50, '_column_size_tablet' => 50, '_column_size_mobile' => 100 ),
						'elements' => array(
							array(
								'id'         => self::el_id( 'mf_email' ),
								'elType'     => 'widget',
								'widgetType' => 'mf-email',
								'settings'   => array(
									'mf_input_label'       => 'Email Address',
									'mf_input_name'        => 'hb_email',
									'mf_input_placeholder' => 'name@example.com',
									'mf_input_required'    => 'yes',
								),
							),
						),
					),
					array(
						'id'       => self::el_id( 'mf_s5_c2' ),
						'elType'   => 'column',
						'settings' => array( '_column_size' => 50, '_column_size_tablet' => 50, '_column_size_mobile' => 100 ),
						'elements' => array(
							array(
								'id'         => self::el_id( 'mf_lang' ),
								'elType'     => 'widget',
								'widgetType' => 'mf-select',
								'settings'   => array(
									'mf_input_label'       => 'Preferred Language',
									'mf_input_name'        => 'hb_language',
									'mf_input_placeholder' => 'English',
									'mf_input_list'        => array(
										array( 'mf_input_option_text' => 'English', 'mf_input_option_value' => 'English' ),
										array( 'mf_input_option_text' => 'Nederlands', 'mf_input_option_value' => 'Nederlands' ),
										array( 'mf_input_option_text' => 'Deutsch', 'mf_input_option_value' => 'Deutsch' ),
									),
								),
							),
						),
					),
				),
			),
			// Notes
			array(
				'id'       => self::el_id( 'mf_s6' ),
				'elType'   => 'section',
				'settings' => array( 'layout' => 'full_width', 'gap' => 'no' ),
				'elements' => array(
					array(
						'id'       => self::el_id( 'mf_s6_c' ),
						'elType'   => 'column',
						'settings' => array( '_column_size' => 100 ),
						'elements' => array(
							array(
								'id'         => self::el_id( 'mf_notes' ),
								'elType'     => 'widget',
								'widgetType' => 'mf-textarea',
								'settings'   => array(
									'mf_input_label'       => 'Message (Optional)',
									'mf_input_name'        => 'hb_notes',
									'mf_input_placeholder' => 'Share tenancy details, desired timeline, or anything we should know...',
								),
							),
						),
					),
				),
			),
			// Bottom Row: Confidentiality Note (Left) + Submit Button (Right)
			array(
				'id'       => self::el_id( 'mf_s7' ),
				'elType'   => 'section',
				'settings' => array( 'layout' => 'full_width', 'structure' => '20', '_css_classes' => 'hb-mf-footer-row' ),
				'elements' => array(
					array(
						'id'       => self::el_id( 'mf_s7_c1' ),
						'elType'   => 'column',
						'settings' => array( '_column_size' => 55, '_column_size_tablet' => 55, '_column_size_mobile' => 100, 'content_position' => 'center' ),
						'elements' => array(
							array(
								'id'         => self::el_id( 'mf_conf_note' ),
								'elType'     => 'widget',
								'widgetType' => 'text-editor',
								'settings'   => array(
									'editor'       => '<p class="hb-mf-footer-note">100% confidential · Response within 48 hours</p>',
								),
							),
						),
					),
					array(
						'id'       => self::el_id( 'mf_s7_c2' ),
						'elType'   => 'column',
						'settings' => array( '_column_size' => 45, '_column_size_tablet' => 45, '_column_size_mobile' => 100, 'content_position' => 'center' ),
						'elements' => array(
							array(
								'id'         => self::el_id( 'mf_btn' ),
								'elType'     => 'widget',
								'widgetType' => 'mf-button',
								'settings'   => array(
									'mf_btn_text'  => 'Request Valuation →',
									'mf_btn_align' => 'right',
								),
							),
						),
					),
				),
			),
		);

		$post_id = 0;
		if ( $existing_id && 'metform-form' === get_post_type( $existing_id ) ) {
			$post_id = $existing_id;
		} else {
			$found = get_page_by_path( $slug, OBJECT, 'metform-form' );
			if ( $found ) {
				$post_id = $found->ID;
			}
		}

		$post_args = array(
			'post_title'  => $title,
			'post_name'   => $slug,
			'post_type'   => 'metform-form',
			'post_status' => 'publish',
		);

		if ( $post_id ) {
			$post_args['ID'] = $post_id;
			wp_update_post( $post_args );
		} else {
			$post_id = wp_insert_post( $post_args );
		}

		if ( ! is_wp_error( $post_id ) && $post_id ) {
			update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
			update_post_meta( $post_id, '_elementor_template_type', 'metform-form' );
			update_post_meta( $post_id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.25.0' );
			update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $elementor_data ) ) );

			update_post_meta(
				$post_id,
				'metform_form__form_setting',
				array(
					'form_title'                => $title,
					'form_type'                 => 'general-form',
					'success_message'           => 'Thank you. We have received your confidential inquiry and will respond within 48 hours.',
					'store_entries'             => '1',
					'entry_title'               => 'Huurbaken Valuation [mf_id]',
					'enable_admin_notification' => '1',
					'admin_email_subject'       => 'New Huurbaken Confidential Valuation Request',
					'admin_email_to'            => get_option( 'admin_email' ),
					'admin_email_from'          => get_option( 'admin_email' ),
				)
			);
		}

		return (int) $post_id;
	}

	/**
	 * Import the bundled design images from assets/images/properties/ into the Media Library.
	 * Reuses existing attachments by filename meta so re-syncing never duplicates media.
	 *
	 * @return array Map of filename => ['id' => int, 'url' => string]
	 */
	private static function import_theme_images() {
		$files = array(
			'huurbaken-hero.jpg'       => array( 'dir' => 'properties/', 'title' => 'Huurbaken Berlin Altbau Hero' ),
			'huurbaken-hamburg.jpg'    => array( 'dir' => 'properties/', 'title' => 'Huurbaken Hamburg Rotklinker MFH' ),
			'huurbaken-facade.jpg'     => array( 'dir' => 'properties/', 'title' => 'Huurbaken Modern Residential Facade' ),
			'huurbaken-logo.svg'       => array( 'dir' => '', 'title' => 'Huurbaken Logo (Dark)' ),
			'huurbaken-logo-light.svg' => array( 'dir' => '', 'title' => 'Huurbaken Logo (Light)' ),
		);

		$media_map = array();

		foreach ( $files as $filename => $meta_cfg ) {
			$source_path = HUURBAKEN_DIR . '/assets/images/' . $meta_cfg['dir'] . $filename;
			$title       = $meta_cfg['title'];
			if ( ! file_exists( $source_path ) ) {
				continue;
			}

			// Check if already imported into Media Library.
			$existing = get_posts(
				array(
					'post_type'      => 'attachment',
					'post_status'    => 'inherit',
					'posts_per_page' => 1,
					'meta_key'       => '_hb_source_image',
					'meta_value'     => $filename,
					'fields'         => 'ids',
				)
			);

			$attach_id = 0;
			if ( ! empty( $existing ) ) {
				$candidate_id   = (int) $existing[0];
				$attached_file  = get_attached_file( $candidate_id );
				if ( $attached_file && file_exists( $attached_file ) ) {
					$attach_id = $candidate_id;
				}
			}

			if ( ! $attach_id ) {
				$attach_id = self::sideload_local_image( $source_path, 0, $title );
				if ( $attach_id ) {
					update_post_meta( $attach_id, '_hb_source_image', $filename );
				}
			}

			if ( $attach_id ) {
				$media_map[ $filename ] = array(
					'id'  => $attach_id,
					'url' => wp_get_attachment_url( $attach_id ),
				);
			}
		}

		return $media_map;
	}

	private static function sideload_local_image( $source_path, $post_id, $title ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';

		$filename = basename( $source_path );
		$upload   = wp_upload_bits( $filename, null, file_get_contents( $source_path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

		if ( ! empty( $upload['error'] ) || empty( $upload['file'] ) ) {
			return 0;
		}

		$filetype   = wp_check_filetype( $upload['file'], null );
		$attachment = array(
			'post_mime_type' => $filetype['type'] ?: 'image/jpeg',
			'post_title'     => sanitize_text_field( $title ),
			'post_content'   => '',
			'post_status'    => 'inherit',
		);

		$attach_id = wp_insert_attachment( $attachment, $upload['file'], $post_id );
		if ( ! is_wp_error( $attach_id ) && $attach_id ) {
			$meta = wp_generate_attachment_metadata( $attach_id, $upload['file'] );
			wp_update_attachment_metadata( $attach_id, $meta );
			return (int) $attach_id;
		}

		return 0;
	}

	/**
	 * Build the exact Elementor Home page matching all 7 screenshot sections.
	 *
	 * @param int   $assessment_form_id MetForm ID.
	 * @param array $media_map          Map of imported Media Library images.
	 * @return int Home Page ID.
	 */
	private static function create_elementor_home_page( $assessment_form_id, $media_map = array() ) {
		$hero_settings = array();
		if ( ! empty( $media_map['huurbaken-hero.jpg'] ) ) {
			$hero_settings['hero_image'] = array(
				'id'  => (int) $media_map['huurbaken-hero.jpg']['id'],
				'url' => (string) $media_map['huurbaken-hero.jpg']['url'],
			);
		}

		$what_settings = array();
		if ( ! empty( $media_map['huurbaken-facade.jpg'] ) ) {
			$what_settings['side_image'] = array(
				'id'  => (int) $media_map['huurbaken-facade.jpg']['id'],
				'url' => (string) $media_map['huurbaken-facade.jpg']['url'],
			);
		}

			$home_data = array(
				self::wrap_widget_section(
					'home_hero',
					'hb_hero',
					array_merge(
						$hero_settings,
						array(
							'eyebrow'            => 'Your trusted real estate partner',
							'headline'           => "A direct way to sale \nyour rented property.",
							'description'        => 'We buy your rented apartments, houses, and residential buildings from private owners across Germany. Your tenants can remain in the same place, and you can sell without the need for brokers or public listings.',
							'primary_btn_text'   => 'Sell Your Property',
							'secondary_btn_text' => '+49 30 5683 7890',
							'secondary_btn_link' => array( 'url' => 'tel:+493056837890', 'is_external' => '', 'nofollow' => '', 'custom_attributes' => '' ),
							'quote_kicker_left'  => 'DIRECT ACQUISITION',
							'quote_kicker_right' => 'BERLIN · NRW · NATIONWIDE',
							'quote_text'         => '“When selling a rented home or apartment block, traditional buyers walk away. Because we buy long-term, we don’t.”',
							'quote_footer_note'  => 'Existing tenants are staying protected.',
							'quote_link_text'    => 'Read More →',
							'trust_items'        => array(
								array( '_id' => 'e5a98fd', 'title' => 'Direct Buyer', 'desc' => 'We buy directly with our own funds — no brokers.' ),
								array( '_id' => '48a812e', 'title' => '0% Commission', 'desc' => 'No brokerage fees or hidden costs for sellers.' ),
								array( '_id' => '6ba3192', 'title' => 'Tenants Stay', 'desc' => 'Existing leases remain untouched.' ),
							),
						)
					)
				),
				self::wrap_widget_section(
					'home_comp',
					'hb_comparison',
					array(
						'section_id'  => 'hb-why-us',
						'eyebrow'     => 'Sell directly with us',
						'heading'     => 'Why selling a tenanted property to Huurbaken is simpler.',
						'description' => 'In Germany, regular homebuyers hesitate to buy rented homes. Broker campaigns drag on for months with repeated viewings, tenant anxiety, and high commission fees. We buy directly as an experienced residential investor.',
						'link_text'   => 'See our process in detail →',
						'rows'        => array(
							array( '_id' => '99ea1a1', 'factor' => 'Speed & Timing', 'huurbaken_val' => 'Offer in 48 hours · Close in 4–8 weeks', 'broker_val' => 'Typically 6–12 months on open market' ),
							array( '_id' => 'db63c59', 'factor' => 'Broker Commission', 'huurbaken_val' => '0% commission — we buy with own capital', 'broker_val' => '3.57% – 7.14% agency fees' ),
							array( '_id' => '6597070', 'factor' => 'Tenant Privacy', 'huurbaken_val' => 'One discreet visit — no public listings', 'broker_val' => 'Public ads & dozens of viewings' ),
							array( '_id' => '5847195', 'factor' => 'Maintenance & Leases', 'huurbaken_val' => 'Bought as-is — no renovations required', 'broker_val' => 'Pressure to vacate or refurbish first' ),
						),
					)
				),
				self::wrap_widget_section(
					'home_what',
					'hb_what_we_buy',
					array_merge(
						$what_settings,
						array(
							'section_id'    => 'hb-what-we-buy',
							'eyebrow'       => 'WHAT WE BUY',
							'heading'       => 'From one rented flat to an entire residential building.',
							'subtitle'      => 'Whether you own a single tenanted apartment, a multi-family block, or an inherited estate anywhere in Germany — we evaluate every asset directly.',
							'overlay_title' => 'Tenants stay. We buy as-is.',
							'overlay_sub'   => 'No renovation · No vacancy needed · German notary transfer',
							'cards'         => array(
								array( '_id' => '70156e3', 'num' => '01', 'title' => 'Rented Houses', 'desc' => 'Single-family and semi-detached rented homes (Einfamilienhäuser) with long-term tenants.', 'cta_label' => 'Sell a rented house →', 'form_value' => 'Rented House' ),
								array( '_id' => '6af58c0', 'num' => '02', 'title' => 'Rented Apartments / Flats', 'desc' => 'Individual tenanted condominiums (Eigentumswohnungen) or small apartment packages across Germany.', 'cta_label' => 'Sell a rented flat →', 'form_value' => 'Rented Flat' ),
								array( '_id' => 'c43f007', 'num' => '03', 'title' => 'Apartment Buildings (MFH)', 'desc' => 'Multi-family residential blocks (Mehrfamilienhäuser) from 3 to 40+ units, including mixed-use corner houses.', 'cta_label' => 'Sell an apartment building →', 'form_value' => 'Apartment Building' ),
								array( '_id' => '62aeb63', 'num' => '04', 'title' => 'Multiple Properties & Estates', 'desc' => 'Inherited estates, cross-border portfolios, or multiple German holdings transferred in one discreet deal.', 'cta_label' => 'Sell a portfolio →', 'form_value' => 'Multiple Properties' ),
							),
						)
					)
				),
				self::wrap_widget_section(
					'home_steps',
					'hb_process_steps',
					array(
						'section_id' => 'hb-how-it-works',
						'eyebrow'    => 'HOW IT WORKS',
						'heading'    => 'A simpler way to sell your property, from zero to endings.',
						'right_note' => 'No Obligation. Just a Conversation.',
						'steps'      => array(
							array( '_id' => 'ddfb6ff', 'step_number' => '01', 'step_title' => 'Leave Your Details', 'step_desc' => 'Complete the short confidential form with your city, property type, and contact info.' ),
							array( '_id' => 'd8c30fb', 'step_number' => '02', 'step_title' => 'Personal Contact', 'step_desc' => 'An acquisition partner contacts you personally in English or Dutch with a transparent initial offer.' ),
							array( '_id' => 'fe9f6b0', 'step_number' => '03', 'step_title' => 'One Discreet Visit', 'step_desc' => 'A single calm walkthrough or document review — zero disturbance to your existing tenants.' ),
							array( '_id' => '4b81c64', 'step_number' => '04', 'step_title' => 'Notary & Payout', 'step_desc' => 'Clean notarized signing before a German Notar with verified capital and direct bank transfer.' ),
						),
					)
				),
				self::wrap_widget_section(
					'home_props',
					'hb_properties_grid',
					array(
						'section_id'       => 'hb-properties',
						'eyebrow'          => 'RECENT ACQUISITIONS',
						'heading'          => 'Our latest properties.',
						'subtitle'         => 'Examples of rented apartments, houses, and multi-family residential buildings we have acquired directly across Germany.',
						'archive_btn_text' => 'All Properties',
						'cta_btn_text'     => 'Sell Your Property',
					)
				),
				self::wrap_widget_section(
					'home_form',
					'hb_form_section',
					array(
						'section_id'     => 'hb-assessment',
						'metform_id'     => (string) $assessment_form_id,
						'eyebrow'        => 'CONFIDENTIAL ASSESSMENT',
						'heading'        => 'Leave your details. We will contact you very soon.',
						'description'    => 'No obligation, zero brokerage fees, and complete discretion for you and your tenants.',
						'desk_title'     => 'DIRECT ACQUISITION DESK',
						'desk_phone'     => '+49 30 5683 7890',
						'desk_email'     => 'info@huurbaken.com',
						'desk_languages' => 'English · Nederlands · Deutsch',
						'privacy_note'   => 'Your details are treated with strict confidentiality and are never shared with brokers or third parties.',
					)
				),
				self::wrap_widget_section(
					'home_faq',
					'hb_faq',
					array(
						'section_id' => 'hb-faq',
						'eyebrow'    => 'COMMON QUESTIONS',
						'heading'    => 'Common questions from property owners.',
						'subtitle'   => 'Clear answers before we speak.',
						'items'      => array(
							array( '_id' => 'd6b6ae5', 'question' => 'Do I have to inform my tenants before selling?', 'answer' => 'No. Under German law (Kauf bricht nicht Miete), existing rental contracts remain completely untouched. We handle valuation and due diligence discreetly without contacting or unsettling your tenants.' ),
							array( '_id' => '21200b4', 'question' => 'My building needs maintenance or has older leases — will you still buy?', 'answer' => 'Yes. We buy rented properties strictly as-is. Whether your building has deferred maintenance, long-standing leases, or partial vacancies, we evaluate it directly without asking you to renovate first.' ),
							array( '_id' => '5de3e72', 'question' => 'Are you a real estate broker or a direct investor?', 'answer' => 'We are a direct residential buyer purchasing with our own capital — not a broker or agency. You pay 0% commission and deal directly with the decision-makers from first call to German notary.' ),
							array( '_id' => '5b1ca81', 'question' => 'What happens after I submit the form?', 'answer' => 'Within 48 hours, an acquisition partner reaches out personally (in English, Dutch, or German) to discuss your property and provide a transparent, non-binding initial offer.' ),
						),
					)
				),
		);

		$existing = get_page_by_path( 'home', OBJECT, 'page' );
		$args     = array(
			'post_title'  => 'Home',
			'post_name'   => 'home',
			'post_type'   => 'page',
			'post_status' => 'publish',
		);

		if ( $existing ) {
			$args['ID'] = $existing->ID;
			$page_id    = wp_update_post( $args );
		} else {
			$page_id = wp_insert_post( $args );
		}

		if ( ! is_wp_error( $page_id ) && $page_id ) {
			update_post_meta( $page_id, '_wp_page_template', 'page-templates/template-elementor-fullwidth.php' );
			update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
			update_post_meta( $page_id, '_elementor_template_type', 'wp-page' );
			update_post_meta( $page_id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.25.0' );
			update_post_meta( $page_id, '_elementor_data', wp_slash( wp_json_encode( $home_data ) ) );
			return (int) $page_id;
		}

		return 0;
	}

	/**
	 * Create the Privacy Policy page (same copy as the live site) and register it
	 * as the site's WordPress privacy page. An existing page is never overwritten
	 * once it has content, so owner edits survive a re-import.
	 *
	 * @return int Page ID.
	 */
	private static function create_privacy_policy_page() {
		$existing = get_page_by_path( 'privacy-policy', OBJECT, 'page' );
		if ( ! $existing ) {
			$drafts = get_posts(
				array(
					'post_type'      => 'page',
					'post_status'    => 'draft',
					'name'           => 'privacy-policy',
					'posts_per_page' => 1,
				)
			);
			$existing = $drafts ? $drafts[0] : null;
		}

		if ( $existing && '' !== trim( wp_strip_all_tags( $existing->post_content ) ) && 'draft' !== $existing->post_status ) {
			$page_id = (int) $existing->ID;
		} else {
			$content = '<h2>1. Who is responsible</h2>
<p>Huurbaken GmbH<br>——, —– —–, Germany<br>Email: info@huurbaken.com<br>Phone: +49 30 5683 7890<br>Managing director: —-</p>
<p>This policy explains how we handle your personal data when you visit our website or send us an inquiry.</p>
<h2>2. What data we collect and why</h2>
<h3>a) Your inquiry form</h3>
<p>When you submit the assessment form, we collect:<br>– Property type (rented house, rented apartment, apartment building, multiple properties)<br>– City or postcode, number of units, and annual rent (optional)<br>– Your full name, phone or WhatsApp number, and email address<br>– Your preferred language (English, Dutch, German)<br>– Your message (optional)</p>
<h3>b) Contact via email or phone</h3>
<p>If you write or call us, we use your details only to answer you.</p>
<h3>d) Language preference</h3>
<p>When you switch between English and Dutch, your choice is saved in your browser (local storage, key hb_lang) so the site opens in your language. It stays on your device and is not sent to us. You can delete it in your browser settings.</p>
<h2>3. Who receives your data</h2>
<p>– Our team: only staff who handle inquiries.<br>– Property professionals, notaries, or valuers: only if you agree to a sale process and only as needed.<br>– Authorities: only if the law requires it.</p>
<p>We do not sell your data and do not share it with brokers or advertisers.</p>';

			$args = array(
				'post_title'   => 'Privacy Policy',
				'post_name'    => 'privacy-policy',
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_content' => $content,
			);
			if ( $existing ) {
				$args['ID'] = $existing->ID;
				$page_id    = wp_update_post( $args );
			} else {
				$page_id = wp_insert_post( $args );
			}
			if ( is_wp_error( $page_id ) || ! $page_id ) {
				return 0;
			}
		}

		update_option( 'wp_page_for_privacy_policy', (int) $page_id );
		return (int) $page_id;
	}

	/**
	 * Setup Primary Navigation matching screenshot links.
	 */
	private static function setup_menus() {
		$menu_name = 'Huurbaken Primary Menu';
		$menu      = wp_get_nav_menu_object( $menu_name );
		if ( $menu ) {
			wp_delete_nav_menu( $menu->term_id );
		}

		$menu_id = wp_create_nav_menu( $menu_name );
		if ( is_wp_error( $menu_id ) || ! $menu_id ) {
			return;
		}

		$items = array(
			array( 'title' => 'What We Buy', 'url' => home_url( '/#hb-what-we-buy' ) ),
			array( 'title' => 'How It Works', 'url' => home_url( '/#hb-how-it-works' ) ),
			array( 'title' => 'Why Us', 'url' => home_url( '/#hb-why-us' ) ),
			array( 'title' => 'Our Properties', 'url' => home_url( '/#hb-properties' ) ),
			array( 'title' => 'FAQ', 'url' => home_url( '/#hb-faq' ) ),
		);

		foreach ( $items as $item ) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'  => $item['title'],
					'menu-item-url'    => $item['url'],
					'menu-item-type'   => 'custom',
					'menu-item-status' => 'publish',
				)
			);
		}

		$locations            = get_theme_mod( 'nav_menu_locations', array() );
		$locations['primary'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}
}

Huurbaken_Demo_Importer::init();
