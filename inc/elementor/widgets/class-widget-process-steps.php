<?php
/**
 * Elementor Widget: How It Works — Dark Forest 4-Step Strip (Exact Screenshot Match)
 *
 * @package Huurbaken
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Huurbaken_Process_Steps_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'hb_process_steps';
	}

	public function get_title() {
		return __( 'Huurbaken How It Works (Dark)', 'huurbaken' );
	}

	public function get_icon() {
		return 'eicon-number-field';
	}

	public function get_categories() {
		return array( 'huurbaken' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_header',
			array( 'label' => __( 'Section Header', 'huurbaken' ) )
		);

		$this->add_control(
			'section_id',
			array(
				'label'   => __( 'Anchor ID', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'hb-how-it-works',
			)
		);

		$this->add_control(
			'eyebrow',
			array(
				'label'   => __( 'Eyebrow', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'HOW IT WORKS',
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'   => __( 'Heading', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'From your inquiry to German notary — calmly and directly.',
			)
		);

		$this->add_control(
			'right_note',
			array(
				'label'   => __( 'Right Subtle Note', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Average time to initial offer: 48 hours',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_steps',
			array( 'label' => __( '4 Process Steps', 'huurbaken' ) )
		);

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'step_number',
			array(
				'label'   => __( 'Step Number', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '01',
			)
		);
		$repeater->add_control(
			'step_title',
			array(
				'label'   => __( 'Title', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Leave Your Details',
			)
		);
		$repeater->add_control(
			'step_desc',
			array(
				'label'   => __( 'Description', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => 'Complete the short form below with your city, property type, and contact details.',
			)
		);

		$this->add_control(
			'steps',
			array(
				'label'       => __( 'Steps', 'huurbaken' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ step_number }}} — {{{ step_title }}}',
				'default'     => array(
					array(
						'step_number' => '01',
						'step_title'  => 'Leave Your Details',
						'step_desc'   => 'Complete the short confidential form with your city, property type, and contact info.',
					),
					array(
						'step_number' => '02',
						'step_title'  => 'Personal Contact (48h)',
						'step_desc'   => 'An acquisition partner contacts you personally in English or Dutch with a transparent initial offer.',
					),
					array(
						'step_number' => '03',
						'step_title'  => 'One Discreet Visit',
						'step_desc'   => 'A single calm walkthrough or document review — zero disturbance to your existing tenants.',
					),
					array(
						'step_number' => '04',
						'step_title'  => 'Notary & Payout',
						'step_desc'   => 'Clean notarized signing before a German Notar with verified capital and direct bank transfer.',
					),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s         = $this->get_settings_for_display();
		$anchor_id = ! empty( $s['section_id'] ) ? sanitize_html_class( $s['section_id'] ) : 'hb-how-it-works';
		?>
		<section class="hb-section hb-section-dark hb-process-section" id="<?php echo esc_attr( $anchor_id ); ?>">
			<div class="hb-container">
				<div class="hb-process-head">
					<div>
						<?php if ( ! empty( $s['eyebrow'] ) ) : ?>
							<span class="hb-eyebrow hb-eyebrow-gold"><?php echo esc_html( $s['eyebrow'] ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $s['heading'] ) ) : ?>
							<h2 class="hb-section-title hb-text-white"><?php echo esc_html( $s['heading'] ); ?></h2>
						<?php endif; ?>
					</div>
					<?php if ( ! empty( $s['right_note'] ) ) : ?>
						<span class="hb-process-note"><?php echo esc_html( $s['right_note'] ); ?></span>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $s['steps'] ) ) : ?>
					<div class="hb-steps-grid">
						<?php foreach ( $s['steps'] as $step ) : ?>
							<div class="hb-step-item">
								<span class="hb-step-circle"><?php echo esc_html( $step['step_number'] ); ?></span>
								<h3><?php echo esc_html( $step['step_title'] ); ?></h3>
								<p><?php echo esc_html( $step['step_desc'] ); ?></p>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
