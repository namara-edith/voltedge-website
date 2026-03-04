<?php
/**
 * Clean wp-config.php for local development
 */

 /** MySQL settings */
define( 'DB_NAME', 'voltedge_db' );
define( 'DB_USER', 'root' );
define( 'DB_PASSWORD', '123' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

/** Table prefix */
$table_prefix = 'wp_';

/** Debugging mode */
define( 'WP_DEBUG', true );

/** File system method */
define( 'FS_METHOD', 'direct' );

/** Force voltedge-theme as active theme */
define( 'WP_DEFAULT_THEME', 'voltedge-theme' );

/** Authentication unique keys and salts */
// Replace these with fresh keys from https://api.wordpress.org/secret-key/1.1/salt/
define('AUTH_KEY',         'jHgXl|!R;Q1Mpo+0?3zB/A@|l+X?GmNq-k]pFQOq');
define('SECURE_AUTH_KEY',  'dT#bN^SxZ7vY$F|p*4U?1w+9k!R+O>hL~eM@cGq');
define('LOGGED_IN_KEY',    'F^u3Qv#M0p|xR@9e+H!kL?yV$sZ*1Wl0bN%tJ!g');
define('NONCE_KEY',        'gP?u6H|Q!xL+T*e4#S1v@R+Z~9F%wK2n0D^oY$M');
define('AUTH_SALT',        'bC!m^Q0xZ2@r+H|4L?f*T9p$W!vE6N#yO3sG@k');
define('SECURE_AUTH_SALT', 'xR|6F!T@9w+H?Q0*L$y^S3e#Z~1vN+P|bM8oJk');
define('LOGGED_IN_SALT',   'tK?3V!b^R@6L|x0P$y+F9H#eW~Z1M*o4Q!sG&N');
define('NONCE_SALT',       'nS|0D!H@4x^P*Q9?L$y+F3R#vE~Z1M|o7T!bGk');

/** Absolute path to WordPress directory */
if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files */
require_once ABSPATH . 'wp-settings.php';