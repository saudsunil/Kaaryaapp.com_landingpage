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
define( 'DB_NAME', 'mywebsite_db' );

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
define( 'AUTH_KEY',         '+T+zJG5V5:F]7hjnCU4iT<Y%3(8BLePbLcc9I0{RJC];ze.O-(L:~;g~qg$I`F~0' );
define( 'SECURE_AUTH_KEY',  'I?q~jJo=M&ZM/:H(sxRe9GvNbBajdu|g.OEgoE/+`fC#Z|loX=2,d(hy9(~2A2EB' );
define( 'LOGGED_IN_KEY',    'Gzo0j.)P-bs+i[9yw]zcx^+]<.7&=yW/l$uEOYy#>;^nMN*CjZCtG3or>Rm`BiG)' );
define( 'NONCE_KEY',        '1m$=GupZyYn;tq,7$~nV<<F@E`5W`_LFA5;seQsomFZo^L1m8 ~`j/G)&)ZTe#Ny' );
define( 'AUTH_SALT',        '#j(E$-SQ.!VJ~=&HY#xJ~3._r}v?J}+ctFiNlO=T@2pqFy1ekM0PIU6S-Uo0(WZa' );
define( 'SECURE_AUTH_SALT', 'p-7(I/#L:zEvG(-H4J:/Kx>WovZ]V}h )wav<Qz#RT]0zzv*R`P&#$2o1iuRy=tQ' );
define( 'LOGGED_IN_SALT',   '!TlpkjKZ`4YYm<OFvNJru&~tYC`{QjidF$g0Y&3bO[[=tHU9r!Wn?/hB/ x1+zU$' );
define( 'NONCE_SALT',       '!Y}p~VJf-*hmkQ3i])VJkW^$~n]b`Hz4SL[gH_ux_?(K!p0sw` 6hXWV!/|=HC.4' );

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
