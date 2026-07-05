# CardX Payment Gateway for WooCommerce

A lightweight and developer-friendly **CardX Payment Gateway** integration for **WooCommerce**.

This plugin allows WooCommerce stores to accept CardX payments through the CardX Lightbox while maintaining the standard WooCommerce checkout flow.

> **Current Status:** Under Active Development 🚧

---

## Features

- WooCommerce Payment Gateway Integration
- CardX Lightbox Payment Support
- Secure Payment Processing
- Pending Order Creation
- Automatic Order Status Updates
- AJAX Payment Confirmation
- WooCommerce Order Management
- Developer Friendly Architecture
- WordPress Coding Standards

---

## Requirements

- WordPress 6.x+
- WooCommerce 8.x+
- PHP 8.0+
- Active CardX Merchant Account

---

## Installation

1. Download or clone this repository.

```bash
git clone https://github.com/YOUR_USERNAME/cardx-payment-gateway.git
```

2. Upload the plugin to:

```
wp-content/plugins/
```

3. Activate the plugin.

4. Navigate to:

```
WooCommerce
→ Settings
→ Payments
→ CardX Payment Gateway
```

5. Enter your CardX credentials.

6. Save settings.

---

## Checkout Flow

```
Customer Checkout
        │
        ▼
Select CardX
        │
        ▼
Place Order
        │
        ▼
WooCommerce creates Pending Order
        │
        ▼
Redirect to Order Pay
        │
        ▼
CardX Lightbox Opens
        │
        ▼
Payment Success
        │
        ▼
WooCommerce Order Updated
        │
        ▼
Customer Redirected to Thank You Page
```

---

## Plugin Structure

```
cardx-payment-gateway/
│
├── assets/
│   ├── css/
│   └── js/
│
├── includes/
│   ├── class-cardx-gateway.php
│   ├── class-cardx-api.php
│   ├── class-cardx-admin.php
│   └── class-cardx-ajax.php
│
├── languages/
│
├── cardx-payment-gateway.php
│
└── README.md
```

---

## Configuration

The plugin supports:

- Merchant Account ID
- CardX Lightbox URL
- Test Mode
- Debug Logging
- Payment Callback URL

---

## Development

Clone the repository

```bash
git clone https://github.com/YOUR_USERNAME/cardx-payment-gateway.git
```

Install dependencies

```bash
composer install
```

Build assets (if required)

```bash
npm install
npm run build
```

---

## Hooks

### Actions

```php
do_action( 'cardx_before_payment', $order );
```

```php
do_action( 'cardx_payment_success', $order );
```

```php
do_action( 'cardx_payment_failed', $order );
```

### Filters

```php
apply_filters( 'cardx_payment_request', $request );
```

```php
apply_filters( 'cardx_payment_response', $response );
```

---

## Roadmap

- [x] WooCommerce Gateway
- [x] CardX Lightbox Integration
- [x] AJAX Payment Completion
- [x] Pending Payment Orders
- [ ] Refund Support
- [ ] Subscription Support
- [ ] Saved Payment Methods
- [ ] Webhook Verification
- [ ] HPOS Certification
- [ ] WooCommerce Blocks Checkout Support
- [ ] Multi-Currency Support

---

## Security

This plugin follows WordPress security best practices.

- Nonce Verification
- Data Sanitization
- Data Escaping
- Secure AJAX Requests
- WooCommerce Order Validation

---

## Compatibility

| Component | Supported |
|-----------|-----------|
| WordPress | ✅ |
| WooCommerce | ✅ |
| HPOS | 🚧 |
| Classic Checkout | ✅ |
| Block Checkout | Planned |

---

## Contributing

Contributions are welcome.

1. Fork the repository.
2. Create a feature branch.

```
feature/new-feature
```

3. Commit your changes.

```
git commit -m "Added new feature"
```

4. Push the branch.

5. Create a Pull Request.

---

## License

This project is licensed under the GPL-2.0+ License.

---

## Author

**Pradeep**

Web Developer | WordPress Developer | WooCommerce Developer

GitHub:
https://github.com/pradeepshekhawat

---

## Keywords

WooCommerce CardX Payment Gateway, CardX WooCommerce Plugin, WooCommerce Payment Gateway, CardX Integration, WordPress Payment Gateway, WooCommerce Card Processing, CardX API, WooCommerce Lightbox Payment, WordPress eCommerce Plugin

---

## Disclaimer

This project is an independent WooCommerce integration for CardX and is not officially affiliated with or endorsed by CardX.
