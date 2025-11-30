<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'Project' );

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
define( 'AUTH_KEY',         'Mh2e;:_[ef_-<xjCvM`eD/=,}vzkS{tBU< 6Y)j.4:-BzHh<.K0!%@.oMqu*_=Oa' );
define( 'SECURE_AUTH_KEY',  '&nf[fo#bTFE-.#X=hXWJC%<*<eJ^*i0(.&]T6a.Sa<iP*eMq2L<Lvt$1n*,j55T~' );
define( 'LOGGED_IN_KEY',    '!S7Qz?Id#ABz?2yG)cw4A;#/smhMm/VI{<1X8Mcf~g:xL9CO.6A4/_dA&akS9z0p' );
define( 'NONCE_KEY',        'Z_SuzJ?!OHPir&5y%I.f@fr6zU%xvOK6%lJ70u2T,VK61BAJ#1!f#[<3hHt)4cR+' );
define( 'AUTH_SALT',        ' ~}zK=rj#-@1JU<doos/W{3MlU`;yUv<vHz77qEF]T~?sf:U_T,[|]!I}q9__!w?' );
define( 'SECURE_AUTH_SALT', 'gvl64$9<ip}6+Y6K)q~#a&x1)RI.MM@N<T4PGi Mxk#Q@g4{Zdr$1juG^&eW:g^_' );
define( 'LOGGED_IN_SALT',   'pkv(W$9V8$F *Y#VxnSd~Zd}I~c1vT|w?L?yv)WPaE (#l}fvo{xv Y4FiV$?EU<' );
define( 'NONCE_SALT',       'caq/$8m3g ][PNfEGZnWN}gw[,%uNXVJe4aI6kjb=qx:I&kB8k:on_Ou|_=qicbg' );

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
