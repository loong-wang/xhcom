<?php
	/****************************************/
	/*          Essential Settings          */
	/****************************************/
	if(empty($GLOBALS['db_hostname'])){
	 require_once dirname(__FILE__).'/../../../../include/config.php';
	}
	$settings[ 'db_server' ] = $GLOBALS['db_hostname']; // database server 127.0.0.1
	$settings[ 'db_database' ] = $GLOBALS['db_database']; // database name
	$settings[ 'db_username' ] = $GLOBALS['db_username']; // database username
	$settings[ 'db_password' ] = $GLOBALS['db_password']; // database password

	$settings[ 'root_username' ] = 'gzjt2013'; // root username
	$settings[ 'root_password' ] = 'gzjt2013'; // root password


	/****************************************/
	/*           Advanced Settings          */
	/****************************************/
	$settings[ 'salt' ] = 'x$5-*(82f3g6sd49jklavby$%^vk';

	$settings[ 'unauthorized_show_errors' ] = true;
	$settings[ 'unauthorized_muted_errors' ] = true;
	$settings[ 'unauthorized_log_errors' ] = true;

	$settings[ 'authorized_show_errors' ] = true;
	$settings[ 'authorized_muted_errors' ] = false;
	$settings[ 'authorized_log_errors' ] = false;

	$settings[ 'down' ] = false;
	$settings[ 'down_message' ] = 'down for maintenance';

	$settings[ 'profile_name' ] = 'Default';

	$settings[ 'db_charset' ] = 'utf8';
	$settings[ 'db_collation' ] = 'utf8_general_ci';
	$settings[ 'db_mysql_big_selects' ] = false;

	$settings[ 'disable_output_buffering' ] = true;
?>