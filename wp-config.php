<?php
/**
 * The base configuration for WordPress
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 */

// ** Database settings - SQLite Configuration ** //
/** The name of the database for WordPress (ignored by SQLite) */
define( 'DB_NAME', 'wordpress' );

/** Database username (ignored by SQLite) */
define( 'DB_USER', 'root' );

/** Database password (ignored by SQLite) */
define( 'DB_PASSWORD', '' );

/** Database hostname (ignored by SQLite) */
define( 'DB_HOST', 'localhost' );

/** SQLite Database Directory */
define( 'DB_DIR', ABSPATH . 'wp-content/database/' );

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
define('AUTH_KEY',         'wia?Ze$3zl]+G+;YlD.xOEh#oFt;l1xK!zMJ2Uxa585HB2v0Qvp39y/|:WAvR:eL');
define('SECURE_AUTH_KEY',  'vr(mG.;A-KY{7a>7$giojj`W-):sJu9LBYo*r>+R/5b_V&Z>/dR!~XqEP-w%Q*?9');
define('LOGGED_IN_KEY',    'keHC+ky6*mPJ 1NNx.q3@r]DRlPqLTx0eB76r 3<QJR|xt(-_P=+YsS-T_BkX?5q');
define('NONCE_KEY',        '8Y~l+XmKSp2y/%]K5pM&04:bzASmS)$@/3@T;KPImw]35>;2M2SiK?i$!t-ngKr-');
define('AUTH_SALT',        'jBG+.J{AVP<X$C+j)t =.74Fo}K-9+| ;cr^|W4B-1t-,]trsEr(!JUd63g|<?=3');
define('SECURE_AUTH_SALT', 'W=c/r07~E+;Y4]j Cc.PLn |3wj{z+Q+U}wzb4}k!L3o4V4+D}x&};{$?()NP^&E');
define('LOGGED_IN_SALT',   'mHn_Gz|AOI}X`!Ig[jkOUWHt{o0$[}8&H^6T-$je7YSv^jY}6LFCmt5?6pex?ut0');
define('NONCE_SALT',       'kaY$-ng}B]<:0ssg)`XzbkT+X[Vj$D{PmoR-]9K(D-Opv;CTzONh}!]^qXN_0VR>');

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
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );

/* Add any custom values between this line and the "stop editing" comment. */

// Replit Auth Environment Variables
define( 'REPLIT_USER_ID', $_SERVER['HTTP_X_REPLIT_USER_ID'] ?? '' );
define( 'REPLIT_USER_NAME', $_SERVER['HTTP_X_REPLIT_USER_NAME'] ?? '' );

// Disable SSL for development (Replit proxy handles SSL)
define( 'FORCE_SSL_ADMIN', false );

// Allow iframe embedding for Canva integration
define( 'X_FRAME_OPTIONS', 'SAMEORIGIN' );

// SQLite Database Engine
define( 'DB_ENGINE', 'sqlite' );

// Dynamic URL configuration for deployment and custom domains
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$domain = $_SERVER['HTTP_HOST'] ?? 'localhost:5000';
define('WP_HOME', $protocol . $domain);
define('WP_SITEURL', $protocol . $domain);

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
        define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
