<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class AGDSEO_Admin {
    public function __construct() {
        add_action( 'admin_menu', array( $this, 'menu' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
    }

    public function menu() {
        add_menu_page( __( 'AGAPOVDEV SEO', 'agapovdev-seo' ), __( 'AGAPOVDEV SEO', 'agapovdev-seo' ), 'manage_options', 'agapovdev-seo', array( $this, 'page' ), 'dashicons-chart-area', 58 );
    }

    public function register_settings() {
        register_setting( 'agdseo_settings_group', 'agdseo_settings', array( 'sanitize_callback' => array( $this, 'sanitize_settings' ), 'default' => agdseo_defaults() ) );
    }

    public function sanitize_settings( $input ) {
        $input = is_array( $input ) ? $input : array();
        $out = agdseo_defaults();
        $out['separator'] = isset( $input['separator'] ) ? sanitize_text_field( $input['separator'] ) : '|';
        $out['site_name'] = isset( $input['site_name'] ) ? sanitize_text_field( $input['site_name'] ) : get_bloginfo( 'name' );
        $out['default_description'] = isset( $input['default_description'] ) ? sanitize_textarea_field( $input['default_description'] ) : '';
        $out['home_title'] = isset( $input['home_title'] ) ? sanitize_text_field( $input['home_title'] ) : '';
        $out['home_description'] = isset( $input['home_description'] ) ? sanitize_textarea_field( $input['home_description'] ) : '';
        $out['entity_type'] = isset( $input['entity_type'] ) && in_array( $input['entity_type'], array( 'Organization', 'Person' ), true ) ? $input['entity_type'] : 'Organization';
        $out['organization_name'] = isset( $input['organization_name'] ) ? sanitize_text_field( $input['organization_name'] ) : '';
        $out['organization_logo'] = isset( $input['organization_logo'] ) ? esc_url_raw( $input['organization_logo'] ) : '';
        $out['default_social_image'] = isset( $input['default_social_image'] ) ? esc_url_raw( $input['default_social_image'] ) : '';
        foreach ( array( 'enable_social', 'enable_schema', 'enable_redirects', 'enable_404', 'enable_internal_links', 'enable_orphaned', 'enable_breadcrumbs' ) as $key ) {
            $out[ $key ] = empty( $input[ $key ] ) ? 0 : 1;
        }
        $out['twitter_site'] = isset( $input['twitter_site'] ) ? sanitize_text_field( $input['twitter_site'] ) : '';
        $out['facebook_page'] = isset( $input['facebook_page'] ) ? esc_url_raw( $input['facebook_page'] ) : '';
        return $out;
    }

    public function assets( $hook ) {
        if ( 'toplevel_page_agapovdev-seo' !== $hook ) { return; }
        wp_enqueue_style( 'agdseo-admin', AGDSEO_URL . 'assets/css/admin.css', array(), AGDSEO_VERSION );
        wp_enqueue_script( 'agdseo-admin', AGDSEO_URL . 'assets/js/admin.js', array(), AGDSEO_VERSION, true );
    }

    public function page() {
        if ( ! current_user_can( 'manage_options' ) ) { return; }
        $tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'dashboard';
        $tabs = array(
            'dashboard' => __( 'Обзор', 'agapovdev-seo' ),
            'settings' => __( 'Настройки', 'agapovdev-seo' ),
            'redirects' => __( 'Редиректы', 'agapovdev-seo' ),
            '404' => __( '404 монитор', 'agapovdev-seo' ),
            'links' => __( 'Внутренние ссылки', 'agapovdev-seo' ),
            'audit' => __( 'SEO-аудит', 'agapovdev-seo' ),
            'bulk' => __( 'Массовый редактор', 'agapovdev-seo' ),
            'tools' => __( 'Инструменты', 'agapovdev-seo' ),
        );
        echo '<div class="wrap agdseo-wrap">';
        echo '<div class="agdseo-hero"><div><h1>AGAPOVDEV SEO</h1><p>' . esc_html__( 'SEO без лишнего шума. Всё нужное — в одном месте.', 'agapovdev-seo' ) . '</p></div><span class="agdseo-version">v' . esc_html( AGDSEO_VERSION ) . '</span></div>';
        echo '<nav class="nav-tab-wrapper">';
        foreach ( $tabs as $key => $label ) {
            $url = admin_url( 'admin.php?page=agapovdev-seo&tab=' . $key );
            echo '<a class="nav-tab ' . esc_attr( $tab === $key ? 'nav-tab-active' : '' ) . '" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
        }
        echo '</nav>';
        switch ( $tab ) {
            case 'settings': $this->settings_tab(); break;
            case 'redirects': $this->redirects_tab(); break;
            case '404': $this->monitor_tab(); break;
            case 'links': $this->links_tab(); break;
            case 'audit': $this->audit_tab(); break;
            case 'bulk': $this->bulk_tab(); break;
            case 'tools': $this->tools_tab(); break;
            default: $this->dashboard_tab();
        }
        echo '</div>';
    }

    private function dashboard_tab() {
        $s = agdseo_get_settings();
        $cards = array(
            array( 'SEO-поля', 'Title, description, keyphrases, canonical и robots.', true ),
            array( 'Социальные сети', 'Open Graph и Twitter/X metadata с отдельным изображением.', (bool) $s['enable_social'] ),
            array( 'Schema', 'WebSite, Organization/Person и Schema для контента.', (bool) $s['enable_schema'] ),
            array( 'Редиректы', '301, 302, 307, 308, 410 и regex.', (bool) $s['enable_redirects'] ),
            array( '404 монитор', 'Журнал последних не найденных URL.', (bool) $s['enable_404'] ),
            array( 'XML Sitemap', 'Совместимость со встроенной картой сайта WordPress.', true ),
            array( 'Internal Links', 'Входящие ссылки и orphaned content.', (bool) $s['enable_internal_links'] ),
            array( 'Breadcrumbs', 'Шорткод [agdseo_breadcrumbs] и Schema BreadcrumbList.', (bool) $s['enable_breadcrumbs'] ),
            array( 'Cornerstone', 'Отметка ключевых материалов сайта.', true ),
            array( 'Bulk Editor', 'Массовое редактирование SEO title и description.', true ),
            array( 'SEO Safety Audit', 'Локальный аудит дублей, noindex, canonical и внутренних ссылок.', true ),
        );
        echo '<div class="agdseo-grid">';
        foreach ( $cards as $card ) {
            echo '<div class="agdseo-card"><div class="agdseo-status ' . esc_attr( $card[2] ? 'on' : 'off' ) . '">' . esc_html( $card[2] ? 'Активно' : 'Выключено' ) . '</div><h2>' . esc_html( $card[0] ) . '</h2><p>' . esc_html( $card[1] ) . '</p></div>';
        }
        echo '</div><div class="agdseo-card agdseo-wide"><h2>' . esc_html__( 'Версия 1.1.0', 'agapovdev-seo' ) . '</h2><p>' . esc_html__( 'Независимый SEO-плагин AGAPOVDEV: без платных блокировок, внешней телеметрии и лицензионных проверок.', 'agapovdev-seo' ) . '</p></div>';
    }

    private function settings_tab() {
        $s = agdseo_get_settings();
        echo '<form method="post" action="options.php" class="agdseo-card agdseo-form">';
        settings_fields( 'agdseo_settings_group' );
        echo '<h2>' . esc_html__( 'Основные настройки', 'agapovdev-seo' ) . '</h2>';
        $this->text( 'site_name', 'Название сайта', $s['site_name'] );
        $this->text( 'separator', 'Разделитель title', $s['separator'] );
        echo '<label>Описание сайта<textarea name="agdseo_settings[default_description]" rows="3">' . esc_textarea( $s['default_description'] ) . '</textarea></label>';
        echo '<h3>' . esc_html__( 'Главная страница', 'agapovdev-seo' ) . '</h3>';
        $this->text( 'home_title', 'SEO title главной', $s['home_title'] );
        echo '<label>Meta description главной<textarea name="agdseo_settings[home_description]" rows="3">' . esc_textarea( $s['home_description'] ) . '</textarea></label>';
        echo '<h3>Schema</h3><label>Тип владельца сайта<select name="agdseo_settings[entity_type]"><option value="Organization" ' . selected( $s['entity_type'], 'Organization', false ) . '>Organization</option><option value="Person" ' . selected( $s['entity_type'], 'Person', false ) . '>Person</option></select></label>';
        $this->text( 'organization_name', 'Название организации / имя', $s['organization_name'] );
        $this->url_field( 'organization_logo', 'URL логотипа', $s['organization_logo'] );
        $this->url_field( 'default_social_image', 'Изображение соцсетей по умолчанию', $s['default_social_image'] );
        $this->toggle( 'enable_social', 'Open Graph и Twitter/X', $s['enable_social'] );
        $this->toggle( 'enable_schema', 'Schema JSON-LD', $s['enable_schema'] );
        $this->toggle( 'enable_redirects', 'Редиректы', $s['enable_redirects'] );
        $this->toggle( 'enable_404', '404 монитор', $s['enable_404'] );
        $this->toggle( 'enable_internal_links', 'Анализ внутренних ссылок', $s['enable_internal_links'] );
        $this->toggle( 'enable_orphaned', 'Поиск orphaned content', $s['enable_orphaned'] );
        $this->toggle( 'enable_breadcrumbs', 'Хлебные крошки', $s['enable_breadcrumbs'] );
        $this->text( 'twitter_site', 'Twitter/X @username', $s['twitter_site'] );
        $this->url_field( 'facebook_page', 'Facebook Page URL', $s['facebook_page'] );
        submit_button( __( 'Сохранить настройки', 'agapovdev-seo' ) );
        echo '</form>';
    }

    private function redirects_tab() {
        if ( isset( $_POST['agdseo_redirect_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['agdseo_redirect_nonce'] ) ), 'agdseo_save_redirects' ) && current_user_can( 'manage_options' ) ) {
            $submitted = isset( $_POST['redirects'] ) ? (array) wp_unslash( $_POST['redirects'] ) : array();
            update_option( 'agdseo_redirects', $this->sanitize_redirects( $submitted ), false );
            echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Редиректы сохранены.', 'agapovdev-seo' ) . '</p></div>';
        }
        $rows = (array) get_option( 'agdseo_redirects', array() );
        if ( empty( $rows ) ) { $rows[] = array( 'source' => '', 'target' => '', 'type' => 301, 'regex' => 0 ); }
        echo '<form method="post" class="agdseo-card"><h2>' . esc_html__( 'Менеджер редиректов', 'agapovdev-seo' ) . '</h2>';
        wp_nonce_field( 'agdseo_save_redirects', 'agdseo_redirect_nonce' );
        echo '<table class="widefat striped" id="agdseo-redirect-table"><thead><tr><th>Source</th><th>Target</th><th>Type</th><th>Regex</th></tr></thead><tbody>';
        foreach ( $rows as $i => $row ) { $this->redirect_row( $row, (string) $i ); }
        echo '</tbody></table><p><button type="button" class="button" id="agdseo-add-redirect">' . esc_html__( 'Добавить строку', 'agapovdev-seo' ) . '</button></p>';
        submit_button( __( 'Сохранить редиректы', 'agapovdev-seo' ) ); echo '</form>';
    }

    private function redirect_row( $row, $index ) {
        $base = 'redirects[' . $index . ']';
        echo '<tr><td><input type="text" name="' . esc_attr( $base . '[source]' ) . '" value="' . esc_attr( isset( $row['source'] ) ? $row['source'] : '' ) . '" placeholder="/old-page"></td><td><input type="url" name="' . esc_attr( $base . '[target]' ) . '" value="' . esc_attr( isset( $row['target'] ) ? $row['target'] : '' ) . '" placeholder="https://example.com/new-page"></td><td><select name="' . esc_attr( $base . '[type]' ) . '">';
        foreach ( array( 301, 302, 307, 308, 410 ) as $code ) { echo '<option value="' . esc_attr( $code ) . '" ' . selected( isset( $row['type'] ) ? (int) $row['type'] : 301, $code, false ) . '>' . esc_html( $code ) . '</option>'; }
        echo '</select></td><td><label><input type="checkbox" name="' . esc_attr( $base . '[regex]' ) . '" value="1" ' . checked( ! empty( $row['regex'] ), true, false ) . '> Regex</label></td></tr>';
    }

    private function monitor_tab() {
        if ( isset( $_POST['agdseo_clear_404'] ) && check_admin_referer( 'agdseo_clear_404_action', 'agdseo_clear_404_nonce' ) && current_user_can( 'manage_options' ) ) {
            update_option( 'agdseo_404_log', array(), false );
            echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Журнал 404 очищен.', 'agapovdev-seo' ) . '</p></div>';
        }
        $log = array_reverse( (array) get_option( 'agdseo_404_log', array() ) );
        echo '<div class="agdseo-card"><h2>404 monitor</h2><form method="post">'; wp_nonce_field( 'agdseo_clear_404_action', 'agdseo_clear_404_nonce' ); echo '<p><button class="button" name="agdseo_clear_404" value="1">' . esc_html__( 'Очистить журнал', 'agapovdev-seo' ) . '</button></p></form>';
        echo '<table class="widefat striped"><thead><tr><th>URL</th><th>Referrer</th><th>' . esc_html__( 'Дата', 'agapovdev-seo' ) . '</th></tr></thead><tbody>';
        if ( ! $log ) { echo '<tr><td colspan="3">' . esc_html__( 'Записей пока нет.', 'agapovdev-seo' ) . '</td></tr>'; }
        foreach ( array_slice( $log, 0, 200 ) as $item ) { echo '<tr><td><code>' . esc_html( isset( $item['url'] ) ? $item['url'] : '' ) . '</code></td><td>' . esc_html( isset( $item['referrer'] ) ? $item['referrer'] : '' ) . '</td><td>' . esc_html( isset( $item['date'] ) ? $item['date'] : '' ) . '</td></tr>'; }
        echo '</tbody></table></div>';
    }

    private function links_tab() {
        $settings = agdseo_get_settings();
        echo '<div class="agdseo-card"><h2>' . esc_html__( 'Внутренние ссылки', 'agapovdev-seo' ) . '</h2>';
        if ( empty( $settings['enable_internal_links'] ) ) { echo '<p>' . esc_html__( 'Модуль выключен в настройках.', 'agapovdev-seo' ) . '</p></div>'; return; }
        $counts = AGDSEO_Content_Insights::inbound_counts();
        $posts = get_posts( array( 'post_type' => array( 'post', 'page' ), 'post_status' => 'publish', 'numberposts' => 100, 'orderby' => 'modified', 'order' => 'DESC' ) );
        echo '<table class="widefat striped"><thead><tr><th>' . esc_html__( 'Материал', 'agapovdev-seo' ) . '</th><th>' . esc_html__( 'Тип', 'agapovdev-seo' ) . '</th><th>' . esc_html__( 'Входящие ссылки', 'agapovdev-seo' ) . '</th><th>Cornerstone</th></tr></thead><tbody>';
        foreach ( $posts as $post ) {
            $count = isset( $counts[ $post->ID ] ) ? (int) $counts[ $post->ID ] : 0;
            $corner = (bool) get_post_meta( $post->ID, '_agdseo_cornerstone', true );
            echo '<tr><td><a href="' . esc_url( get_edit_post_link( $post->ID ) ) . '">' . esc_html( get_the_title( $post ) ) . '</a></td><td>' . esc_html( get_post_type( $post ) ) . '</td><td><strong>' . esc_html( $count ) . '</strong>' . ( 0 === $count && ! empty( $settings['enable_orphaned'] ) ? ' <span class="agdseo-orphan">Orphaned</span>' : '' ) . '</td><td>' . esc_html( $corner ? '★' : '—' ) . '</td></tr>';
        }
        echo '</tbody></table></div>';
    }

    private function bulk_tab() {
        if ( isset( $_POST['agdseo_bulk_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['agdseo_bulk_nonce'] ) ), 'agdseo_bulk_save' ) && current_user_can( 'edit_posts' ) ) {
            $titles = isset( $_POST['seo_title'] ) ? (array) wp_unslash( $_POST['seo_title'] ) : array();
            $descs = isset( $_POST['seo_desc'] ) ? (array) wp_unslash( $_POST['seo_desc'] ) : array();
            foreach ( $titles as $post_id => $value ) {
                $post_id = absint( $post_id ); if ( ! $post_id || ! current_user_can( 'edit_post', $post_id ) ) { continue; }
                $value = sanitize_text_field( $value );
                if ( $value ) { update_post_meta( $post_id, '_agdseo_title', $value ); } else { delete_post_meta( $post_id, '_agdseo_title' ); }
                $desc = isset( $descs[ $post_id ] ) ? sanitize_textarea_field( $descs[ $post_id ] ) : '';
                if ( $desc ) { update_post_meta( $post_id, '_agdseo_description', $desc ); } else { delete_post_meta( $post_id, '_agdseo_description' ); }
            }
            echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'SEO-данные сохранены.', 'agapovdev-seo' ) . '</p></div>';
        }
        $posts = get_posts( array( 'post_type' => array( 'post', 'page' ), 'post_status' => array( 'publish', 'draft' ), 'numberposts' => 50, 'orderby' => 'modified', 'order' => 'DESC' ) );
        echo '<form method="post" class="agdseo-card"><h2>' . esc_html__( 'Массовый SEO-редактор', 'agapovdev-seo' ) . '</h2><p>' . esc_html__( 'Показаны последние 50 изменённых записей и страниц.', 'agapovdev-seo' ) . '</p>';
        wp_nonce_field( 'agdseo_bulk_save', 'agdseo_bulk_nonce' );
        echo '<table class="widefat striped"><thead><tr><th>' . esc_html__( 'Материал', 'agapovdev-seo' ) . '</th><th>SEO title</th><th>Meta description</th></tr></thead><tbody>';
        foreach ( $posts as $post ) { echo '<tr><td><strong>' . esc_html( get_the_title( $post ) ) . '</strong><br><small>' . esc_html( get_post_type( $post ) ) . '</small></td><td><input type="text" name="seo_title[' . esc_attr( $post->ID ) . ']" value="' . esc_attr( get_post_meta( $post->ID, '_agdseo_title', true ) ) . '"></td><td><textarea rows="2" name="seo_desc[' . esc_attr( $post->ID ) . ']">' . esc_textarea( get_post_meta( $post->ID, '_agdseo_description', true ) ) . '</textarea></td></tr>'; }
        echo '</tbody></table>'; submit_button( __( 'Сохранить SEO-данные', 'agapovdev-seo' ) ); echo '</form>';
    }

    private function audit_tab() {
        $audit = AGDSEO_Audit::run( 200 );
        echo '<div class="agdseo-card"><h2>' . esc_html__( 'SEO Safety Audit', 'agapovdev-seo' ) . '</h2>';
        // translators: 1: Number of content items checked, 2: Number of content items with SEO issues.
        echo '<p>' . esc_html( sprintf( __( 'Проверено материалов: %1$d. С замечаниями: %2$d.', 'agapovdev-seo' ), (int) $audit['checked'], (int) $audit['problem_count'] ) ) . '</p>';
        if ( get_option( 'blog_public' ) === '0' ) {
            echo '<div class="notice notice-warning inline"><p>' . esc_html__( 'WordPress сейчас просит поисковые системы не индексировать сайт (Настройки → Чтение). Для локальной разработки это нормально.', 'agapovdev-seo' ) . '</p></div>';
        }
        echo '<table class="widefat striped"><thead><tr><th>' . esc_html__( 'Материал', 'agapovdev-seo' ) . '</th><th>' . esc_html__( 'SEO-риски', 'agapovdev-seo' ) . '</th></tr></thead><tbody>';
        foreach ( $audit['rows'] as $row ) {
            if ( empty( $row['issues'] ) ) { continue; }
            $post = $row['post'];
            echo '<tr><td><a href="' . esc_url( get_edit_post_link( $post->ID ) ) . '">' . esc_html( get_the_title( $post ) ) . '</a><br><small>' . esc_html( get_post_type( $post ) ) . '</small></td><td>' . esc_html( implode( ' · ', array_unique( $row['issues'] ) ) ) . '</td></tr>';
        }
        if ( 0 === (int) $audit['problem_count'] ) { echo '<tr><td colspan="2">' . esc_html__( 'Критичных SEO-рисков в проверенной выборке не найдено.', 'agapovdev-seo' ) . '</td></tr>'; }
        echo '</tbody></table></div>';
    }

    private function sanitize_redirects( $rows ) {
        $clean = array();
        foreach ( (array) $rows as $row ) {
            if ( ! is_array( $row ) ) { continue; }
            $source = isset( $row['source'] ) ? sanitize_text_field( $row['source'] ) : '';
            if ( '' === trim( $source ) ) { continue; }
            $source = '/' . ltrim( $source, '/' );
            $type = isset( $row['type'] ) && in_array( (int) $row['type'], array( 301, 302, 307, 308, 410 ), true ) ? (int) $row['type'] : 301;
            $clean[] = array(
                'source' => $source,
                'target' => isset( $row['target'] ) ? esc_url_raw( $row['target'] ) : '',
                'type'   => $type,
                'regex'  => empty( $row['regex'] ) ? 0 : 1,
            );
        }
        return array_slice( $clean, 0, 500 );
    }

    private function tools_tab() {
        $message = '';
        if ( isset( $_POST['agdseo_tools_action'] ) && check_admin_referer( 'agdseo_tools', 'agdseo_tools_nonce' ) && current_user_can( 'manage_options' ) ) {
            $action = sanitize_key( wp_unslash( $_POST['agdseo_tools_action'] ) );
            if ( 'import' === $action && isset( $_POST['agdseo_import_json'] ) ) {
                $data = json_decode( wp_unslash( $_POST['agdseo_import_json'] ), true );
                if ( is_array( $data ) && isset( $data['settings'] ) && is_array( $data['settings'] ) ) {
                    update_option( 'agdseo_settings', $this->sanitize_settings( $data['settings'] ), false );
                    if ( isset( $data['redirects'] ) && is_array( $data['redirects'] ) ) { update_option( 'agdseo_redirects', $this->sanitize_redirects( $data['redirects'] ), false ); }
                    $message = __( 'Импорт выполнен.', 'agapovdev-seo' );
                } else { $message = __( 'Некорректный JSON.', 'agapovdev-seo' ); }
            }
        }
        $export = wp_json_encode( array( 'version' => AGDSEO_VERSION, 'settings' => agdseo_get_settings(), 'redirects' => get_option( 'agdseo_redirects', array() ) ), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
        echo '<div class="agdseo-card"><h2>' . esc_html__( 'Экспорт / импорт', 'agapovdev-seo' ) . '</h2>';
        if ( $message ) { echo '<div class="notice notice-info inline"><p>' . esc_html( $message ) . '</p></div>'; }
        echo '<h3>' . esc_html__( 'Экспорт', 'agapovdev-seo' ) . '</h3><textarea rows="12" readonly>' . esc_textarea( $export ) . '</textarea>';
        echo '<h3>' . esc_html__( 'Импорт', 'agapovdev-seo' ) . '</h3><form method="post">'; wp_nonce_field( 'agdseo_tools', 'agdseo_tools_nonce' ); echo '<textarea name="agdseo_import_json" rows="12" placeholder="{...}"></textarea><input type="hidden" name="agdseo_tools_action" value="import">'; submit_button( __( 'Импортировать', 'agapovdev-seo' ) ); echo '</form>';
        echo '<hr><h3>' . esc_html__( 'Хлебные крошки', 'agapovdev-seo' ) . '</h3><p><code>[agdseo_breadcrumbs]</code></p></div>';
    }

    private function text( $key, $label, $value ) { echo '<label>' . esc_html( $label ) . '<input type="text" name="agdseo_settings[' . esc_attr( $key ) . ']" value="' . esc_attr( $value ) . '"></label>'; }
    private function url_field( $key, $label, $value ) { echo '<label>' . esc_html( $label ) . '<input type="url" name="agdseo_settings[' . esc_attr( $key ) . ']" value="' . esc_attr( $value ) . '"></label>'; }
    private function toggle( $key, $label, $value ) { echo '<label class="agdseo-toggle"><input type="checkbox" name="agdseo_settings[' . esc_attr( $key ) . ']" value="1" ' . checked( 1, $value, false ) . '><span>' . esc_html( $label ) . '</span></label>'; }
}
