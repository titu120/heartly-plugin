<?php

use Elementor\Group_Control_Css_Filter;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Core\Schemes\Typography;
use Elementor\Utils;

defined('ABSPATH') || die();

class FT_Info_7_Widget extends \Elementor\Widget_Base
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
        return 'ft-info-7';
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
        return esc_html__('FT Info 7', 'ftelements');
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
                'label' => esc_html__('Content', 'tp-elements'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'email_text',
            [
                'label' => esc_html__('Email Text', 'tp-elements'),
                'type' => Controls_Manager::TEXT,
                'default' => 'hello@heartly.com',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'email_link',
            [
                'label' => esc_html__('Email Link', 'tp-elements'),
                'type' => Controls_Manager::URL,
                'placeholder' => 'mailto:hello@heartly.com',
                'default' => [
                    'url' => 'mailto:hello@heartly.com',
                    'is_external' => false,
                    'nofollow' => false,
                ],
            ]
        );

        $this->add_control(
            'email_icon',
            [
                'label' => esc_html__('Email Icon', 'tp-elements'),
                'type' => Controls_Manager::MEDIA,
            ]
        );

        $this->add_control(
            'phone_text',
            [
                'label' => esc_html__('Phone Text', 'tp-elements'),
                'type' => Controls_Manager::TEXT,
                'default' => '+1 234 567 8910',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'phone_link',
            [
                'label' => esc_html__('Phone Link', 'tp-elements'),
                'type' => Controls_Manager::URL,
                'placeholder' => 'tel:+12345678910',
                'default' => [
                    'url' => 'tel:+12345678910',
                    'is_external' => false,
                    'nofollow' => false,
                ],
            ]
        );

        $this->add_control(
            'phone_icon',
            [
                'label' => esc_html__('Phone Icon', 'tp-elements'),
                'type' => Controls_Manager::MEDIA,
            ]
        );

        $this->end_controls_section();

        // Style: Section
        $this->start_controls_section(
            'style_section',
            [
                'label' => esc_html__('Section', 'tp-elements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'section_padding',
            [
                'label' => esc_html__('Padding', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .header-top-5' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'section_margin',
            [
                'label' => esc_html__('Margin', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .header-top-5' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'section_background',
                'label' => esc_html__('Background', 'tp-elements'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .header-top-5',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'section_border',
                'label' => esc_html__('Border', 'tp-elements'),
                'selector' => '{{WRAPPER}} .header-top-5',
            ]
        );

        $this->add_responsive_control(
            'section_border_radius',
            [
                'label' => esc_html__('Border Radius', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .header-top-5' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Wrapper
        $this->start_controls_section(
            'style_wrapper',
            [
                'label' => esc_html__('Wrapper', 'tp-elements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'wrapper_padding',
            [
                'label' => esc_html__('Padding', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .header-top-wrapper-5' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'wrapper_margin',
            [
                'label' => esc_html__('Margin', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .header-top-wrapper-5' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'wrapper_gap',
            [
                'label' => esc_html__('Gap Between Items', 'tp-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 200],
                ],
                'selectors' => [
                    '{{WRAPPER}} .header-top-wrapper-5' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'wrapper_display',
            [
                'label' => esc_html__('Display', 'tp-elements'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'flex' => esc_html__('Flex', 'tp-elements'),
                    'inline-flex' => esc_html__('Inline Flex', 'tp-elements'),
                    'block' => esc_html__('Block', 'tp-elements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .header-top-wrapper-5' => 'display: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'wrapper_align',
            [
                'label' => esc_html__('Vertical Align', 'tp-elements'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'flex-start' => esc_html__('Start', 'tp-elements'),
                    'center' => esc_html__('Center', 'tp-elements'),
                    'flex-end' => esc_html__('End', 'tp-elements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .header-top-wrapper-5' => 'align-items: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'wrapper_justify',
            [
                'label' => esc_html__('Justify Content', 'tp-elements'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'flex-start' => esc_html__('Start', 'tp-elements'),
                    'center' => esc_html__('Center', 'tp-elements'),
                    'flex-end' => esc_html__('End', 'tp-elements'),
                    'space-between' => esc_html__('Space Between', 'tp-elements'),
                    'space-around' => esc_html__('Space Around', 'tp-elements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .header-top-wrapper-5' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Head Left (email & phone container)
        $this->start_controls_section(
            'style_head_left',
            [
                'label' => esc_html__('Email & Phone Container', 'tp-elements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'head_left_padding',
            [
                'label' => esc_html__('Padding', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .head-left' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'head_left_margin',
            [
                'label' => esc_html__('Margin', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .head-left' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'head_left_gap',
            [
                'label' => esc_html__('Gap Between Email & Phone', 'tp-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 100],
                ],
                'selectors' => [
                    '{{WRAPPER}} .head-left' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Email & Phone links
        $this->start_controls_section(
            'style_links',
            [
                'label' => esc_html__('Email & Phone Links', 'tp-elements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'links_typography',
                'label' => esc_html__('Typography', 'tp-elements'),
                'selector' => '{{WRAPPER}} .head-left .number',
            ]
        );

        $this->start_controls_tabs('links_tabs');

        $this->start_controls_tab(
            'links_normal',
            [
                'label' => esc_html__('Normal', 'tp-elements'),
            ]
        );

        $this->add_control(
            'links_color',
            [
                'label' => esc_html__('Color', 'tp-elements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .head-left .number' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'links_bg_color',
            [
                'label' => esc_html__('Background Color', 'tp-elements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .head-left .number' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'links_text_decoration',
            [
                'label' => esc_html__('Text Decoration', 'tp-elements'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '' => esc_html__('Default', 'tp-elements'),
                    'underline' => esc_html__('Underline', 'tp-elements'),
                    'overline' => esc_html__('Overline', 'tp-elements'),
                    'line-through' => esc_html__('Line Through', 'tp-elements'),
                    'none' => esc_html__('None', 'tp-elements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .head-left .number' => 'text-decoration: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'links_border',
                'label' => esc_html__('Border', 'tp-elements'),
                'selector' => '{{WRAPPER}} .head-left .number',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'links_hover',
            [
                'label' => esc_html__('Hover', 'tp-elements'),
            ]
        );

        $this->add_control(
            'links_hover_color',
            [
                'label' => esc_html__('Color', 'tp-elements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .head-left .number:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'links_hover_bg_color',
            [
                'label' => esc_html__('Background Color', 'tp-elements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .head-left .number:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'links_hover_text_decoration',
            [
                'label' => esc_html__('Text Decoration', 'tp-elements'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '' => esc_html__('Default', 'tp-elements'),
                    'underline' => esc_html__('Underline', 'tp-elements'),
                    'none' => esc_html__('None', 'tp-elements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .head-left .number:hover' => 'text-decoration: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'links_hover_border',
                'label' => esc_html__('Border', 'tp-elements'),
                'selector' => '{{WRAPPER}} .head-left .number:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'links_padding',
            [
                'label' => esc_html__('Padding', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .head-left .number' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'links_margin',
            [
                'label' => esc_html__('Margin', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .head-left .number' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'links_border_radius',
            [
                'label' => esc_html__('Border Radius', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .head-left .number' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Link icons (email/phone images)
        $this->start_controls_section(
            'style_link_icons',
            [
                'label' => esc_html__('Email & Phone Icons', 'tp-elements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'link_icon_width',
            [
                'label' => esc_html__('Width', 'tp-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 200],
                ],
                'selectors' => [
                    '{{WRAPPER}} .head-left .number img' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'link_icon_height',
            [
                'label' => esc_html__('Height', 'tp-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 200],
                ],
                'selectors' => [
                    '{{WRAPPER}} .head-left .number img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'link_icon_spacing',
            [
                'label' => esc_html__('Spacing from Text', 'tp-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => ['min' => -50, 'max' => 100],
                ],
                'selectors' => [
                    '{{WRAPPER}} .head-left .number img' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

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

        if (!empty($settings['email_link']['url'])) {
            $this->add_link_attributes('email_link', $settings['email_link']);
        }
        if (!empty($settings['phone_link']['url'])) {
            $this->add_link_attributes('phone_link', $settings['phone_link']);
        }
        $this->add_render_attribute('email_link', 'class', 'number');
        $this->add_render_attribute('phone_link', 'class', 'number');

        $email_icon_url = !empty($settings['email_icon']['url']) ? $settings['email_icon']['url'] : '';
        $phone_icon_url = !empty($settings['phone_icon']['url']) ? $settings['phone_icon']['url'] : '';
        ?>
        <div class="header-top-5">
          
                <div class="header-top-wrapper-5">
                    <div class="head-left">
                        <?php if (!empty($settings['email_text'])) : ?>
                            <a <?php echo $this->get_render_attribute_string('email_link'); ?>>
                                <?php if ($email_icon_url) : ?><img src="<?php echo esc_url($email_icon_url); ?>" alt=""><?php endif; ?>
                                <?php echo esc_html($settings['email_text']); ?>
                            </a>
                        <?php endif; ?>
                        <?php if (!empty($settings['phone_text'])) : ?>
                            <a <?php echo $this->get_render_attribute_string('phone_link'); ?>>
                                <?php if ($phone_icon_url) : ?><img src="<?php echo esc_url($phone_icon_url); ?>" alt=""><?php endif; ?>
                                <?php echo esc_html($settings['phone_text']); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
          
        </div>





<?php
    }
} ?>