<?php
/* Smarty version 3.1.33, created on 2020-06-19 17:05:20
  from '/wwwroot/xuanhao.com/skins/default/addcart.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5eec7fd06b49c8_34788243',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'd72050af7ae66342160362f108275e97d9eb16d0' => 
    array (
      0 => '/wwwroot/xuanhao.com/skins/default/addcart.html',
      1 => 1592557519,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:moudel/system/wxshare.html' => 1,
    'file:webse/common/top.html' => 1,
    'file:webse/common/orderform.html' => 1,
    'file:webse/common/left.html' => 1,
    'file:webse/common/bottom.html' => 1,
  ),
),false)) {
function content_5eec7fd06b49c8_34788243 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="renderer" content="webkit" />
<title><?php if ($_smarty_tpl->tpl_vars['shucity']->value) {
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
<link href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/statics/style/Fytx_Tips.css" rel="stylesheet" type="text/css" />
<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/statics/js/Fytx_Tips_Config.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/statics/js/Fytx_Tips.js"><?php echo '</script'; ?>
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

<div id="formele" class="listright" style="margin-top: 5px;">
        <ul class="inline t1">
          <li style="text-align:left;"><strong>我的购物车</strong></li>
        </ul>

<Br />
<table style="width:96% !important;" border="0" cellspacing="0" cellpadding="0" class="formTable-n" align="center">
  <tr style="border-top:1px solid #EBEBEB;border-bottom:1px solid #EBEBEB; background:#F5F5F5;">
    <td>号码</td>
    <td>归属地</td>
    <td>运营商</td>
    <td>售价</td>
    <td>话费</td>
    <td>总价</td>
    <td>删除</td>
  </tr>
<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['shoppingcart']->value['data'], 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>
  <tr style="border-top:1px solid #EBEBEB;border-bottom:1px solid #EBEBEB;">
    <td><a target="_blank" href="<?php echo $_smarty_tpl->tpl_vars['newview']->value['myurl'];?>
"><?php echo $_smarty_tpl->tpl_vars['newview']->value['truemobile'];?>
</a></td>
    <td><?php echo $_smarty_tpl->tpl_vars['newview']->value['area'];?>
</td>
    <td><?php echo $_smarty_tpl->tpl_vars['newview']->value['company'];?>
</td>
    <td><?php echo $_smarty_tpl->tpl_vars['newview']->value['price1'];?>
</td>
    <td><?php echo $_smarty_tpl->tpl_vars['newview']->value['price3'];?>
</td>
    <td style="color:#c00;" ><?php echo $_smarty_tpl->tpl_vars['newview']->value['priceall'];?>
</td>
    <td><i class="fa fa-trash " style="color:#c00;" aria-hidden="true"></i> <a href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/addcart.php?act=del&id=<?php echo $_smarty_tpl->tpl_vars['newview']->value['id'];?>
">删除</a></td>
  </tr>
<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
  <tr style="border-bottom:1px solid #EBEBEB; background:#F5F5F5;">
    <td colspan="7">
	数量：<span style="color:#c00;"><?php echo $_smarty_tpl->tpl_vars['shoppingcart']->value['count'];?>
</span> 金额合计：<span style="color:#c00;"><?php echo $_smarty_tpl->tpl_vars['shoppingcart']->value['money'];?>
</span>元  
	<input style="width:auto; float:none;" type="button" value="继续选号" class="buynow" onclick="location.href='<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
'" /> 
	<input style="width:auto; float:none;" type="button" value="清空购物车" class="addcart" onclick="location.href='<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/addcart.php?act=clearall'" />
	</td>
  </tr>
</table>
<Br />
<?php $_smarty_tpl->_subTemplateRender("file:webse/common/orderform.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('mobile'=>$_smarty_tpl->tpl_vars['shoppingcart']->value['mobs']), 0, false);
?>

						
						
</div>
	  
	  
	  
</div>

<?php $_smarty_tpl->_subTemplateRender("file:webse/common/left.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('mod'=>"view"), 0, false);
?>
</div>

</div></div>
<?php $_smarty_tpl->_subTemplateRender("file:webse/common/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

</body>

</html><?php }
}
