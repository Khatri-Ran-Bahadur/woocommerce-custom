<?php
/**
 * Template for the Premium Members Admin Page
 */
?>
<div class="wrap">
    <h1><?php _e( 'Manage Premium Members', 'premium-pages' ); ?></h1>
    <form method="post">
        <?php wp_nonce_field( 'wcpp_update_users_action', 'wcpp_users_nonce' ); ?>
        <table class="wp-list-table widefat fixed striped" style="margin-top: 20px;">
            <thead>
                <tr>
                    <th style="font-weight: bold;"><?php _e( 'Username', 'premium-pages' ); ?></th>
                    <th style="font-weight: bold;"><?php _e( 'Email', 'premium-pages' ); ?></th>
                    <th style="font-weight: bold;"><?php _e( 'Premium Status', 'premium-pages' ); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ( $users as $user ) : 
                    $is_premium = get_user_meta( $user->ID, '_is_premium', true );
                ?>
                    <tr>
                        <td><?php echo esc_html( $user->user_login ); ?></td>
                        <td><?php echo esc_html( $user->user_email ); ?></td>
                        <td>
                            <input type="checkbox" name="premium_user_<?php echo $user->ID; ?>" value="1" <?php checked( $is_premium, '1' ); ?> />
                            <?php _e( 'Premium Access', 'premium-pages' ); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p class="submit">
            <input type="submit" name="wcpp_update_users" class="button button-primary" value="<?php _e( 'Save Changes', 'premium-pages' ); ?>" />
        </p>
    </form>
</div>
