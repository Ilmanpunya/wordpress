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
define( 'DB_NAME', 'portfolio' );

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
define( 'AUTH_KEY',         ' Ip[f%RN[LZwUAU;gU8.9aG57)@+rn*D6V1Tj]r@n+w>VJZ+ )fc}jz>3R<vlv?{' );
define( 'SECURE_AUTH_KEY',  'Q*5>oWq@}4L==b^*9i>k6+Z8O0dhT;EN6:9Hv,6VXZJ3;|xfgW&!BOJk1/SAv)$>' );
define( 'LOGGED_IN_KEY',    '5V%y8G?j[0X_1kwAWg^Dxl(SeK]su5k<,t52mw^V^2( j)zQtjt&mnp!#[F{)eL0' );
define( 'NONCE_KEY',        'Yv,aD~L^RMcdctHO,Np/=DCs#S7Xu!E`!/}>]&.Kjv]S%-TH2U#%#}?{yyQ+&+l]' );
define( 'AUTH_SALT',        'v,:n3~bW_deOKecE7@_%YzzG^[CQ861KXXiE%>>LFRE,3vIgg&9@8|Nr0U(AUvE?' );
define( 'SECURE_AUTH_SALT', 'vC@IqK[H%(X|zS}Ri6&_b4LujuC[</mw%bA3&D.ClIOQ0x<:rfMy)*&$,aC~U-c.' );
define( 'LOGGED_IN_SALT',   'KQ^bHmDu`%<e(c2{}[|5 3fv6&PwGVD(T 0gQGnG6G4n0lKy<w4fSsJe{3Wp*}1[' );
define( 'NONCE_SALT',       'j|gn?M.f1Uy>(s.&nM8@JmQ^&]E?=Sly[I>R~-aW qpa*yj|4Djy `5$^:L3($(4' );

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
