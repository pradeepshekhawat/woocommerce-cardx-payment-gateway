<?php
/**
 * Plugin Name: CardX Payment Gateway
 * Plugin URI: https://developer.cardx.com/
 * Description: Accept secure credit card payments using CardX Lightbox for WooCommerce.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Author: Kunal Tanwar
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: cardx-payment-gateway
 * Requires Plugins: woocommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CARDX_VERSION', '1.0.0' );
define( 'CARDX_PLUGIN_FILE', __FILE__ );
define( 'CARDX_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'CARDX_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

register_activation_hook( __FILE__, 'cardx_activate' );
register_deactivation_hook( __FILE__, 'cardx_deactivate' );

function cardx_activate() {

	if ( ! class_exists( 'WooCommerce' ) ) {

		deactivate_plugins( plugin_basename( __FILE__ ) );

		wp_die(
			'WooCommerce must be installed and activated before CardX Payment Gateway.'
		);

	}

}

function cardx_deactivate() {

	wp_clear_scheduled_hook( 'cardx_daily_event' );

}

add_action( 'before_woocommerce_init', function () {

	if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {

		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
			'custom_order_tables',
			__FILE__,
			true
		);

	}

} );

add_action( 'plugins_loaded', 'cardx_init_gateway', 20 );

function cardx_init_gateway() {

	if ( ! class_exists( 'WC_Payment_Gateway' ) ) {
		return;
	}

	require_once CARDX_PLUGIN_PATH . 'includes/class-cardx-loader.php';

	new CardX_Loader();



}

    /**
 * WooCommerce Blocks Support
 */
add_action(
	'woocommerce_blocks_loaded',
	function () {

		if (
			class_exists(
				'\Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType'
			)
		) {

			require_once CARDX_PLUGIN_PATH . 'includes/class-cardx-blocks.php';

			add_action(
				'woocommerce_blocks_payment_method_type_registration',
				function ( $payment_method_registry ) {

					$payment_method_registry->register(
						new CardX_Blocks()
					);

				}
			);

		}

	}
);
