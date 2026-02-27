<?php
namespace Inc\Base;

use WP_Query;

class RestApi extends BaseController
{
    public function register() {
        add_action( 'rest_api_init', array( $this, 'register_rest_routes' ) );
        add_filter( 'wp_is_application_passwords_available_on_http', '__return_true' );
    }

    public function register_rest_routes() {
        register_rest_route( 'myplugin/v1', '/premium-pages', array(
            'methods'             => 'GET',
            'callback'            => array( $this, 'get_premium_pages' ),
            'permission_callback' => array( $this, 'rest_permission_check' ),
        ) );
    }

    public function rest_permission_check() {
        return current_user_can( 'manage_options' );
    }

    public function get_premium_pages() {
        $args = array(
            'post_type'  => 'page',
            'meta_query' => array(
                array(
                    'key'     => '_wcpp_premium_only',
                    'value'   => '1',
                    'compare' => '=',
                ),
            ),
            'posts_per_page' => -1,
        );

        $pages_query = new WP_Query( $args );
        $premium_pages = array();

        if ( $pages_query->have_posts() ) {
            foreach ( $pages_query->posts as $post ) {
                $premium_pages[] = array(
                    'id'    => $post->ID,
                    'title' => $post->post_title,
                );
            }
        }

        return rest_ensure_response( $premium_pages );
    }
}
