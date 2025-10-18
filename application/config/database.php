<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*
| -------------------------------------------------------------------
| DATABASE CONNECTIVITY SETTINGS
| -------------------------------------------------------------------
| This file will contain the settings needed to access your database.
|
| For complete instructions please consult the 'Database Connection'
| page of the User Guide.
|
| -------------------------------------------------------------------
| EXPLANATION OF VARIABLES
| -------------------------------------------------------------------
|
|	['hostname'] The hostname of your database server.
|	['username'] The username used to connect to the database
|	['password'] The password used to connect to the database
|	['database'] The name of the database you want to connect to
|	['dbdriver'] The database type. ie: mysql.  Currently supported:
				 mysql, mysqli, postgre, odbc, mssql, sqlite, oci8
|	['dbprefix'] You can add an optional prefix, which will be added
|				 to the table name when using the  Active Record class
|	['pconnect'] TRUE/FALSE - Whether to use a persistent connection
|	['db_debug'] TRUE/FALSE - Whether database errors should be displayed.
|	['cache_on'] TRUE/FALSE - Enables/disables query caching
|	['cachedir'] The path to the folder where cache files should be stored
|	['char_set'] The character set used in communicating with the database
|	['dbcollat'] The character collation used in communicating with the database
|				 NOTE: For MySQL and MySQLi databases, this setting is only used
| 				 as a backup if your server is running PHP < 5.2.3 or MySQL < 5.0.7
|				 (and in table creation queries made with DB Forge).
| 				 There is an incompatibility in PHP with mysql_real_escape_string() which
| 				 can make your site vulnerable to SQL injection if you are using a
| 				 multi-byte character set and are running versions lower than these.
| 				 Sites using Latin-1 or UTF-8 database character set and collation are unaffected.
|	['swap_pre'] A default table prefix that should be swapped with the dbprefix
|	['autoinit'] Whether or not to automatically initialize the database.
|	['stricton'] TRUE/FALSE - forces 'Strict Mode' connections
|							- good for ensuring strict SQL while developing
|
| The $active_group variable lets you choose which connection group to
| make active.  By default there is only one group (the 'default' group).
|
| The $active_record variables lets you determine whether or not to load
| the active record class
*/

$active_group = 'default';
$active_record = TRUE;

// DB_SMS_NOTIFIKASI
$db['default']['hostname'] = '10.20.34.69';
$db['default']['username'] = 'SASA';
$db['default']['password'] = 'sasa';
$db['default']['database'] = 'DB_SMS_NOTIFIKASI';
$db['default']['dbdriver'] = 'sqlsrv';
$db['default']['dbprefix'] = '';
$db['default']['pconnect'] = FALSE;
$db['default']['db_debug'] = TRUE;
$db['default']['cache_on'] = FALSE;
$db['default']['cachedir'] = '';
$db['default']['char_set'] = 'utf8';
$db['default']['dbcollat'] = 'utf8_general_ci';
$db['default']['swap_pre'] = '';
$db['default']['autoinit'] = TRUE;
$db['default']['stricton'] = FALSE;


// DB Master User
$db['dbuser']['hostname'] = '10.20.34.69';
$db['dbuser']['username'] = 'SASA';
$db['dbuser']['password'] = 'sasa';
$db['dbuser']['database'] = 'USERMASTER';
$db['dbuser']['dbdriver'] = 'sqlsrv';
$db['dbuser']['dbprefix'] = '';
$db['dbuser']['pconnect'] = FALSE;
$db['dbuser']['db_debug'] = TRUE;
$db['dbuser']['cache_on'] = FALSE;
$db['dbuser']['cachedir'] = '';
$db['dbuser']['char_set'] = 'utf8';
$db['dbuser']['dbcollat'] = 'utf8_general_ci';
$db['dbuser']['swap_pre'] = '';
$db['dbuser']['autoinit'] = TRUE;
$db['dbuser']['stricton'] = FALSE;

