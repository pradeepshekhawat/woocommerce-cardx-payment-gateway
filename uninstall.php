<?php
/**
 * CardX Payment Gateway Uninstall
 *
 * Fired when the plugin is deleted.
 *
 * @package cardx-payment-gateway
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// Wrap in an anonymous function to isolate variable scope and prevent global namespace pollution
( function() {
    // Delete plugin settings
    delete_option( 'woocommerce_cardx_settings' );

    // Fetch all order IDs to clean up meta data
    $orders = wc_get_orders(
        array(
            'limit'  => -1,
            'return' => 'ids',
        )
    );

    // Loop through and delete custom order meta
    foreach ( $orders as $order_id ) {
        delete_post_meta( $order_id, '_cardx_response' );
    }
} )();