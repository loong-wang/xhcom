<?php
/*
	More & Original PHP Framwork
	Copyright (c) 2007 - 2008 IsMole Inc.

	$Id: 2008-05-01 05:32:47Z aming $
*/


require_once(dirname(__FILE__).'/../../include/config.php');
require_once(dirname(__FILE__).'/../../include/db_mysql.php');
require_once(dirname(__FILE__).'/../../include/common.inc.php');
$language=isset($_REQUEST['lang'])?'cn':$_REQUEST['lang'];
if($language) require_once(dirname(__FILE__).'/../../language/system/'.$language.'.php');


//note MySQL的主机地址，通常为localhost
$dbHost = $db_hostname;

//note 系统使用的MySQL的数据库名，比如project_moophp
$dbName = $db_database;

//note MySQL的用户名
$dbUser = $db_username;

//note MySQL的用户名对应的密码
$dbPasswd = $db_password;

//note MySQL表前缀
$tablePre = $prefix.'_moo_';
$secCode = 1;//是否开启验证码功能0为关闭，1为开启
if($_POST['fid']==14) $secCode = 0;
//note 此程序访问地址,末尾不要加/
$root="http://".$_SERVER['HTTP_HOST'];
$siteUrl = $root."/".ADMINURL;


//note:以下内容一般无需修改
//note MySQL数据库字符集
$dbCharset = 'utf-8';
//note 是否为持续链接
$dbPconnect = 0;
$charset = 'utf-8';
$db = MooAutoLoad('MooMySQL');
$db->connect($dbHost, $dbUser, $dbPasswd, $dbName, $dbPconnect, $dbCharset);
//加载常用函数库
require_once('Global.function.php');