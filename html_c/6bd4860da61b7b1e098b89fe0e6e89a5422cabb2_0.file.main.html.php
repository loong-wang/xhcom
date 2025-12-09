<?php
/* Smarty version 3.1.33, created on 2020-05-27 14:10:40
  from '/wwwroot/xuanhao.com/skins/default/main.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ece0460f0c108_31617021',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6bd4860da61b7b1e098b89fe0e6e89a5422cabb2' => 
    array (
      0 => '/wwwroot/xuanhao.com/skins/default/main.html',
      1 => 1589947209,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:moudel/system/wxshare.html' => 1,
    'file:webse/common/top.html' => 1,
    'file:webse/common/here.html' => 1,
    'file:webse/common/left.html' => 1,
    'file:webse/common/bottom.html' => 1,
  ),
),false)) {
function content_5ece0460f0c108_31617021 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="renderer" content="webkit" />
<title><?php echo (($tmp = @(($tmp = @(($tmp = @$_smarty_tpl->tpl_vars['view']->value['seo_title'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['view']->value['title'] : $tmp))===null||$tmp==='' ? $_smarty_tpl->tpl_vars['minfo']->value['seo_title'] : $tmp))===null||$tmp==='' ? $_smarty_tpl->tpl_vars['minfo']->value['title'] : $tmp);?>
-<?php if ($_smarty_tpl->tpl_vars['shucity']->value) {
echo $_smarty_tpl->tpl_vars['shucity']->value;
}
echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['truename'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['name'] : $tmp);?>
</title>
<meta name="keywords" content="<?php echo (($tmp = @(($tmp = @$_smarty_tpl->tpl_vars['view']->value['seo_keyword'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['minfo']->value['seo_keyword'] : $tmp))===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['key'] : $tmp);?>
" />
<meta name="description" content="<?php echo (($tmp = @(($tmp = @$_smarty_tpl->tpl_vars['view']->value['seo_desc'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['minfo']->value['seo_desc'] : $tmp))===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['other'] : $tmp);?>
"/>
<link href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/fontawesome/css/fontawesome.css" rel="stylesheet" type="text/css" />
<link href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/fontawesome/css/all.css" rel="stylesheet" type="text/css" />
<link href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/statics/style/global.css" rel="stylesheet" type="text/css" />
<link href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/scssapi/?tar=webse/scss/commons.scss" rel="stylesheet" type="text/css" />
<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/statics/js/jquery.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/statics/js/public.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/statics/js/tab.js"><?php echo '</script'; ?>
>
<meta name="robots" contect="all"/>
<?php if ($_smarty_tpl->tpl_vars['setup']->value['sha_actvie']) {
$_smarty_tpl->_subTemplateRender("file:moudel/system/wxshare.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('defpic'=>(($_smarty_tpl->tpl_vars['root']->value).('/upload/system/')).($_smarty_tpl->tpl_vars['setup']->value['sha_logo'])), 0, false);
}?>
</head>

<body>
<?php $_smarty_tpl->_subTemplateRender("file:webse/common/top.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
if ($_smarty_tpl->tpl_vars['act']->value == 'list') {
ob_start();
$_smarty_tpl->_subTemplateRender($_smarty_tpl->tpl_vars['minfo']->value['extend'], $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
$_smarty_tpl->assign('content', ob_get_clean());
}
if ($_smarty_tpl->tpl_vars['act']->value == 'page') {
ob_start();
$_smarty_tpl->_subTemplateRender($_smarty_tpl->tpl_vars['minfo']->value['pagepage'], $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
$_smarty_tpl->assign('content', ob_get_clean());
}?>
	
<div class="c-main">
<div class="cBox">
<div class="mainpage">

<div class="c-right">
<?php $_smarty_tpl->_subTemplateRender("file:webse/common/here.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
echo $_smarty_tpl->tpl_vars['content']->value;?>

</div>
<?php $_smarty_tpl->_subTemplateRender("file:webse/common/left.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</div>

</div></div>


<?php $_smarty_tpl->_subTemplateRender("file:webse/common/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

</body>

</html><?php }
}
