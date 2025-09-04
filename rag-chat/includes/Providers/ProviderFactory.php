<?php

namespace RAGChat\Providers;

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

class ProviderFactory {
\tpublic static function make(): ProviderInterface {
\t\t$options = get_option( 'rag_chat_options', [] );
\t\t$provider = $options['provider'] ?? 'openai';
\t\tswitch ( $provider ) {
\t\t\tcase 'openrouter':
\t\t\t\treturn new ProviderOpenRouter( $options );
\t\t\tdefault:
\t\t\t\treturn new ProviderOpenAI( $options );
\t\t}
\t}
}

