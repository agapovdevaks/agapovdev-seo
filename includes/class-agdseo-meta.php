<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class AGDSEO_Meta {
    private $keys = array( 'title', 'description', 'keyphrases', 'canonical', 'robots', 'schema_type', 'cornerstone', 'social_title', 'social_description', 'social_image' );

    public function __construct() {
        add_action( 'add_meta_boxes', array( $this, 'add_box' ) );
        add_action( 'save_post', array( $this, 'save' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
    }

    public function add_box() {
        foreach ( get_post_types( array( 'public' => true ), 'names' ) as $type ) {
            if ( 'attachment' === $type ) { continue; }
            add_meta_box( 'agdseo-meta', __( 'AGAPOVDEV SEO', 'agapovdev-seo' ), array( $this, 'render' ), $type, 'normal', 'high' );
        }
    }

    public function assets( $hook ) {
        if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) { return; }
        wp_enqueue_style( 'agdseo-admin', AGDSEO_URL . 'assets/css/admin.css', array(), AGDSEO_VERSION );
        wp_enqueue_script( 'agdseo-post', AGDSEO_URL . 'assets/js/post.js', array(), AGDSEO_VERSION, true );
    }

    public function render( $post ) {
        wp_nonce_field( 'agdseo_save_meta', 'agdseo_meta_nonce' );
        $v = array();
        foreach ( $this->keys as $key ) { $v[ $key ] = get_post_meta( $post->ID, '_agdseo_' . $key, true ); }
        $schema_types = array( 'WebPage', 'Article', 'BlogPosting', 'NewsArticle', 'AboutPage', 'ContactPage' );
        echo '<div class="agdseo-meta-panel">';
        echo '<div class="agdseo-preview"><strong>' . esc_html__( 'Предпросмотр в поиске', 'agapovdev-seo' ) . '</strong><div class="agdseo-preview-url">' . esc_html( get_permalink( $post ) ) . '</div><div class="agdseo-preview-title" id="agdseo-preview-title">' . esc_html( $v['title'] ? $v['title'] : get_the_title( $post ) ) . '</div><div class="agdseo-preview-desc" id="agdseo-preview-desc">' . esc_html( $v['description'] ) . '</div></div>';
        echo '<div class="agdseo-fields">';
        echo '<label>SEO title<input id="agdseo-title" type="text" name="agdseo_title" value="' . esc_attr( $v['title'] ) . '" maxlength="180"><small><span id="agdseo-title-count">0</span> ' . esc_html__( 'символов', 'agapovdev-seo' ) . '</small></label>';
        echo '<label>Meta description<textarea id="agdseo-description" name="agdseo_description" rows="3" maxlength="320">' . esc_textarea( $v['description'] ) . '</textarea><small><span id="agdseo-description-count">0</span> ' . esc_html__( 'символов', 'agapovdev-seo' ) . '</small></label>';
        echo '<label>' . esc_html__( 'Ключевые фразы', 'agapovdev-seo' ) . '<input id="agdseo-keyphrases" type="text" name="agdseo_keyphrases" value="' . esc_attr( $v['keyphrases'] ) . '" placeholder="wordpress seo, оптимизация сайта"><small>' . esc_html__( 'Можно несколько, через запятую.', 'agapovdev-seo' ) . '</small></label>';
        echo '<label>Canonical URL<input type="url" name="agdseo_canonical" value="' . esc_attr( $v['canonical'] ) . '" placeholder="' . esc_attr( get_permalink( $post ) ) . '"></label>';
        echo '<label>Schema type<select name="agdseo_schema_type">';
        foreach ( $schema_types as $type ) { echo '<option value="' . esc_attr( $type ) . '" ' . selected( $v['schema_type'], $type, false ) . '>' . esc_html( $type ) . '</option>'; }
        echo '</select></label>';
        echo '<label class="agdseo-toggle"><input type="checkbox" name="agdseo_cornerstone" value="1" ' . checked( '1', $v['cornerstone'], false ) . '><span>' . esc_html__( 'Cornerstone content — важный материал сайта', 'agapovdev-seo' ) . '</span></label>';
        echo '<label>Robots<select name="agdseo_robots"><option value="index,follow" ' . selected( $v['robots'], 'index,follow', false ) . '>index, follow</option><option value="noindex,follow" ' . selected( $v['robots'], 'noindex,follow', false ) . '>noindex, follow</option><option value="noindex,nofollow" ' . selected( $v['robots'], 'noindex,nofollow', false ) . '>noindex, nofollow</option></select></label>';
        echo '<h3>' . esc_html__( 'Социальные сети', 'agapovdev-seo' ) . '</h3>';
        echo '<label>' . esc_html__( 'Заголовок для соцсетей', 'agapovdev-seo' ) . '<input type="text" name="agdseo_social_title" value="' . esc_attr( $v['social_title'] ) . '"></label>';
        echo '<label>' . esc_html__( 'Описание для соцсетей', 'agapovdev-seo' ) . '<textarea name="agdseo_social_description" rows="2">' . esc_textarea( $v['social_description'] ) . '</textarea></label>';
        echo '<label>' . esc_html__( 'URL изображения для соцсетей', 'agapovdev-seo' ) . '<input type="url" name="agdseo_social_image" value="' . esc_attr( $v['social_image'] ) . '"></label>';
        echo '</div>';
        echo '<div class="agdseo-analysis"><h3>' . esc_html__( 'Быстрый анализ', 'agapovdev-seo' ) . '</h3><ul id="agdseo-analysis-list"><li>' . esc_html__( 'Добавь ключевую фразу, чтобы запустить анализ.', 'agapovdev-seo' ) . '</li></ul></div>';
        echo '</div>';
    }

    public function save( $post_id ) {
        if ( ! isset( $_POST['agdseo_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['agdseo_meta_nonce'] ) ), 'agdseo_save_meta' ) ) { return; }
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
        if ( wp_is_post_revision( $post_id ) ) { return; }
        if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }

        $allowed_robots = array( 'index,follow', 'noindex,follow', 'noindex,nofollow' );
        $allowed_schema = array( 'WebPage', 'Article', 'BlogPosting', 'NewsArticle', 'AboutPage', 'ContactPage' );
        $values = array(
            'title'              => isset( $_POST['agdseo_title'] ) ? sanitize_text_field( wp_unslash( $_POST['agdseo_title'] ) ) : '',
            'description'        => isset( $_POST['agdseo_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['agdseo_description'] ) ) : '',
            'keyphrases'         => isset( $_POST['agdseo_keyphrases'] ) ? sanitize_text_field( wp_unslash( $_POST['agdseo_keyphrases'] ) ) : '',
            'canonical'          => isset( $_POST['agdseo_canonical'] ) ? esc_url_raw( wp_unslash( $_POST['agdseo_canonical'] ) ) : '',
            'robots'             => isset( $_POST['agdseo_robots'] ) && in_array( wp_unslash( $_POST['agdseo_robots'] ), $allowed_robots, true ) ? wp_unslash( $_POST['agdseo_robots'] ) : '',
            'schema_type'        => isset( $_POST['agdseo_schema_type'] ) && in_array( wp_unslash( $_POST['agdseo_schema_type'] ), $allowed_schema, true ) ? wp_unslash( $_POST['agdseo_schema_type'] ) : '',
            'cornerstone'        => isset( $_POST['agdseo_cornerstone'] ) ? 1 : '',
            'social_title'       => isset( $_POST['agdseo_social_title'] ) ? sanitize_text_field( wp_unslash( $_POST['agdseo_social_title'] ) ) : '',
            'social_description' => isset( $_POST['agdseo_social_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['agdseo_social_description'] ) ) : '',
            'social_image'       => isset( $_POST['agdseo_social_image'] ) ? esc_url_raw( wp_unslash( $_POST['agdseo_social_image'] ) ) : '',
        );
        foreach ( $values as $key => $value ) {
            if ( '' !== $value && null !== $value ) { update_post_meta( $post_id, '_agdseo_' . $key, $value ); }
            else { delete_post_meta( $post_id, '_agdseo_' . $key ); }
        }
    }
}
