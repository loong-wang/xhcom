<?php
/* Smarty version 3.1.33, created on 2020-03-14 11:59:38
  from '/wwwroot/91yffs.com/adminc/skins/default/zt_confirm.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5e6c56aadb7fe3_10588157',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '633e9f15f3915edf333a78702472b2d33701198e' => 
    array (
      0 => '/wwwroot/91yffs.com/adminc/skins/default/zt_confirm.html',
      1 => 1563526725,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5e6c56aadb7fe3_10588157 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML><HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</HEAD>
<BODY BGCOLOR=#FFFFFF LEFTMARGIN=0 TOPMARGIN=0>

<form action="<?php echo $_smarty_tpl->tpl_vars['action']->value;?>
" method="post">
<div class="container-fluid">
				<div class="jumbotron clearfix alert alert-success">
			<div class="row">
				<div class="col-xs-12 col-sm-3 col-lg-2">
					<i class="fa fa-5x fa-check-circle"></i>
				</div>
				<div class="col-xs-12 col-sm-8 col-md-9 col-lg-10">
										<h2></h2>
					<p><?php echo $_smarty_tpl->tpl_vars['message']->value;?>
</p>
<div class="form-group">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
<input name="Submit3" type="button"  class="btn btn-danger" onClick="javascript:history.go(-1)" value="取消并返回">
</div>
									</div>
					</div>
		</div>
</div>
</form>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML><?php }
}
