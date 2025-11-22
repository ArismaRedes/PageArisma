<?php
define( 'WP_CACHE', true ); // Added by WP Rocket



 // Added by WP Rocket


/**

 * The base configuration for WordPress

 *

 * The wp-config.php creation script uses this file during the installation.

 * You don't have to use the web site, you can copy this file to "wp-config.php"

 * and fill in the values.

 *

 * This file contains the following configurations:

 *

 * * MySQL settings

 * * Secret keys

 * * Database table prefix

 * * ABSPATH

 *

 * @link https://wordpress.org/support/article/editing-wp-config-php/

 *

 * @package WordPress

 */


// ** MySQL settings - You can get this info from your web host ** //

/** The name of the database for WordPress */

define( 'DB_NAME', "arisma" );


/** MySQL database username */

define( 'DB_USER', "arisma" );


/** MySQL database password */

define( 'DB_PASSWORD', "SuperSecreto123" );


/** MySQL hostname */

define( 'DB_HOST', "db" );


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

define( 'AUTH_KEY',         '90e:^r`z3+@hzC6Xho{]Z5#<?8~XIRb)uFH7O<wzf)a=k y$Rdu9t`yu=6~sSS.G' );

define( 'SECURE_AUTH_KEY',  'b|-Emw^Ag3_%8YXP^+pp!;}}-?o@`E[[?17C=n3M`cy%kuguC*Vn!re{B*kf# 60' );

define( 'LOGGED_IN_KEY',    '!GU w2DC|=xx+k*n 03DmPLuFFvh@.{n5d]QW36kq32OzjGYr43vL+&]v&M~u|Mj' );

define( 'NONCE_KEY',        'iz:&4y-M|1IwZ4MKy!^_+F}%(K<gG71A!>GJ3K?FzTYfe;_ 0Hz/iI!zv<Ccm,H4' );

define( 'AUTH_SALT',        '2~!l(Ach$fh`}hCq5xoG=Yb}qe=S2HOM)4z|{GOwKDC0i#NikNHP+)Ci%#(XBg#%' );

define( 'SECURE_AUTH_SALT', 'OE89d5f+N dAS0ug@w4ui;[1%f3M{r[?UMUo?@y3pShye(s{Rhzg@P}W(xEX5ZOg' );

define( 'LOGGED_IN_SALT',   'S7478dleTqS<[uA=K9tL03ui)s.~17r|<0qLfL8s#+?V$%/V~Xjziuq`o&+9}<![' );

define( 'NONCE_SALT',       'cus!GPwL*CoM0DG|EY.N|03{w8 yxRhB?ywMmn#f_e6(1yy. gaW6ER-0ze]_)=^' );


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

// Desactiva la visualización de errores
define('WP_DEBUG', false);
define('WP_DEBUG_DISPLAY', false);
define('WP_DEBUG_LOG', true); // Opcional: guarda errores en wp-content/debug.log
@ini_set('display_errors', 0);


/* Add any custom values between this line and the "stop editing" line. */


define('WP_MEMORY_LIMIT', '1024M');
define('WP_MAX_MEMORY_LIMIT', '512M');

define( 'DUPLICATOR_AUTH_KEY', 'qb5>9F{%*?M>SO8Vh}RfNBbB-n9a*ujl+-8l..Io^f39pEvXGM7m8A;-4d)!0G8L' );

define('FS_METHOD', 'direct');
define('WP_HOME','https://arisma.com.co');
define('WP_SITEURL','https://arisma.com.co');
/* That's all, stop editing! Happy publishing. */


/** Absolute path to the WordPress directory. */

if ( ! defined( 'ABSPATH' ) ) {

	define( 'ABSPATH', __DIR__ . '/' );

}


/** Sets up WordPress vars and included files. */

require_once ABSPATH . 'wp-settings.php';


/*define ('WP_ALLOW_REPAIR', true);*/
