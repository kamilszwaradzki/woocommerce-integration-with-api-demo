<?php

/*
 * Plugin Name:       WooCommerce API Demo
 * Plugin URI:        https://github.com/kamilszwaradzki/woocommerce-integration-with-api-demo
 * Description:       Demo integracji WooCommerce z zewnętrznym REST API (Fakestore API)
 * Version:           1.0
 * Author:            Kamil Szwaradzki
 * Author URI:        https://kamilszwaradzki.github.io
 * License:           GPL v3
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 */


if ( ! defined( 'ABSPATH' ) ) exit;

// Autoloader klas
spl_autoload_register(function($class) {
    if(strpos($class, 'Api_Demo_') === 0) {
        $filename = strtolower(str_replace('_', '-', $class)) . '.php';
        $file = plugin_dir_path(__FILE__) . 'includes/class-' . strtolower(str_replace('_', '-', $class)) . '.php';
        if(file_exists($file)) {
            require_once $file;
        }
    }
});

// Inicjalizacja modułów
add_action('plugins_loaded', function() {
    new Api_Demo_Products();
    new Api_Demo_Customers();
    new Api_Demo_Orders();
});