// DB DWH BACKUP
$db['dwh']['hostname'] = '10.20.34.69';
$db['dwh']['username'] = 'SASA';
$db['dwh']['password'] = 'sasa';
/*
$db['dwh']['hostname'] = '10.1.1.15';
$db['dwh']['username'] = 'sa';
$db['dwh']['password'] = 'db10101@dm1n';
*/
$db['dwh']['database'] = 'DWH_BACKUP';
$db['dwh']['dbdriver'] = 'sqlsrv';
$db['dwh']['dbprefix'] = '';
$db['dwh']['pconnect'] = FALSE;
$db['dwh']['db_debug'] = TRUE;
$db['dwh']['cache_on'] = FALSE;
$db['dwh']['cachedir'] = '';
$db['dwh']['char_set'] = 'utf8';
$db['dwh']['dbcollat'] = 'utf8_general_ci';
$db['dwh']['swap_pre'] = '';
$db['dwh']['autoinit'] = TRUE;
$db['dwh']['stricton'] = FALSE;

// DB Switching Dev
$db['dbsw']['hostname'] = '10.20.34.69';
$db['dbsw']['username'] = 'SASA';
$db['dbsw']['password'] = 'sasa';
$db['dbsw']['database'] = 'DB_Switching';
$db['dbsw']['dbdriver'] = 'sqlsrv';
$db['dbsw']['dbprefix'] = '';
$db['dbsw']['pconnect'] = FALSE;
$db['dbsw']['db_debug'] = TRUE;
$db['dbsw']['cache_on'] = FALSE;
$db['dbsw']['cachedir'] = '';
$db['dbsw']['char_set'] = 'utf8';
$db['dbsw']['dbcollat'] = 'utf8_general_ci';
$db['dbsw']['swap_pre'] = '';
$db['dbsw']['autoinit'] = TRUE;
$db['dbsw']['stricton'] = FALSE;


/*
// DB Switching Prod
//$db['dbsw']['hostname'] = '10.20.34.69';
$db['dbsw']['hostname'] = '10.20.81.132';
$db['dbsw']['username'] = 'sa';
$db['dbsw']['password'] = 'db10101@dm1n';
$db['dbsw']['database'] = 'DB_Switching';
$db['dbsw']['dbdriver'] = 'sqlsrv';
$db['dbsw']['dbprefix'] = '';
$db['dbsw']['pconnect'] = FALSE;
$db['dbsw']['db_debug'] = TRUE;
$db['dbsw']['cache_on'] = FALSE;
$db['dbsw']['cachedir'] = '';
$db['dbsw']['char_set'] = 'utf8';
$db['dbsw']['dbcollat'] = 'utf8_general_ci';
$db['dbsw']['swap_pre'] = '';
$db['dbsw']['autoinit'] = TRUE;
$db['dbsw']['stricton'] = FALSE;
*/
// DB Autodebet
$db['dbautodebet']['hostname'] = '10.20.34.69';
$db['dbautodebet']['username'] = 'SASA';
$db['dbautodebet']['password'] = 'sasa';
$db['dbautodebet']['database'] = 'DB_AUTODEBET_BP';
$db['dbautodebet']['dbdriver'] = 'sqlsrv';
$db['dbautodebet']['dbprefix'] = '';
$db['dbautodebet']['pconnect'] = FALSE;
$db['dbautodebet']['db_debug'] = TRUE;
$db['dbautodebet']['cache_on'] = FALSE;
$db['dbautodebet']['cachedir'] = '';
$db['dbautodebet']['char_set'] = 'utf8';
$db['dbautodebet']['dbcollat'] = 'utf8_general_ci';
$db['dbautodebet']['swap_pre'] = '';
$db['dbautodebet']['autoinit'] = TRUE;
$db['dbautodebet']['stricton'] = FALSE;

// DB EPAYMENTT
$db['dbpayment']['hostname'] = '10.20.34.69';
$db['dbpayment']['username'] = 'SASA';
$db['dbpayment']['password'] = 'sasa';
$db['dbpayment']['database'] = 'DB_EPAYMENT';
$db['dbpayment']['dbdriver'] = 'sqlsrv';
$db['dbpayment']['dbprefix'] = '';
$db['dbpayment']['pconnect'] = FALSE;
$db['dbpayment']['db_debug'] = TRUE;
$db['dbpayment']['cache_on'] = FALSE;
$db['dbpayment']['cachedir'] = '';
$db['dbpayment']['char_set'] = 'utf8';
$db['dbpayment']['dbcollat'] = 'utf8_general_ci';
$db['dbpayment']['swap_pre'] = '';
$db['dbpayment']['autoinit'] = TRUE;
$db['dbpayment']['stricton'] = FALSE;

/* End of file database.php */
/* Location: ./application/config/database.php */