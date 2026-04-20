<?php
/**
 * Simple WooCommerce customization example
 */

// Change currency symbol to Euro
add_filter('woocommerce_currency_symbol', function($symbol) {
    return '€';
});
