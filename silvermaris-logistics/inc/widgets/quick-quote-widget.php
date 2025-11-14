<?php
/**
 * Quick Quote Widget
 *
 * @package Silvermaris_Logistics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Silvermaris_Quick_Quote_Widget extends WP_Widget {

    /**
     * Constructor
     */
    public function __construct() {
        parent::__construct(
            'silvermaris_quick_quote',
            esc_html__( 'Quick Quote', 'silvermaris-logistics' ),
            array(
                'description' => esc_html__( 'Display a quick quote request form', 'silvermaris-logistics' ),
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

        ?>
        <div class="quick-quote-widget">
            <?php if ( ! empty( $instance['description'] ) ) : ?>
                <p class="widget-description"><?php echo wp_kses_post( $instance['description'] ); ?></p>
            <?php endif; ?>

            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="quick-quote-form">
                <?php wp_nonce_field( 'silvermaris_quick_quote', 'quick_quote_nonce' ); ?>
                <input type="hidden" name="action" value="silvermaris_quick_quote">

                <div class="form-group">
                    <label for="<?php echo esc_attr( $this->get_field_id( 'quote_name' ) ); ?>" class="screen-reader-text">
                        <?php esc_html_e( 'Your Name', 'silvermaris-logistics' ); ?>
                    </label>
                    <input type="text"
                           id="<?php echo esc_attr( $this->get_field_id( 'quote_name' ) ); ?>"
                           name="quote_name"
                           placeholder="<?php esc_attr_e( 'Your Name', 'silvermaris-logistics' ); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="<?php echo esc_attr( $this->get_field_id( 'quote_email' ) ); ?>" class="screen-reader-text">
                        <?php esc_html_e( 'Email Address', 'silvermaris-logistics' ); ?>
                    </label>
                    <input type="email"
                           id="<?php echo esc_attr( $this->get_field_id( 'quote_email' ) ); ?>"
                           name="quote_email"
                           placeholder="<?php esc_attr_e( 'Email Address', 'silvermaris-logistics' ); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="<?php echo esc_attr( $this->get_field_id( 'quote_phone' ) ); ?>" class="screen-reader-text">
                        <?php esc_html_e( 'Phone Number', 'silvermaris-logistics' ); ?>
                    </label>
                    <input type="tel"
                           id="<?php echo esc_attr( $this->get_field_id( 'quote_phone' ) ); ?>"
                           name="quote_phone"
                           placeholder="<?php esc_attr_e( 'Phone Number', 'silvermaris-logistics' ); ?>">
                </div>

                <div class="form-group">
                    <label for="<?php echo esc_attr( $this->get_field_id( 'quote_service' ) ); ?>" class="screen-reader-text">
                        <?php esc_html_e( 'Service Needed', 'silvermaris-logistics' ); ?>
                    </label>
                    <select id="<?php echo esc_attr( $this->get_field_id( 'quote_service' ) ); ?>" name="quote_service">
                        <option value=""><?php esc_html_e( 'Select Service', 'silvermaris-logistics' ); ?></option>
                        <?php
                        $services = get_posts(
                            array(
                                'post_type'      => 'logistics_service',
                                'posts_per_page' => -1,
                                'orderby'        => 'title',
                                'order'          => 'ASC',
                            )
                        );

                        foreach ( $services as $service ) {
                            echo '<option value="' . esc_attr( $service->post_title ) . '">' . esc_html( $service->post_title ) . '</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-block">
                        <?php echo esc_html( ! empty( $instance['button_text'] ) ? $instance['button_text'] : __( 'Get Quote', 'silvermaris-logistics' ) ); ?>
                    </button>
                </div>
            </form>
        </div>
        <?php

        echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }

    /**
     * Back-end widget form
     */
    public function form( $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'Get a Quick Quote', 'silvermaris-logistics' );
        $description = ! empty( $instance['description'] ) ? $instance['description'] : '';
        $button_text = ! empty( $instance['button_text'] ) ? $instance['button_text'] : esc_html__( 'Get Quote', 'silvermaris-logistics' );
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

        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'description' ) ); ?>">
                <?php esc_html_e( 'Description:', 'silvermaris-logistics' ); ?>
            </label>
            <textarea class="widefat"
                      id="<?php echo esc_attr( $this->get_field_id( 'description' ) ); ?>"
                      name="<?php echo esc_attr( $this->get_field_name( 'description' ) ); ?>"
                      rows="3"><?php echo esc_textarea( $description ); ?></textarea>
        </p>

        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'button_text' ) ); ?>">
                <?php esc_html_e( 'Button Text:', 'silvermaris-logistics' ); ?>
            </label>
            <input class="widefat"
                   id="<?php echo esc_attr( $this->get_field_id( 'button_text' ) ); ?>"
                   name="<?php echo esc_attr( $this->get_field_name( 'button_text' ) ); ?>"
                   type="text"
                   value="<?php echo esc_attr( $button_text ); ?>">
        </p>
        <?php
    }

    /**
     * Sanitize widget form values as they are saved
     */
    public function update( $new_instance, $old_instance ) {
        $instance = array();
        $instance['title'] = ( ! empty( $new_instance['title'] ) ) ? sanitize_text_field( $new_instance['title'] ) : '';
        $instance['description'] = ( ! empty( $new_instance['description'] ) ) ? wp_kses_post( $new_instance['description'] ) : '';
        $instance['button_text'] = ( ! empty( $new_instance['button_text'] ) ) ? sanitize_text_field( $new_instance['button_text'] ) : '';
        return $instance;
    }
}
