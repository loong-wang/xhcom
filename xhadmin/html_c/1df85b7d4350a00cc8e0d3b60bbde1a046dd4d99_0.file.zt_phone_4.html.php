<?php
/* Smarty version 3.1.33, created on 2019-07-20 13:38:25
  from '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_phone_4.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d32a8d19a8aa4_48329257',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '1df85b7d4350a00cc8e0d3b60bbde1a046dd4d99' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_phone_4.html',
      1 => 1563526726,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:model/uploadfile.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5d32a8d19a8aa4_48329257 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
echo '<script'; ?>
 language="javascript" src="../include/fckeditor/fckeditor.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 language="javascript" src="js/jquery-1.83.js"><?php echo '</script'; ?>
>

</HEAD>
<BODY>

<div class="col-xs-12 col-lg-10">
<TABLE WIDTH=98% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
<TR>
    <TD HEIGHT=6></TD>
  </TR>
</TABLE>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "setup") {?>




<form id="defaultForm" name="setupsave" method="post" action="phone.php?act=setupsave" enctype="multipart/form-data">
<div class="panel panel-default">
<div class="panel-heading">通用设置</div>
<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">Logo设置：</label>
<?php $_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>"logo",'showpic'=>true), 0, false);
?>
</div>

<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">主体颜色：</label>
<div class="col-sm-9 col-xs-12">
<input name="color" type="text" class="form-control" id="color" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['color'];?>
" />
<span class="help-block">上下栏目和背景色，注意是16进制，如：#333901</span>
</div>
</div>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">强制竖屏：</label>
<div class="col-sm-9 col-xs-12">
<select name="isvar"  class="form-control" id="isvar">
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['isvar'] == 1) {?>selected="selected"<?php }?>>是</option>
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['isvar'] == 0) {?>selected="selected"<?php }?>>否</option>
</select>
<span class="help-block">改变该项设置后，请重新进入后台</span>
</div>
</div>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">拨号号码：</label>
<div class="col-sm-9 col-xs-12">
<input name="number" type="text" class="form-control" id="number" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['number'];?>
" data-rule-required="true" data-msg-required="请输入拨号号码" />
<span class="help-block">如：020-82568945</span>
</div>
</div>


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">短讯号码：</label>
<div class="col-sm-9 col-xs-12">
<input name="sms" type="text" class="form-control" id="sms" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['sms'];?>
" data-rule-required="true" data-msg-required="请输入短讯号码" />
<span class="help-block">如：13700009999</span>
</div>
</div>


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">栏目同步：</label>
<div class="col-sm-9 col-xs-12">
<table class="table table-hover">
<tbody>
<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['product_dir_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<tr>
<td class="text-left"><div style="height:30px;line-height:30px"><input name="applyto[]" value="<?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
" id="cb_<?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
" type="checkbox" onclick="downup(this);"> <?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['cn_title'];?>
</div></td>
</tr>


<?php
$__section_loop2_1_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist']) ? count($_loop) : max(0, (int) $_loop));
$__section_loop2_1_total = $__section_loop2_1_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop2'] = new Smarty_Variable(array());
if ($__section_loop2_1_total !== 0) {
for ($__section_loop2_1_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] = 0; $__section_loop2_1_iteration <= $__section_loop2_1_total; $__section_loop2_1_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']++){
?>
							<tr>
				
					<td class="text-left"><div style="padding-left:50px;height:30px;line-height:30px;background:url('./resource/images/bg_repno.gif') no-repeat -245px -545px;"><input   name="applyto[]" value="<?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['id'];?>
" id="cb_<?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
_<?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['id'];?>
" type="checkbox"  onclick="downup(this);"> <?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['cn_title'];?>
</div></td>
				
				</tr>
<?php
$__section_loop3_2_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['dlist']) ? count($_loop) : max(0, (int) $_loop));
$__section_loop3_2_total = $__section_loop3_2_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop3'] = new Smarty_Variable(array());
if ($__section_loop3_2_total !== 0) {
for ($__section_loop3_2_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index'] = 0; $__section_loop3_2_iteration <= $__section_loop3_2_total; $__section_loop3_2_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index']++){
?>
							<tr>
					<td class="text-left"><div style="padding-left:80px;height:30px;line-height:30px;background:url('./resource/images/bg_repno.gif') no-repeat -225px -545px;"><input   value="<?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index'] : null)]['id'];?>
"  name="applyto[]" id="cb_<?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
_<?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['id'];?>
_<?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index'] : null)]['id'];?>
" type="checkbox"  onclick="downup(this);" > <?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index'] : null)]['cn_title'];?>
</div></td>
				</tr>
<?php
$__section_loop4_3_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index'] : null)]['dlist']) ? count($_loop) : max(0, (int) $_loop));
$__section_loop4_3_total = $__section_loop4_3_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop4'] = new Smarty_Variable(array());
if ($__section_loop4_3_total !== 0) {
for ($__section_loop4_3_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop4']->value['index'] = 0; $__section_loop4_3_iteration <= $__section_loop4_3_total; $__section_loop4_3_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop4']->value['index']++){
?>
<tr>
					
<td class="text-left"><div style="padding-left:100px;height:30px;line-height:30px;background:url('./resource/images/bg_repno.gif') no-repeat -205px -545px;"><input value="<?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop4']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop4']->value['index'] : null)]['id'];?>
"  name="applyto[]" id="cb_<?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
_<?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['id'];?>
_<?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index'] : null)]['id'];?>
_<?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop4']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop4']->value['index'] : null)]['id'];?>
" type="checkbox"> <?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop4']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop4']->value['index'] : null)]['cn_title'];?>
</div></td>
</tr>
<?php
}
}
?>	
<?php
}
}
}
}
}
}
?>
</tbody>
</table>
<span class="help-block"></span>
</div>
</div>
</div></div>
<div class="form-group">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
<input type="reset" class="btn btn-danger" value="重置" /> 
</div>
</form>	


<div class="input-group clearfix form-group">
<a class="btn btn-primary" href="phone.php?act=create"><i class="fa fa-plus"></i> 添加首页模块</a>
</div>
<div class="cleatfix clearfix">
			<div class="panel panel-info">
		<div class="panel-heading">首页设置</div>
		<div class="panel-body">
<div class="table-responsive panel-body">
<table class="table table-hover">
					<thead>
						<tr>
							<th class="row-hover">模块<i></i></th>
							<th style="width:210px;">新闻条目<i></i></th>
							<th style="width:50px;">排序<i></i></th>
							<th style="width:100px;">显示</th>
							<th style="width:100px;">操作</th>
						</tr>


		
		
			</thead>
					<tbody>
<?php
$__section_loop_4_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['phone_index']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_4_total = $__section_loop_4_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_4_total !== 0) {
for ($__section_loop_4_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_4_iteration <= $__section_loop_4_total; $__section_loop_4_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<tr>
<td><?php echo $_smarty_tpl->tpl_vars['phone_index']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['cn_title'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['phone_index']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['number'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['phone_index']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['compositor'];?>
</td>
<td><?php if ($_smarty_tpl->tpl_vars['phone_index']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['available'] == 1) {?><img src="skins/default/images/check_inline.gif" width="12" height="14" border="0" /><?php } else { ?><img src="skins/default/images/decline_inline.gif" width="12" height="14" /><?php }?></td>

<td class="manage-menu"><a href="phone.php?act=create&id=<?php echo $_smarty_tpl->tpl_vars['phone_index']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
">编辑</a> <a href="phone.php?act=delconfirm&id=<?php echo $_smarty_tpl->tpl_vars['phone_index']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
">删除</a></td>
</tr>
<?php
}
}
?>
				
</tbody>
				</table>
			</div>
</div>
</div></div>
<?php }?>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "create") {?>
<ul class="nav nav-tabs">
<li class="active"><a href="phone.php?act=setup">返回管理</a></li>
</ul>


<form id="defaultForm" name="edit" enctype="multipart/form-data" method="post" action="phone.php?act=phonesave">
<input name="id" type="hidden" id="id" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['id'];?>
" />
<div class="panel panel-default">
<div class="panel-heading">首页设置</div>
<div class="panel-body">


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="cn_title" type="text" class="form-control" id="cn_title"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_title'];?>
" data-rule-required="true" data-msg-required="请输入标题"  />
<span class="help-block"></span>
</div>
</div>

<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="tk_title" type="text" class="form-control" id="tk_title"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_title'];?>
" data-rule-required="true" data-msg-required="请输入标题"  />
<span class="help-block"></span>
</div>
</div>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="en_title" type="text" class="form-control" id="en_title" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_title'];?>
" data-rule-required="true" data-msg-required="请输入标题"  />
<span class="help-block"></span>
</div>
</div>
<?php }?>


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">调用静态模块</label>
<div class="col-sm-9 col-xs-12">
<select name="moudel_open"  id="moudel_open" class="form-control" onchange="panleshow(this);">
<option value="0" >否</option>
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['moudel']) {?>selected="selected"<?php }?>>是</option>
</select>
<span class="help-block"></span>
</div>
</div>

<div id="party_panle" class="<?php if (!$_smarty_tpl->tpl_vars['edit']->value['moudel']) {?>hide<?php }?>">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">选择模块</label>
<div class="col-sm-9 col-xs-12">
<select name="moudel"  class="form-control" id="available">
<?php
$__section_loop_5_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['row']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_5_total = $__section_loop_5_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_5_total !== 0) {
for ($__section_loop_5_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_5_iteration <= $__section_loop_5_total; $__section_loop_5_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>  
<option <?php if ($_smarty_tpl->tpl_vars['row']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)] == $_smarty_tpl->tpl_vars['edit']->value['moudel']) {?>selected="selected"<?php }?> value="<?php echo $_smarty_tpl->tpl_vars['row']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)];?>
"><?php echo $_smarty_tpl->tpl_vars['row']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)];?>
</option>
<?php
}
}
?>
</select>
<span class="help-block"></span>
</div>
</div>
</div>


<div id="thissystem" class="<?php if ($_smarty_tpl->tpl_vars['edit']->value['moudel']) {?>hide<?php }?>">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">栏目调用</label>
<div class="col-sm-9 col-xs-12">
<select id="did" name="did" class="form-control" onchange="demo_1_5();">
<option rel="" value="0">所有目录</option>
<?php
$__section_loop_6_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['product_dir_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_6_total = $__section_loop_6_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_6_total !== 0) {
for ($__section_loop_6_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_6_iteration <= $__section_loop_6_total; $__section_loop_6_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>  
<option rel="<?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['type'];?>
" value="<?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
" <?php if ($_smarty_tpl->tpl_vars['edit']->value['did'] == $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id']) {?>selected="selected"<?php }?>><?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['cn_title'];?>
</option> 

<?php
$__section_loop2_7_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist']) ? count($_loop) : max(0, (int) $_loop));
$__section_loop2_7_total = $__section_loop2_7_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop2'] = new Smarty_Variable(array());
if ($__section_loop2_7_total !== 0) {
for ($__section_loop2_7_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] = 0; $__section_loop2_7_iteration <= $__section_loop2_7_total; $__section_loop2_7_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']++){
?>	
		
<option  rel="<?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['type'];?>
" value="<?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['id'];?>
" <?php if ($_smarty_tpl->tpl_vars['edit']->value['did'] == $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['id']) {?>selected="selected"<?php }?>>----<?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['cn_title'];?>
</option>

<?php
$__section_loop3_8_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['dlist']) ? count($_loop) : max(0, (int) $_loop));
$__section_loop3_8_total = $__section_loop3_8_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop3'] = new Smarty_Variable(array());
if ($__section_loop3_8_total !== 0) {
for ($__section_loop3_8_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index'] = 0; $__section_loop3_8_iteration <= $__section_loop3_8_total; $__section_loop3_8_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index']++){
?>
<option rel="<?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index'] : null)]['type'];?>
" value="<?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index'] : null)]['id'];?>
" <?php if ($_smarty_tpl->tpl_vars['edit']->value['did'] == $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index'] : null)]['id']) {?>selected="selected"<?php }?>>--------<?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop3']->value['index'] : null)]['cn_title'];?>
</option>
<?php
}
}
?>  
<?php
}
}
}
}
?>
</select>
<span class="help-block"></span>
</div>
</div>



<span class="info" style="display:none;">
<div class="form-group" id="account" >
<label class="col-xs-12 col-sm-3 col-md-2 control-label">内容： </label>
<div class="col-sm-9 col-xs-12">
<select name="hidesome"  class="form-control" id="hidesome"  onchange="hidesomeeced();">
<option>请选择</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['hidesome'] == 1) {?> selected="selected" <?php }?> value="1">自动截取</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['hidesome'] == 2) {?> selected="selected" <?php }?>value="2">自定义</option>
</select>
<span class="help-block"></span>
</div>
</div>
</span>


<span class="mod_content" style="display:none;">
<div class="form-group mod_content" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">自定义内容： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="cn_informatoin" cols="50" rows="6" class="form-control" style="width:320"><?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_informatoin'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
</span>
<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<span class="mod_content" style="display:none;">
<div class="form-group" id="account" >
<label class="col-xs-12 col-sm-3 col-md-2 control-label">自定义内容： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="tk_informatoin" cols="50" rows="6" class="form-control" style="width:320"><?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_informatoin'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
</span>
<?php }?>

<?php if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<span class="mod_content" style="display:none;">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">自定义内容： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="en_informatoin" cols="50" rows="6" class="form-control" style="width:320"><?php echo $_smarty_tpl->tpl_vars['edit']->value['en_informatoin'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
</span>
<?php }?>






<span class="other clearfix" style="display:none;">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">扩展： </label>
<div class="col-sm-9 col-xs-12">
<input name="hot" type="checkbox" id="hot" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['hot'] == 1) {?>checked="checked"<?php }?> />
<img src="skins/default/images/hot.gif" alt="热点" width="26" height="11" border="0" />
<input name="news" type="checkbox" id="news" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['news'] == 1) {?>checked="checked"<?php }?> />
<img src="skins/default/images/new.gif" alt="最新" width="28" height="15" border="0" />
<span class="help-block"></span>
</div>
</div>
</span>



<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">新闻条目：</label>
<div class="col-sm-3">
<div class="input-group">
<input name="number" type="text" class="form-control" id="ename3" value="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['edit']->value['number'])===null||$tmp==='' ? "8" : $tmp);?>
" size="5" /><span class="input-group-addon">/条(或字数)</span>
</div>
<span class="help-block"></span>
</div>
</div>

</div>




<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">排序：</label>
<div class="col-sm-9 col-xs-12">
<input name="compositor" type="text" class="form-control" id="compositor" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['compositor'];?>
"  />
<span class="help-block">最大6位整数，升序排列,支持负数</span>
</div>
</div>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">是否显示</label>
<div class="col-sm-9 col-xs-12">
<select name="available"  class="form-control" id="available">
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['available'] == 1) {?>selected<?php }?>>显示</option>
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['available'] == 0) {?>selected<?php }?>>不显示</option>
</select>
<span class="help-block"></span>
</div>
</div>






</div>
</div>
<div class="form-group">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
<input type="reset" class="btn btn-danger" value="重置" /> 
</div>
</form>
<?php echo '<script'; ?>
 language="javascript">
function panleshow(obj){
val=$(obj).find("option:selected").val();
if(val==1){
$("#party_panle").removeClass('hide');
$("#thissystem").addClass('hide');
}else{
$("#party_panle").addClass('hide');
$("#thissystem").removeClass('hide');
}
}
<?php echo '</script'; ?>
>


<?php echo '<script'; ?>
 language="javascript">extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="cn_informatoin"]';<?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 language="javascript">extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="tk_informatoin"]';<?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 language="javascript">extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="en_informatoin"]';<?php echo '</script'; ?>
>

<?php echo '<script'; ?>
 language="javascript">




function demo_1_5(){
checkText=$jq("#did").find("option:selected").attr("rel");
if(checkText){
if(checkText=="info"){
$jq(".info").show();
$jq(".other").hide();
}else{
$jq(".other").show();
$jq(".info").hide();
$jq(".mod_number").show();
$jq(".mod_content").hide();
}
}
}
demo_1_5();

function hidesomeeced(){
typeid=$jq("#hidesome").val();
if(typeid=='1'){
$jq(".mod_content").hide();
}else if(typeid=='2'){
$jq(".mod_content").show();
}else{
$jq(".mod_content").hide();
}
}

hidesomeeced();

<?php echo '</script'; ?>
>
<table width="98%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td height="16" class="a">&nbsp;</td>
  </tr>
  <tr>
    <td height="22" class="a"><font color="#A87E00">※ 启用缓存时会自动生成一个静态页面，比如设定缓存时间为<font color="#FF0000">15</font>分钟，第一个用户访问时会自动生成一个静态页面，在<font color="#FF0000">15</font>分钟内其它用户访问时不再从数据库读取数据，而是直接读取该静态页面，这时在<font color="#FF0000">15</font>分钟内后台所做任何添加删除操作会在<font color="#FF0000">15</font>分钟后才会在前台显示效果。 </font></td>
  </tr>
  <tr>
    <td height="22" class="a"><font color="#A87E00">※ <font color="#990000">网站缓存</font>建议在1小时以上，如果更新速度比较慢，每天只有几条消息，建议缓存设定1天左右。</font></td>
  </tr>
  <tr>
    <td height="22" class="a"><font color="#A87E00">※ <font color="#006600">页面缓存</font>建议在3天以上，如果启用页面缓存情况下更新模板，模板更新完后手动删除/cache下面所有文件。</font></td>
  </tr>
</table>
<?php }?>
<table width="98%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td height="22" class="a"><font color="#A87E00">※ Processed in  <?php echo $_smarty_tpl->tpl_vars['ptime']->value;?>
 second(s) </font></td>
  </tr>
</table>
<p>&nbsp;</p>
</div>


<?php echo '<script'; ?>
 language="javascript">
function downup(obj){
cname=$jq(obj).attr('id');
ischeck=$jq(obj).attr('checked');
$(":checkbox[id^='"+cname+"']").each(function(){
if (typeof(ischeck) == "undefined") {
   $jq(this).attr("checked", false);
}else{
   $jq(this).attr("checked", true);
}
});
}
<?php
$__section_loop_9_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['applyto']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_9_total = $__section_loop_9_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_9_total !== 0) {
for ($__section_loop_9_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_9_iteration <= $__section_loop_9_total; $__section_loop_9_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
$jq(":checkbox[value='<?php echo $_smarty_tpl->tpl_vars['applyto']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)];?>
']").attr("checked", true);
<?php
}
}
echo '</script'; ?>
>

<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML><?php }
}
