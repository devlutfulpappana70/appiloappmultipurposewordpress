<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Appilo
 */

$favicon = get_theme_mod('favicon_logo_control');
$main_logo = get_theme_mod('appilo_main_logo_settings' , 'url');
$svg_main_logo = get_theme_mod('appilo_svg_main_logo_settings' , 'url');
$mobile_logo = get_theme_mod('mobile_logo_control', 'url');

$appilo_menu_button_text_8 = get_theme_mod('appilo_menu_button_text_settings_8');
$appilo_menu_button_link_8 = get_theme_mod('appilo_menu_button_link_settings_8' , 'url');

$saas_classic_slider_bg_3 = get_theme_mod('saas_classic_slider_bg_3' , 'url');
$saas_classic_slider_bg_4 = get_theme_mod('saas_classic_slider_bg_4' , 'url');
$saas_classic_slider_bg_5 = get_theme_mod('saas_classic_slider_bg_5' , 'url');

$allowed_html = [
    'a' => [
        'href' => [],
        'title' => [],
    ],
    'br' => [],
    'em' => [],
    'strong' => [],
];
?>
<!-- Start of header section
    ============================================= -->
<header id="header_main" class="saas_two_main_header">
    <div class="container">
        <div class="s_main_menu">
            <div class="row">
                <div class="col-md-2">
                    <div class="brand_logo">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                            <?php if ( $main_logo != 'http://url' && $main_logo != 'url'  && $main_logo != '') { ?>
                                <img src="<?php echo esc_url( $main_logo ); ?>" alt="Main Mobile Logo" />
                            <?php } elseif ( $svg_main_logo != 'http://url' && $svg_main_logo != 'url'  && $svg_main_logo != '' ) { ?>
                                <img src="<?php echo esc_url( $svg_main_logo ); ?>" class="svg-main-logo" alt>
                            <?php } else { ?>
                                <img src="<?php echo get_template_directory_uri(); ?>/img/saas-classic/logo/logo.png" alt="Default Mobile Logo" />
                            <?php } ?>
                        </a>
                    </div>
                </div>
                <div class="col-md-10">
                    <div class="main_menu_list clearfix float-right">
                        <nav class="s2-main-navigation  clearfix ul-li">
                            <?php
                            wp_nav_menu( array(
                                'theme_location' => 'main_menu',
                                'menu_id'        => 'main-nav',
                                'depth'           => 4,
                                'container'     => 'ul',
                                'menu_class'        => 'navbar-nav text-capitalize clearfix',
                                'fallback_cb'   => false,
                                'walker'          => new WP_Bootstrap_Navwalker(),
                            ) );
                            ?>
                        </nav>
                        <?php if ($appilo_menu_button_text_8):?>
                            <div class="saas_sign_up_btn text-center">
                                <a href="<?php echo esc_url( $appilo_menu_button_link_8 ); ?>"> <?php echo esc_html( $appilo_menu_button_text_8 ); ?></a>
                            </div>
                        <?php endif;?>
                    </div>
                </div>
            </div>
        </div>
        <!-- //desktop menu -->
        <div class="s2-mobile_menu relative-position">
            <div class="s2_mobile_menu_button s2_open_mobile_menu">
                <i class="fas fa-bars"></i>
            </div>
            <div class="s2_mobile_menu_wrap">
                <div class="s2_mobile_menu_overlay s2_open_mobile_menu"></div>
                <div class="s2_mobile_menu_content">
                    <div class="s2_mobile_menu_close s2_open_mobile_menu">
                        <i class="far fa-times-circle"></i>
                    </div>
                    <div class="m-brand-logo text-center">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                            <?php if ( $mobile_logo != 'http://url' && $mobile_logo != 'url'  && $mobile_logo != '') { ?>
                                <img src="<?php echo esc_url( $mobile_logo ); ?>" alt="Main Mobile Logo" />
                            <?php } elseif ( $svg_main_logo != 'http://url' && $svg_main_logo != 'url'  && $svg_main_logo != '' ) { ?>
                                <img src="<?php echo esc_url( $svg_main_logo ); ?>" class="svg-main-logo" alt>
                            <?php } else { ?>
                                <img src="<?php echo get_template_directory_uri(); ?>/img/saas-classic/logo/logo.png" alt="Default Mobile Logo" />
                            <?php } ?>
                        </a>
                    </div>
                    <nav class="s2_main-navigation  clearfix ul-li">
                        <?php
                        wp_nav_menu( array(
                            'theme_location' => 'main_menu',
                            'menu_id'        => 'main-nav',
                            'depth'           => 4,
                            'container'     => 'ul',
                            'menu_class'        => 'navbar-nav text-capitalize clearfix',
                            'fallback_cb'   => false,
                            'walker'          => new WP_Bootstrap_Navwalker(),
                        ) );
                        ?>
                    </nav>
                </div>
            </div>
        </div>
