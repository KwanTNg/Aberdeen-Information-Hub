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
define( 'AUTH_KEY',          'NpX|b%BN,m[^`4SL!f^Tz.(f1kv:u9Ds4?OIZtgOr@S9Fk(=J6sT7q9XVAWvbcdb' );
define( 'SECURE_AUTH_KEY',   '>nM>S>Cu+PIG^KgU1,;Z.>E7%G}r?.V}J^A%zUw&Rg;bhvFP,s*Vx;#.A^q{T],V' );
define( 'LOGGED_IN_KEY',     'Z&cF32(|Q|! _/N)dTG!noY$v:VSpuD01<W`^Ri|h7zzh^gE84F;kt e}~!r!28]' );
define( 'NONCE_KEY',         'H5Su:2hIbkL]LB0d7PFeuJqEo-v*4UT4dY}M//h?p;CzeXB@i6Z|v.rH<hkBGxO;' );
define( 'AUTH_SALT',         'oRymvaV2sp|~V-aroOv6RXO0+7pL&g5+pP5@H3 ]y$0+:y0f({.i$^Z6}myj:IJP' );
define( 'SECURE_AUTH_SALT',  '2t`8Z%KSWRvWFg?YGZVdv/bHZ-S$]QDDx E MEftR9C{A3=f-~h=<P%h4h G%]XG' );
define( 'LOGGED_IN_SALT',    '~^ea6dL9l^,^-5(pa89No/wVQ7F{Z6Ym7}>Nytxhl>8w,Zw6=l` l5&TehF8I7}P' );
define( 'NONCE_SALT',        'GDW>)lw5*={~(G^?g4FbLRae^A+M@<}M1wibdRmJgH@coQBaUPHcHGjjXKrLOreu' );
define( 'WP_CACHE_KEY_SALT', '0iR}^b2_Qu_lb{0O}njKz{OG_:*$zccLJ(xd01/JU8D0,OG|IY3,mM5l+NQucFp#' );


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
