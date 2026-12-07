<?php
/**
 * Elementor Widget: What We Buy ("From one rented flat to an entire residential building.")
 *
 * Exact screenshot layout: Warm Cream section, left tall facade photo with overlay,
 * right 2x2 crisp white category cards that pre-select property type in the MetForm form.
 *
 * @package Huurbaken
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Huurbaken_What_We_Buy_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'hb_what_we_buy';
	}

	public function get_title() {
		return __( 'Huurbaken What We Buy', 'huurbaken' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public function get_categories() {
		return array( 'huurbaken' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_header',
			array( 'label' => __( 'Section Header & Photo', 'huurbaken' ) )
		);

		$this->add_control(
			'section_id',
			array(
				'label'   => __( 'Anchor ID', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'hb-what-we-buy',
			)
		);

		$this->add_control(
			'eyebrow',
			array(
				'label'   => __( 'Eyebrow', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'WHAT WE BUY',
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'   => __( 'Heading', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => 'From one rented flat to an entire residential building.',
			)
		);

		$this->add_control(
			'subtitle',
			array(
				'label'   => __( 'Right Subtitle', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => 'Whether you own a single tenanted apartment, a multi-family block, or an inherited estate anywhere in Germany — we evaluate every asset directly.',
			)
		);

		$this->add_control(
			'side_image',
			array(
				'label' => __( 'Left Architectural Photo', 'huurbaken' ),
				'type'  => \Elementor\Controls_Manager::MEDIA,
			)
		);

		$this->add_control(
			'overlay_title',
			array(
				'label'   => __( 'Photo Overlay Title', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Tenants stay. We buy as-is.',
			)
		);

		$this->add_control(
			'overlay_sub',
			array(
				'label'   => __( 'Photo Overlay Subtitle', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'No renovation · No vacancy needed · German notary transfer',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_cards',
			array( 'label' => __( '2×2 Property Category Cards', 'huurbaken' ) )
		);

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'num',
			array(
				'label'   => __( 'Number', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '01',
			)
		);
		$repeater->add_control(
			'title',
			array(
				'label'   => __( 'Title', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Rented Houses',
			)
		);
		$repeater->add_control(
			'desc',
			array(
				'label'   => __( 'Description', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => 'Single-family or semi-detached rented homes anywhere in Germany.',
			)
		);
		$repeater->add_control(
			'cta_label',
			array(
				'label'   => __( 'Link Label', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Sell a rented house →',
			)
		);
		$repeater->add_control(
			'form_value',
			array(
				'label'   => __( 'MetForm Property Type Value', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Rented House',
			)
		);

		$this->add_control(
			'cards',
			array(
				'label'       => __( 'Category Cards', 'huurbaken' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ num }}} — {{{ title }}}',
				'default'     => array(
					array(
						'num'        => '01',
						'title'      => 'Rented Houses',
						'desc'       => 'Single-family and semi-detached rented homes (Einfamilienhäuser) with long-term tenants.',
						'cta_label'  => 'Sell a rented house →',
						'form_value' => 'Rented House',
					),
					array(
						'num'        => '02',
						'title'      => 'Rented Apartments / Flats',
						'desc'       => 'Individual tenanted condominiums (Eigentumswohnungen) or small apartment packages across Germany.',
						'cta_label'  => 'Sell a rented flat →',
						'form_value' => 'Rented Flat',
					),
					array(
						'num'        => '03',
						'title'      => 'Apartment Buildings (MFH)',
						'desc'       => 'Multi-family residential blocks (Mehrfamilienhäuser) from 3 to 40+ units, including mixed-use corner houses.',
						'cta_label'  => 'Sell an apartment building →',
						'form_value' => 'Apartment Building',
					),
					array(
						'num'        => '04',
						'title'      => 'Multiple Properties & Estates',
						'desc'       => 'Inherited estates, cross-border portfolios, or multiple German holdings transferred in one discreet deal.',
						'cta_label'  => 'Sell a portfolio →',
						'form_value' => 'Multiple Properties',
					),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s         = $this->get_settings_for_display();
		$anchor_id = ! empty( $s['section_id'] ) ? sanitize_html_class( $s['section_id'] ) : 'hb-what-we-buy';
		$img_url   = ! empty( $s['side_image']['url'] ) ? $s['side_image']['url'] : HUURBAKEN_URI . '/assets/images/properties/huurbaken-facade.jpg';
		?>
		<section class="hb-section hb-section-cream hb-what-section" id="<?php echo esc_attr( $anchor_id ); ?>">
			<div class="hb-container">
				<div class="hb-section-head-split">
					<div>
						<?php if ( ! empty( $s['eyebrow'] ) ) : ?>
							<span class="hb-eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $s['heading'] ) ) : ?>
							<h2 class="hb-section-title"><?php echo esc_html( $s['heading'] ); ?></h2>
						<?php endif; ?>
					</div>
					<?php if ( ! empty( $s['subtitle'] ) ) : ?>
						<p class="hb-section-sub-right"><?php echo esc_html( $s['subtitle'] ); ?></p>
					<?php endif; ?>
				</div>

				<div class="hb-what-grid">
					<div class="hb-what-photo">
						<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $s['overlay_title'] ); ?>" loading="lazy" />
						<div class="hb-what-photo-overlay">
							<span class="hb-what-overlay-kicker"><?php esc_html_e( 'GERMAN TENANCY LAW', 'huurbaken' ); ?></span>
							<h3><?php echo esc_html( $s['overlay_title'] ); ?></h3>
							<p><?php echo esc_html( $s['overlay_sub'] ); ?></p>
						</div>
					</div>

					<div class="hb-what-cards">
						<?php foreach ( $s['cards'] as $card ) : ?>
							<div class="hb-what-card">
								<span class="hb-what-num"><?php echo esc_html( $card['num'] ); ?></span>
								<h3><?php echo esc_html( $card['title'] ); ?></h3>
								<p><?php echo esc_html( $card['desc'] ); ?></p>
								<a
									href="#hb-assessment"
									class="hb-what-link"
									data-hb-select-type="<?php echo esc_attr( $card['form_value'] ); ?>"
								>
									<?php echo esc_html( $card['cta_label'] ); ?>
								</a>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}
