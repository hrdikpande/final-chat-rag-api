<?php

namespace RAGChat\Providers;

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

interface ProviderInterface {
\tpublic function embed( string $text ): array;
\tpublic function answer_with_context( string $question, array $chunks ): array;
}

