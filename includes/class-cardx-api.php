<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CardX_API {

	/**
	 * API Base URL
	 *
	 * @var string
	 */
	private $base_url = '';

	/**
	 * Settings
	 *
	 * @var array
	 */
	private $settings = array();

	/**
	 * Logger
	 *
	 * @var CardX_Logger
	 */
	private $logger;

	/**
	 * Constructor
	 */
	public function __construct() {

		$this->settings = get_option(
			'woocommerce_cardx_settings',
			array()
		);

		$this->logger = new CardX_Logger();

		$this->base_url = $this->get_base_url();

	}

	/**
	 * Get API URL
	 */
	private function get_base_url() {

		if (
			isset( $this->settings['sandbox'] ) &&
			$this->settings['sandbox'] === 'yes'
		) {

			return 'https://test.api.paywithcardx.com';

		}

		return 'https://api.paywithcardx.com';

	}

	/**
	 * Get Headers
	 */
	private function get_headers() {

		return array(

			'Content-Type' => 'application/json',

			'Accept' => 'application/json',

			'x-gateway-account' => $this->settings['merchant_username'] ?? '',

			'x-gateway-api-key-name' => $this->settings['api_key_name'] ?? '',

			'x-gateway-api-key' => $this->settings['api_key'] ?? '',

		);

	}

	
	/**
	 * Send API Request
	 *
	 * @param string $method
	 * @param string $endpoint
	 * @param array  $body
	 * @return array|WP_Error
	 */
	private function request( $method, $endpoint, $body = array() ) {

		$url = trailingslashit( $this->base_url ) . ltrim( $endpoint, '/' );

		$args = array(
			'method'      => strtoupper( $method ),
			'timeout'     => 60,
			'redirection' => 5,
			'headers'     => $this->get_headers(),
		);

		if ( ! empty( $body ) ) {
			$args['body'] = wp_json_encode( $body );
		}

		$this->logger->info(
			'CardX Request',
			array(
				'url'    => $url,
				'method' => $method,
				'body'   => $body,
			)
		);

		$response = wp_remote_request( $url, $args );

		if ( is_wp_error( $response ) ) {

			$this->logger->error(
				'WP Error',
				array(
					'message' => $response->get_error_message(),
				)
			);

			return $response;
		}

		$status = wp_remote_retrieve_response_code( $response );

		$result = json_decode(
			wp_remote_retrieve_body( $response ),
			true
		);

		$this->logger->debug(
			'CardX Response',
			array(
				'status' => $status,
				'body'   => $result,
			)
		);

		if ( $status < 200 || $status >= 300 ) {

			return new WP_Error(
				'cardx_api_error',
				$result['message'] ?? __( 'CardX API request failed.', 'cardx-payment-gateway' )
			);

		}

		return $result;

	}

	/**
	 * GET Request
	 */
	private function get( $endpoint ) {

		return $this->request(
			'GET',
			$endpoint
		);

	}

	/**
	 * POST Request
	 */
	private function post( $endpoint, $body = array() ) {

		return $this->request(
			'POST',
			$endpoint,
			$body
		);

	}

		/**
	 * Create Transaction
	 *
	 * @param WC_Order $order
	 * @return array|WP_Error
	 */
	public function create_transaction( $order ) {

		if ( ! $order ) {

			return new WP_Error(
				'cardx_invalid_order',
				__( 'Invalid WooCommerce order.', 'cardx-payment-gateway' )
			);

		}

		$payload = array(

			'amount' => array(

				'total' => (float) $order->get_total(),

				'currencyCode' => $order->get_currency(),

			),

			'order' => array(

				'merchantOrderNumber' => (string) $order->get_id(),

			),

			'customer' => array(

				'firstName' => $order->get_billing_first_name(),

				'lastName' => $order->get_billing_last_name(),

				'email' => $order->get_billing_email(),

				'phone' => $order->get_billing_phone(),

			),

			'billingAddress' => array(

				'address1' => $order->get_billing_address_1(),

				'address2' => $order->get_billing_address_2(),

				'city' => $order->get_billing_city(),

				'state' => $order->get_billing_state(),

				'postalCode' => $order->get_billing_postcode(),

				'country' => $order->get_billing_country(),

			),

			'returnUrl' => $order->get_checkout_order_received_url(),

			'cancelUrl' => $order->get_cancel_order_url(),

			'callbackUrl' => home_url( '/?wc-api=cardx_callback' ),

		);

		$this->logger->info(
			'Create Transaction Payload',
			$payload
		);

		/**
		 * Endpoint ko documentation ke hisaab se
		 * next step me final karenge.
		 */
	return array(
    'transactionId' => 'TEST-' . time(),
    'status'        => 'pending',
);

	}

		/**
	 * Get Transaction
	 *
	 * @param string $transaction_id
	 * @return array|WP_Error
	 */
	public function get_transaction( $transaction_id ) {

		if ( empty( $transaction_id ) ) {

			return new WP_Error(
				'cardx_invalid_transaction',
				__( 'Invalid Transaction ID.', 'cardx-payment-gateway' )
			);

		}

		return $this->get(
			'/transactions/' . rawurlencode( $transaction_id )
		);

	}

	/**
	 * Void Transaction
	 *
	 * @param string $transaction_id
	 * @return array|WP_Error
	 */
	public function void_transaction( $transaction_id ) {

		if ( empty( $transaction_id ) ) {

			return new WP_Error(
				'cardx_invalid_transaction',
				__( 'Invalid Transaction ID.', 'cardx-payment-gateway' )
			);

		}

		return $this->post(
			'/transactions/' . rawurlencode( $transaction_id ) . '/void'
		);

	}

	/**
	 * Refund Transaction
	 *
	 * @param string $transaction_id
	 * @param float  $amount
	 * @return array|WP_Error
	 */
	public function refund_transaction( $transaction_id, $amount ) {

		if ( empty( $transaction_id ) ) {

			return new WP_Error(
				'cardx_invalid_transaction',
				__( 'Invalid Transaction ID.', 'cardx-payment-gateway' )
			);

		}

		return $this->post(

			'/transactions/' . rawurlencode( $transaction_id ) . '/refund',

			array(
				'amount' => (float) $amount,
			)

		);

	}

	/**
	 * Get Pricing
	 *
	 * @return array|WP_Error
	 */
	public function get_pricing() {

		return $this->get(
			'/pricing'
		);

	}


}
