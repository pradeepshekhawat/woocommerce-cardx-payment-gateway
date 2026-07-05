<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CardX_Loader {

	/**
	 * Constructor
	 */
	public function __construct() {

		$this->includes();
        new CardX_REST();

		add_filter(
			'woocommerce_payment_gateways',
			array( $this, 'register_gateway' )
		); 

	}

	/**
	 * Load all plugin files
	 */
	private function includes() {

		$files = array(

			'class-cardx-helper.php',
			'class-cardx-logger.php',
			'class-cardx-settings.php',
			'class-cardx-api.php',
			'class-cardx-order.php',
			'class-cardx-rest.php',
			'class-cardx-webhook.php',
			'class-cardx-gateway.php',
            'class-cardx-blocks.php',

		);

		foreach ( $files as $file ) {

			$path = CARDX_PLUGIN_PATH . 'includes/' . $file;

			if ( file_exists( $path ) ) {
				require_once $path;
			}

		}

	}

	/**
	 * Register WooCommerce Gateway
	 */
	public function register_gateway( $gateways ) {

		$gateways[] = 'WC_Gateway_CardX';

		return $gateways;

	}


}