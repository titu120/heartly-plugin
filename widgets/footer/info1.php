<?php

use Elementor\Group_Control_Css_Filter;
use Elementor\Repeater;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Core\Schemes\Typography;
use Elementor\Utils;

defined('ABSPATH') || die();

class FT_Footer_Info_1_Widget extends \Elementor\Widget_Base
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
        return 'ft-footer-info-1';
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
        return esc_html__('FT Footer Info 1', 'ftelements');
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

        $links_repeater = new Repeater();
        $links_repeater->add_control(
            'link_text',
            [
                'label'   => esc_html__('Link Text', 'ftelements'),
                'type'    => Controls_Manager::TEXT,
                'default' => '',
                'label_block' => true,
            ]
        );
        $links_repeater->add_control(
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
            'footer_links',
            [
                'label'       => esc_html__('Footer Links', 'ftelements'),
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $links_repeater->get_controls(),
                'default'     => [
                    [
                        'link_text' => 'Privacy policy',
                        'link_url'  => ['url' => '#'],
                    ],
                    [
                        'link_text' => 'Terms & conditions',
                        'link_url'  => ['url' => '#'],
                    ],
                ],
                'title_field' => '{{{ link_text }}}',
            ]
        );

        $this->add_control(
            'footer_brand_text',
            [
                'label'   => esc_html__('Footer Brand Text', 'ftelements'),
                'type'    => Controls_Manager::TEXT,
                'default' => 'Heartly',
                'label_block' => true,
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
                    '{{WRAPPER}} .footer-bottom' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'section_background',
                'label'    => esc_html__('Background', 'ftelements'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .footer-bottom',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'section_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom',
            ]
        );

        $this->add_responsive_control(
            'section_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom .container' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom .container' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom .container' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Wrapper
        $this->start_controls_section(
            'style_wrapper',
            [
                'label' => esc_html__('Footer Wrapper', 'ftelements'),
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
                    '{{WRAPPER}} .footer-bottom-wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'wrapper_gap',
            [
                'label'      => esc_html__('Gap Between Copyright & Links', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 200],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-wrapper' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'wrapper_display',
            [
                'label'     => esc_html__('Display', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    'flex'         => esc_html__('Flex', 'ftelements'),
                    'inline-flex'  => esc_html__('Inline Flex', 'ftelements'),
                    'block'        => esc_html__('Block', 'ftelements'),
                    'grid'         => esc_html__('Grid', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-wrapper' => 'display: {{VALUE}};',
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
                    '{{WRAPPER}} .footer-bottom-wrapper' => 'align-items: {{VALUE}};',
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
                    '{{WRAPPER}} .footer-bottom-wrapper' => 'justify-content: {{VALUE}};',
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
                    '{{WRAPPER}} .footer-bottom-wrapper' => 'text-align: {{VALUE}};',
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
                'selector' => '{{WRAPPER}} .footer-bottom-wrapper > p',
            ]
        );

        $this->add_control(
            'copyright_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-wrapper > p' => 'color: {{VALUE}};',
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
                    '{{WRAPPER}} .footer-bottom-wrapper > p' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-wrapper > p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-wrapper > p' => 'text-decoration: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Company Name (bold)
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
                'selector' => '{{WRAPPER}} .footer-bottom-wrapper > p b',
            ]
        );

        $this->add_control(
            'company_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-wrapper > p b' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'company_bg_color',
            [
                'label'     => esc_html__('Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-wrapper > p b' => 'background-color: {{VALUE}};',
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
                    '{{WRAPPER}} .footer-bottom-wrapper > p b' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-wrapper > p b' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'company_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-wrapper > p b',
            ]
        );

        $this->add_responsive_control(
            'company_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-wrapper > p b' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Footer List
        $this->start_controls_section(
            'style_footer_list',
            [
                'label' => esc_html__('Footer List', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'list_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-list' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'list_margin',
            [
                'label'      => esc_html__('Margin', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-list' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'list_gap',
            [
                'label'      => esc_html__('Gap Between Items', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 100],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .footer-list' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'list_display',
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
                    '{{WRAPPER}} .footer-list' => 'display: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'list_align',
            [
                'label'     => esc_html__('Align Items', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    'flex-start' => esc_html__('Start', 'ftelements'),
                    'center'     => esc_html__('Center', 'ftelements'),
                    'flex-end'   => esc_html__('End', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-list' => 'align-items: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'list_flex_wrap',
            [
                'label'     => esc_html__('Flex Wrap', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    'nowrap' => esc_html__('No Wrap', 'ftelements'),
                    'wrap'   => esc_html__('Wrap', 'ftelements'),
                    'wrap-reverse' => esc_html__('Wrap Reverse', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-list' => 'flex-wrap: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Footer Links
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
                'selector' => '{{WRAPPER}} .footer-list li a',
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
                    '{{WRAPPER}} .footer-list li a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'links_bg_color',
            [
                'label'     => esc_html__('Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-list li a' => 'background-color: {{VALUE}};',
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
                    '{{WRAPPER}} .footer-list li a' => 'text-decoration: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'links_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-list li a',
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
            'links_hover_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-list li a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'links_hover_bg_color',
            [
                'label'     => esc_html__('Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-list li a:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'links_hover_text_decoration',
            [
                'label'     => esc_html__('Text Decoration', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    ''          => esc_html__('Default', 'ftelements'),
                    'underline' => esc_html__('Underline', 'ftelements'),
                    'none'      => esc_html__('None', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-list li a:hover' => 'text-decoration: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'links_hover_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-list li a:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'links_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-list li a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-list li a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'links_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-list li a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Link Separator (dot)
        $this->start_controls_section(
            'style_separator',
            [
                'label' => esc_html__('Link Separator', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'separator_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-list li.dotss' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'separator_size',
            [
                'label'      => esc_html__('Size', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range'      => [
                    'px' => ['min' => 2, 'max' => 30],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .footer-list li.dotss' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'separator_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-list li.dotss' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'separator_margin',
            [
                'label'      => esc_html__('Margin', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-list li.dotss' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Brand Text Wrapper
        $this->start_controls_section(
            'style_brand_wrapper',
            [
                'label' => esc_html__('Brand Wrapper', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'brand_wrapper_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom .text-center' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'brand_wrapper_margin',
            [
                'label'      => esc_html__('Margin', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom .text-center' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'brand_wrapper_background',
                'label'    => esc_html__('Background', 'ftelements'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .footer-bottom .text-center',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'brand_wrapper_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom .text-center',
            ]
        );

        $this->add_responsive_control(
            'brand_wrapper_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom .text-center' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Brand Text
        $this->start_controls_section(
            'style_brand_text',
            [
                'label' => esc_html__('Brand Text', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'brand_typography',
                'label'    => esc_html__('Typography', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-text',
            ]
        );

        $this->add_control(
            'brand_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'brand_bg_color',
            [
                'label'     => esc_html__('Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-text' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'brand_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-text' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'brand_margin',
            [
                'label'      => esc_html__('Margin', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'brand_text_decoration',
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
                    '{{WRAPPER}} .footer-text' => 'text-decoration: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'brand_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-text',
            ]
        );

        $this->add_responsive_control(
            'brand_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-text' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
        $year    = ! empty( $settings['copyright_year'] ) ? (int) $settings['copyright_year'] : date('Y');
        $company = ! empty( $settings['copyright_company'] ) ? $settings['copyright_company'] : '';
        $suffix  = ! empty( $settings['copyright_suffix'] ) ? $settings['copyright_suffix'] : '';
        $brand   = ! empty( $settings['footer_brand_text'] ) ? $settings['footer_brand_text'] : '';
        $links   = ! empty( $settings['footer_links'] ) ? $settings['footer_links'] : [];
        ?>
        <div class="footer-bottom ">
            <div class="container">
                <div class="footer-bottom-wrapper">
                    <p class="wow fadeInUp" data-wow-delay=".3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                        © <?php echo esc_html( $year ); ?>
                        <?php if ( $company ) : ?>
                            <b><?php echo esc_html( $company ); ?></b>
                        <?php endif; ?>
                        <?php if ( $suffix ) : ?>
                            . <?php echo esc_html( $suffix ); ?>
                        <?php endif; ?>
                    </p>
                    <?php if ( ! empty( $links ) ) : ?>
                        <ul class="footer-list wow fadeInUp" data-wow-delay=".5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                            <?php
                            foreach ( $links as $index => $item ) {
                                if ( $index > 0 ) {
                                    echo '<li class="dotss"></li>';
                                }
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
            <?php if ( $brand !== '' ) : ?>
                <div class="text-center">
                    <span class="footer-text"><?php echo esc_html( $brand ); ?></span>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }
}