<?php
/**
 * Trigger this file on Plugin uninstall
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    die;
}

// Clear Database stored data
// We could delete all meta or user meta here if the client wanted a full wipe
// e.g. delete_post_meta_by_key( '_wcpp_premium_only' );
