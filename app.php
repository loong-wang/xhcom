<?php
ob_start();
header("Content-Type: text/html; charset=UTF-8");
require_once('include/config.php');             // 调用配置文件
require_once('include/db_mysql.php');           // 调用数据库类
require_once('include/common.inc.php');         // 调用公共配置文件
require_once('include/smarty_con.php');         // 调用smarty文件
require_once('include/function.php');           // 调用基本函数库
require_once('include/page.class.php');         // 调用分页类
require_once('include/include_default.php');    // 调用默认固定标签
require_once('include/include_top.php');        // 调用头部标签
// 为了程序效率，可以用“//”注释掉一些不需要的调用

$id = $_GET['id'];

if($id>0){
$re1s = $db->query("select * from {$prefix}_weixin_article where id=$id");
$re1r = $db->getarray($re1s);
if($re1r['title']){

if(empty($re1r['islink'])){
Header("Location: ".$re1r['wx_path']); 
}else{
$url=empty($re1r['url'])?$root:$re1r['url'];
Header("Location: ".$url);
}
}else{
die("<center>文章可能已被删除</center>");
}
}else{
die("<center>文章可能已被删除</center>");
}
?>