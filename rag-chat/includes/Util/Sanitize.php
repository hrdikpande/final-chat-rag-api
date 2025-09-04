<?php

namespace RAGChat\Util;

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

class Sanitize {
\tpublic static function text( string $value ): string {
\t\treturn sanitize_text_field( wp_strip_all_tags( $value ) );
\t}

\tpublic static function key( string $value ): string {
\t\treturn preg_replace( '/[^a-zA-Z0-9_-]/', '', $value );
\t}
}

