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
define( 'DB_NAME', 'karnipalace' );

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
define( 'AUTH_KEY',         'c$k4]JWwW[Hp;,0Eom(I&ZM%$NE,9kc&>N&q&0fYe[e>p=8|fY..p__9Wp0GwDX?' );
define( 'SECURE_AUTH_KEY',  '1wW4X-0vKR%=Vc8!K,kW^FX, 6iVk 69oRVHlGM!.KaW @&5E U)@vj K<Off=dJ' );
define( 'LOGGED_IN_KEY',    ']V6h`.{[I)b#?i}!u4b- 5/JX:sZYHEzfYnGmQld!bkdS#Sd])0Ao*pu>6! S039' );
define( 'NONCE_KEY',        '3}.ayQw/,2QL5~Pu5KotX_AD3Qu[p[]vyCXEB|OQ~J73O&iovbd uW4&98?~DyWs' );
define( 'AUTH_SALT',        '*IR8MWkn$*b1W!5P}I[+vL)VRm`<q35k_V |L^fkhWa}EB+Z0:EqU/5_q9/.9UR]' );
define( 'SECURE_AUTH_SALT', 'y<_padLIjyx/)4{|.xh]TFbVKI-0|Qy)ZJA1yK`F/*0Z1CkEBS!j?O@0aYy~y1^b' );
define( 'LOGGED_IN_SALT',   '6To3}u(z$i,N&RBo5b@N|bm2ty,M`.|xav^]&D`? b,v=R;#B}!#>]0$I5@`$9Yn' );
define( 'NONCE_SALT',       'XZ|aIW(MwzD@Y#RtM4JPg[H)+j^apCpVg1Z|hp)<w{g=;b/G@n*n7,US@2hf@s.E' );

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
