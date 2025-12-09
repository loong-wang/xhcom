<?php
/**
 * Smarty配置文件
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author 梨子 http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.0 2006-12-21
 */


$smarty = new SmartyBC();
$smarty->template_dir = '';
$smarty->compile_dir = 'html_c/';
$smarty->cache_dir = 'cache/';
$smarty->left_delimiter = "<!--{";
$smarty->right_delimiter = "}-->";
//$smarty->security = false; // 是否开启安全模式
//$smarty->force_compile = true;
$smarty->cache_lifetime = 0;
$smarty->caching = false;
$smarty->debugging = false;
?>