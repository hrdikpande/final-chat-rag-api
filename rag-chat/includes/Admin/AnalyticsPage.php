<?php

namespace RAGChat\Admin;

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

class AnalyticsPage {
\tpublic function hooks(): void {
\t\tadd_action( 'admin_menu', [ $this, 'admin_menu' ] );
\t\tadd_action( 'admin_post_rag_chat_export_logs', [ $this, 'export_csv' ] );
\t}

\tpublic function admin_menu(): void {
\t\tadd_submenu_page(
\t\t\t'options-general.php',
\t\t\t__( 'RAG Chat Analytics', 'rag-chat' ),
\t\t\t__( 'RAG Chat Analytics', 'rag-chat' ),
\t\t\t'manage_options',
\t\t\t'rag-chat-analytics',
\t\t\t[ $this, 'render_page' ]
\t\t);
\t}

\tpublic function render_page(): void {
\t\tif ( ! current_user_can( 'manage_options' ) ) return;
\t\tglobal $wpdb;
\t\t$table = $wpdb->prefix . 'rag_chat_logs';
\t\t$rows = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY created_at DESC LIMIT 100", ARRAY_A );
\t\t$export_url = wp_nonce_url( admin_url( 'admin-post.php?action=rag_chat_export_logs' ), 'rag_chat_export_logs' );
\t\t?>
\t\t<div class="wrap">
\t\t\t<h1><?php echo esc_html__( 'RAG Chat Analytics', 'rag-chat' ); ?></h1>
\t\t\t<p><a href="<?php echo esc_url( $export_url ); ?>" class="button button-primary"><?php echo esc_html__( 'Export CSV', 'rag-chat' ); ?></a></p>
\t\t\t<table class="widefat fixed striped">
\t\t\t\t<thead><tr>
\t\t\t\t\t<th><?php esc_html_e( 'Time', 'rag-chat' ); ?></th>
\t\t\t\t\t<th><?php esc_html_e( 'User', 'rag-chat' ); ?></th>
\t\t\t\t\t<th><?php esc_html_e( 'Question', 'rag-chat' ); ?></th>
\t\t\t\t\t<th><?php esc_html_e( 'Answer (truncated)', 'rag-chat' ); ?></th>
\t\t\t\t\t<th><?php esc_html_e( 'Relevance', 'rag-chat' ); ?></th>
\t\t\t\t\t<th><?php esc_html_e( 'Latency (ms)', 'rag-chat' ); ?></th>
\t\t\t\t</tr></thead>
\t\t\t\t<tbody>
\t\t\t\t<?php foreach ( (array) $rows as $r ): ?>
\t\t\t\t<tr>
\t\t\t\t\t<td><?php echo esc_html( $r['created_at'] ?? '' ); ?></td>
\t\t\t\t\t<td><?php echo esc_html( $r['user_id'] ?: '-' ); ?></td>
\t\t\t\t\t<td><?php echo esc_html( $this->safe_truncate( $r['question'] ?? '', 120 ) ); ?></td>
\t\t\t\t\t<td><?php echo esc_html( $this->safe_truncate( wp_strip_all_tags( $r['answer'] ?? '' ), 120 ) ); ?></td>
\t\t\t\t\t<td><?php echo isset( $r['relevance_score'] ) ? esc_html( number_format_i18n( (float) $r['relevance_score'], 3 ) ) : '-'; ?></td>
\t\t\t\t\t<td><?php echo esc_html( (string) ( $r['latency_ms'] ?? '' ) ); ?></td>
\t\t\t\t</tr>
\t\t\t\t<?php endforeach; ?>
\t\t\t\t</tbody>
\t\t\t</table>
\t\t</div>
\t\t<?php
\t}

\tpublic function export_csv(): void {
\t\tif ( ! current_user_can( 'manage_options' ) ) wp_die( 'Forbidden', 403 );
\t\tcheck_admin_referer( 'rag_chat_export_logs' );
\t\tglobal $wpdb;
\t\t$table = $wpdb->prefix . 'rag_chat_logs';
\t\t$rows = $wpdb->get_results( "SELECT created_at,user_id,session_id,question,REPLACE(REPLACE(answer, '\n', ' '), '\r', ' ') as answer,relevance_score,provider,model,latency_ms FROM {$table} ORDER BY created_at DESC", ARRAY_N );
\t\theader( 'Content-Type: text/csv; charset=utf-8' );
\t\theader( 'Content-Disposition: attachment; filename=rag_chat_logs.csv' );
\t\t$fh = fopen( 'php://output', 'w' );
\t\tfputcsv( $fh, [ 'created_at','user_id','session_id','question','answer','relevance_score','provider','model','latency_ms' ] );
\t\tforeach ( (array) $rows as $row ) { fputcsv( $fh, $row ); }
\t\tfclose( $fh );
\t\texit;
\t}

private function safe_truncate( string $text, int $limit ): string {
	$ellipsis = '…';
	if ( function_exists( 'mb_strimwidth' ) ) {
		return mb_strimwidth( $text, 0, $limit, $ellipsis );
	}
	if ( strlen( $text ) <= $limit ) return $text;
	return substr( $text, 0, max( 0, $limit - strlen( $ellipsis ) ) ) . $ellipsis;
}
}

