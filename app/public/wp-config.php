<?php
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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          '<EVH2ui^9C`x4$t -LQv1(iE`8*~p[<CfGck_![5r]jy`sMHx e!^6$$76)nvc~{' );
define( 'SECURE_AUTH_KEY',   '^a-O8aJGF ZqhiR7CQ)2gF%1]dt$Np+i:vVa|O;Tv5D4@K:f- SXm[*R ?h4K4 t' );
define( 'LOGGED_IN_KEY',     'ocFBKB|YwHEIm+v=4p@V^G/R6rbIXj[.O#=1{zAGpud=*ywhK}<BVff`r6+;d8,7' );
define( 'NONCE_KEY',         'Zo&$p9/5|IWG04CnJ^bS>1`/h{!%h&Hs2e}Qw|Um~)v-Qg^8{H]?ycO(i!1~-Z~{' );
define( 'AUTH_SALT',         'H/Hj*T.sT1Ux,MH UB(q8Sqe(Gz^GZ`+NFU2%F(&A0[6`bn7|c,_%,hqscLifl6=' );
define( 'SECURE_AUTH_SALT',  'Xz[f@G]iK=4F*2,gnkOE^7$yCEz3KVNl0`rPSPL]pR[fHU=&CF8l!H?+-,TP:8$v' );
define( 'LOGGED_IN_SALT',    'nXf3Y~`y0.~C1W1Ky-E>%}5QS8eC:x]{a}2<P:}bB%VF)+{D~$2*m ip`x9j]&^6' );
define( 'NONCE_SALT',        '%W_4XQpmGWE6U9<p,kkHE~rF!Y)dI8O2JYx${_[lo1 <3RK S|sB|YQJ4T EXHfp' );
define( 'WP_CACHE_KEY_SALT', 'U_K0Spz`ks,/jkMFBce|dn*&u~tk4Xm?:^pne1SYwpIT_U)W]*xEIu~%iDx][ngL' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
