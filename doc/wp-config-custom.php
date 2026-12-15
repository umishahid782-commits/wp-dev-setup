<?php
/**
 * Custom wp-config.php settings used in this project.
 * Copy these into your own wp-config.php. Never commit the real file.
 */

// Custom database (created in LocalWP "Advanced options" or phpMyAdmin).
define( 'DB_NAME',     'aima_wp_dev' );
define( 'DB_USER',     'aima_dev' );
define( 'DB_PASSWORD', 'CHANGE_ME_LOCALLY' );
define( 'DB_HOST',     'localhost' );
define( 'DB_CHARSET',  'utf8mb4' );
define( 'DB_COLLATE',  '' );

// Custom table prefix (not the default wp_).
$table_prefix = 'aima_';

// Development settings.
define( 'WP_DEBUG',         true );
define( 'WP_DEBUG_LOG',     true );
define( 'WP_DEBUG_DISPLAY', false );
define( 'WP_ENVIRONMENT_TYPE', 'local' );
define( 'DISALLOW_FILE_EDIT', false );
define( 'WP_POST_REVISIONS', 5 );
