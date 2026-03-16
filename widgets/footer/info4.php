<?php

use Elementor\Repeater;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;

defined('ABSPATH') || die();

class FT_Footer_Info_4_Widget extends \Elementor\Widget_Base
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
        return 'ft-footer-info-4';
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
        return esc_html__('FT Footer Info 4', 'ftelements');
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
                'default'     => 'Heartly.',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'copyright_suffix',
            [
                'label'       => esc_html__('Copyright Suffix', 'ftelements'),
                'type'        => Controls_Manager::TEXT,
                'default'     => 'All Rights Reserved.',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'facebook_url',
            [
                'label'         => esc_html__('Facebook URL', 'ftelements'),
                'type'          => Controls_Manager::URL,
                'placeholder'   => '#',
                'show_external' => true,
                'default'       => ['url' => '#', 'is_external' => false, 'nofollow' => false],
            ]
        );

        $this->add_control(
            'twitter_url',
            [
                'label'         => esc_html__('Twitter URL', 'ftelements'),
                'type'          => Controls_Manager::URL,
                'placeholder'   => '#',
                'show_external' => true,
                'default'       => ['url' => '#', 'is_external' => false, 'nofollow' => false],
            ]
        );

        $this->add_control(
            'vimeo_url',
            [
                'label'         => esc_html__('Vimeo URL', 'ftelements'),
                'type'          => Controls_Manager::URL,
                'placeholder'   => '#',
                'show_external' => true,
                'default'       => ['url' => '#', 'is_external' => false, 'nofollow' => false],
            ]
        );

        $this->add_control(
            'pinterest_url',
            [
                'label'         => esc_html__('Pinterest URL', 'ftelements'),
                'type'          => Controls_Manager::URL,
                'placeholder'   => '#',
                'show_external' => true,
                'default'       => ['url' => '#', 'is_external' => false, 'nofollow' => false],
            ]
        );

        $links_repeater = new Repeater();
        $links_repeater->add_control(
            'link_text',
            [
                'label'       => esc_html__('Link Text', 'ftelements'),
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            ]
        );
        $links_repeater->add_control(
            'link_url',
            [
                'label'         => esc_html__('Link URL', 'ftelements'),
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
            'footer_links',
            [
                'label'       => esc_html__('Footer Links', 'ftelements'),
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $links_repeater->get_controls(),
                'default'     => [
                    ['link_text' => 'Privacy policy', 'link_url' => ['url' => 'contact.html']],
                    ['link_text' => 'Terms & conditions', 'link_url' => ['url' => 'contact.html']],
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
                    '{{WRAPPER}} .footer-bottom-4' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-4' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'section_background',
                'label'    => esc_html__('Background', 'ftelements'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .footer-bottom-4',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'section_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-4',
            ]
        );

        $this->add_responsive_control(
            'section_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-4' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-4 .container' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-4 .container' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-4 .container' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'container_background',
                'label'    => esc_html__('Background', 'ftelements'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .footer-bottom-4 .container',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'container_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-4 .container',
            ]
        );

        $this->add_responsive_control(
            'container_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-4 .container' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-wrapper-4' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-wrapper-4' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'wrapper_gap',
            [
                'label'      => esc_html__('Gap Between Elements', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 200],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-wrapper-4' => 'gap: {{SIZE}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-wrapper-4' => 'display: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'wrapper_flex_direction',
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
                    '{{WRAPPER}} .footer-bottom-wrapper-4' => 'flex-direction: {{VALUE}};',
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
                    '{{WRAPPER}} .footer-bottom-wrapper-4' => 'align-items: {{VALUE}};',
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
                    '{{WRAPPER}} .footer-bottom-wrapper-4' => 'justify-content: {{VALUE}};',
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
                    '{{WRAPPER}} .footer-bottom-wrapper-4' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'wrapper_flex_wrap',
            [
                'label'     => esc_html__('Flex Wrap', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    'nowrap'       => esc_html__('No Wrap', 'ftelements'),
                    'wrap'         => esc_html__('Wrap', 'ftelements'),
                    'wrap-reverse' => esc_html__('Wrap Reverse', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-wrapper-4' => 'flex-wrap: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'wrapper_background',
                'label'    => esc_html__('Background', 'ftelements'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .footer-bottom-wrapper-4',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'wrapper_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-wrapper-4',
            ]
        );

        $this->add_responsive_control(
            'wrapper_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-wrapper-4' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                'selector' => '{{WRAPPER}} .footer-bottom-wrapper-4 > p',
            ]
        );

        $this->add_control(
            'copyright_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-wrapper-4 > p' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'copyright_bg_color',
            [
                'label'     => esc_html__('Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-wrapper-4 > p' => 'background-color: {{VALUE}};',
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
                    '{{WRAPPER}} .footer-bottom-wrapper-4 > p' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-wrapper-4 > p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-wrapper-4 > p' => 'text-decoration: {{VALUE}};',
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
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-wrapper-4 > p' => 'text-transform: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'copyright_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-wrapper-4 > p',
            ]
        );

        $this->add_responsive_control(
            'copyright_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-wrapper-4 > p' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Company Name (span)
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
                'selector' => '{{WRAPPER}} .footer-bottom-wrapper-4 > p span',
            ]
        );

        $this->add_control(
            'company_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-wrapper-4 > p span' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'company_bg_color',
            [
                'label'     => esc_html__('Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-wrapper-4 > p span' => 'background-color: {{VALUE}};',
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
                    '{{WRAPPER}} .footer-bottom-wrapper-4 > p span' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-wrapper-4 > p span' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-wrapper-4 > p span' => 'text-decoration: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'company_text_transform',
            [
                'label'     => esc_html__('Text Transform', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    ''           => esc_html__('Default', 'ftelements'),
                    'uppercase'  => esc_html__('Uppercase', 'ftelements'),
                    'lowercase'  => esc_html__('Lowercase', 'ftelements'),
                    'capitalize' => esc_html__('Capitalize', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-wrapper-4 > p span' => 'text-transform: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'company_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-wrapper-4 > p span',
            ]
        );

        $this->add_responsive_control(
            'company_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-wrapper-4 > p span' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Social Icons
        $this->start_controls_section(
            'style_social',
            [
                'label' => esc_html__('Social Icons', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'social_icon_size',
            [
                'label'      => esc_html__('Icon Size', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 100],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-4 .social-icon a i' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'social_gap',
            [
                'label'      => esc_html__('Gap Between Icons', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 100],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-4 .social-icon' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'social_wrapper_padding',
            [
                'label'      => esc_html__('Wrapper Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-4 .social-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'social_wrapper_margin',
            [
                'label'      => esc_html__('Wrapper Margin', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-4 .social-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('social_tabs');

        $this->start_controls_tab(
            'social_normal',
            [
                'label' => esc_html__('Normal', 'ftelements'),
            ]
        );

        $this->add_control(
            'social_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-4 .social-icon a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'social_bg_color',
            [
                'label'     => esc_html__('Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-4 .social-icon a' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'social_link_padding',
            [
                'label'      => esc_html__('Link Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-4 .social-icon a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'social_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-4 .social-icon a',
            ]
        );

        $this->add_responsive_control(
            'social_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-4 .social-icon a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'social_hover',
            [
                'label' => esc_html__('Hover', 'ftelements'),
            ]
        );

        $this->add_control(
            'social_color_hover',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-4 .social-icon a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'social_bg_color_hover',
            [
                'label'     => esc_html__('Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-4 .social-icon a:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'social_border_color_hover',
            [
                'label'     => esc_html__('Border Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-4 .social-icon a:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'social_wrapper_background',
                'label'    => esc_html__('Wrapper Background', 'ftelements'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .footer-bottom-4 .social-icon',
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'social_wrapper_border',
                'label'    => esc_html__('Wrapper Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-4 .social-icon',
            ]
        );

        $this->add_responsive_control(
            'social_wrapper_border_radius',
            [
                'label'      => esc_html__('Wrapper Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-4 .social-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Footer List (ul)
        $this->start_controls_section(
            'style_footer_list',
            [
                'label' => esc_html__('Footer List (ul)', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'footer_list_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-4 .footer-list' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'footer_list_margin',
            [
                'label'      => esc_html__('Margin', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-4 .footer-list' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'footer_list_gap',
            [
                'label'      => esc_html__('Gap Between Items', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 100],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-4 .footer-list' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'footer_list_display',
            [
                'label'     => esc_html__('Display', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    'flex'        => esc_html__('Flex', 'ftelements'),
                    'inline-flex' => esc_html__('Inline Flex', 'ftelements'),
                    'block'       => esc_html__('Block', 'ftelements'),
                    'inline-block'=> esc_html__('Inline Block', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-4 .footer-list' => 'display: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'footer_list_flex_direction',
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
                    '{{WRAPPER}} .footer-bottom-4 .footer-list' => 'flex-direction: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'footer_list_align_items',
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
                    '{{WRAPPER}} .footer-bottom-4 .footer-list' => 'align-items: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'footer_list_flex_wrap',
            [
                'label'     => esc_html__('Flex Wrap', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    'nowrap'       => esc_html__('No Wrap', 'ftelements'),
                    'wrap'         => esc_html__('Wrap', 'ftelements'),
                    'wrap-reverse' => esc_html__('Wrap Reverse', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-4 .footer-list' => 'flex-wrap: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'footer_list_background',
                'label'    => esc_html__('Background', 'ftelements'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .footer-bottom-4 .footer-list',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'footer_list_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-4 .footer-list',
            ]
        );

        $this->add_responsive_control(
            'footer_list_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-4 .footer-list' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: List Items (li)
        $this->start_controls_section(
            'style_list_items',
            [
                'label' => esc_html__('List Items (li)', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'li_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-4 .footer-list li' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'li_margin',
            [
                'label'      => esc_html__('Margin', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-4 .footer-list li' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'li_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-4 .footer-list li',
            ]
        );

        $this->add_responsive_control(
            'li_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-4 .footer-list li' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'dot_heading',
            [
                'label'     => esc_html__('Dot Separator', 'ftelements'),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'dot_size',
            [
                'label'      => esc_html__('Dot Size', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 30],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-4 .footer-list li.dotss' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'dot_color',
            [
                'label'     => esc_html__('Dot Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-4 .footer-list li.dotss' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'dot_margin',
            [
                'label'      => esc_html__('Dot Margin', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-4 .footer-list li.dotss' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Footer Links (a)
        $this->start_controls_section(
            'style_links',
            [
                'label' => esc_html__('Footer Links', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'links_typography',
                'label'    => esc_html__('Typography', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-4 .footer-list li a',
            ]
        );

        $this->start_controls_tabs('links_tabs');

        $this->start_controls_tab(
            'links_normal',
            [
                'label' => esc_html__('Normal', 'ftelements'),
            ]
        );

        $this->add_control(
            'links_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-4 .footer-list li a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'links_bg_color',
            [
                'label'     => esc_html__('Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-4 .footer-list li a' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'links_text_decoration',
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
                    '{{WRAPPER}} .footer-bottom-4 .footer-list li a' => 'text-decoration: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'links_text_transform',
            [
                'label'     => esc_html__('Text Transform', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    ''           => esc_html__('Default', 'ftelements'),
                    'uppercase'  => esc_html__('Uppercase', 'ftelements'),
                    'lowercase'  => esc_html__('Lowercase', 'ftelements'),
                    'capitalize' => esc_html__('Capitalize', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-4 .footer-list li a' => 'text-transform: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'links_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-4 .footer-list li a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'links_margin',
            [
                'label'      => esc_html__('Margin', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-4 .footer-list li a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'links_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-4 .footer-list li a',
            ]
        );

        $this->add_responsive_control(
            'links_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-4 .footer-list li a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'links_hover',
            [
                'label' => esc_html__('Hover', 'ftelements'),
            ]
        );

        $this->add_control(
            'links_color_hover',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-4 .footer-list li a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'links_bg_color_hover',
            [
                'label'     => esc_html__('Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-4 .footer-list li a:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'links_text_decoration_hover',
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
                    '{{WRAPPER}} .footer-bottom-4 .footer-list li a:hover' => 'text-decoration: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'links_border_color_hover',
            [
                'label'     => esc_html__('Border Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-4 .footer-list li a:hover' => 'border-color: {{VALUE}};',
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

        $year    = ! empty( $settings['copyright_year'] ) ? $settings['copyright_year'] : date( 'Y' );
        $company = ! empty( $settings['copyright_company'] ) ? $settings['copyright_company'] : 'Heartly.';
        $suffix  = ! empty( $settings['copyright_suffix'] ) ? $settings['copyright_suffix'] : 'All Rights Reserved.';

        $fb_url       = ! empty( $settings['facebook_url']['url'] ) ? $settings['facebook_url']['url'] : '#';
        $fb_ext       = ! empty( $settings['facebook_url']['is_external'] ) ? ' target="_blank"' : '';
        $fb_nofollow  = ! empty( $settings['facebook_url']['nofollow'] ) ? ' rel="nofollow"' : '';

        $tw_url       = ! empty( $settings['twitter_url']['url'] ) ? $settings['twitter_url']['url'] : '#';
        $tw_ext       = ! empty( $settings['twitter_url']['is_external'] ) ? ' target="_blank"' : '';
        $tw_nofollow  = ! empty( $settings['twitter_url']['nofollow'] ) ? ' rel="nofollow"' : '';

        $vi_url       = ! empty( $settings['vimeo_url']['url'] ) ? $settings['vimeo_url']['url'] : '#';
        $vi_ext       = ! empty( $settings['vimeo_url']['is_external'] ) ? ' target="_blank"' : '';
        $vi_nofollow  = ! empty( $settings['vimeo_url']['nofollow'] ) ? ' rel="nofollow"' : '';

        $pin_url      = ! empty( $settings['pinterest_url']['url'] ) ? $settings['pinterest_url']['url'] : '#';
        $pin_ext      = ! empty( $settings['pinterest_url']['is_external'] ) ? ' target="_blank"' : '';
        $pin_nofollow = ! empty( $settings['pinterest_url']['nofollow'] ) ? ' rel="nofollow"' : '';

        $footer_links = ! empty( $settings['footer_links'] ) ? $settings['footer_links'] : [];
        ?>

        <div class="footer-bottom-4">
            <div class="container">
                <div class="footer-bottom-wrapper-4 wow fadeInUp" data-wow-delay=".3s">
                    <p>
                        © <?php echo esc_html( $year ); ?> <span><?php echo esc_html( $company ); ?></span> <?php echo esc_html( $suffix ); ?>
                    </p>
                    <div class="social-icon d-flex align-items-center">
                        <a href="<?php echo esc_url( $fb_url ); ?>"<?php echo $fb_ext . $fb_nofollow; ?>><i class="fab fa-facebook-f"></i></a>
                        <a href="<?php echo esc_url( $tw_url ); ?>"<?php echo $tw_ext . $tw_nofollow; ?>><i class="fab fa-twitter"></i></a>
                        <a href="<?php echo esc_url( $vi_url ); ?>"<?php echo $vi_ext . $vi_nofollow; ?>><i class="fab fa-vimeo-v"></i></a>
                        <a href="<?php echo esc_url( $pin_url ); ?>"<?php echo $pin_ext . $pin_nofollow; ?>><i class="fab fa-pinterest-p"></i></a>
                    </div>
                    <ul class="footer-list">
                        <?php
                        foreach ( $footer_links as $index => $item ) {
                            if ( $index > 0 ) {
                                echo '<li class="dotss"></li>';
                            }
                            $link_url   = ! empty( $item['link_url']['url'] ) ? $item['link_url']['url'] : '#';
                            $target     = ! empty( $item['link_url']['is_external'] ) ? ' target="_blank"' : '';
                            $nofollow   = ! empty( $item['link_url']['nofollow'] ) ? ' rel="nofollow"' : '';
                            $link_text  = ! empty( $item['link_text'] ) ? $item['link_text'] : '';
                            ?>
                            <li>
                                <a href="<?php echo esc_url( $link_url ); ?>"<?php echo $target . $nofollow; ?>><?php echo esc_html( $link_text ); ?></a>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </div>








<?php
    }
} ?>