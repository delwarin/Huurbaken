<?php
/**
 * Huurbaken Elementor Theme Bootstrap
 *
 * @package Huurbaken
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HUURBAKEN_VERSION', '3.19.0' );
define( 'HUURBAKEN_DIR', get_template_directory() );
define( 'HUURBAKEN_URI', get_template_directory_uri() );

/**
 * Theme supports & image sizes.
 */
function huurbaken_setup() {
	load_theme_textdomain( 'huurbaken', HUURBAKEN_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'header-footer-elementor' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 48,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary'      => __( 'Primary Navigation', 'huurbaken' ),
			'footer_legal' => __( 'Footer Links', 'huurbaken' ),
		)
	);
}
add_action( 'after_setup_theme', 'huurbaken_setup' );

/**
 * Set content width.
 */
function huurbaken_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'huurbaken_content_width', 1200 );
}
add_action( 'after_setup_theme', 'huurbaken_content_width', 0 );

/**
 * Enqueue fonts, styles, and scripts.
 */
function huurbaken_enqueue_assets() {
	wp_enqueue_style(
		'huurbaken-google-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400;1,500&family=DM+Serif+Display:ital@0;1&family=Inter:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'huurbaken-style',
		get_stylesheet_uri(),
		array( 'huurbaken-google-fonts' ),
		HUURBAKEN_VERSION
	);

	wp_enqueue_style(
		'huurbaken-main',
		HUURBAKEN_URI . '/assets/css/huurbaken.css',
		array( 'huurbaken-style' ),
		HUURBAKEN_VERSION
	);

	wp_enqueue_style(
		'huurbaken-overrides',
		HUURBAKEN_URI . '/assets/css/huurbaken-overrides.css',
		array( 'huurbaken-main' ),
		HUURBAKEN_VERSION
	);

	wp_enqueue_script(
		'huurbaken-main',
		HUURBAKEN_URI . '/assets/js/huurbaken.js',
		array(),
		HUURBAKEN_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'huurbaken_enqueue_assets', 99 );

/**
 * Enqueue admin styles for Setup dashboard.
 *
 * @param string $hook Admin hook suffix.
 */
function huurbaken_admin_assets( $hook ) {
	if ( 'appearance_page_huurbaken-setup' === $hook ) {
		wp_enqueue_style(
			'huurbaken-admin',
			HUURBAKEN_URI . '/assets/css/admin.css',
			array(),
			HUURBAKEN_VERSION
		);
	}
}
add_action( 'admin_enqueue_scripts', 'huurbaken_admin_assets' );

/**
 * Full WordPress + Elementor Safe SVG Upload & Media Library Preview Support
 */
function huurbaken_allow_svg_uploads( $mimes ) {
	if ( current_user_can( 'manage_options' ) ) {
		$mimes['svg']  = 'image/svg+xml';
		$mimes['svgz'] = 'image/svg+xml';
	}
	return $mimes;
}
add_filter( 'upload_mimes', 'huurbaken_allow_svg_uploads', 99 );

function huurbaken_fix_svg_filetype( $data, $file, $filename, $mimes, $real_mime = '' ) {
	if ( current_user_can( 'manage_options' ) ) {
		$ext = strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );
		if ( 'svg' === $ext || 'svgz' === $ext ) {
			$data['ext']             = $ext;
			$data['type']            = 'image/svg+xml';
			$data['proper_filename'] = $filename;
		}
	}
	return $data;
}
add_filter( 'wp_check_filetype_and_ext', 'huurbaken_fix_svg_filetype', 99, 5 );

