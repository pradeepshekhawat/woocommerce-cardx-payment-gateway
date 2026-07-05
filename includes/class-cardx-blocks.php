<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType;

final class CardX_Blocks extends AbstractPaymentMethodType {

	/**
	 * Gateway Name
	 *
	 * @var string
	 */
	protected $name = 'cardx';

	/**
	 * Settings
	 *
	 * @var array
	 */
	protected $settings = array();

	/**
	 * Initialize
	 */
	public function initialize() {

		$this->settings = get_option(
			'woocommerce_cardx_settings',
			array()
		);

	}

	/**
	 * Active?
	 */
	public function is_active() {

		return (
			isset( $this->settings['enabled'] ) &&
			'yes' === $this->settings['enabled']
		);

	}

	/**
	 * Payment Method Script
	 */
	public function get_payment_method_script_handles() {

		wp_register_script(

			'cardx-blocks',

			CARDX_PLUGIN_URL . 'assets/js/blocks.js',

			array(
				'wc-blocks-registry',
				'wc-settings',
				'wp-element',
				'wp-html-entities',
				'wp-i18n'
			),

			CARDX_VERSION,

			true

		);

		return array(
			'cardx-blocks'
		);

	}

	public function get_payment_method_data() {

		return array(

			'title' => $this->settings['title'] ?? 'Credit Card (CardX)',

			'description' => $this->settings['description'] ?? 'Pay securely using CardX.',

			'supports' => array(
				'products'
			),

		);

	}

}