# CardX Payment Gateway for WooCommerce

A WooCommerce payment gateway that takes card payments through the [CardX](https://developer.cardx.com/) Lightbox.

> **Status: in development, not ready for live stores.** The checkout flow works against the CardX test account. Server-side payment verification and refunds are still to do (see the [roadmap](#roadmap)).

## What it does

- Adds **CardX** as a payment method under **WooCommerce → Settings → Payments**
- Works with the classic checkout and registers a payment method for the block checkout
- Sends the customer to the order-pay page, where the CardX Lightbox opens and takes the card
- Marks the order paid after a successful payment and saves the CardX authorization code, order ID and gateway account on the order
- Sandbox mode using the CardX test Lightbox
- Optional debug logging to **WooCommerce → Status → Logs** (source `cardx-payment-gateway`)
- Declares compatibility with WooCommerce High-Performance Order Storage (HPOS)

## Requirements

- WordPress 6.5 or later
- WooCommerce (active)
- PHP 7.4 or later
- A CardX merchant account for live payments

## Installation

1. Clone the repository into your plugins folder:

   ```bash
   cd wp-content/plugins
   git clone https://github.com/pradeepshekhawat/woocommerce-cardx-payment-gateway.git
   ```

2. Activate **CardX Payment Gateway** under **Plugins**. It needs WooCommerce to be active.
3. Go to **WooCommerce → Settings → Payments → CardX Payment Gateway**, fill in the settings and save.

No build step is needed: the plugin ships plain PHP and JavaScript.

## Settings

| Setting | What it does |
|---|---|
| Enable/Disable | Shows CardX at checkout |
| Title | Payment method name the customer sees |
| Description | Text shown under the payment method |
| Sandbox | Uses the CardX test Lightbox and test account (on by default) |
| Lightbox Account | Your CardX Lightbox account name, used in live mode |
| Lightbox Script URL | URL of the CardX Lightbox script |
| Debug Log | Writes requests, responses and callbacks to the WooCommerce log |

## Checkout flow

```
Customer picks CardX and places the order
        │
        ▼
Order is created as "Pending payment", cart is emptied
        │
        ▼
Customer is sent to the order-pay page
        │
        ▼
CardX Lightbox opens and takes the card
        │
        ▼
Lightbox callback posts the result to admin-ajax.php (action: cardx_complete_payment)
        │
        ▼
Order is marked paid (or failed) and the customer lands on the thank-you page
```

## Plugin structure

```
woocommerce-cardx-payment-gateway/
├── cardx-payment-gateway.php       Plugin header, constants, HPOS + block checkout registration
├── uninstall.php                   Deletes the settings and the saved CardX response on orders
├── readme.txt                      WordPress.org-style readme
├── assets/
│   ├── images/cardx.png            Checkout icon
│   └── js/
│       ├── payment.js              Lightbox callback, sends the result to the server
│       └── blocks.js               Registers the method in the block checkout
├── includes/
│   ├── class-cardx-loader.php      Loads the classes and registers the gateway
│   ├── class-cardx-gateway.php     WC_Payment_Gateway: settings, checkout, order-pay page
│   ├── class-cardx-rest.php        AJAX handler that completes the order
│   ├── class-cardx-api.php         CardX REST API client (transactions, refunds, voids)
│   ├── class-cardx-blocks.php      Block checkout integration
│   ├── class-cardx-helper.php      Small settings helpers
│   └── class-cardx-logger.php      Wrapper around the WooCommerce logger
└── templates/
    └── payment-form.php            Order-pay page that opens the Lightbox
```

## Roadmap

- [x] WooCommerce gateway with settings
- [x] CardX Lightbox on the order-pay page
- [x] Order completion from the Lightbox callback
- [x] HPOS compatibility declaration
- [x] Basic block checkout registration
- [ ] Verify each payment with the CardX API on the server before marking the order paid
- [ ] Use the live Lightbox account and script URL on the order-pay page (it uses the test ones today)
- [ ] Refunds through the CardX API (the refund button does not call CardX yet)
- [ ] Webhook handling and signature checks
- [ ] Translatable strings everywhere and a `languages/` folder
- [ ] Automated tests and coding-standards checks

## Contributing

Issues and pull requests are welcome. Please open an issue first for larger changes.

## License

GPL-2.0-or-later. See the [GNU GPL v2](https://www.gnu.org/licenses/gpl-2.0.html).

## Author

**Pradeep Shekhawat**, WordPress and WooCommerce developer: [github.com/pradeepshekhawat](https://github.com/pradeepshekhawat)

## Disclaimer

This is an independent integration. It is not made, affiliated with or endorsed by CardX.
