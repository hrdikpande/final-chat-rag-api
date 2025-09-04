<?php

namespace RAGChat\DB;

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

class Installer {
\tpublic function activate(): void {
\t\t$this->create_tables();
\t\t$this->add_default_options();
\t}

\tpublic function deactivate(): void {
\t\t// Placeholder for potential scheduled event cleanup.
\t}

\tprivate function create_tables(): void {
\t\tglobal $wpdb;

\t\trequire_once ABSPATH . 'wp-admin/includes/upgrade.php';

\t\t$charset_collate = $wpdb->get_charset_collate();

\t\t$embeddings_table = $wpdb->prefix . 'rag_chat_embeddings';
\t\t$logs_table       = $wpdb->prefix . 'rag_chat_logs';

\t\t$sql_embeddings = "CREATE TABLE {$embeddings_table} (
\t\t\tid BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
\t\t\tpost_id BIGINT UNSIGNED NOT NULL,
\t\t\tpost_type VARCHAR(32) NOT NULL,
\t\t\tlang VARCHAR(12) DEFAULT '',
\t\t\tchunk_index INT UNSIGNED NOT NULL,
\t\t\tchunk_text MEDIUMTEXT NOT NULL,
\t\t\tvector LONGBLOB NOT NULL,
\t\t\tcreated_at DATETIME NOT NULL,
\t\t\tupdated_at DATETIME NOT NULL,
\t\t\tPRIMARY KEY  (id),
\t\t\tKEY post_id (post_id),
\t\t\tFULLTEXT KEY ft_chunk_text (chunk_text)
\t\t) {$charset_collate};";

\t\t$sql_logs = "CREATE TABLE {$logs_table} (
\t\t\tid BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
\t\t\tuser_id BIGINT UNSIGNED DEFAULT NULL,
\t\t\tsession_id VARCHAR(64) DEFAULT NULL,
\t\t\tquestion TEXT NOT NULL,
\t\t\tanswer LONGTEXT,
\t\t\trelevance_score DECIMAL(6,5) DEFAULT NULL,
\t\t\tprovider VARCHAR(64) DEFAULT NULL,
\t\t\tmodel VARCHAR(128) DEFAULT NULL,
\t\t\tlatency_ms INT UNSIGNED DEFAULT NULL,
\t\t\tcreated_at DATETIME NOT NULL,
\t\t\tPRIMARY KEY (id),
\t\t\tKEY created_at (created_at)
\t\t) {$charset_collate};";

\t\tdbDelta( $sql_embeddings );
\t\tdbDelta( $sql_logs );
\t}

\tprivate function add_default_options(): void {
\t\t$defaults = [
\t\t\t'provider' => 'openai',
\t\t\t'openai_api_key' => '',
\t\t\t'openrouter_api_key' => '',
\t\t\t'embeddings_model' => 'text-embedding-3-small',
\t\t\t'chat_model' => 'gpt-4o-mini',
\t\t\t'similarity_threshold' => 0.25,
\t\t\t'fulltext_limit' => 200,
\t\t\t'rerank_top_k' => 12,
\t\t\t'answer_top_k' => 6,
\t\t\t'max_tokens' => 600,
\t\t\t'widget_theme' => 'auto',
\t\t\t'widget_position' => 'bottom-right',
\t\t\t'widget_title' => 'Ask our site',
\t\t\t'widget_placeholder' => 'Ask a question about our site...',
\t\t\t'allow_shortcodes' => true,
\t\t\t'auto_inject_widget' => true,
\t\t\t'log_queries' => true,
\t\t];

\t\tadd_option( 'rag_chat_options', $defaults );
\t}
}

