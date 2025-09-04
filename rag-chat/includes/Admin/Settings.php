<?php

namespace RAGChat\Admin;

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

class Settings {
\tprivate string $option_name = 'rag_chat_options';

\tpublic function hooks(): void {
\t\tadd_action( 'admin_menu', [ $this, 'admin_menu' ] );
\t\tadd_action( 'admin_init', [ $this, 'register_settings' ] );
\t}

\tpublic function admin_menu(): void {
\t\tadd_options_page(
\t\t\t__( 'RAG Chat', 'rag-chat' ),
\t\t\t__( 'RAG Chat', 'rag-chat' ),
\t\t\t'manage_options',
\t\t\t'rag-chat',
\t\t\t[ $this, 'render_settings_page' ]
\t\t);
\t}

\tpublic function register_settings(): void {
\t\tregister_setting( 'rag_chat', $this->option_name, [ $this, 'sanitize' ] );

\t\tadd_settings_section( 'rag_chat_general', __( 'General', 'rag-chat' ), '__return_false', 'rag_chat' );
\t\tadd_settings_section( 'rag_chat_retrieval', __( 'Retrieval', 'rag-chat' ), '__return_false', 'rag_chat' );
\t\tadd_settings_section( 'rag_chat_appearance', __( 'Appearance', 'rag-chat' ), '__return_false', 'rag_chat' );
\t\tadd_settings_section( 'rag_chat_analytics', __( 'Analytics', 'rag-chat' ), '__return_false', 'rag_chat' );

\t\t// General
\t\tadd_settings_field( 'provider', __( 'Provider', 'rag-chat' ), [ $this, 'field_provider' ], 'rag_chat', 'rag_chat_general' );
\t\tadd_settings_field( 'openai_api_key', __( 'OpenAI API Key', 'rag-chat' ), [ $this, 'field_openai_api_key' ], 'rag_chat', 'rag_chat_general' );
\t\tadd_settings_field( 'openrouter_api_key', __( 'OpenRouter API Key', 'rag-chat' ), [ $this, 'field_openrouter_api_key' ], 'rag_chat', 'rag_chat_general' );
\t\tadd_settings_field( 'embeddings_model', __( 'Embeddings Model', 'rag-chat' ), [ $this, 'field_embeddings_model' ], 'rag_chat', 'rag_chat_general' );
\t\tadd_settings_field( 'chat_model', __( 'Chat Model', 'rag-chat' ), [ $this, 'field_chat_model' ], 'rag_chat', 'rag_chat_general' );

\t\t// Retrieval
\t\tadd_settings_field( 'similarity_threshold', __( 'Similarity Threshold', 'rag-chat' ), [ $this, 'field_similarity_threshold' ], 'rag_chat', 'rag_chat_retrieval' );
\t\tadd_settings_field( 'fulltext_limit', __( 'FULLTEXT Candidate Limit', 'rag-chat' ), [ $this, 'field_fulltext_limit' ], 'rag_chat', 'rag_chat_retrieval' );
\t\tadd_settings_field( 'rerank_top_k', __( 'Re-rank Top K', 'rag-chat' ), [ $this, 'field_rerank_top_k' ], 'rag_chat', 'rag_chat_retrieval' );
\t\tadd_settings_field( 'answer_top_k', __( 'Answer Top K', 'rag-chat' ), [ $this, 'field_answer_top_k' ], 'rag_chat', 'rag_chat_retrieval' );
\t\tadd_settings_field( 'max_tokens', __( 'Max Tokens', 'rag-chat' ), [ $this, 'field_max_tokens' ], 'rag_chat', 'rag_chat_retrieval' );

\t\t// Appearance
\t\tadd_settings_field( 'widget_theme', __( 'Widget Theme', 'rag-chat' ), [ $this, 'field_widget_theme' ], 'rag_chat', 'rag_chat_appearance' );
\t\tadd_settings_field( 'widget_position', __( 'Widget Position', 'rag-chat' ), [ $this, 'field_widget_position' ], 'rag_chat', 'rag_chat_appearance' );
\t\tadd_settings_field( 'widget_title', __( 'Widget Title', 'rag-chat' ), [ $this, 'field_widget_title' ], 'rag_chat', 'rag_chat_appearance' );
\t\tadd_settings_field( 'widget_placeholder', __( 'Widget Placeholder', 'rag-chat' ), [ $this, 'field_widget_placeholder' ], 'rag_chat', 'rag_chat_appearance' );
\t\tadd_settings_field( 'auto_inject_widget', __( 'Auto Inject Widget', 'rag-chat' ), [ $this, 'field_auto_inject_widget' ], 'rag_chat', 'rag_chat_appearance' );

\t\t// Analytics
\t\tadd_settings_field( 'log_queries', __( 'Enable Logging', 'rag-chat' ), [ $this, 'field_log_queries' ], 'rag_chat', 'rag_chat_analytics' );
\t}

\tpublic function sanitize( $input ) {
\t\t$output = get_option( $this->option_name, [] );

\t\t$fields = [
\t\t\t'provider', 'openai_api_key', 'openrouter_api_key', 'embeddings_model', 'chat_model',
\t\t\t'similarity_threshold', 'fulltext_limit', 'rerank_top_k', 'answer_top_k', 'max_tokens',
\t\t\t'widget_theme', 'widget_position', 'widget_title', 'widget_placeholder', 'auto_inject_widget',
\t\t\t'log_queries',
\t\t];

\t\tforeach ( $fields as $key ) {
\t\t\tif ( isset( $input[ $key ] ) ) {
\t\t\t\t$value = $input[ $key ];
\t\t\t\tswitch ( $key ) {
\t\t\t\t\tcase 'similarity_threshold':
\t\t\t\t\t\t$output[ $key ] = min( 1, max( 0, floatval( $value ) ) );
\t\t\t\t\t\tbreak;
\t\t\t\t\tcase 'fulltext_limit':
\t\t\t\t\tcase 'rerank_top_k':
\t\t\t\t\tcase 'answer_top_k':
\t\t\t\t\tcase 'max_tokens':
\t\t\t\t\t\t$output[ $key ] = max( 1, intval( $value ) );
\t\t\t\t\t\tbreak;
\t\t\t\t\tcase 'auto_inject_widget':
\t\t\t\t\tcase 'log_queries':
\t\t\t\t\t\t$output[ $key ] = (bool) $value;
\t\t\t\t\t\tbreak;
\t\t\t\t\tdefault:
\t\t\t\t\t\t$output[ $key ] = sanitize_text_field( $value );
\t\t\t\t}
\t\t\t}
\t\t}

\t\treturn $output;
\t}

\tpublic function render_settings_page(): void {
\t\t?>
\t\t<div class="wrap">
\t\t\t<h1><?php echo esc_html__( 'RAG Chat Settings', 'rag-chat' ); ?></h1>
\t\t\t<form method="post" action="options.php">
\t\t\t\t<?php settings_fields( 'rag_chat' ); ?>
\t\t\t\t<?php do_settings_sections( 'rag_chat' ); ?>
\t\t\t\t<?php submit_button(); ?>
\t\t\t</form>
\t\t</div>
\t\t<?php
\t}

\tprivate function get_options(): array {
\t\treturn get_option( $this->option_name, [] );
\t}

\tprivate function e_input( string $name, string $type = 'text', $value = '', array $attrs = [] ): void {
\t\t$attr_html = '';
\t\tforeach ( $attrs as $k => $v ) {
\t\t\t$attr_html .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
\t\t}
\t\techo '<input type="' . esc_attr( $type ) . '" name="' . esc_attr( $this->option_name . '[' . $name . ']' ) . '" value="' . esc_attr( $value ) . '"' . $attr_html . ' />';
\t}

\t// Field callbacks
\tpublic function field_provider(): void {
\t\t$options = $this->get_options();
\t\t$current = $options['provider'] ?? 'openai';
\t\t?>
\t\t<select name="<?php echo esc_attr( $this->option_name . '[provider]' ); ?>">
\t\t\t<option value="openai" <?php selected( $current, 'openai' ); ?>>OpenAI</option>
\t\t\t<option value="openrouter" <?php selected( $current, 'openrouter' ); ?>>OpenRouter</option>
\t\t</select>
\t\t<?php
\t}

\tpublic function field_openai_api_key(): void {
\t\t$options = $this->get_options();
\t\t$this->e_input( 'openai_api_key', 'password', $options['openai_api_key'] ?? '', [ 'placeholder' => 'sk-...' ] );
\t}

\tpublic function field_openrouter_api_key(): void {
\t\t$options = $this->get_options();
\t\t$this->e_input( 'openrouter_api_key', 'password', $options['openrouter_api_key'] ?? '', [ 'placeholder' => 'or-...' ] );
\t}

\tpublic function field_embeddings_model(): void {
\t\t$options = $this->get_options();
\t\t$this->e_input( 'embeddings_model', 'text', $options['embeddings_model'] ?? 'text-embedding-3-small' );
\t}

\tpublic function field_chat_model(): void {
\t\t$options = $this->get_options();
\t\t$this->e_input( 'chat_model', 'text', $options['chat_model'] ?? 'gpt-4o-mini' );
\t}

\tpublic function field_similarity_threshold(): void {
\t\t$options = $this->get_options();
\t\t$this->e_input( 'similarity_threshold', 'number', $options['similarity_threshold'] ?? 0.25, [ 'min' => '0', 'max' => '1', 'step' => '0.01' ] );
\t}

\tpublic function field_fulltext_limit(): void {
\t\t$options = $this->get_options();
\t\t$this->e_input( 'fulltext_limit', 'number', $options['fulltext_limit'] ?? 200, [ 'min' => '1' ] );
\t}

\tpublic function field_rerank_top_k(): void {
\t\t$options = $this->get_options();
\t\t$this->e_input( 'rerank_top_k', 'number', $options['rerank_top_k'] ?? 12, [ 'min' => '1' ] );
\t}

\tpublic function field_answer_top_k(): void {
\t\t$options = $this->get_options();
\t\t$this->e_input( 'answer_top_k', 'number', $options['answer_top_k'] ?? 6, [ 'min' => '1' ] );
\t}

\tpublic function field_max_tokens(): void {
\t\t$options = $this->get_options();
\t\t$this->e_input( 'max_tokens', 'number', $options['max_tokens'] ?? 600, [ 'min' => '1' ] );
\t}

\tpublic function field_widget_theme(): void {
\t\t$options = $this->get_options();
\t\t$current = $options['widget_theme'] ?? 'auto';
\t\t?>
\t\t<select name="<?php echo esc_attr( $this->option_name . '[widget_theme]' ); ?>">
\t\t\t<option value="auto" <?php selected( $current, 'auto' ); ?>>Auto</option>
\t\t\t<option value="light" <?php selected( $current, 'light' ); ?>>Light</option>
\t\t\t<option value="dark" <?php selected( $current, 'dark' ); ?>>Dark</option>
\t\t</select>
\t\t<?php
\t}

\tpublic function field_widget_position(): void {
\t\t$options = $this->get_options();
\t\t$current = $options['widget_position'] ?? 'bottom-right';
\t\t?>
\t\t<select name="<?php echo esc_attr( $this->option_name . '[widget_position]' ); ?>">
\t\t\t<option value="bottom-right" <?php selected( $current, 'bottom-right' ); ?>>Bottom Right</option>
\t\t\t<option value="bottom-left" <?php selected( $current, 'bottom-left' ); ?>>Bottom Left</option>
\t\t</select>
\t\t<?php
\t}

\tpublic function field_widget_title(): void {
\t\t$options = $this->get_options();
\t\t$this->e_input( 'widget_title', 'text', $options['widget_title'] ?? 'Ask our site' );
\t}

\tpublic function field_widget_placeholder(): void {
\t\t$options = $this->get_options();
\t\t$this->e_input( 'widget_placeholder', 'text', $options['widget_placeholder'] ?? 'Ask a question about our site...' );
\t}

\tpublic function field_auto_inject_widget(): void {
\t\t$options = $this->get_options();
\t\t$checked = ! empty( $options['auto_inject_widget'] );
\t\t?>
\t\t<label>
\t\t\t<input type="checkbox" name="<?php echo esc_attr( $this->option_name . '[auto_inject_widget]' ); ?>" value="1" <?php checked( $checked ); ?> />
\t\t\t<?php echo esc_html__( 'Automatically add chat widget to the site', 'rag-chat' ); ?>
\t\t</label>
\t\t<?php
\t}

\tpublic function field_log_queries(): void {
\t\t$options = $this->get_options();
\t\t$checked = ! empty( $options['log_queries'] );
\t\t?>
\t\t<label>
\t\t\t<input type="checkbox" name="<?php echo esc_attr( $this->option_name . '[log_queries]' ); ?>" value="1" <?php checked( $checked ); ?> />
\t\t\t<?php echo esc_html__( 'Store query logs and performance metrics', 'rag-chat' ); ?>
\t\t</label>
\t\t<?php
\t}
}

