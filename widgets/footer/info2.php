<?php

use Elementor\Repeater;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;

defined('ABSPATH') || die();

class FT_Footer_Info_2_Widget extends \Elementor\Widget_Base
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
        return 'ft-footer-info-2';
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
        return esc_html__('FT Footer Info 2', 'ftelements');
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

        $this->add_control(
            'title_line_1',
            [
                'label'   => esc_html__('Title Line 1', 'ftelements'),
                'type'    => Controls_Manager::TEXT,
                'default' => 'Stay',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'title_line_2',
            [
                'label'   => esc_html__('Title Line 2', 'ftelements'),
                'type'    => Controls_Manager::TEXT,
                'default' => 'connected',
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
                'label'   => esc_html__('Company Name', 'ftelements'),
                'type'    => Controls_Manager::TEXT,
                'default' => 'Heartly',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'copyright_suffix',
            [
                'label'   => esc_html__('Copyright Suffix', 'ftelements'),
                'type'    => Controls_Manager::TEXT,
                'default' => 'All Rights Reserved.',
                'label_block' => true,
            ]
        );

        $social_repeater = new Repeater();
        $social_repeater->add_control(
            'link_text',
            [
                'label'   => esc_html__('Link Text', 'ftelements'),
                'type'    => Controls_Manager::TEXT,
                'default' => '',
                'label_block' => true,
            ]
        );
        $social_repeater->add_control(
            'link_url',
            [
                'label'   => esc_html__('Link URL', 'ftelements'),
                'type'    => Controls_Manager::URL,
                'placeholder' => '#',
                'show_external' => true,
                'default' => [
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
                    ['link_text' => 'Facebook',  'link_url' => ['url' => '#']],
                    ['link_text' => 'Twitter',   'link_url' => ['url' => '#']],
                    ['link_text' => 'Youtube',   'link_url' => ['url' => '#']],
                    ['link_text' => 'Instagram', 'link_url' => ['url' => '#']],
                ],
                'title_field' => '{{{ link_text }}}',
            ]
        );

        $this->end_controls_section();

        // Style: Section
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
                    '{{WRAPPER}} .footer-bottom-2' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-2' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'section_background',
                'label'    => esc_html__('Background', 'ftelements'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .footer-bottom-2',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'section_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-2',
            ]
        );

        $this->add_responsive_control(
            'section_border_radius',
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

        // Style: Container
        $this->start_controls_section(
            'style_container',
            [
                'label' => esc_html__('Container', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'container_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .container' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'container_margin',
            [
                'label'      => esc_html__('Margin', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .container' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'container_max_width',
            [
                'label'      => esc_html__('Max Width', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em', 'rem'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 2000],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .container' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'container_background',
                'label'    => esc_html__('Background', 'ftelements'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .footer-bottom-2 .container',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'container_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-2 .container',
            ]
        );

        $this->add_responsive_control(
            'container_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .container' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Wrapper
        $this->start_controls_section(
            'style_wrapper',
            [
                'label' => esc_html__('Wrapper', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'wrapper_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-wrapper-2' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'wrapper_margin',
            [
                'label'      => esc_html__('Margin', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-wrapper-2' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'wrapper_gap',
            [
                'label'      => esc_html__('Gap Between Title & Content', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 200],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-wrapper-2' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'wrapper_display',
            [
                'label'     => esc_html__('Display', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    'flex'        => esc_html__('Flex', 'ftelements'),
                    'inline-flex' => esc_html__('Inline Flex', 'ftelements'),
                    'block'       => esc_html__('Block', 'ftelements'),
                    'grid'        => esc_html__('Grid', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-wrapper-2' => 'display: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'wrapper_align',
            [
                'label'     => esc_html__('Align Items', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    'flex-start' => esc_html__('Start', 'ftelements'),
                    'center'     => esc_html__('Center', 'ftelements'),
                    'flex-end'   => esc_html__('End', 'ftelements'),
                    'stretch'    => esc_html__('Stretch', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-wrapper-2' => 'align-items: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'wrapper_justify',
            [
                'label'     => esc_html__('Justify Content', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    'flex-start'    => esc_html__('Start', 'ftelements'),
                    'center'        => esc_html__('Center', 'ftelements'),
                    'flex-end'      => esc_html__('End', 'ftelements'),
                    'space-between' => esc_html__('Space Between', 'ftelements'),
                    'space-around'  => esc_html__('Space Around', 'ftelements'),
                    'space-evenly'  => esc_html__('Space Evenly', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-wrapper-2' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'wrapper_text_align',
            [
                'label'     => esc_html__('Text Align', 'ftelements'),
                'type'      => Controls_Manager::CHOOSE,
                'options'   => [
                    'left'   => [
                        'title' => esc_html__('Left', 'ftelements'),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'ftelements'),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'right'  => [
                        'title' => esc_html__('Right', 'ftelements'),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-wrapper-2' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'wrapper_background',
                'label'    => esc_html__('Background', 'ftelements'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .footer-bottom-wrapper-2',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'wrapper_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-wrapper-2',
            ]
        );

        $this->add_responsive_control(
            'wrapper_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-wrapper-2' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Title
        $this->start_controls_section(
            'style_title',
            [
                'label' => esc_html__('Title', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'label'    => esc_html__('Typography', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-2 .title.split-title',
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .title.split-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'title_bg_color',
            [
                'label'     => esc_html__('Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .title.split-title' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .title.split-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_margin',
            [
                'label'      => esc_html__('Margin', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .title.split-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'title_text_decoration',
            [
                'label'     => esc_html__('Text Decoration', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    ''             => esc_html__('Default', 'ftelements'),
                    'underline'    => esc_html__('Underline', 'ftelements'),
                    'overline'     => esc_html__('Overline', 'ftelements'),
                    'line-through' => esc_html__('Line Through', 'ftelements'),
                    'none'         => esc_html__('None', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .title.split-title' => 'text-decoration: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'title_text_transform',
            [
                'label'     => esc_html__('Text Transform', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    ''           => esc_html__('Default', 'ftelements'),
                    'uppercase'  => esc_html__('Uppercase', 'ftelements'),
                    'lowercase'  => esc_html__('Lowercase', 'ftelements'),
                    'capitalize' => esc_html__('Capitalize', 'ftelements'),
                    'none'       => esc_html__('None', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .title.split-title' => 'text-transform: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_width',
            [
                'label'      => esc_html__('Width', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em', 'rem'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 1200],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .title.split-title' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'title_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-2 .title.split-title',
            ]
        );

        $this->add_responsive_control(
            'title_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .title.split-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Bottom Content
        $this->start_controls_section(
            'style_bottom_content',
            [
                'label' => esc_html__('Bottom Content', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'bottom_content_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'bottom_content_margin',
            [
                'label'      => esc_html__('Margin', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'bottom_content_gap',
            [
                'label'      => esc_html__('Gap Between Copyright & Links', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 100],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'bottom_content_display',
            [
                'label'     => esc_html__('Display', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    'flex'        => esc_html__('Flex', 'ftelements'),
                    'inline-flex' => esc_html__('Inline Flex', 'ftelements'),
                    'block'       => esc_html__('Block', 'ftelements'),
                    'grid'        => esc_html__('Grid', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content' => 'display: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'bottom_content_align',
            [
                'label'     => esc_html__('Align Items', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    'flex-start' => esc_html__('Start', 'ftelements'),
                    'center'     => esc_html__('Center', 'ftelements'),
                    'flex-end'   => esc_html__('End', 'ftelements'),
                    'stretch'    => esc_html__('Stretch', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content' => 'align-items: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'bottom_content_justify',
            [
                'label'     => esc_html__('Justify Content', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    'flex-start'    => esc_html__('Start', 'ftelements'),
                    'center'        => esc_html__('Center', 'ftelements'),
                    'flex-end'      => esc_html__('End', 'ftelements'),
                    'space-between' => esc_html__('Space Between', 'ftelements'),
                    'space-around'  => esc_html__('Space Around', 'ftelements'),
                    'space-evenly'  => esc_html__('Space Evenly', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'bottom_content_background',
                'label'    => esc_html__('Background', 'ftelements'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .footer-bottom-2 .bottom-content',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'bottom_content_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-2 .bottom-content',
            ]
        );

        $this->add_responsive_control(
            'bottom_content_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Copyright Text
        $this->start_controls_section(
            'style_copyright',
            [
                'label' => esc_html__('Copyright Text', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'copyright_typography',
                'label'    => esc_html__('Typography', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-2 .bottom-content p',
            ]
        );

        $this->add_control(
            'copyright_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content p' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'copyright_bg_color',
            [
                'label'     => esc_html__('Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content p' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'copyright_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content p' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'copyright_margin',
            [
                'label'      => esc_html__('Margin', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'copyright_text_decoration',
            [
                'label'     => esc_html__('Text Decoration', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    ''             => esc_html__('Default', 'ftelements'),
                    'underline'    => esc_html__('Underline', 'ftelements'),
                    'overline'     => esc_html__('Overline', 'ftelements'),
                    'line-through' => esc_html__('Line Through', 'ftelements'),
                    'none'         => esc_html__('None', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content p' => 'text-decoration: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'copyright_text_transform',
            [
                'label'     => esc_html__('Text Transform', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    ''           => esc_html__('Default', 'ftelements'),
                    'uppercase'  => esc_html__('Uppercase', 'ftelements'),
                    'lowercase'  => esc_html__('Lowercase', 'ftelements'),
                    'capitalize' => esc_html__('Capitalize', 'ftelements'),
                    'none'       => esc_html__('None', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content p' => 'text-transform: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'copyright_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-2 .bottom-content p',
            ]
        );

        $this->add_responsive_control(
            'copyright_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content p' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Company Name
        $this->start_controls_section(
            'style_company',
            [
                'label' => esc_html__('Company Name', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'company_typography',
                'label'    => esc_html__('Typography', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-2 .bottom-content p b',
            ]
        );

        $this->add_control(
            'company_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content p b' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'company_bg_color',
            [
                'label'     => esc_html__('Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content p b' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'company_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content p b' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'company_margin',
            [
                'label'      => esc_html__('Margin', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content p b' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'company_text_decoration',
            [
                'label'     => esc_html__('Text Decoration', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    ''             => esc_html__('Default', 'ftelements'),
                    'underline'    => esc_html__('Underline', 'ftelements'),
                    'overline'     => esc_html__('Overline', 'ftelements'),
                    'line-through' => esc_html__('Line Through', 'ftelements'),
                    'none'         => esc_html__('None', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content p b' => 'text-decoration: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'company_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-2 .bottom-content p b',
            ]
        );

        $this->add_responsive_control(
            'company_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content p b' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Social List
        $this->start_controls_section(
            'style_social_list',
            [
                'label' => esc_html__('Social List', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'social_list_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content ul' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'social_list_margin',
            [
                'label'      => esc_html__('Margin', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content ul' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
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

        $this->add_control(
            'social_list_display',
            [
                'label'     => esc_html__('Display', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    'flex'         => esc_html__('Flex', 'ftelements'),
                    'inline-flex'  => esc_html__('Inline Flex', 'ftelements'),
                    'block'        => esc_html__('Block', 'ftelements'),
                    'inline-block' => esc_html__('Inline Block', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content ul' => 'display: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'social_list_align',
            [
                'label'     => esc_html__('Align Items', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    'flex-start' => esc_html__('Start', 'ftelements'),
                    'center'     => esc_html__('Center', 'ftelements'),
                    'flex-end'   => esc_html__('End', 'ftelements'),
                    'stretch'    => esc_html__('Stretch', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content ul' => 'align-items: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'social_list_flex_direction',
            [
                'label'     => esc_html__('Flex Direction', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    'row'            => esc_html__('Row', 'ftelements'),
                    'row-reverse'    => esc_html__('Row Reverse', 'ftelements'),
                    'column'         => esc_html__('Column', 'ftelements'),
                    'column-reverse' => esc_html__('Column Reverse', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content ul' => 'flex-direction: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'social_list_flex_wrap',
            [
                'label'     => esc_html__('Flex Wrap', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    'nowrap'        => esc_html__('No Wrap', 'ftelements'),
                    'wrap'          => esc_html__('Wrap', 'ftelements'),
                    'wrap-reverse'  => esc_html__('Wrap Reverse', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content ul' => 'flex-wrap: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'social_list_background',
                'label'    => esc_html__('Background', 'ftelements'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .footer-bottom-2 .bottom-content ul',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'social_list_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-2 .bottom-content ul',
            ]
        );

        $this->add_responsive_control(
            'social_list_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content ul' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'social_links_typography',
                'label'    => esc_html__('Typography', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-2 .bottom-content ul li a',
            ]
        );

        $this->start_controls_tabs('social_links_tabs');

        $this->start_controls_tab(
            'social_links_normal',
            [
                'label' => esc_html__('Normal', 'ftelements'),
            ]
        );

        $this->add_control(
            'social_links_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content ul li a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'social_links_bg_color',
            [
                'label'     => esc_html__('Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content ul li a' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'social_links_text_decoration',
            [
                'label'     => esc_html__('Text Decoration', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    ''             => esc_html__('Default', 'ftelements'),
                    'underline'    => esc_html__('Underline', 'ftelements'),
                    'overline'     => esc_html__('Overline', 'ftelements'),
                    'line-through' => esc_html__('Line Through', 'ftelements'),
                    'none'         => esc_html__('None', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content ul li a' => 'text-decoration: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'social_links_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content ul li a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'social_links_margin',
            [
                'label'      => esc_html__('Margin', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content ul li a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'social_links_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-2 .bottom-content ul li a',
            ]
        );

        $this->add_responsive_control(
            'social_links_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content ul li a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'social_links_hover',
            [
                'label' => esc_html__('Hover', 'ftelements'),
            ]
        );

        $this->add_control(
            'social_links_hover_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content ul li a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'social_links_hover_bg_color',
            [
                'label'     => esc_html__('Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content ul li a:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'social_links_hover_text_decoration',
            [
                'label'     => esc_html__('Text Decoration', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    ''             => esc_html__('Default', 'ftelements'),
                    'underline'    => esc_html__('Underline', 'ftelements'),
                    'overline'     => esc_html__('Overline', 'ftelements'),
                    'line-through' => esc_html__('Line Through', 'ftelements'),
                    'none'         => esc_html__('None', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content ul li a:hover' => 'text-decoration: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'social_links_hover_border_color',
            [
                'label'     => esc_html__('Border Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-2 .bottom-content ul li a:hover' => 'border-color: {{VALUE}};',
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
        $title_1  = ! empty( $settings['title_line_1'] ) ? $settings['title_line_1'] : 'Stay';
        $title_2  = ! empty( $settings['title_line_2'] ) ? $settings['title_line_2'] : 'connected';
        $year     = ! empty( $settings['copyright_year'] ) ? (int) $settings['copyright_year'] : date( 'Y' );
        $company  = ! empty( $settings['copyright_company'] ) ? $settings['copyright_company'] : '';
        $suffix   = ! empty( $settings['copyright_suffix'] ) ? $settings['copyright_suffix'] : '';
        $social   = ! empty( $settings['social_links'] ) ? $settings['social_links'] : [];
        ?>
        <div class="footer-bottom-2">
            <div class="container">
                <div class="footer-bottom-wrapper-2">
                    <h2 class="title split-title">
                        <?php echo esc_html( $title_1 ); ?> <br>
                        <?php echo esc_html( $title_2 ); ?>
                    </h2>
                    <div class="bottom-content wow fadeInUp" data-wow-delay=".3s">
                        <p>
                            © <?php echo esc_html( $year ); ?>
                            <?php if ( $company ) : ?>
                                <b><?php echo esc_html( $company ); ?>.</b>
                            <?php endif; ?>
                            <?php if ( $suffix ) : ?>
                                <?php echo esc_html( $suffix ); ?>
                            <?php endif; ?>
                        </p>
                        <?php if ( ! empty( $social ) ) : ?>
                            <ul>
                                <?php
                                foreach ( $social as $item ) {
                                    $link_text = isset( $item['link_text'] ) ? $item['link_text'] : '';
                                    $link_url  = isset( $item['link_url']['url'] ) ? $item['link_url']['url'] : '#';
                                    $external  = ! empty( $item['link_url']['is_external'] ) ? ' target="_blank"' : '';
                                    $nofollow  = ! empty( $item['link_url']['nofollow'] ) ? ' rel="nofollow"' : '';
                                    if ( $link_text !== '' ) {
                                        echo '<li><a href="' . esc_url( $link_url ) . '"' . $external . $nofollow . '>' . esc_html( $link_text ) . '</a></li>';
                                    }
                                }
                                ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
