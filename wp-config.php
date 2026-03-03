<?php
define( 'WP_CACHE', true ); // Added by WP Rocket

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
define( 'DB_NAME', 'chainwise_live' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',         'JnE;Fr[#&Q?`}wchD9IlA*Vs9;r9G8OkeS{Y8LlY=HPCw0DgDU!0VO/m_/vkx~Dv' );
define( 'SECURE_AUTH_KEY',  '0QIh]TLiMI*3jQbCTWnwp1jW=m]Oy)&KJQFTq9u,<%|:6_2.NfBW5r}Fx~mH;dI4' );
define( 'LOGGED_IN_KEY',    'IR$_(<Lco!0r7B`Eu649D6%R=+QiS?X]cDiUqQSC3h!VDAU}lX=3^/xY+me3#xw6' );
define( 'NONCE_KEY',        '?yR*-/${}?m~g1z2n{&B(H~~<tLoF[m`iuyuVcK@|sNR7E:3V.&DV~@_Kh^UX(qC' );
define( 'AUTH_SALT',        'd/!d4|O0]|rfoe$A#,78?T]TK;SYwlATR/F%3 zu/Wl-/=yP2+n4RzPQ eR(mLYc' );
define( 'SECURE_AUTH_SALT', 'MJ~8p!GTCky!_I5MbPCd`cLs=[lqeu<VHU^P1XNyZ$KecBDeWvp<}*M_jyrq|qm|' );
define( 'LOGGED_IN_SALT',   'x9;3wk7y,N|G2SK5PG-ij]CdCEv+]D~Av4dh`y_W-h`zyU-+8xgk|NRpMW1WdRja' );
define( 'NONCE_SALT',       'L@T=Oy&c&!76(@[p78Bp~js>_kLKY7=|L@; VM)lI`1K31I}3XlWOa0=:$8-<f?p' );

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
$table_prefix = 'Od488KVN_';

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
define( 'WP_DEBUG', true );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
