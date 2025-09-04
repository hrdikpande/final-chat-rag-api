<?php

namespace RAGChat\REST;

use WP_REST_Request;
use WP_REST_Response;
use RAGChat\Search\HybridRetriever;
use RAGChat\Providers\ProviderFactory;
use RAGChat\Util\Sanitize;
use RAGChat\Util\RateLimiter;

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

class Controller {
\tpublic function hooks(): void {
\t\tadd_action( 'rest_api_init', [ $this, 'register_routes' ] );
\t}

\tpublic function register_routes(): void {
\t\tregister_rest_route( 'rag-chat/v1', '/query', [
\t\t\t'methods'  => 'POST',
\t\t\t'callback' => [ $this, 'handle_query' ],
\t\t\t'permission_callback' => '__return_true',
\t\t] );
\t}

\tpublic function handle_query( WP_REST_Request $request ): WP_REST_Response {
\t\t$params = $request->get_json_params();
\t\t$question = isset( $params['question'] ) ? Sanitize::text( $params['question'] ) : '';
\t\t$session_id = isset( $params['sessionId'] ) ? Sanitize::key( $params['sessionId'] ) : '';
\t\t$public_nonce = isset( $params['publicNonce'] ) ? sanitize_text_field( $params['publicNonce'] ) : '';

\t\tif ( empty( $question ) ) {
\t\t\treturn new WP_REST_Response( [ 'error' => 'Missing question' ], 400 );
\t\t}

\t\tif ( ! wp_verify_nonce( $public_nonce, 'rag-chat-public' ) ) {
\t\t\treturn new WP_REST_Response( [ 'error' => 'Invalid nonce' ], 403 );
\t\t}

\t\t$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '0.0.0.0';
\t\t$rl = new RateLimiter( $ip . '|' . $session_id, 30, 300 );
\t\tif ( ! $rl->allow() ) {
\t\t\treturn new WP_REST_Response( [ 'error' => 'Rate limit exceeded' ], 429 );
\t\t}

\t\t$t0 = microtime( true );

\t\t$retriever = new HybridRetriever();
\t\t$context = $retriever->retrieve_context( $question );

\t\tif ( empty( $context['is_relevant'] ) ) {
\t\t\t$latency_ms = (int) round( ( microtime( true ) - $t0 ) * 1000 );
\t\t\t$refusal = __( "Sorry, I can only answer questions related to this site's content.", 'rag-chat' );
\t\t\t$this->log_query( $question, $refusal, null, $latency_ms, $session_id );
\t\t\treturn new WP_REST_Response( [
\t\t\t\t'answer' => $refusal,
\t\t\t\t'citations' => [],
\t\t\t] );
\t\t}

\t\t$provider = ProviderFactory::make();
\t\t$answer = $provider->answer_with_context( $question, $context['chunks'] );
\t\t$latency_ms = (int) round( ( microtime( true ) - $t0 ) * 1000 );
\t\t$top_score = $context['chunks'][0]['score'] ?? null;
\t\t$this->log_query( $question, $answer['text'] ?? '', $top_score, $latency_ms, $session_id );

\t\treturn new WP_REST_Response( [
\t\t\t'answer' => $answer['text'] ?? '',
\t\t\t'citations' => $context['citations'] ?? [],
\t\t] );
\t}

\tprivate function log_query( string $question, string $answer, ?float $relevance, int $latency_ms, string $session_id ): void {
\t\t$options = get_option( 'rag_chat_options', [] );
\t\tif ( empty( $options['log_queries'] ) ) return;
\t\tglobal $wpdb;
\t\t$table = $wpdb->prefix . 'rag_chat_logs';
\t\t$user_id = get_current_user_id();
\t\t$provider = $options['provider'] ?? '';
\t\t$model = $options['chat_model'] ?? '';
\t\t$wpdb->insert( $table, [
\t\t\t'user_id' => $user_id ?: null,
\t\t\t'session_id' => $session_id,
\t\t\t'question' => $question,
\t\t\t'answer' => $answer,
\t\t\t'relevance_score' => isset( $relevance ) ? (float) $relevance : null,
\t\t\t'provider' => $provider,
\t\t\t'model' => $model,
\t\t\t'latency_ms' => $latency_ms,
\t\t\t'created_at' => current_time( 'mysql', 1 ),
\t\t] );
\t}
}

