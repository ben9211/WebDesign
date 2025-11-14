<?php
/**
 * Template Name: Homepage
 * Template Post Type: page
 *
 * @package Silvermaris_Logistics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<div class="homepage-template">

    <?php
    while ( have_posts() ) :
        the_post();
        ?>

        <?php if ( has_post_thumbnail() ) : ?>
            <section class="hero-section" style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'full' ) ); ?>');">
                <div class="container">
                    <div class="hero-content">
                        <h1 class="hero-title"><?php the_title(); ?></h1>
                        <?php if ( has_excerpt() ) : ?>
                            <div class="hero-description">
                                <?php the_excerpt(); ?>
                            </div>
                        <?php endif; ?>
                        <div class="hero-buttons">
                            <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="btn btn-primary">
                                <?php esc_html_e( 'Our Services', 'silvermaris-logistics' ); ?>
                            </a>
                            <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-secondary">
                                <?php esc_html_e( 'Get a Quote', 'silvermaris-logistics' ); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <div class="container">
            <section class="page-content-section">
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </section>
        </div>

    <?php endwhile; ?>

    <!-- Featured Services Section -->
    <section class="featured-services">
        <div class="container">
            <h2 class="section-title"><?php esc_html_e( 'Our Services', 'silvermaris-logistics' ); ?></h2>

            <?php
            $services_args = array(
                'post_type'      => 'logistics_service',
                'posts_per_page' => 6,
                'orderby'        => 'menu_order',
                'order'          => 'ASC',
            );

            $services_query = new WP_Query( $services_args );

            if ( $services_query->have_posts() ) :
                ?>
                <div class="services-grid">
                    <?php
                    while ( $services_query->have_posts() ) :
                        $services_query->the_post();
                        ?>
                        <div class="service-card">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <div class="service-card-image">
                                    <?php the_post_thumbnail( 'silvermaris-thumbnail' ); ?>
                                </div>
                            <?php endif; ?>
                            <div class="service-card-content">
                                <h3><?php the_title(); ?></h3>
                                <div class="service-excerpt">
                                    <?php the_excerpt(); ?>
                                </div>
                                <a href="<?php the_permalink(); ?>" class="read-more">
                                    <?php esc_html_e( 'Learn More', 'silvermaris-logistics' ); ?>
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
                <?php
                wp_reset_postdata();
            endif;
            ?>

            <div class="text-center mt-lg">
                <a href="<?php echo esc_url( get_post_type_archive_link( 'logistics_service' ) ); ?>" class="btn">
                    <?php esc_html_e( 'View All Services', 'silvermaris-logistics' ); ?>
                </a>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="container">
            <h2 class="section-title"><?php esc_html_e( 'What Our Clients Say', 'silvermaris-logistics' ); ?></h2>

            <?php
            $testimonials_args = array(
                'post_type'      => 'testimonial',
                'posts_per_page' => 3,
                'orderby'        => 'rand',
            );

            $testimonials_query = new WP_Query( $testimonials_args );

            if ( $testimonials_query->have_posts() ) :
                ?>
                <div class="testimonials-grid">
                    <?php
                    while ( $testimonials_query->have_posts() ) :
                        $testimonials_query->the_post();
                        ?>
                        <div class="testimonial-card">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <div class="testimonial-image">
                                    <?php the_post_thumbnail( 'silvermaris-small' ); ?>
                                </div>
                            <?php endif; ?>
                            <div class="testimonial-content">
                                <?php the_content(); ?>
                            </div>
                            <div class="testimonial-author">
                                <strong><?php the_title(); ?></strong>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
                <?php
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2><?php esc_html_e( 'Ready to Ship with Us?', 'silvermaris-logistics' ); ?></h2>
                <p><?php esc_html_e( 'Get a free quote today and experience reliable logistics services.', 'silvermaris-logistics' ); ?></p>
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-large">
                    <?php esc_html_e( 'Request a Quote', 'silvermaris-logistics' ); ?>
                </a>
            </div>
        </div>
    </section>

</div>

<?php
get_footer();
