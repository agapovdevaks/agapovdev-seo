<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
class AGDSEO_Content_Insights {
    public function __construct() {
        add_filter( 'manage_posts_columns', array( $this, 'column' ) );
        add_action( 'manage_posts_custom_column', array( $this, 'column_value' ), 10, 2 );
        add_filter( 'manage_pages_columns', array( $this, 'column' ) );
        add_action( 'manage_pages_custom_column', array( $this, 'column_value' ), 10, 2 );
    }
    public function column( $columns ) { $columns['agdseo_cornerstone'] = __( 'Cornerstone', 'agapovdev-seo' ); return $columns; }
    public function column_value( $column, $post_id ) { if ( 'agdseo_cornerstone' === $column ) { echo get_post_meta( $post_id, '_agdseo_cornerstone', true ) ? '<span aria-label="Cornerstone">★</span>' : '—'; } }
    public static function inbound_counts() {
        $counts = array();
        $targets = get_posts( array( 'post_type' => array( 'post', 'page' ), 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids', 'no_found_rows' => true ) );
        $sources = get_posts( array( 'post_type' => array( 'post', 'page' ), 'post_status' => 'publish', 'numberposts' => -1, 'no_found_rows' => true ) );
        foreach ( $targets as $target_id ) {
            $url = get_permalink( $target_id );
            if ( ! $url ) { $counts[ $target_id ] = 0; continue; }
            $relative = wp_make_link_relative( $url );
            $count = 0;
            foreach ( $sources as $source ) {
                if ( (int) $source->ID === (int) $target_id ) { continue; }
                $content = (string) $source->post_content;
                if ( false !== strpos( $content, $url ) || ( $relative && false !== strpos( $content, $relative ) ) ) { $count++; }
            }
            $counts[ $target_id ] = $count;
        }
        return $counts;
    }
}
