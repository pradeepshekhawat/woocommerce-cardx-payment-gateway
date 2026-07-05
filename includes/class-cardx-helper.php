<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CardX_Helper {

	/**
	 * Get plugin settings
	 */
	public static function settings() {

		return get_option(
			'woocommerce_cardx_settings',
			array()
		);

	}

	/**
	 * Is sandbox enabled?
	 */
	public static function sandbox() {

		$settings = self::settings();

		return (
			isset( $settings['sandbox'] ) &&
			$settings['sandbox'] === 'yes'
		);

	}

	/**
	 * Get callback URL
	 */
	public static function callback_url() {

		return home_url(
			'/?wc-api=cardx_callback'
		);

	}

	/**
	 * Get currency
	 */
	public static function currency() {

		return get_woocommerce_currency();

	}

	/**
	 * Get plugin version
	 */
	public static function version() {

		return CARDX_VERSION;

	}

}