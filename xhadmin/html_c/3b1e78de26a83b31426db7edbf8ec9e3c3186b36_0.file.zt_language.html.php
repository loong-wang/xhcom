<?php
/* Smarty version 3.1.33, created on 2019-07-21 18:20:21
  from '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_language.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d343c6589e599_33806177',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3b1e78de26a83b31426db7edbf8ec9e3c3186b36' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_language.html',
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
function content_5d343c6589e599_33806177 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<!--根据用户选择是否调用可视化代码库-->
<?php if ($_smarty_tpl->tpl_vars['html']->value == 1 || $_smarty_tpl->tpl_vars['html']->value == 2) {
echo '<script'; ?>
 language="javascript" src="../include/fckeditor/fckeditor.js"><?php echo '</script'; ?>
>
<?php }?>
<SCRIPT language=JavaScript>
<!--
function check() {
	if (document.create.cn_title.value=="" && document.create.tk_title.value=="" && document.create.en_title.value=="") {
		alert("请输入关于我们标题！");
		//document.create.title.focus();
		return false;
	}
}

function echeck() {
	if (document.create.cn_title.value=="" && document.create.tk_title.value=="" && document.create.en_title.value=="") {
		alert("请输入关于我们标题！");
		//document.edit.title.focus();
		return false;
	}
}

function CheckAll(form){
	for (var i=0;i<form.elements.length-5;i++){
		var e = form.elements[i];
		e.checked == true ? e.checked = false : e.checked = true;
	}
}
-->
</SCRIPT>
</HEAD>
<BODY>
<div class="col-xs-12 col-lg-10">

<FORM name="choose" action="" method="post" id="defaultForm">
<input name="act" type="hidden" id="act" value="list">
<input name="ser" type="hidden" id="ser" value="1">
<div class="panel panel-info">
<div class="panel-heading">选择语言字目</div>
<div class="panel-body">
<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">语言类型</label>
<div class="col-sm-3">
<select class="form-control" name="lang_file" id="lang_file" >
<?php if ($_smarty_tpl->tpl_vars['cn']->value == 1) {?><option value="cn" <?php if ($_smarty_tpl->tpl_vars['lang_file']->value == 'cn') {?>selected="selected"<?php }?>><?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
文版</option><?php }
if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?><option value="tk" <?php if ($_smarty_tpl->tpl_vars['lang_file']->value == 'tk') {?>selected="selected"<?php }?>><?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
文版</option><?php }
if ($_smarty_tpl->tpl_vars['en']->value == 1) {?><option value="en" <?php if ($_smarty_tpl->tpl_vars['lang_file']->value == 'en') {?>selected="selected"<?php }?>><?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
文版</option><?php }?>

<?php if ($_smarty_tpl->tpl_vars['setup']->value['phone']) {
if ($_smarty_tpl->tpl_vars['cn']->value == 1) {?><option value="m/cn" <?php if ($_smarty_tpl->tpl_vars['lang_file']->value == 'm/cn') {?>selected="selected"<?php }?>><?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
文版(手机)</option><?php }
if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?><option value="m/tk" <?php if ($_smarty_tpl->tpl_vars['lang_file']->value == 'm/tk') {?>selected="selected"<?php }?>><?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
文版(手机)</option><?php }
if ($_smarty_tpl->tpl_vars['en']->value == 1) {?><option value="m/en" <?php if ($_smarty_tpl->tpl_vars['lang_file']->value == 'm/en') {?>selected="selected"<?php }?>><?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
文版(手机)</option><?php }
}?>
</select>	
</div>
</div>








<div class="form-group clearfix">

<label class="col-xs-12 col-sm-3 col-md-2 control-label">搜索关键词</label>
<div class="col-sm-6 col-lg-8 col-xs-12">
<input name="keyword" type="text" class="form-control" value="<?php echo $_smarty_tpl->tpl_vars['keyword']->value;?>
" placeholder="请输入搜索关键词"  data-rule-required="true" data-msg-required="请输入搜索关键词" >
</div>
<div class="pull-right col-xs-12 col-sm-3 col-lg-2"><button class="btn btn-default"><i class="fa fa-search"></i> 搜索</button></div>
</div>
</div>
</div>
</FORM>



<form action="" method="post">
<input type="hidden" name="act" value="edit" />
<input type="hidden" name="file_path" value="<?php echo $_smarty_tpl->tpl_vars['file_path']->value;?>
" />
<input type="hidden" name="keyword" value="<?php echo $_smarty_tpl->tpl_vars['keyword']->value;?>
" />
<input type="hidden" name="lang_file" value="<?php echo $_smarty_tpl->tpl_vars['lang_file']->value;?>
" />
<div class="cleatfix">
			<div class="panel panel-info">
		<div class="panel-heading">语言项名称</div>
		<div class="panel-body">
<div class="table-responsive panel-body">
<table class="table table-hover">
					<thead>
						<tr>
							<th class="row-hover">标识<i></i></th>
							<th style="width:410px;">语言项值<i></i></th>
						</tr>
			</thead>
					<tbody>
<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['language_arr']->value, 'list');
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['list']->value) {
?>
 <tr>
<td><?php echo $_smarty_tpl->tpl_vars['list']->value['item_id'];?>
<input type="hidden" name="item_id[]" value="<?php echo $_smarty_tpl->tpl_vars['list']->value['item_id'];?>
" /></td>
<td><input class="form-control" type="text" name="item_content[]" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['list']->value['item_content'], ENT_QUOTES, 'UTF-8', true);?>
" size="60" /><input type="hidden" name="item[]" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['list']->value['item'], ENT_QUOTES, 'UTF-8', true);?>
" size="60"/></td>
</tr>
<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>			
</tbody>
				</table>
			</div>
</div>
</div></div>
<input type="submit" class="btn btn-primary col-lg-1" value="确认修改" /> 
<input type="reset" class="btn btn-danger" value="重置" /> 
</form>
</div>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

</BODY></HTML><?php }
}
