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
define( 'AUTH_KEY',          'L!y*UyZ@ m3z0lFLFHxi19y^(a]CO9{p3aXFz(S%wmIOXrpN&]y}D9OoU$0h:qn[' );
define( 'SECURE_AUTH_KEY',   ')FX]raoGGSD6<3o<]`_Imy)B$W&rp?gd2oA7F8H<}$V|HaR)ANSVb*2Yumvt$kZb' );
define( 'LOGGED_IN_KEY',     'ciOrOnfYwoQgb*`sGZc@0BH.xd nS0^]@2z.EH<d(?dyd6?q`%Px]:qy[h-{EHUo' );
define( 'NONCE_KEY',         '`Jl6&)ip|-)P% )87&jX<T0R4PeSFMrE>9vw.uzlJS&>2-7sg:<HVH(,zyOginL&' );
define( 'AUTH_SALT',         '2_*hR[=Q>2t`D!@?[0GA5{}U;D$JRI;i^*fuXAh!|<8; >a7NT9OMe<fa{$`=.h^' );
define( 'SECURE_AUTH_SALT',  '?t&l1AsG|!;!E:HJCcJ#2irR_B$E}x7)F_[~@2IDG$ig,O.<RlOrMAc%Ln#dBWF?' );
define( 'LOGGED_IN_SALT',    'I;G1V_/j.3oUA9>dp|wB^x%RqT98ybItCDI%%}r*h{;Xn2&)=V);rS (zMGze.X?' );
define( 'NONCE_SALT',        'JrtLLeR]c|Wzq]4f]US:g9$+_an)E:vh<#SOsqEY<%r{:QOIo.2}u:-~E@r_MljK' );
define( 'WP_CACHE_KEY_SALT', '{4X=?n%P@{7Op79u(lK_Y!G*,5,$a.5()m5n+-48xl(UI~Pv7p74I|e@(n#o.sNj' );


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
