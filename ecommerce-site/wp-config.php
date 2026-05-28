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
define( 'DB_NAME', 'ecommerce-site' );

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
define( 'AUTH_KEY',         'n0[iT%0-=h05W JCDuy@QH*e {Sa{qKl,Q7u&k>u,t#$A$> @EW~:h;1-O459HB%' );
define( 'SECURE_AUTH_KEY',  'wVJ?M Oj~fXu`.l2%U^bjGb/CH]n>]0b;(|k?)eg.QUV73Mb2xEUr=D8M*^;mahn' );
define( 'LOGGED_IN_KEY',    'dm>mRI[%k4xS==Obo_QpKYLm/G!CLOS6da!?T8Wr`KU+rA5jcZm9r6Zk{e>jqs,>' );
define( 'NONCE_KEY',        'xq7/~twtYXyRKf4Ip]Gz,qpiq 2&vy$ep6|%NW:F(T(}U<^2Q Oy=M=Z_a::qR^y' );
define( 'AUTH_SALT',        ': (nC+]ez8 w/i;gv!KtfPA&(&J;GST2]#qnmE<@9o?AqE1W-PI2C,YpF=k3Im4%' );
define( 'SECURE_AUTH_SALT', 'HJ.3HMo!~bQ[BPmz@2OG2lYl|!-UvekGW5%I799O:&P8#^Xng-+3WD9+O^WV;(,c' );
define( 'LOGGED_IN_SALT',   '1WcBkKu6=`2vBs06V/tI^>Vd2VnJlQ?/t>C|2w[)15|uOI2cb!k96JdE}-dR9XoB' );
define( 'NONCE_SALT',       '7EZck)? aWT oUg<H7uxxux#y/{!*&mbzsREl?p>I.Rz(H;1Mb^gCKGB:y^M)=~t' );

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
