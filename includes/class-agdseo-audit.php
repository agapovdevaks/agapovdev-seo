<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class AGDSEO_Audit {
    public static function run( $limit = 200 ) {
        $post_types = get_post_types( array( 'public' => true ), 'names' );
        unset( $post_types['attachment'] );
        $posts = get_posts( array(
            'post_type'      => array_values( $post_types ),
            'post_status'    => 'publish',
            'numberposts'    => absint( $limit ),
            'orderby'        => 'modified',
            'order'          => 'DESC',
            'no_found_rows'  => true,
        ) );
        $inbound = AGDSEO_Content_Insights::inbound_counts();
        $rows = array(); $titles = array(); $descriptions = array();
        foreach ( $posts as $post ) {
            $id = (int) $post->ID;
            $seo_title = trim( (string) get_post_meta( $id, '_agdseo_title', true ) );
            $seo_desc = trim( (string) get_post_meta( $id, '_agdseo_description', true ) );
            $robots = (string) get_post_meta( $id, '_agdseo_robots', true );
            $canonical = trim( (string) get_post_meta( $id, '_agdseo_canonical', true ) );
            $issues = array();
            if ( '' === $seo_title ) { $issues[] = __( 'Нет отдельного SEO title', 'agapovdev-seo' ); }
            if ( '' === $seo_desc ) { $issues[] = __( 'Нет meta description', 'agapovdev-seo' ); }
            if ( 0 === strpos( $robots, 'noindex' ) ) { $issues[] = __( 'Закрыто от индексации', 'agapovdev-seo' ); }
            if ( isset( $inbound[ $id ] ) && 0 === (int) $inbound[ $id ] ) { $issues[] = __( 'Нет входящих внутренних ссылок', 'agapovdev-seo' ); }
            if ( $canonical ) {
                $canonical_host = wp_parse_url( $canonical, PHP_URL_HOST );
                $home_host = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
                if ( $canonical_host && $home_host && strtolower( $canonical_host ) !== strtolower( $home_host ) ) {
                    $issues[] = __( 'Canonical ведёт на другой домен', 'agapovdev-seo' );
                }
            }
            $effective_title = $seo_title ? $seo_title : get_the_title( $id );
            if ( $effective_title ) { $titles[ $effective_title ][] = $id; }
            if ( $seo_desc ) { $descriptions[ $seo_desc ][] = $id; }
            $rows[ $id ] = array( 'post' => $post, 'issues' => $issues );
        }
        foreach ( $titles as $ids ) {
            if ( count( $ids ) < 2 ) { continue; }
            foreach ( $ids as $id ) { $rows[ $id ]['issues'][] = __( 'Дублирующийся SEO title', 'agapovdev-seo' ); }
        }
        foreach ( $descriptions as $ids ) {
            if ( count( $ids ) < 2 ) { continue; }
            foreach ( $ids as $id ) { $rows[ $id ]['issues'][] = __( 'Дублирующийся meta description', 'agapovdev-seo' ); }
        }
        $problem_count = 0;
        foreach ( $rows as $row ) { if ( ! empty( $row['issues'] ) ) { $problem_count++; } }
        return array( 'rows' => $rows, 'problem_count' => $problem_count, 'checked' => count( $rows ) );
    }
}
