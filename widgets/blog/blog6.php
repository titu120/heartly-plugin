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

class FT_Blog_6_Widget extends \Elementor\Widget_Base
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
        return 'ft-blog-6';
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
        return esc_html__('FT Blog 6', 'ftelements');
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
     * Get blog categories for select control.
     *
     * @since 1.0.0
     * @access protected
     * @return array
     */
    protected function get_blog_categories()
    {
        $categories = get_categories();
        $options = [];
        foreach ($categories as $category) {
            $options[$category->slug] = $category->name;
        }
        return $options;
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
            'query_section',
            [
                'label' => esc_html__('Query Settings', 'ftelements'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'posts_per_page',
            [
                'label' => esc_html__('Number of Posts to Show', 'ftelements'),
                'type' => Controls_Manager::NUMBER,
                'default' => 6,
                'min' => 1,
                'max' => 100,
            ]
        );

        $this->add_control(
            'category',
            [
                'label' => esc_html__('Category', 'ftelements'),
                'type' => Controls_Manager::SELECT2,
                'multiple' => true,
                'options' => $this->get_blog_categories(),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'orderby',
            [
                'label' => esc_html__('Order By', 'ftelements'),
                'type' => Controls_Manager::SELECT,
                'default' => 'date',
                'options' => [
                    'date' => esc_html__('Date', 'ftelements'),
                    'title' => esc_html__('Title', 'ftelements'),
                    'rand' => esc_html__('Random', 'ftelements'),
                ],
            ]
        );

        $this->add_control(
            'order',
            [
                'label' => esc_html__('Order', 'ftelements'),
                'type' => Controls_Manager::SELECT,
                'default' => 'DESC',
                'options' => [
                    'ASC' => esc_html__('ASC', 'ftelements'),
                    'DESC' => esc_html__('DESC', 'ftelements'),
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'image_override_section',
            [
                'label' => esc_html__('Post Image Overrides', 'ftelements'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'image_override_note',
            [
                'type' => Controls_Manager::RAW_HTML,
                'raw' => esc_html__('Items map to posts in order (1st item = 1st post). Use Custom Image to override post thumbnail.', 'ftelements'),
                'content_classes' => 'elementor-descriptor',
            ]
        );

        $repeater_img = new Repeater();
        $repeater_img->add_control(
            'image_source',
            [
                'label' => esc_html__('Image Source', 'ftelements'),
                'type' => Controls_Manager::SELECT,
                'default' => 'post_thumbnail',
                'options' => [
                    'post_thumbnail' => esc_html__('Post Thumbnail', 'ftelements'),
                    'custom' => esc_html__('Custom Image', 'ftelements'),
                ],
            ]
        );
        $repeater_img->add_control(
            'custom_image',
            [
                'label' => esc_html__('Custom Image', 'ftelements'),
                'type' => Controls_Manager::MEDIA,
                'condition' => ['image_source' => 'custom'],
            ]
        );

        $this->add_control(
            'post_image_overrides',
            [
                'label' => esc_html__('Overrides', 'ftelements'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater_img->get_controls(),
                'title_field' => 'Post #{{{ _sortable_id + 1 }}} Override',
            ]
        );

        $this->end_controls_section();

        // Display / Content Options
        $this->start_controls_section(
            'display_section',
            [
                'label' => esc_html__('Display & Content', 'ftelements'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'show_heading_visibility',
            [
                'label' => esc_html__('Show / Hide Elements', 'ftelements'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'show_thumbnail',
            [
                'label' => esc_html__('Show Thumbnail', 'ftelements'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'ftelements'),
                'label_off' => esc_html__('No', 'ftelements'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_category',
            [
                'label' => esc_html__('Show Category', 'ftelements'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'ftelements'),
                'label_off' => esc_html__('No', 'ftelements'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_date',
            [
                'label' => esc_html__('Show Date', 'ftelements'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'ftelements'),
                'label_off' => esc_html__('No', 'ftelements'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_author',
            [
                'label' => esc_html__('Show Author', 'ftelements'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'ftelements'),
                'label_off' => esc_html__('No', 'ftelements'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_comment_count',
            [
                'label' => esc_html__('Show Comment Count', 'ftelements'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'ftelements'),
                'label_off' => esc_html__('No', 'ftelements'),
                'return_value' => 'yes',
            ]
        );

        $this->add_control(
            'show_title',
            [
                'label' => esc_html__('Show Title', 'ftelements'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'ftelements'),
                'label_off' => esc_html__('No', 'ftelements'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_description',
            [
                'label' => esc_html__('Show Description / Excerpt', 'ftelements'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'ftelements'),
                'label_off' => esc_html__('No', 'ftelements'),
                'return_value' => 'yes',
            ]
        );

        $this->add_control(
            'show_read_more',
            [
                'label' => esc_html__('Show Read More Button', 'ftelements'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'ftelements'),
                'label_off' => esc_html__('No', 'ftelements'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_pagination',
            [
                'label' => esc_html__('Show Pagination', 'ftelements'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'ftelements'),
                'label_off' => esc_html__('No', 'ftelements'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'content_heading',
            [
                'label' => esc_html__('Content Length', 'ftelements'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'title_word_count',
            [
                'label' => esc_html__('Title Word Count', 'ftelements'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
                'description' => esc_html__('Limit post title by words. 0 = no limit.', 'ftelements'),
            ]
        );

        $this->add_control(
            'description_word_count',
            [
                'label' => esc_html__('Description / Excerpt Word Count', 'ftelements'),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
                'description' => esc_html__('Limit excerpt by words. 0 = no limit.', 'ftelements'),
            ]
        );

        $this->add_control(
            'excerpt_source',
            [
                'label' => esc_html__('Excerpt Source', 'ftelements'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'excerpt' => esc_html__('Post Excerpt', 'ftelements'),
                    'content' => esc_html__('Post Content', 'ftelements'),
                ],
                'default' => 'excerpt',
                'condition' => [
                    'show_description' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'read_more_heading',
            [
                'label' => esc_html__('Read More Button', 'ftelements'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'read_more_text',
            [
                'label' => esc_html__('Read More Text', 'ftelements'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => esc_html__('Read more', 'ftelements'),
                'condition' => [
                    'show_read_more' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'date_heading',
            [
                'label' => esc_html__('Date Format', 'ftelements'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'date_format',
            [
                'label' => esc_html__('Date Format', 'ftelements'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'M j, Y' => 'May 12, 2026',
                    'F j, Y' => 'May 12, 2026',
                    'j M Y' => '12 May 2026',
                    'Y-m-d' => '2026-05-12',
                    'm/d/Y' => '05/12/2026',
                    'd/m/Y' => '12/05/2026',
                    '' => esc_html__('WordPress Default', 'ftelements'),
                ],
                'condition' => [
                    'show_date' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'meta_separator',
            [
                'label' => esc_html__('Meta Separator', 'ftelements'),
                'type' => Controls_Manager::TEXT,
                'placeholder' => esc_html__('e.g. • or |', 'ftelements'),
                'description' => esc_html__('Between date, author, etc. Leave empty for theme default.', 'ftelements'),
            ]
        );

        $this->end_controls_section();

        // Section Style
        $this->start_controls_section(
            'section_style',
            [
                'label' => esc_html__('Section', 'ftelements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'section_padding',
            [
                'label' => esc_html__('Padding', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .grt-news-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'section_margin',
            [
                'label' => esc_html__('Margin', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .grt-news-section' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'section_bg',
                'label' => esc_html__('Background', 'ftelements'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .grt-news-section',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'section_border',
                'label' => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .grt-news-section',
            ]
        );

        $this->add_responsive_control(
            'section_border_radius',
            [
                'label' => esc_html__('Border Radius', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .grt-news-section' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Box Item Style
        $this->start_controls_section(
            'item_style',
            [
                'label' => esc_html__('Box Item', 'ftelements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'item_padding',
            [
                'label' => esc_html__('Padding', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .grt-news-box-items' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'item_margin',
            [
                'label' => esc_html__('Margin', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .grt-news-box-items' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'item_bg',
                'label' => esc_html__('Background', 'ftelements'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .grt-news-box-items',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'item_border',
                'label' => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .grt-news-box-items',
            ]
        );

        $this->add_responsive_control(
            'item_border_radius',
            [
                'label' => esc_html__('Border Radius', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .grt-news-box-items' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Thumbnail Style
        $this->start_controls_section(
            'thumb_style',
            [
                'label' => esc_html__('Thumbnail', 'ftelements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'thumb_border_radius',
            [
                'label' => esc_html__('Border Radius', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .grt-news-box-items .grt-thumb, {{WRAPPER}} .grt-news-box-items .grt-thumb img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'thumb_height',
            [
                'label' => esc_html__('Height', 'ftelements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'vh'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .grt-news-box-items .grt-thumb img' => 'height: {{SIZE}}{{UNIT}}; object-fit: cover;',
                ],
            ]
        );

        $this->add_responsive_control(
            'thumb_margin',
            [
                'label' => esc_html__('Margin', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .grt-news-box-items .grt-thumb' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Css_Filter::get_type(),
            [
                'name' => 'thumb_css_filter',
                'label' => esc_html__('CSS Filter', 'ftelements'),
                'selector' => '{{WRAPPER}} .grt-news-box-items .grt-thumb img',
            ]
        );

        $this->end_controls_section();

        // Meta / Tag Style
        $this->start_controls_section(
            'meta_style',
            [
                'label' => esc_html__('Meta / Tag', 'ftelements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'meta_cat_color',
            [
                'label' => esc_html__('Category Color', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .grt-news-box-items .tag-items a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'meta_cat_hover_color',
            [
                'label' => esc_html__('Category Hover Color', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .grt-news-box-items .tag-items a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'meta_cat_typography',
                'label' => esc_html__('Category Typography', 'ftelements'),
                'selector' => '{{WRAPPER}} .grt-news-box-items .tag-items a',
            ]
        );

        $this->add_control(
            'meta_date_color',
            [
                'label' => esc_html__('Date / Author Color', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .grt-news-box-items .tag-items .date' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'meta_date_typography',
                'label' => esc_html__('Date / Author Typography', 'ftelements'),
                'selector' => '{{WRAPPER}} .grt-news-box-items .tag-items .date',
            ]
        );

        $this->add_control(
            'meta_dot_color',
            [
                'label' => esc_html__('Separator Dot Color', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .grt-news-box-items .dotss' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'meta_margin',
            [
                'label' => esc_html__('Margin', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .grt-news-box-items .tag-items' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'meta_gap',
            [
                'label' => esc_html__('Gap Between Items', 'ftelements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .grt-news-box-items .tag-items' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Post Title Style
        $this->start_controls_section(
            'title_style',
            [
                'label' => esc_html__('Post Title', 'ftelements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__('Color', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .grt-news-box-items .title a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'title_hover_color',
            [
                'label' => esc_html__('Hover Color', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .grt-news-box-items .title a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => esc_html__('Typography', 'ftelements'),
                'selector' => '{{WRAPPER}} .grt-news-box-items .title a',
            ]
        );

        $this->add_responsive_control(
            'title_margin',
            [
                'label' => esc_html__('Margin', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .grt-news-box-items .title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_padding',
            [
                'label' => esc_html__('Padding', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .grt-news-box-items .title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Read More Button Style
        $this->start_controls_section(
            'button_style',
            [
                'label' => esc_html__('Read More Button', 'ftelements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->start_controls_tabs('button_tabs');

        $this->start_controls_tab(
            'button_normal',
            [
                'label' => esc_html__('Normal', 'ftelements'),
            ]
        );

        $this->add_control(
            'btn_color',
            [
                'label' => esc_html__('Color', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .grt-news-box-items .news-btn .text-default' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'btn_bg',
                'label' => esc_html__('Background', 'ftelements'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .grt-news-box-items .news-btn',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'btn_border',
                'label' => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .grt-news-box-items .news-btn',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'button_hover',
            [
                'label' => esc_html__('Hover', 'ftelements'),
            ]
        );

        $this->add_control(
            'btn_hover_color',
            [
                'label' => esc_html__('Color', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .grt-news-box-items .news-btn:hover .text-hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'btn_hover_bg',
                'label' => esc_html__('Background', 'ftelements'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .grt-news-box-items .news-btn:hover',
            ]
        );

        $this->add_control(
            'btn_hover_border_color',
            [
                'label' => esc_html__('Border Color', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .grt-news-box-items .news-btn:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'btn_typography',
                'label' => esc_html__('Typography', 'ftelements'),
                'selector' => '{{WRAPPER}} .grt-news-box-items .news-btn',
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'btn_padding',
            [
                'label' => esc_html__('Padding', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .grt-news-box-items .news-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'btn_margin',
            [
                'label' => esc_html__('Margin', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .grt-news-box-items .news-btn' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'btn_border_radius',
            [
                'label' => esc_html__('Border Radius', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .grt-news-box-items .news-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Pagination Style
        $this->start_controls_section(
            'pagination_style',
            [
                'label' => esc_html__('Pagination', 'ftelements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'pagination_margin',
            [
                'label' => esc_html__('Margin', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .page-nav-wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'pagination_item_color',
            [
                'label' => esc_html__('Link Color', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .page-nav-wrap .page-numbers' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'pagination_item_hover_color',
            [
                'label' => esc_html__('Link Hover Color', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .page-nav-wrap .page-numbers:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'pagination_active_color',
            [
                'label' => esc_html__('Active Color', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .page-nav-wrap ul li.active .page-numbers' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'pagination_active_bg',
            [
                'label' => esc_html__('Active Background', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .page-nav-wrap ul li.active .page-numbers' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'pagination_typography',
                'label' => esc_html__('Typography', 'ftelements'),
                'selector' => '{{WRAPPER}} .page-nav-wrap .page-numbers',
            ]
        );

        $this->add_responsive_control(
            'pagination_item_padding',
            [
                'label' => esc_html__('Item Padding', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .page-nav-wrap .page-numbers' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'pagination_item_gap',
            [
                'label' => esc_html__('Gap Between Items', 'ftelements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .page-nav-wrap ul' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'pagination_border_radius',
            [
                'label' => esc_html__('Border Radius', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .page-nav-wrap .page-numbers' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'pagination_border',
                'label' => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .page-nav-wrap .page-numbers',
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

        $posts_per_page = !empty($settings['posts_per_page']) ? absint($settings['posts_per_page']) : 6;
        $paged = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));

        $args = [
            'post_type' => 'post',
            'post_status' => 'publish',
            'posts_per_page' => $posts_per_page,
            'orderby' => $settings['orderby'],
            'order' => $settings['order'],
            'paged' => $paged,
        ];

        if (!empty($settings['category'])) {
            $args['category_name'] = implode(',', $settings['category']);
        }

        $query = new \WP_Query($args);

        $show_thumb = ($settings['show_thumbnail'] === 'yes');
        $show_cat = ($settings['show_category'] === 'yes');
        $show_date = ($settings['show_date'] === 'yes');
        $show_author = ($settings['show_author'] === 'yes');
        $show_comments = (!empty($settings['show_comment_count']) && $settings['show_comment_count'] === 'yes');
        $show_title = ($settings['show_title'] === 'yes');
        $show_desc = (!empty($settings['show_description']) && $settings['show_description'] === 'yes');
        $show_read_more = ($settings['show_read_more'] === 'yes');
        $show_pagination = ($settings['show_pagination'] === 'yes');

        $title_words = isset($settings['title_word_count']) ? (int) $settings['title_word_count'] : 0;
        $desc_words = isset($settings['description_word_count']) ? (int) $settings['description_word_count'] : 0;
        $excerpt_source = !empty($settings['excerpt_source']) ? $settings['excerpt_source'] : 'excerpt';
        $date_format = isset($settings['date_format']) && $settings['date_format'] !== '' ? $settings['date_format'] : null;
        $read_more_text = !empty($settings['read_more_text']) ? $settings['read_more_text'] : 'Read more';
        $meta_sep = isset($settings['meta_separator']) ? $settings['meta_separator'] : '';
        $overrides = isset($settings['post_image_overrides']) ? $settings['post_image_overrides'] : [];

        $has_meta = $show_cat || $show_date || $show_author || $show_comments;
        ?>
        <section class="grt-news-section section-padding">
            <div class="container">
                <div class="row g-4">
                    <?php
                    if ($query->have_posts()) :
                        $count = 0;
                        $delays = ['.3s', '.5s', '.7s'];
                        while ($query->have_posts()) :
                            $query->the_post();
                            $post_id = get_the_ID();
                            $delay = $delays[$count % 3];

                            $image_url = get_the_post_thumbnail_url($post_id, 'full');
                            if (!empty($overrides[$count]['image_source']) && $overrides[$count]['image_source'] === 'custom' && !empty($overrides[$count]['custom_image']['url'])) {
                                $image_url = $overrides[$count]['custom_image']['url'];
                            }
                            if (!$image_url) {
                                $image_url = Utils::get_placeholder_image_src();
                            }
                            $count++;

                            $the_title = get_the_title();
                            if ($title_words > 0) {
                                $the_title = wp_trim_words($the_title, $title_words);
                            }
                            ?>
                            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="<?php echo esc_attr($delay); ?>">
                                <div class="grt-news-box-items mt-0 section-bg-2">
                                    <?php if ($show_thumb) : ?>
                                    <div class="grt-thumb">
                                        <img src="<?php echo esc_url($image_url); ?>" alt="<?php the_title_attribute(); ?>">
                                    </div>
                                    <?php endif; ?>
                                    <div class="grt-content">
                                        <?php if ($has_meta) :
                                            $meta_parts = [];
                                            if ($show_cat) {
                                                $categories = get_the_category();
                                                if (!empty($categories)) {
                                                    $cat = $categories[0];
                                                    $meta_parts[] = '<a href="' . esc_url(get_category_link($cat->term_id)) . '">' . esc_html($cat->name) . '</a>';
                                                }
                                            }
                                            if ($show_date) {
                                                $meta_parts[] = '<span class="date">' . esc_html($date_format !== null ? get_the_date($date_format) : get_the_date()) . '</span>';
                                            }
                                            if ($show_author) {
                                                $meta_parts[] = '<span class="date">By ' . esc_html(get_the_author()) . '</span>';
                                            }
                                            if ($show_comments) {
                                                $num = get_comments_number($post_id);
                                                $meta_parts[] = '<span class="date">' . esc_html($num) . ' ' . esc_html(_n('comment', 'comments', $num, 'ftelements')) . '</span>';
                                            }
                                            $sep = $meta_sep !== '' ? '<span class="meta-sep">' . esc_html($meta_sep) . '</span>' : '<div class="dotss"></div>';
                                            ?>
                                        <div class="tag-items">
                                            <?php echo implode($sep, $meta_parts); ?>
                                        </div>
                                        <?php endif; ?>
                                        <?php if ($show_title) : ?>
                                        <h2 class="title">
                                            <a href="<?php the_permalink(); ?>"><?php echo esc_html($the_title); ?></a>
                                        </h2>
                                        <?php endif; ?>
                                        <?php if ($show_desc) :
                                            if ($excerpt_source === 'content') {
                                                $excerpt = get_the_content(null, false, $post_id);
                                                $excerpt = strip_shortcodes($excerpt);
                                                $excerpt = wp_trim_words($excerpt, $desc_words > 0 ? $desc_words : 55);
                                            } else {
                                                $excerpt = get_the_excerpt($post_id);
                                                if ($desc_words > 0) $excerpt = wp_trim_words($excerpt, $desc_words);
                                            }
                                            if ($excerpt) : ?>
                                        <p class="grt-excerpt"><?php echo wp_kses_post($excerpt); ?></p>
                                            <?php endif;
                                        endif; ?>
                                        <?php if ($show_read_more) : ?>
                                        <a href="<?php the_permalink(); ?>" class="news-btn">
                                            <span class="text">
                                                <span class="text-default"><?php echo esc_html($read_more_text); ?> <i class="fa-regular fa-arrow-up-right"></i></span>
                                                <span class="text-hover"><?php echo esc_html($read_more_text); ?> <i class="fa-regular fa-arrow-up-right"></i></span>
                                            </span>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
                <?php
                $total_pages = $query->max_num_pages;
                if ($show_pagination && $total_pages > 1) :
                    $big = 999999999;
                    $base = str_replace($big, '%#%', esc_url(get_pagenum_link($big)));
                    $links = paginate_links([
                        'base' => $base,
                        'format' => '?paged=%#%',
                        'current' => $paged,
                        'total' => $total_pages,
                        'type' => 'array',
                        'prev_text' => '<i class="fa-solid fa-arrow-up-left"></i>',
                        'next_text' => '<i class="fa-solid fa-arrow-up-right"></i>',
                        'mid_size' => 1,
                        'end_size' => 0,
                    ]);
                    if (!empty($links)) :
                        ?>
                        <div class="page-nav-wrap text-center">
                            <ul class="list-unstyled">
                                <?php foreach ($links as $link) : ?>
                                    <li class="<?php echo (strpos($link, 'current') !== false) ? 'active' : ''; ?>"><?php echo $link; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php
                    endif;
                endif;
                ?>
            </div>
        </section>



<?php
    }
} ?>