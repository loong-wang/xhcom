<?php
require_once('include/config.php');             // 调用配置文件
require_once('include/db_mysql.php');           // 调用数据库类
require_once('include/common.inc.php');         // 调用公共配置文
$act=$_GET['act'];

if($act=="all"){
	$taled     = $db->getarray($db->query("select COUNT(id) as total from {$prefix}_mobiles"));
	$totaled   = $taled['total'];
	$db->update("update {$prefix}_setup set allphone=$totaled where id=1");
}

if($act=="none"){
	$taled     = $db->getarray($db->query("select COUNT(id) as total from {$prefix}_mobiles where (company='未知' OR province='未知') "));
	$totaled   = $taled['total'];
	$db->update("update {$prefix}_setup set nonephone=$totaled where id=1");
}

exit("Success");
?>