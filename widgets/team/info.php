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

class FT_Team_Info_Widget extends \Elementor\Widget_Base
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
        return 'ft-team-info';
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
        return esc_html__('FT Team Info', 'ftelements');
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
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'sub_title',
            [
                'label' => esc_html__('Sub Title', 'ftelements'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Senior Officer', 'ftelements'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'ftelements'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Robert Allison', 'ftelements'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'description',
            [
                'label' => esc_html__('Description', 'ftelements'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__('Robert leads the company with over 15 years of experience in corporate strategy and business growth. She drives innovation and ensures the organization stays aligned with its long-term vision.', 'ftelements'),
                'label_block' => true,
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'info_title',
            [
                'label' => esc_html__('Title', 'ftelements'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Responsibility :', 'ftelements'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'info_value',
            [
                'label' => esc_html__('Value', 'ftelements'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Corporate officer', 'ftelements'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'info_link',
            [
                'label' => esc_html__('Link', 'ftelements'),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'ftelements'),
                'show_external' => true,
                'default' => [
                    'url' => '',
                    'is_external' => true,
                    'nofollow' => true,
                ],
            ]
        );

        $this->add_control(
            'info_list',
            [
                'label' => esc_html__('Info List', 'ftelements'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'info_title' => esc_html__('Responsibility :', 'ftelements'),
                        'info_value' => esc_html__('Corporate officer', 'ftelements'),
                    ],
                    [
                        'info_title' => esc_html__('Experience :', 'ftelements'),
                        'info_value' => esc_html__('10+ years', 'ftelements'),
                    ],
                    [
                        'info_title' => esc_html__('Email:', 'ftelements'),
                        'info_value' => esc_html__('robert-allison@brevon.com', 'ftelements'),
                    ],
                    [
                        'info_title' => esc_html__('Phone:', 'ftelements'),
                        'info_value' => esc_html__('+8 (666) 123-3562', 'ftelements'),
                        'info_link' => [
                            'url' => 'tel:+86661233562',
                        ],
                    ],
                ],
                'title_field' => '{{{ info_title }}}',
            ]
        );

        $this->add_control(
            'follow_title',
            [
                'label' => esc_html__('Follow Title', 'ftelements'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Follow me:', 'ftelements'),
                'label_block' => true,
                'separator' => 'before',
            ]
        );

        $social_repeater = new \Elementor\Repeater();

        $social_repeater->add_control(
            'social_platform',
            [
                'label' => esc_html__('Select Platform', 'ftelements'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'fab fa-facebook-f' => esc_html__('Facebook', 'ftelements'),
                    'fab fa-twitter' => esc_html__('Twitter', 'ftelements'),
                    'fab fa-vimeo-v' => esc_html__('Vimeo', 'ftelements'),
                    'fab fa-pinterest-p' => esc_html__('Pinterest', 'ftelements'),
                    'fab fa-linkedin-in' => esc_html__('LinkedIn', 'ftelements'),
                    'fab fa-instagram' => esc_html__('Instagram', 'ftelements'),
                    'fab fa-youtube' => esc_html__('Youtube', 'ftelements'),
                    'fab fa-whatsapp' => esc_html__('WhatsApp', 'ftelements'),
                    'fab fa-github' => esc_html__('Github', 'ftelements'),
                    'fab fa-dribbble' => esc_html__('Dribbble', 'ftelements'),
                ],
                'default' => 'fab fa-facebook-f',
            ]
        );

        $social_repeater->add_control(
            'social_link',
            [
                'label' => esc_html__('Link', 'ftelements'),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'ftelements'),
                'show_external' => true,
                'default' => [
                    'url' => '#',
                    'is_external' => true,
                    'nofollow' => true,
                ],
            ]
        );

        $this->add_control(
            'social_list',
            [
                'label' => esc_html__('Social List', 'ftelements'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $social_repeater->get_controls(),
                'default' => [
                    [
                        'social_platform' => 'fab fa-facebook-f',
                        'social_link' => [
                            'url' => '#',
                        ],
                    ],
                    [
                        'social_platform' => 'fab fa-dribbble',
                        'social_link' => [
                            'url' => '#',
                        ],
                    ],
                    [
                        'social_platform' => 'fab fa-instagram',
                        'social_link' => [
                            'url' => '#',
                        ],
                    ],
                    [
                        'social_platform' => 'fab fa-twitter',
                        'social_link' => [
                            'url' => '#',
                        ],
                    ],
                ],
            ]
        );

        $this->end_controls_section();

        // Section Style
        $this->start_controls_section(
            'section_style_section',
            [
                'label' => esc_html__('Section', 'ftelements'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'section_padding',
            [
                'label' => esc_html__('Padding', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .team-details-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'section_margin',
            [
                'label' => esc_html__('Margin', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .team-details-section' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'section_background',
                'label' => esc_html__('Background', 'ftelements'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .team-details-section',
            ]
        );

        $this->end_controls_section();

        // Sub Title Style
        $this->start_controls_section(
            'sub_title_style',
            [
                'label' => esc_html__('Sub Title', 'ftelements'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'sub_title_color',
            [
                'label' => esc_html__('Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .team-details-content .offer' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'sub_title_typography',
                'label' => esc_html__('Typography', 'ftelements'),
                'selector' => '{{WRAPPER}} .team-details-content .offer',
            ]
        );

        $this->add_responsive_control(
            'sub_title_margin',
            [
                'label' => esc_html__('Margin', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .team-details-content .offer' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Title Style
        $this->start_controls_section(
            'title_style',
            [
                'label' => esc_html__('Title', 'ftelements'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__('Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .team-details-content .split-title' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => esc_html__('Typography', 'ftelements'),
                'selector' => '{{WRAPPER}} .team-details-content .split-title',
            ]
        );

        $this->add_responsive_control(
            'title_margin',
            [
                'label' => esc_html__('Margin', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .team-details-content .split-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Description Style
        $this->start_controls_section(
            'desc_style',
            [
                'label' => esc_html__('Description', 'ftelements'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'desc_color',
            [
                'label' => esc_html__('Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .team-details-content p' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'desc_typography',
                'label' => esc_html__('Typography', 'ftelements'),
                'selector' => '{{WRAPPER}} .team-details-content p',
            ]
        );

        $this->add_responsive_control(
            'desc_margin',
            [
                'label' => esc_html__('Margin', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .team-details-content p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Info List Style
        $this->start_controls_section(
            'info_list_style',
            [
                'label' => esc_html__('Info List', 'ftelements'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'info_list_title_color',
            [
                'label' => esc_html__('Title Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .team-infrom li span' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'info_list_title_typography',
                'label' => esc_html__('Title Typography', 'ftelements'),
                'selector' => '{{WRAPPER}} .team-infrom li span',
            ]
        );

        $this->add_control(
            'info_list_value_color',
            [
                'label' => esc_html__('Value/Link Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .team-infrom li' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .team-infrom li a' => 'color: {{VALUE}}',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'info_list_link_hover_color',
            [
                'label' => esc_html__('Link Hover Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .team-infrom li a:hover' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'info_list_value_typography',
                'label' => esc_html__('Value/Link Typography', 'ftelements'),
                'selector' => '{{WRAPPER}} .team-infrom li, {{WRAPPER}} .team-infrom li a',
            ]
        );

        $this->add_responsive_control(
            'info_list_margin',
            [
                'label' => esc_html__('List Margin', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .team-infrom' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'info_item_padding',
            [
                'label' => esc_html__('Item Padding', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .team-infrom li' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'info_item_margin',
            [
                'label' => esc_html__('Item Margin', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .team-infrom li' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'info_item_border',
                'label' => esc_html__('Item Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .team-infrom li',
            ]
        );

        $this->end_controls_section();

        // Follow Style
        $this->start_controls_section(
            'follow_style',
            [
                'label' => esc_html__('Follow Title', 'ftelements'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'follow_title_color',
            [
                'label' => esc_html__('Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .team-details-content .follow' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'follow_title_typography',
                'label' => esc_html__('Typography', 'ftelements'),
                'selector' => '{{WRAPPER}} .team-details-content .follow',
            ]
        );

        $this->add_responsive_control(
            'follow_title_margin',
            [
                'label' => esc_html__('Margin', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .team-details-content .follow' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Social Icons Style
        $this->start_controls_section(
            'social_icons_style',
            [
                'label' => esc_html__('Social Icons', 'ftelements'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'social_icon_size',
            [
                'label' => esc_html__('Icon Size', 'ftelements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .social-icon a i' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .social-icon a svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'social_icon_container_width',
            [
                'label' => esc_html__('Container Size', 'ftelements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .social-icon a' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('social_icons_style_tabs');

        $this->start_controls_tab(
            'social_icons_normal',
            [
                'label' => esc_html__('Normal', 'ftelements'),
            ]
        );

        $this->add_control(
            'social_icon_color',
            [
                'label' => esc_html__('Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .social-icon a' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .social-icon a svg' => 'fill: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'social_icon_bg_color',
            [
                'label' => esc_html__('Background Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .social-icon a' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'social_icon_border',
                'label' => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .social-icon a',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'social_icons_hover',
            [
                'label' => esc_html__('Hover', 'ftelements'),
            ]
        );

        $this->add_control(
            'social_icon_hover_color',
            [
                'label' => esc_html__('Hover Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .social-icon a:hover' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .social-icon a:hover svg' => 'fill: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'social_icon_hover_bg_color',
            [
                'label' => esc_html__('Hover Background Color', 'ftelements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .social-icon a:hover' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'social_icon_hover_border',
                'label' => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .social-icon a:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'social_icon_padding',
            [
                'label' => esc_html__('Padding', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .social-icon a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'social_icon_margin',
            [
                'label' => esc_html__('Item Margin', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .social-icon a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'social_icon_wrapper_margin',
            [
                'label' => esc_html__('Wrapper Margin', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .social-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'social_icon_border_radius',
            [
                'label' => esc_html__('Border Radius', 'ftelements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .social-icon a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                        <section class="team-details-section fix ">
                            <div class="container">
                                <div class="team-details-wrapper">
                                    <div class="team-details-content">
                                        <?php if (!empty($settings['sub_title'])): ?>
                                                    <span class="offer"><?php echo esc_html($settings['sub_title']); ?></span>
                                        <?php endif; ?>
                        
                                        <?php if (!empty($settings['title'])): ?>
                                                    <h2 class="split-title"><?php echo esc_html($settings['title']); ?></h2>
                                        <?php endif; ?>
                        
                                        <?php if (!empty($settings['description'])): ?>
                                                    <p class="mt-3">
                                                        <?php echo wp_kses_post($settings['description']); ?>
                                                    </p>
                                        <?php endif; ?>
                        
                                        <?php if (!empty($settings['info_list'])): ?>
                                                    <ul class="team-infrom">
                                                        <?php foreach ($settings['info_list'] as $item): ?>
                                                                    <li>
                                                                        <?php if (!empty($item['info_title'])): ?>
                                                                                    <span> <?php echo esc_html($item['info_title']); ?></span>
                                                                        <?php endif; ?>
                                        
                                                                        <?php
                                                                        if (!empty($item['info_link']['url'])) {
                                                                            $target = $item['info_link']['is_external'] ? ' target="_blank"' : '';
                                                                            $nofollow = $item['info_link']['nofollow'] ? ' rel="nofollow"' : '';
                                                                            echo '<a href="' . esc_url($item['info_link']['url']) . '"' . $target . $nofollow . '>';
                                                                        }

                                                                        echo esc_html($item['info_value']);

                                                                        if (!empty($item['info_link']['url'])) {
                                                                            echo '</a>';
                                                                        }
                                                                        ?>
                                                                    </li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                        <?php endif; ?>
                        
                                        <?php if (!empty($settings['follow_title'])): ?>
                                                    <h3 class="follow"><?php echo esc_html($settings['follow_title']); ?></h3>
                                        <?php endif; ?>
                        
                                        <?php if (!empty($settings['social_list'])): ?>
                                                    <div class="social-icon">
                                                        <?php foreach ($settings['social_list'] as $social):
                                                            $target = $social['social_link']['is_external'] ? ' target="_blank"' : '';
                                                            $nofollow = $social['social_link']['nofollow'] ? ' rel="nofollow"' : '';
                                                            $platform = !empty($social['social_platform']) ? $social['social_platform'] : 'fab fa-facebook-f';
                                                            ?>
                                                                    <a href="<?php echo esc_url($social['social_link']['url']); ?>"<?php echo $target . $nofollow; ?>>
                                                                        <i class="<?php echo esc_attr($platform); ?>"></i>
                                                                    </a>
                                                        <?php endforeach; ?>
                                                    </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </section>        <?php
    }
} ?>