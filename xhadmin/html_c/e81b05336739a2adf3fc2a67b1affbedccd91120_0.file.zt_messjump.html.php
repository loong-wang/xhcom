<?php
/* Smarty version 3.1.33, created on 2020-03-17 15:34:59
  from '/file/wwwroot/lh/adminc/skins/default/zt_messjump.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5e707da3e8c028_97800567',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e81b05336739a2adf3fc2a67b1affbedccd91120' => 
    array (
      0 => '/file/wwwroot/lh/adminc/skins/default/zt_messjump.html',
      1 => 1584428798,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5e707da3e8c028_97800567 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML><HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</HEAD>
<BODY BGCOLOR=#FFFFFF LEFTMARGIN=0 TOPMARGIN=0>


<div class="container-fluid">
				<div class="jumbotron clearfix <?php echo (($tmp = @$_smarty_tpl->tpl_vars['type']->value)===null||$tmp==='' ? 'alert-success' : $tmp);?>
">
			<div class="row">
				<div class="col-xs-12 col-sm-3 col-lg-2">
					<i class="fa fa-5x fa-check-circle"></i>
				</div>
				<div class="col-xs-12 col-sm-8 col-md-9 col-lg-10">
										<h2></h2>
					<p><?php echo $_smarty_tpl->tpl_vars['message']->value;?>
</p>
<p><a <?php if ($_smarty_tpl->tpl_vars['type']->value != '') {?>target="_top"<?php }?> href="<?php echo $_smarty_tpl->tpl_vars['jumpurl']->value;?>
">如果你的浏览器没有自动跳转，请点击此链接</a></p>
					<?php echo '<script'; ?>
 type="text/javascript">
						setTimeout(function () {
<?php if ($_smarty_tpl->tpl_vars['type']->value != '') {?>top.<?php }?>location.href = "<?php echo $_smarty_tpl->tpl_vars['jumpurl']->value;?>
";
						}, 3000);
					<?php echo '</script'; ?>
>
									</div>
					</div>
		</div>
</div>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML><?php }
}
