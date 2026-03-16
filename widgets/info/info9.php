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

class FT_Info_9_Widget extends \Elementor\Widget_Base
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
        return 'ft-info-9';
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
        return esc_html__('FT Info 9', 'ftelements');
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
        // Content: General
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('Content', 'tp-elements'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'logo',
            [
                'label' => esc_html__('Logo', 'tp-elements'),
                'type' => Controls_Manager::MEDIA,
                'default' => ['url' => \Elementor\Utils::get_placeholder_image_src()],
            ]
        );

        $this->add_control(
            'logo_link',
            [
                'label' => esc_html__('Logo Link', 'tp-elements'),
                'type' => Controls_Manager::URL,
                'placeholder' => home_url('/'),
                'default' => ['url' => home_url('/')],
            ]
        );

        $this->add_control(
            'description',
            [
                'label' => esc_html__('Description', 'tp-elements'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => 'Developing personalized charity journeys to increase donor satisfaction strengthen community trust and expand our humanitarian by global philanthropic.',
                'rows' => 4,
            ]
        );

        $this->add_control(
            'contact_title',
            [
                'label' => esc_html__('Contact Section Title', 'tp-elements'),
                'type' => Controls_Manager::TEXT,
                'default' => 'Contact Info',
            ]
        );

        $this->add_control(
            'phone_label',
            [
                'label' => esc_html__('Phone Label', 'tp-elements'),
                'type' => Controls_Manager::TEXT,
                'default' => 'Phone',
            ]
        );

        $this->add_control(
            'phone',
            [
                'label' => esc_html__('Phone', 'tp-elements'),
                'type' => Controls_Manager::TEXT,
                'default' => '+1 (800) 555-0123',
            ]
        );

        $this->add_control(
            'phone_link',
            [
                'label' => esc_html__('Phone Link', 'tp-elements'),
                'type' => Controls_Manager::URL,
                'placeholder' => 'tel:+18005550123',
                'default' => ['url' => 'tel:+18005550123'],
            ]
        );

        $this->add_control(
            'email_label',
            [
                'label' => esc_html__('Email Label', 'tp-elements'),
                'type' => Controls_Manager::TEXT,
                'default' => 'Email',
            ]
        );

        $this->add_control(
            'email',
            [
                'label' => esc_html__('Email', 'tp-elements'),
                'type' => Controls_Manager::TEXT,
                'default' => 'hello@heartly.com',
            ]
        );

        $this->add_control(
            'email_link',
            [
                'label' => esc_html__('Email Link', 'tp-elements'),
                'type' => Controls_Manager::URL,
                'placeholder' => 'mailto:hello@heartly.com',
                'default' => ['url' => 'mailto:hello@heartly.com'],
            ]
        );

        $this->add_control(
            'location_label',
            [
                'label' => esc_html__('Location Label', 'tp-elements'),
                'type' => Controls_Manager::TEXT,
                'default' => 'Location',
            ]
        );

        $this->add_control(
            'location',
            [
                'label' => esc_html__('Location', 'tp-elements'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => '374 William S Canning Blvd USA',
                'rows' => 2,
            ]
        );

        $this->add_control(
            'follow_label',
            [
                'label' => esc_html__('Follow Label', 'tp-elements'),
                'type' => Controls_Manager::TEXT,
                'default' => 'Follow us:',
            ]
        );

        $social_repeater = new Repeater();
        $social_repeater->add_control(
            'link',
            [
                'label' => esc_html__('Link', 'tp-elements'),
                'type' => Controls_Manager::URL,
                'placeholder' => '#',
                'show_external' => true,
                'default' => [
                    'url' => '#',
                    'is_external' => true,
                    'nofollow' => true,
                ],
            ]
        );

        $this->add_control(
            'social_links',
            [
                'label' => esc_html__('Social Links', 'tp-elements'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $social_repeater->get_controls(),
                'default' => [
                    ['link' => ['url' => '#']],
                    ['link' => ['url' => '#']],
                    ['link' => ['url' => '#']],
                    ['link' => ['url' => '#']],
                ],
                'title_field' => '{{{ link.url }}}',
            ]
        );

        $this->end_controls_section();

        // Style: Wrapper
        $this->start_controls_section(
            'style_wrapper',
            [
                'label' => esc_html__('Wrapper', 'tp-elements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'wrapper_padding',
            [
                'label' => esc_html__('Padding', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .offcanvas__wrapper' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'wrapper_margin',
            [
                'label' => esc_html__('Margin', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .offcanvas__wrapper' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'wrapper_background',
                'label' => esc_html__('Background', 'tp-elements'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .offcanvas__wrapper',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'wrapper_border',
                'label' => esc_html__('Border', 'tp-elements'),
                'selector' => '{{WRAPPER}} .offcanvas__wrapper',
            ]
        );

        $this->add_responsive_control(
            'wrapper_border_radius',
            [
                'label' => esc_html__('Border Radius', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .offcanvas__wrapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Content
        $this->start_controls_section(
            'style_content',
            [
                'label' => esc_html__('Content', 'tp-elements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'content_padding',
            [
                'label' => esc_html__('Padding', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .offcanvas__content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'content_margin',
            [
                'label' => esc_html__('Margin', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .offcanvas__content' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'content_background',
                'label' => esc_html__('Background', 'tp-elements'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .offcanvas__content',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'content_border',
                'label' => esc_html__('Border', 'tp-elements'),
                'selector' => '{{WRAPPER}} .offcanvas__content',
            ]
        );

        $this->add_responsive_control(
            'content_border_radius',
            [
                'label' => esc_html__('Border Radius', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .offcanvas__content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Top bar (logo + close)
        $this->start_controls_section(
            'style_top_bar',
            [
                'label' => esc_html__('Top Bar', 'tp-elements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'top_bar_padding',
            [
                'label' => esc_html__('Padding', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .offcanvas__top' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'top_bar_margin',
            [
                'label' => esc_html__('Margin', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .offcanvas__top' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'top_bar_gap',
            [
                'label' => esc_html__('Gap Between Logo & Close', 'tp-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => ['px' => ['min' => 0, 'max' => 100]],
                'selectors' => [
                    '{{WRAPPER}} .offcanvas__top' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Logo
        $this->start_controls_section(
            'style_logo',
            [
                'label' => esc_html__('Logo', 'tp-elements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'logo_width',
            [
                'label' => esc_html__('Width', 'tp-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em', 'rem'],
                'range' => ['px' => ['min' => 0, 'max' => 500]],
                'selectors' => [
                    '{{WRAPPER}} .offcanvas__logo img' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'logo_max_width',
            [
                'label' => esc_html__('Max Width', 'tp-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em', 'rem'],
                'range' => ['px' => ['min' => 0, 'max' => 500]],
                'selectors' => [
                    '{{WRAPPER}} .offcanvas__logo img' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'logo_height',
            [
                'label' => esc_html__('Height', 'tp-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => ['px' => ['min' => 0, 'max' => 200]],
                'selectors' => [
                    '{{WRAPPER}} .offcanvas__logo img' => 'height: {{SIZE}}{{UNIT}}; object-fit: contain;',
                ],
            ]
        );

        $this->add_responsive_control(
            'logo_padding',
            [
                'label' => esc_html__('Padding', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .offcanvas__logo' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'logo_margin',
            [
                'label' => esc_html__('Margin', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .offcanvas__logo' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'logo_border',
                'label' => esc_html__('Border', 'tp-elements'),
                'selector' => '{{WRAPPER}} .offcanvas__logo',
            ]
        );

        $this->add_responsive_control(
            'logo_border_radius',
            [
                'label' => esc_html__('Border Radius', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .offcanvas__logo' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Close button
        $this->start_controls_section(
            'style_close_button',
            [
                'label' => esc_html__('Close Button', 'tp-elements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'close_icon_size',
            [
                'label' => esc_html__('Icon Size', 'tp-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => ['px' => ['min' => 0, 'max' => 100]],
                'selectors' => [
                    '{{WRAPPER}} .offcanvas__close button i' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('close_button_tabs');

        $this->start_controls_tab('close_normal', ['label' => esc_html__('Normal', 'tp-elements')]);
        $this->add_control(
            'close_color',
            [
                'label' => esc_html__('Color', 'tp-elements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => ['{{WRAPPER}} .offcanvas__close button' => 'color: {{VALUE}};'],
            ]
        );
        $this->add_control(
            'close_bg_color',
            [
                'label' => esc_html__('Background Color', 'tp-elements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => ['{{WRAPPER}} .offcanvas__close button' => 'background-color: {{VALUE}};'],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'close_border',
                'label' => esc_html__('Border', 'tp-elements'),
                'selector' => '{{WRAPPER}} .offcanvas__close button',
            ]
        );
        $this->end_controls_tab();

        $this->start_controls_tab('close_hover', ['label' => esc_html__('Hover', 'tp-elements')]);
        $this->add_control(
            'close_hover_color',
            [
                'label' => esc_html__('Color', 'tp-elements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => ['{{WRAPPER}} .offcanvas__close button:hover' => 'color: {{VALUE}};'],
            ]
        );
        $this->add_control(
            'close_hover_bg_color',
            [
                'label' => esc_html__('Background Color', 'tp-elements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => ['{{WRAPPER}} .offcanvas__close button:hover' => 'background-color: {{VALUE}};'],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'close_hover_border',
                'label' => esc_html__('Border', 'tp-elements'),
                'selector' => '{{WRAPPER}} .offcanvas__close button:hover',
            ]
        );
        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->add_responsive_control(
            'close_padding',
            [
                'label' => esc_html__('Padding', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .offcanvas__close button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'close_margin',
            [
                'label' => esc_html__('Margin', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .offcanvas__close button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'close_border_radius',
            [
                'label' => esc_html__('Border Radius', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .offcanvas__close button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Description
        $this->start_controls_section(
            'style_description',
            [
                'label' => esc_html__('Description', 'tp-elements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography',
                'label' => esc_html__('Typography', 'tp-elements'),
                'selector' => '{{WRAPPER}} .offcanvas__content .text',
            ]
        );

        $this->add_control(
            'description_color',
            [
                'label' => esc_html__('Color', 'tp-elements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => ['{{WRAPPER}} .offcanvas__content .text' => 'color: {{VALUE}};'],
            ]
        );

        $this->add_responsive_control(
            'description_padding',
            [
                'label' => esc_html__('Padding', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .offcanvas__content .text' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'description_margin',
            [
                'label' => esc_html__('Margin', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .offcanvas__content .text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Contact section
        $this->start_controls_section(
            'style_contact_section',
            [
                'label' => esc_html__('Contact Section', 'tp-elements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'contact_section_padding',
            [
                'label' => esc_html__('Padding', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .off-contact-info' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'contact_section_margin',
            [
                'label' => esc_html__('Margin', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .off-contact-info' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'contact_section_background',
                'label' => esc_html__('Background', 'tp-elements'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .off-contact-info',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'contact_section_border',
                'label' => esc_html__('Border', 'tp-elements'),
                'selector' => '{{WRAPPER}} .off-contact-info',
            ]
        );

        $this->add_responsive_control(
            'contact_section_border_radius',
            [
                'label' => esc_html__('Border Radius', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .off-contact-info' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'contact_details_gap',
            [
                'label' => esc_html__('Gap Between Items', 'tp-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => ['px' => ['min' => 0, 'max' => 80]],
                'selectors' => [
                    '{{WRAPPER}} .off-contact-info .contact-details + .contact-details' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Contact title (info-title)
        $this->start_controls_section(
            'style_contact_title',
            [
                'label' => esc_html__('Contact Title', 'tp-elements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'contact_title_typography',
                'label' => esc_html__('Typography', 'tp-elements'),
                'selector' => '{{WRAPPER}} .off-contact-info .info-title',
            ]
        );

        $this->add_control(
            'contact_title_color',
            [
                'label' => esc_html__('Color', 'tp-elements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => ['{{WRAPPER}} .off-contact-info .info-title' => 'color: {{VALUE}};'],
            ]
        );

        $this->add_responsive_control(
            'contact_title_padding',
            [
                'label' => esc_html__('Padding', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .off-contact-info .info-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'contact_title_margin',
            [
                'label' => esc_html__('Margin', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .off-contact-info .info-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Contact labels (sub-info)
        $this->start_controls_section(
            'style_contact_labels',
            [
                'label' => esc_html__('Contact Labels', 'tp-elements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'contact_labels_typography',
                'label' => esc_html__('Typography', 'tp-elements'),
                'selector' => '{{WRAPPER}} .off-contact-info .sub-info',
            ]
        );

        $this->add_control(
            'contact_labels_color',
            [
                'label' => esc_html__('Color', 'tp-elements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => ['{{WRAPPER}} .off-contact-info .sub-info' => 'color: {{VALUE}};'],
            ]
        );

        $this->add_responsive_control(
            'contact_labels_padding',
            [
                'label' => esc_html__('Padding', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .off-contact-info .sub-info' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'contact_labels_margin',
            [
                'label' => esc_html__('Margin', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .off-contact-info .sub-info' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Contact details text & links
        $this->start_controls_section(
            'style_contact_details',
            [
                'label' => esc_html__('Contact Details Text', 'tp-elements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'contact_details_typography',
                'label' => esc_html__('Typography', 'tp-elements'),
                'selector' => '{{WRAPPER}} .off-contact-info .contact-details p, {{WRAPPER}} .off-contact-info .contact-details a',
            ]
        );

        $this->start_controls_tabs('contact_details_tabs');

        $this->start_controls_tab('contact_details_normal', ['label' => esc_html__('Normal', 'tp-elements')]);
        $this->add_control(
            'contact_details_color',
            [
                'label' => esc_html__('Color', 'tp-elements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .off-contact-info .contact-details p' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .off-contact-info .contact-details a' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'contact_details_text_decoration',
            [
                'label' => esc_html__('Text Decoration', 'tp-elements'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '' => esc_html__('Default', 'tp-elements'),
                    'underline' => esc_html__('Underline', 'tp-elements'),
                    'overline' => esc_html__('Overline', 'tp-elements'),
                    'line-through' => esc_html__('Line Through', 'tp-elements'),
                    'none' => esc_html__('None', 'tp-elements'),
                ],
                'selectors' => ['{{WRAPPER}} .off-contact-info .contact-details a' => 'text-decoration: {{VALUE}};'],
            ]
        );
        $this->end_controls_tab();

        $this->start_controls_tab('contact_details_hover', ['label' => esc_html__('Hover', 'tp-elements')]);
        $this->add_control(
            'contact_details_hover_color',
            [
                'label' => esc_html__('Color', 'tp-elements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .off-contact-info .contact-details a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'contact_details_hover_text_decoration',
            [
                'label' => esc_html__('Text Decoration', 'tp-elements'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '' => esc_html__('Default', 'tp-elements'),
                    'underline' => esc_html__('Underline', 'tp-elements'),
                    'overline' => esc_html__('Overline', 'tp-elements'),
                    'line-through' => esc_html__('Line Through', 'tp-elements'),
                    'none' => esc_html__('None', 'tp-elements'),
                ],
                'selectors' => ['{{WRAPPER}} .off-contact-info .contact-details a:hover' => 'text-decoration: {{VALUE}};'],
            ]
        );
        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->add_responsive_control(
            'contact_details_padding',
            [
                'label' => esc_html__('Padding', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .off-contact-info .contact-details p' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'contact_details_margin',
            [
                'label' => esc_html__('Margin', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .off-contact-info .contact-details p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Social icon list wrapper
        $this->start_controls_section(
            'style_social_list',
            [
                'label' => esc_html__('Social List Wrapper', 'tp-elements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'social_list_padding',
            [
                'label' => esc_html__('Padding', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .social-icon-list' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'social_list_margin',
            [
                'label' => esc_html__('Margin', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .social-icon-list' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'social_list_background',
                'label' => esc_html__('Background', 'tp-elements'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .social-icon-list',
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'social_list_border',
                'label' => esc_html__('Border', 'tp-elements'),
                'selector' => '{{WRAPPER}} .social-icon-list',
            ]
        );

        $this->add_responsive_control(
            'social_list_border_radius',
            [
                'label' => esc_html__('Border Radius', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .social-icon-list' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'social_list_gap',
            [
                'label' => esc_html__('Gap Between Title & Icons', 'tp-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => ['px' => ['min' => 0, 'max' => 80]],
                'selectors' => [
                    '{{WRAPPER}} .social-icon-list' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Follow title
        $this->start_controls_section(
            'style_follow_title',
            [
                'label' => esc_html__('Follow Title', 'tp-elements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'follow_title_typography',
                'label' => esc_html__('Typography', 'tp-elements'),
                'selector' => '{{WRAPPER}} .social-icon-list .follow-title',
            ]
        );

        $this->add_control(
            'follow_title_color',
            [
                'label' => esc_html__('Color', 'tp-elements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => ['{{WRAPPER}} .social-icon-list .follow-title' => 'color: {{VALUE}};'],
            ]
        );

        $this->add_responsive_control(
            'follow_title_padding',
            [
                'label' => esc_html__('Padding', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .social-icon-list .follow-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'follow_title_margin',
            [
                'label' => esc_html__('Margin', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .social-icon-list .follow-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style: Social Icons
        $this->start_controls_section(
            'style_social_icons',
            [
                'label' => esc_html__('Social Icons', 'tp-elements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'social_icon_size',
            [
                'label' => esc_html__('Icon Size', 'tp-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => ['px' => ['min' => 0, 'max' => 100]],
                'selectors' => [
                    '{{WRAPPER}} .social-icon-list .social-icon a i' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .social-icon-list .social-icon a svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'social_icon_container_size',
            [
                'label' => esc_html__('Container Width & Height', 'tp-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => ['px' => ['min' => 0, 'max' => 200]],
                'selectors' => [
                    '{{WRAPPER}} .social-icon-list .social-icon a' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('social_icons_tabs');

        $this->start_controls_tab('social_normal', ['label' => esc_html__('Normal', 'tp-elements')]);
        $this->add_control(
            'social_icon_color',
            [
                'label' => esc_html__('Color', 'tp-elements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .social-icon-list .social-icon a' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .social-icon-list .social-icon a svg' => 'fill: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'social_icon_bg_color',
            [
                'label' => esc_html__('Background Color', 'tp-elements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .social-icon-list .social-icon a' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'social_icon_border',
                'label' => esc_html__('Border', 'tp-elements'),
                'selector' => '{{WRAPPER}} .social-icon-list .social-icon a',
            ]
        );
        $this->end_controls_tab();

        $this->start_controls_tab('social_hover', ['label' => esc_html__('Hover', 'tp-elements')]);
        $this->add_control(
            'social_icon_hover_color',
            [
                'label' => esc_html__('Color', 'tp-elements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .social-icon-list .social-icon a:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .social-icon-list .social-icon a:hover svg' => 'fill: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'social_icon_hover_bg_color',
            [
                'label' => esc_html__('Background Color', 'tp-elements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .social-icon-list .social-icon a:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'social_icon_hover_border',
                'label' => esc_html__('Border', 'tp-elements'),
                'selector' => '{{WRAPPER}} .social-icon-list .social-icon a:hover',
            ]
        );
        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->add_responsive_control(
            'social_icon_padding',
            [
                'label' => esc_html__('Padding', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .social-icon-list .social-icon a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'social_icon_margin',
            [
                'label' => esc_html__('Item Margin', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .social-icon-list .social-icon a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'social_icon_gap',
            [
                'label' => esc_html__('Gap Between Icons', 'tp-elements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => ['px' => ['min' => 0, 'max' => 50]],
                'selectors' => [
                    '{{WRAPPER}} .social-icon-list .social-icon a + a' => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'social_icon_border_radius',
            [
                'label' => esc_html__('Border Radius', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .social-icon-list .social-icon a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'social_icon_wrapper_padding',
            [
                'label' => esc_html__('Icons Wrapper Padding', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .social-icon-list .social-icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'social_icon_wrapper_margin',
            [
                'label' => esc_html__('Icons Wrapper Margin', 'tp-elements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .social-icon-list .social-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    private static function get_social_icons()
    {
        return [
            'fab fa-facebook-f',
            'fab fa-twitter',
            'fab fa-vimeo-v',
            'fab fa-pinterest-p',
            'fab fa-instagram',
            'fab fa-linkedin-in',
            'fab fa-youtube',
            'fab fa-tiktok',
            'fab fa-whatsapp',
            'fab fa-snapchat-ghost',
        ];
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
        $social_icons = self::get_social_icons();

        $logo_url = !empty($settings['logo']['url']) ? $settings['logo']['url'] : '';
        $logo_link = !empty($settings['logo_link']['url']) ? $settings['logo_link']['url'] : home_url('/');
        $logo_target = !empty($settings['logo_link']['is_external']) ? ' target="_blank"' : '';
        $logo_nofollow = !empty($settings['logo_link']['nofollow']) ? ' rel="nofollow"' : '';

        $phone_url = !empty($settings['phone_link']['url']) ? $settings['phone_link']['url'] : '';
        $email_url = !empty($settings['email_link']['url']) ? $settings['email_link']['url'] : '';
        ?>






        <div class="offcanvas__wrapperr">
            <div class="offcanvas__content">
                <div class="offcanvas__top d-flex justify-content-between align-items-center">
                    <div class="offcanvas__logo">
                        <?php if ($logo_url) : ?>
                            <a href="<?php echo esc_url($logo_link); ?>"<?php echo $logo_target . $logo_nofollow; ?>>
                                <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if (!empty($settings['description'])) : ?>
                    <p class="text d-none d-xl-block"><?php echo esc_html($settings['description']); ?></p>
                <?php endif; ?>
                <div class="mobile-menu fix"></div>
                <div class="off-contact-info">
                    <?php if (!empty($settings['contact_title'])) : ?>
                        <span class="info-title"><?php echo esc_html($settings['contact_title']); ?></span>
                    <?php endif; ?>
                    <?php if (!empty($settings['phone'])) : ?>
                        <div class="contact-details">
                            <?php if (!empty($settings['phone_label'])) : ?>
                                <span class="sub-info"><?php echo esc_html($settings['phone_label']); ?></span>
                            <?php endif; ?>
                            <p>
                                <?php if ($phone_url) : ?>
                                    <a href="<?php echo esc_url($phone_url); ?>"><?php echo esc_html($settings['phone']); ?></a>
                                <?php else : ?>
                                    <?php echo esc_html($settings['phone']); ?>
                                <?php endif; ?>
                            </p>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($settings['email'])) : ?>
                        <div class="contact-details">
                            <?php if (!empty($settings['email_label'])) : ?>
                                <span class="sub-info"><?php echo esc_html($settings['email_label']); ?></span>
                            <?php endif; ?>
                            <p>
                                <?php if ($email_url) : ?>
                                    <a href="<?php echo esc_url($email_url); ?>"><?php echo esc_html($settings['email']); ?></a>
                                <?php else : ?>
                                    <?php echo esc_html($settings['email']); ?>
                                <?php endif; ?>
                            </p>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($settings['location'])) : ?>
                        <div class="contact-details">
                            <?php if (!empty($settings['location_label'])) : ?>
                                <span class="sub-info"><?php echo esc_html($settings['location_label']); ?></span>
                            <?php endif; ?>
                            <p><?php echo esc_html($settings['location']); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php if (!empty($settings['social_links'])) : ?>
                <div class="social-icon-list">
                    <?php if (!empty($settings['follow_label'])) : ?>
                        <span class="follow-title"><?php echo esc_html($settings['follow_label']); ?></span>
                    <?php endif; ?>
                    <div class="social-icon d-flex align-items-center">
                        <?php foreach ($settings['social_links'] as $index => $item) :
                            $icon_class = isset($social_icons[$index]) ? $social_icons[$index] : 'fab fa-link';
                            $link_url = !empty($item['link']['url']) ? $item['link']['url'] : '#';
                            $target = !empty($item['link']['is_external']) ? ' target="_blank"' : '';
                            $nofollow = !empty($item['link']['nofollow']) ? ' rel="nofollow"' : '';
                            ?>
                            <a href="<?php echo esc_url($link_url); ?>"<?php echo $target . $nofollow; ?>><i class="<?php echo esc_attr($icon_class); ?>"></i></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>







<?php
    }
} ?>