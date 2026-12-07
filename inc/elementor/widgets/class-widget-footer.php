<?php
/**
 * Elementor Widget: Huurbaken Site Footer (for Separate HFE Footer Template)
 *
 * Supports custom SVG/PNG Footer Logo upload or architectural brand lockup.
 *
 * @package Huurbaken
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Huurbaken_Footer_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'hb_site_footer';
	}

	public function get_title() {
		return __( 'Huurbaken Footer Bar', 'huurbaken' );
	}

	public function get_icon() {
		return 'eicon-footer';
	}

	public function get_categories() {
		return array( 'huurbaken' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_footer',
			array( 'label' => __( 'Footer Logo & Content', 'huurbaken' ) )
		);

		$this->add_control(
			'footer_logo',
			array(
				'label'       => __( 'Footer Logo (Optional SVG / PNG)', 'huurbaken' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'description' => __( 'Upload a light/white SVG or PNG logo for the dark footer, or leave empty to show the brand title below.', 'huurbaken' ),
			)
		);

		$this->add_responsive_control(
			'footer_logo_height',
			array(
				'label'      => __( 'Footer Logo Height (px)', 'huurbaken' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 20,
						'max' => 68,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 34,
				),
				'selectors'  => array(
					'{{WRAPPER}} .hb-footer-logo-img' => 'height: {{SIZE}}{{UNIT}}; width: auto;',
				),
			)
		);

		$this->add_control(
			'brand_title',
			array(
				'label'   => __( 'Brand Title', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Huurbaken — Direct Property Buyer',
			)
		);

		$this->add_control(
			'address_line',
			array(
				'label'   => __( 'Address & Contact Line', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Friedrichstraße 123, 10117 Berlin, Germany · info@huurbaken.com · +49 30 5683 7890',
			)
		);

		$this->add_control(
			'copyright_line',
			array(
				'label'   => __( 'Copyright Line', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '© 2026 Huurbaken GmbH. All rights reserved.',
			)
		);

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'label',
			array(
				'label'   => __( 'Link Label', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Privacy Policy', 'huurbaken' ),
			)
		);
		$repeater->add_control(
			'url',
			array(
				'label'   => __( 'URL', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array( 'url' => '#' ),
			)
		);

		$this->add_control(
			'footer_links',
			array(
				'label'       => __( 'Right-Side Links', 'huurbaken' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ label }}}',
				'default'     => array(
					array( 'label' => 'What We Buy', 'url' => array( 'url' => '/#hb-what-we-buy' ) ),
					array( 'label' => 'Properties', 'url' => array( 'url' => '/#hb-properties' ) ),
					array( 'label' => 'Privacy Policy', 'url' => array( 'url' => '/privacy-policy/' ) ),
					array( 'label' => 'Imprint', 'url' => array( 'url' => '/#hb-assessment' ) ),
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_social',
			array( 'label' => __( 'Social Media Icons', 'huurbaken' ) )
		);

		$this->add_control(
			'show_social',
			array(
				'label'        => __( 'Show Social Icons', 'huurbaken' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$social = new \Elementor\Repeater();
		$social->add_control(
			'network',
			array(
				'label'   => __( 'Network', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'linkedin',
				'options' => array(
					'linkedin'  => 'LinkedIn',
					'xing'      => 'XING',
					'facebook'  => 'Facebook',
					'instagram' => 'Instagram',
					'x'         => 'X (Twitter)',
					'youtube'   => 'YouTube',
					'email'     => 'E-Mail',
				),
			)
		);
		$social->add_control(
			'url',
			array(
				'label'       => __( 'Profile URL', 'huurbaken' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'placeholder' => 'https://',
				'default'     => array( 'url' => '#' ),
			)
		);

		$this->add_control(
			'social_links',
			array(
				'label'       => __( 'Social Profiles', 'huurbaken' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $social->get_controls(),
				'title_field' => '{{{ network }}}',
				'default'     => function_exists( 'huurbaken_default_social_links' ) ? huurbaken_default_social_links() : array(),
				'condition'   => array( 'show_social' => 'yes' ),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<footer class="hb-site-footer" role="contentinfo">
			<div class="hb-container hb-footer-bar">
				<div class="hb-footer-left">
					<?php if ( ! empty( $s['footer_logo']['url'] ) ) : ?>
						<a class="hb-footer-logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
							<?php echo huurbaken_render_logo_media( $s['footer_logo']['url'], $s['brand_title'] ?: 'Huurbaken', 'hb-footer-logo-img' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					<?php elseif ( ! empty( $s['brand_title'] ) ) : ?>
						<span class="hb-footer-title"><?php echo esc_html( $s['brand_title'] ); ?></span>
					<?php endif; ?>

					<?php if ( ! empty( $s['address_line'] ) ) : ?>
						<span class="hb-footer-meta-line"><?php echo esc_html( $s['address_line'] ); ?></span>
					<?php endif; ?>
					<?php if ( ! empty( $s['copyright_line'] ) ) : ?>
						<span class="hb-footer-copy"><?php echo esc_html( $s['copyright_line'] ); ?></span>
					<?php endif; ?>
				</div>

				<div class="hb-footer-right">
					<?php if ( ! empty( $s['footer_links'] ) ) : ?>
						<ul class="hb-footer-inline-links">
							<?php foreach ( $s['footer_links'] as $link ) : ?>
								<?php
								$raw_url = ! empty( $link['url']['url'] ) ? $link['url']['url'] : '#';
								if ( 0 === strpos( $raw_url, '/' ) ) {
									$raw_url = home_url( $raw_url );
								}
								?>
								<li>
									<a href="<?php echo esc_url( $raw_url ); ?>"><?php echo esc_html( $link['label'] ); ?></a>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php
					if ( 'yes' === ( isset( $s['show_social'] ) ? $s['show_social'] : 'yes' ) && function_exists( 'huurbaken_render_social_icons' ) ) {
						$social_items = ! empty( $s['social_links'] ) ? $s['social_links'] : huurbaken_default_social_links();
						echo huurbaken_render_social_icons( $social_items ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</div>
			</div>
		</footer>
		<?php
	}
}