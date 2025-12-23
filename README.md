WooCommerce Minimum Order Limit 🛒

A simple and effective WordPress plugin that enforces a minimum order amount in WooCommerce. It improves user experience by notifying customers on the cart page before they proceed to checkout.

🌟 Features
- Checkout Validation: Blocks the checkout process if the subtotal is too low.
- Cart Notification: Displays a friendly notice on the Cart page to warn users early.
- Currency Support: Automatically uses the currency format set in WooCommerce settings (`wc_price`).
- Developer Friendly: Clean OOP code structure.

⚙️ Configuration
Currently, the minimum amount is defined as a constant in the code for performance and simplicity.

1. Open `wc-min-order-limit.php`.
2. Locate the line: `const MINIMUM_AMOUNT = 500000;`.
3. Change `500000` to your desired value.

(Future versions may include an admin settings page).

🛠 Installation
1. Ensure WooCommerce is installed and active.
2. Download this plugin.
3. Upload to `wp-content/plugins` or install via the dashboard.
4. Activate code.

👨‍💻 Author
Developed by NockStudio.
