<?php

use Elementor\Group_Control_Css_Filter;
use Elementor\Repeater;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Core\Schemes\Typography;
use Elementor\Utils;

defined('ABSPATH') || die();

class FT_Footer_2_Widget extends \Elementor\Widget_Base
{

	/*
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget name.
	 */
	public function get_name()
	{
		return 'ft-footer-2';
	}

	/**
	 * Get widget title.
	 *
	 * Retrieve rsgallery widget title.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget title.
	 */
	public function get_title()
	{
		return esc_html__('FT Footer 2', 'ftelements');
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve rsgallery widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon()
	{
		return 'tp-icon';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the rsgallery widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories()
	{
		return ['pielements_category'];
	}

	/**
	 * Register rsgallery widget controls.
	 *
	 * Adds different input fields to allow the user to change and customize the widget settings.
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	protected function register_controls()
	{
		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__('Content', 'ftelements'),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		// Logo & Support info
		$this->add_control(
			'logo_image',
			[
				'label'   => esc_html__('Logo Image', 'ftelements'),
				'type'    => Controls_Manager::MEDIA,
				'default' => [
					'url' => Utils::get_placeholder_image_src(),
				],
			]
		);

		$this->add_control(
			'logo_link',
			[
				'label'         => esc_html__('Logo Link', 'ftelements'),
				'type'          => Controls_Manager::URL,
				'placeholder'   => esc_html__('https://your-link.com', 'ftelements'),
				'show_external' => true,
				'default'       => [
					'url'         => home_url('/'),
					'is_external' => false,
					'nofollow'    => false,
				],
			]
		);

		$this->add_control(
			'support_label',
			[
				'label'       => esc_html__('Support Label', 'ftelements'),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__('Supporter care:', 'ftelements'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'support_phone_text',
			[
				'label'       => esc_html__('Support Phone Text', 'ftelements'),
				'type'        => Controls_Manager::TEXT,
				'default'     => '+(912) 123 – 4567',
				'label_block' => true,
			]
		);

		$this->add_control(
			'support_phone_link',
			[
				'label'       => esc_html__('Support Phone Link (tel:)', 'ftelements'),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'tel:+9121234567',
				'label_block' => true,
			]
		);

		// Column 1: Get involved
		$this->add_control(
			'col1_title',
			[
				'label'       => esc_html__('Column 1 Title', 'ftelements'),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__('Get involved', 'ftelements'),
				'label_block' => true,
			]
		);

		$col1_repeater = new Repeater();

		$col1_repeater->add_control(
			'col1_item_text',
			[
				'label'       => esc_html__('Item Text', 'ftelements'),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
			]
		);

		$col1_repeater->add_control(
			'col1_item_url',
			[
				'label'         => esc_html__('Item URL', 'ftelements'),
				'type'          => Controls_Manager::URL,
				'placeholder'   => '#',
				'show_external' => true,
				'default'       => [
					'url'         => '#',
					'is_external' => false,
					'nofollow'    => false,
				],
			]
		);

		$this->add_control(
			'col1_items',
			[
				'label'       => esc_html__('Column 1 Items', 'ftelements'),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $col1_repeater->get_controls(),
				'default'     => [
					[
						'col1_item_text' => 'Donate now',
						'col1_item_url'  => ['url' => '#'],
					],
					[
						'col1_item_text' => 'Our store',
						'col1_item_url'  => ['url' => '#'],
					],
					[
						'col1_item_text' => 'Volunteer',
						'col1_item_url'  => ['url' => '#'],
					],
					[
						'col1_item_text' => 'Team',
						'col1_item_url'  => ['url' => '#'],
					],
					[
						'col1_item_text' => 'Contacts',
						'col1_item_url'  => ['url' => '#'],
					],
				],
				'title_field' => '{{{ col1_item_text }}}',
			]
		);

		// Column 2: Pages
		$this->add_control(
			'col2_title',
			[
				'label'       => esc_html__('Column 2 Title', 'ftelements'),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__('Pages', 'ftelements'),
				'label_block' => true,
			]
		);

		$col2_repeater = new Repeater();

		$col2_repeater->add_control(
			'col2_item_text',
			[
				'label'       => esc_html__('Item Text', 'ftelements'),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
			]
		);

		$col2_repeater->add_control(
			'col2_item_url',
			[
				'label'         => esc_html__('Item URL', 'ftelements'),
				'type'          => Controls_Manager::URL,
				'placeholder'   => '#',
				'show_external' => true,
				'default'       => [
					'url'         => '#',
					'is_external' => false,
					'nofollow'    => false,
				],
			]
		);

		$this->add_control(
			'col2_items',
			[
				'label'       => esc_html__('Column 2 Items', 'ftelements'),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $col2_repeater->get_controls(),
				'default'     => [
					[
						'col2_item_text' => 'Home',
						'col2_item_url'  => ['url' => '#'],
					],
					[
						'col2_item_text' => 'Causes',
						'col2_item_url'  => ['url' => '#'],
					],
					[
						'col2_item_text' => 'About Us',
						'col2_item_url'  => ['url' => '#'],
					],
					[
						'col2_item_text' => 'Volunteers',
						'col2_item_url'  => ['url' => '#'],
					],
					[
						'col2_item_text' => 'Contacts',
						'col2_item_url'  => ['url' => '#'],
					],
				],
				'title_field' => '{{{ col2_item_text }}}',
			]
		);

		// Column 3: Quick links
		$this->add_control(
			'col3_title',
			[
				'label'       => esc_html__('Column 3 Title', 'ftelements'),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__('Quick links', 'ftelements'),
				'label_block' => true,
			]
		);

		$col3_repeater = new Repeater();

		$col3_repeater->add_control(
			'col3_item_text',
			[
				'label'       => esc_html__('Item Text', 'ftelements'),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
			]
		);

		$col3_repeater->add_control(
			'col3_item_url',
			[
				'label'         => esc_html__('Item URL', 'ftelements'),
				'type'          => Controls_Manager::URL,
				'placeholder'   => '#',
				'show_external' => true,
				'default'       => [
					'url'         => '#',
					'is_external' => false,
					'nofollow'    => false,
				],
			]
		);

		$this->add_control(
			'col3_items',
			[
				'label'       => esc_html__('Column 3 Items', 'ftelements'),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $col3_repeater->get_controls(),
				'default'     => [
					[
						'col3_item_text' => 'Privacy policy',
						'col3_item_url'  => ['url' => '#'],
					],
					[
						'col3_item_text' => 'Terms & conditions',
						'col3_item_url'  => ['url' => '#'],
					],
					[
						'col3_item_text' => 'Register',
						'col3_item_url'  => ['url' => '#'],
					],
					[
						'col3_item_text' => 'Stories',
						'col3_item_url'  => ['url' => '#'],
					],
				],
				'title_field' => '{{{ col3_item_text }}}',
			]
		);

		// Bottom area
		$this->add_control(
			'bottom_title_line_1',
			[
				'label'       => esc_html__('Bottom Title Line 1', 'ftelements'),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__('Stay', 'ftelements'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'bottom_title_line_2',
			[
				'label'       => esc_html__('Bottom Title Line 2', 'ftelements'),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__('connected', 'ftelements'),
				'label_block' => true,
			]
		);

		$this->add_control(
			'copyright_year',
			[
				'label'   => esc_html__('Copyright Year', 'ftelements'),
				'type'    => Controls_Manager::NUMBER,
				'default' => date('Y'),
				'min'     => 2000,
				'max'     => 2100,
			]
		);

		$this->add_control(
			'copyright_company',
			[
				'label'       => esc_html__('Company Name', 'ftelements'),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Heartly',
				'label_block' => true,
			]
		);

		$social_repeater = new Repeater();

		$social_repeater->add_control(
			'social_label',
			[
				'label'       => esc_html__('Social Label', 'ftelements'),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'Facebook',
				'label_block' => true,
			]
		);

		$social_repeater->add_control(
			'social_url',
			[
				'label'         => esc_html__('Social URL', 'ftelements'),
				'type'          => Controls_Manager::URL,
				'placeholder'   => '#',
				'show_external' => true,
				'default'       => [
					'url'         => '#',
					'is_external' => false,
					'nofollow'    => false,
				],
			]
		);

		$this->add_control(
			'social_links',
			[
				'label'       => esc_html__('Social Links', 'ftelements'),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $social_repeater->get_controls(),
				'default'     => [
					[
						'social_label' => 'Facebook',
						'social_url'   => ['url' => '#'],
					],
					[
						'social_label' => 'Twitter',
						'social_url'   => ['url' => '#'],
					],
					[
						'social_label' => 'Youtube',
						'social_url'   => ['url' => '#'],
					],
					[
						'social_label' => 'Instagram',
						'social_url'   => ['url' => '#'],
					],
				],
				'title_field' => '{{{ social_label }}}',
			]
		);

		$this->end_controls_section();

		// Style: Main Footer Section
		$this->start_controls_section(
			'style_section',
			[
				'label' => esc_html__('Section', 'ftelements'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'section_padding',
			[
				'label'      => esc_html__('Padding', 'ftelements'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em', 'rem'],
				'selectors'  => [
					'{{WRAPPER}} .grt-footer-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'section_margin',
			[
				'label'      => esc_html__('Margin', 'ftelements'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em', 'rem'],
				'selectors'  => [
					'{{WRAPPER}} .grt-footer-section' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'section_background',
				'label'    => esc_html__('Background', 'ftelements'),
				'types'    => ['classic', 'gradient'],
				'selector' => '{{WRAPPER}} .grt-footer-section',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'section_border',
				'label'    => esc_html__('Border', 'ftelements'),
				'selector' => '{{WRAPPER}} .grt-footer-section',
			]
		);

		$this->add_responsive_control(
			'section_border_radius',
			[
				'label'      => esc_html__('Border Radius', 'ftelements'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em'],
				'selectors'  => [
					'{{WRAPPER}} .grt-footer-section' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		// Style: Bottom Section Wrapper
		$this->start_controls_section(
			'style_bottom_section',
			[
				'label' => esc_html__('Bottom Section', 'ftelements'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'bottom_section_padding',
			[
				'label'      => esc_html__('Padding', 'ftelements'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em', 'rem'],
				'selectors'  => [
					'{{WRAPPER}} .footer-bottom-2' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'bottom_section_margin',
			[
				'label'      => esc_html__('Margin', 'ftelements'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em', 'rem'],
				'selectors'  => [
					'{{WRAPPER}} .footer-bottom-2' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'     => 'bottom_section_background',
				'label'    => esc_html__('Background', 'ftelements'),
				'types'    => ['classic', 'gradient'],
				'selector' => '{{WRAPPER}} .footer-bottom-2',
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'bottom_section_border',
				'label'    => esc_html__('Border', 'ftelements'),
				'selector' => '{{WRAPPER}} .footer-bottom-2',
			]
		);

		$this->add_responsive_control(
			'bottom_section_border_radius',
			[
				'label'      => esc_html__('Border Radius', 'ftelements'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em'],
				'selectors'  => [
					'{{WRAPPER}} .footer-bottom-2' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		// Style: Bottom Title
		$this->start_controls_section(
			'style_bottom_title',
			[
				'label' => esc_html__('Bottom Title', 'ftelements'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'bottom_title_typography',
				'label'    => esc_html__('Typography', 'ftelements'),
				'selector' => '{{WRAPPER}} .footer-bottom-2 .title',
			]
		);

		$this->add_control(
			'bottom_title_color',
			[
				'label'     => esc_html__('Color', 'ftelements'),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .footer-bottom-2 .title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'bottom_title_margin',
			[
				'label'      => esc_html__('Margin', 'ftelements'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em', 'rem'],
				'selectors'  => [
					'{{WRAPPER}} .footer-bottom-2 .title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		// Style: Bottom Text (copyright)
		$this->start_controls_section(
			'style_bottom_text',
			[
				'label' => esc_html__('Bottom Text', 'ftelements'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'bottom_text_typography',
				'label'    => esc_html__('Typography', 'ftelements'),
				'selector' => '{{WRAPPER}} .footer-bottom-2 .bottom-content p',
			]
		);

		$this->add_control(
			'bottom_text_color',
			[
				'label'     => esc_html__('Color', 'ftelements'),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .footer-bottom-2 .bottom-content p' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'bottom_text_margin',
			[
				'label'      => esc_html__('Margin', 'ftelements'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em', 'rem'],
				'selectors'  => [
					'{{WRAPPER}} .footer-bottom-2 .bottom-content p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		// Style: Social Links
		$this->start_controls_section(
			'style_social_links',
			[
				'label' => esc_html__('Social Links', 'ftelements'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'social_list_gap',
			[
				'label'      => esc_html__('Gap Between Items', 'ftelements'),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => ['px', 'em', 'rem'],
				'range'      => [
					'px' => ['min' => 0, 'max' => 100],
				],
				'selectors'  => [
					'{{WRAPPER}} .footer-bottom-2 .bottom-content ul' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'social_link_typography',
				'label'    => esc_html__('Typography', 'ftelements'),
				'selector' => '{{WRAPPER}} .footer-bottom-2 .bottom-content ul li a',
			]
		);

		$this->start_controls_tabs('social_link_tabs');

		$this->start_controls_tab(
			'social_link_normal',
			[
				'label' => esc_html__('Normal', 'ftelements'),
			]
		);

		$this->add_control(
			'social_link_color',
			[
				'label'     => esc_html__('Color', 'ftelements'),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .footer-bottom-2 .bottom-content ul li a' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'social_link_padding',
			[
				'label'      => esc_html__('Padding', 'ftelements'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', '%', 'em', 'rem'],
				'selectors'  => [
					'{{WRAPPER}} .footer-bottom-2 .bottom-content ul li a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'social_link_hover',
			[
				'label' => esc_html__('Hover', 'ftelements'),
			]
		);

		$this->add_control(
			'social_link_hover_color',
			[
				'label'     => esc_html__('Color', 'ftelements'),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .footer-bottom-2 .bottom-content ul li a:hover' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Render rsgallery widget output on the frontend.
	 *
	 * Written in PHP and used to generate the final HTML.
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	protected function render()
	{
		$settings = $this->get_settings_for_display();

		// Logo & support
		$logo_image        = !empty($settings['logo_image']['url']) ? $settings['logo_image']['url'] : '';
		$logo_link         = !empty($settings['logo_link']['url']) ? $settings['logo_link']['url'] : home_url('/');
		$logo_link_ext     = !empty($settings['logo_link']['is_external']) ? ' target="_blank"' : '';
		$logo_link_nofollow = !empty($settings['logo_link']['nofollow']) ? ' rel="nofollow"' : '';
		$support_label     = !empty($settings['support_label']) ? $settings['support_label'] : '';
		$support_phone_text = !empty($settings['support_phone_text']) ? $settings['support_phone_text'] : '';
		$support_phone_link = !empty($settings['support_phone_link']) ? $settings['support_phone_link'] : '';

		// Columns
		$col1_title = !empty($settings['col1_title']) ? $settings['col1_title'] : '';
		$col1_items = !empty($settings['col1_items']) ? $settings['col1_items'] : [];

		$col2_title = !empty($settings['col2_title']) ? $settings['col2_title'] : '';
		$col2_items = !empty($settings['col2_items']) ? $settings['col2_items'] : [];

		$col3_title = !empty($settings['col3_title']) ? $settings['col3_title'] : '';
		$col3_items = !empty($settings['col3_items']) ? $settings['col3_items'] : [];

		// Bottom
		$year    = !empty($settings['copyright_year']) ? (int)$settings['copyright_year'] : (int)date('Y');
		$company = !empty($settings['copyright_company']) ? $settings['copyright_company'] : '';
		$title_1 = !empty($settings['bottom_title_line_1']) ? $settings['bottom_title_line_1'] : '';
		$title_2 = !empty($settings['bottom_title_line_2']) ? $settings['bottom_title_line_2'] : '';
		$socials = !empty($settings['social_links']) ? $settings['social_links'] : [];

		?>





		<footer class="grt-footer-section">
			<div class="container">
				<div class="grt-footer-wrapper">
					<div class="row justify-content-between">
						<div class="col-xl-4 col-lg-4 col-md-6 col-sm-8 wow fadeInUp" data-wow-delay=".2s">
							<div class="grt-footer-widget-items">
								<div class="widget-head">
									<?php if ($logo_image) : ?>
										<a href="<?php echo esc_url($logo_link); ?>" class="footer-logo"<?php echo $logo_link_ext . $logo_link_nofollow; ?>>
											<img src="<?php echo esc_url($logo_image); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
										</a>
									<?php endif; ?>
								</div>
								<?php if ($support_label || $support_phone_text) : ?>
									<div class="footer-content">
										<div class="support-info">
											<?php if ($support_label) : ?>
												<p><?php echo esc_html($support_label); ?></p>
											<?php endif; ?>
											<?php if ($support_phone_text) : ?>
												<a href="<?php echo esc_attr($support_phone_link); ?>" class="number">
													<?php echo esc_html($support_phone_text); ?>
												</a>
											<?php endif; ?>
										</div>
									</div>
								<?php endif; ?>
							</div>
						</div>

						<?php if ($col1_title || !empty($col1_items)) : ?>
							<div class="col-xl-2 col-lg-2 col-md-3 col-sm-4 col-6 wow fadeInUp" data-wow-delay=".4s">
								<div class="grt-footer-widget-items">
									<?php if ($col1_title) : ?>
										<div class="widget-head">
											<h2 class="title"><?php echo esc_html($col1_title); ?></h2>
										</div>
									<?php endif; ?>
									<?php if (!empty($col1_items)) : ?>
										<ul class="grt-list-area">
											<?php foreach ($col1_items as $item) :
												$text = isset($item['col1_item_text']) ? $item['col1_item_text'] : '';
												$url  = isset($item['col1_item_url']['url']) ? $item['col1_item_url']['url'] : '#';
												$ext  = !empty($item['col1_item_url']['is_external']) ? ' target="_blank"' : '';
												$nofollow = !empty($item['col1_item_url']['nofollow']) ? ' rel="nofollow"' : '';
												if ($text === '') {
													continue;
												}
											?>
												<li>
													<a href="<?php echo esc_url($url); ?>"<?php echo $ext . $nofollow; ?>>
														<?php echo esc_html($text); ?>
													</a>
												</li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
								</div>
							</div>
						<?php endif; ?>

						<?php if ($col2_title || !empty($col2_items)) : ?>
							<div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-6 wow fadeInUp" data-wow-delay=".6s">
								<div class="grt-footer-widget-items">
									<?php if ($col2_title) : ?>
										<div class="widget-head">
											<h2 class="title"><?php echo esc_html($col2_title); ?></h2>
										</div>
									<?php endif; ?>
									<?php if (!empty($col2_items)) : ?>
										<ul class="grt-list-area">
											<?php foreach ($col2_items as $item) :
												$text = isset($item['col2_item_text']) ? $item['col2_item_text'] : '';
												$url  = isset($item['col2_item_url']['url']) ? $item['col2_item_url']['url'] : '#';
												$ext  = !empty($item['col2_item_url']['is_external']) ? ' target="_blank"' : '';
												$nofollow = !empty($item['col2_item_url']['nofollow']) ? ' rel="nofollow"' : '';
												if ($text === '') {
													continue;
												}
											?>
												<li>
													<a href="<?php echo esc_url($url); ?>"<?php echo $ext . $nofollow; ?>>
														<?php echo esc_html($text); ?>
													</a>
												</li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
								</div>
							</div>
						<?php endif; ?>

						<?php if ($col3_title || !empty($col3_items)) : ?>
							<div class="col-xl-2 col-lg-4 col-md-4 col-sm-6 col-6 wow fadeInUp" data-wow-delay=".8s">
								<div class="grt-footer-widget-items">
									<?php if ($col3_title) : ?>
										<div class="widget-head">
											<h2 class="title"><?php echo esc_html($col3_title); ?></h2>
										</div>
									<?php endif; ?>
									<?php if (!empty($col3_items)) : ?>
										<ul class="grt-list-area">
											<?php foreach ($col3_items as $item) :
												$text = isset($item['col3_item_text']) ? $item['col3_item_text'] : '';
												$url  = isset($item['col3_item_url']['url']) ? $item['col3_item_url']['url'] : '#';
												$ext  = !empty($item['col3_item_url']['is_external']) ? ' target="_blank"' : '';
												$nofollow = !empty($item['col3_item_url']['nofollow']) ? ' rel="nofollow"' : '';
												if ($text === '') {
													continue;
												}
											?>
												<li>
													<a href="<?php echo esc_url($url); ?>"<?php echo $ext . $nofollow; ?>>
														<?php echo esc_html($text); ?>
													</a>
												</li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
								</div>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
			<div class="footer-bottom-2">
				<div class="container">
					<div class="footer-bottom-wrapper-2">
						<h2 class="title split-title">
							<?php if ($title_1 !== '') : ?>
								<?php echo esc_html($title_1); ?><br>
							<?php endif; ?>
							<?php if ($title_2 !== '') : ?>
								<?php echo esc_html($title_2); ?>
							<?php endif; ?>
						</h2>
						<div class="bottom-content wow fadeInUp" data-wow-delay=".3s">
							<p>
								© <?php echo esc_html($year); ?>
								<?php if ($company !== '') : ?>
									<b><?php echo esc_html($company); ?>.</b>
								<?php endif; ?>
								<?php echo esc_html__(' All Rights Reserved.', 'ftelements'); ?>
							</p>
							<?php if (!empty($socials)) : ?>
								<ul>
									<?php foreach ($socials as $item) :
										$label = isset($item['social_label']) ? $item['social_label'] : '';
										$url   = isset($item['social_url']['url']) ? $item['social_url']['url'] : '#';
										$ext   = !empty($item['social_url']['is_external']) ? ' target="_blank"' : '';
										$nofollow = !empty($item['social_url']['nofollow']) ? ' rel="nofollow"' : '';
										if ($label === '') {
											continue;
										}
									?>
										<li>
											<a href="<?php echo esc_url($url); ?>"<?php echo $ext . $nofollow; ?>>
												<?php echo esc_html($label); ?>
											</a>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</footer>








<?php
	}
} ?>