function huurbaken_sanitize_svg_upload( $file ) {
	$ext = isset( $file['name'] ) ? strtolower( pathinfo( $file['name'], PATHINFO_EXTENSION ) ) : '';
	if ( ( 'svg' === $ext || ( isset( $file['type'] ) && 'image/svg+xml' === $file['type'] ) ) && ! empty( $file['tmp_name'] ) && file_exists( $file['tmp_name'] ) ) {
		$svg = file_get_contents( $file['tmp_name'] ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		if ( false !== $svg ) {
			$svg = preg_replace( '/<script\b[^>]*>(.*?)<\/script>/is', '', $svg );
			$svg = preg_replace( '/<foreignObject\b[^>]*>(.*?)<\/foreignObject>/is', '', $svg );
			$svg = preg_replace( '/\son[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $svg );
			$svg = preg_replace( '/javascript\s*:/i', '', $svg );
			file_put_contents( $file['tmp_name'], $svg ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
		}
	}
	return $file;
}
add_filter( 'wp_handle_upload_prefilter', 'huurbaken_sanitize_svg_upload' );

function huurbaken_enable_elementor_svg_uploads() {
	if ( class_exists( '\Elementor\Plugin' ) && '1' !== get_option( 'elementor_unfiltered_files_upload' ) ) {
		update_option( 'elementor_unfiltered_files_upload', '1' );
	}
}
add_action( 'admin_init', 'huurbaken_enable_elementor_svg_uploads' );

function huurbaken_svg_media_thumbnails( $response, $attachment ) {
	if ( 'image/svg+xml' === $response['mime'] ) {
		$svg_url           = wp_get_attachment_url( $attachment->ID );
		$response['image'] = array(
			'src'    => $svg_url,
			'width'  => 248,
			'height' => 44,
		);
		$response['sizes'] = array(
			'full' => array(
				'url'         => $svg_url,
				'width'       => 248,
				'height'      => 44,
				'orientation' => 'landscape',
			),
		);
	}
	return $response;
}
add_filter( 'wp_prepare_attachment_for_js', 'huurbaken_svg_media_thumbnails', 10, 2 );

function huurbaken_svg_admin_preview_css() {
	echo '<style>.media-modal img[src$=".svg"], .attachment-preview img[src$=".svg"], .wp-list-table .media-icon img[src$=".svg"] { width: 100% !important; height: auto !important; max-height: 100%; object-fit: contain; padding: 6px; box-sizing: border-box; }</style>';
}
add_action( 'admin_head', 'huurbaken_svg_admin_preview_css' );

/**
 * Render an uploaded SVG logo inline so page Google Fonts (DM Serif Display & Inter)
 * apply identically inside the SVG without browser <img> font sandboxing.
 *
 * @param string $url   Logo URL.
 * @param string $alt   Alt text.
 * @param string $class CSS class name.
 * @return string HTML markup.
 */
function huurbaken_render_logo_media( $url, $alt = 'Huurbaken', $class = 'hb-custom-logo-img' ) {
	if ( empty( $url ) ) {
		return '';
	}

	$path_part = (string) wp_parse_url( $url, PHP_URL_PATH );
	if ( 'svg' === strtolower( pathinfo( $path_part, PATHINFO_EXTENSION ) ) ) {
		$local_file = '';

		$upload_dir = wp_upload_dir();
		if ( ! empty( $upload_dir['baseurl'] ) && 0 === strpos( $url, $upload_dir['baseurl'] ) ) {
			$rel        = substr( $url, strlen( $upload_dir['baseurl'] ) );
			$local_file = $upload_dir['basedir'] . $rel;
		} elseif ( 0 === strpos( $url, HUURBAKEN_URI ) ) {
			$rel        = substr( $url, strlen( HUURBAKEN_URI ) );
			$local_file = HUURBAKEN_DIR . $rel;
		}

		if ( $local_file && file_exists( $local_file ) && is_readable( $local_file ) ) {
			$svg = file_get_contents( $local_file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			if ( false !== $svg && false !== stripos( $svg, '<svg' ) ) {
				// Strip XML declaration and unsafe tags/handlers.
				$svg = preg_replace( '/<\?xml[^>]*\?>/i', '', $svg );
				$svg = preg_replace( '/<script\b[^>]*>(.*?)<\/script>/is', '', $svg );
				$svg = preg_replace( '/<foreignObject\b[^>]*>(.*?)<\/foreignObject>/is', '', $svg );
				$svg = preg_replace( '/\son[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $svg );
				$svg = preg_replace( '/javascript\s*:/i', '', $svg );

				// Inject CSS class onto the root <svg> element.
				if ( preg_match( '/<svg\b[^>]*\bclass\s*=/i', $svg ) ) {
					$svg = preg_replace( '/(<svg\b[^>]*\bclass\s*=\s*["\'])/i', '$1' . esc_attr( $class ) . ' ', $svg, 1 );
				} else {
					$svg = preg_replace( '/<svg\b/i', '<svg class="' . esc_attr( $class ) . '"', $svg, 1 );
				}

				return trim( $svg );
			}
		}
	}

	return '<img class="' . esc_attr( $class ) . '" src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '" />';
}

/**
 * Helper: Render the bespoke Huurbaken architectural SVG brand emblem + wordmark.
 *
 * @param string $variant   'light' (for dark footer) or 'dark' (for cream header).
 * @param string $brand     Brand title text.
 * @param string $subline   Brand subline text.
 * @return string
 */
function huurbaken_get_brand_markup( $variant = 'dark', $brand = 'Huurbaken', $subline = '' ) {
	$is_light = ( 'light' === $variant );
	$cls      = $is_light ? 'hb-brand-lockup hb-brand-light' : 'hb-brand-lockup';
	$subline  = ( '' !== $subline ) ? $subline : __( 'DIRECT PROPERTY ACQUISITIONS', 'huurbaken' );

	ob_start();
	?>
	<span class="<?php echo esc_attr( $cls ); ?>">
		<span class="hb-brand-icon" aria-hidden="true">
			<svg width="24" height="24" viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M8.5 18.5L19 9L29.5 18.5" stroke="#F4F1EA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				<path d="M11.5 16.2V27.5H26.5V16.2" stroke="#F4F1EA" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
				<rect x="16.6" y="20.2" width="4.8" height="7.3" rx="0.6" stroke="#C7AD7F" stroke-width="1.6"/>
				<path d="M7 30.4C11.5 28.4 15.5 28.4 19 30.4C22.5 32.4 26.5 32.4 31 30.4" stroke="#C7AD7F" stroke-width="1.5" stroke-linecap="round"/>
			</svg>
		</span>
		<span class="hb-brand-text">
			<span class="hb-brand-name"><?php echo esc_html( $brand ); ?></span>
			<span class="hb-brand-sub"><?php echo esc_html( $subline ); ?></span>
		</span>
	</span>
	<?php
	return ob_get_clean();
}

/**
 * Helper: Return list of published MetForm forms as [id => title].
 *
 * @return array
 */
function huurbaken_get_metform_choices() {
	$choices = array(
		'' => __( '— Select a MetForm Form —', 'huurbaken' ),
	);

	if ( ! post_type_exists( 'metform-form' ) ) {
		return $choices;
	}

	$forms = get_posts(
		array(
			'post_type'      => 'metform-form',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);

	foreach ( $forms as $form ) {
		$choices[ (string) $form->ID ] = $form->post_title;
	}

	return $choices;
}

/**
 * Helper: Safely render a MetForm form via shortcode.
 *
 * @param int    $form_id MetForm post ID.
 * @param string $context Context label.
 * @return string
 */
function huurbaken_render_metform( $form_id = 0, $context = '' ) {
	$form_id = absint( $form_id );

	if ( ! $form_id ) {
		$form_id = absint( get_option( 'huurbaken_assessment_form_id', 0 ) );
	}

	if ( ! class_exists( '\MetForm\Plugin' ) && ! shortcode_exists( 'metform' ) ) {
		ob_start();
		?>
		<div class="hb-form-notice">
			<h4><?php esc_html_e( 'MetForm (Elementor Form Plugin) Required', 'huurbaken' ); ?></h4>
			<p><?php esc_html_e( 'Install and activate the free MetForm plugin to display this Elementor form.', 'huurbaken' ); ?></p>
			<?php if ( current_user_can( 'install_plugins' ) ) : ?>
				<a class="hb-btn hb-btn-primary" href="<?php echo esc_url( admin_url( 'themes.php?page=huurbaken-setup' ) ); ?>">
					<?php esc_html_e( 'Open Huurbaken Setup', 'huurbaken' ); ?>
				</a>
			<?php endif; ?>
		</div>
		<?php
		return ob_get_clean();
	}

	if ( ! $form_id || 'metform-form' !== get_post_type( $form_id ) ) {
		ob_start();
		?>
		<div class="hb-form-notice">
			<h4><?php esc_html_e( 'Assign a MetForm Form', 'huurbaken' ); ?></h4>
			<p>
				<?php
				echo esc_html(
					$context
						? sprintf( __( 'Select a MetForm form for %s in Elementor, or run the one-click importer in Appearance → Huurbaken Setup.', 'huurbaken' ), $context )
						: __( 'Select a MetForm form in Elementor, or run the one-click importer in Appearance → Huurbaken Setup.', 'huurbaken' )
				);
				?>
			</p>
			<?php if ( current_user_can( 'edit_theme_options' ) ) : ?>
				<a class="hb-btn hb-btn-primary" href="<?php echo esc_url( admin_url( 'themes.php?page=huurbaken-setup' ) ); ?>">
					<?php esc_html_e( 'Import Starter Forms', 'huurbaken' ); ?>
				</a>
			<?php endif; ?>
		</div>
		<?php
		return ob_get_clean();
	}

	return '<div class="hb-metform-embed" data-hb-form-id="' . esc_attr( $form_id ) . '">' . do_shortcode( '[metform form_id="' . $form_id . '"]' ) . '</div>';
}

/**
 * Load modular theme components.
 */
require_once HUURBAKEN_DIR . '/inc/class-required-plugins.php';
require_once HUURBAKEN_DIR . '/inc/elementor/class-elementor-integration.php';
require_once HUURBAKEN_DIR . '/inc/class-demo-importer.php';

/**
 * Flush rewrite rules on activation.
 */
function huurbaken_activate_theme() {
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'huurbaken_activate_theme' );


/**
 * v2.7.0 Footer Social Media Icons (inline SVG, no icon-font dependency).
 *
 * @param string $network Network key.
 * @return string SVG markup.
 */
function huurbaken_social_icon_svg( $network ) {
	$icons = array(
		'linkedin'  => '<path fill="currentColor" d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.064 2.064 0 1 1 0-4.128 2.064 2.064 0 0 1 0 4.128zm1.782 13.019H3.555V9h3.564v11.452z"/>',
		'xing'      => '<path fill="currentColor" d="M18.188 0c-.517 0-.741.325-.927.66 0 0-7.455 13.224-7.702 13.657.015.024 4.919 9.023 4.919 9.023.17.308.436.66.967.66h3.454c.211 0 .375-.078.463-.22.089-.151.089-.346-.009-.536l-4.879-8.916c-.004-.006-.004-.016 0-.022L22.139.756c.095-.191.097-.387.006-.535C22.056.078 21.894 0 21.686 0h-3.498zM3.648 4.74c-.211 0-.385.074-.473.216-.09.149-.078.339.02.531l2.34 4.05c.004.01.004.016 0 .021L1.86 16.051c-.099.188-.093.381 0 .529.085.142.239.234.45.234h3.461c.518 0 .766-.348.945-.667l3.734-6.609-2.378-4.155c-.172-.315-.434-.659-.962-.659H3.648z"/>',
		'facebook'  => '<path fill="currentColor" d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047V9.413c0-3.025 1.792-4.697 4.533-4.697 1.312 0 2.686.236 2.686.236v2.971H15.83c-1.491 0-1.956.93-1.956 1.886v2.264h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073z"/>',
		'instagram' => '<rect x="2.5" y="2.5" width="19" height="19" rx="5.5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4.3" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.6" cy="6.4" r="1.3" fill="currentColor"/>',
		'x'         => '<path fill="currentColor" d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932zM17.61 20.644h2.039L6.486 3.24H4.298z"/>',
		'youtube'   => '<path fill="currentColor" d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>',
		'email'     => '<rect x="2.5" y="4.5" width="19" height="15" rx="2" fill="none" stroke="currentColor" stroke-width="2"/><path d="M3 6l9 7 9-7" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>',
	);
	$key = isset( $icons[ $network ] ) ? $network : 'linkedin';
	return '<svg class="hb-social-svg" viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false">' . $icons[ $key ] . '</svg>';
}

/**
 * Default social profiles (used by the fallback footer and Elementor widget defaults).
 *
 * @return array
 */
function huurbaken_default_social_links() {
	return array(
		array( 'network' => 'linkedin', 'url' => array( 'url' => '#' ) ),
		array( 'network' => 'xing', 'url' => array( 'url' => '#' ) ),
		array( 'network' => 'facebook', 'url' => array( 'url' => '#' ) ),
		array( 'network' => 'instagram', 'url' => array( 'url' => '#' ) ),
		array( 'network' => 'youtube', 'url' => array( 'url' => '#' ) ),
	);
}

/**
 * Render the footer social icon list.
 *
 * @param array $items Repeater items: network + url (array or string).
 * @return string HTML.
 */
function huurbaken_render_social_icons( $items ) {
	if ( empty( $items ) || ! is_array( $items ) ) {
		return '';
	}
	$labels = array(
		'linkedin'  => 'LinkedIn',
		'xing'      => 'XING',
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
		'x'         => 'X (Twitter)',
		'youtube'   => 'YouTube',
		'email'     => 'E-Mail',
	);
	$html = '<ul class="hb-footer-social">';
	foreach ( $items as $item ) {
		$network = ! empty( $item['network'] ) ? sanitize_key( $item['network'] ) : 'linkedin';
		$url     = '#';
		if ( ! empty( $item['url'] ) ) {
			$url = is_array( $item['url'] ) ? ( ! empty( $item['url']['url'] ) ? $item['url']['url'] : '#' ) : $item['url'];
		}
		$label    = isset( $labels[ $network ] ) ? $labels[ $network ] : ucfirst( $network );
		$is_mail  = ( 0 === strpos( $url, 'mailto:' ) );
		$target   = ( '#' !== $url && ! $is_mail ) ? ' target="_blank" rel="noopener noreferrer"' : '';
		$html    .= '<li><a class="hb-social-link hb-social-' . esc_attr( $network ) . '" href="' . esc_url( $url ) . '" aria-label="' . esc_attr( $label ) . '" title="' . esc_attr( $label ) . '"' . $target . '>' . huurbaken_social_icon_svg( $network ) . '</a></li>';
	}
	$html .= '</ul>';
	return $html;
}
