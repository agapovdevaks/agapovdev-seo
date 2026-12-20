<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class AGDSEO_Frontend {
    public function __construct() {
        add_filter( 'pre_get_document_title', array( $this, 'title' ) );
        add_action( 'wp_head', array( $this, 'head' ), 2 );
        add_filter( 'wp_robots', array( $this, 'robots' ), 20 );
        remove_action( 'wp_head', 'rel_canonical' );
        add_shortcode( 'agdseo_breadcrumbs', array( $this, 'breadcrumbs_shortcode' ) );
    }

    private function current_id() { return is_singular() ? get_queried_object_id() : 0; }

    private function singular_data( $id ) {
        $s = agdseo_get_settings();
        $title = get_post_meta( $id, '_agdseo_title', true );
        if ( ! $title ) { $title = get_the_title( $id ); }
        $desc = get_post_meta( $id, '_agdseo_description', true );
        if ( ! $desc ) { $desc = wp_trim_words( wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content', $id ) ) ), 28, '' ); }
        if ( ! $desc ) { $desc = $s['default_description']; }
        $canonical = get_post_meta( $id, '_agdseo_canonical', true );
        if ( ! $canonical ) { $canonical = get_permalink( $id ); }
        $robots = get_post_meta( $id, '_agdseo_robots', true );
        if ( ! $robots ) { $robots = 'index,follow'; }
        return array( $title, $desc, $canonical, $robots );
    }

    public function title( $title ) {
        $s = agdseo_get_settings();
        if ( is_front_page() && $s['home_title'] ) { return wp_strip_all_tags( $s['home_title'] ); }
        $id = $this->current_id();
        if ( ! $id ) { return $title; }
        $custom = get_post_meta( $id, '_agdseo_title', true );
        return $custom ? wp_strip_all_tags( $custom ) : $title;
    }

    public function robots( $robots ) {
        $id = $this->current_id();
        if ( ! $id ) { return $robots; }
        $value = (string) get_post_meta( $id, '_agdseo_robots', true );
        if ( ! $value ) { return $robots; }
        unset( $robots['index'], $robots['noindex'], $robots['follow'], $robots['nofollow'] );
        foreach ( array_map( 'trim', explode( ',', $value ) ) as $directive ) {
            if ( in_array( $directive, array( 'index', 'noindex', 'follow', 'nofollow' ), true ) ) { $robots[ $directive ] = true; }
        }
        return $robots;
    }

    public function head() {
        $s = agdseo_get_settings();
        $id = $this->current_id();
        $is_home = is_front_page();
        if ( ! $id && ! $is_home ) { return; }

        if ( $id ) {
            list( $title, $desc, $canonical, $robots ) = $this->singular_data( $id );
        } else {
            $title = $s['home_title'] ? $s['home_title'] : get_bloginfo( 'name' );
            $desc = $s['home_description'] ? $s['home_description'] : $s['default_description'];
            $canonical = home_url( '/' );
            $robots = 'index,follow';
        }

        echo "\n<!-- AGAPOVDEV SEO -->\n";
        if ( $desc ) { echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n"; }
        echo '<link rel="canonical" href="' . esc_url( $canonical ) . '">' . "\n";

        if ( ! empty( $s['enable_social'] ) ) {
            $social_title = $id ? get_post_meta( $id, '_agdseo_social_title', true ) : '';
            $social_desc = $id ? get_post_meta( $id, '_agdseo_social_description', true ) : '';
            $social_image = $id ? get_post_meta( $id, '_agdseo_social_image', true ) : '';
            if ( ! $social_title ) { $social_title = $title; }
            if ( ! $social_desc ) { $social_desc = $desc; }
            if ( ! $social_image && $id && has_post_thumbnail( $id ) ) { $social_image = get_the_post_thumbnail_url( $id, 'full' ); }
            if ( ! $social_image ) { $social_image = $s['default_social_image']; }
            echo '<meta property="og:type" content="' . esc_attr( $id && 'post' === get_post_type( $id ) ? 'article' : 'website' ) . '">' . "\n";
            echo '<meta property="og:title" content="' . esc_attr( $social_title ) . '">' . "\n";
            if ( $social_desc ) { echo '<meta property="og:description" content="' . esc_attr( $social_desc ) . '">' . "\n"; }
            echo '<meta property="og:url" content="' . esc_url( $canonical ) . '">' . "\n";
            echo '<meta property="og:site_name" content="' . esc_attr( $s['site_name'] ) . '">' . "\n";
            if ( $social_image ) { echo '<meta property="og:image" content="' . esc_url( $social_image ) . '">' . "\n"; }
            echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
            echo '<meta name="twitter:title" content="' . esc_attr( $social_title ) . '">' . "\n";
            if ( $social_desc ) { echo '<meta name="twitter:description" content="' . esc_attr( $social_desc ) . '">' . "\n"; }
            if ( $social_image ) { echo '<meta name="twitter:image" content="' . esc_url( $social_image ) . '">' . "\n"; }
            if ( $s['twitter_site'] ) { echo '<meta name="twitter:site" content="' . esc_attr( $s['twitter_site'] ) . '">' . "\n"; }
        }

        if ( ! empty( $s['enable_schema'] ) ) {
            $graph = array();
            $entity_id = home_url( '/#identity' );
            $entity = array( '@type' => $s['entity_type'], '@id' => $entity_id, 'name' => $s['organization_name'] ? $s['organization_name'] : $s['site_name'], 'url' => home_url( '/' ) );
            if ( $s['organization_logo'] ) { $entity['logo'] = array( '@type' => 'ImageObject', 'url' => $s['organization_logo'] ); }
            if ( $s['facebook_page'] ) { $entity['sameAs'] = array( $s['facebook_page'] ); }
            $graph[] = $entity;
            $graph[] = array( '@type' => 'WebSite', '@id' => home_url( '/#website' ), 'url' => home_url( '/' ), 'name' => $s['site_name'], 'publisher' => array( '@id' => $entity_id ) );
            if ( $id ) {
                $schema_type = get_post_meta( $id, '_agdseo_schema_type', true );
                if ( ! $schema_type ) { $schema_type = 'post' === get_post_type( $id ) ? 'Article' : 'WebPage'; }
                $page = array( '@type' => $schema_type, '@id' => trailingslashit( $canonical ) . '#primary', 'url' => $canonical, 'name' => $title, 'description' => $desc, 'isPartOf' => array( '@id' => home_url( '/#website' ) ) );
                if ( in_array( $schema_type, array( 'Article', 'BlogPosting', 'NewsArticle' ), true ) ) {
                    $page['headline'] = $title;
                    $page['datePublished'] = get_the_date( DATE_W3C, $id );
                    $page['dateModified'] = get_the_modified_date( DATE_W3C, $id );
                    $page['author'] = array( '@type' => 'Person', 'name' => get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $id ) ) );
                    $page['publisher'] = array( '@id' => $entity_id );
                }
                $graph[] = $page;
                if ( ! empty( $s['enable_breadcrumbs'] ) ) {
                    $graph[] = $this->breadcrumb_schema( $id, $canonical );
                }
            }
            $schema = array( '@context' => 'https://schema.org', '@graph' => array_values( array_filter( $graph ) ) );
            echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
        }
        echo "<!-- /AGAPOVDEV SEO -->\n";
    }

    private function breadcrumb_items( $id ) {
        $items = array( array( 'name' => __( 'Главная', 'agapovdev-seo' ), 'url' => home_url( '/' ) ) );
        $ancestors = array_reverse( get_post_ancestors( $id ) );
        foreach ( $ancestors as $ancestor_id ) { $items[] = array( 'name' => get_the_title( $ancestor_id ), 'url' => get_permalink( $ancestor_id ) ); }
        $items[] = array( 'name' => get_the_title( $id ), 'url' => get_permalink( $id ) );
        return $items;
    }

    private function breadcrumb_schema( $id, $canonical ) {
        $list = array(); $pos = 1;
        foreach ( $this->breadcrumb_items( $id ) as $item ) { $list[] = array( '@type' => 'ListItem', 'position' => $pos++, 'name' => $item['name'], 'item' => $item['url'] ); }
        return array( '@type' => 'BreadcrumbList', '@id' => trailingslashit( $canonical ) . '#breadcrumb', 'itemListElement' => $list );
    }

    public function breadcrumbs_shortcode() {
        $s = agdseo_get_settings();
        if ( empty( $s['enable_breadcrumbs'] ) || ! is_singular() ) { return ''; }
        $items = $this->breadcrumb_items( get_queried_object_id() );
        $out = '<nav class="agdseo-breadcrumbs" aria-label="' . esc_attr__( 'Хлебные крошки', 'agapovdev-seo' ) . '">';
        $last = count( $items ) - 1;
        foreach ( $items as $i => $item ) {
            if ( $i > 0 ) { $out .= '<span class="agdseo-breadcrumb-sep" aria-hidden="true"> / </span>'; }
            if ( $i === $last ) { $out .= '<span aria-current="page">' . esc_html( $item['name'] ) . '</span>'; }
            else { $out .= '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['name'] ) . '</a>'; }
        }
        return $out . '</nav>';
    }
}
