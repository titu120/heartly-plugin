<?php

use Elementor\Group_Control_Css_Filter;
use Elementor\Repeater;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Utils;

defined('ABSPATH') || die();

class FT_Volunter_1_Widget extends \Elementor\Widget_Base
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
        return 'ft-volonteer-1';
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
        return esc_html__('FT Volonteer 1', 'ftelements');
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
        // Left content section
        $this->start_controls_section(
            'section_left_content',
            [
                'label' => esc_html__('Left Content', 'ftelements'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'subtitle',
            [
                'label'   => esc_html__('Subtitle', 'ftelements'),
                'type'    => Controls_Manager::TEXT,
                'default' => esc_html__('About our charities', 'ftelements'),
            ]
        );

        $this->add_control(
            'title',
            [
                'label'   => esc_html__('Title', 'ftelements'),
                'type'    => Controls_Manager::TEXTAREA,
                'rows'    => 2,
                'default' => esc_html__("Let's join our community to volunteer", 'ftelements'),
            ]
        );

        $this->add_control(
            'description',
            [
                'label'   => esc_html__('Description', 'ftelements'),
                'type'    => Controls_Manager::TEXTAREA,
                'rows'    => 4,
                'default' => esc_html__('Your generosity brings hope to people facing their hardest moments. With your support, families receive vital resources, children gain access to education, and communities begin to rebuild their lives.', 'ftelements'),
            ]
        );

        $this->add_control(
            'phone_text',
            [
                'label'   => esc_html__('Phone Number (Display)', 'ftelements'),
                'type'    => Controls_Manager::TEXT,
                'default' => '+8 (666) 123-3562',
            ]
        );

        $this->add_control(
            'phone_link',
            [
                'label'   => esc_html__('Phone Link', 'ftelements'),
                'type'    => Controls_Manager::URL,
                'placeholder' => 'tel:+86661233562',
                'default' => [
                    'url' => 'tel:+86661233562',
                ],
            ]
        );

        $this->add_control(
            'button_text',
            [
                'label'   => esc_html__('Button Text', 'ftelements'),
                'type'    => Controls_Manager::TEXT,
                'default' => '',
            ]
        );

        $this->add_control(
            'image',
            [
                'label'   => esc_html__('Image', 'ftelements'),
                'type'    => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->end_controls_section();

        // Form section
        $this->start_controls_section(
            'section_form',
            [
                'label' => esc_html__('Form', 'ftelements'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'form_title',
            [
                'label'       => esc_html__('Form Title', 'ftelements'),
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 2,
                'default'     => esc_html__("We need for your\nvoice, join us!", 'ftelements'),
                'placeholder' => esc_html__('We need for your voice, join us!', 'ftelements'),
            ]
        );

        $this->add_control(
            'form_description',
            [
                'label'       => esc_html__('Form Description', 'ftelements'),
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 3,
                'default'     => esc_html__('A results-driven IT professional with strong expertise in modern web technologies, system architecture.', 'ftelements'),
            ]
        );

        $this->add_control(
            'form_shortcode',
            [
                'label'       => esc_html__('Form Shortcode', 'ftelements'),
                'type'        => Controls_Manager::TEXTAREA,
                'placeholder' => esc_html__('[contact-form-7 id="123" title="Contact form 1"]', 'ftelements'),
                'description' => esc_html__('Paste your form shortcode here (e.g. Contact Form 7, WPForms). The shortcode will replace the default form.', 'ftelements'),
            ]
        );

        $this->end_controls_section();

        // Style: Section
        $this->start_controls_section(
            'section_style_section',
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
                    '{{WRAPPER}} .volunteer-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .volunteer-section' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'section_background',
                'label'    => esc_html__('Background', 'ftelements'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .volunteer-section',
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'section_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .volunteer-section',
            ]
        );
        $this->add_responsive_control(
            'section_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .volunteer-section' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Style: Left - Subtitle
        $this->start_controls_section(
            'section_style_subtitle',
            [
                'label' => esc_html__('Subtitle', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'subtitle_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .volunteer-left-items .grt-sub-title' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'subtitle_icon_color',
            [
                'label'     => esc_html__('Icon Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .volunteer-left-items .grt-sub-title i' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'subtitle_typography',
                'selector' => '{{WRAPPER}} .volunteer-left-items .grt-sub-title',
            ]
        );
        $this->add_responsive_control(
            'subtitle_spacing',
            [
                'label'      => esc_html__('Spacing', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .volunteer-left-items .grt-sub-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'subtitle_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .volunteer-left-items .grt-sub-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Style: Left - Title
        $this->start_controls_section(
            'section_style_title',
            [
                'label' => esc_html__('Title (Left)', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'title_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .volunteer-left-items .grt-section-title .split-title' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'selector' => '{{WRAPPER}} .volunteer-left-items .grt-section-title .split-title',
            ]
        );
        $this->add_responsive_control(
            'title_spacing',
            [
                'label'      => esc_html__('Spacing', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .volunteer-left-items .grt-section-title .split-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'title_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .volunteer-left-items .grt-section-title .split-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Style: Left - Description
        $this->start_controls_section(
            'section_style_description',
            [
                'label' => esc_html__('Description', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'description_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .volunteer-left-items .text' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'description_typography',
                'selector' => '{{WRAPPER}} .volunteer-left-items .text',
            ]
        );
        $this->add_responsive_control(
            'description_spacing',
            [
                'label'      => esc_html__('Spacing', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .volunteer-left-items .text' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'description_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .volunteer-left-items .text' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Style: Phone Button
        $this->start_controls_section(
            'section_style_phone_btn',
            [
                'label' => esc_html__('Phone Button', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'phone_btn_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .volunteer-left-items .theme-btn' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'phone_btn_icon_color',
            [
                'label'     => esc_html__('Icon Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .volunteer-left-items .theme-btn i' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'phone_btn_typography',
                'selector' => '{{WRAPPER}} .volunteer-left-items .theme-btn',
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'phone_btn_background',
                'label'    => esc_html__('Background', 'ftelements'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .volunteer-left-items .theme-btn',
            ]
        );
        $this->add_responsive_control(
            'phone_btn_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .volunteer-left-items .theme-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'phone_btn_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .volunteer-left-items .theme-btn',
            ]
        );
        $this->add_responsive_control(
            'phone_btn_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .volunteer-left-items .theme-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'phone_btn_spacing',
            [
                'label'      => esc_html__('Spacing', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .volunteer-left-items .theme-btn' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'phone_btn_hover_heading',
            [
                'label'     => esc_html__('Hover', 'ftelements'),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );
        $this->add_control(
            'phone_btn_hover_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .volunteer-left-items .theme-btn:hover' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'phone_btn_hover_icon_color',
            [
                'label'     => esc_html__('Icon Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .volunteer-left-items .theme-btn:hover i' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'phone_btn_hover_background',
                'label'    => esc_html__('Background', 'ftelements'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .volunteer-left-items .theme-btn:hover',
            ]
        );
        $this->add_control(
            'phone_btn_hover_border_color',
            [
                'label'     => esc_html__('Border Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .volunteer-left-items .theme-btn:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Style: Image
        $this->start_controls_section(
            'section_style_image',
            [
                'label' => esc_html__('Image', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_responsive_control(
            'image_width',
            [
                'label'      => esc_html__('Width', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .volunter-image img' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'image_max_width',
            [
                'label'      => esc_html__('Max Width', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .volunter-image img' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'image_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .volunter-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'image_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .volunter-image img',
            ]
        );
        $this->add_responsive_control(
            'image_spacing',
            [
                'label'      => esc_html__('Spacing', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .volunter-image' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Css_Filter::get_type(),
            [
                'name'     => 'image_css_filter',
                'selector' => '{{WRAPPER}} .volunter-image img',
            ]
        );
        $this->end_controls_section();

        // Style: Form Title
        $this->start_controls_section(
            'section_style_form_title',
            [
                'label' => esc_html__('Form Title', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'form_title_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .volunteer-form-items .title' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'form_title_typography',
                'selector' => '{{WRAPPER}} .volunteer-form-items .title',
            ]
        );
        $this->add_responsive_control(
            'form_title_spacing',
            [
                'label'      => esc_html__('Spacing', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .volunteer-form-items .title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'form_title_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .volunteer-form-items .title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Style: Form Description
        $this->start_controls_section(
            'section_style_form_desc',
            [
                'label' => esc_html__('Form Description', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'form_desc_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .volunteer-form-items > p' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'form_desc_typography',
                'selector' => '{{WRAPPER}} .volunteer-form-items > p',
            ]
        );
        $this->add_responsive_control(
            'form_desc_spacing',
            [
                'label'      => esc_html__('Spacing', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .volunteer-form-items > p' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'form_desc_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .volunteer-form-items > p' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Style: Form Inputs
        $this->start_controls_section(
            'section_style_form_inputs',
            [
                'label' => esc_html__('Form Inputs', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'input_color',
            [
                'label'     => esc_html__('Text Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .volunteer-form-items .form-clt input[type="text"], {{WRAPPER}} .volunteer-form-items .form-clt input[type="email"]' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'input_placeholder_color',
            [
                'label'     => esc_html__('Placeholder Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .volunteer-form-items .form-clt input::placeholder' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'input_typography',
                'selector' => '{{WRAPPER}} .volunteer-form-items .form-clt input',
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'input_background',
                'label'    => esc_html__('Background', 'ftelements'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .volunteer-form-items .form-clt input[type="text"], {{WRAPPER}} .volunteer-form-items .form-clt input[type="email"]',
            ]
        );
        $this->add_responsive_control(
            'input_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .volunteer-form-items .form-clt input[type="text"], {{WRAPPER}} .volunteer-form-items .form-clt input[type="email"]' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'input_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .volunteer-form-items .form-clt input[type="text"], {{WRAPPER}} .volunteer-form-items .form-clt input[type="email"]',
            ]
        );
        $this->add_responsive_control(
            'input_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .volunteer-form-items .form-clt input[type="text"], {{WRAPPER}} .volunteer-form-items .form-clt input[type="email"]' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'input_spacing',
            [
                'label'      => esc_html__('Spacing Between', 'ftelements'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .volunteer-form-items .form-clt' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Style: Submit Button
        $this->start_controls_section(
            'section_style_submit_btn',
            [
                'label' => esc_html__('Submit Button', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'submit_btn_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .volunteer-form-items .form-clt .theme-btn' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'submit_btn_icon_color',
            [
                'label'     => esc_html__('Icon Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .volunteer-form-items .form-clt .theme-btn i' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'submit_btn_typography',
                'selector' => '{{WRAPPER}} .volunteer-form-items .form-clt .theme-btn',
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'submit_btn_background',
                'label'    => esc_html__('Background', 'ftelements'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .volunteer-form-items .form-clt .theme-btn',
            ]
        );
        $this->add_responsive_control(
            'submit_btn_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .volunteer-form-items .form-clt .theme-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'submit_btn_border',
                'label'    => esc_html__('Border', 'ftelements'),
                'selector' => '{{WRAPPER}} .volunteer-form-items .form-clt .theme-btn',
            ]
        );
        $this->add_responsive_control(
            'submit_btn_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .volunteer-form-items .form-clt .theme-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'submit_btn_hover_heading',
            [
                'label'     => esc_html__('Hover', 'ftelements'),
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );
        $this->add_control(
            'submit_btn_hover_color',
            [
                'label'     => esc_html__('Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .volunteer-form-items .form-clt .theme-btn:hover' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'submit_btn_hover_icon_color',
            [
                'label'     => esc_html__('Icon Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .volunteer-form-items .form-clt .theme-btn:hover i' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name'     => 'submit_btn_hover_background',
                'label'    => esc_html__('Background', 'ftelements'),
                'types'    => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .volunteer-form-items .form-clt .theme-btn:hover',
            ]
        );
        $this->add_control(
            'submit_btn_hover_border_color',
            [
                'label'     => esc_html__('Border Color', 'ftelements'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .volunteer-form-items .form-clt .theme-btn:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Style: Shortcode Form wrapper
        $this->start_controls_section(
            'section_style_shortcode_form',
            [
                'label' => esc_html__('Shortcode Form', 'ftelements'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_responsive_control(
            'shortcode_form_margin',
            [
                'label'      => esc_html__('Margin', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .volunteer-form-items .grt-form-shortcode' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'shortcode_form_padding',
            [
                'label'      => esc_html__('Padding', 'ftelements'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .volunteer-form-items .grt-form-shortcode' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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

        $subtitle       = $settings['subtitle'] ?? '';
        $title          = $settings['title'] ?? '';
        $description    = $settings['description'] ?? '';
        $phone_text     = $settings['phone_text'] ?? '';
        $phone_link     = $settings['phone_link'] ?? [];
        $button_text    = $settings['button_text'] ?? '';
        $image          = $settings['image'] ?? [];
        $form_title     = $settings['form_title'] ?? '';
        $form_desc      = $settings['form_description'] ?? '';
        $form_shortcode = $settings['form_shortcode'] ?? '';

        $phone_url = ! empty( $phone_link['url'] ) ? $phone_link['url'] : ( $phone_text ? 'tel:' . preg_replace( '/\s+/', '', $phone_text ) : '#' );
        $image_url = ! empty( $image['url'] ) ? $image['url'] : '';
        $image_alt = ! empty( $image['alt'] ) ? $image['alt'] : esc_attr__( 'Volunteer', 'ftelements' );
        ?>
        <section class="volunteer-section fix section-padding">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="volunteer-left-items">
                            <div class="grt-section-title mb-0">
                                <?php if ( $subtitle ) : ?>
                                    <span class="grt-sub-title tz-sub-tilte tz-sub-anim tx-subTitle">
                                        <i class="fa-sharp fa-solid fa-heart"></i> <?php echo esc_html( $subtitle ); ?>
                                    </span>
                                <?php endif; ?>
                                <?php if ( $title ) : ?>
                                    <h2 class="split-title"><?php echo wp_kses_post( nl2br( $title ) ); ?></h2>
                                <?php endif; ?>
                            </div>
                            <?php if ( $description ) : ?>
                                <p class="text wow fadeInUp" data-wow-delay=".3s"><?php echo esc_html( $description ); ?></p>
                            <?php endif; ?>
                            <?php if ( $phone_text || $button_text ) : ?>
                                <a href="<?php echo esc_url( $phone_url ); ?>" class="theme-btn wow fadeInUp" data-wow-delay=".5s">
                                    <i class="fa-sharp fa-solid fa-phone"></i> <?php echo esc_html( $phone_text ?: $button_text ); ?>
                                </a>
                            <?php endif; ?>
                            <?php if ( $image_url ) : ?>
                                <div class="volunter-image wow fadeInUp" data-wow-delay=".7s">
                                    <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>">
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="volunteer-form-items">
                            <?php if ( $form_title ) : ?>
                                <h3 class="title split-title"><?php echo wp_kses_post( nl2br( $form_title ) ); ?></h3>
                            <?php endif; ?>
                            <?php if ( $form_desc ) : ?>
                                <p class="wow fadeInUp"><?php echo esc_html( $form_desc ); ?></p>
                            <?php endif; ?>
                            <?php if ( ! empty( $form_shortcode ) ) : ?>
                                <div class="grt-form-shortcode wow fadeInUp" data-wow-delay=".3s">
                                    <?php echo do_shortcode( $form_shortcode ); ?>
                                </div>
                            <?php else : ?>
                                <form action="#">
                                    <div class="row g-3 wow fadeInUp" data-wow-delay=".3s">
                                        <div class="col-md-12">
                                            <div class="form-clt">
                                                <input type="text" placeholder="<?php esc_attr_e( 'Full name *', 'ftelements' ); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-clt">
                                                <input type="email" placeholder="<?php esc_attr_e( 'Email address *', 'ftelements' ); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-clt">
                                                <input type="text" placeholder="<?php esc_attr_e( 'Phone number *', 'ftelements' ); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-clt">
                                                <input type="text" placeholder="<?php esc_attr_e( 'Birth date *', 'ftelements' ); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-clt">
                                                <input type="text" placeholder="<?php esc_attr_e( 'Address *', 'ftelements' ); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-clt">
                                                <input type="text" placeholder="<?php esc_attr_e( 'Occupation *', 'ftelements' ); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-clt">
                                                <button type="submit" class="theme-btn w-100">
                                                    <?php esc_html_e( 'Submit now', 'ftelements' ); ?> <i class="fa-regular fa-arrow-up-right"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>










<?php
    }
} ?>