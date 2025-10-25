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
define( 'DB_NAME', 'greenfarm' );

/** Database username */
define( 'DB_USER', 'admin' );

/** Database password */
define( 'DB_PASSWORD', 'admin' );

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
define( 'AUTH_KEY',         '0LxKwq.m?9O*OQ+oax)AMit`ERT4Qe<)v;Z`qY_M43}.&p){U~KYY*B4{[1|5,:d' );
define( 'SECURE_AUTH_KEY',  'l&1ES>Cd4__axW{;]*XZR!tHSN.oWQn5.cY6}cg=;=%^o/7kCxTK44x}xmLj-1s9' );
define( 'LOGGED_IN_KEY',    'Xmo)0b]B/_=raW|gf>xt*vC%($b/sn%+<,Iq-@19J,UvraKO.ky==Yo~M?F6$=C2' );
define( 'NONCE_KEY',        '$~YN_oJ,b}{[<n;j#dLh [rLm:F[H[i+!-9FJ~>?7+.Q;53Xq*FcG81IBt^ bp@H' );
define( 'AUTH_SALT',        'A*dmr__+%#R.FdA>BseB-u,@(/;lrtE8LD-k!+eL0KjOk=o0I|t~cp4`:,pyt)JW' );
define( 'SECURE_AUTH_SALT', '6RR`z- =lf.Y7NZ)TQF8[1VN{V?Tem9NlgrX%3%X,p-)/[zWv=QY<>RPE]G#(o>p' );
define( 'LOGGED_IN_SALT',   'z>>e})vFVBj$M;llqy{mSpw)#Egp{8XZI7z;c89+(mD2.R/s[)lPeT-|(er9Ukc`' );
define( 'NONCE_SALT',       '}R u>*V_)<LKz4[(m+,`,^~PUXv6hAs:|+V3V<}U:Ril=taqW)3G&p>GU)`d168;' );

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
