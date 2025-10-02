<?php

if ( ! defined( 'ABSPATH' ) ) exit;

class Api_Demo_Products {

    public function __construct() {
        add_action('admin_menu', [$this, 'register_menu']);
    }

    public function register_menu() {
        add_menu_page('API Demo', 'Pobierz produkty', 'manage_options', 'api-demo', [$this, 'render_page']);
    }

    public function render_page() {
        ?>
        <div class="wrap">
            <h1>API Demo – Produkty</h1>
            <form method="post">
                <button type="submit" name="fetch_products" class="button button-primary">Pobierz produkty z API</button>
            </form>
        </div>
        <?php

        if(isset($_POST['fetch_products'])) {
            $this->fetch_products();
        }
    }

    private function fetch_products() {
        $url = 'https://fakestoreapi.com/products?limit=5';

        $jwt_token = defined('API_DEMO_JWT_TOKEN') ? API_DEMO_JWT_TOKEN : '';

        $response = wp_remote_get( $url, array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $jwt_token,
                'Content-Type'  => 'application/json',
            ),
        ) );

        if ( is_wp_error( $response ) ) {
            echo '<div style="color:red;">Błąd połączenia z API: ' . $response->get_error_message() . '</div>';
            return;
        }

        $body = wp_remote_retrieve_body( $response );
        $data = json_decode( $body, true );

        if ( empty( $data ) ) {
            echo 'Brak danych lub błędna odpowiedź API: <pre>' . esc_html($body) . '</pre>';
            return;
        }

        if ( is_array( $data ) ) {
            foreach($data as $product) {
                $post_id = wp_insert_post([
                    'post_title' => $product['title'],
                    'post_content' => $product['description'],
                    'post_status' => 'publish',
                    'post_type' => 'product',
                ]);

                if($post_id) {
                    wp_set_object_terms($post_id, 'simple', 'product_type');
                    update_post_meta($post_id, '_price', $product['price']);
                    update_post_meta($post_id, '_regular_price', $product['price']);
                    update_post_meta($post_id, '_sku', $product['id']);
                }
            }

            echo '<div style="color:green;">Produkty dodane do WooCommerce!</div>';
        } else {
            echo 'Odpowiedź API nie jest tablicą: <pre>' . print_r($data, true) . '</pre>';
        }
    }
}
