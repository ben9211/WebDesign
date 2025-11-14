<?php
/**
 * Service Selector Widget
 *
 * @package Silvermaris_Logistics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Silvermaris_Service_Selector_Widget extends WP_Widget {

    /**
     * Constructor
     */
    public function __construct() {
        parent::__construct(
            'silvermaris_service_selector',
            esc_html__( 'Service Selector', 'silvermaris-logistics' ),
            array(
                'description' => esc_html__( 'Display a dropdown to select and navigate to services', 'silvermaris-logistics' ),
            )
        );
    }

    /**
     * Front-end display of widget
     */
    public function widget( $args, $instance ) {
        echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

        if ( ! empty( $instance['title'] ) ) {
            echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        }

        $services_args = array(
            'post_type'      => 'logistics_service',
            'posts_per_page' => -1,
            'orderby'        => 'title',
            'order'          => 'ASC',
        );

        $services = get_posts( $services_args );

        if ( ! empty( $services ) ) {
            ?>
            <div class="service-selector-widget">
                <form method="get" action="">
                    <label for="service-select" class="screen-reader-text">
                        <?php esc_html_e( 'Select a Service', 'silvermaris-logistics' ); ?>
                    </label>
                    <select id="service-select" name="service" onchange="if(this.value) window.location.href=this.value">
                        <option value=""><?php esc_html_e( 'Select a Service', 'silvermaris-logistics' ); ?></option>
                        <?php foreach ( $services as $service ) : ?>
                            <option value="<?php echo esc_url( get_permalink( $service->ID ) ); ?>">
                                <?php echo esc_html( $service->post_title ); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <noscript>
                        <button type="submit" class="btn">
                            <?php esc_html_e( 'Go', 'silvermaris-logistics' ); ?>
                        </button>
                    </noscript>
                </form>
            </div>
            <?php
        }

        echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }

    /**
     * Back-end widget form
     */
    public function form( $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'Our Services', 'silvermaris-logistics' );
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>">
                <?php esc_html_e( 'Title:', 'silvermaris-logistics' ); ?>
            </label>
            <input class="widefat"
                   id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"
                   name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>"
                   type="text"
                   value="<?php echo esc_attr( $title ); ?>">
        </p>
        <?php
    }

    /**
     * Sanitize widget form values as they are saved
     */
    public function update( $new_instance, $old_instance ) {
        $instance = array();
        $instance['title'] = ( ! empty( $new_instance['title'] ) ) ? sanitize_text_field( $new_instance['title'] ) : '';
        return $instance;
    }
}
