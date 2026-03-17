<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="profile" href="//gmpg.org/xfn/11">
<?php global $heartly_option; ?>
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php do_action( 'wp_body_open' ); ?>

            <?php if ( ! empty( $heartly_option['show_preloader'] ) ) : ?>
                <!-- Preloader Start -->
                <div class="preloader">
                    <div class="loader"></div>
                </div>
            <?php endif; ?>

            <?php if ( ! empty( $heartly_option['show_top_bottom'] ) ) : ?>
                <!-- Back To Top Start -->
                <button id="back-top" class="back-to-top">
                    <i class="fa-regular fa-arrow-up"></i>
                </button>
            <?php endif; ?>

            <?php if ( ! empty( $heartly_option['show_mouse_cursor'] ) ) : ?>
                <!-- GT MouseCursor Start -->
                <div class="mouseCursor cursor-outer"></div>
                <div class="mouseCursor cursor-inner"></div>
            <?php endif; ?>

   <div class="close-button body-close"></div>
  
    
    <?php
        $gap = ''; 
        if ( is_active_sidebar( 'footer_top' )){
        $gap = 'footer-bottom-gaps';
        
    }$header_id = Header_Footer_Elementor::get_settings( 'type_header', '' );    
    $fixed_header = get_post_meta($header_id, 'header-position', true);
    $fixed_header = !empty($fixed_header) ? 'fixed-header' : '';?>
    
    <?php        
        $extrapadding = !empty($heartly_option['show_call_btns']) ? '' : 'lesspadding';   
        $sticky             = !empty($heartly_option['off_sticky']) ? $heartly_option['off_sticky'] : ''; 
        $sticky_menu        = ($sticky == 1) ? ' menu-sticky' : '';   
    ?>
    <div id="page" class="site <?php echo esc_attr( $gap );?> <?php echo esc_attr($extrapadding);?>">
    <?php  get_template_part('inc/header/search'); get_template_part('inc/header/off-canvas'); ?>
    	<header id="themephi-header" class="header-style-1  mainsmenu <?php echo $fixed_header ;?>">   
	     
	    <div class="header-inner<?php echo esc_attr($sticky_menu);?>">
       <?php 

		if( is_404() ){
			return;
		} else {
			do_action( 'hfe_header' );
		} ?>
        </div>
    </header>

            <div id="smooth-wrapper">
                <div id="smooth-content">
                <?php get_template_part( 'inc/breadcrumbs' );  ?>
        <?php
            // Use correct page ID: on Blog (Posts page) get_the_ID() is 0, so use page_for_posts
            $page_id = get_the_ID();
            if (is_home() && !is_front_page()) {
                $page_id = (int) get_option('page_for_posts');
            }
            if (!$page_id && is_front_page() && get_option('show_on_front') === 'page') {
                $page_id = (int) get_option('page_on_front');
            }

            $page_bg = $page_id ? get_post_meta($page_id, 'page_bg', true) : '';
            $primary_colors = $page_id ? get_post_meta($page_id, 'primary-colors', true) : '';

            $main_contain_style = '';
            if (!empty($page_bg)) {
                $main_contain_style = "background-image: url('" . esc_url($page_bg) . "');";
            } elseif (!empty($primary_colors)) {
                $main_contain_style = 'background-color: ' . esc_attr($primary_colors) . ';';
            }
            ?>
            <div class="main-contain offcontents"<?php echo $main_contain_style ? ' style="' . $main_contain_style . '"' : ''; ?>>
        <div id="content"> 