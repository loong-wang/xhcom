<?php
/**
 * 左侧菜单底部快捷菜单
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-04-19
 */
require_once('purview.php'); // 后台安全权限文件

/**
 +-------------------------------------------------------------------
 * 调用模板文件
 +-------------------------------------------------------------------
 */ 
$smarty->display('skins/'.$b_skins.'/menu_bottom.html');
?>