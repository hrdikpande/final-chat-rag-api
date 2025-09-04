<?php

namespace RAGChat;

if ( ! defined( 'ABSPATH' ) ) {
\texit;
}

class Autoloader {
\t/**
\t * Register autoloader
\t */
\tpublic static function register(): void {
\t\tspl_autoload_register( [ __CLASS__, 'autoload' ] );
\t}

\t/**
\t * Autoload classes for the RAGChat namespace
\t */
\tpublic static function autoload( string $class_name ): void {
\t\t$prefix = __NAMESPACE__ . '\\';
\t\t$len    = strlen( $prefix );
\t\tif ( strncmp( $prefix, $class_name, $len ) !== 0 ) {
\t\t\treturn;
\t\t}

\t\t$relative_class = substr( $class_name, $len );
\t\t$relative_path  = str_replace( '\\', '/', $relative_class );
\t\t$file          = RAG_CHAT_PATH . 'includes/' . $relative_path . '.php';

\t\tif ( file_exists( $file ) ) {
\t\t\trequire_once $file;
\t\t}
\t}
}

