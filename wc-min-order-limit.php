<?php
/**
 * Plugin Name: WC Minimum Order Limit
 * Plugin URI:  https://github.com/nockstudio/WooCommerce-Min-Order/new/main
 * Description: Prevents checkout if the cart subtotal is below a specific amount.
 * Version:     1.0.0
 * Author:      [Your Name]
 * Author URI:  https://github.com/nockstudio/
 * License:     GPL2
 * Text Domain: wc-min-order
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main Class
 */
class WC_Min_Order_Limit {

	// 💰 SETTING: Change the minimum amount here
	const MINIMUM_AMOUNT = 500; // Example: 500

	public function __construct() {
		// Check if WooCommerce is active
		if ( in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {
			
			// 1. Show error message on Checkout page and stop order
			add_action( 'woocommerce_checkout_process', array( $this, 'validate_minimum_order' ) );

			// 2. Show notice on Cart page (Better UX)
			add_action( 'woocommerce_before_cart', array( $this, 'show_notice_on_cart' ) );
		}
	}

	/**
	 * Logic to check cart total and block checkout
	 */
	public function validate_minimum_order() {
		if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
			return;
		}

		// Get Cart Subtotal (Total before shipping/taxes usually)
		$current_total = WC()->cart->subtotal;

		if ( $current_total < self::MINIMUM_AMOUNT ) {
			
			// Use wc_price to format currency correctly
			$formatted_min = wc_price( self::MINIMUM_AMOUNT );
			$formatted_current = wc_price( $current_total );

			$message = sprintf( 
				// Translators: %s is the price amount
				__( '<strong>Error:</strong> Your order total is %s. You must purchase at least %s to checkout.', 'wc-min-order' ),
				$formatted_current,
				$formatted_min
			);

			// Add Error Notice
			wc_add_notice( $message, 'error' );
		}
	}

	/**
	 * Logic to show a warning on the Cart page before they try to checkout
	 */
	public function show_notice_on_cart() {
		$current_total = WC()->cart->subtotal;

		if ( $current_total < self::MINIMUM_AMOUNT ) {
			
			$formatted_min = wc_price( self::MINIMUM_AMOUNT );
			
			$message = sprintf( 
				__( '⚠️ Minimum order amount is %s. Please add more items.', 'wc-min-order' ), 
				$formatted_min 
			);

			wc_print_notice( $message, 'notice' );
		}
	}

}

// Initialize
new WC_Min_Order_Limit();
