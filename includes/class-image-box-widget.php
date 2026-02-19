<?php
/**
 * Image Box Widget for Elementor
 */

namespace ImageBox\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Image_Box_Widget extends Widget_Base {

	/**
	 * Get widget name.
	 */
	public function get_name() {
		return 'image-box-mosaic-minds';
	}

	/**
	 * Get widget title.
	 */
	public function get_title() {
		return esc_html__( 'Image Box Mosaic Minds', 'image-box-elementor-widget' );
	}

	/**
	 * Get widget icon.
	 */
	public function get_icon() {
		return 'eicon-image-box';
	}

	/**
	 * Get widget categories.
	 */
	public function get_categories() {
		return array( 'basic' );
	}

	/**
	 * Get script dependencies.
	 */
	public function get_script_depends() {
		return array();
	}

	/**
	 * Get style dependencies.
	 */
	public function get_style_depends() {
		return array();
	}

	/**
	 * Register widget controls.
	 */
	protected function register_controls() {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	/**
	 * Register content controls.
	 */
	private function register_content_controls() {
		// Content Section
		$this->start_controls_section(
			'section_content',
			array(
				'label' => esc_html__( 'Content', 'image-box-elementor-widget' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Image', 'image-box-elementor-widget' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array(
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				),
			)
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			array(
				'name'    => 'image_size',
				'default' => 'full',
			)
		);

		$this->add_control(
			'label',
			array(
				'label'       => esc_html__( 'Label', 'image-box-elementor-widget' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Image Label', 'image-box-elementor-widget' ),
				'placeholder' => esc_html__( 'Enter label text', 'image-box-elementor-widget' ),
			)
		);

		$this->add_control(
			'link',
			array(
				'label'       => esc_html__( 'Link', 'image-box-elementor-widget' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://example.com', 'image-box-elementor-widget' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Register style controls.
	 */
	private function register_style_controls() {
		// Image Style Section
		$this->start_controls_section(
			'section_image_style',
			array(
				'label' => esc_html__( 'Image', 'image-box-elementor-widget' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'image_width',
			array(
				'label'      => esc_html__( 'Width', 'image-box-elementor-widget' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 50,
						'max' => 1000,
					),
					'%'  => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 500,
				),
				'selectors'  => array(
					'{{WRAPPER}} .image-box-container' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'image_height',
			array(
				'label'      => esc_html__( 'Height', 'image-box-elementor-widget' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 200,
						'max' => 800,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 400,
				),
				'selectors'  => array(
					'{{WRAPPER}} .image-box-img' => 'height: {{SIZE}}{{UNIT}}; object-fit: cover;',
				),
			)
		);

		$this->add_control(
			'image_border_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'image-box-elementor-widget' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .image-box-img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'image_box_shadow',
				'selector' => '{{WRAPPER}} .image-box-img',
			)
		);

		$this->end_controls_section();

		// Label Style Section
		$this->start_controls_section(
			'section_label_style',
			array(
				'label' => esc_html__( 'Label', 'image-box-elementor-widget' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'label_background_color',
			array(
				'label'     => esc_html__( 'Background Color', 'image-box-elementor-widget' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#FFA500',
				'selectors' => array(
					'{{WRAPPER}} .image-box-label' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'label_text_color',
			array(
				'label'     => esc_html__( 'Text Color', 'image-box-elementor-widget' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#000000',
				'selectors' => array(
					'{{WRAPPER}} .image-box-label' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'label_typography',
				'selector' => '{{WRAPPER}} .image-box-label',
				'default'  => array(
					'font_size' => array(
						'unit' => 'px',
						'size' => 24,
					),
				),
			)
		);

		$this->add_control(
			'label_padding',
			array(
				'label'      => esc_html__( 'Padding', 'image-box-elementor-widget' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'default'    => array(
					'top'    => '20',
					'right'  => '20',
					'bottom' => '20',
					'left'   => '20',
				),
				'selectors'  => array(
					'{{WRAPPER}} .image-box-label' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'label_border_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'image-box-elementor-widget' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .image-box-label' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		// Container Style Section
		$this->start_controls_section(
			'section_container_style',
			array(
				'label' => esc_html__( 'Container', 'image-box-elementor-widget' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'container_alignment',
			array(
				'label'   => esc_html__( 'Alignment', 'image-box-elementor-widget' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => array(
					'left'   => array(
						'title' => esc_html__( 'Left', 'image-box-elementor-widget' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'image-box-elementor-widget' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'Right', 'image-box-elementor-widget' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default' => 'center',
				'selectors' => array(
					'{{WRAPPER}} .image-box-container' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'container_spacing',
			array(
				'label'      => esc_html__( 'Spacing', 'image-box-elementor-widget' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 50,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 10,
				),
				'selectors'  => array(
					'{{WRAPPER}} .image-box-container' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render the widget output on the frontend.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		if ( empty( $settings['image']['url'] ) ) {
			return;
		}

		// Prepare image attributes
		$image_url = $settings['image']['url'];
		$image_alt = ! empty( $settings['image']['alt'] ) ? $settings['image']['alt'] : $settings['label'];

		// Prepare link
		$link_html_open  = '';
		$link_html_close = '';

		if ( ! empty( $settings['link']['url'] ) ) {
			$link_html_open = '<a href="' . esc_url( $settings['link']['url'] ) . '"' . ( ! empty( $settings['link']['is_external'] ) ? ' target="_blank"' : '' ) . ( ! empty( $settings['link']['nofollow'] ) ? ' rel="nofollow"' : '' ) . ' class="image-box-link">';
			$link_html_close = '</a>';
		}

		?>
		<div class="image-box-container">
			<?php echo wp_kses_post( $link_html_open ); ?>
			<div class="image-box-wrapper">
				<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>" class="image-box-img" />
				<?php if ( ! empty( $settings['label'] ) ) : ?>
					<div class="image-box-label">
						<?php echo esc_html( $settings['label'] ); ?>
					</div>
				<?php endif; ?>
			</div>
			<?php echo wp_kses_post( $link_html_close ); ?>
		</div>
		<?php
	}

	/**
	 * Render the widget output in the editor.
	 */
	protected function content_template() {
		?>
		<#
		let imageUrl = settings.image.url || '';
		let linkOpen = '';
		let linkClose = '';
		let imageAlt = settings.label || 'Image Box';

		if ( settings.link.url ) {
			let target = settings.link.is_external ? ' target="_blank"' : '';
			let rel = settings.link.nofollow ? ' rel="nofollow"' : '';
			linkOpen = '<a href="' + settings.link.url + '"' + target + rel + ' class="image-box-link">';
			linkClose = '</a>';
		}
		#>
		<div class="image-box-container">
			{{{ linkOpen }}}
			<div class="image-box-wrapper">
				<# if ( imageUrl ) { #>
					<img src="{{ imageUrl }}" alt="{{ imageAlt }}" class="image-box-img" />
				<# } else { #>
					<div class="image-box-img image-box-placeholder" style="background-color: #f0f0f0; display: flex; align-items: center; justify-content: center; min-height: 300px; border-radius: 8px;">
						<span style="color: #999; text-align: center;">
							<div style="font-size: 14px;">Select an image</div>
						</span>
					</div>
				<# } #>
				<# if ( settings.label ) { #>
					<div class="image-box-label">
						{{{ settings.label }}}
					</div>
				<# } #>
			</div>
			{{{ linkClose }}}
		</div>
		<?php
	}
}