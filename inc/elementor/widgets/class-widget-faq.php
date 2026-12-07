<?php
/**
 * Elementor Widget: Common Questions FAQ Accordion (Exact Screenshot Match)
 *
 * @package Huurbaken
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Huurbaken_FAQ_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'hb_faq';
	}

	public function get_title() {
		return __( 'Huurbaken FAQ Accordion', 'huurbaken' );
	}

	public function get_icon() {
		return 'eicon-accordion';
	}

	public function get_categories() {
		return array( 'huurbaken' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_header',
			array( 'label' => __( 'FAQ Header', 'huurbaken' ) )
		);

		$this->add_control(
			'section_id',
			array(
				'label'   => __( 'Anchor ID', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'hb-faq',
			)
		);

		$this->add_control(
			'eyebrow',
			array(
				'label'   => __( 'Eyebrow', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'COMMON QUESTIONS',
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'   => __( 'Heading', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => 'Common questions from property owners.',
			)
		);

		$this->add_control(
			'subtitle',
			array(
				'label'   => __( 'Subtitle', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Clear answers before we speak.',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_items',
			array( 'label' => __( 'Questions & Answers', 'huurbaken' ) )
		);

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'question',
			array(
				'label'   => __( 'Question', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Do I have to inform my tenants before selling?',
			)
		);
		$repeater->add_control(
			'answer',
			array(
				'label'   => __( 'Answer', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 4,
				'default' => 'No. Under German tenancy law (Kauf bricht nicht Miete), existing leases continue automatically after a sale. We keep the process completely discreet until ownership is transferred.',
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => __( 'FAQ Items', 'huurbaken' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ question }}}',
				'default'     => array(
					array(
						'question' => 'Do I have to inform my tenants before selling?',
						'answer'   => 'No. Under German law (Kauf bricht nicht Miete), existing rental contracts remain completely untouched. We handle valuation and due diligence discreetly without contacting or unsettling your tenants.',
					),
					array(
						'question' => 'My building needs maintenance or has older leases — will you still buy?',
						'answer'   => 'Yes. We buy rented properties strictly as-is. Whether your building has deferred maintenance, long-standing leases, or partial vacancies, we evaluate it directly without asking you to renovate first.',
					),
					array(
						'question' => 'Are you a real estate broker or a direct investor?',
						'answer'   => 'We are a direct residential buyer purchasing with our own capital — not a broker or agency. You pay 0% commission and deal directly with the decision-makers from first call to German notary.',
					),
					array(
						'question' => 'What happens after I submit the form?',
						'answer'   => 'Within 48 hours, an acquisition partner reaches out personally (in English, Dutch, or German) to discuss your property and provide a transparent, non-binding initial offer.',
					),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s         = $this->get_settings_for_display();
		$anchor_id = ! empty( $s['section_id'] ) ? sanitize_html_class( $s['section_id'] ) : 'hb-faq';
		?>
		<section class="hb-section hb-section-white hb-faq-section" id="<?php echo esc_attr( $anchor_id ); ?>">
			<div class="hb-container hb-faq-layout">
				<div class="hb-faq-intro">
					<?php if ( ! empty( $s['eyebrow'] ) ) : ?>
						<span class="hb-eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></span>
					<?php endif; ?>
					<?php if ( ! empty( $s['heading'] ) ) : ?>
						<h2 class="hb-section-title"><?php echo esc_html( $s['heading'] ); ?></h2>
					<?php endif; ?>
					<?php if ( ! empty( $s['subtitle'] ) ) : ?>
						<p class="hb-section-body"><?php echo esc_html( $s['subtitle'] ); ?></p>
					<?php endif; ?>
				</div>

				<div class="hb-faq-list" data-hb-faq>
					<?php foreach ( $s['items'] as $idx => $item ) : ?>
						<?php $is_open = ( 0 === $idx ); ?>
						<div class="hb-faq-item <?php echo $is_open ? 'is-open' : ''; ?>">
							<button
								type="button"
								class="hb-faq-trigger"
								aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>"
							>
								<span><?php echo esc_html( $item['question'] ); ?></span>
								<span class="hb-faq-icon" aria-hidden="true"><?php echo $is_open ? '−' : '+'; ?></span>
							</button>
							<div class="hb-faq-panel" <?php echo $is_open ? '' : 'hidden'; ?>>
								<p><?php echo esc_html( $item['answer'] ); ?></p>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
