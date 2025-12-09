<?php
/**
 * Smarty配置文件
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author 梨子 http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.0 2006-12-21
 */
require_once("colib/Smarty.class.php"); // 调用smarty代码

$smarty = new SmartyBC();
$smarty->template_dir = '';
$smarty->compile_dir = dirname(__FILE__).'/../html_c/';
$smarty->cache_dir = dirname(__FILE__).'/../cache/';
$smarty->left_delimiter = "<!--{";
$smarty->right_delimiter = "}-->";
//$smarty->security = false; // 是否开启安全模式
//$smarty->force_compile = true;
$smarty->debugging = false;


if (empty($setup['cache'])) { // 未开启缓存
	$smarty->cache_lifetime = 0;
	$smarty->caching = false;
} else {
	$smarty->cache_lifetime = $setup['cache'];
	$smarty->caching = true;
}
?>