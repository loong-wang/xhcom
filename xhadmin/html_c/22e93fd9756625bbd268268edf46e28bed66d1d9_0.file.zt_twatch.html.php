<?php
/* Smarty version 3.1.33, created on 2019-07-05 10:55:22
  from '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_twatch.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d1ebc1ad34523_08814376',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '22e93fd9756625bbd268268edf46e28bed66d1d9' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_twatch.html',
      1 => 1562055039,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5d1ebc1ad34523_08814376 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>巨腾信息科技有限公司管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</HEAD>
<BODY >



<div class="col-xs-12 col-lg-10">
										<ul class="nav nav-tabs">
		<li class="active"><a href="javascript:;;"><i class="icon-user"></i> 统计设置</a></li>	</ul>
<div class="main">
<form id="defaultForm" name="setupsave" method="post" action="twatch.php?act=setupsave" enctype="multipart/form-data">
		<div class="panel panel-default">
			<div class="panel-heading">
				常用配置编辑
			</div>

			
			
			
<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">开启统计</label>
<div class="col-sm-9 col-xs-12">
<select name="status_open"  id="status_open" class="form-control">
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['status_open'] == 1) {?>selected="selected"<?php }?>>是</option>
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['status_open'] == 0) {?>selected="selected"<?php }?>>否</option>
</select>
<span class="help-block"></span>
</div>
</div>
</div>





<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">统计系统</label>
<div class="col-sm-9 col-xs-12">
<select name="status_type"  id="status_type" class="form-control" onchange="panleshow(this);">
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['status_type'] == 1) {?>selected="selected"<?php }?>>本系统</option>
<option value="2" <?php if ($_smarty_tpl->tpl_vars['edit']->value['status_type'] == 2) {?>selected="selected"<?php }?>>第三方</option>
</select>
<span class="help-block"></span>
</div>
</div>
</div>



<?php echo '<script'; ?>
 language="javascript">
function panleshow(obj){
val=$(obj).find("option:selected").val();
if(val==1){
$("#party_panle").addClass('hide');
}else{
$("#party_panle").removeClass('hide');
}
}
<?php echo '</script'; ?>
>


<div id="party_panle" class="<?php if ($_smarty_tpl->tpl_vars['edit']->value['status_type'] == '1') {?>hide<?php }?>">

<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">第三方统计代码</label>
<div class="col-sm-9 col-xs-12">
<textarea id="status_code" style="height:150px;" name="status_code" class="form-control" cols="60"><?php echo $_smarty_tpl->tpl_vars['edit']->value['status_code'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
</div>


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">第三方备注信息</label>
<div class="col-sm-9 col-xs-12">
<textarea id="status_notice" style="height:150px;" name="status_notice" class="form-control" cols="60"><?php echo $_smarty_tpl->tpl_vars['edit']->value['status_notice'];?>
</textarea>
<span class="help-block"></span>
</div>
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
