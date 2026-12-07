<?php
/**
 * Elementor Widget: A Selection of Our Properties (Normal Image Gallery + Lightbox Popup)
 *
 * Clean uniform multi-column image gallery where every image opens in a full-screen popup lightbox.
 *
 * @package Huurbaken
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Huurbaken_Properties_Grid_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'hb_properties_grid';
	}

	public function get_title() {
		return __( 'Huurbaken Image Gallery', 'huurbaken' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public function get_categories() {
		return array( 'huurbaken' );
	}

	/**
	 * Default 6 architectural gallery images when no custom gallery is selected yet.
	 *
	 * @return array
	 */
	private function get_default_gallery_images() {
		$hero    = HUURBAKEN_URI . '/assets/images/properties/huurbaken-hero.jpg';
		$hamburg = HUURBAKEN_URI . '/assets/images/properties/huurbaken-hamburg.jpg';
		$facade  = HUURBAKEN_URI . '/assets/images/properties/huurbaken-facade.jpg';

		return array(
			array(
				'url' => $hero,
				'alt' => 'Residential Altbau Architecture',
			),
			array(
				'url' => $hamburg,
				'alt' => 'Hamburg Red-Brick Residential Building',
			),
			array(
				'url' => $facade,
				'alt' => 'Modern Residential Apartment Facade',
			),
			array(
				'url' => $facade,
				'alt' => 'German Multi-Family Residential Exterior',
			),
			array(
				'url' => $hero,
				'alt' => 'Classic German Residential Architecture',
			),
			array(
				'url' => $hamburg,
				'alt' => 'Tenanted Brick Apartment Block',
			),
		);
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
				'default' => 'hb-properties',
			)
		);

		$this->add_control(
			'eyebrow',
			array(
				'label'   => __( 'Eyebrow', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'RECENT ACQUISITIONS',
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'   => __( 'Heading', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'A selection of our properties.',
			)
		);

		$this->add_control(
			'subtitle',
			array(
				'label'   => __( 'Subtitle', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => 'Examples of rented apartments, houses, and multi-family residential buildings we have acquired directly across Germany.',
			)
		);

		$this->add_control(
			'cta_btn_text',
			array(
				'label'   => __( 'Right CTA Button Text', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Sell Your Property',
			)
		);

		$this->add_control(
			'cta_btn_url',
			array(
				'label'   => __( 'Right CTA Button Link', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array( 'url' => '#hb-assessment' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_gallery',
			array( 'label' => __( 'Image Gallery (Popup Lightbox)', 'huurbaken' ) )
		);

		$this->add_control(
			'gallery_images',
			array(
				'label'       => __( 'Select Gallery Images', 'huurbaken' ),
				'type'        => \Elementor\Controls_Manager::GALLERY,
				'default'     => array(),
				'description' => __( 'Select or upload gallery images. Leave empty to display the default architectural gallery. Every image opens in a popup lightbox on click.', 'huurbaken' ),
			)
		);

		$this->add_control(
			'columns',
			array(
				'label'   => __( 'Desktop Columns', 'huurbaken' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '3',
				'options' => array(
					'2' => '2 Columns',
					'3' => '3 Columns',
					'4' => '4 Columns',
				),
			)
		);

		$this->add_control(
			'aspect_ratio',
			array(
				'label'     => __( 'Image Aspect Ratio', 'huurbaken' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '4 / 3',
				'options'   => array(
					'4 / 3'   => '4:3 Classic',
					'16 / 10' => '16:10 Landscape',
					'3 / 2'   => '3:2 Editorial',
					'1 / 1'   => '1:1 Square',
				),
				'selectors' => array(
					'{{WRAPPER}} .hb-gallery-item' => 'aspect-ratio: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s         = $this->get_settings_for_display();
		$anchor_id = ! empty( $s['section_id'] ) ? sanitize_html_class( $s['section_id'] ) : 'hb-properties';
		$cta_text  = isset( $s['cta_btn_text'] ) && '' !== $s['cta_btn_text'] ? $s['cta_btn_text'] : 'Sell Your Property';
		$cta_url   = ! empty( $s['cta_btn_url']['url'] ) ? $s['cta_btn_url']['url'] : '#hb-assessment';

		$photos = array();
		if ( ! empty( $s['gallery_images'] ) && is_array( $s['gallery_images'] ) ) {
			foreach ( $s['gallery_images'] as $img ) {
				$full_url = ! empty( $img['url'] ) ? $img['url'] : '';
				$alt      = '';
				if ( ! empty( $img['id'] ) ) {
					$full_src = wp_get_attachment_image_url( (int) $img['id'], 'full' );
					if ( $full_src ) {
						$full_url = $full_src;
					}
					$alt = (string) get_post_meta( (int) $img['id'], '_wp_attachment_image_alt', true );
				}
				if ( $full_url ) {
					$photos[] = array(
						'url' => $full_url,
						'alt' => $alt ? $alt : 'Huurbaken Residential Property',
					);
				}
			}
		}

		if ( empty( $photos ) ) {
			$photos = $this->get_default_gallery_images();
		}
		$cols = ! empty( $s['columns'] ) ? max( 2, min( 4, absint( $s['columns'] ) ) ) : 3;
		?>
		<section class="hb-section hb-section-white hb-properties-section" id="<?php echo esc_attr( $anchor_id ); ?>">
			<div class="hb-container">
				<div class="hb-properties-head">
					<div>
						<?php if ( ! empty( $s['eyebrow'] ) ) : ?>
							<span class="hb-eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $s['heading'] ) ) : ?>
							<h2 class="hb-section-title"><?php echo esc_html( $s['heading'] ); ?></h2>
						<?php endif; ?>
						<?php if ( ! empty( $s['subtitle'] ) ) : ?>
							<p class="hb-properties-sub"><?php echo esc_html( $s['subtitle'] ); ?></p>
						<?php endif; ?>
					</div>

					<?php if ( ! empty( $cta_text ) ) : ?>
						<a class="hb-btn hb-btn-primary hb-btn-sm" href="<?php echo esc_url( $cta_url ); ?>">
							<?php echo esc_html( $cta_text ); ?> <span aria-hidden="true">&rarr;</span>
						</a>
					<?php endif; ?>
				</div>

				<div class="hb-image-gallery hb-gallery-cols-<?php echo esc_attr( (string) $cols ); ?>" data-hb-gallery>
					<?php foreach ( $photos as $idx => $photo ) : ?>
						<a
							class="hb-gallery-item"
							href="<?php echo esc_url( $photo['url'] ); ?>"
							data-elementor-open-lightbox="no"
							data-hb-lightbox-item
							data-hb-index="<?php echo esc_attr( (string) $idx ); ?>"
							aria-label="<?php echo esc_attr( sprintf( 'Open gallery image %d', $idx + 1 ) ); ?>"
						>
							<img src="<?php echo esc_url( $photo['url'] ); ?>" alt="<?php echo esc_attr( $photo['alt'] ); ?>" loading="lazy" />
							<span class="hb-gallery-zoom" aria-hidden="true">
								<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
									<polyline points="15 3 21 3 21 9"></polyline>
									<polyline points="9 21 3 21 3 15"></polyline>
									<line x1="21" y1="3" x2="14" y2="10"></line>
									<line x1="3" y1="21" x2="10" y2="14"></line>
								</svg>
							</span>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
