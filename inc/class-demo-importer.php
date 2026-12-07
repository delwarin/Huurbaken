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

		$header_settings = array(
			'logo_source' => 'auto',
			'brand_name'  => 'Huurbaken',
			'brand_sub'   => 'DIRECT PROPERTY ACQUISITIONS',
		);

		$footer_settings = array();
		if ( ! empty( $media_map['huurbaken-logo-light.svg'] ) ) {
			$footer_settings['footer_logo'] = array(
				'id'  => (int) $media_map['huurbaken-logo-light.svg']['id'],
				'url' => (string) $media_map['huurbaken-logo-light.svg']['url'],
			);
		}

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
			self::wrap_widget_section( 'home_hero', 'hb_hero', $hero_settings ),
			self::wrap_widget_section( 'home_comp', 'hb_comparison', array() ),
			self::wrap_widget_section( 'home_what', 'hb_what_we_buy', $what_settings ),
			self::wrap_widget_section( 'home_steps', 'hb_process_steps', array() ),
			self::wrap_widget_section(
				'home_props',
				'hb_properties_grid',
				array(
					'heading' => 'A selection of our properties.',
				)
			),
			self::wrap_widget_section(
				'home_form',
				'hb_form_section',
				array(
					'section_id' => 'hb-assessment',
					'metform_id' => (string) $assessment_form_id,
				)
			),
			self::wrap_widget_section( 'home_faq', 'hb_faq', array() ),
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
