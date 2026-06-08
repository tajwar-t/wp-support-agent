<?php
/**
 * Plugin Name: WP Support Agent
 * Plugin URI:  https://daneshexchange.com
 * Description: AI-powered customer support chatbot with floating button, FAQ, product showcase, and full admin management.
 * Version:     1.0.0
 * Author:      DaneshExchange
 * License:     GPL-2.0+
 * Text Domain: de-support-agent
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'DESA_VERSION',     '1.0.0' );
define( 'DESA_PLUGIN_DIR',  plugin_dir_path( __FILE__ ) );
define( 'DESA_PLUGIN_URL',  plugin_dir_url( __FILE__ ) );
define( 'DESA_PLUGIN_FILE', __FILE__ );

require_once DESA_PLUGIN_DIR . 'includes/class-desa-activator.php';
require_once DESA_PLUGIN_DIR . 'includes/class-desa-db.php';
require_once DESA_PLUGIN_DIR . 'includes/class-desa-ai-provider.php';
require_once DESA_PLUGIN_DIR . 'includes/class-desa-ajax.php';
require_once DESA_PLUGIN_DIR . 'includes/class-desa-admin.php';
require_once DESA_PLUGIN_DIR . 'includes/class-desa-frontend.php';

register_activation_hook( __FILE__,   [ 'DESA_Activator', 'activate' ] );
register_deactivation_hook( __FILE__, [ 'DESA_Activator', 'deactivate' ] );

function desa_init() {
    new DESA_Admin();
    new DESA_Frontend();
    new DESA_Ajax();
}
add_action( 'plugins_loaded', 'desa_init' );
