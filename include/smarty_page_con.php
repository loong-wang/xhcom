<?php
/**
 * Smarty page 页配置文件
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author 梨子 http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2008-01-19
 */
require_once("colib/Smarty.class.php"); // 调用smarty代码
$smarty = new SmartyBC();
$smarty->template_dir = '';
$smarty->compile_dir = 'html_c/';
$smarty->cache_dir = 'cache/';
$smarty->left_delimiter = "<!--{";
$smarty->right_delimiter = "}-->";
$smarty->security = false; // 是否开启安全模式

if (empty($setup['cache_page'])) { // 未开启缓存
	$smarty->cache_lifetime = 0;
	$smarty->caching = false;
} else {
	$smarty->cache_lifetime = $setup['cache_page'];
	$smarty->caching = true;
}
?>