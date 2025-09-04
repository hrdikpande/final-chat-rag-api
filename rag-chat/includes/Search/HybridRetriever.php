<?php

namespace RAGChat\Search;

use RAGChat\Providers\ProviderFactory;

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

class HybridRetriever {
\tpublic function retrieve_context( string $question ): array {
\t\t$options = get_option( 'rag_chat_options', [] );
\t\t$limit = intval( $options['fulltext_limit'] ?? 200 );
\t\t$answer_top_k = intval( $options['answer_top_k'] ?? 6 );
\t\t$threshold = floatval( $options['similarity_threshold'] ?? 0.25 );

\t\tglobal $wpdb;
\t\t$table = $wpdb->prefix . 'rag_chat_embeddings';

\t\t// FULLTEXT filter
\t\t$like = '%' . $wpdb->esc_like( $question ) . '%';
\t\t$candidates = $wpdb->get_results( $wpdb->prepare(
\t\t\t"SELECT id, post_id, chunk_text, vector, MATCH(chunk_text) AGAINST (%s IN NATURAL LANGUAGE MODE) AS ft_score
\t\t\t FROM {$table}
\t\t\t WHERE chunk_text LIKE %s
\t\t\t ORDER BY ft_score DESC
\t\t\t LIMIT %d",
\t\t\t$question, $like, $limit
\t\t), ARRAY_A );

\t\tif ( empty( $candidates ) ) {
\t\t\treturn [ 'is_relevant' => false, 'chunks' => [], 'citations' => [] ];
\t\t}

\t\t// Embed the question and compute cosine similarity with candidates
\t\t$provider = ProviderFactory::make();
\t\t$q_vec = $provider->embed( $question );
\t\tif ( empty( $q_vec ) ) {
\t\t\treturn [ 'is_relevant' => false, 'chunks' => [], 'citations' => [] ];
\t\t}

\t\t$scored = [];
\t\tforeach ( $candidates as $row ) {
\t\t\t$vec = json_decode( $row['vector'] ?? '[]', true );
\t\t\t$score = $this->cosine_similarity( $q_vec, $vec );
\t\t\t$scored[] = [ 'score' => $score, 'chunk_text' => $row['chunk_text'], 'post_id' => intval( $row['post_id'] ) ];
\t\t}

\t\tusort( $scored, function( $a, $b ){ return $a['score'] < $b['score'] ? 1 : -1; } );
\t\t$top = array_slice( $scored, 0, $answer_top_k );

\t\t$is_relevant = ! empty( $top ) && $top[0]['score'] >= $threshold;

\t\t$citations = [];
\t\tforeach ( $top as $item ) {
\t\t\t$citations[] = [ 'post_id' => $item['post_id'], 'permalink' => get_permalink( $item['post_id'] ) ];
\t\t}

\t\treturn [ 'is_relevant' => $is_relevant, 'chunks' => $top, 'citations' => $citations ];
\t}

\tprivate function cosine_similarity( array $a, array $b ): float {
\t\t$dot = 0.0; $na = 0.0; $nb = 0.0;
\t\t$len = min( count( $a ), count( $b ) );
\t\tfor ( $i = 0; $i < $len; $i++ ) {
\t\t\t$dot += $a[$i] * $b[$i];
\t\t\t$na += $a[$i] * $a[$i];
\t\t\t$nb += $b[$i] * $b[$i];
\t\t}
\t\tif ( $na == 0 || $nb == 0 ) return 0.0;
\t\treturn $dot / ( sqrt( $na ) * sqrt( $nb ) );
\t}
}

