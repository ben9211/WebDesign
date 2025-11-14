<?php
/**
 * Silvermaris Logistics Theme Functions
 *
 * @package Silvermaris_Logistics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Define theme constants
 */
define( 'SILVERMARIS_VERSION', '1.0.0' );
define( 'SILVERMARIS_DIR', get_template_directory() );
define( 'SILVERMARIS_URI', get_template_directory_uri() );

/**
 * Theme Setup
 */
function silvermaris_theme_setup() {
    // Make theme available for translation
    load_theme_textdomain( 'silvermaris-logistics', SILVERMARIS_DIR . '/languages' );

    // Add default posts and comments RSS feed links to head
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails
    add_theme_support( 'post-thumbnails' );
    set_post_thumbnail_size( 1200, 675, true );

    // Add additional image sizes
    add_image_size( 'silvermaris-featured', 800, 450, true );
    add_image_size( 'silvermaris-thumbnail', 400, 300, true );
    add_image_size( 'silvermaris-small', 200, 150, true );

    // Register navigation menus
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'silvermaris-logistics' ),
        'footer'  => esc_html__( 'Footer Menu', 'silvermaris-logistics' ),
        'mobile'  => esc_html__( 'Mobile Menu', 'silvermaris-logistics' ),
    ) );

    // Switch default core markup to output valid HTML5
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Add theme support for selective refresh for widgets
    add_theme_support( 'customize-selective-refresh-widgets' );

    // Add support for custom logo
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Add support for custom header
    add_theme_support( 'custom-header', array(
        'default-image'      => '',
        'width'              => 1920,
        'height'             => 400,
        'flex-height'        => true,
        'flex-width'         => true,
    ) );

    // Add support for custom background
    add_theme_support( 'custom-background', array(
        'default-color' => 'ffffff',
    ) );

    // Add support for Gutenberg/Block Editor
    add_theme_support( 'align-wide' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'editor-styles' );
    add_editor_style( 'css/editor-style.css' );

    // Add support for WooCommerce
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    // Add support for Elementor
    add_theme_support( 'elementor' );
}
add_action( 'after_setup_theme', 'silvermaris_theme_setup' );

/**
 * Set the content width in pixels
 */
function silvermaris_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'silvermaris_content_width', 1200 );
}
add_action( 'after_setup_theme', 'silvermaris_content_width', 0 );

/**
 * Register widget areas
 */
