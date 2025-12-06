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
define( 'DB_NAME', 'u907339703_Egu2A' );
/** Database username */
define( 'DB_USER', 'u907339703_GJ4o9' );
/** Database password */
define( 'DB_PASSWORD', '6qgnY9lZL6' );
/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );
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
define( 'AUTH_KEY',          '2LE,5DAgog:@;.o-FpNy/3df|=|PN%NGQw/;U?G:<C+ <R521*}6Qr>~&QfmVcO$' );
define( 'SECURE_AUTH_KEY',   ';tEIvpBWy!TZDW%aceoyf9^ZgjOE.(ttxHostET|j`_R%9[up#d]H$;JB33w-6`k' );
define( 'LOGGED_IN_KEY',     'c|v])YBiPv}lHH#W/~i?5Ske@y<((`TCR.>%At+!X:IGn1y),wh-{WGs+uW[nR-3' );
define( 'NONCE_KEY',         ':!^=s5w&@`1oYm46=E Oz<LNLst*4Y3f}?NqPF?z6F)FTUo=%OQQ-6%NjW@JuUfd' );
define( 'AUTH_SALT',         'kABv#hqfXU7Nz!%#)4#X8c0UCiE_9i~oJhZR)`]a)%QIXWtqe^UD2lTwy B#jfO>' );
define( 'SECURE_AUTH_SALT',  'MPPD!(05381h)-06XkuS ,k580zh N5(0 KE/%YG__zAkXrT:$,y&EjrL2(ImVWR' );
define( 'LOGGED_IN_SALT',    'o6O:&X+3LLDbPslGj{9sn,&bEm`?uc<G(< nu!4*u;2jGj*9AvA-x_&AThhv{8;]' );
define( 'NONCE_SALT',        'ZAqQODC_ls-q3SH[a7!$IRegx+<R6ZMXk:.OI{QZ7$;Lz(XNpXb^a|;Yv~)_nH!w' );
define( 'WP_CACHE_KEY_SALT', 'AD*34+[%+<+#j!$!2k#q&yUa$JP!XJyJApIzKk/nl2:|tI%gnelHo?!n:T^%[=N@' );
/**#@-*/
/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );
/* Add any custom values between this line and the "stop editing" line. */
define( 'FS_METHOD', 'direct' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
define( 'WP_DEBUG_LOG', false );
define( 'WP_DEBUG_DISPLAY', false );
/* That's all, stop editing! Happy publishing. */
/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}
/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';