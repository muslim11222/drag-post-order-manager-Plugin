<?php
/**
 * Plugin Name: Drag Post Order Manager
 * Description: Drag and drop posts ordering from admin panel.
 * Version: 1.0
 * Author: Muslim Khan
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class DPOM_Drag_Post_Order_Manager {

    public function __construct() {

        add_action( 'admin_menu', array( $this, 'dpom_add_admin_menu' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'dpom_enqueue_scripts' ) );
        add_action( 'wp_ajax_dpom_save_order', array( $this, 'dpom_save_order' ) );
    }

    public function dpom_add_admin_menu() {

        add_menu_page(
            'Drag Post Order',
            'Drag Post Order',
            'manage_options',
            'dpom-drag-order',
            array( $this, 'dpom_admin_page' ),
            'dashicons-move',
            25
        );
    }

    public function dpom_enqueue_scripts( $hook ) {

        if ( $hook !== 'toplevel_page_dpom-drag-order' ) {
            return;
        }

        wp_enqueue_script( 'jquery-ui-sortable' );

        wp_enqueue_script(
            'dpom-script',
            plugin_dir_url( __FILE__ ) . 'drag-post-order-manager.js',
            array( 'jquery', 'jquery-ui-sortable' ),
            '1.0',
            true
        );

        wp_localize_script(
            'dpom-script',
            'dpom_ajax',
            array(
                'ajax_url' => admin_url( 'admin-ajax.php' ),
                'nonce'    => wp_create_nonce( 'dpom_nonce' )
            )
        );
    }

    public function dpom_admin_page() {

        $posts = get_posts( array(
            'post_type'      => 'post',
            'posts_per_page' => -1,
            'orderby'        => 'menu_order',
            'order'          => 'ASC'
        ) );
        ?>

        <div class="wrap">
            <h1>Drag & Drop Post Order</h1>

            <ul id="dpom-sortable">
                <?php foreach ( $posts as $post ) : ?>
                    <li data-id="<?php echo esc_attr( $post->ID ); ?>">
                        <?php echo esc_html( $post->post_title ); ?>
                    </li>
                <?php endforeach; ?>
            </ul>

            <button id="dpom-save" class="button button-primary">
                Save Order
            </button>

            <div id="dpom-message"></div>
        </div>

        <style>
            #dpom-sortable li {
                padding: 10px;
                margin: 5px 0;
                background: #ffffff;
                border: 1px solid #ccd0d4;
                cursor: move;
            }
        </style>

        <?php
    }

    public function dpom_save_order() {

        check_ajax_referer( 'dpom_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error();
        }

        if ( ! isset( $_POST['order'] ) || ! is_array( $_POST['order'] ) ) {
            wp_send_json_error();
        }

        foreach ( $_POST['order'] as $menu_order => $post_id ) {

            wp_update_post( array(
                'ID'         => intval( $post_id ),
                'menu_order' => intval( $menu_order )
            ) );
        }

        wp_send_json_success();
    }
}

new DPOM_Drag_Post_Order_Manager();