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

class FT_Team_Skill_Widget extends \Elementor\Widget_Base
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
        return 'ft-skill';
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
        return esc_html__('FT Team Skill', 'ftelements');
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
        // ------------- Content Tab -------------
        $this->start_controls_section(
            'section_skills_content',
            [
                'label' => esc_html__('Skills', 'ftelements'),
            ]
        );

        $this->add_control(
            'skills_title',
            [
                'label' => esc_html__('Title', 'ftelements'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Skills', 'ftelements'),
            ]
        );

        $repeater_skills = new Repeater();

        $repeater_skills->add_control(
            'skill_title',
            [
                'label' => esc_html__('Title', 'ftelements'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Funding', 'ftelements'),
            ]
        );

        $repeater_skills->add_control(
            'skill_percentage',
            [
                'label' => esc_html__('Percentage (%)', 'ftelements'),
                'type' => Controls_Manager::NUMBER,
                'default' => 69,
                'min' => 0,
                'max' => 100,
            ]
        );

        $repeater_skills->add_control(
            'skill_style',
            [
                'label' => esc_html__('Style', 'ftelements'),
                'type' => Controls_Manager::SELECT,
                'default' => '',
                'options' => [
                    '' => esc_html__('Style 1', 'ftelements'),
                    'style-two' => esc_html__('Style 2', 'ftelements'),
                    'style-three' => esc_html__('Style 3', 'ftelements'),
                ],
            ]
        );

        $this->add_control(
            'skills_list',
            [
                'label' => esc_html__('Skills List', 'ftelements'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater_skills->get_controls(),
                'default' => [
                    [
                        'skill_title' => esc_html__('Funding', 'ftelements'),
                        'skill_percentage' => 69,
                        'skill_style' => '',
                    ],
                    [
                        'skill_title' => esc_html__('Donations', 'ftelements'),
                        'skill_percentage' => 80,
                        'skill_style' => 'style-two',
                    ],
                    [
                        'skill_title' => esc_html__('Humanity', 'ftelements'),
                        'skill_percentage' => 98,
                        'skill_style' => 'style-three',
                    ],
                ],
                'title_field' => '{{{ skill_title }}}',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_career_content',
            [
                'label' => esc_html__('Career', 'ftelements'),
            ]
        );

        $this->add_control(
            'career_title',
            [
                'label' => esc_html__('Title', 'ftelements'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Career', 'ftelements'),
            ]
        );

        $repeater_careers = new Repeater();

        $repeater_careers->add_control(
            'career_year',
            [
                'label' => esc_html__('Year', 'ftelements'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('2020', 'ftelements'),
            ]
        );

        $repeater_careers->add_control(
            'career_desc',
            [
                'label' => esc_html__('Description', 'ftelements'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('My career journey began in business analysis, where I honed my skills in market research, financial assessment, and operational optimization. Over the years, I progressed into leadership roles, managing.', 'ftelements'),
            ]
        );

        $this->add_control(
            'careers_list',
            [
                'label' => esc_html__('Careers List', 'ftelements'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater_careers->get_controls(),
                'default' => [
                    [
                        'career_year' => esc_html__('2020', 'ftelements'),
                        'career_desc' => esc_html__('My career journey began in business analysis, where I honed my skills in market research, financial assessment, and operational optimization. Over the years, I progressed into leadership roles, managing.', 'ftelements'),
                    ],
                    [
                        'career_year' => esc_html__('2024', 'ftelements'),
                        'career_desc' => esc_html__('I have successfully led projects that enhanced operational efficiency, strengthened brand positioning, and increased revenue streams. With experience in global market digital transformation.', 'ftelements'),
                    ],
                ],
                'title_field' => '{{{ career_year }}}',
            ]
        );

        $this->end_controls_section();

        // ------------- Style Tab -------------

        // Section Style
        $this->start_controls_section(
            'section_style_section',
            [
                'label' => esc_html__('Section Style', 'ftelements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'section_padding',
            [
                'label' => esc_html__('Padding', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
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
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .team-details-section' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'section_bg',
                'label' => esc_html__('Background', 'ftelements'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .team-details-section',
            ]
        );

        $this->end_controls_section();

        // Skills Style
        $this->start_controls_section(
            'section_style_skills',
            [
                'label' => esc_html__('Skills Style', 'ftelements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'skills_heading_title',
            [
                'label' => esc_html__('Title Settings', 'ftelements'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'skills_title_color',
            [
                'label' => esc_html__('Color', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .skill-content h3' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'skills_title_typography',
                'selector' => '{{WRAPPER}} .team-skill-area .skill-content h3',
            ]
        );

        $this->add_responsive_control(
            'skills_title_margin',
            [
                'label' => esc_html__('Margin', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .skill-content h3' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'skills_heading_list_title',
            [
                'label' => esc_html__('Skill Title Settings', 'ftelements'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'skills_list_title_color',
            [
                'label' => esc_html__('Color', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .skill-content .progress-wrap .pro-items .pro-head .title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'skills_list_title_typography',
                'selector' => '{{WRAPPER}} .team-skill-area .skill-content .progress-wrap .pro-items .pro-head .title',
            ]
        );

        $this->add_responsive_control(
            'skills_list_title_margin',
            [
                'label' => esc_html__('Margin', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .skill-content .progress-wrap .pro-items .pro-head .title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'skills_heading_list_percentage',
            [
                'label' => esc_html__('Skill Percentage Settings', 'ftelements'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'skills_list_percentage_color',
            [
                'label' => esc_html__('Color', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .skill-content .progress-wrap .pro-items .pro-head .point' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'skills_list_percentage_typography',
                'selector' => '{{WRAPPER}} .team-skill-area .skill-content .progress-wrap .pro-items .pro-head .point',
            ]
        );

        $this->add_responsive_control(
            'skills_list_percentage_margin',
            [
                'label' => esc_html__('Margin', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .skill-content .progress-wrap .pro-items .pro-head .point' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'skills_heading_progress',
            [
                'label' => esc_html__('Progress Bar Settings', 'ftelements'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'progress_bg_color',
            [
                'label' => esc_html__('Background Color', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .skill-content .progress-wrap .pro-items .progress' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'progress_fill_color_1',
            [
                'label' => esc_html__('Fill Color (Style 1)', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .skill-content .progress-wrap .pro-items .progress .progress-value:not(.style-two):not(.style-three)' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'progress_fill_color_2',
            [
                'label' => esc_html__('Fill Color (Style 2)', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .skill-content .progress-wrap .pro-items .progress .progress-value.style-two' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'progress_fill_color_3',
            [
                'label' => esc_html__('Fill Color (Style 3)', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .skill-content .progress-wrap .pro-items .progress .progress-value.style-three' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'progress_height',
            [
                'label' => esc_html__('Height', 'ftelements'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .skill-content .progress-wrap .pro-items .progress' => 'height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .team-skill-area .skill-content .progress-wrap .pro-items .progress .progress-value' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'progress_border_radius',
            [
                'label' => esc_html__('Border Radius', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .skill-content .progress-wrap .pro-items .progress' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .team-skill-area .skill-content .progress-wrap .pro-items .progress .progress-value' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'skills_item_margin',
            [
                'label' => esc_html__('Item Margin', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .skill-content .progress-wrap .pro-items' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'skills_item_padding',
            [
                'label' => esc_html__('Item Padding', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .skill-content .progress-wrap .pro-items' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();


        // Career Style
        $this->start_controls_section(
            'section_style_career',
            [
                'label' => esc_html__('Career Style', 'ftelements'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'career_heading_title',
            [
                'label' => esc_html__('Title Settings', 'ftelements'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $this->add_control(
            'career_title_color',
            [
                'label' => esc_html__('Color', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .career-content h5.career' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'career_title_typography',
                'selector' => '{{WRAPPER}} .team-skill-area .career-content h5.career',
            ]
        );

        $this->add_responsive_control(
            'career_title_margin',
            [
                'label' => esc_html__('Margin', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .career-content h5.career' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'career_heading_year',
            [
                'label' => esc_html__('Year Title Settings', 'ftelements'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'career_year_color',
            [
                'label' => esc_html__('Color', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .career-content ul li .year' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'career_year_typography',
                'selector' => '{{WRAPPER}} .team-skill-area .career-content ul li .year',
            ]
        );

        $this->add_responsive_control(
            'career_year_margin',
            [
                'label' => esc_html__('Margin', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .career-content ul li .year' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'career_heading_desc',
            [
                'label' => esc_html__('Description Settings', 'ftelements'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'career_desc_color',
            [
                'label' => esc_html__('Color', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .career-content ul li p' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'career_desc_typography',
                'selector' => '{{WRAPPER}} .team-skill-area .career-content ul li p',
            ]
        );

        $this->add_responsive_control(
            'career_desc_margin',
            [
                'label' => esc_html__('Margin', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .career-content ul li p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'career_heading_item',
            [
                'label' => esc_html__('Item Settings', 'ftelements'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'career_item_margin',
            [
                'label' => esc_html__('Margin', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .career-content ul li' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'career_item_padding',
            [
                'label' => esc_html__('Padding', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .career-content ul li' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'career_item_bg_color',
            [
                'label' => esc_html__('Background Color', 'ftelements'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .career-content ul li' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'career_item_border_radius',
            [
                'label' => esc_html__('Border Radius', 'ftelements'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .team-skill-area .career-content ul li' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'career_item_border',
                'selector' => '{{WRAPPER}} .team-skill-area .career-content ul li',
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

        $skills_title = !empty($settings['skills_title']) ? $settings['skills_title'] : '';
        $skills_list = !empty($settings['skills_list']) ? $settings['skills_list'] : [];

        $career_title = !empty($settings['career_title']) ? $settings['career_title'] : '';
        $careers_list = !empty($settings['careers_list']) ? $settings['careers_list'] : [];
        ?>
        <section class="team-details-section fix ">
   
                <div class="team-details-wrapper">

                <div class="team-middle-items">
                    <div class="team-skill-area">
                        <div class="row g-4">
                            <div class="col-lg-6">
                                <div class="skill-content">
                                    <?php if ($skills_title): ?>
                                        <h3><?php echo wp_kses_post($skills_title); ?></h3>
                                    <?php endif; ?>

                                    <?php if (!empty($skills_list)): ?>
                                        <div class="progress-wrap">
                                            <?php foreach ($skills_list as $skill):
                                                $skill_title = isset($skill['skill_title']) ? $skill['skill_title'] : '';
                                                $skill_percentage = isset($skill['skill_percentage']) ? $skill['skill_percentage'] : '';
                                                $skill_style = isset($skill['skill_style']) ? $skill['skill_style'] : '';
                                                ?>
                                                <div class="pro-items elementor-repeater-item-<?php echo esc_attr($skill['_id']); ?>">
                                                    <div class="pro-head">
                                                        <?php if ($skill_title): ?>
                                                            <h4 class="title"><?php echo wp_kses_post($skill_title); ?></h4>
                                                        <?php endif; ?>
                                                        <?php if ($skill_percentage !== ''): ?>
                                                            <span class="point"><?php echo esc_html($skill_percentage); ?>%</span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="progress">
                                                        <div class="progress-value <?php echo esc_attr($skill_style); ?>"
                                                            data-width="<?php echo esc_attr($skill_percentage); ?>%"
                                                            style="width: <?php echo esc_attr($skill_percentage); ?>%;"></div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="career-content">
                                    <?php if ($career_title): ?>
                                        <h5 class="career"><?php echo wp_kses_post($career_title); ?></h5>
                                    <?php endif; ?>

                                    <?php if (!empty($careers_list)): ?>
                                        <ul>
                                            <?php foreach ($careers_list as $career):
                                                $career_year = isset($career['career_year']) ? $career['career_year'] : '';
                                                $career_desc = isset($career['career_desc']) ? $career['career_desc'] : '';
                                                ?>
                                                <li class="elementor-repeater-item-<?php echo esc_attr($career['_id']); ?>">
                                                    <?php if ($career_year): ?>
                                                        <h6 class="year"><?php echo wp_kses_post($career_year); ?></h6>
                                                    <?php endif; ?>
                                                    <?php if ($career_desc): ?>
                                                        <p><?php echo wp_kses_post($career_desc); ?></p>
                                                    <?php endif; ?>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>




                </div>
         
        </section>
        <?php
    }
} ?>