<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CardX_REST {

	public function __construct() {

		add_action(
			'wp_ajax_cardx_complete_payment',
			array( $this, 'complete_payment' )
		);

		add_action(
			'wp_ajax_nopriv_cardx_complete_payment',
			array( $this, 'complete_payment' )
		);

	}

	public function complete_payment() {

	check_ajax_referer(
	'cardx_nonce',
	'nonce'
        );

        $order_id = isset( $_POST['order_id'] )
            ? absint( wp_unslash( $_POST['order_id'] ) )
            : 0;

        $response_json = '';

        if ( isset( $_POST['response'] ) ) {
            $response_json = sanitize_textarea_field(
                wp_unslash( $_POST['response'] )
            );
        }
// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- JSON payload is decoded and validated below.
        $response = json_decode( $response_json, true );

		if ( ! $order_id ) {

			wp_send_json_error(
				array(
					'message' => 'Invalid Order'
				)
			);

		}

		$order = wc_get_order( $order_id );

		if ( ! $order ) {

			wp_send_json_error(
				array(
					'message' => 'Order Not Found'
				)
			);

		}

		/*
		|--------------------------------------------------------------------------
		| CardX Success Check
		|--------------------------------------------------------------------------
		*/

		if (
			empty( $response['pi_response_status'] ) ||
			$response['pi_response_status'] !== 'success'
		) {

			$order->update_status(
				'failed',
				'CardX Payment Failed'
			);

			wp_send_json_error(
				array(
					'message' => 'Payment Failed'
				)
			);

		}

		/*
		|--------------------------------------------------------------------------
		| Save Transaction
		|--------------------------------------------------------------------------
		*/

		$order->update_meta_data(
			'_cardx_authorization',
			$response['pt_authorization_code'] ?? ''
		);

		$order->update_meta_data(
			'_cardx_order_id',
			$response['pt_order_id'] ?? ''
		);

		$order->update_meta_data(
			'_cardx_gateway',
			$response['pt_gateway_account'] ?? ''
		);

		$order->update_meta_data(
			'_cardx_response',
			wp_json_encode( $response )
		);

		$order->save();

		/*
		|--------------------------------------------------------------------------
		| Complete Order
		|--------------------------------------------------------------------------
		*/

		$order->payment_complete();

		$order->add_order_note(
			'CardX Payment Successful'
		);

		wp_send_json_success(

			array(

				'redirect' => $order->get_checkout_order_received_url()

			)

		);

	}

}

new CardX_REST();