<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( empty( $order ) ) {
    return;
}
?>

<div class="cardx-payment-wrapper">

    <h2><?php esc_html_e( 'Redirecting to CardX...', 'cardx-payment-gateway' ); ?></h2>

    <p><?php esc_html_e( 'Please wait while we securely connect you to CardX.', 'cardx-payment-gateway' ); ?></p>

    <input
        type="hidden"
        id="cardx_response"
        name="cardx_response"
        value=""
    />

    <div id="pay_with_cardx"></div>

    <script
        id="cardx_lightbox_script"
        src="<?php echo esc_url( $lightbox_url ); ?>"
        data-button="#pay_with_cardx"
        data-account="<?php echo esc_attr( $lightbox_account ); ?>"
        data-mode="payment"
        data-openOnLoad="true"
        data-displayConfirmation="false"
        data-target="#cardx_response"
        data-callback="cardxPaymentCallback"
        data-amount="<?php echo esc_attr( $order->get_total() ); ?>"
        data-name="<?php echo esc_attr( $order->get_formatted_billing_full_name() ); ?>"
        data-billingEmail="<?php echo esc_attr( $order->get_billing_email() ); ?>"
        data-session="<?php echo esc_attr( $order->get_id() ); ?>"
    ></script>

</div>