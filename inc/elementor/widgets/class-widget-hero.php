<?php
/**
 * Elementor Widget: Huurbaken Warm Cream Split Hero (Exact Screenshot Match)
 *
 * @package Huurbaken
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Huurbaken_Hero_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'hb_hero';
	}

	public function get_title() {
		return __( 'Huurbaken Hero', 'huurbaken' );
	}

	public function get_icon() {
		return 'eicon-banner';
	}

	public function get_categories() {
		return array( 'huurbaken' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_hero',
			array( 'label' => __( 'Hero Content', 'huurbaken' ) )
		);

		$this->add_control(
			'eyebrow',
			array(
				'label'   => __( 'Eyebrow', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'DIRECT BUYER IN GERMANY · NOT A REAL ESTATE BROKER',
			)
		);

		$this->add_control(
			'headline',
			array(
				'label'   => __( 'Headline', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => "Sell Your Rented\nProperty. Without the\nHassle.",
			)
		);

		$this->add_control(
			'description',
			array(
				'label'   => __( 'Description', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 4,
				'default' => 'We buy rented apartments, houses, and residential buildings directly from private owners across Germany. No brokers, no endless viewings, no tenant disruption — just a calm, clear sale.',
			)
		);

		$this->add_control(
			'primary_btn_text',
			array(
				'label'   => __( 'Primary Button Text', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Sell Your Property',
			)
		);

		$this->add_control(
			'primary_btn_link',
			array(
				'label'   => __( 'Primary Button Link', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array( 'url' => '#hb-assessment' ),
			)
		);

		$this->add_control(
			'secondary_btn_text',
			array(
				'label'   => __( 'Secondary Button Text', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'How It Works',
			)
		);

		$this->add_control(
			'secondary_btn_link',
			array(
				'label'   => __( 'Secondary Button Link', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array( 'url' => '#hb-how-it-works' ),
			)
		);

		$this->add_control(
			'hero_image',
			array(
				'label' => __( 'Building Photo', 'huurbaken' ),
				'type'  => \Elementor\Controls_Manager::MEDIA,
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_quote_overlay',
			array( 'label' => __( 'Photo Quote Card', 'huurbaken' ) )
		);

		$this->add_control(
			'quote_kicker_left',
			array(
				'label'   => __( 'Overlay Left Kicker', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'DIRECT ACQUISITION',
			)
		);

		$this->add_control(
			'quote_kicker_right',
			array(
				'label'   => __( 'Overlay Right Kicker', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'BERLIN · NRW · NATIONWIDE',
			)
		);

		$this->add_control(
			'quote_text',
			array(
				'label'   => __( 'Quote Text', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => '“When selling a rented home or apartment block, traditional buyers walk away. Because we buy long-term, we don’t.”',
			)
		);

		$this->add_control(
			'quote_footer_note',
			array(
				'label'   => __( 'Overlay Bottom Note', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Existing tenants stay protected under German law.',
			)
		);

		$this->add_control(
			'quote_link_text',
			array(
				'label'   => __( 'Overlay Link Text', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Read More →',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_trust',
			array( 'label' => __( '3 Trust Columns', 'huurbaken' ) )
		);

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'title',
			array(
				'label'   => __( 'Title', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Direct Buyer',
			)
		);
		$repeater->add_control(
			'desc',
			array(
				'label'   => __( 'Description', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => 'We buy directly with our own funds — no brokers.',
			)
		);

		$this->add_control(
			'trust_items',
			array(
				'label'       => __( 'Trust Points', 'huurbaken' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => array(
					array(
						'title' => 'Direct Buyer',
						'desc'  => 'We buy directly with our own funds — no brokers.',
					),
					array(
						'title' => '0% Commission',
						'desc'  => 'No brokerage fees or hidden costs for sellers.',
					),
					array(
						'title' => 'Tenants Stay',
						'desc'  => 'Existing leases remain untouched under German law.',
					),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s       = $this->get_settings_for_display();
		$primary = ! empty( $s['primary_btn_link']['url'] ) ? $s['primary_btn_link']['url'] : '#hb-assessment';
		$second  = ! empty( $s['secondary_btn_link']['url'] ) ? $s['secondary_btn_link']['url'] : '#hb-how-it-works';
		$img_url = ! empty( $s['hero_image']['url'] ) ? $s['hero_image']['url'] : HUURBAKEN_URI . '/assets/images/properties/huurbaken-hero.jpg';
		?>
		<section class="hb-hero">
			<div class="hb-container hb-hero-grid">
				<div class="hb-hero-copy">
					<?php if ( ! empty( $s['eyebrow'] ) ) : ?>
						<div class="hb-eyebrow-dash">
							<span class="hb-dash-line" aria-hidden="true"></span>
							<span><?php echo esc_html( $s['eyebrow'] ); ?></span>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $s['headline'] ) ) : ?>
						<h1 class="hb-hero-title"><?php echo nl2br( esc_html( $s['headline'] ) ); ?></h1>
					<?php endif; ?>

					<?php if ( ! empty( $s['description'] ) ) : ?>
						<p class="hb-hero-desc"><?php echo esc_html( $s['description'] ); ?></p>
					<?php endif; ?>

					<div class="hb-hero-actions">
						<?php if ( ! empty( $s['primary_btn_text'] ) ) : ?>
							<a class="hb-btn hb-btn-primary" href="<?php echo esc_url( $primary ); ?>">
								<?php echo esc_html( $s['primary_btn_text'] ); ?> <span aria-hidden="true">→</span>
							</a>
						<?php endif; ?>
						<?php if ( ! empty( $s['secondary_btn_text'] ) ) : ?>
							<a class="hb-btn hb-btn-white" href="<?php echo esc_url( $second ); ?>">
								<?php echo esc_html( $s['secondary_btn_text'] ); ?>
							</a>
						<?php endif; ?>
					</div>

					<?php if ( ! empty( $s['trust_items'] ) ) : ?>
						<div class="hb-hero-trust">
							<?php foreach ( $s['trust_items'] as $item ) : ?>
								<div class="hb-trust-col">
									<strong><?php echo esc_html( $item['title'] ); ?></strong>
									<p><?php echo esc_html( $item['desc'] ); ?></p>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>

				<div class="hb-hero-visual">
					<div class="hb-hero-photo-wrap">
						<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( wp_strip_all_tags( $s['headline'] ) ); ?>" loading="eager" />
						<div class="hb-hero-quote-card">
							<div class="hb-quote-top">
								<span><?php echo esc_html( $s['quote_kicker_left'] ); ?></span>
								<span><?php echo esc_html( $s['quote_kicker_right'] ); ?></span>
							</div>
							<blockquote class="hb-quote-body"><?php echo esc_html( $s['quote_text'] ); ?></blockquote>
							<div class="hb-quote-bottom">
								<span><?php echo esc_html( $s['quote_footer_note'] ); ?></span>
								<a href="#hb-why-us"><?php echo esc_html( $s['quote_link_text'] ); ?></a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}
