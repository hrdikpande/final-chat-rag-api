<?php

namespace RAGChat\Util;

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

class RateLimiter {
\tprivate string $key;
\tprivate int $limit;
\tprivate int $windowSeconds;

\tpublic function __construct( string $key, int $limit = 20, int $windowSeconds = 600 ) {
\t\t$this->key = 'rag_chat_rl_' . md5( $key );
\t\t$this->limit = $limit;
\t\t$this->windowSeconds = $windowSeconds;
\t}

\tpublic function allow(): bool {
\t\t$now = time();
\t\t$bucket = get_transient( $this->key );
\t\tif ( ! is_array( $bucket ) ) {
\t\t\t$bucket = [ 'count' => 0, 'reset' => $now + $this->windowSeconds ];
\t\t}
\t\tif ( $now > (int) $bucket['reset'] ) {
\t\t\t$bucket = [ 'count' => 0, 'reset' => $now + $this->windowSeconds ];
\t\t}
\t\t$bucket['count']++;
\t\tset_transient( $this->key, $bucket, $this->windowSeconds );
\t\treturn $bucket['count'] <= $this->limit;
\t}

\tpublic function remaining(): int {
\t\t$bucket = get_transient( $this->key );
\t\tif ( ! is_array( $bucket ) ) return $this->limit;
\t\treturn max( 0, $this->limit - (int) $bucket['count'] );
\t}
}

