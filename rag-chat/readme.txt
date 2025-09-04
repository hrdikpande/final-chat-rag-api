=== RAG Chat ===
Contributors: ragchat
Tags: ai, chatbot, retrieval, semantic search, openai, openrouter
Requires at least: 6.0
Tested up to: 6.6
Stable tag: 1.0.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

RAG Chat adds an AI-powered chatbot to your site that only answers using your site's content through hybrid retrieval (FULLTEXT + semantic similarity). If a question isn't relevant, it politely refuses.

== Description ==

RAG Chat indexes your site's content into semantic chunks and uses a hybrid retrieval approach to answer questions: MySQL FULLTEXT search narrows down candidates, and semantic similarity ranks the results. The assistant is instructed to answer only when relevant; otherwise it will refuse.

== Installation ==

1. Upload the `rag-chat` folder to the `/wp-content/plugins/` directory or install via the admin.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Go to Settings → RAG Chat to configure provider and API keys.

== Changelog ==

= 1.0.0 =
* Initial release.

