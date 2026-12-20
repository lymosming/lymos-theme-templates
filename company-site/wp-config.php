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
define( 'DB_NAME', 'company-site' );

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
define( 'AUTH_KEY',         'zL(Lu)Gf;UM]e7dsgmyfj!z]r15H<t<_gq$nr|_1qZBrAD+;5QK|pEm2D`jx@q^-' );
define( 'SECURE_AUTH_KEY',  'rW=D[SF^yUCShJk?B(Vy!T%p,HZ?Ek+ORk6uHVJ9UC*T2BD&fu9(0? _pK`+s6pQ' );
define( 'LOGGED_IN_KEY',    '(R7cRv;U2}jI([k6IQ?l:Dy $Dq(z7hWE+))xGk%UujB[XN3FMg|>FN(ILwX.I1J' );
define( 'NONCE_KEY',        'r#?y6mM&5,%EAW(Kq^cSV+Jv}N%,@=.C^*QJQl:Atm6MJ3$j*qL%*(ogNjZ *P?_' );
define( 'AUTH_SALT',        '^r5,1$MqdC%O^x4ubBq^p5n&]W>PiQLTWZ%2):@8C1XEm)6#KKSQ)yw`nokh~+TE' );
define( 'SECURE_AUTH_SALT', 'EHUJ*]TY]#1>%);e|S5mhz]3Jym$c!XJUcehl(4RBQaJ$`lH_`A.j;+XuHl)C(nX' );
define( 'LOGGED_IN_SALT',   's3%aXk%` iizVFH]bdDn8`Eo|?GuI  HZ+P&n6UqMMhG;;!>g)j>@vG 4Du ltI7' );
define( 'NONCE_SALT',       '{P{Fb!Q1n qlIz6o+V^J9/M#vn1lFn;)OQ6 #YYu{X.wDrYR+VH.WzDP)d3*9xo/' );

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
