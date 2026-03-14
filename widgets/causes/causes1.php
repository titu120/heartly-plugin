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

class FT_Causes_1_Widget extends \Elementor\Widget_Base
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
        return 'ft-causes-1';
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
        return esc_html__('FT Causes 1', 'ftelements');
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
        // -------------------------
        // CONTENT TAB
        // -------------------------
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Content', 'ftelements'),
            ]
        );

        // Repeater for custom causes (not blog posts)
        $repeater = new Repeater();

        $repeater->add_control(
            'cause_title',
            [
                'label'       => esc_html__('Title', 'ftelements'),
                'type'        => Controls_Manager::TEXT,
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'cause_tag',
            [
                'label' => esc_html__('Tag / Category Label', 'ftelements'),
                'type'  => Controls_Manager::TEXT,
            ]
        );

        $repeater->add_control(
            'cause_description',
            [
                'label' => esc_html__('Description', 'ftelements'),
                'type'  => Controls_Manager::TEXTAREA,
                'rows'  => 3,
            ]
        );

        $repeater->add_control(
            'cause_image',
            [
                'label' => esc_html__('Image', 'ftelements'),
                'type'  => Controls_Manager::MEDIA,
            ]
        );

        $repeater->add_control(
            'cause_progress',
            [
                'label' => esc_html__('% Progress', 'ftelements'),
                'type'  => Controls_Manager::NUMBER,
                'min'   => 0,
                'max'   => 100,
                'step'  => 1,
            ]
        );

        $repeater->add_control(
            'cause_goal_amount',
            [
                'label' => esc_html__('Goal Amount (e.g. $30,000)', 'ftelements'),
                'type'  => Controls_Manager::TEXT,
            ]
        );

        $repeater->add_control(
            'cause_raised_amount',
            [
                'label' => esc_html__('Raised Amount (e.g. $24,370)', 'ftelements'),
                'type'  => Controls_Manager::TEXT,
            ]
        );

        $repeater->add_control(
            'cause_button_text',
            [
                'label'       => esc_html__('Button Text', 'ftelements'),
                'type'        => Controls_Manager::TEXT,
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'cause_button_link',
            [
                'label' => esc_html__('Button Link', 'ftelements'),
                'type'  => Controls_Manager::URL,
            ]
        );

        $this->add_control(
            'causes_list',
            [
                'label'       => esc_html__('Causes', 'ftelements'),
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'title_field' => '{{{ cause_title }}}',
                'default'     => [
                    [
                        'cause_title'         => 'Changing futures',
                        'cause_tag'           => 'Food relief',
                        'cause_description'   => 'Lorem ipsum dolor consectetur adipiscing eiusmod tempor.',
                        'cause_image'         => [
                            'url' => 'assets/img/home-2/causes-1.jpg',
                        ],
                        'cause_progress'      => 85,
                        'cause_goal_amount'   => '$30,000',
                        'cause_raised_amount' => '$24,370',
                        'cause_button_text'   => 'Donate now',
                        'cause_button_link'   => [
                            'url' => 'causes-details.html',
                        ],
                    ],
                    [
                        'cause_title'         => 'Medical aid',
                        'cause_tag'           => 'SUPPORT',
                        'cause_description'   => 'Lorem ipsum dolor consectetur adipiscing eiusmod tempor.',
                        'cause_image'         => [
                            'url' => 'assets/img/home-2/causes-2.jpg',
                        ],
                        'cause_progress'      => 95,
                        'cause_goal_amount'   => '$30,000',
                        'cause_raised_amount' => '$24,370',
                        'cause_button_text'   => 'Donate now',
                        'cause_button_link'   => [
                            'url' => 'causes-details.html',
                        ],
                    ],
                    [
                        'cause_title'         => 'Education fund',
                        'cause_tag'           => 'CHLIDHOOD',
                        'cause_description'   => 'Lorem ipsum dolor consectetur adipiscing eiusmod tempor.',
                        'cause_image'         => [
                            'url' => 'assets/img/home-2/causes-3.jpg',
                        ],
                        'cause_progress'      => 75,
                        'cause_goal_amount'   => '$30,000',
                        'cause_raised_amount' => '$24,370',
                        'cause_button_text'   => 'Donate now',
                        'cause_button_link'   => [
                            'url' => 'causes-details.html',
                        ],
                    ],
                    [
                        'cause_title'         => 'Disaster relief',
                        'cause_tag'           => 'Food relief',
                        'cause_description'   => 'Lorem ipsum dolor consectetur adipiscing eiusmod tempor.',
                        'cause_image'         => [
                            'url' => 'assets/img/home-2/causes-4.jpg',
                        ],
                        'cause_progress'      => 85,
                        'cause_goal_amount'   => '$30,000',
                        'cause_raised_amount' => '$24,370',
                        'cause_button_text'   => 'Donate now',
                        'cause_button_link'   => [
                            'url' => 'causes-details.html',
                        ],
                    ],
                    [
                        'cause_title'         => 'Clean water',
                        'cause_tag'           => 'SUPPORT',
                        'cause_description'   => 'Lorem ipsum dolor consectetur adipiscing eiusmod tempor.',
                        'cause_image'         => [
                            'url' => 'assets/img/home-2/causes-5.jpg',
                        ],
                        'cause_progress'      => 95,
                        'cause_goal_amount'   => '$30,000',
                        'cause_raised_amount' => '$24,370',
                        'cause_button_text'   => 'Donate now',
                        'cause_button_link'   => [
                            'url' => 'causes-details.html',
                        ],
                    ],
                    [
                        'cause_title'         => 'Shelter support',
                        'cause_tag'           => 'CHLIDHOOD',
                        'cause_description'   => 'Lorem ipsum dolor consectetur adipiscing eiusmod tempor.',
                        'cause_image'         => [
                            'url' => 'assets/img/home-2/causes-6.jpg',
                        ],
                        'cause_progress'      => 75,
                        'cause_goal_amount'   => '$30,000',
                        'cause_raised_amount' => '$24,370',
                        'cause_button_text'   => 'Donate now',
                        'cause_button_link'   => [
                            'url' => 'causes-details.html',
                        ],
                    ],
                ],
            ]
        );

        $this->add_control(
            'posts_per_page',
            [
                'label' => esc_html__('Causes Per Page', 'ftelements'),
                'type'  => Controls_Manager::NUMBER,
                'min'   => 1,
                'step'  => 1,
                'default' => 6,
            ]
        );

        $this->add_control(
            'enable_pagination',
            [
                'label'        => esc_html__('Enable Pagination', 'ftelements'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'ftelements'),
                'label_off'    => esc_html__('No', 'ftelements'),
                'return_value' => 'yes',
            ]
        );

        $this->end_controls_section();

        // -------------------------
        // STYLE TAB - SECTION
        // -------------------------
        $this->start_controls_section(
            'section_style',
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
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .grt-causes-section-2' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'section_margin',
            [
                'label'      => esc_html__('Margin', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .grt-causes-section-2' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'section_background',
                'label'    => esc_html__('Background', 'ftelements'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .grt-causes-section-2',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'section_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .grt-causes-section-2',
            ]
        );

        $this->add_control(
            'section_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .grt-causes-section-2' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'section_box_shadow',
                'label'    => esc_html__('Box Shadow', 'ftelements'),
                'selector' => '{{WRAPPER}} .grt-causes-section-2',
            ]
        );

        $this->end_controls_section();

        // -------------------------
        // STYLE TAB - BOX
        // -------------------------
        $this->start_controls_section(
            'section_style_box',
            [
                'label' => esc_html__('Box', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'box_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .grt-causes-box-items-2' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'box_border',
                'selector' => '{{WRAPPER}} .grt-causes-box-items-2',
            ]
        );

        $this->add_control(
            'box_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .grt-causes-box-items-2' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'box_background',
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .grt-causes-box-items-2',
            ]
        );

        $this->end_controls_section();

        // -------------------------
        // STYLE TAB - IMAGE
        // -------------------------
        $this->start_controls_section(
            'section_style_image',
            [
                'label' => esc_html__('Image', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name'    => 'thumb',
                'label'   => esc_html__('Image Size', 'ftelements'),
                'default' => 'large',
            ]
        );

        $this->add_control(
            'image_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .grt-causes-thumb img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Css_Filter::get_type(),
            [
                'name'     => 'image_css_filters',
                'selector' => '{{WRAPPER}} .grt-causes-thumb img',
            ]
        );

        $this->end_controls_section();

        // -------------------------
        // STYLE TAB - TITLE
        // -------------------------
        $this->start_controls_section(
            'section_style_title',
            [
                'label' => esc_html__('Title', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'selector' => '{{WRAPPER}} .grt-causes-content .title-2, {{WRAPPER}} .grt-causes-content .title-2 a',
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .grt-causes-content .title-2'    => 'color: {{VALUE}};',
                    '{{WRAPPER}} .grt-causes-content .title-2 a'  => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'title_hover_color',
            [
                'label'     => esc_html__('Hover Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .grt-causes-content .title-2 a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // -------------------------
        // STYLE TAB - EXCERPT / TEXT
        // -------------------------
        $this->start_controls_section(
            'section_style_text',
            [
                'label' => esc_html__('Text', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'text_typography',
                'selector' => '{{WRAPPER}} .grt-causes-content .text-2',
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .grt-causes-content .text-2' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // -------------------------
        // STYLE TAB - BUTTON
        // -------------------------
        $this->start_controls_section(
            'section_style_button',
            [
                'label' => esc_html__('Button', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'button_typography',
                'selector' => '{{WRAPPER}} .grt-causes-content .theme-btn',
            ]
        );

        $this->add_control(
            'button_text_color',
            [
                'label'     => esc_html__('Text Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .grt-causes-content .theme-btn' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_bg_color',
            [
                'label'     => esc_html__('Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .grt-causes-content .theme-btn' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_text_hover_color',
            [
                'label'     => esc_html__('Hover Text Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .grt-causes-content .theme-btn:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_bg_hover_color',
            [
                'label'     => esc_html__('Hover Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .grt-causes-content .theme-btn:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'button_border',
                'selector' => '{{WRAPPER}} .grt-causes-content .theme-btn',
            ]
        );

        $this->add_control(
            'button_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .grt-causes-content .theme-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // -------------------------
        // STYLE TAB - TAG (CATEGORY LABEL)
        // -------------------------
        $this->start_controls_section(
            'section_style_tag',
            [
                'label' => esc_html__('Tag (Category Label)', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'tag_typography',
                'selector' => '{{WRAPPER}} .grt-causes-thumb .tag',
            ]
        );

        $this->add_control(
            'tag_text_color',
            [
                'label'     => esc_html__('Text Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .grt-causes-thumb .tag' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'tag_bg_color',
            [
                'label'     => esc_html__('Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .grt-causes-thumb .tag' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'tag_border',
                'selector' => '{{WRAPPER}} .grt-causes-thumb .tag',
            ]
        );

        $this->add_control(
            'tag_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .grt-causes-thumb .tag' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // -------------------------
        // STYLE TAB - PAGINATION
        // -------------------------
        $this->start_controls_section(
            'section_style_pagination',
            [
                'label' => esc_html__('Pagination', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'pagination_typography',
                'selector' => '{{WRAPPER}} .page-nav-wrap .pagination li a, {{WRAPPER}} .page-nav-wrap .pagination li span',
            ]
        );

        $this->add_control(
            'pagination_text_color',
            [
                'label'     => esc_html__('Text Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .page-nav-wrap .pagination li a'   => 'color: {{VALUE}};',
                    '{{WRAPPER}} .page-nav-wrap .pagination li span' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'pagination_bg_color',
            [
                'label'     => esc_html__('Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .page-nav-wrap .pagination li a'   => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .page-nav-wrap .pagination li span' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'pagination_active_text_color',
            [
                'label'     => esc_html__('Active Text Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .page-nav-wrap .pagination li.active a, {{WRAPPER}} .page-nav-wrap .pagination li.active span' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'pagination_active_bg_color',
            [
                'label'     => esc_html__('Active Background Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .page-nav-wrap .pagination li.active a, {{WRAPPER}} .page-nav-wrap .pagination li.active span' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'pagination_border',
                'selector' => '{{WRAPPER}} .page-nav-wrap .pagination li a, {{WRAPPER}} .page-nav-wrap .pagination li span',
            ]
        );

        $this->add_control(
            'pagination_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .page-nav-wrap .pagination li a, {{WRAPPER}} .page-nav-wrap .pagination li span' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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

        $items = isset($settings['causes_list']) && is_array($settings['causes_list']) ? $settings['causes_list'] : [];

        // Determine current page for pagination (Elementor section used in a normal WP query)
        $paged = get_query_var('paged') ? (int) get_query_var('paged') : 1;
        if (get_query_var('page')) {
            $paged = (int) get_query_var('page');
        }

        $total_items = count($items);

        $per_page = !empty($settings['posts_per_page']) ? (int) $settings['posts_per_page'] : $total_items;
        if ($per_page < 1) {
            $per_page = $total_items;
        }

        $total_pages = $per_page > 0 ? (int) ceil($total_items / $per_page) : 1;

        if ($paged < 1) {
            $paged = 1;
        } elseif ($total_pages && $paged > $total_pages) {
            $paged = $total_pages;
        }

        $offset = ($paged - 1) * $per_page;
        $paged_items = $per_page > 0 ? array_slice($items, $offset, $per_page) : $items;

        ?>

        <section class="grt-causes-section-2 fix section-padding">
            <div class="container">
                <div class="row g-4">
                    <?php if (!empty($paged_items)) : ?>
                        <?php
                        $delay = 0.3;
                        foreach ($paged_items as $item) :
                            $image_url = !empty($item['cause_image']['url']) ? $item['cause_image']['url'] : Utils::get_placeholder_image_src();
                            $tag       = !empty($item['cause_tag']) ? $item['cause_tag'] : '';
                            $title     = !empty($item['cause_title']) ? $item['cause_title'] : '';
                            $desc      = !empty($item['cause_description']) ? $item['cause_description'] : '';
                            $progress  = isset($item['cause_progress']) ? (float) $item['cause_progress'] : 0;
                            if ($progress < 0) {
                                $progress = 0;
                            } elseif ($progress > 100) {
                                $progress = 100;
                            }
                            $goal   = !empty($item['cause_goal_amount']) ? $item['cause_goal_amount'] : '';
                            $raised = !empty($item['cause_raised_amount']) ? $item['cause_raised_amount'] : '';
                            $btn_text = !empty($item['cause_button_text']) ? $item['cause_button_text'] : '';
                            $btn_link = !empty($item['cause_button_link']['url']) ? $item['cause_button_link']['url'] : '';
                            $btn_target = !empty($item['cause_button_link']['is_external']) ? ' target="_blank"' : '';
                            $btn_nofollow = !empty($item['cause_button_link']['nofollow']) ? ' rel="nofollow"' : '';
                            ?>
                            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="<?php echo esc_attr($delay); ?>s">
                        <div class="grt-causes-box-items-2 bg-style">
                            <div class="grt-causes-thumb">
                                        <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>">
                                        <?php if ($tag) : ?>
                                            <span class="tag"><?php echo esc_html($tag); ?></span>
                                        <?php endif; ?>
                            </div>
                            <div class="grt-causes-content style-2">
                                <div class="skill-feature">
                                    <div class="progress">
                                                <div class="progress-bar" style="width: <?php echo esc_attr($progress); ?>%; animation: 2.6s ease 0s 1 normal none running animate-positive; opacity: 1;">
                                                    <div class="progress-value"><span class="counter-number2"><?php echo esc_html($progress); ?></span>%</div>
                                        </div>
                                    </div>
                                            <?php if ($goal || $raised) : ?>
                                    <div class="price-list">
                                                    <?php if ($goal) : ?>
                                                        <span><?php echo esc_html($goal); ?></span>
                                                    <?php endif; ?>
                                                    <?php if ($raised) : ?>
                                                        <span><?php echo esc_html($raised); ?></span>
                                                    <?php endif; ?>
                                    </div>
                                            <?php endif; ?>
                                        </div>
                                        <?php if ($title) : ?>
                                <h2 class="title-2">
                                                <?php echo esc_html($title); ?>
                                </h2>
                                        <?php endif; ?>
                                        <?php if ($desc) : ?>
                                <p class="text-2">
                                                <?php echo wp_kses_post($desc); ?>
                                            </p>
                                        <?php endif; ?>
                                        <?php if ($btn_text && $btn_link) : ?>
                                            <a href="<?php echo esc_url($btn_link); ?>" class="theme-btn"<?php echo $btn_target . $btn_nofollow; ?>>
                                                <?php echo esc_html($btn_text); ?> <i class="fa-sharp fa-solid fa-heart"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php
                            $delay += 0.2;
                        endforeach;
                        ?>
                    <?php else : ?>
                        <div class="col-12">
                            <p><?php esc_html_e('No causes found.', 'ftelements'); ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ('yes' === $settings['enable_pagination'] && $total_pages > 1) : ?>
                <div class="page-nav-wrap text-center">
                        <ul class="pagination">
                            <?php
                            $big = 999999999; // need an unlikely integer
                            $pagination_links = paginate_links(
                                [
                                    'base'      => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
                                    'format'    => '?paged=%#%',
                                    'current'   => max(1, $paged),
                                    'total'     => $total_pages,
                                    'type'      => 'array',
                                    'prev_text' => '<i class="fa-solid fa-arrow-up-left"></i>',
                                    'next_text' => '<i class="fa-solid fa-arrow-up-right"></i>',
                                ]
                            );

                            if (!empty($pagination_links)) {
                                foreach ($pagination_links as $link) {
                                    $active = strpos($link, 'current') !== false ? ' class="active"' : '';
                                    echo '<li' . $active . '>' . $link . '</li>';
                                }
                            }
                            ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
        </section>

<?php
    }
} ?>