</header>
<!-- End of header section
    ============================================= -->
<!-- Start of Banner section
        ============================================= -->
<section id="saas_two_banner" class="saas_two_banner_section saas_two_default_header relative-position">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <h1><?php
                        if ( is_category() ) {
                            single_cat_title();
                        } elseif ( is_tag() ) {
                            single_tag_title();
                        } elseif ( is_author() ) {
                            printf( __( 'Author: %s', 'appilo' ), '<span class="vcard">' . get_the_author() . '</span>' );
                        } elseif ( is_day() ) {
                            printf( __( 'Day: %s', 'appilo' ), '<span>' . get_the_date() . '</span>' );
                        } elseif ( is_month() ) {
                            printf( __( 'Month: %s', 'appilo' ), '<span>' . get_the_date( _x( 'F Y', 'monthly archives date format', 'appilo' ) ) . '</span>' );
                        } elseif ( is_year() ) {
                            printf( __( 'Year: %s', 'appilo' ), '<span>' . get_the_date( _x( 'Y', 'yearly archives date format', 'appilo' ) ) . '</span>' );
                        } elseif ( is_tax( 'post_format', 'post-format-aside' ) ) {
                            _e( 'Asides', 'appilo' );
                        } elseif ( is_tax( 'post_format', 'post-format-gallery' ) ) {
                            _e( 'Galleries', 'appilo' );
                        } elseif ( is_tax( 'post_format', 'post-format-image' ) ) {
                            _e( 'Images', 'appilo' );
                        } elseif ( is_tax( 'post_format', 'post-format-video' ) ) {
                            _e( 'Videos', 'appilo' );
                        } elseif ( is_tax( 'post_format', 'post-format-quote' ) ) {
                            _e( 'Quotes', 'appilo' );
                        } elseif ( is_tax( 'post_format', 'post-format-link' ) ) {
                            _e( 'Links', 'appilo' );
                        } elseif ( is_tax( 'post_format', 'post-format-status' ) ) {
                            _e( 'Statuses', 'appilo' );
                        } elseif ( is_tax( 'post_format', 'post-format-audio' ) ) {
                            _e( 'Audios', 'appilo' );
                        } elseif ( is_tax( 'post_format', 'post-format-chat' ) ) {
                            _e( 'Chats', ' appilo' );
                        } elseif ( is_singular( 'post' ) ) {
                            single_post_title();
                        } elseif ( is_singular( 'page' ) ) {
                            single_post_title();
                        } elseif ( is_search() ) {
                            printf( __( 'Search Results for: %s', 'appilo' ), '<span>' . get_search_query() . '</span>' );
                        } elseif ( is_404() ) {
                            _e( '404', 'appilo' );
                        } else {
                            __( 'Archives', 'appilo' );
                        }
                        ?></h1>
                <ul class="page-breadcrumb">
                    <li><?php topapp_the_breadcrumb(); ?></li>
                </ul>
            </div>
        </div>
    </div>
    <?php if ( $saas_classic_slider_bg_3 != 'http://url' && $saas_classic_slider_bg_3 != 'url'  && $saas_classic_slider_bg_3 != '') { ?>
        <div class="s2-banner_shape1 position-absolute" data-parallax='{"y" : 100}'><img src="<?php echo esc_url( $saas_classic_slider_bg_5 )?>"></div>
        <div class="s2-banner_shape2 position-absolute"><img src="<?php echo esc_url( $saas_classic_slider_bg_4 )?>"></div>
        <div class="s2-banner_shape3 position-absolute"><img src="<?php echo esc_url( $saas_classic_slider_bg_3 )?>"></div>
    <?php } else { ?>
        <div class="s2-banner_shape1 position-absolute" data-parallax='{"y" : 100}'><img src="<?php echo get_template_directory_uri(); ?>/img/saas-classic/banner/b-shape4.png"></div>
        <div class="s2-banner_shape2 position-absolute"><img src="<?php echo get_template_directory_uri(); ?>/img/saas-classic/banner/b-shape3.png"></div>
        <div class="s2-banner_shape3 position-absolute"><img src="<?php echo get_template_directory_uri(); ?>/img/saas-classic/banner/b-shape2.png"></div>
    <?php } ?>
</section>
<!-- End of Banner section
    ============================================= -->