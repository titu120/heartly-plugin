<?php

use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Repeater;
use Elementor\Controls_Manager;
use Elementor\Utils;

defined('ABSPATH') || die();

class FT_Banner_5_Widget extends \Elementor\Widget_Base
{

    public function get_name()
    {
        return 'ft-banner5';
    }

    public function get_title()
    {
        return esc_html__('FT Banner 5', 'ftelements');
    }

    public function get_icon()
    {
        return 'tp-icon';
    }

    public function get_categories()
    {
        return ['pielements_category'];
    }

    protected function register_controls()
    {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Content', 'ftelements'),
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'ftelements'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'rows' => 3,
                'default' => __('Be the reason someone <span>smiles</span> from today', 'ftelements'),
            ]
        );

        $repeater->add_control(
            'description',
            [
                'label' => esc_html__('Description', 'ftelements'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'rows' => 3,
                'default' => esc_html__('Your generous support helps us provide vital resources, ensures every child can thrive.', 'ftelements'),
            ]
        );

        $repeater->add_control(
            'btn_text',
            [
                'label' => esc_html__('Button Text', 'ftelements'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Donate now', 'ftelements'),
            ]
        );

        $repeater->add_control(
            'btn_link',
            [
                'label' => esc_html__('Button Link', 'ftelements'),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => ['url' => '#'],
            ]
        );

        $repeater->add_control(
            'btn_icon',
            [
                'label' => esc_html__('Button Icon', 'ftelements'),
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fa-sharp fa-solid fa-heart',
                    'library' => 'solid',
                ],
            ]
        );

        $repeater->add_control(
            'image',
            [
                'label' => esc_html__('Slide Image', 'ftelements'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'banner_list',
            [
                'label' => esc_html__('Banner Items', 'ftelements'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'title' => esc_html__('Slide 1: Help Others', 'ftelements'),
                        'description' => esc_html__('Your generous support helps us provide vital resources.', 'ftelements'),
                    ],
                    [
                        'title' => esc_html__('Slide 2: Change Lives', 'ftelements'),
                        'description' => esc_html__('Every donation makes a difference in someone\'s life.', 'ftelements'),
                    ],
                ],
                'title_field' => '{{{ title }}}',
            ]
        );



        $this->add_control(
            'show_shape',
            [
                'label' => esc_html__('Show Bottom Shape', 'ftelements'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Show', 'ftelements'),
                'label_off' => esc_html__('Hide', 'ftelements'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'shape_image',
            [
                'label' => esc_html__('Shape Image', 'ftelements'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'condition' => [
                    'show_shape' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Tab
        $this->start_controls_section(
            'section_style_content',
            [
                'label' => esc_html__('Style', 'ftelements'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__('Title Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .hero-content h1' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .hero-content h1',
            ]
        );

        $this->add_control(
            'desc_color',
            [
                'label' => esc_html__('Description Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .hero-content p' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'desc_typography',
                'selector' => '{{WRAPPER}} .hero-content p',
            ]
        );

        $this->add_control(
            'section_bg_color',
            [
                'label' => esc_html__('Section Background Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#0C1D24',
            ]
        );

        $this->add_control(
            'title_span_color',
            [
                'label' => esc_html__('Title Span Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .hero-content h1 span' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_spacing',
            [
                'label' => esc_html__('Title Spacing', 'ftelements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 100],
                    'em' => ['min' => 0, 'max' => 5],
                    'rem' => ['min' => 0, 'max' => 5],
                ],
                'selectors' => [
                    '{{WRAPPER}} .hero-content h1' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'desc_spacing',
            [
                'label' => esc_html__('Description Spacing', 'ftelements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 100],
                    'em' => ['min' => 0, 'max' => 5],
                    'rem' => ['min' => 0, 'max' => 5],
                ],
                'selectors' => [
                    '{{WRAPPER}} .hero-content p' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Tab - Section
        $this->start_controls_section(
            'section_style_section',
            [
                'label' => esc_html__('Section', 'ftelements'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'section_min_height',
            [
                'label' => esc_html__('Min Height', 'ftelements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'vh'],
                'range' => [
                    'px' => ['min' => 200, 'max' => 1200],
                    'vh' => ['min' => 30, 'max' => 100],
                ],
                'selectors' => [
                    '{{WRAPPER}} .showcase-slider-wrappper' => 'min-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'section_padding',
            [
                'label' => esc_html__('Padding', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem', '%'],
                'selectors' => [
                    '{{WRAPPER}} .showcase-slider-wrappper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'section_margin',
            [
                'label' => esc_html__('Margin', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem', '%'],
                'selectors' => [
                    '{{WRAPPER}} .showcase-slider-wrappper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'section_border',
                'selector' => '{{WRAPPER}} .showcase-slider-wrappper',
            ]
        );

        $this->add_responsive_control(
            'section_border_radius',
            [
                'label' => esc_html__('Border Radius', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem', '%'],
                'selectors' => [
                    '{{WRAPPER}} .showcase-slider-wrappper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Tab - Button
        $this->start_controls_section(
            'section_style_button',
            [
                'label' => esc_html__('Button', 'ftelements'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'btn_color',
            [
                'label' => esc_html__('Text Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .hero-content .theme-btn' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'btn_hover_color',
            [
                'label' => esc_html__('Text Hover Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .hero-content .theme-btn:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'btn_bg_color',
            [
                'label' => esc_html__('Background Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .hero-content .theme-btn' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'btn_bg_hover_color',
            [
                'label' => esc_html__('Background Hover Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .hero-content .theme-btn:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'btn_typography',
                'selector' => '{{WRAPPER}} .hero-content .theme-btn',
            ]
        );

        $this->add_responsive_control(
            'btn_padding',
            [
                'label' => esc_html__('Padding', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .hero-content .theme-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'btn_margin',
            [
                'label' => esc_html__('Margin', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .hero-content .theme-btn' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'btn_border',
                'selector' => '{{WRAPPER}} .hero-content .theme-btn',
            ]
        );

        $this->add_responsive_control(
            'btn_border_radius',
            [
                'label' => esc_html__('Border Radius', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem', '%'],
                'selectors' => [
                    '{{WRAPPER}} .hero-content .theme-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'btn_spacing',
            [
                'label' => esc_html__('Button Block Spacing', 'ftelements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 100],
                    'em' => ['min' => 0, 'max' => 5],
                    'rem' => ['min' => 0, 'max' => 5],
                ],
                'selectors' => [
                    '{{WRAPPER}} .hero-button' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'btn_icon_color',
            [
                'label' => esc_html__('Icon Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .hero-content .theme-btn i' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'btn_icon_hover_color',
            [
                'label' => esc_html__('Icon Hover Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .hero-content .theme-btn:hover i' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'btn_icon_spacing',
            [
                'label' => esc_html__('Icon Spacing', 'ftelements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 30],
                    'em' => ['min' => 0, 'max' => 2],
                ],
                'selectors' => [
                    '{{WRAPPER}} .hero-content .theme-btn i' => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Tab - Arrows
        $this->start_controls_section(
            'section_style_arrows',
            [
                'label' => esc_html__('Arrows', 'ftelements'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'arrow_color',
            [
                'label' => esc_html__('Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .tp-hero-7-slider-arrow button' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'arrow_hover_color',
            [
                'label' => esc_html__('Hover Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .tp-hero-7-slider-arrow button:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'arrow_bg_color',
            [
                'label' => esc_html__('Background Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .tp-hero-7-slider-arrow button' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'arrow_bg_hover_color',
            [
                'label' => esc_html__('Background Hover Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .tp-hero-7-slider-arrow button:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'arrow_size',
            [
                'label' => esc_html__('Size', 'ftelements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range' => [
                    'px' => ['min' => 20, 'max' => 80],
                    'em' => ['min' => 1, 'max' => 4],
                ],
                'selectors' => [
                    '{{WRAPPER}} .tp-hero-7-slider-arrow button' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'arrow_padding',
            [
                'label' => esc_html__('Padding', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .tp-hero-7-slider-arrow button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'arrow_border',
                'selector' => '{{WRAPPER}} .tp-hero-7-slider-arrow button',
            ]
        );

        $this->add_responsive_control(
            'arrow_border_radius',
            [
                'label' => esc_html__('Border Radius', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem', '%'],
                'selectors' => [
                    '{{WRAPPER}} .tp-hero-7-slider-arrow button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'arrow_gap',
            [
                'label' => esc_html__('Gap Between Arrows', 'ftelements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 60],
                    'em' => ['min' => 0, 'max' => 4],
                ],
                'selectors' => [
                    '{{WRAPPER}} .tp-hero-7-slider-arrow' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Tab - Pagination
        $this->start_controls_section(
            'section_style_pagination',
            [
                'label' => esc_html__('Pagination Dots', 'ftelements'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'dot_color',
            [
                'label' => esc_html__('Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination-bullet' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'dot_active_color',
            [
                'label' => esc_html__('Active Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination-bullet-active' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'dot_size',
            [
                'label' => esc_html__('Size', 'ftelements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 4, 'max' => 24],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination-bullet' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'dot_spacing',
            [
                'label' => esc_html__('Spacing', 'ftelements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 30],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination-bullet:not(:last-child)' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'dot_position_bottom',
            [
                'label' => esc_html__('Position Bottom', 'ftelements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', '%'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 100],
                    'em' => ['min' => 0, 'max' => 6],
                    '%' => ['min' => 0, 'max' => 20],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination' => 'bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Tab - Slide
        $this->start_controls_section(
            'section_style_slide',
            [
                'label' => esc_html__('Slide', 'ftelements'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'slide_padding_top',
            [
                'label' => esc_html__('Padding Top', 'ftelements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 300],
                    'em' => ['min' => 0, 'max' => 20],
                    'rem' => ['min' => 0, 'max' => 20],
                ],
                'selectors' => [
                    '{{WRAPPER}} .hero-5' => 'padding-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'slide_padding_bottom',
            [
                'label' => esc_html__('Padding Bottom', 'ftelements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 300],
                    'em' => ['min' => 0, 'max' => 20],
                    'rem' => ['min' => 0, 'max' => 20],
                ],
                'selectors' => [
                    '{{WRAPPER}} .hero-5' => 'padding-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'slide_padding_left',
            [
                'label' => esc_html__('Padding Left', 'ftelements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 200],
                    'em' => ['min' => 0, 'max' => 15],
                    'rem' => ['min' => 0, 'max' => 15],
                ],
                'selectors' => [
                    '{{WRAPPER}} .hero-5' => 'padding-left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'slide_padding_right',
            [
                'label' => esc_html__('Padding Right', 'ftelements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 200],
                    'em' => ['min' => 0, 'max' => 15],
                    'rem' => ['min' => 0, 'max' => 15],
                ],
                'selectors' => [
                    '{{WRAPPER}} .hero-5' => 'padding-right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'slide_overlay_color',
            [
                'label' => esc_html__('Overlay Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-slide' => 'position: relative;',
                    '{{WRAPPER}} .swiper-slide::after' => 'content: ""; position: absolute; inset: 0; background-color: {{VALUE}}; pointer-events: none;',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Tab - Content Wrapper
        $this->start_controls_section(
            'section_style_content_wrapper',
            [
                'label' => esc_html__('Content Wrapper', 'ftelements'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'content_wrapper_padding',
            [
                'label' => esc_html__('Padding', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem', '%'],
                'selectors' => [
                    '{{WRAPPER}} .hero-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'content_wrapper_margin',
            [
                'label' => esc_html__('Margin', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem', '%'],
                'selectors' => [
                    '{{WRAPPER}} .hero-content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'content_wrapper_width',
            [
                'label' => esc_html__('Max Width', 'ftelements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em'],
                'range' => [
                    'px' => ['min' => 200, 'max' => 1200],
                    '%' => ['min' => 20, 'max' => 100],
                    'em' => ['min' => 20, 'max' => 80],
                ],
                'selectors' => [
                    '{{WRAPPER}} .hero-content' => 'max-width: {{SIZE}}{{UNIT}}; margin-left: auto; margin-right: auto;',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'content_wrapper_border',
                'selector' => '{{WRAPPER}} .hero-content',
            ]
        );

        $this->add_responsive_control(
            'content_wrapper_border_radius',
            [
                'label' => esc_html__('Border Radius', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', 'rem', '%'],
                'selectors' => [
                    '{{WRAPPER}} .hero-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Tab - Bottom Shape
        $this->start_controls_section(
            'section_style_shape',
            [
                'label' => esc_html__('Bottom Shape', 'ftelements'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_shape' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'shape_height',
            [
                'label' => esc_html__('Height', 'ftelements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', '%'],
                'range' => [
                    'px' => ['min' => 20, 'max' => 300],
                    'em' => ['min' => 1, 'max' => 20],
                    '%' => ['min' => 5, 'max' => 50],
                ],
                'selectors' => [
                    '{{WRAPPER}} .hero-line img' => 'height: {{SIZE}}{{UNIT}}; object-fit: cover;',
                ],
            ]
        );

        $this->add_responsive_control(
            'shape_opacity',
            [
                'label' => esc_html__('Opacity', 'ftelements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [],
                'range' => [
                    '' => ['min' => 0, 'max' => 1, 'step' => 0.05],
                ],
                'selectors' => [
                    '{{WRAPPER}} .hero-line img' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'shape_bottom',
            [
                'label' => esc_html__('Position Bottom', 'ftelements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', '%'],
                'range' => [
                    'px' => ['min' => -100, 'max' => 100],
                    'em' => ['min' => -6, 'max' => 6],
                    '%' => ['min' => -20, 'max' => 0],
                ],
                'selectors' => [
                    '{{WRAPPER}} .hero-line' => 'bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $banner_list = $settings['banner_list'];
        $widget_id = $this->get_id();

        if (empty($banner_list)) {
            return;
        }

        ?>
        <div id="ft-banner5-<?php echo esc_attr($widget_id); ?>" class="showcase-slider-wrappper p-relative"
            data-bg-color="<?php echo esc_attr($settings['section_bg_color']); ?>"
            style="background-color: <?php echo esc_attr($settings['section_bg_color']); ?> !important; min-height: 800px;">

            <div class="swiper-container swiper ft-banner5-active" style="height: 100%;">
                <div class="swiper-wrapper">
                    <?php
                    foreach ($banner_list as $item) {
                        $btn_url = !empty($item['btn_link']['url']) ? $item['btn_link']['url'] : '#';
                        $target = $item['btn_link']['is_external'] ? ' target="_blank"' : '';
                        $nofollow = $item['btn_link']['nofollow'] ? ' rel="nofollow"' : '';
                        $img_url = !empty($item['image']['url']) ? $item['image']['url'] : '';
                        ?>
                        <div class="swiper-slide"
                            style="height: 100%; background-image: url(<?php echo esc_url($img_url); ?>); background-size: cover; background-position: center;">
                            <div class="hero-5"
                                style="height: 100%; padding-top: 150px; padding-bottom: 150px; display: flex; align-items: center;">
                                <div class="container text-center">
                                    <div class="hero-content">
                                        <?php if (!empty($item['title'])): ?>
                                            <h1><?php echo wp_kses_post($item['title']); ?></h1>
                                        <?php endif; ?>
                                        <?php if (!empty($item['description'])): ?>
                                            <p><?php echo wp_kses_post($item['description']); ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($item['btn_text'])): ?>
                                            <?php
                                            $btn_icon = !empty($item['btn_icon']['value']) ? $item['btn_icon'] : (isset($banner_list[0]['btn_icon']) && !empty($banner_list[0]['btn_icon']['value']) ? $banner_list[0]['btn_icon'] : null);
                                            ?>
                                            <div class="hero-button">
                                                <a href="<?php echo esc_url($btn_url); ?>" <?php echo $target . $nofollow; ?>
                                                    class="theme-btn">
                                                    <?php echo esc_html($item['btn_text']); ?>
                                                    <?php if ($btn_icon): ?>
                                                        <?php \Elementor\Icons_Manager::render_icon($btn_icon, ['aria-hidden' => 'true']); ?>
                                                    <?php endif; ?>
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                </div>

                <!-- Navigation Arrows -->
                <div class="tp-hero-7-slider-arrow">
                    <button class="tp-hero-prev"><i class="fa-regular fa-arrow-left"></i></button>
                    <button class="tp-hero-next"><i class="fa-regular fa-arrow-right"></i></button>
                </div>

                <!-- Pagination Dots -->
                <div class="tp-slider-dot swiper-pagination"></div>
            </div>

            <?php if ($settings['show_shape'] === 'yes' && !empty($settings['shape_image']['url'])): ?>
                <div class="hero-line" style="position: absolute; bottom: 0; left: 0; width: 100%; z-index: 10;">
                    <img src="<?php echo esc_url($settings['shape_image']['url']); ?>" alt="shape"
                        style="width: 100%; display: block; clip-path: inset(3px 0 0 0); -webkit-clip-path: inset(3px 0 0 0);">
                </div>
            <?php endif; ?>

        </div>

        <script>
        (function($) {
            'use strict';
            
            // Initialize banner slider for this widget instance
            function initBanner5Slider() {
                var sliderSelector = '#ft-banner5-<?php echo esc_js($widget_id); ?> .ft-banner5-active';
                var $slider = $(sliderSelector);
                
                if ($slider.length > 0 && typeof Swiper !== 'undefined') {
                    // Destroy existing instance if any
                    if ($slider[0].swiper) {
                        $slider[0].swiper.destroy(true, true);
                    }
                    
                    // Initialize new Swiper instance
                    var bannerSlider = new Swiper($slider[0], {
                        direction: "horizontal",
                        loop: true,
                        speed: 1000,
                        autoplay: {
                            delay: 5000,
                            disableOnInteraction: false,
                        },
                        effect: 'fade',
                        fadeEffect: {
                            crossFade: true
                        },
                        navigation: {
                            nextEl: '#ft-banner5-<?php echo esc_js($widget_id); ?> .tp-hero-next',
                            prevEl: '#ft-banner5-<?php echo esc_js($widget_id); ?> .tp-hero-prev',
                        },
                        pagination: {
                            el: '#ft-banner5-<?php echo esc_js($widget_id); ?> .swiper-pagination',
                            clickable: true,
                        },
                    });
                }
            }
            
            // Initialize on document ready (for frontend)
            $(document).ready(function() {
                initBanner5Slider();
            });
            
            // Initialize for Elementor editor/preview mode
            if (typeof elementorFrontend !== 'undefined') {
                elementorFrontend.hooks.addAction('frontend/element_ready/ft-banner5.default', function($scope) {
                    var sliderSelector = $scope.find('.ft-banner5-active');
                    
                    if (sliderSelector.length > 0 && typeof Swiper !== 'undefined') {
                        // Destroy existing instance if any
                        if (sliderSelector[0].swiper) {
                            sliderSelector[0].swiper.destroy(true, true);
                        }
                        
                        // Initialize new Swiper instance
                        var bannerSlider = new Swiper(sliderSelector[0], {
                            direction: "horizontal",
                            loop: true,
                            speed: 1000,
                            autoplay: {
                                delay: 5000,
                                disableOnInteraction: false,
                            },
                            effect: 'fade',
                            fadeEffect: {
                                crossFade: true
                            },
                            navigation: {
                                nextEl: $scope.find('.tp-hero-next').length > 0 ? $scope.find('.tp-hero-next')[0] : null,
                                prevEl: $scope.find('.tp-hero-prev').length > 0 ? $scope.find('.tp-hero-prev')[0] : null,
                            },
                            pagination: {
                                el: $scope.find('.swiper-pagination').length > 0 ? $scope.find('.swiper-pagination')[0] : null,
                                clickable: true,
                            },
                        });
                    }
                });
            }
        })(jQuery);
        </script>
        <?php
    }
}
