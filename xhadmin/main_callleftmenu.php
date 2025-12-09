<?php
/**
 * 后台框架点击收缩界面
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-04-19
 */
require_once('../include/config.php'); // 调用配置文件
require_once('../include/db_mysql.php'); // 调用数据库类
require_once('../include/common.inc.php'); // 调用公共配置文件
//require_once('../include/function.php'); // 调用函数库文件
require_once('../include/colib/Smarty.class.php'); // 调用Smarty模板处理程序
require_once("../include/smarty_adminc_con.php"); // 调用smarty配置文件
require_once('purview.php'); // 后台安全权限文件

/**
 +-------------------------------------------------------------------
 * 调用模板文件
 +-------------------------------------------------------------------
 */
$smarty->display('skins/'.$b_skins.'/main_callleftmenu.html');
?>