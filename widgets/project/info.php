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

class FT_Project_Info_Widget extends \Elementor\Widget_Base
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
        return 'ft-project-info';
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
        return esc_html__('FT Project Info', 'tp-elements');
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
            'section_info_content',
            [
                'label' => esc_html__('Project Info', 'tp-elements'),
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'item_title',
            [
                'label' => esc_html__('Title', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Clients', 'tp-elements'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'item_value',
            [
                'label' => esc_html__('Value', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Human rights', 'tp-elements'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'info_items',
            [
                'label' => esc_html__('Info Items', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'item_title' => esc_html__('Clients', 'tp-elements'),
                        'item_value' => esc_html__('Human rights', 'tp-elements'),
                    ],
                    [
                        'item_title' => esc_html__('Date', 'tp-elements'),
                        'item_value' => esc_html__('Feb - 02 - 26', 'tp-elements'),
                    ],
                    [
                        'item_title' => esc_html__('Services', 'tp-elements'),
                        'item_value' => esc_html__('Hope', 'tp-elements'),
                    ],
                ],
                'title_field' => '{{{ item_title }}}',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_share_content',
            [
                'label' => esc_html__('Share Info', 'tp-elements'),
            ]
        );

        $this->add_control(
            'share_title',
            [
                'label' => esc_html__('Share Title', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Share project', 'tp-elements'),
            ]
        );

        $repeater_social = new \Elementor\Repeater();

        $repeater_social->add_control(
            'social_link_url',
            [
                'label' => esc_html__('Social Link', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'tp-elements'),
                'default' => [
                    'url' => '#',
                ],
            ]
        );

        $repeater_social->add_control(
            'social_platform',
            [
                'label' => esc_html__('Select Platform', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'fab fa-facebook-f' => esc_html__('Facebook', 'tp-elements'),
                    'fab fa-twitter' => esc_html__('Twitter', 'tp-elements'),
                    'fab fa-vimeo-v' => esc_html__('Vimeo', 'tp-elements'),
                    'fab fa-pinterest-p' => esc_html__('Pinterest', 'tp-elements'),
                    'fab fa-linkedin-in' => esc_html__('LinkedIn', 'tp-elements'),
                    'fab fa-instagram' => esc_html__('Instagram', 'tp-elements'),
                    'fab fa-youtube' => esc_html__('Youtube', 'tp-elements'),
                    'fab fa-whatsapp' => esc_html__('WhatsApp', 'tp-elements'),
                    'fab fa-github' => esc_html__('Github', 'tp-elements'),
                    'fab fa-dribbble' => esc_html__('Dribbble', 'tp-elements'),
                ],
                'default' => 'fab fa-facebook-f',
            ]
        );

        $this->add_control(
            'social_items',
            [
                'label' => esc_html__('Social Icons', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater_social->get_controls(),
                'default' => [
                    [
                        'social_platform' => 'fab fa-facebook-f',
                        'social_link_url' => ['url' => '#'],
                    ],
                    [
                        'social_platform' => 'fab fa-twitter',
                        'social_link_url' => ['url' => '#'],
                    ],
                    [
                        'social_platform' => 'fab fa-vimeo-v',
                        'social_link_url' => ['url' => '#'],
                    ],
                    [
                        'social_platform' => 'fab fa-pinterest-p',
                        'social_link_url' => ['url' => '#'],
                    ],
                ],
                'title_field' => '{{{ social_platform }}}',
            ]
        );

        $this->end_controls_section();

        // Box Style
        $this->start_controls_section(
            'section_style_box',
            [
                'label' => esc_html__('Box Container', 'tp-elements'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'box_padding',
            [
                'label' => esc_html__('Padding', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .box-items' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'box_margin',
            [
                'label' => esc_html__('Margin', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .box-items' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'box_bg_color',
            [
                'label' => esc_html__('Background Color', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .box-items' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'box_border',
                'label' => esc_html__('Border', 'tp-elements'),
                'selector' => '{{WRAPPER}} .box-items',
            ]
        );

        $this->add_responsive_control(
            'box_border_radius',
            [
                'label' => esc_html__('Border Radius', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .box-items' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Item Style
        $this->start_controls_section(
            'section_style_item',
            [
                'label' => esc_html__('Info Item', 'tp-elements'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'item_padding',
            [
                'label' => esc_html__('Padding', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .box-items .tag-list' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'item_margin_bottom',
            [
                'label' => esc_html__('Margin Bottom', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .box-items .tag-list' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'item_border',
                'label' => esc_html__('Border', 'tp-elements'),
                'selector' => '{{WRAPPER}} .box-items .tag-list',
            ]
        );

        $this->end_controls_section();

        // Title Style
        $this->start_controls_section(
            'section_style_title',
            [
                'label' => esc_html__('Content Title', 'tp-elements'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__('Color', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .box-items .tag-list .tag' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => esc_html__('Typography', 'tp-elements'),
                'selector' => '{{WRAPPER}} .box-items .tag-list .tag',
            ]
        );

        $this->add_responsive_control(
            'title_margin',
            [
                'label' => esc_html__('Margin', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .box-items .tag-list .tag' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Value Style
        $this->start_controls_section(
            'section_style_value',
            [
                'label' => esc_html__('Content Value', 'tp-elements'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'value_color',
            [
                'label' => esc_html__('Color', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .box-items .tag-list .tag2' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'value_typography',
                'label' => esc_html__('Typography', 'tp-elements'),
                'selector' => '{{WRAPPER}} .box-items .tag-list .tag2',
            ]
        );

        $this->add_responsive_control(
            'value_margin',
            [
                'label' => esc_html__('Margin', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .box-items .tag-list .tag2' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Share Style
        $this->start_controls_section(
            'section_style_share',
            [
                'label' => esc_html__('Social Share', 'tp-elements'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'share_heading',
            [
                'label' => esc_html__('Icons Style', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'icon_size',
            [
                'label' => esc_html__('Icon Size', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .social-icon a i' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .social-icon a svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_box_size',
            [
                'label' => esc_html__('Icon Box Size', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .social-icon a' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_gap',
            [
                'label' => esc_html__('Gap Between Icons', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .social-icon' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('tabs_icon_style');

        $this->start_controls_tab(
            'tab_icon_normal',
            [
                'label' => esc_html__('Normal', 'tp-elements'),
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__('Color', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .social-icon a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_bg_color',
            [
                'label' => esc_html__('Background Color', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .social-icon a' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'icon_border',
                'label' => esc_html__('Border', 'tp-elements'),
                'selector' => '{{WRAPPER}} .social-icon a',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_icon_hover',
            [
                'label' => esc_html__('Hover', 'tp-elements'),
            ]
        );

        $this->add_control(
            'icon_hover_color',
            [
                'label' => esc_html__('Color', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .social-icon a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_bg_hover_color',
            [
                'label' => esc_html__('Background Color', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .social-icon a:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'icon_hover_border',
                'label' => esc_html__('Border', 'tp-elements'),
                'selector' => '{{WRAPPER}} .social-icon a:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'icon_border_radius',
            [
                'label' => esc_html__('Border Radius', 'tp-elements'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .social-icon a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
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
        <section class="project-section  fix">

                <div class="project-details-wrapper">

                    <div class="details-content">
                        <div class="box-items">
                            <?php if (!empty($settings['info_items'])): ?>
                                <?php foreach ($settings['info_items'] as $item): ?>
                                    <div class="tag-list elementor-repeater-item-<?php echo esc_attr($item['_id']); ?>">
                                        <?php if (!empty($item['item_title'])): ?>
                                            <span class="tag"><?php echo wp_kses_post($item['item_title']); ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($item['item_value'])): ?>
                                            <span class="tag2"><?php echo wp_kses_post($item['item_value']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <div class="tag-list">
                                <?php if (!empty($settings['share_title'])): ?>
                                    <span class="tag"><?php echo wp_kses_post($settings['share_title']); ?></span>
                                <?php endif; ?>

                                <?php if (!empty($settings['social_items'])): ?>
                                    <div class="social-icon d-flex align-items-center">
                                        <?php foreach ($settings['social_items'] as $social):
                                            $target = !empty($social['social_link_url']['is_external']) ? ' target="_blank"' : '';
                                            $nofollow = !empty($social['social_link_url']['nofollow']) ? ' rel="nofollow"' : '';
                                            $url = !empty($social['social_link_url']['url']) ? $social['social_link_url']['url'] : '#';
                                            $icon_class = !empty($social['social_platform']) ? $social['social_platform'] : 'fab fa-facebook-f';
                                            ?>
                                            <a href="<?php echo esc_url($url); ?>" <?php echo $target . $nofollow; ?>
                                                class="elementor-repeater-item-<?php echo esc_attr($social['_id']); ?>">
                                                <i class="<?php echo esc_attr($icon_class); ?>"></i> </a>
                                                <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>



                </div>
            
        </section>
        <?php
    }
} ?>