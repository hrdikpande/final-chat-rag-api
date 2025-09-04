<?php

namespace RAGChat\Providers;

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

class ProviderOpenRouter implements ProviderInterface {
\tprivate string $api_key;
\tprivate string $embeddings_model;
\tprivate string $chat_model;

\tpublic function __construct( array $options ) {
\t\t$this->api_key = (string) ( $options['openrouter_api_key'] ?? '' );
\t\t$this->embeddings_model = (string) ( $options['embeddings_model'] ?? 'text-embedding-3-small' );
\t\t$this->chat_model = (string) ( $options['chat_model'] ?? 'openai/gpt-4o-mini' );
\t}

\tpublic function embed( string $text ): array {
\t\tif ( empty( $this->api_key ) ) return [];
\t\t$body = wp_json_encode( [ 'model' => $this->embeddings_model, 'input' => $text ] );
\t\t$response = wp_remote_post( 'https://openrouter.ai/api/v1/embeddings', [
\t\t\t'headers' => [ 'Authorization' => 'Bearer ' . $this->api_key, 'Content-Type' => 'application/json' ],
\t\t\t'body' => $body,
\t\t\t'timeout' => 30,
\t\t] );
\t\tif ( is_wp_error( $response ) ) return [];
\t\t$data = json_decode( wp_remote_retrieve_body( $response ), true );
\t\treturn $data['data'][0]['embedding'] ?? [];
\t}

\tpublic function answer_with_context( string $question, array $chunks ): array {
\t\tif ( empty( $this->api_key ) ) {
\t\t\treturn [ 'text' => __( 'API key not configured.', 'rag-chat' ) ];
\t\t}
\t\t$system = "You are a helpful assistant that only answers using the provided context chunks from this WordPress site. If the context is not relevant, politely refuse to answer.";
\t\t$context = '';
\t\tforeach ( $chunks as $chunk ) {
\t\t\t$context .= "- " . ( $chunk['chunk_text'] ?? '' ) . "\n";
\t\t}
\t\t$messages = [
\t\t\t[ 'role' => 'system', 'content' => $system ],
\t\t\t[ 'role' => 'user', 'content' => "Question: {$question}\nContext:\n{$context}" ],
\t\t];
\t\t$body = wp_json_encode( [ 'model' => $this->chat_model, 'messages' => $messages, 'temperature' => 0.1 ] );
\t\t$response = wp_remote_post( 'https://openrouter.ai/api/v1/chat/completions', [
\t\t\t'headers' => [ 'Authorization' => 'Bearer ' . $this->api_key, 'Content-Type' => 'application/json' ],
\t\t\t'body' => $body,
\t\t\t'timeout' => 30,
\t\t] );
\t\tif ( is_wp_error( $response ) ) return [ 'text' => __( 'Request failed.', 'rag-chat' ) ];
\t\t$data = json_decode( wp_remote_retrieve_body( $response ), true );
\t\t$text = $data['choices'][0]['message']['content'] ?? '';
\t\treturn [ 'text' => $text ];
\t}
}

