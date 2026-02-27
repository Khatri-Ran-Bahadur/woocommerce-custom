<?php
namespace Inc\Base;

class MetaBox extends BaseController
{
    public function register() {
        add_action( 'add_meta_boxes', array( $this, 'add_page_meta_box' ) );
        add_action( 'save_post', array( $this, 'save_page_meta' ) );
    }

    public function add_page_meta_box() {
        add_meta_box(
            'wcpp_restriction_meta',
            __( 'Premium Restriction', 'premium-pages' ),
            array( $this, 'render_page_meta_box' ),
            'page',
            'side',
            'high'
        );
    }

    public function render_page_meta_box( $post ) {
        $is_premium = get_post_meta( $post->ID, '_wcpp_premium_only', true );
        wp_nonce_field( 'wcpp_save_meta', 'wcpp_meta_nonce' );

        require_once $this->plugin_path . 'templates/premium-metabox.php';
    }

    public function save_page_meta( $post_id ) {
        if ( ! isset( $_POST['wcpp_meta_nonce'] ) || ! wp_verify_nonce( $_POST['wcpp_meta_nonce'], 'wcpp_save_meta' ) ) {
            return;
        }

        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        if ( isset( $_POST['post_type'] ) && 'page' === $_POST['post_type'] ) {
            if ( ! current_user_can( 'edit_page', $post_id ) ) {
                return;
            }
        } else {
            if ( ! current_user_can( 'edit_post', $post_id ) ) {
                return;
            }
        }

        $is_premium = isset( $_POST['wcpp_premium_only'] ) ? '1' : '0';
        update_post_meta( $post_id, '_wcpp_premium_only', $is_premium );
    }
}
