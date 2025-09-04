<?php

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
\texit;
}

global $wpdb;

$options_key = 'rag_chat_options';
delete_option( $options_key );
delete_site_option( $options_key );

$embeddings_table = $wpdb->prefix . 'rag_chat_embeddings';
$logs_table       = $wpdb->prefix . 'rag_chat_logs';

$wpdb->query( "DROP TABLE IF EXISTS {$embeddings_table}" );
$wpdb->query( "DROP TABLE IF EXISTS {$logs_table}" );

