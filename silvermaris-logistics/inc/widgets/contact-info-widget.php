<?php
/**
 * Contact Information Widget
 *
 * @package Silvermaris_Logistics
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Silvermaris_Contact_Info_Widget extends WP_Widget {

    /**
     * Constructor
     */
    public function __construct() {
        parent::__construct(
            'silvermaris_contact_info',
            esc_html__( 'Contact Information', 'silvermaris-logistics' ),
            array(
                'description' => esc_html__( 'Display contact information with icons', 'silvermaris-logistics' ),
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
        <div class="contact-info-widget">
            <?php if ( ! empty( $instance['address'] ) ) : ?>
                <div class="contact-item">
                    <span class="contact-icon" aria-hidden="true">&#x1F4CD;</span>
                    <div class="contact-details">
                        <strong><?php esc_html_e( 'Address:', 'silvermaris-logistics' ); ?></strong>
                        <p><?php echo wp_kses_post( nl2br( $instance['address'] ) ); ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ( ! empty( $instance['phone'] ) ) : ?>
                <div class="contact-item">
                    <span class="contact-icon" aria-hidden="true">&#x260E;</span>
                    <div class="contact-details">
                        <strong><?php esc_html_e( 'Phone:', 'silvermaris-logistics' ); ?></strong>
                        <p>
                            <a href="tel:<?php echo esc_attr( str_replace( array( ' ', '-', '(', ')' ), '', $instance['phone'] ) ); ?>">
                                <?php echo esc_html( $instance['phone'] ); ?>
                            </a>
                        </p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ( ! empty( $instance['email'] ) ) : ?>
                <div class="contact-item">
                    <span class="contact-icon" aria-hidden="true">&#x2709;</span>
                    <div class="contact-details">
                        <strong><?php esc_html_e( 'Email:', 'silvermaris-logistics' ); ?></strong>
                        <p>
                            <a href="mailto:<?php echo esc_attr( $instance['email'] ); ?>">
                                <?php echo esc_html( $instance['email'] ); ?>
                            </a>
                        </p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ( ! empty( $instance['hours'] ) ) : ?>
                <div class="contact-item">
                    <span class="contact-icon" aria-hidden="true">&#x1F553;</span>
                    <div class="contact-details">
                        <strong><?php esc_html_e( 'Business Hours:', 'silvermaris-logistics' ); ?></strong>
                        <p><?php echo wp_kses_post( nl2br( $instance['hours'] ) ); ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <?php

        echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }

    /**
     * Back-end widget form
     */
    public function form( $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'Contact Us', 'silvermaris-logistics' );
        $address = ! empty( $instance['address'] ) ? $instance['address'] : '';
        $phone = ! empty( $instance['phone'] ) ? $instance['phone'] : '';
        $email = ! empty( $instance['email'] ) ? $instance['email'] : '';
        $hours = ! empty( $instance['hours'] ) ? $instance['hours'] : '';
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
            <label for="<?php echo esc_attr( $this->get_field_id( 'address' ) ); ?>">
                <?php esc_html_e( 'Address:', 'silvermaris-logistics' ); ?>
            </label>
            <textarea class="widefat"
                      id="<?php echo esc_attr( $this->get_field_id( 'address' ) ); ?>"
                      name="<?php echo esc_attr( $this->get_field_name( 'address' ) ); ?>"
                      rows="3"><?php echo esc_textarea( $address ); ?></textarea>
        </p>

        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'phone' ) ); ?>">
                <?php esc_html_e( 'Phone:', 'silvermaris-logistics' ); ?>
            </label>
            <input class="widefat"
                   id="<?php echo esc_attr( $this->get_field_id( 'phone' ) ); ?>"
                   name="<?php echo esc_attr( $this->get_field_name( 'phone' ) ); ?>"
                   type="text"
                   value="<?php echo esc_attr( $phone ); ?>">
        </p>

        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'email' ) ); ?>">
                <?php esc_html_e( 'Email:', 'silvermaris-logistics' ); ?>
            </label>
            <input class="widefat"
                   id="<?php echo esc_attr( $this->get_field_id( 'email' ) ); ?>"
                   name="<?php echo esc_attr( $this->get_field_name( 'email' ) ); ?>"
                   type="email"
                   value="<?php echo esc_attr( $email ); ?>">
        </p>

        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'hours' ) ); ?>">
                <?php esc_html_e( 'Business Hours:', 'silvermaris-logistics' ); ?>
            </label>
            <textarea class="widefat"
                      id="<?php echo esc_attr( $this->get_field_id( 'hours' ) ); ?>"
                      name="<?php echo esc_attr( $this->get_field_name( 'hours' ) ); ?>"
                      rows="4"><?php echo esc_textarea( $hours ); ?></textarea>
        </p>
        <?php
    }

    /**
     * Sanitize widget form values as they are saved
     */
    public function update( $new_instance, $old_instance ) {
        $instance = array();
        $instance['title'] = ( ! empty( $new_instance['title'] ) ) ? sanitize_text_field( $new_instance['title'] ) : '';
        $instance['address'] = ( ! empty( $new_instance['address'] ) ) ? sanitize_textarea_field( $new_instance['address'] ) : '';
        $instance['phone'] = ( ! empty( $new_instance['phone'] ) ) ? sanitize_text_field( $new_instance['phone'] ) : '';
        $instance['email'] = ( ! empty( $new_instance['email'] ) ) ? sanitize_email( $new_instance['email'] ) : '';
        $instance['hours'] = ( ! empty( $new_instance['hours'] ) ) ? sanitize_textarea_field( $new_instance['hours'] ) : '';
        return $instance;
    }
}
