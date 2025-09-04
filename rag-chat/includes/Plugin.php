<?php

namespace RAGChat;

use RAGChat\Admin\Settings;
use RAGChat\Admin\AnalyticsPage;
use RAGChat\REST\Controller as RestController;
use RAGChat\Frontend\Widget as FrontendWidget;
use RAGChat\Indexer\Indexer;

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

class Plugin {
\tpublic function init(): void {
\t\tload_plugin_textdomain( 'rag-chat', false, dirname( RAG_CHAT_BASENAME ) . '/languages' );

\t\t// Initialize components.
\t\t( new Settings() )->hooks();
\t\t( new AnalyticsPage() )->hooks();
\t\t( new RestController() )->hooks();
\t\t( new FrontendWidget() )->hooks();
\t\t( new Indexer() )->hooks();
\t}
}

