<?php
/* Smarty version 3.1.33, created on 2019-07-20 13:38:59
  from '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_online.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d32a8f39cdb78_49790676',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a60b0b5ebd20a70ba9fa708080f8fe6a93360b62' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_online.html',
      1 => 1563526726,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5d32a8f39cdb78_49790676 (Smarty_Internal_Template $_smarty_tpl) {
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
		<li class="active"><a href="javascript:;;"><i class="icon-user"></i> 在线客服</a></li></ul>
<div class="main">
<?php if ($_smarty_tpl->tpl_vars['act']->value == "list") {?>
<form id="defaultForm" name="setupsave" method="post" action="online.php?act=setupsave" enctype="multipart/form-data">
		<div class="panel panel-default">
			<div class="panel-heading">
				常用配置编辑
			</div>


	




			<div class="panel-body">
				<div class="form-group" id="account">
					<label class="col-xs-12 col-sm-3 col-md-2 control-label">开通范围</label>
					<div class="col-sm-9 col-xs-12">
                <input name="online_pc" type="checkbox" id="cn" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['online_pc'] == 1) {?>checked="checked"<?php }?> />
				电脑端
				<input name="online_mob" type="checkbox" value="1" id="tk" <?php if ($_smarty_tpl->tpl_vars['edit']->value['online_mob'] == 1) {?>checked="checked"<?php }?> />
				移动端
					</div>
				</div>
			</div>
			
<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">客服系统</label>
<div class="col-sm-9 col-xs-12">
<select name="online_type" id="online_type"  class="form-control" onchange="panleshow(this);">
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['online_type'] == '1') {?>selected="selected"<?php }?>>本系统</option><option value="2" <?php if ($_smarty_tpl->tpl_vars['edit']->value['online_type'] == '2') {?>selected="selected"<?php }?>>第三方</option></select>

</div>
</div>
</div>



<?php echo '<script'; ?>
 language="javascript">
function panleshow(obj){
val=$(obj).find("option:selected").val();
if(val==1){
$("#system_panle").removeClass('hide');
$("#party_panle").addClass('hide');
}else{
$("#party_panle").removeClass('hide');
$("#system_panle").addClass('hide');
}
}
<?php echo '</script'; ?>
>

<div id="party_panle" class="<?php if ($_smarty_tpl->tpl_vars['edit']->value['online_type'] == '1') {?>hide<?php }?>">
<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">第三方客服代码</label>
<div class="col-sm-9 col-xs-12">
<textarea id="online_code" style="height:150px;" name="online_code" class="form-control" cols="60"><?php echo $_smarty_tpl->tpl_vars['edit']->value['online_code'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
</div>


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">第三方备注信息</label>
<div class="col-sm-9 col-xs-12">
<textarea id="online_notice" style="height:150px;" name="online_notice" class="form-control" cols="60"><?php echo $_smarty_tpl->tpl_vars['edit']->value['online_notice'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
</div>
</div>


<div id="system_panle" class="<?php if ($_smarty_tpl->tpl_vars['edit']->value['online_type'] == '2') {?>hide<?php }?>">
			
<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">留言邮箱</label>
<div class="col-sm-9 col-xs-12">
<input name="email" type="text" class="form-control" id="email" value="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['edit']->value['email'])===null||$tmp==='' ? 'service@020jt.com' : $tmp);?>
" data-rule-required="true" data-rule-email="true" data-msg-required="请输入发信邮箱" data-msg-email="邮箱的格式不正确" />
<span class="help-block">离线时，客户发送的留言接收信箱</span>
</div>
</div>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">上传文件最大限制(MB)</label>
<div class="col-sm-9 col-xs-12">
<input name="sharedFileMaxSize" type="text" class="form-control" id="sharedFileMaxSize" value="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['edit']->value['sharedFileMaxSize'])===null||$tmp==='' ? '20' : $tmp);?>
" data-rule-required="true" data-msg-required="请输入上传文件最大限制" />
</div>
</div>
</div>


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">主要颜色</label>
<div class="col-sm-9 col-xs-12">
<input name="primaryColor" type="text" class="form-control" id="primaryColor" value="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['edit']->value['primaryColor'])===null||$tmp==='' ? '#36a9e1' : $tmp);?>
" data-rule-required="true" data-msg-required="请输入主要颜色" />
</div>
</div>
</div>


<div class="panel-body">

<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">次要颜色</label>
<div class="col-sm-9 col-xs-12">
<input name="secondaryColor" type="text" class="form-control" id="secondaryColor" value="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['edit']->value['secondaryColor'])===null||$tmp==='' ? '#86C953' : $tmp);?>
" data-rule-required="true" data-msg-required="请输入次要颜色" />
</div>
</div>
</div>

<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标签颜色</label>
<div class="col-sm-9 col-xs-12">
<input name="labelColor" type="text" class="form-control" id="labelColor" value="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['edit']->value['labelColor'])===null||$tmp==='' ? '#ffffff' : $tmp);?>
" data-rule-required="true" data-msg-required="请输入标签颜色" />
</div>
</div>
</div>


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">e-mail必填</label>
<div class="col-sm-9 col-xs-12">
<input name="askForMail" type="checkbox" id="askForMail" value="true" <?php if ($_smarty_tpl->tpl_vars['edit']->value['askForMail']) {?>checked="checked"<?php }?> /> 必须
</div>
</div>
</div>



<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">窗体宽度(像素，最小370)</label>
<div class="col-sm-9 col-xs-12">
<input name="widgetWidth" type="text" class="form-control" id="widgetWidth" value="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['edit']->value['widgetWidth'])===null||$tmp==='' ? '370' : $tmp);?>
" data-rule-required="true" data-msg-required="请输入窗体宽度" />
</div>
</div>
</div>


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">窗体高度(像素)</label>
<div class="col-sm-9 col-xs-12">
<input name="widgetHeight" type="text" class="form-control" id="widgetHeight" value="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['edit']->value['widgetHeight'])===null||$tmp==='' ? '400' : $tmp);?>
" data-rule-required="true" data-msg-required="请输入窗体高度" />
</div>
</div>
</div>


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">窗体边框</label>
<div class="col-sm-9 col-xs-12">
<select name="widgetSide" id="widgetSide"  class="form-control">
<option value="right" <?php if ($_smarty_tpl->tpl_vars['edit']->value['widgetSide'] == 'right') {?>selected="selected"<?php }?>>右</option><option value="left" <?php if ($_smarty_tpl->tpl_vars['edit']->value['widgetSide'] == 'left') {?>selected="selected"<?php }?>>左</option></select>
</div>
</div>
</div>


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">窗体离边缘(像素)</label>
<div class="col-sm-9 col-xs-12">
<input name="widgetOffset" type="text" class="form-control" id="widgetOffset" value="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['edit']->value['widgetOffset'])===null||$tmp==='' ? '0' : $tmp);?>
" data-rule-required="true" data-msg-required="请输入窗体离边缘" />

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


<div class="alert alert-danger">
注意事项：<BR />
1)：角色管理仅客服系统为“本系统”时可用。<Br />
2)：更多功能，请以管理员身份登陆<a target="_blank" href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/livechat/"><?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/livechat/</a>进行设置<br />
3)：在线客服管理员用户及密码，不与后台的管理员资料一致，初始客服管理员，帐号：gzjt2013 密码：gzjt2013<Br />
4)：在线客服管理端及客服端，登陆地址为：<a target="_blank" href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/livechat/"><?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/livechat/</a>
</div>

<form action="manager.php?act=groupconfirm&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
" method="post">
<div class="cleatfix">
			<div class="panel panel-info">
		<div class="panel-heading">角色管理</div>
		<div class="panel-body">
<div class="table-responsive panel-body">
<table class="table table-hover">
					<thead>
						<tr>
						<th style="width:30px"></th>
							<th class="row-hover">用户名<i></i></th>
							<th style="width:160px;">头像<i></i></th>
							<th style="width:230px;">Email<i></i></th>
							<th style="width:100px;">角色</th>
							<th style="width:150px;">最近登陆</th>
						</tr>
</thead>
<tbody>
<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['manager_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<tr>
<td><input name="moderate[]" type="checkbox" id="moderate" value="<?php echo $_smarty_tpl->tpl_vars['manager_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
"></td>
<td><?php echo $_smarty_tpl->tpl_vars['manager_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['name'];?>
</td>
<td><img src="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['manager_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['image'])===null||$tmp==='' ? '/livechat/upload/default-avatars/a.png' : $tmp);?>
"></td>
<td><?php echo $_smarty_tpl->tpl_vars['manager_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['mail'];?>
</td>
<td><?php if ($_smarty_tpl->tpl_vars['manager_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['roles'] == "ADMIN,OPERATOR") {?>管理员，客服<?php }
if ($_smarty_tpl->tpl_vars['manager_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['roles'] == "ADMIN") {?>管理员<?php }
if ($_smarty_tpl->tpl_vars['manager_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['roles'] == "OPERATOR") {?>客服<?php }?>
</td>
<td class="manage-menu"><a href="online.php?act=edituser&id=<?php echo $_smarty_tpl->tpl_vars['manager_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">编辑</a> 
<?php if ($_smarty_tpl->tpl_vars['manager_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'] > 1) {?><a href="online.php?act=delconfirm&id=<?php echo $_smarty_tpl->tpl_vars['manager_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">删除</a><?php }?></td>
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
