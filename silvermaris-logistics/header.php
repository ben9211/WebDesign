<?php
/**
 * The header for the theme
 *
 * @package Silvermaris_Logistics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'silvermaris-logistics' ); ?></a>

<div id="page" class="site-container">

    <header id="masthead" class="site-header" role="banner">
        <div class="container">
            <div class="header-container">

                <!-- Site Logo/Branding -->
                <div class="site-branding site-logo">
                    <?php
                    if ( has_custom_logo() ) {
                        the_custom_logo();
                    } else {
                        ?>
                        <div class="site-brand-text">
                            <h1 class="site-title">
                                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                                    <?php bloginfo( 'name' ); ?>
                                </a>
                            </h1>
                            <?php
                            $description = get_bloginfo( 'description', 'display' );
                            if ( $description || is_customize_preview() ) :
                                ?>
                                <p class="site-description"><?php echo esc_html( $description ); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php
                    }
                    ?>
                </div>

                <!-- Mobile Menu Toggle -->
                <button class="menu-toggle"
                        aria-controls="primary-menu"
                        aria-expanded="false"
                        aria-label="<?php esc_attr_e( 'Toggle navigation', 'silvermaris-logistics' ); ?>">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

                <!-- Primary Navigation -->
                <nav id="site-navigation" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'silvermaris-logistics' ); ?>">
                    <?php
                    if ( has_nav_menu( 'primary' ) ) {
                        wp_nav_menu(
                            array(
                                'theme_location' => 'primary',
                                'menu_id'        => 'primary-menu',
                                'menu_class'     => 'primary-menu',
                                'container'      => false,
                                'fallback_cb'    => false,
                            )
                        );
                    } else {
                        echo '<ul id="primary-menu" class="primary-menu">';
                        echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'silvermaris-logistics' ) . '</a></li>';
                        echo '<li><a href="' . esc_url( home_url( '/services/' ) ) . '">' . esc_html__( 'Services', 'silvermaris-logistics' ) . '</a></li>';
                        echo '<li><a href="' . esc_url( home_url( '/about/' ) ) . '">' . esc_html__( 'About', 'silvermaris-logistics' ) . '</a></li>';
                        echo '<li><a href="' . esc_url( home_url( '/contact/' ) ) . '">' . esc_html__( 'Contact', 'silvermaris-logistics' ) . '</a></li>';
                        echo '</ul>';
                    }
                    ?>
                </nav>

            </div>
        </div>
    </header>

    <?php
    // Display custom header if set
    if ( get_header_image() ) :
        ?>
        <div class="custom-header-image">
            <img src="<?php header_image(); ?>"
                 width="<?php echo esc_attr( get_custom_header()->width ); ?>"
                 height="<?php echo esc_attr( get_custom_header()->height ); ?>"
                 alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
        </div>
    <?php endif; ?>

    <main id="primary" class="site-content">
