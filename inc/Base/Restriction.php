<?php
namespace Inc\Base;

class Restriction extends BaseController
{
    public function register() {
        add_action( 'template_redirect', array( $this, 'intercept_restricted_pages' ) );
    }

    public function intercept_restricted_pages() {
        if ( is_page() ) {
            $post_id = get_queried_object_id();
            $is_premium_required = get_post_meta( $post_id, '_wcpp_premium_only', true );

            if ( '1' === $is_premium_required ) {
                if ( is_page( 'premium-required' ) ) {
                    return;
                }

                $user_id = get_current_user_id();
                $has_access = $user_id && '1' === get_user_meta( $user_id, '_is_premium', true );

                if ( ! $has_access ) {
                    wp_redirect( home_url( '/premium-required' ) );
                    exit;
                }
            }
        }
    }
}
