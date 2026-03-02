<?php



define('WP_CACHE', true);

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
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define('DB_NAME', 'AxhDxbU5');
/** Database username */
define('DB_USER', 'VMXkDNydcEm4aT');
/** Database password */
define('DB_PASSWORD', 'dZK57fP4RHFpxwyC');
/** Database hostname */
define('DB_HOST', 'localhost');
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
define( 'AUTH_KEY',         '>n{$R-yvexyNs=BCyWg&f#5cDH1s|++_GO~ivUq[X^anmo5y3am9z1A$==n,/^v$' );
define( 'SECURE_AUTH_KEY',  '=G:_aexrTU[?Y o]{NBGZ3r73/=iaAl|mF_XRUkm)<A[@.RIdVrj5|Qka`N8>]vU' );
define( 'LOGGED_IN_KEY',    '=V.NVb_(zc]C`./&r)aW/0Mc<p,^CE$d@A}_y>H4hbxV<@EBAs~reIme8L%d@7+Z' );
define( 'NONCE_KEY',        'Ib/xX*mHwF<wKy<+(y:edUvULpXa;NyzYGT!&-:d~Ne9&<sO~) {zHON*$XG_*rO' );
define( 'AUTH_SALT',        '*Ge),p5Rv# 7:6x6]fG=:tsXb8{0Vi[DPBl+|LmIE}%G!_TN&%$jBo?Fo;UfPUwV' );
define( 'SECURE_AUTH_SALT', 'tOv/MRXoT*KY.B]T>Up}*dZokEs0Tj+pQ9fk:&:ZY@kkRO)oWFRTx>*Q?Q}R ,%q' );
define( 'LOGGED_IN_SALT',   'oj;b!v!C11~%[IoOc|d,L@jYU:pu +h|mA=TnNH#H8;sX?fuGe(j<D&PFjK(nx/|' );
define( 'NONCE_SALT',       '<%-4m8MUsyD};3I{tt4/DD|Zf1M#tlbL>J&`Um~9`+l}4TQ`Pd& T^7Z4IWG%!N~' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'sttt_';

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
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_DISPLAY', false );
define( 'WP_DEBUG_LOG', true );
@ini_set( 'display_errors', 0 );

define( 'ALLOW_UNFILTERED_UPLOADS', true );

/* Add any custom values between this line and the "stop editing" line. */



define( 'WP_SITEURL', 'https://app.onlineuncovered.com' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname(__FILE__) . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
