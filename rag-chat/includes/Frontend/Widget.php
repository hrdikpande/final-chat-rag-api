<?php

namespace RAGChat\Frontend;

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

class Widget {
\tpublic function hooks(): void {
\t\tadd_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ] );
\t\tadd_action( 'wp_footer', [ $this, 'render_widget' ] );
\t\tadd_shortcode( 'rag_chat', [ $this, 'shortcode' ] );
\t}

\tpublic function enqueue_assets(): void {
\t\twp_register_style( 'rag-chat', RAG_CHAT_URL . 'assets/css/widget.css', [], RAG_CHAT_VERSION );
\t\twp_register_script( 'rag-chat', RAG_CHAT_URL . 'assets/js/widget.js', [], RAG_CHAT_VERSION, true );
\t\twp_localize_script( 'rag-chat', 'RAG_CHAT', [
\t\t\t'endpoint' => rest_url( 'rag-chat/v1/query' ),
\t\t\t'nonce' => wp_create_nonce( 'wp_rest' ),
\t\t\t'publicNonce' => wp_create_nonce( 'rag-chat-public' ),
\t\t\t'options' => get_option( 'rag_chat_options', [] ),
\t\t] );
\t\twp_enqueue_style( 'rag-chat' );
\t\twp_enqueue_script( 'rag-chat' );
\t}

\tpublic function render_widget(): void {
\t\t$options = get_option( 'rag_chat_options', [] );
\t\tif ( empty( $options['auto_inject_widget'] ) ) {
\t\t\treturn;
\t\t}
\t\techo $this->get_widget_markup();
\t}

\tpublic function shortcode( $atts = [], $content = '', $tag = '' ): string {
\t\treturn $this->get_widget_markup();
\t}

\tprivate function get_widget_markup(): string {
\t\t$options = get_option( 'rag_chat_options', [] );
\t\t$title = $options['widget_title'] ?? 'Ask our site';
\t\t$position = $options['widget_position'] ?? 'bottom-right';
\t\treturn '<div class="rag-chat-widget ' . esc_attr( $position ) . '">' .
\t\t\t'<button class="rag-chat-toggle" aria-label="Open chat">' . esc_html( $title ) . '</button>' .
\t\t\t'<div class="rag-chat-window" hidden>' .
\t\t\t\t'<div class="rag-chat-messages" role="log"></div>' .
\t\t\t\t'<form class="rag-chat-form" autocomplete="off">' .
\t\t\t\t\t'<input type="text" name="question" placeholder="' . esc_attr( $options['widget_placeholder'] ?? 'Ask a question about our site...' ) . '" required />' .
\t\t\t\t\t'<button type="submit">Send</button>' .
\t\t\t\t'</form>' .
\t\t\t'</div>' .
\t\t'</div>';
\t}
}

