<?php

namespace RAGChat\Indexer;

use RAGChat\Providers\ProviderFactory;

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

class Indexer {
\tpublic function hooks(): void {
\t\tadd_action( 'save_post', [ $this, 'index_post' ], 20, 2 );
\t}

\tpublic function index_post( int $post_id, \WP_Post $post ): void {
\t\tif ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) return;
\t\tif ( $post->post_status !== 'publish' ) return;

\t\t$content = wp_strip_all_tags( $post->post_title . "\n\n" . $post->post_content );
\t\t$chunks = $this->chunk_text( $content );
\t\t$provider = ProviderFactory::make();
\t\tglobal $wpdb;
\t\t$table = $wpdb->prefix . 'rag_chat_embeddings';

\t\t// Remove old chunks
\t\t$wpdb->delete( $table, [ 'post_id' => $post_id ] );

\t\t$now = current_time( 'mysql', 1 );

\t\tforeach ( $chunks as $i => $chunk_text ) {
\t\t\t$embedding = $provider->embed( $chunk_text );
\t\t\tif ( empty( $embedding ) ) continue;
\t\t\t$wpdb->insert( $table, [
\t\t\t\t'post_id' => $post_id,
\t\t\t\t'post_type' => $post->post_type,
\t\t\t\t'lang' => '',
\t\t\t\t'chunk_index' => $i,
\t\t\t\t'chunk_text' => $chunk_text,
\t\t\t\t'vector' => wp_json_encode( $embedding ),
\t\t\t\t'created_at' => $now,
\t\t\t\t'updated_at' => $now,
\t\t\t] );
\t\t}
\t}

\tprivate function chunk_text( string $text ): array {
\t\t$text = preg_replace( '/\s+/', ' ', $text );
\t\t$max = 800; // chars per chunk
\t\t$chunks = [];
\t\twhile ( strlen( $text ) > 0 ) {
\t\t\t$part = substr( $text, 0, $max );
\t\t\t$cut = strrpos( $part, '. ' );
\t\t\tif ( $cut === false || $cut < $max * 0.6 ) $cut = $max;
\t\t\t$chunks[] = trim( substr( $text, 0, $cut ) );
\t\t\t$text = trim( substr( $text, $cut ) );
\t\t}
\t\treturn array_values( array_filter( $chunks ) );
\t}
}

