<?php
/**
 * Plugin Name: RAG Chat
 * Description: AI-powered chatbot that answers using your site's content only via hybrid retrieval (FULLTEXT + semantic similarity).
 * Version: 1.0.0
 * Author: RAG Chat Team
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: rag-chat
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

// Define plugin constants.
if ( ! defined( 'RAG_CHAT_VERSION' ) ) {
\tdefine( 'RAG_CHAT_VERSION', '1.0.0' );
}
if ( ! defined( 'RAG_CHAT_FILE' ) ) {
\tdefine( 'RAG_CHAT_FILE', __FILE__ );
}
if ( ! defined( 'RAG_CHAT_PATH' ) ) {
\tdefine( 'RAG_CHAT_PATH', plugin_dir_path( __FILE__ ) );
}
if ( ! defined( 'RAG_CHAT_URL' ) ) {
\tdefine( 'RAG_CHAT_URL', plugin_dir_url( __FILE__ ) );
}
if ( ! defined( 'RAG_CHAT_BASENAME' ) ) {
\tdefine( 'RAG_CHAT_BASENAME', plugin_basename( __FILE__ ) );
}

// Simple PSR-4 autoloader for the plugin's classes.
require_once RAG_CHAT_PATH . 'includes/Autoloader.php';
\RAGChat\Autoloader::register();

// Activation/Deactivation hooks.
register_activation_hook( __FILE__, function () {
\t// Ensure installer runs to create tables and options.
\t( new \RAGChat\DB\Installer() )->activate();
} );

register_deactivation_hook( __FILE__, function () {
\t( new \RAGChat\DB\Installer() )->deactivate();
} );

// Bootstrap the plugin.
add_action( 'plugins_loaded', function () {
\t( new \RAGChat\Plugin() )->init();
} );

