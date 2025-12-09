<?php
/* Smarty version 3.1.33, created on 2020-05-28 20:17:15
  from '/wwwroot/xuanhao.com/skins/default/m/4/webacc.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ecfabcb0c8e00_11276991',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3880175c09a2ae3dcacd9da78a5a123a3fa1fb9b' => 
    array (
      0 => '/wwwroot/xuanhao.com/skins/default/m/4/webacc.html',
      1 => 1584429070,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:m/4/common/script.html' => 1,
    'file:m/4/common/bottom.html' => 1,
  ),
),false)) {
function content_5ecfabcb0c8e00_11276991 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html>



<html>



<head>



<meta charset="utf-8">



<meta http-equiv="X-UA-Compatible" content="IE=Edge，chrome=1">



<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">



    <title><?php echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['truename'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['name'] : $tmp);?>
</title>



    <meta name="keywords" content="<?php echo $_smarty_tpl->tpl_vars['setup']->value['key'];?>
" />



    <meta name="description" content="<?php echo $_smarty_tpl->tpl_vars['setup']->value['other'];?>
"/>



<?php $_smarty_tpl->_subTemplateRender("file:m/4/common/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>



</head>



<body id="g_body">







<div class="Header">



<div class="nav-btn" style="width:10%; float:left;"><div class="ub-img1 ico_left"></div></div>



官方账户<div class="nav-btn" style="width:10%; float:right;"></div>



</div>







<Br><Br><Br>



<?php echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['webacc'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['webacc'] : $tmp);?>





<?php $_smarty_tpl->_subTemplateRender("file:m/4/common/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>



</body>



</html>
<style>

body img{ max-width:100%;}
</style>

<?php }
}
