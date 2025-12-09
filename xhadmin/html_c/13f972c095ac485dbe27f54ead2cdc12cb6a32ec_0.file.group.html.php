<?php
/* Smarty version 3.1.33, created on 2019-07-03 15:45:42
  from '/file/wwwroot/gzjuteng.cn/adminc/weixin/skins/group.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d1c5d26a98aa8_32466151',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '13f972c095ac485dbe27f54ead2cdc12cb6a32ec' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/weixin/skins/group.html',
      1 => 1562055128,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5d1c5d26a98aa8_32466151 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>巨腾信息科技有限公司管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</HEAD>
<BODY BGCOLOR=#FFFFFF LEFTMARGIN=0 TOPMARGIN=0>

<div class="col-xs-12 col-lg-10">

<ul class="nav nav-tabs">
<li <?php if ($_smarty_tpl->tpl_vars['act']->value != "create") {?>class="active"<?php }?>><a href="weixin.php?model=group&act=list">管理</a></li>
<li <?php if ($_smarty_tpl->tpl_vars['act']->value == "create") {?>class="active"<?php }?>><a href="weixin.php?model=group&act=create">添加</a></li>
</ul>

























<TABLE WIDTH=98% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
<TR>
    <TD HEIGHT=6></TD>
  </TR>
</TABLE>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "create") {?>
<form id="defaultForm" name="create" method="post" action="weixin.php?model=group&act=createsave" enctype="multipart/form-data">
<input name="id" type="hidden" id="id" value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" />
<div class="panel panel-default">
<div class="panel-heading">添加分组</div>
<div class="panel-body">	

<div class="form-group clearfix" id="account">
	<label class="col-xs-12 col-sm-3 col-md-2 control-label">分组名称：</label>
<div class="col-sm-4 col-xs-12">
<input name="group" type="text" class="form-control" id="group" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['group'];?>
"  data-rule-required="true" data-msg-required="请输入分组名称" />
<span class="help-block"></span>
</div>
</div>
</div>
</div>
<div class="form-group clearfix" id="account">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
<input type="hidden" name="token" value="56fde7ce" />
</div>
</form>
<?php }
if ($_smarty_tpl->tpl_vars['act']->value == "list") {?>


<div class="input-group clearfix form-group">
<a class="btn btn-primary" href="weixin.php?model=group&act=create"><i class="fa fa-plus"></i> 添加新分组</a>
</div>

<div class="cleatfix">
			<div class="panel panel-info">
		<div class="panel-heading">分组管理</div>
		<div class="panel-body">
<div class="table-responsive panel-body">
<table class="table table-hover">
					<thead>
						<tr>

							<th class="row-hover">用户组<i></i></th>
							<th style="width:210px;">用户人数<i></i></th>
							<th style="width:200px;">操作</th>
						</tr>
</thead>
<tbody>
<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['b']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<tr>
<td><?php echo $_smarty_tpl->tpl_vars['b']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['name'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['b']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['count'];?>
</td>
<td class="manage-menu">

<?php if ((isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null) > 2) {?>
<a href="weixin.php?model=group&act=edit&name=<?php echo $_smarty_tpl->tpl_vars['b']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['name'];?>
&id=<?php echo $_smarty_tpl->tpl_vars['b']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">编辑</a> <a href="weixin.php?model=group&act=delconfirm&id=<?php echo $_smarty_tpl->tpl_vars['b']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">删除</a>

<?php } else { ?>
微信默认分组，无法操作
<?php }?>
</td>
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

<?php if ($_smarty_tpl->tpl_vars['act']->value == "edit") {?>
<form id="defaultForm" enctype="multipart/form-data" method="post" action="weixin.php?model=group&act=editsave&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">
<input name="id" type="hidden" id="id" value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" />
<div class="panel panel-default">
<div class="panel-heading">编辑分组</div>
<div class="panel-body">	

<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">分组名称：</label>
<div class="col-sm-4 col-xs-12">
<input name="group" type="text" class="form-control" id="group" value="<?php echo $_GET['name'];?>
" data-rule-required="true" data-msg-required="请输入分组名称" />
<span class="help-block"></span>
</div>
</div>


</div>
</div>
<div class="form-group clearfix" id="account">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
<input type="hidden" name="token" value="56fde7ce" />
</div>
</form>
<?php }
if ($_smarty_tpl->tpl_vars['act']->value == "view") {
}?>
</div>

<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML><?php }
}
