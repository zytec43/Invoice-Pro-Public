<?php
/**
 * Plugin Name: Invoice Generator Pro
 * Plugin URI:  https://yoursite.com
 * Description: Professional invoice generation for CEOs — create clients, generate invoices, send by email.
 * Version:     1.0.0
 * Author:      Invoice Generator Pro
 * License:     GPL-2.0+
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'IG_DIR',     plugin_dir_path( __FILE__ ) );
define( 'IG_URL',     plugin_dir_url( __FILE__ ) );
define( 'IG_VERSION', '1.0.0' );

require_once IG_DIR . 'includes/class-db.php';
require_once IG_DIR . 'includes/class-ajax.php';

class Invoice_Generator_Plugin {

    public function __construct() {
        add_action( 'admin_menu',             [ $this, 'register_menus' ] );
        add_action( 'admin_enqueue_scripts',  [ $this, 'enqueue_assets' ] );
        register_activation_hook( __FILE__,   [ 'IG_DB', 'create_tables' ] );
    }

    public function register_menus() {
        add_menu_page(
            'Invoice Generator',
            'Invoices',
            'manage_options',
            'invoice-generator',
            [ $this, 'page_dashboard' ],
            'dashicons-media-document',
            25
        );
        add_submenu_page( 'invoice-generator', 'Dashboard',   'Dashboard',   'manage_options', 'invoice-generator',  [ $this, 'page_dashboard' ] );
        add_submenu_page( 'invoice-generator', 'Clients',     'Clients',     'manage_options', 'ig-clients',         [ $this, 'page_clients' ] );
        add_submenu_page( 'invoice-generator', 'New Invoice', 'New Invoice', 'manage_options', 'ig-new-invoice',     [ $this, 'page_invoice' ] );
        add_submenu_page( 'invoice-generator', 'Settings',   'Settings',    'manage_options', 'ig-settings',        [ $this, 'page_settings' ] );
    }

    public function page_dashboard() { include IG_DIR . 'admin/dashboard.php'; }
    public function page_clients()   { include IG_DIR . 'admin/clients.php'; }
    public function page_invoice()   { include IG_DIR . 'admin/invoice.php'; }
    public function page_settings()  { include IG_DIR . 'admin/settings.php'; }

    public function enqueue_assets( $hook ) {
        $ig_hooks = [ 'toplevel_page_invoice-generator', 'invoices_page_ig-clients', 'invoices_page_ig-new-invoice', 'invoices_page_ig-settings' ];
        if ( ! in_array( $hook, $ig_hooks ) ) return;

        wp_enqueue_style( 'ig-google-fonts', 'https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600&display=swap', [], null );
        wp_enqueue_style( 'ig-style', IG_URL . 'assets/css/style.css', [], IG_VERSION );

        wp_enqueue_script( 'jspdf',           'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js',                             [], '2.5.1',  true );
        wp_enqueue_script( 'jspdf-autotable', 'https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js',     [ 'jspdf' ], '3.5.31', true );
        wp_enqueue_script( 'ig-app',          IG_URL . 'assets/js/app.js',                                                                       [ 'jquery', 'jspdf', 'jspdf-autotable' ], IG_VERSION, true );

        wp_localize_script( 'ig-app', 'igData', [
            'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
            'nonce'     => wp_create_nonce( 'ig_nonce' ),
            'pluginUrl' => IG_URL,
            'settings'  => IG_DB::get_settings(),
        ] );
    }
}

new Invoice_Generator_Plugin();
new IG_Ajax();
