<?php
define('WP_MEMORY_LIMIT', '256M');
define('WP_MAX_MEMORY_LIMIT', '256M');

define('WP_CACHE', true); // WP-Optimize Cache
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */
// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wp_f7njr' );
/** Database username */
define( 'DB_USER', 'wp_lwsch' );
/** Database password */
define( 'DB_PASSWORD', 'p64MI65$kjsJr7#8' );
/** Database hostname */
define( 'DB_HOST', 'localhost:3306' );
/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );
/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );
/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY', 'YOq4VR3C2&V0]!Q2W53c-]7z|&|za/e:g6[bQ6U_jjNB3c-6ML372kp5;W67d4s!');
define('SECURE_AUTH_KEY', 'ozDF-4e3E]3!31)0AGS@!s%p~4aE70i&U)4v98jSg%3ur/)4%8(7h;UAWNL*SI/#');
define('LOGGED_IN_KEY', '3K~bj9;k71~x|o5hh-1_pyZ[r5:*2*s-:Ea-Y(mh#gu8lxL22czY@;KB3_/+AMRj');
define('NONCE_KEY', 'HOGrzD8#52#E[(7JWwU@[z]7u*6UQ+N%:o:1c)33yXRt5x(b_Bt1k-t4&88LuNjL');
define('AUTH_SALT', '/Kuyn26;WyKQ8p7%;x7)810jOi:J@#uOAIfN[Kr7J|Fg6*+5[/#OehGy6;:19vHR');
define('SECURE_AUTH_SALT', '%2e+j*HZmp#+YDe75Rt3-)iHb+nNG74cc0l6e(lg/&2643d;v4&2|-jMD3nWL[qJ');
define('LOGGED_IN_SALT', '45XgDGYb2u3F@89]YtHJ#392t!K+4|/Fyfa1Y580VdVyUurL71W+r61l8-DhrrH9');
define('NONCE_SALT', '3xjqFId3%-BX+dO]hwI#6Kx;/q[9]SMCle1CB0bm4;:aF1h/A*eq/&CP&Y50f+)0');
/**#@-*/
/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = '7hkel_';
/* Add any custom values between this line and the "stop editing" line. */
define('WP_ALLOW_MULTISITE', true);
/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}
/* That's all, stop editing! Happy publishing. */
/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}
/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';