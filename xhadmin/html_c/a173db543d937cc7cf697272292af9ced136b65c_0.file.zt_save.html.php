<?php
/* Smarty version 3.1.33, created on 2019-07-20 13:39:00
  from '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_save.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d32a8f4696654_65064289',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a173db543d937cc7cf697272292af9ced136b65c' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_save.html',
      1 => 1563526727,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5d32a8f4696654_65064289 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</HEAD>
<BODY >



<div class="col-xs-12 col-lg-10">
										<ul class="nav nav-tabs">
		<li class="active"><a href="javascript:;;"><i class="icon-user"></i> 防护设置</a></li>	</ul>
<div class="main">
<form id="defaultForm" name="setupsave" method="post" action="save.php?act=setupsave" enctype="multipart/form-data">
<div class="panel panel-default">
			<div class="panel-heading">
				右键屏敝
			</div>	
<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">开启功能</label>
<div class="col-sm-9 col-xs-12">
<select name="defent_right"  id="defent_right" class="form-control">
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['defent_right'] == 1) {?>selected="selected"<?php }?>>是</option>
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['defent_right'] == 0) {?>selected="selected"<?php }?>>否</option>
</select>
<span class="help-block"></span>
</div>
</div>
</div>
</div>



<div class="panel panel-default">
			<div class="panel-heading">
				图片资源防盗
			</div>	
<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">开启功能</label>
<div class="col-sm-9 col-xs-12">
<select name="defent_other"  id="defent_other" class="form-control">
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['defent_other'] == 1) {?>selected="selected"<?php }?>>是</option>
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['defent_other'] == 0) {?>selected="selected"<?php }?>>否</option>
</select>
<span class="help-block"></span>
</div>
</div>
</div>





<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">域名白名单</label>
<div class="col-sm-9 col-xs-12">
<textarea id="defent_other_domain" style="height:150px;" name="defent_other_domain" class="form-control" cols="60"><?php echo $_smarty_tpl->tpl_vars['edit']->value['defent_other_domain'];?>
</textarea>
<span class="help-block">如www.020jt.com，一行一个</span>
</div>
</div>
</div>



</div>



<div class="form-group">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
<input type="hidden" name="token" value="56fde7ce" />
</div>





</form>
</div>
</div>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML><?php }
}
