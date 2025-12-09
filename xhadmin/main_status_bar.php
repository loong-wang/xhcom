<?php
/**
 * 后台页脚
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-04-19
 */
require_once('purview.php'); // 后台安全权限文件

$time = date("Y-m-d", time());
$smarty->assign('time', $time); // 管理员身份
/**
 +-------------------------------------------------------------------
 * 调用模板文件
 +-------------------------------------------------------------------
 */ 
$smarty->display('skins/'.$b_skins.'/main_status_bar.html');
?>