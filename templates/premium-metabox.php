<?php
/**
 * Template for the Premium Restriction Meta Box
 */
?>
<p>
    <label>
        <input type="checkbox" name="wcpp_premium_only" value="1" <?php checked( $is_premium, '1' ); ?> />
        <?php _e( 'Restrict to Premium Members', 'premium-pages' ); ?>
    </label>
</p>
