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
define( 'DB_NAME', 'wordpress' );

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
define( 'AUTH_KEY',         ', tPR;r,Qq$2r3?}zg1!RIv#/AGeIB-FbWb@Ph*&B/kG3G#2daZ&vnPAY|%6pRPR' );
define( 'SECURE_AUTH_KEY',  'bC:`lOB*v<]_Txb0g(15-$N=cAX$/>JR&)7~wD5/]dZTi#tGwo}h[a5DRY.XE6wK' );
define( 'LOGGED_IN_KEY',    '_MPoG||Jk#S%|8,d[SI:TH&2?1hXO]`B-Tr[a#~`UU+~WSR6DIbw.yB+l UZm@lh' );
define( 'NONCE_KEY',        'CA.^Te^&)CZ~e%B7F@c9M9{;Q~Nn7p-NG2;]j_CNx|HO(J,_k[M-0E5+5;F!Vo}z' );
define( 'AUTH_SALT',        '4_0wI! QSQ11D88h}^&pUu-2Z=&m`E*6o{1yQZ1if:#r)lS5R_:LQK&M-]yA!;9F' );
define( 'SECURE_AUTH_SALT', 'U1i#=:Y`p;O`K0M+oI*h3+VRU0gI]:3KhA.+$buVP6#_]oyY-HC|i|ck*ehnpT54' );
define( 'LOGGED_IN_SALT',   'QR:cNe,~QdmY.{2XO90[nP _jnSh:r7{]yZL^Y]2=;^q(#q=G%?HPL_hPv0l}z(+' );
define( 'NONCE_SALT',       'V:qV7F!g-FHZ;PK5;_<rt}]Y7Tkypd/C,Lq2TpzIE7Uodg(!Vs->`BkCQ%?~dy)&' );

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
