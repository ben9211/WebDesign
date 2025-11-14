<?php
/**
 * Template Name: Services Listing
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

<div class="container">
    <div class="content-area">

        <div id="main" class="site-main" role="main">

            <?php
            while ( have_posts() ) :
                the_post();
                ?>

                <header class="page-header">
                    <?php the_title( '<h1 class="page-title">', '</h1>' ); ?>
                    <?php if ( has_excerpt() ) : ?>
                        <div class="page-description">
                            <?php the_excerpt(); ?>
                        </div>
                    <?php endif; ?>
                </header>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>

            <?php endwhile; ?>

            <!-- Service Categories Filter -->
            <?php
            $service_categories = get_terms(
                array(
                    'taxonomy'   => 'service_category',
                    'hide_empty' => true,
                )
            );

            if ( ! empty( $service_categories ) && ! is_wp_error( $service_categories ) ) :
                ?>
                <div class="service-categories-filter">
                    <button class="filter-btn active" data-filter="all">
                        <?php esc_html_e( 'All Services', 'silvermaris-logistics' ); ?>
                    </button>
                    <?php foreach ( $service_categories as $category ) : ?>
                        <button class="filter-btn" data-filter="<?php echo esc_attr( $category->slug ); ?>">
                            <?php echo esc_html( $category->name ); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Services Grid -->
            <?php
            $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;

            $services_args = array(
                'post_type'      => 'logistics_service',
                'posts_per_page' => 12,
                'paged'          => $paged,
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
                        $service_cats = get_the_terms( get_the_ID(), 'service_category' );
                        $cat_slugs = array();
                        if ( $service_cats && ! is_wp_error( $service_cats ) ) {
                            foreach ( $service_cats as $cat ) {
                                $cat_slugs[] = $cat->slug;
                            }
                        }
                        ?>
                        <article class="service-card" data-categories="<?php echo esc_attr( implode( ' ', $cat_slugs ) ); ?>">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <div class="service-card-image">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail( 'silvermaris-thumbnail' ); ?>
                                    </a>
                                </div>
                            <?php endif; ?>

                            <div class="service-card-content">
                                <h3 class="service-title">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h3>

                                <?php if ( $service_cats && ! is_wp_error( $service_cats ) ) : ?>
                                    <div class="service-categories">
                                        <?php
                                        foreach ( $service_cats as $cat ) {
                                            echo '<span class="service-category">' . esc_html( $cat->name ) . '</span>';
                                        }
                                        ?>
                                    </div>
                                <?php endif; ?>

                                <div class="service-excerpt">
                                    <?php the_excerpt(); ?>
                                </div>

                                <a href="<?php the_permalink(); ?>" class="btn btn-outline">
                                    <?php esc_html_e( 'Learn More', 'silvermaris-logistics' ); ?>
                                </a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>

                <?php
                // Pagination
                the_posts_pagination(
                    array(
                        'mid_size'           => 2,
                        'prev_text'          => esc_html__( '&laquo; Previous', 'silvermaris-logistics' ),
                        'next_text'          => esc_html__( 'Next &raquo;', 'silvermaris-logistics' ),
                        'screen_reader_text' => esc_html__( 'Services navigation', 'silvermaris-logistics' ),
                    )
                );

                wp_reset_postdata();
            else :
                ?>
                <p><?php esc_html_e( 'No services found.', 'silvermaris-logistics' ); ?></p>
            <?php endif; ?>

        </div><!-- #main -->

    </div><!-- .content-area -->
</div><!-- .container -->

<?php
get_footer();
