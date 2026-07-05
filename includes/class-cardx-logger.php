<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CardX_Logger {

	/**
	 * WooCommerce Logger
	 *
	 * @var WC_Logger
	 */
	private $logger;

	/**
	 * Log Source
	 *
	 * @var string
	 */
	private $source = 'cardx-payment-gateway';

	public function __construct() {

		if ( class_exists( 'WC_Logger' ) ) {
			$this->logger = wc_get_logger();
		}

	}

	/**
	 * Is Debug Enabled
	 */
	private function enabled() {

		$settings = get_option( 'woocommerce_cardx_settings', array() );

		return (
			isset( $settings['debug'] ) &&
			$settings['debug'] === 'yes'
		);

	}

	/**
	 * Info
	 */
	public function info( $message, $data = array() ) {

		if ( ! $this->enabled() ) {
			return;
		}

		if ( $this->logger ) {

			$this->logger->info(
				$message . ' ' . wp_json_encode( $data ),
				array(
					'source' => $this->source
				)
			);

		}

	}

	/**
	 * Error
	 */
	public function error( $message, $data = array() ) {

		if ( ! $this->enabled() ) {
			return;
		}

		if ( $this->logger ) {

			$this->logger->error(
				$message . ' ' . wp_json_encode( $data ),
				array(
					'source' => $this->source
				)
			);

		}

	}

	/**
	 * Debug
	 */
	public function debug( $message, $data = array() ) {

		if ( ! $this->enabled() ) {
			return;
		}

		if ( $this->logger ) {

			$this->logger->debug(
				$message . ' ' . wp_json_encode( $data ),
				array(
					'source' => $this->source
				)
			);

		}

	}

}