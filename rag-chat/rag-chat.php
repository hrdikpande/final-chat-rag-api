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
	exit;
}

// Minimum requirements check to prevent fatals on activation
if ( version_compare( PHP_VERSION, '7.4', '<' ) ) {
	add_action( 'admin_notices', function() {
		echo '<div class="notice notice-error"><p>RAG Chat requires PHP 7.4 or higher. Current PHP version: ' . esc_html( PHP_VERSION ) . '.</p></div>';
	} );
	// Deactivate if trying to activate
	if ( function_exists( 'deactivate_plugins' ) && isset( $_GET['action'], $_GET['plugin'] ) && $_GET['action'] === 'activate' && strpos( (string) $_GET['plugin'], 'rag-chat.php' ) !== false ) {
		deactivate_plugins( plugin_basename( __FILE__ ) );
	}
	return;
}

// Define plugin constants.
if ( ! defined( 'RAG_CHAT_VERSION' ) ) {
	define( 'RAG_CHAT_VERSION', '1.0.0' );
}
if ( ! defined( 'RAG_CHAT_FILE' ) ) {
	define( 'RAG_CHAT_FILE', __FILE__ );
}
if ( ! defined( 'RAG_CHAT_PATH' ) ) {
	define( 'RAG_CHAT_PATH', plugin_dir_path( __FILE__ ) );
}
if ( ! defined( 'RAG_CHAT_URL' ) ) {
	define( 'RAG_CHAT_URL', plugin_dir_url( __FILE__ ) );
}
if ( ! defined( 'RAG_CHAT_BASENAME' ) ) {
	define( 'RAG_CHAT_BASENAME', plugin_basename( __FILE__ ) );
}

// Simple PSR-4 autoloader for the plugin's classes.
require_once RAG_CHAT_PATH . 'includes/Autoloader.php';
\RAGChat\Autoloader::register();

// Activation/Deactivation hooks.
register_activation_hook( __FILE__, function () {
	// Ensure installer runs to create tables and options.
	( new \RAGChat\DB\Installer() )->activate();
} );

register_deactivation_hook( __FILE__, function () {
	( new \RAGChat\DB\Installer() )->deactivate();
} );

// Bootstrap the plugin.
add_action( 'plugins_loaded', function () {
	( new \RAGChat\Plugin() )->init();
} );

