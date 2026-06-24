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
define( 'DB_NAME', 'mtk' );

/** Database username */
define( 'DB_USER', 'shopngaithai' );

/** Database password */
define( 'DB_PASSWORD', '0987654321' );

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
define( 'AUTH_KEY',         'YNCRQ_]&EXfbtp4r3:M<=aL,!vHg>Tt(=h[H>&Q~Eo =XRSrdCuk/eJU!:@ip^Ep' );
define( 'SECURE_AUTH_KEY',  'W!vOFJ)m86Wu)MBqGx-Mh]eK}UjX#Vv?~|:mw&W7 sNLX{#QA/=)<0Jmd~N?_bVm' );
define( 'LOGGED_IN_KEY',    '&i<1=mMa8iq]p[}:W?]6!!$;%N!g|<&f=&iWG9t;Ns+`MH>s :+#a^UwI#iZx2DV' );
define( 'NONCE_KEY',        'D)^fjp$_6jvh#c*se/j#Nx:Z]^WKKJ`O ^ytk+LhxzY,,-l=F4lAhc?_UtVd4,52' );
define( 'AUTH_SALT',        '<:uN(jHF]O]:.sJyqT[Jh00*#.Qob y^nsT%`gm4ZQrX5%Gu4+!qYIl!X-x&g!Na' );
define( 'SECURE_AUTH_SALT', 'q2>a(W[9|`+^dMqwf`E3}}X_O4|f6T=D-*6?3Ex<%@J:2r$-<4=b&a_2l)-1nE7C' );
define( 'LOGGED_IN_SALT',   '$NJ{`PTxz~g`EomEb~i/$f)EUL0423EwV[o~:o4Pcz@Q&s[>%Yq%P1>8L{AKWNRt' );
define( 'NONCE_SALT',       '4yUv%fMG:g{tb/K#YCcF#P>ml@Y__OFc7?g*Oh^lO$X~mx=X>~Xi?NJr.mK<OoaT' );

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
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );


/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';


