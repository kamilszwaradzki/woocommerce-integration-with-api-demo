<?php

if ( ! defined( 'ABSPATH' ) ) exit;

class Api_Demo_Orders {

    public function __construct() {
        add_action('admin_menu', [$this, 'register_menu']);
    }

    public function register_menu() {
        add_submenu_page('api-demo', 'Tworzenie zamówienia', 'Tworzenie zamówienia', 'manage_options', 'create-order', [$this, 'render_page']);
    }

    public function render_page() {
        ?>
        <div class="wrap">
            <h1>Tworzenie zamówienia demo</h1>
            <form method="post">
                <input type="email" name="order_email" placeholder="Email klienta" required>
                <button type="submit" name="create_order" class="button button-primary">Utwórz zamówienie</button>
            </form>
        </div>
        <?php

        if(isset($_POST['create_order'])) {
            $this->create_order(sanitize_email($_POST['order_email']));
        }
    }

    private function create_order($email) {
        $user = get_user_by('email', $email);

        if(!$user) {
            echo '<div style="color:red;">Klient nie istnieje</div>';
            return;
        }

        $order = wc_create_order(['customer_id' => $user->ID]);

        $jwt_token = defined('API_DEMO_JWT_TOKEN') ? API_DEMO_JWT_TOKEN : '';

        $response = wp_remote_get('https://fakestoreapi.com/products?limit=5', [
            'headers' => [
                'Authorization' => 'Bearer ' . $jwt_token,
                'Content-Type' => 'application/json'
            ]
        ]);
        $products = json_decode(wp_remote_retrieve_body($response), true);

        foreach($products as $p) {
            $product_id = wc_get_product_id_by_sku($p['id']);

            if(!$product_id) {
                $product_id = wp_insert_post([
                    'post_title' => $p['title'],
                    'post_content' => $p['description'],
                    'post_status' => 'publish',
                    'post_type' => 'product',
                ]);
                wp_set_object_terms($product_id, 'simple', 'product_type');
                update_post_meta($product_id, '_price', $p['price']);
                update_post_meta($product_id, '_regular_price', $p['price']);
                update_post_meta($product_id, '_sku', $p['id']);
            }

            $order->add_product(wc_get_product($product_id), 1);
        }

        $order->calculate_totals();
        $order->save();

        echo '<div style="color:green;">Zamówienie utworzone (ID: '.$order->get_id().')</div>';

        // Wysyłka zamówienia do API (demo endpoint Fakestore)
        $api_response = wp_remote_post('https://fakestoreapi.com/carts', [
            'headers' => [
                'Authorization' => 'Bearer ' . $jwt_token,
                'Content-Type' => 'application/json'
            ],
            'body' => json_encode([
                'userId' => $user->ID,
                'date' => date('Y-m-d'),
                'products' => array_map(fn($p) => ['productId' => $p['id'], 'quantity' => 1], $products)
            ])
        ]);

        if(is_wp_error($api_response)) {
            echo '<div style="color:red;">Błąd wysyłki do API</div>';
        } else {
            echo '<div style="color:blue;">Zamówienie wysłane do API demo</div>';
        }
    }
}
