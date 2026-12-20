<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
class AGDSEO_404_Monitor {
    public function __construct() { add_action( 'template_redirect', array( $this, 'capture' ), 99 ); }
    public function capture() {
        if ( ! is_404() || is_admin() || wp_doing_ajax() ) { return; }
        $s = agdseo_get_settings(); if ( empty( $s['enable_404'] ) ) { return; }
        $request_uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/';
        $url = home_url( esc_url_raw( $request_uri ) );
        $ref = isset( $_SERVER['HTTP_REFERER'] ) ? esc_url_raw( wp_unslash( $_SERVER['HTTP_REFERER'] ) ) : '';
        $log = (array) get_option( 'agdseo_404_log', array() );
        $log[] = array( 'url' => esc_url_raw( $url ), 'referrer' => $ref, 'date' => current_time( 'mysql' ) );
        if ( count( $log ) > 200 ) { $log = array_slice( $log, -200 ); }
        update_option( 'agdseo_404_log', $log, false );
    }
}
