<?php
/**
 * Elementor Widget: Why Selling to Huurbaken Is Simpler (Exact Screenshot Comparison)
 *
 * @package Huurbaken
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Huurbaken_Comparison_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'hb_comparison';
	}

	public function get_title() {
		return __( 'Huurbaken Comparison Table', 'huurbaken' );
	}

	public function get_icon() {
		return 'eicon-table';
	}

	public function get_categories() {
		return array( 'huurbaken' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_intro',
			array( 'label' => __( 'Left Intro Column', 'huurbaken' ) )
		);

		$this->add_control(
			'section_id',
			array(
				'label'   => __( 'Anchor ID', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'hb-why-us',
			)
		);

		$this->add_control(
			'eyebrow',
			array(
				'label'   => __( 'Eyebrow', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'DIRECT SALE VS. OPEN MARKET',
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'   => __( 'Heading', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => 'Why selling a tenanted property to Huurbaken is simpler.',
			)
		);

		$this->add_control(
			'description',
			array(
				'label'   => __( 'Description', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 4,
				'default' => 'In Germany, regular homebuyers hesitate to buy rented homes. Broker campaigns drag on for months with repeated viewings, tenant anxiety, and high commission fees. We buy directly as an experienced residential investor.',
			)
		);

		$this->add_control(
			'link_text',
			array(
				'label'   => __( 'Bottom Link Text', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'See our process in detail →',
			)
		);

		$this->add_control(
			'link_url',
			array(
				'label'   => __( 'Bottom Link URL', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array( 'url' => '#hb-how-it-works' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_rows',
			array( 'label' => __( 'Comparison Rows', 'huurbaken' ) )
		);

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'factor',
			array(
				'label'   => __( 'Factor', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Speed & Timing',
			)
		);
		$repeater->add_control(
			'huurbaken_val',
			array(
				'label'   => __( 'Direct to Huurbaken', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => 'Offer in 48h · Close in 4–8 weeks',
			)
		);
		$repeater->add_control(
			'broker_val',
			array(
				'label'   => __( 'Via a Broker', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => 'Typically 6–12 months on market',
			)
		);

		$this->add_control(
			'rows',
			array(
				'label'       => __( 'Rows', 'huurbaken' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ factor }}}',
				'default'     => array(
					array(
						'factor'        => 'Speed & Timing',
						'huurbaken_val' => 'Offer in 48 hours · Close in 4–8 weeks',
						'broker_val'    => 'Typically 6–12 months on open market',
					),
					array(
						'factor'        => 'Broker Commission',
						'huurbaken_val' => '0% commission — we buy with own capital',
						'broker_val'    => '3.57% – 7.14% agency fees',
					),
					array(
						'factor'        => 'Tenant Privacy',
						'huurbaken_val' => 'One discreet visit — no public listings',
						'broker_val'    => 'Public ads & dozens of viewings',
					),
					array(
						'factor'        => 'Maintenance & Leases',
						'huurbaken_val' => 'Bought as-is — no renovations required',
						'broker_val'    => 'Pressure to vacate or refurbish first',
					),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s         = $this->get_settings_for_display();
		$anchor_id = ! empty( $s['section_id'] ) ? sanitize_html_class( $s['section_id'] ) : 'hb-why-us';
		$link_url  = ! empty( $s['link_url']['url'] ) ? $s['link_url']['url'] : '#hb-how-it-works';
		?>
		<section class="hb-section hb-section-white hb-comparison-section" id="<?php echo esc_attr( $anchor_id ); ?>">
			<div class="hb-container hb-comparison-layout">
				<div class="hb-comparison-intro">
					<?php if ( ! empty( $s['eyebrow'] ) ) : ?>
						<span class="hb-eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></span>
					<?php endif; ?>
					<?php if ( ! empty( $s['heading'] ) ) : ?>
						<h2 class="hb-section-title"><?php echo esc_html( $s['heading'] ); ?></h2>
					<?php endif; ?>
					<?php if ( ! empty( $s['description'] ) ) : ?>
						<p class="hb-section-body"><?php echo esc_html( $s['description'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $s['link_text'] ) ) : ?>
						<a class="hb-inline-link" href="<?php echo esc_url( $link_url ); ?>">
							<?php echo esc_html( $s['link_text'] ); ?>
						</a>
					<?php endif; ?>
				</div>

				<div class="hb-comparison-table-wrap">
					<table class="hb-comp-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'What Matters Most', 'huurbaken' ); ?></th>
								<th class="is-featured"><?php esc_html_e( 'Direct to Huurbaken', 'huurbaken' ); ?></th>
								<th><?php esc_html_e( 'Traditional Broker', 'huurbaken' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $s['rows'] as $row ) : ?>
								<tr>
									<td class="hb-comp-factor"><?php echo esc_html( $row['factor'] ); ?></td>
									<td class="is-featured"><?php echo esc_html( $row['huurbaken_val'] ); ?></td>
									<td class="hb-comp-broker"><?php echo esc_html( $row['broker_val'] ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		</section>
		<?php
	}
}
