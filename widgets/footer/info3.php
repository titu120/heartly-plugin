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

class FT_Footer_Info_3_Widget extends \Elementor\Widget_Base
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
        return 'ft-footer-info-3';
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
        return esc_html__('FT Footer Info 3', 'ftelements');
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
                'label'       => esc_html__('Link URL', 'ftelements'),
                'type'        => Controls_Manager::URL,
                'placeholder' => '#',
                'show_external' => true,
                'default'     => [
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
                    ['link_text' => 'Home',   'link_url' => ['url' => 'index.html']],
                    ['link_text' => 'About',  'link_url' => ['url' => 'about.html']],
                    ['link_text' => 'Causes', 'link_url' => ['url' => 'causes.html']],
                    ['link_text' => 'Gallery', 'link_url' => ['url' => 'gallery.html']],
                    ['link_text' => 'Volunteer', 'link_url' => ['url' => 'volunter.html']],
                    ['link_text' => 'Stories', 'link_url' => ['url' => 'contact.html']],
                    ['link_text' => 'Contact', 'link_url' => ['url' => 'contact.html']],
                ],
                'title_field' => '{{{ link_text }}}',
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
                    '{{WRAPPER}} .footer-bottom-3' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-3' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'section_background',
                'label'    => esc_html__('Background', 'ftelements'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .footer-bottom-3',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'section_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-3',
            ]
        );

        $this->add_responsive_control(
            'section_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-3' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-3 .container' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-3 .container' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-3 .container' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'container_background',
                'label'    => esc_html__('Background', 'ftelements'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .footer-bottom-3 .container',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'container_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-3 .container',
            ]
        );

        $this->add_responsive_control(
            'container_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-3 .container' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Footer List Wrapper
        $this->start_controls_section(
            'style_footer_list',
            [
                'label' => esc_html__('Footer List Wrapper', 'ftelements'),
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
                    '{{WRAPPER}} .footer-bottom-list' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-list' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'footer_list_gap',
            [
                'label'      => esc_html__('Gap Between Nav & Copyright', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 200],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-list' => 'gap: {{SIZE}}{{UNIT}};',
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
                    'grid'        => esc_html__('Grid', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-list' => 'display: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'footer_list_align',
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
                    '{{WRAPPER}} .footer-bottom-list' => 'align-items: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'footer_list_justify',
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
                    '{{WRAPPER}} .footer-bottom-list' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'footer_list_text_align',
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
                    '{{WRAPPER}} .footer-bottom-list' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'footer_list_background',
                'label'    => esc_html__('Background', 'ftelements'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .footer-bottom-list',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'footer_list_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-list',
            ]
        );

        $this->add_responsive_control(
            'footer_list_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-list' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Links List (ul)
        $this->start_controls_section(
            'style_links_list',
            [
                'label' => esc_html__('Links List (ul)', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'ul_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-list ul' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'ul_margin',
            [
                'label'      => esc_html__('Margin', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-list ul' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'ul_gap',
            [
                'label'      => esc_html__('Gap Between Items', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range'      => [
                    'px' => ['min' => 0, 'max' => 100],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-list ul' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'ul_display',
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
                    '{{WRAPPER}} .footer-bottom-list ul' => 'display: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'ul_flex_direction',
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
                    '{{WRAPPER}} .footer-bottom-list ul' => 'flex-direction: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'ul_align_items',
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
                    '{{WRAPPER}} .footer-bottom-list ul' => 'align-items: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'ul_flex_wrap',
            [
                'label'     => esc_html__('Flex Wrap', 'ftelements'),
                'type'      => Controls_Manager::SELECT,
                'options'   => [
                    'nowrap'       => esc_html__('No Wrap', 'ftelements'),
                    'wrap'         => esc_html__('Wrap', 'ftelements'),
                    'wrap-reverse' => esc_html__('Wrap Reverse', 'ftelements'),
                ],
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-list ul' => 'flex-wrap: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'ul_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-list ul',
            ]
        );

        $this->add_responsive_control(
            'ul_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-list ul' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-list ul li' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-list ul li' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'li_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-list ul li',
            ]
        );

        $this->add_responsive_control(
            'li_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-list ul li' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Links (a)
        $this->start_controls_section(
            'style_links',
            [
                'label' => esc_html__('Links', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'links_typography',
                'label'    => esc_html__('Typography', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-list ul li a',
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
                    '{{WRAPPER}} .footer-bottom-list ul li a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'links_bg_color',
            [
                'label'     => esc_html__('Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-list ul li a' => 'background-color: {{VALUE}};',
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
                    '{{WRAPPER}} .footer-bottom-list ul li a' => 'text-decoration: {{VALUE}};',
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
                    '{{WRAPPER}} .footer-bottom-list ul li a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-list ul li a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'links_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-list ul li a',
            ]
        );

        $this->add_responsive_control(
            'links_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-list ul li a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-list ul li a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'links_bg_color_hover',
            [
                'label'     => esc_html__('Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-list ul li a:hover' => 'background-color: {{VALUE}};',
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
                    '{{WRAPPER}} .footer-bottom-list ul li a:hover' => 'text-decoration: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'links_border_color_hover',
            [
                'label'     => esc_html__('Border Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-list ul li a:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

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
                'selector' => '{{WRAPPER}} .footer-bottom-list p',
            ]
        );

        $this->add_control(
            'copyright_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-list p' => 'color: {{VALUE}};',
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
                    '{{WRAPPER}} .footer-bottom-list p' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-list p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-list p' => 'text-decoration: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'copyright_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-list p',
            ]
        );

        $this->add_responsive_control(
            'copyright_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-list p' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                'selector' => '{{WRAPPER}} .footer-bottom-list p b',
            ]
        );

        $this->add_control(
            'company_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-list p b' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'company_bg_color',
            [
                'label'     => esc_html__('Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .footer-bottom-list p b' => 'background-color: {{VALUE}};',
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
                    '{{WRAPPER}} .footer-bottom-list p b' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .footer-bottom-list p b' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'company_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .footer-bottom-list p b',
            ]
        );

        $this->add_responsive_control(
            'company_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .footer-bottom-list p b' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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

        ?>





        <div class="footer-bottom-3">
            <div class="container">
                <div class="footer-bottom-list">
                    <?php if (!empty($settings['footer_links'])) : ?>
                    <ul class="wow fadeInUp" data-wow-delay=".3s">
                        <?php foreach ($settings['footer_links'] as $item) :
                            $link_url = !empty($item['link_url']['url']) ? $item['link_url']['url'] : '#';
                            $target   = !empty($item['link_url']['is_external']) ? ' target="_blank"' : '';
                            $nofollow = !empty($item['link_url']['nofollow']) ? ' rel="nofollow"' : '';
                            $text     = !empty($item['link_text']) ? $item['link_text'] : '';
                            if ($text === '') continue;
                        ?>
                        <li>
                            <a href="<?php echo esc_url($link_url); ?>"<?php echo $target . $nofollow; ?>><?php echo esc_html($text); ?></a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                    <p class="wow fadeInUp" data-wow-delay=".5s">
                        © <?php echo esc_html((int) $settings['copyright_year']); ?> copyright <b><?php echo esc_html($settings['copyright_company']); ?></b>
                    </p>
                </div>
            </div>
        </div>








<?php
    }
} ?>