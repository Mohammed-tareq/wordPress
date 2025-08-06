<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'word_press' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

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
define( 'AUTH_KEY',         'w=KWKCB8 -Yya98IHf{B^EW&`$ TRcG62IVfjV#%AAifX)S6Jk8:Czz5TbP+^mkY' );
define( 'SECURE_AUTH_KEY',  '/t.9Yar!L8.[5 ByAo*AAh93]oaKZl%UQ.d/*`+<pcTm[aRP{%Ic_HXn@[d.I(eM' );
define( 'LOGGED_IN_KEY',    '(n{tA=h,A`?4*d+ InwaA2vct7mq:l0I=y<_Z1_fA/n:9ppsq{w6m!9!?owY@(Uj' );
define( 'NONCE_KEY',        '4@+F=T)P7re>Jgu0W762|QY0A663(4iqB%91@`735<y$a/Lv- [[6HgSpjk_9Ghf' );
define( 'AUTH_SALT',        '*};%MI`UvKB!<zIWj]Z7H0z.rA+U%`,./?p1XG( 7CZL]v-GC;fEu#Z:33ah|3h(' );
define( 'SECURE_AUTH_SALT', 'a._47abt{vaM(TpE-LPf^*RdQ>3WMzo+a!]9woW+bBdAdl=5u57]`PMV-DrstFS|' );
define( 'LOGGED_IN_SALT',   ':!N(xVpK`%SJRk#@0[<tc|+Vr*-+nH,j_3eR;/c~z{k&*zb4By>% !92N-~-RX(+' );
define( 'NONCE_SALT',       'zbhD=z1@ws657Ji./mwr$F<M]oSsX5GT|6E~!&<.g16!qCX@4rF*`%0]MoK}QFEc' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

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
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
