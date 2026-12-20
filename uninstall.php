<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) { exit; }
delete_option( 'agdseo_settings' );
delete_option( 'agdseo_redirects' );
delete_option( 'agdseo_404_log' );
foreach ( array( 'title', 'description', 'keyphrases', 'canonical', 'robots', 'schema_type', 'cornerstone', 'social_title', 'social_description', 'social_image' ) as $key ) {
    delete_post_meta_by_key( '_agdseo_' . $key );
}
