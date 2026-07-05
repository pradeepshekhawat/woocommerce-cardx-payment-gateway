<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class WC_Gateway_CardX extends WC_Payment_Gateway {

    /**
     * API Class
     *
     * @var CardX_API
     */
    protected $api;

    /**
     * Logger
     *
     * @var CardX_Logger
     */
    protected $logger;

    /**
     * Lightbox Account
     *
     * @var string
     */
    protected $lightbox_account;

    /**
     * Lightbox URL
     *
     * @var string
     */
    protected $lightbox_url;

    public function __construct() {

        $this->id                 = 'cardx';
        $this->icon               = CARDX_PLUGIN_URL . 'assets/images/cardx.png';
        $this->method_title       = __( 'CardX Payment Gateway', 'cardx-payment-gateway' );
        $this->method_description = __( 'Accept secure payments using CardX.', 'cardx-payment-gateway' );

        $this->has_fields = true;

        $this->supports = array(
            'products',
            'refunds'
        );

        $this->api    = new CardX_API();
        $this->logger = new CardX_Logger();

        $this->init_form_fields();
        $this->init_settings();
        if ( 'yes' === $this->sandbox ) {

            $this->lightbox_url = 'https://test.lightbox.cardx.com/v1/lightbox.js';

        } else {

            // Live Environment
            $this->lightbox_url = 'https://lightbox.cardx.com/v1/lightbox.js';

        }

        $this->enabled          = $this->get_option( 'enabled', 'no' );
        $this->title            = $this->get_option( 'title' );
        $this->description      = $this->get_option( 'description' );
        
        // $this->lightbox_account = $this->get_option( 'lightbox_account' );
        // $this->lightbox_url     = $this->get_option( 'lightbox_url' );
        $this->sandbox = $this->get_option( 'sandbox', 'yes' );

        if ( 'yes' === $this->sandbox ) {

            // Test Mode
            $this->lightbox_account = 'lightbtest';
            $this->lightbox_url     = 'https://test.lightbox.cardx.com/v1/lightbox.js';

        } else {

            // Live Mode
            $this->lightbox_account = $this->get_option( 'lightbox_account' );
            $this->lightbox_url     = 'https://lightbox.cardx.com/v1/lightbox.js';

        }

        add_action(
            'woocommerce_update_options_payment_gateways_' . $this->id,
            array( $this, 'process_admin_options' )
        );

        add_action(
            'wp_enqueue_scripts',
            array( $this, 'payment_scripts' )
        );

        add_action(
            'woocommerce_receipt_' . $this->id,
            array( $this, 'receipt_page' )
        );

        add_action(
            'woocommerce_api_cardx_return',
            array( $this, 'callback_handler' )
        );

        add_action(
            'woocommerce_api_cardx_callback',
            array( $this, 'callback_handler' )
        );

        add_action(
            'woocommerce_thankyou_' . $this->id,
            array( $this, 'thankyou_page' )
        );

        add_action(
            'wp_ajax_cardx_payment_complete',
            array( $this, 'ajax_payment_complete' )
        );

        add_action(
            'wp_ajax_nopriv_cardx_payment_complete',
            array( $this, 'ajax_payment_complete' )
        );
        

    }

    public function ajax_payment_complete() {

        // 1. Verify Nonce Security First
        check_ajax_referer( 'cardx_nonce', 'nonce' );

        // 2. Unslash and Cast Order ID
        $order_id = isset( $_POST['order_id'] ) ? absint( wp_unslash( $_POST['order_id'] ) ) : 0;

        if ( ! $order_id ) {
            wp_send_json_error( 'Invalid order.' );
        }

        $order = wc_get_order( $order_id );

        if ( ! $order ) {
            wp_send_json_error( 'Order not found.' );
        }

        // 3. Unslash, Decode, and Sanitize JSON Data Safely
        $raw_response = isset( $_POST['response'] ) ? wp_unslash( $_POST['response'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
        $response     = json_decode( $raw_response, true );

        if ( ! is_array( $response ) ) {
            wp_send_json_error( 'Invalid response data.' );
        }

        // Sanitize individual items array recursively before storing
        $sanitized_response = map_deep( $response, 'sanitize_text_field' );

        $order->update_meta_data( '_cardx_response', wp_json_encode( $sanitized_response ) );
        $order->save();

        if (
            isset( $sanitized_response['pi_response_status'] ) &&
            strtolower( $sanitized_response['pi_response_status'] ) === 'success'
        ) {

            $order->payment_complete();
            $order->add_order_note( 'CardX payment successful.' );

            wp_send_json_success( array(
                'redirect' => $this->get_return_url( $order )
            ) );

        }

        $order->update_status(
            'failed',
            'CardX payment failed.'
        );

        wp_send_json_error( 'Payment failed.' );

    }

    /**
     * Gateway Settings
     */
    public function init_form_fields() {

        $this->form_fields = array(

            'enabled' => array(
                'title'   => __( 'Enable/Disable', 'cardx-payment-gateway' ),
                'type'    => 'checkbox',
                'label'   => __( 'Enable CardX Payment Gateway', 'cardx-payment-gateway' ),
                'default' => 'no',
            ),

            'title' => array(
                'title'   => __( 'Title', 'cardx-payment-gateway' ),
                'type'    => 'text',
                'default' => 'Credit Card (CardX)',
            ),

            'description' => array(
                'title'   => __( 'Description', 'cardx-payment-gateway' ),
                'type'    => 'textarea',
                'default' => 'Pay securely using CardX.',
            ),

            'sandbox' => array(
                'title'   => __( 'Sandbox', 'cardx-payment-gateway' ),
                'type'    => 'checkbox',
                'label'   => __( 'Enable Sandbox Mode', 'cardx-payment-gateway' ),
                'default' => 'yes',
            ),

            // 'merchant_username' => array(
            //     'title' => __( 'Merchant Username', 'cardx-payment-gateway' ),
            //     'type'  => 'text',
            // ),

            // 'merchant_id' => array(
            //     'title' => __( 'Merchant ID', 'cardx-payment-gateway' ),
            //     'type'  => 'text',
            // ),

            // 'api_key_name' => array(
            //     'title' => __( 'API Key Name', 'cardx-payment-gateway' ),
            //     'type'  => 'text',
            // ),

            // 'api_key' => array(
            //     'title' => __( 'API Key', 'cardx-payment-gateway' ),
            //     'type'  => 'password',
            // ),

            'lightbox_account' => array(
                'title'       => __( 'Lightbox Account', 'cardx-payment-gateway' ),
                'type'        => 'text',
                'description' => __( 'Example: lightbtest', 'cardx-payment-gateway' ),
                'default'     => '',
            ),

            'lightbox_url' => array(
                'title'       => __( 'Lightbox Script URL', 'cardx-payment-gateway' ),
                'type'        => 'text',
                'default'     => 'https://test.lightbox.cardx.com/v1/lightbox.min.js',
            ),

            'debug' => array(
                'title'   => __( 'Debug Log', 'cardx-payment-gateway' ),
                'type'    => 'checkbox',
                'label'   => __( 'Enable Debug Logging', 'cardx-payment-gateway' ),
                'default' => 'no',
            ),

        );

    }

    /**
     * Show gateway on checkout
     */
    public function is_available() {

        if ( 'yes' !== $this->enabled ) {
            return false;
        }

        return parent::is_available();

    }


    /**
     * Payment description
     */
    public function payment_fields() {

        if ( ! empty( $this->description ) ) {
            echo wp_kses_post( wpautop( $this->description ) );
        }

        ?>

        <div id="pay_with_cardx"></div>

        <script
            id="cardx_lightbox_script"
            src="<?php echo esc_url( $this->lightbox_url ); ?>"
            data-button="#pay_with_cardx"
            data-account="<?php echo esc_attr( $this->lightbox_account ); ?>"
            data-mode="payment"
            data-openOnLoad="false"
            data-amount=""
            data-name=""
            data-billingEmail=""
            data-callback="cardxPaymentCallback">
        </script>

        <?php
    }

    /**
     * Load CSS & JS
     */
    public function payment_scripts() {

        if ( is_admin() ) {
            return;
        }

        if ( 'yes' !== $this->enabled ) {
            return;
        }

        wp_enqueue_script(
            'cardx-payment',
            CARDX_PLUGIN_URL . 'assets/js/payment.js',
            array( 'jquery' ),
            CARDX_VERSION,
            true
        );

        wp_localize_script(
            'cardx-payment',
            'cardx',
            array(
                'ajax_url' => admin_url( 'admin-ajax.php' ),
                'nonce'    => wp_create_nonce( 'cardx_nonce' ),
                'callback' => home_url( '/?wc-api=cardx_callback' )
            )
        );

    }

    /**
     * Process Payment
     */
    public function process_payment( $order_id ) {

        $order = wc_get_order( $order_id );

        if ( ! $order ) {
            wc_add_notice(
                __( 'Invalid Order.', 'cardx-payment-gateway' ),
                'error'
            );
            return;
        }

        $order->update_status(
            'pending',
            __( 'Waiting for CardX payment.', 'cardx-payment-gateway' )
        );

        WC()->cart->empty_cart();

        return array(
            'result'   => 'success',
            'redirect' => $order->get_checkout_payment_url( true )
        );

    }

    /**
     * Refund
     */
    public function process_refund( $order_id, $amount = null, $reason = '' ) {

        $this->logger->info(
            'Refund Requested',
            array(
                'order_id' => $order_id,
                'amount'   => $amount,
            )
        );

        return true;

    }


   /**
     * Callback Handler
     */
    public function callback_handler() {

        // Sanitizing and logging request safely
        $sanitized_request = map_deep( $_REQUEST, 'sanitize_text_field' );
        $this->logger->info( 'CardX Callback', $sanitized_request );

        $order_id = isset( $_GET['order_id'] ) ? absint( wp_unslash( $_GET['order_id'] ) ) : 0;

        if ( ! $order_id ) {
            status_header( 400 );
            exit( 'Invalid Order' );
        }

        $nonce = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';

        if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'cardx_callback' ) ) {
            wp_die(
                esc_html__( 'Security check failed.', 'cardx-payment-gateway' )
            );
        }

        $order = wc_get_order( $order_id );

        if ( ! $order ) {
            status_header( 404 );
            exit( 'Order Not Found' );
        }

        $order->payment_complete();
        $order->add_order_note(
            __( 'CardX payment completed.', 'cardx-payment-gateway' )
        );

        wp_safe_redirect( $this->get_return_url( $order ) );
        exit;

    }

    public function receipt_page( $order_id ) {

        $order = wc_get_order( $order_id );

        if ( ! $order ) {
            return;
        }

        $settings = get_option( 'woocommerce_cardx_settings', array() );

        wc_get_template(
            'payment-form.php',
            array(
                'order'            => $order,
                'lightbox_url'     => ! empty( $settings['lightbox_url'] ) ? esc_url( $settings['lightbox_url'] ) : 'https://test.lightbox.cardx.com/v1/lightbox.js',
                'lightbox_account' => ! empty( $settings['lightbox_account'] ) ? sanitize_text_field( $settings['lightbox_account'] ) : 'lightbtest',
            ),
            '',
            CARDX_PLUGIN_PATH . 'templates/'
        );

    }


    /**
     * Thank You Page
     */
    public function thankyou_page( $order_id ) {

        $order = wc_get_order( $order_id );

        if ( ! $order ) {
            return;
        }

        echo '<div class="cardx-thankyou">';
        echo '<h3>' . esc_html__( 'Thank you for your payment.', 'cardx-payment-gateway' ) . '</h3>';
        echo '<p>' . esc_html__( 'Your CardX transaction is being processed.', 'cardx-payment-gateway' ) . '</p>';
        echo '</div>';

    }

    /**
     * Validate Fields
     */
    public function validate_fields() {
        return true;
    }

    /**
     * Admin Options
     */
    public function admin_options() {

        echo '<h2>' . esc_html__( 'CardX Payment Gateway', 'cardx-payment-gateway' ) . '</h2>';
        echo '<p>' . esc_html__( 'Configure your CardX merchant account below.', 'cardx-payment-gateway' ) . '</p>';

        parent::admin_options();

    }

}