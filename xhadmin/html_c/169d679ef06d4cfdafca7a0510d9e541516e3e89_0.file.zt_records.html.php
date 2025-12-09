<?php
/* Smarty version 3.1.33, created on 2019-07-20 13:38:37
  from '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_records.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d32a8dd5ada64_74216279',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '169d679ef06d4cfdafca7a0510d9e541516e3e89' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_records.html',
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
function content_5d32a8dd5ada64_74216279 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/file/wwwroot/gzjuteng.cn/include/colib/plugins/modifier.date_format.php','function'=>'smarty_modifier_date_format',),));
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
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
		<li class="active"><a href="javascript:;;"><i class="icon-user"></i> 登陆记录</a></li></ul>
<div class="main">
<?php if ($_smarty_tpl->tpl_vars['act']->value == "list") {?>





<form action="manager.php?act=groupconfirm&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
" method="post">
<div class="cleatfix">
			<div class="panel panel-info">
		<div class="panel-heading">登陆查询</div>
		<div class="panel-body">
<div class="table-responsive panel-body">
<table class="table table-hover">
					<thead>
						<tr>
							<th class="row-hover">用户名<i></i></th>
							<th >时间<i></i></th>
							<th width="300px">IP<i></i></th>
							<th width="300px;">结果</th>
						</tr>
</thead>
<tbody>
<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['record_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<tr>
<td><?php echo $_smarty_tpl->tpl_vars['record_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['username'];?>
</td>
<td><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['record_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['time'],"%Y-%m-%d %H:%M:%S");?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['record_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['ip'];?>
(<?php echo $_smarty_tpl->tpl_vars['record_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['local'];?>
)</td>
<td>
<?php if ($_smarty_tpl->tpl_vars['record_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['status'] == 1) {?>
Web登陆成功(<?php echo $_smarty_tpl->tpl_vars['record_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['qs'];?>
次)<bR />
(第一次登陆时间：<?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['record_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['firstime'],"%Y-%m-%d %H:%M:%S");?>
)
<?php } else { ?>
Web登陆失败(<?php echo $_smarty_tpl->tpl_vars['record_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['qs'];?>
次)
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

<div class="pull-right"><?php echo $_smarty_tpl->tpl_vars['page']->value;?>
</div>
</form>
<?php }?>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "edituser") {?>
<form id="defaultForm" enctype="multipart/form-data" method="post" action="online.php?act=editsave&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">
<input name="id" type="hidden" id="id" value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" />
<div class="panel panel-default">
<div class="panel-heading">编辑用户</div>
<div class="panel-body">	

<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">用户名：</label>
<div class="col-sm-4 col-xs-12">
<input name="name" type="text" class="form-control" id="name" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['name'];?>
" data-rule-required="true" data-rule-minlength="3" data-msg-required="请输入用户名" data-msg-minlength="用户名大于等于6个字母" />
<span class="help-block"></span>
</div>
</div>
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">密码：</label>
<div class="col-sm-4 col-xs-12">
<input name="password" type="password" class="form-control" id="password" />
<span class="help-block">留空为不修改密码</span>
</div>
</div>

<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">Email：</label>
<div class="col-sm-4 col-xs-12">
<input name="mail" type="text" class="form-control" id="mail" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['mail'];?>
"  data-rule-required="true" data-rule-email="6" data-msg-required="请输入电子邮箱" data-msg-email="电子邮箱格式不正确"  />
</div>
</div>
</div>
</div>
<div class="form-group clearfix" id="account">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
<input type="hidden" name="token" value="56fde7ce" />
</div>
</form>
<?php }?>
</div>
</div>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML><?php }
}
