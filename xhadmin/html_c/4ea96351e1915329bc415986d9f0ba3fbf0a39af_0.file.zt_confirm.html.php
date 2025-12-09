<?php
/* Smarty version 3.1.33, created on 2019-07-05 09:13:30
  from '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_confirm.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d1ea43a7ced12_65977680',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '4ea96351e1915329bc415986d9f0ba3fbf0a39af' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_confirm.html',
      1 => 1562054058,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5d1ea43a7ced12_65977680 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML><HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>巨腾信息科技有限公司管理平台</TITLE>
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
