<?php
/**
 * Elementor Widget: Huurbaken Site Header (for Separate HFE Header Template)
 *
 * Supports:
 * - Bespoke Huurbaken Architectural SVG Logo (default)
 * - Custom SVG / PNG Logo upload directly inside Elementor
 * - WordPress Customizer Site Identity Logo (`has_custom_logo()`)
 *
 * @package Huurbaken
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Huurbaken_Header_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'hb_site_header';
	}

	public function get_title() {
		return __( 'Huurbaken Header Bar', 'huurbaken' );
	}

	public function get_icon() {
		return 'eicon-header';
	}

	public function get_categories() {
		return array( 'huurbaken' );
	}

	private function get_menu_choices() {
		$choices = array( '' => __( 'Theme Primary Location', 'huurbaken' ) );
		$menus   = wp_get_nav_menus();
		foreach ( $menus as $menu ) {
			$choices[ $menu->slug ] = $menu->name;
		}
		return $choices;
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_logo',
			array( 'label' => __( 'Logo & Brand', 'huurbaken' ) )
		);

		$this->add_control(
			'logo_source',
			array(
				'label'       => __( 'Logo Type', 'huurbaken' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'auto',
				'options'     => array(
					'auto'      => __( 'Auto (Site Logo or Built-in SVG)', 'huurbaken' ),
					'custom'    => __( 'Upload Custom SVG / Image Logo', 'huurbaken' ),
					'svg_file'  => __( 'Bundled Huurbaken SVG File', 'huurbaken' ),
					'brand_svg' => __( 'Architectural Mark + Editable Text', 'huurbaken' ),
				),
				'description' => __( 'Upload an SVG or PNG logo below, or set it globally in Appearance → Customize → Site Identity.', 'huurbaken' ),
			)
		);

		$this->add_control(
			'custom_logo_image',
			array(
				'label'     => __( 'Custom Logo (SVG / PNG)', 'huurbaken' ),
				'type'      => \Elementor\Controls_Manager::MEDIA,
				'condition' => array(
					'logo_source' => 'custom',
				),
			)
		);

		$this->add_responsive_control(
			'logo_height',
			array(
				'label'          => __( 'Logo Height (px)', 'huurbaken' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array(
					'px' => array(
						'min' => 24,
						'max' => 84,
					),
				),
				'default'        => array(
					'unit' => 'px',
					'size' => 42,
				),
				'tablet_default' => array(
					'unit' => 'px',
					'size' => 38,
				),
				'mobile_default' => array(
					'unit' => 'px',
					'size' => 34,
				),
				'selectors'      => array(
					'{{WRAPPER}} .hb-custom-logo-img, {{WRAPPER}} .custom-logo' => 'height: {{SIZE}}{{UNIT}}; width: auto;',
				),
			)
		);

		$this->add_control(
			'brand_name',
			array(
				'label'     => __( 'Brand Name', 'huurbaken' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => 'Huurbaken',
				'condition' => array(
					'logo_source' => array( 'auto', 'brand_svg' ),
				),
			)
		);

		$this->add_control(
			'brand_sub',
			array(
				'label'     => __( 'Brand Subline', 'huurbaken' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => 'DIRECT PROPERTY ACQUISITIONS',
				'condition' => array(
					'logo_source' => array( 'auto', 'brand_svg' ),
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_header',
			array( 'label' => __( 'Navigation & CTA', 'huurbaken' ) )
		);

		$this->add_control(
			'nav_menu',
			array(
				'label'   => __( 'Navigation Menu', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '',
				'options' => $this->get_menu_choices(),
			)
		);

		$this->add_control(
			'show_lang_switch',
			array(
				'label'        => __( 'Show NL / EN Language Pill', 'huurbaken' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'cta_text',
			array(
				'label'   => __( 'CTA Button Text', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Sell Your Property', 'huurbaken' ),
			)
		);

		$this->add_control(
			'cta_link',
			array(
				'label'   => __( 'CTA Button Link', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array( 'url' => '#hb-assessment' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render header logo according to selected Logo Type.
	 *
	 * @param array $s Widget settings.
	 */
	private function render_logo( $s ) {
		$source = ! empty( $s['logo_source'] ) ? $s['logo_source'] : 'auto';
		$alt    = ! empty( $s['brand_name'] ) ? $s['brand_name'] : get_bloginfo( 'name' );

		// 1. Custom uploaded SVG/PNG inside Elementor widget.
		if ( 'custom' === $source && ! empty( $s['custom_logo_image']['url'] ) ) {
			echo '<a class="hb-brand-link hb-header-custom-logo" href="' . esc_url( home_url( '/' ) ) . '" aria-label="' . esc_attr( $alt ) . '">';
			echo huurbaken_render_logo_media( $s['custom_logo_image']['url'], $alt, 'hb-custom-logo-img' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '</a>';
			return;
		}

		// 2. Bundled Huurbaken SVG logo file.
		if ( 'svg_file' === $source ) {
			echo '<a class="hb-brand-link hb-header-custom-logo" href="' . esc_url( home_url( '/' ) ) . '" aria-label="' . esc_attr( $alt ) . '">';
			echo huurbaken_render_logo_media( HUURBAKEN_URI . '/assets/images/huurbaken-logo.svg', $alt, 'hb-custom-logo-img' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '</a>';
			return;
		}

		// 3. Auto: Use WordPress Customizer Site Identity Logo if uploaded (inline if SVG!), else bespoke SVG lockup.
		if ( 'auto' === $source && has_custom_logo() ) {
			$logo_id  = (int) get_theme_mod( 'custom_logo' );
			$logo_url = $logo_id ? wp_get_attachment_url( $logo_id ) : '';
			if ( $logo_url ) {
				echo '<a class="hb-brand-link hb-header-custom-logo" href="' . esc_url( home_url( '/' ) ) . '" aria-label="' . esc_attr( $alt ) . '">';
				echo huurbaken_render_logo_media( $logo_url, $alt, 'hb-custom-logo-img' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo '</a>';
				return;
			}
			echo '<div class="hb-header-custom-logo">';
			the_custom_logo();
			echo '</div>';
			return;
		}

		// 4. Default architectural SVG emblem + editable serif wordmark.
		echo '<a class="hb-brand-link" href="' . esc_url( home_url( '/' ) ) . '" aria-label="' . esc_attr( $alt ) . '">';
		echo huurbaken_get_brand_markup( 'dark', $s['brand_name'] ?: 'Huurbaken', $s['brand_sub'] ?: '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '</a>';
	}

	protected function render() {
		$s       = $this->get_settings_for_display();
		$cta_url = ! empty( $s['cta_link']['url'] ) ? $s['cta_link']['url'] : home_url( '/#hb-assessment' );
		if ( '#hb-assessment' === $cta_url && ! is_front_page() ) {
			$cta_url = home_url( '/#hb-assessment' );
		}
		?>
		<header class="hb-site-header" id="hb-site-header" role="banner">
			<div class="hb-container hb-header-inner">
				<div class="hb-brand">
					<?php $this->render_logo( $s ); ?>
				</div>

				<nav class="hb-primary-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'huurbaken' ); ?>">
					<?php
					if ( ! empty( $s['nav_menu'] ) ) {
						wp_nav_menu(
							array(
								'menu'       => $s['nav_menu'],
								'menu_class' => 'hb-nav-list',
								'container'  => false,
								'depth'      => 2,
							)
						);
					} elseif ( has_nav_menu( 'primary' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'primary',
								'menu_class'     => 'hb-nav-list',
								'container'      => false,
								'depth'          => 2,
							)
						);
					} else {
						?>
						<ul class="hb-nav-list">
							<li><a href="<?php echo esc_url( home_url( '/#hb-what-we-buy' ) ); ?>"><?php esc_html_e( 'What We Buy', 'huurbaken' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/#hb-how-it-works' ) ); ?>"><?php esc_html_e( 'How It Works', 'huurbaken' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/#hb-why-us' ) ); ?>"><?php esc_html_e( 'Why Us', 'huurbaken' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/#hb-properties' ) ); ?>"><?php esc_html_e( 'Our Properties', 'huurbaken' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/#hb-faq' ) ); ?>"><?php esc_html_e( 'FAQ', 'huurbaken' ); ?></a></li>
						</ul>
						<?php
					}
					?>
				</nav>

				<div class="hb-header-actions">
					<?php if ( 'yes' === $s['show_lang_switch'] ) : ?>
						<div class="hb-lang-switch" aria-label="<?php esc_attr_e( 'Language Switcher', 'huurbaken' ); ?>">
							<a href="<?php echo esc_url( add_query_arg( 'lang', 'nl', home_url( '/' ) ) ); ?>" class="hb-lang-btn">NL</a>
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hb-lang-btn is-active" aria-current="true">EN</a>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $s['cta_text'] ) ) : ?>
						<a class="hb-btn hb-btn-primary hb-btn-sm" href="<?php echo esc_url( $cta_url ); ?>">
							<?php echo esc_html( $s['cta_text'] ); ?>
							<span aria-hidden="true">→</span>
						</a>
					<?php endif; ?>

					<button class="hb-menu-toggle" id="hb-menu-toggle" type="button" aria-expanded="false" aria-controls="hb-mobile-drawer" aria-label="<?php esc_attr_e( 'Toggle menu', 'huurbaken' ); ?>">
						<span></span><span></span><span></span>
					</button>
				</div>
			</div>

			<div class="hb-mobile-drawer" id="hb-mobile-drawer" hidden>
				<div class="hb-container">
					<?php
					if ( has_nav_menu( 'primary' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'primary',
								'menu_class'     => 'hb-mobile-nav-list',
								'container'      => false,
							)
						);
					} else {
						?>
						<ul class="hb-mobile-nav-list">
							<li><a href="<?php echo esc_url( home_url( '/#hb-what-we-buy' ) ); ?>"><?php esc_html_e( 'What We Buy', 'huurbaken' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/#hb-how-it-works' ) ); ?>"><?php esc_html_e( 'How It Works', 'huurbaken' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/#hb-why-us' ) ); ?>"><?php esc_html_e( 'Why Us', 'huurbaken' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/#hb-properties' ) ); ?>"><?php esc_html_e( 'Our Properties', 'huurbaken' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/#hb-faq' ) ); ?>"><?php esc_html_e( 'FAQ', 'huurbaken' ); ?></a></li>
						</ul>
						<?php
					}
					?>
					<?php if ( 'yes' === $s['show_lang_switch'] ) : ?>
						<div class="hb-mobile-lang-row">
							<div class="hb-lang-switch hb-lang-switch-mobile" aria-label="<?php esc_attr_e( 'Language Switcher', 'huurbaken' ); ?>">
								<a href="<?php echo esc_url( add_query_arg( 'lang', 'nl', home_url( '/' ) ) ); ?>" class="hb-lang-btn">NL</a>
								<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hb-lang-btn is-active" aria-current="true">EN</a>
							</div>
						</div>
					<?php endif; ?>
					<a class="hb-btn hb-btn-primary hb-btn-full" href="<?php echo esc_url( $cta_url ); ?>">
						<?php echo esc_html( $s['cta_text'] ?: __( 'Sell Your Property', 'huurbaken' ) ); ?> →
					</a>
				</div>
			</div>
		</header>
		<?php
	}
}
