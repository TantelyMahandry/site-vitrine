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
define( 'DB_NAME', 'annuaire_tourisme' );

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
define( 'AUTH_KEY',         '~:0]{C,tKxn$#{e U>pVnyAFRD=VCB8?vgMsZYh$Zg{ggwaC|;HH,*<-k{M6:CU-' );
define( 'SECURE_AUTH_KEY',  ':XrxL|s@SJ[z[[q1<R6;6E$~$<L@aJ7BdytbW~2QM+(P-2-78uim5/tAT<]x51P~' );
define( 'LOGGED_IN_KEY',    '|L`BON2CCcEk[HV>[rR^@@Tx^Ia_Ea?*E*OU(3WZkvzdU]<EhHj)%PaWcrMp=|2a' );
define( 'NONCE_KEY',        'QE85mtq&#H BhWq;cbq&Z;VUvH)U7t5wSp3e`$q@;$v}fFM5|^jkHl_SzRfv5Hwr' );
define( 'AUTH_SALT',        'H#(E3h#vLP3qFP<n;(U>-eQ7w[eZS,qe#=v,*}]o{iKe}HTYQ%c.BeR~+Jpya[)+' );
define( 'SECURE_AUTH_SALT', '%V!Ffu!gAd p!nI.[^,<w){&~.ic;}Rzc!KWy~<D%PJqK]^j~K>N#mv2IaWx -`v' );
define( 'LOGGED_IN_SALT',   'g5p;#S),]>k!M&@,ZUZ[D[r3zZa~w2;C/mTL24/Y,=N(jrX1T>tV6O$JO<quOjFs' );
define( 'NONCE_SALT',       'R>An<2%^rixI70HSk;gcDfiB}zC8d[GibdVX%d4*}1KBUN>HdQ)^RKBaD=M*}/l6' );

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
$table_prefix = 'tour_';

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
