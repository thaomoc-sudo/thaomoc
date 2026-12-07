<?php
define( 'WP_CACHE', true ); // Added by WP Rocket

if ( PHP_SAPI === 'cli' ) {
	define( 'DISABLE_WP_CRON', true );
}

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
define( 'DB_NAME', 'thaomocthaivan.com' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',         'JmTJosS{B/&Zx&|+G9K]vY_sH$u&QjF{D/P+bEGUPRU(:ol?/:Ue[:1hYvFjZoBL' );
define( 'SECURE_AUTH_KEY',  'Jo!sg6L_B#pJg,k}KrG|V+YsvXX,0_}ptl,BcFiQ3cbmAMF(5%VU&u^idXmAQ7),' );
define( 'LOGGED_IN_KEY',    '|-r]+=g}Ec?E5PeH <tEo=TyU{K+_2IP<GHcEA#TH Trx,`LT:hiz{|-T6ty qAQ' );
define( 'NONCE_KEY',        'DJ<T!Lc<+#)(sVc%1WR%?C%bMe3d?b7wnSWBK]jvJx3b/zO|=cMT;Eh-z5B:=_gl' );
define( 'AUTH_SALT',        '~U lH@DUg9,o,!.8v5I;jEy<}{M34pXtZB=}fA^I37#u*ve0<ng8y)a6jiDaZn|h' );
define( 'SECURE_AUTH_SALT', '/3gcl^9*`223&LKA]0i5n#ip=4K&q@U$Zv(RT4|-&SDuT`f3vjIW@E`7.xvuQ3XR' );
define( 'LOGGED_IN_SALT',   '_6RnGrL6}LqaP2W~`[f:JDW?D0N`^oF!_]4,w[dZo#gsYSX2}Rx%fo(9p&1[+(#(' );
define( 'NONCE_SALT',       '4nq(4%xtw85/:XChXOMES7BR}D/1t-#8:(za@v51/a r`0;ZsF=FMMknO3YG3eV@' );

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
