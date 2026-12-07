<?php
/**
 * Elementor Widget: Confidential Assessment Section (Powered by MetForm)
 *
 * Exact screenshot layout: Warm Cream section, left heading + white Direct Acquisition Desk
 * contact box, right elevated crisp white card rendering the MetForm Elementor form.
 *
 * @package Huurbaken
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Huurbaken_Form_Section_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'hb_form_section';
	}

	public function get_title() {
		return __( 'Huurbaken Valuation Form (MetForm)', 'huurbaken' );
	}

	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	public function get_categories() {
		return array( 'huurbaken' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_form',
			array( 'label' => __( 'MetForm Selection & Copy', 'huurbaken' ) )
		);

		$this->add_control(
			'section_id',
			array(
				'label'   => __( 'Anchor ID', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'hb-assessment',
			)
		);

		$this->add_control(
			'metform_id',
			array(
				'label'       => __( 'Select MetForm Form', 'huurbaken' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'options'     => huurbaken_get_metform_choices(),
				'default'     => (string) get_option( 'huurbaken_assessment_form_id', '' ),
				'description' => __( 'Forms are built with the free MetForm Elementor Form plugin (Dashboard → MetForm → Forms).', 'huurbaken' ),
			)
		);

		$this->add_control(
			'eyebrow',
			array(
				'label'   => __( 'Eyebrow', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'CONFIDENTIAL ASSESSMENT',
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'   => __( 'Heading', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => 'Leave your details. We will contact you discreetly within 48 hours.',
			)
		);

		$this->add_control(
			'description',
			array(
				'label'   => __( 'Description', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => 'No obligation, zero brokerage fees, and complete discretion for you and your tenants.',
			)
		);

		$this->add_control(
			'desk_title',
			array(
				'label'   => __( 'Contact Card Eyebrow', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'DIRECT ACQUISITION DESK',
			)
		);

		$this->add_control(
			'desk_phone',
			array(
				'label'   => __( 'Phone / WhatsApp', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '+49 30 5683 7890',
			)
		);

		$this->add_control(
			'desk_email',
			array(
				'label'   => __( 'Email', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'info@huurbaken.com',
			)
		);

		$this->add_control(
			'desk_languages',
			array(
				'label'   => __( 'Languages', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'English · Nederlands · Deutsch',
			)
		);

		$this->add_control(
			'privacy_note',
			array(
				'label'   => __( 'Privacy Footnote', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => 'Your details are treated with strict confidentiality and are never shared with brokers or third parties.',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s         = $this->get_settings_for_display();
		$anchor_id = ! empty( $s['section_id'] ) ? sanitize_html_class( $s['section_id'] ) : 'hb-assessment';
		$form_id   = ! empty( $s['metform_id'] ) ? absint( $s['metform_id'] ) : absint( get_option( 'huurbaken_assessment_form_id', 0 ) );
		?>
		<section class="hb-section hb-section-cream hb-form-section" id="<?php echo esc_attr( $anchor_id ); ?>">
			<div class="hb-container hb-form-layout">
				<div class="hb-form-intro">
					<?php if ( ! empty( $s['eyebrow'] ) ) : ?>
						<span class="hb-eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></span>
					<?php endif; ?>

					<?php if ( ! empty( $s['heading'] ) ) : ?>
						<h2 class="hb-section-title"><?php echo esc_html( $s['heading'] ); ?></h2>
					<?php endif; ?>

					<?php if ( ! empty( $s['description'] ) ) : ?>
						<p class="hb-section-body"><?php echo esc_html( $s['description'] ); ?></p>
					<?php endif; ?>

					<div class="hb-desk-card">
						<span class="hb-desk-kicker"><?php echo esc_html( $s['desk_title'] ); ?></span>
						<dl class="hb-desk-list">
							<div>
								<dt><?php esc_html_e( 'Phone / WhatsApp', 'huurbaken' ); ?></dt>
								<dd><?php echo esc_html( $s['desk_phone'] ); ?></dd>
							</div>
							<div>
								<dt><?php esc_html_e( 'Email', 'huurbaken' ); ?></dt>
								<dd><?php echo esc_html( $s['desk_email'] ); ?></dd>
							</div>
							<div>
								<dt><?php esc_html_e( 'Languages', 'huurbaken' ); ?></dt>
								<dd><?php echo esc_html( $s['desk_languages'] ); ?></dd>
							</div>
						</dl>
					</div>

					<?php if ( ! empty( $s['privacy_note'] ) ) : ?>
						<p class="hb-privacy-footnote"><?php echo esc_html( $s['privacy_note'] ); ?></p>
					<?php endif; ?>
				</div>

				<div class="hb-form-card">
					<?php echo huurbaken_render_metform( $form_id, __( 'Valuation Assessment', 'huurbaken' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			</div>
		</section>
		<?php
	}
}
