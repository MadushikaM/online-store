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
define( 'DB_NAME', 'nexa' );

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
define( 'AUTH_KEY',         ';hD.Ws.6jxHJvQ{.B3WD|^87y9S#/E]-tDQL}N.`KJ|T6D^@&q>G<6;:0!%Y!7ea' );
define( 'SECURE_AUTH_KEY',  '`g*T0l~PN)&cP{dmNS_9.=5]|O<8$y@Itd>}ouxT<KX|[sPr/9[`Iy2 Sd,0Qq/%' );
define( 'LOGGED_IN_KEY',    '%tZ#M%~)-l&2/e~%{)+I2u%FK@8qkQsSidJ]R`yj9v-}jcf;,W,tgds14J4VMbiW' );
define( 'NONCE_KEY',        '(=BQ ^iz*BGAm+V(?ll.oJdoeu`a}aN0~~(3cA7T5.l5jO}2nPGG wD3~#*Nq;AE' );
define( 'AUTH_SALT',        'K?)HU.!xRuv#]ea&@DDiZ+[q{8Ygn_KcV<g~L^bViS^D1r,[!d>ij>/a##;*s-9!' );
define( 'SECURE_AUTH_SALT', '{BZrZ<3)o{31+R[64}-#>T/,C7Wo.MR1*LBbzXSghp1-ZP3dl+0bS]cQn;(Fb,dK' );
define( 'LOGGED_IN_SALT',   '+9(##v/,F};[n<$YF|G5<k-:,ph~[?xnV[ZbG36YY=)Z$&9-4[:<<rhvwXyo/Cj;' );
define( 'NONCE_SALT',       'u&7&FaQSQb$8r Tb7Mv3YkfNH-xmXs5EwoNpnUS}x0+ef7K7Pigyy$Y[JJ}FA//B' );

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
