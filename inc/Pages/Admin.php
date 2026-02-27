<?php
namespace Inc\Pages;

use Inc\Base\BaseController;

class Admin extends BaseController
{
    public function register() {
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
    }

    public function add_admin_menu() {
        add_users_page(
            __( 'Premium Members', 'premium-pages' ),
            __( 'Premium Members', 'premium-pages' ),
            'manage_options',
            'premium-members',
            array( $this, 'render_premium_members_page' )
        );
    }

    public function render_premium_members_page() {
        if ( isset( $_POST['wcpp_update_users'] ) && check_admin_referer( 'wcpp_update_users_action', 'wcpp_users_nonce' ) ) {
            $users = get_users();
            foreach ( $users as $user ) {
                $is_premium = isset( $_POST['premium_user_' . $user->ID] ) ? '1' : '0';
                update_user_meta( $user->ID, '_is_premium', $is_premium );
            }
            echo '<div class="updated"><p>' . __( 'Premium status updated successfully.', 'premium-pages' ) . '</p></div>';
        }

        $users = get_users();

        require_once $this->plugin_path . 'templates/premium-admin.php';
    }
}
