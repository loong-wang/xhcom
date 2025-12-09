<?php
/* Smarty version 3.1.33, created on 2019-07-03 15:32:12
  from '/file/wwwroot/gzjuteng.cn/adminc/weixin/skins/short.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d1c59fcbe5d69_28687719',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'c9e17121b9e1d9f35ede1c09a5678e14e6e0157e' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/weixin/skins/short.html',
      1 => 1562055130,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5d1c59fcbe5d69_28687719 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>巨腾信息科技有限公司管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
echo '<script'; ?>
 language="javascript" src="../include/fckeditor/fckeditor.js"><?php echo '</script'; ?>
>
</HEAD>
<BODY BGCOLOR=#FFFFFF LEFTMARGIN=0 TOPMARGIN=0>

<div class="col-xs-12 col-lg-10">

<ul class="nav nav-tabs">
<li <?php if ($_smarty_tpl->tpl_vars['act']->value != "create") {?>class="active"<?php }?>><a href="weixin.php?model=short&act=list">管理</a></li>
<li <?php if ($_smarty_tpl->tpl_vars['act']->value == "create") {?>class="active"<?php }?>><a href="weixin.php?model=short&act=create">添加</a></li>
</ul>















<div class="alert alert-danger">
注意事项：<BR />
1)：同一个关键字在多个触发器存在时，以随机方式展示
</div>









<TABLE WIDTH=98% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
<TR>
    <TD HEIGHT=6></TD>
  </TR>
</TABLE>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "create") {?>
<form id="defaultForm" name="create" method="post" action="weixin.php?model=short&act=createsave" enctype="multipart/form-data">
<input name="id" type="hidden" id="id" value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" />
<div class="panel panel-default">
<div class="panel-heading">添加短语</div>
<div class="panel-body">	


<div class="form-group clearfix" id="account">
	<label class="col-xs-2 control-label">标识名：</label>
<div class="col-xs-10">
<input name="keyer" type="text" class="form-control" id="keyer" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['keyer'];?>
" />
<span class="help-block"></span>
</div>
</div>



<div class="form-group clearfix" id="account">
	<label class="col-xs-2 control-label">短语内容：</label>
<div class="col-xs-10 col-xs-12">
<textarea class="form-control"  name="short" data-rule-required="true" data-msg-required="请输入短语内容" ><?php echo $_smarty_tpl->tpl_vars['edit']->value['short'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>


<div class="form-group clearfix" id="account">
	<label class="col-xs-2 control-label">触发器：</label>
<div class="col-xs-10">
<input name="ctrler" type="text" class="form-control" id="ctrler" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['ctrler'];?>
" />
<input name="ctrlid" type="hidden" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['ctrlid'];?>
" />
<span class="help-block">当粉丝在公众号对话框中输入，则自动回复该条目内容，多个关键字请用,隔开</span>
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

<FORM name="templetser" action="weixin.php" method="get">
<input name="model" type="hidden" id="model" value="short">
<input name="act" type="hidden" id="act" value="list">
<input name="ser" type="hidden" id="ser" value="1">

<div class="panel panel-info">
<div class="panel-heading">搜索</div>
<div class="panel-body">

<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">搜索短语</label>
<div class="col-sm-6 col-lg-8 col-xs-12">
<input name="ss" type="text" class="form-control" value="<?php if ($_smarty_tpl->tpl_vars['ser']->value == 1) {
echo $_smarty_tpl->tpl_vars['ss']->value;
}?>" placeholder="请输入搜索短语">
</div>
<div class="pull-right col-xs-12 col-sm-3 col-lg-2"><button class="btn btn-default"><i class="fa fa-search"></i> 搜索</button></div>
</div>






</div>
</div>
</FORM>



<div class="input-group clearfix form-group">
<a class="btn btn-primary" href="weixin.php?model=short&act=create"><i class="fa fa-plus"></i> 添加新短语</a>
</div>

<div class="cleatfix">
			<div class="panel panel-info">
		<div class="panel-heading">短语管理</div>
		<div class="panel-body">
<div class="table-responsive panel-body">
<table class="table table-hover">
					<thead>
						<tr>
<th style="width:200px;">标识名<i></i></th>
							<th class="row-hover">短语内容<i></i></th>
							<th class="row-hover">触发器<i></i></th>
							<th style="width:100px;">操作</th>
						</tr>
</thead>
<tbody>
<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['short_list_array']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<tr>
<td><?php echo $_smarty_tpl->tpl_vars['short_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['keyer'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['short_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['short'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['short_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['ctrler'];?>
</td>
<td class="manage-menu">
<a href="weixin.php?model=short&act=edit&&id=<?php echo $_smarty_tpl->tpl_vars['short_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">编辑</a> <a href="weixin.php?model=short&act=delconfirm&id=<?php echo $_smarty_tpl->tpl_vars['short_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">删除</a>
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
</div>
<div class="pull-right"><?php echo $_smarty_tpl->tpl_vars['page']->value;?>
</div>
</div>

<?php }?>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "edit") {?>

<form id="defaultForm" name="create" method="post" action="weixin.php?model=short&act=editsave&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
" enctype="multipart/form-data">
<input name="id" type="hidden" id="id" value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" />
<div class="panel panel-default">
<div class="panel-heading">添加短语</div>
<div class="panel-body">	



<div class="form-group clearfix" id="account">
	<label class="col-xs-2 control-label">标识名：</label>
<div class="col-xs-10">
<input name="keyer" type="text" class="form-control" id="keyer" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['keyer'];?>
" />
<span class="help-block"></span>
</div>
</div>



<div class="form-group clearfix" id="account">
	<label class="col-xs-2 control-label">短语内容：</label>
<div class="col-xs-10">
<textarea class="form-control"  name="short" data-rule-required="true" data-msg-required="请输入短语内容" ><?php echo $_smarty_tpl->tpl_vars['edit']->value['short'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>



<div class="form-group clearfix" id="account">
	<label class="col-xs-2 control-label">触发器：</label>
<div class="col-xs-10">
<input name="ctrler" type="text" class="form-control" id="ctrler" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['ctrler'];?>
" />
<input name="ctrlid" type="hidden" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['ctrlid'];?>
" />
<span class="help-block">当粉丝在公众号对话框中输入，则自动回复该条目内容，多个关键字请用,隔开</span>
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
<?php echo '<script'; ?>
 language="javascript">extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="short"]';
itemlist=['link'];
<?php echo '</script'; ?>
>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML><?php }
}
