<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Silvermaris_Logistics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<div class="container">
    <div class="content-area">

        <section class="error-404 not-found">

            <h1><?php esc_html_e( '404', 'silvermaris-logistics' ); ?></h1>

            <header class="page-header">
                <h2 class="page-title"><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'silvermaris-logistics' ); ?></h2>
            </header>

            <div class="page-content">
                <p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try searching for what you need?', 'silvermaris-logistics' ); ?></p>

                <?php get_search_form(); ?>

                <div class="error-404-links">
                    <h3><?php esc_html_e( 'Popular Pages', 'silvermaris-logistics' ); ?></h3>
                    <ul>
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'silvermaris-logistics' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Services', 'silvermaris-logistics' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About Us', 'silvermaris-logistics' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'silvermaris-logistics' ); ?></a></li>
                    </ul>
                </div>

                <?php
                // Display recent posts
                $recent_posts = wp_get_recent_posts(
                    array(
                        'numberposts' => 3,
                        'post_status' => 'publish',
                    )
                );

                if ( ! empty( $recent_posts ) ) :
                    ?>
                    <div class="recent-posts">
                        <h3><?php esc_html_e( 'Recent Posts', 'silvermaris-logistics' ); ?></h3>
                        <ul>
                            <?php
                            foreach ( $recent_posts as $recent ) :
                                ?>
                                <li>
                                    <a href="<?php echo esc_url( get_permalink( $recent['ID'] ) ); ?>">
                                        <?php echo esc_html( $recent['post_title'] ); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php
                    wp_reset_postdata();
                endif;
                ?>
            </div>

        </section>

    </div><!-- .content-area -->
</div><!-- .container -->

<?php
get_footer();
