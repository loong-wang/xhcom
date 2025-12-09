<?php
require_once(dirname(__FILE__).'/../include/config.php');             // 调用配置文件


define("HOSTNAME",$db_hostname);
define("USERNAME",$db_username);
define("PASSWORD",$db_password);
define("DATABASE",$db_database);
define("PREFIX",$prefix);
define("MYSQL_ERROR",$mysql_error);



require_once(dirname(__FILE__).'/../include/db_mysql.php');             // 调用配置文件
$re1s  = $db->query("SELECT * FROM {$prefix}_weixin_setup where id=1");
$weixin_setup = $db->getarray($re1s);

?>