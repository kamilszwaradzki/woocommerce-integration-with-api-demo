<?php

if ( ! defined( 'ABSPATH' ) ) exit;

class Api_Demo_Customers {

    public function __construct() {
        add_action('admin_menu', [$this, 'register_menu']);
    }

    public function register_menu() {
        add_submenu_page('api-demo', 'Weryfikacja klienta', 'Weryfikacja klienta', 'manage_options', 'customer-verification', [$this, 'render_page']);
    }

    public function render_page() {
        ?>
        <div class="wrap">
            <h1>Weryfikacja klienta</h1>
            <form method="post">
                <input type="email" name="customer_email" placeholder="Email klienta" required>
                <button type="submit" name="verify_customer" class="button">Sprawdź klienta</button>
            </form>
        </div>
        <?php

        if(isset($_POST['verify_customer'])) {
            $this->verify_customer(sanitize_email($_POST['customer_email']));
        }
    }

    private function verify_customer($email) {
        $user = get_user_by('email', $email);

        if($user) {
            echo '<div style="color:green;">Klient istnieje w WooCommerce (ID: '.$user->ID.')</div>';
        } else {
            echo '<div style="color:red;">Klient nie istnieje</div>';
        }
    }
}
