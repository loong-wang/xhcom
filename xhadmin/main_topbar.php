<?php
/**
 * 后台TOP文件
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-04-19
 */
require_once('purview.php'); // 后台安全权限文件
require_once('../include/function.php'); // 调用函数库

/**
 +-------------------------------------------------------------------
 * 主体处理程序 
 +-------------------------------------------------------------------
 * 
 +-------------------------------------------------------------------
 */

// 权限管理
$groupid = $_SESSION['groupid'];
$re1s = $db->query("select * from {$prefix}_groups where id = '$groupid'");
$re1r = $db->getarray($re1s);
$viewlist = smarrayall($re1r);
$smarty->assign('purview', $viewlist); // 定义显示数组

/**
 +-------------------------------------------------------------------
 * 调用模板文件
 +-------------------------------------------------------------------
 */ 
$smarty->display('skins/'.$b_skins.'/main_topbar.html');
?>