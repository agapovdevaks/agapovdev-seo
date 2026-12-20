<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
class AGDSEO_Redirects {
    public function __construct() { add_action( 'template_redirect', array( $this, 'maybe_redirect' ), 1 ); }
    public function maybe_redirect() {
        if ( is_admin() || wp_doing_ajax() ) { return; }
        $s = agdseo_get_settings(); if ( empty( $s['enable_redirects'] ) ) { return; }
        $request_uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/';
        $path = wp_parse_url( $request_uri, PHP_URL_PATH );
        $path = '/' . ltrim( (string) $path, '/' );
        foreach ( (array) get_option( 'agdseo_redirects', array() ) as $row ) {
            if ( empty( $row['source'] ) || empty( $row['type'] ) ) { continue; }
            $match = false; $pattern = '';
            if ( ! empty( $row['regex'] ) ) {
                $pattern = '~' . str_replace( '~', '\\~', (string) $row['source'] ) . '~';
                $result = @preg_match( $pattern, $path );
                $match = 1 === $result;
            } else { $match = untrailingslashit( $path ) === untrailingslashit( (string) $row['source'] ); }
            if ( ! $match ) { continue; }
            $type = (int) $row['type'];
            if ( 410 === $type ) { status_header( 410 ); nocache_headers(); exit; }
            if ( empty( $row['target'] ) ) { continue; }
            $target = (string) $row['target'];
            if ( ! empty( $row['regex'] ) && $pattern ) { $target = @preg_replace( $pattern, $target, $path ); }
            if ( ! $target ) { continue; }
            $current = home_url( $path );
            if ( untrailingslashit( $current ) === untrailingslashit( $target ) ) { continue; }
            wp_redirect( esc_url_raw( $target ), in_array( $type, array( 301, 302, 307, 308 ), true ) ? $type : 301, 'AGAPOVDEV SEO' );
            exit;
        }
    }
}
