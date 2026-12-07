<?php
/**
 * Required Free Plugins Manager & Huurbaken Setup Page
 *
 * Requires:
 *  1. Elementor (Free)
 *  2. MetForm (Free Elementor Form Builder)
 *  3. Ultimate Addons for Elementor Lite / Elementor Header & Footer Builder (header-footer-elementor)
 *
 * @package Huurbaken
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Huurbaken_Required_Plugins {

	public static function init() {
		add_action( 'admin_notices', array( __CLASS__, 'render_dependency_notice' ) );
		add_action( 'admin_menu', array( __CLASS__, 'register_setup_page' ) );
	}

	/**
	 * Required WordPress.org free plugins.
	 *
	 * @return array
	 */
	public static function get_required_plugins() {
		return array(
			array(
				'name'        => 'Elementor',
				'slug'        => 'elementor',
				'file'        => 'elementor/elementor.php',
				'description' => __( 'Required free page builder powering all Huurbaken pages and custom widgets.', 'huurbaken' ),
			),
			array(
				'name'        => 'MetForm – Elementor Contact Form Builder',
				'slug'        => 'metform',
				'file'        => 'metform/metform.php',
				'description' => __( 'Required free Elementor form plugin powering the Confidential Valuation and Contact forms.', 'huurbaken' ),
			),
			array(
				'name'        => 'Elementor Header & Footer Builder (UAE Lite)',
				'slug'        => 'header-footer-elementor',
				'file'        => 'header-footer-elementor/header-footer-elementor.php',
				'description' => __( 'Required free plugin enabling separate, visually editable Elementor Header & Footer templates.', 'huurbaken' ),
			),
		);
	}

	/**
	 * Check plugin install/active state.
	 *
	 * @param string $plugin_file Relative plugin file.
	 * @return string 'active' | 'installed' | 'missing'
	 */
	public static function get_plugin_status( $plugin_file ) {
		if ( ! function_exists( 'is_plugin_active' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		if ( is_plugin_active( $plugin_file ) ) {
			return 'active';
		}

		$all_plugins = get_plugins();
		return isset( $all_plugins[ $plugin_file ] ) ? 'installed' : 'missing';
	}

	/**
	 * Whether all required plugins are active.
	 *
	 * @return bool
	 */
	public static function all_required_active() {
		foreach ( self::get_required_plugins() as $plugin ) {
			if ( 'active' !== self::get_plugin_status( $plugin['file'] ) ) {
				return false;
			}
		}
		return true;
	}

	/**
	 * Build one-click Install or Activate URL.
	 *
	 * @param array $plugin Plugin metadata.
	 * @return array|null
	 */
	public static function get_plugin_action( $plugin ) {
		$status = self::get_plugin_status( $plugin['file'] );

		if ( 'missing' === $status && current_user_can( 'install_plugins' ) ) {
			return array(
				'label' => sprintf( __( 'Install %s', 'huurbaken' ), $plugin['name'] ),
				'url'   => wp_nonce_url(
					self_admin_url( 'update.php?action=install-plugin&plugin=' . rawurlencode( $plugin['slug'] ) ),
					'install-plugin_' . $plugin['slug']
				),
			);
		}

		if ( 'installed' === $status && current_user_can( 'activate_plugins' ) ) {
			return array(
				'label' => sprintf( __( 'Activate %s', 'huurbaken' ), $plugin['name'] ),
				'url'   => wp_nonce_url(
					self_admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $plugin['file'] ) ),
					'activate-plugin_' . $plugin['file']
				),
			);
		}

		return null;
	}

	/**
	 * Show WordPress admin dependency notice when any required plugin is inactive.
	 */
	public static function render_dependency_notice() {
		if ( ! current_user_can( 'install_plugins' ) && ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		$screen = get_current_screen();
		if ( $screen && 'appearance_page_huurbaken-setup' === $screen->id ) {
			return;
		}

		$pending = array();
		foreach ( self::get_required_plugins() as $plugin ) {
			if ( 'active' !== self::get_plugin_status( $plugin['file'] ) ) {
				$pending[] = $plugin;
			}
		}

		if ( empty( $pending ) ) {
			return;
		}
		?>
		<div class="notice notice-warning huurbaken-dependency-notice" style="padding:16px 20px; border-left-color:#132B23;">
			<p style="margin:0 0 10px; font-size:14px;">
				<strong><?php esc_html_e( 'Huurbaken Theme — Required Free Plugins:', 'huurbaken' ); ?></strong>
				<?php esc_html_e( 'Install and activate Elementor, MetForm (Elementor forms), and Elementor Header & Footer Builder (separate Header/Footer templates) to complete setup.', 'huurbaken' ); ?>
			</p>
			<div style="display:flex; flex-wrap:wrap; gap:8px; align-items:center;">
				<?php foreach ( $pending as $plugin ) : ?>
					<?php $action = self::get_plugin_action( $plugin ); ?>
					<?php if ( $action ) : ?>
						<a class="button button-primary" style="background:#132B23; border-color:#132B23;" href="<?php echo esc_url( $action['url'] ); ?>">
							<?php echo esc_html( $action['label'] ); ?>
						</a>
					<?php endif; ?>
				<?php endforeach; ?>
				<a class="button" href="<?php echo esc_url( admin_url( 'themes.php?page=huurbaken-setup' ) ); ?>">
					<?php esc_html_e( 'Open Huurbaken Setup', 'huurbaken' ); ?>
				</a>
			</div>
		</div>
		<?php
	}

	/**
	 * Register Appearance -> Huurbaken Setup page.
	 */
	public static function register_setup_page() {
		add_theme_page(
			__( 'Huurbaken Setup', 'huurbaken' ),
			__( 'Huurbaken Setup', 'huurbaken' ),
			'edit_theme_options',
			'huurbaken-setup',
			array( __CLASS__, 'render_setup_page' )
		);
	}

	/**
	 * Render Huurbaken Setup page.
	 */
	public static function render_setup_page() {
		$plugins          = self::get_required_plugins();
		$all_ready        = self::all_required_active();
		$import_completed = (bool) get_option( 'huurbaken_demo_imported', false );
		$notice_status    = isset( $_GET['hb_status'] ) ? sanitize_key( wp_unslash( $_GET['hb_status'] ) ) : '';
		?>
		<div class="wrap hb-admin-wrap">
			<div class="hb-admin-hero">
				<div class="hb-admin-hero-brand">
					<span class="hb-admin-wordmark">Huurbaken</span>
					<span class="hb-admin-badge"><?php echo esc_html( 'v' . HUURBAKEN_VERSION ); ?></span>
				</div>
				<h1><?php esc_html_e( 'Huurbaken Elementor Theme Setup', 'huurbaken' ); ?></h1>
				<p><?php esc_html_e( 'Install the 3 required free plugins (Elementor, MetForm, and Elementor Header & Footer Builder), then click once to import the exact Huurbaken landing page, separate Elementor Header & Footer templates, MetForm valuation form, and dynamic Properties CPT listings.', 'huurbaken' ); ?></p>
			</div>

			<?php if ( 'imported' === $notice_status ) : ?>
				<div class="notice notice-success is-dismissible">
					<p>
						<strong><?php esc_html_e( 'Huurbaken starter import complete!', 'huurbaken' ); ?></strong>
						<?php esc_html_e( 'Home page, separate Elementor Header & Footer templates (HFE), MetForm valuation form, Elementor Brand Kit, menus, and 6 dynamic Properties CPT listings are live.', 'huurbaken' ); ?>
					</p>
				</div>
			<?php elseif ( 'kit_synced' === $notice_status ) : ?>
				<div class="notice notice-success is-dismissible">
					<p><?php esc_html_e( 'Huurbaken Brand Kit colors and fonts have been synced to Elementor.', 'huurbaken' ); ?></p>
				</div>
			<?php elseif ( 'missing_plugins' === $notice_status ) : ?>
				<div class="notice notice-error is-dismissible">
					<p><?php esc_html_e( 'Please install and activate all 3 required free plugins in Step 1 first.', 'huurbaken' ); ?></p>
				</div>
			<?php endif; ?>

			<div class="hb-admin-grid">
				<div class="hb-admin-card">
					<span class="hb-step-pill"><?php esc_html_e( 'Step 1', 'huurbaken' ); ?></span>
					<h2><?php esc_html_e( 'Required Free Plugins (3)', 'huurbaken' ); ?></h2>
					<p class="hb-admin-desc"><?php esc_html_e( 'All three plugins are 100% free on WordPress.org.', 'huurbaken' ); ?></p>

					<div class="hb-plugin-list">
						<?php foreach ( $plugins as $plugin ) : ?>
							<?php
							$status = self::get_plugin_status( $plugin['file'] );
							$action = self::get_plugin_action( $plugin );
							?>
							<div class="hb-plugin-row">
								<div>
									<strong><?php echo esc_html( $plugin['name'] ); ?></strong>
									<p><?php echo esc_html( $plugin['description'] ); ?></p>
								</div>
								<div class="hb-plugin-action">
									<?php if ( 'active' === $status ) : ?>
										<span class="hb-status-chip hb-status-active"><?php esc_html_e( 'Active', 'huurbaken' ); ?></span>
									<?php elseif ( $action ) : ?>
										<a class="button button-primary hb-btn-admin" href="<?php echo esc_url( $action['url'] ); ?>">
											<?php echo esc_html( $action['label'] ); ?>
										</a>
									<?php else : ?>
										<span class="hb-status-chip hb-status-missing"><?php esc_html_e( 'Required', 'huurbaken' ); ?></span>
									<?php endif; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="hb-admin-card">
					<span class="hb-step-pill"><?php esc_html_e( 'Step 2', 'huurbaken' ); ?></span>
					<h2><?php esc_html_e( 'One-Click Starter Site, Templates & Forms', 'huurbaken' ); ?></h2>
					<p class="hb-admin-desc"><?php esc_html_e( 'Imports the exact screenshot design — fully editable inside Elementor Free.', 'huurbaken' ); ?></p>

					<ul class="hb-check-list">
						<li><?php esc_html_e( 'Separate Elementor Header & Footer templates (via Elementor Header & Footer Builder)', 'huurbaken' ); ?></li>
						<li><?php esc_html_e( 'Elementor Home Page with all 7 screenshot sections ready to edit', 'huurbaken' ); ?></li>
						<li><?php esc_html_e( 'Image Gallery with Fullscreen Lightbox Popup', 'huurbaken' ); ?></li>
						<li><?php esc_html_e( 'MetForm Confidential Valuation Form matching all fields in the design', 'huurbaken' ); ?></li>
					</ul>

					<div class="hb-admin-actions">
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
							<?php wp_nonce_field( 'huurbaken_run_import', 'huurbaken_import_nonce' ); ?>
							<input type="hidden" name="action" value="huurbaken_run_import">
							<button type="submit" class="button button-primary button-hero hb-btn-admin" <?php disabled( ! $all_ready ); ?>>
								<?php
								echo $import_completed
									? esc_html__( 'Re-sync Huurbaken Design & Templates', 'huurbaken' )
									: esc_html__( 'Import Huurbaken Starter Site', 'huurbaken' );
								?>
							</button>
						</form>

						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
							<?php wp_nonce_field( 'huurbaken_sync_kit', 'huurbaken_kit_nonce' ); ?>
							<input type="hidden" name="action" value="huurbaken_sync_kit">
							<button type="submit" class="button button-secondary" <?php disabled( ! class_exists( '\Elementor\Plugin' ) ); ?>>
								<?php esc_html_e( 'Sync Elementor Brand Kit', 'huurbaken' ); ?>
							</button>
						</form>
					</div>

					<?php if ( $import_completed ) : ?>
						<div class="hb-quick-links">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View Live Site ↗', 'huurbaken' ); ?></a>
							<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=elementor-hf' ) ); ?>"><?php esc_html_e( 'Edit Header & Footer Templates', 'huurbaken' ); ?></a>
							<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=metform-form' ) ); ?>"><?php esc_html_e( 'Edit MetForm Forms', 'huurbaken' ); ?></a>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<?php
	}
}

Huurbaken_Required_Plugins::init();