function silvermaris_widgets_init() {
    // Sidebar
    register_sidebar( array(
        'name'          => esc_html__( 'Sidebar', 'silvermaris-logistics' ),
        'id'            => 'sidebar-1',
        'description'   => esc_html__( 'Add widgets here to appear in your sidebar.', 'silvermaris-logistics' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );

    // Footer Widget Areas
    for ( $i = 1; $i <= 3; $i++ ) {
        register_sidebar( array(
            'name'          => sprintf( esc_html__( 'Footer Widget Area %d', 'silvermaris-logistics' ), $i ),
            'id'            => 'footer-' . $i,
            'description'   => sprintf( esc_html__( 'Footer widget area %d.', 'silvermaris-logistics' ), $i ),
            'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        ) );
    }
}
add_action( 'widgets_init', 'silvermaris_widgets_init' );

/**
 * Enqueue scripts and styles
 */
function silvermaris_scripts() {
    // Main stylesheet
    wp_enqueue_style( 'silvermaris-style', get_stylesheet_uri(), array(), SILVERMARIS_VERSION );

    // Main JavaScript
    wp_enqueue_script( 'silvermaris-navigation', SILVERMARIS_URI . '/js/navigation.js', array(), SILVERMARIS_VERSION, true );

    // Thread comments if needed
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }

    // Localize script for AJAX
    wp_localize_script( 'silvermaris-navigation', 'silvermarisAjax', array(
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'silvermaris-nonce' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'silvermaris_scripts' );

/**
 * Register Custom Post Types
 */
function silvermaris_register_post_types() {
    // Services Post Type
    register_post_type( 'logistics_service', array(
        'labels'              => array(
            'name'               => esc_html__( 'Services', 'silvermaris-logistics' ),
            'singular_name'      => esc_html__( 'Service', 'silvermaris-logistics' ),
            'add_new'            => esc_html__( 'Add New', 'silvermaris-logistics' ),
            'add_new_item'       => esc_html__( 'Add New Service', 'silvermaris-logistics' ),
            'edit_item'          => esc_html__( 'Edit Service', 'silvermaris-logistics' ),
            'new_item'           => esc_html__( 'New Service', 'silvermaris-logistics' ),
            'view_item'          => esc_html__( 'View Service', 'silvermaris-logistics' ),
            'search_items'       => esc_html__( 'Search Services', 'silvermaris-logistics' ),
            'not_found'          => esc_html__( 'No services found', 'silvermaris-logistics' ),
            'not_found_in_trash' => esc_html__( 'No services found in Trash', 'silvermaris-logistics' ),
        ),
        'public'              => true,
        'has_archive'         => true,
        'publicly_queryable'  => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_nav_menus'   => true,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-admin-tools',
        'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'revisions' ),
        'rewrite'             => array( 'slug' => 'services' ),
    ) );

    // Testimonials Post Type
    register_post_type( 'testimonial', array(
        'labels'              => array(
            'name'               => esc_html__( 'Testimonials', 'silvermaris-logistics' ),
            'singular_name'      => esc_html__( 'Testimonial', 'silvermaris-logistics' ),
            'add_new'            => esc_html__( 'Add New', 'silvermaris-logistics' ),
            'add_new_item'       => esc_html__( 'Add New Testimonial', 'silvermaris-logistics' ),
            'edit_item'          => esc_html__( 'Edit Testimonial', 'silvermaris-logistics' ),
        ),
        'public'              => true,
        'has_archive'         => true,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-testimonial',
        'supports'            => array( 'title', 'editor', 'thumbnail' ),
        'rewrite'             => array( 'slug' => 'testimonials' ),
    ) );

    // Team Members Post Type
    register_post_type( 'team_member', array(
        'labels'              => array(
            'name'               => esc_html__( 'Team Members', 'silvermaris-logistics' ),
            'singular_name'      => esc_html__( 'Team Member', 'silvermaris-logistics' ),
            'add_new'            => esc_html__( 'Add New', 'silvermaris-logistics' ),
            'add_new_item'       => esc_html__( 'Add New Team Member', 'silvermaris-logistics' ),
            'edit_item'          => esc_html__( 'Edit Team Member', 'silvermaris-logistics' ),
        ),
        'public'              => true,
        'has_archive'         => true,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-groups',
        'supports'            => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
        'rewrite'             => array( 'slug' => 'team' ),
    ) );

    // Case Studies Post Type
    register_post_type( 'case_study', array(
        'labels'              => array(
            'name'               => esc_html__( 'Case Studies', 'silvermaris-logistics' ),
            'singular_name'      => esc_html__( 'Case Study', 'silvermaris-logistics' ),
            'add_new'            => esc_html__( 'Add New', 'silvermaris-logistics' ),
            'add_new_item'       => esc_html__( 'Add New Case Study', 'silvermaris-logistics' ),
            'edit_item'          => esc_html__( 'Edit Case Study', 'silvermaris-logistics' ),
        ),
        'public'              => true,
        'has_archive'         => true,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-portfolio',
        'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
        'rewrite'             => array( 'slug' => 'case-studies' ),
    ) );

    // FAQs Post Type
    register_post_type( 'faq', array(
        'labels'              => array(
            'name'               => esc_html__( 'FAQs', 'silvermaris-logistics' ),
            'singular_name'      => esc_html__( 'FAQ', 'silvermaris-logistics' ),
            'add_new'            => esc_html__( 'Add New', 'silvermaris-logistics' ),
            'add_new_item'       => esc_html__( 'Add New FAQ', 'silvermaris-logistics' ),
            'edit_item'          => esc_html__( 'Edit FAQ', 'silvermaris-logistics' ),
        ),
        'public'              => true,
        'has_archive'         => true,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-editor-help',
        'supports'            => array( 'title', 'editor', 'custom-fields' ),
        'rewrite'             => array( 'slug' => 'faqs' ),
    ) );
}
add_action( 'init', 'silvermaris_register_post_types' );

/**
 * Register Custom Taxonomies
 */
function silvermaris_register_taxonomies() {
    // Service Categories
    register_taxonomy( 'service_category', array( 'logistics_service' ), array(
        'labels'            => array(
            'name'          => esc_html__( 'Service Categories', 'silvermaris-logistics' ),
            'singular_name' => esc_html__( 'Service Category', 'silvermaris-logistics' ),
        ),
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'service-category' ),
    ) );

    // Service Tags
    register_taxonomy( 'service_tag', array( 'logistics_service' ), array(
        'labels'            => array(
            'name'          => esc_html__( 'Service Tags', 'silvermaris-logistics' ),
            'singular_name' => esc_html__( 'Service Tag', 'silvermaris-logistics' ),
        ),
        'hierarchical'      => false,
        'show_ui'           => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'service-tag' ),
    ) );

    // Industry Served
    register_taxonomy( 'industry_served', array( 'logistics_service', 'case_study' ), array(
        'labels'            => array(
            'name'          => esc_html__( 'Industries Served', 'silvermaris-logistics' ),
            'singular_name' => esc_html__( 'Industry', 'silvermaris-logistics' ),
        ),
        'hierarchical'      => true,
        'show_ui'           => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'industry' ),
    ) );
}
add_action( 'init', 'silvermaris_register_taxonomies' );

/**
 * Custom Widgets
 */
require_once SILVERMARIS_DIR . '/inc/widgets/service-selector-widget.php';
require_once SILVERMARIS_DIR . '/inc/widgets/quick-quote-widget.php';
require_once SILVERMARIS_DIR . '/inc/widgets/contact-info-widget.php';
require_once SILVERMARIS_DIR . '/inc/widgets/social-media-widget.php';

/**
 * Register Custom Widgets
 */
function silvermaris_register_widgets() {
    register_widget( 'Silvermaris_Service_Selector_Widget' );
    register_widget( 'Silvermaris_Quick_Quote_Widget' );
    register_widget( 'Silvermaris_Contact_Info_Widget' );
    register_widget( 'Silvermaris_Social_Media_Widget' );
}
add_action( 'widgets_init', 'silvermaris_register_widgets' );

/**
 * Add Schema.org markup to header
 */
function silvermaris_schema_markup() {
    if ( ! is_front_page() ) {
        return;
    }

    $schema = array(
        '@context'  => 'https://schema.org',
        '@type'     => 'Organization',
        'name'      => get_bloginfo( 'name' ),
        'url'       => home_url(),
        'logo'      => wp_get_attachment_url( get_theme_mod( 'custom_logo' ) ),
        'sameAs'    => array(
            // Social media profiles would go here
        ),
    );

    echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>';
}
add_action( 'wp_head', 'silvermaris_schema_markup' );

/**
 * Add Open Graph and Twitter Card meta tags
 */
function silvermaris_social_meta_tags() {
    if ( is_singular() ) {
        global $post;

        // Open Graph
        echo '<meta property="og:type" content="article" />' . "\n";
        echo '<meta property="og:title" content="' . esc_attr( get_the_title() ) . '" />' . "\n";
        echo '<meta property="og:url" content="' . esc_url( get_permalink() ) . '" />' . "\n";

        if ( has_post_thumbnail() ) {
            $thumbnail = wp_get_attachment_image_src( get_post_thumbnail_id(), 'large' );
            echo '<meta property="og:image" content="' . esc_url( $thumbnail[0] ) . '" />' . "\n";
        }

        if ( has_excerpt() ) {
            echo '<meta property="og:description" content="' . esc_attr( get_the_excerpt() ) . '" />' . "\n";
        }

        // Twitter Card
        echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
        echo '<meta name="twitter:title" content="' . esc_attr( get_the_title() ) . '" />' . "\n";

        if ( has_excerpt() ) {
            echo '<meta name="twitter:description" content="' . esc_attr( get_the_excerpt() ) . '" />' . "\n";
        }

        if ( has_post_thumbnail() ) {
            $thumbnail = wp_get_attachment_image_src( get_post_thumbnail_id(), 'large' );
            echo '<meta name="twitter:image" content="' . esc_url( $thumbnail[0] ) . '" />' . "\n";
        }
    }
}
add_action( 'wp_head', 'silvermaris_social_meta_tags' );

/**
 * Custom excerpt length
 */
function silvermaris_excerpt_length( $length ) {
    return 30;
}
add_filter( 'excerpt_length', 'silvermaris_excerpt_length' );

/**
 * Custom excerpt more
 */
function silvermaris_excerpt_more( $more ) {
    return '...';
}
add_filter( 'excerpt_more', 'silvermaris_excerpt_more' );

/**
 * Add breadcrumbs function
 */
function silvermaris_breadcrumbs() {
    if ( is_front_page() ) {
        return;
    }

    $separator = ' / ';
    $home_title = esc_html__( 'Home', 'silvermaris-logistics' );

    echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'silvermaris-logistics' ) . '">';
    echo '<a href="' . esc_url( home_url() ) . '">' . esc_html( $home_title ) . '</a>' . $separator;

    if ( is_category() || is_single() ) {
        $category = get_the_category();
        if ( ! empty( $category ) ) {
            echo '<a href="' . esc_url( get_category_link( $category[0]->term_id ) ) . '">' . esc_html( $category[0]->name ) . '</a>';
            if ( is_single() ) {
                echo $separator;
            }
        }
    }

    if ( is_single() ) {
        the_title();
    } elseif ( is_page() ) {
        echo get_the_title();
    } elseif ( is_search() ) {
        echo esc_html__( 'Search Results', 'silvermaris-logistics' );
    } elseif ( is_404() ) {
        echo esc_html__( '404 Not Found', 'silvermaris-logistics' );
    }

    echo '</nav>';
}

/**
 * Sanitize checkbox input
 */
function silvermaris_sanitize_checkbox( $input ) {
    return ( isset( $input ) && true === $input ) ? true : false;
}

/**
 * Body classes for better styling control
 */
function silvermaris_body_classes( $classes ) {
    // Add page slug if it doesn't exist
    if ( is_singular() && ! is_front_page() ) {
        global $post;
        if ( isset( $post ) ) {
            $classes[] = 'page-' . $post->post_name;
        }
    }

    // Add class if sidebar is active
    if ( is_active_sidebar( 'sidebar-1' ) && ! is_page_template( 'template-portal.php' ) ) {
        $classes[] = 'has-sidebar';
    } else {
        $classes[] = 'no-sidebar';
    }

    return $classes;
}
add_filter( 'body_class', 'silvermaris_body_classes' );

/**
 * Add async/defer to scripts
 */
function silvermaris_async_scripts( $tag, $handle ) {
    $async_scripts = array( 'silvermaris-navigation' );

    if ( in_array( $handle, $async_scripts, true ) ) {
        return str_replace( ' src', ' async src', $tag );
    }

    return $tag;
}
add_filter( 'script_loader_tag', 'silvermaris_async_scripts', 10, 2 );

/**
 * Security: Remove WordPress version from head
 */
remove_action( 'wp_head', 'wp_generator' );

/**
 * Enable lazy loading for images
 */
function silvermaris_add_lazy_loading( $attr ) {
    $attr['loading'] = 'lazy';
    return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'silvermaris_add_lazy_loading' );
