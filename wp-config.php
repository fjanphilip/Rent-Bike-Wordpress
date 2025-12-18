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
define( 'DB_NAME', 'wp-test' );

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
define( 'AUTH_KEY',         'k*sE*(%]:JCC?=&t+NuQ1B6;F8}3y3d/x0UdC|I|qV[t>Ylq-N3XE8Kh+U&dk.Iq' );
define( 'SECURE_AUTH_KEY',  '};uk ZO$~wd<=nNbl|PxdAL/a4Q^,]u!bE;,71S)lI+{GHqv2e]E,OPWAXQ7!;d:' );
define( 'LOGGED_IN_KEY',    'c;{V2vbSr:^nk5UW2Nu(uQQPBmh_}^+^X-l[XhP3O}B;>MqAn. MW K&A9&g{i_D' );
define( 'NONCE_KEY',        '=Snl lcBM_MN%|-cHA)-b!Ebd2#*obJ0Gg_?$kj0tGvoQqZ5l{9{2/+Wj; Wh-h/' );
define( 'AUTH_SALT',        'aGQi&P(zdaO=av#)J,A)M-?A0es`%?$bMl~jk_I%3rR=jMRD@=6sRc~(z+95ZSw9' );
define( 'SECURE_AUTH_SALT', 'qA&`f1qflgyCv:;,/)h;9:3t3`CB XEJIp.~Q9wwSM1QB=cdZ$ vEkg%Y,,@D;=h' );
define( 'LOGGED_IN_SALT',   '2`nsR+lcR :ka<Ed}?!Nt+(EtNjU=pYsrRb82)RVh!wv I +MAXVbv0#e>/$<O0D' );
define( 'NONCE_SALT',       '%9?Pm+J[)dA05Re:1y-u RKT$H8JSY _+IGD7B__g}y$4a3J{BuTgZ8+n/G2mzG&' );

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
