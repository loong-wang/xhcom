<?php
/* Smarty version 3.1.33, created on 2020-05-21 17:44:05
  from '/wwwroot/xuanhao.com/xhadmin/skins/default/zt_manager.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ec64d65bc26e7_69914562',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a484b58b89547a8a0ca5fbea5e193bd457f5bf45' => 
    array (
      0 => '/wwwroot/xuanhao.com/xhadmin/skins/default/zt_manager.html',
      1 => 1590054243,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:model/uploadfile.html' => 4,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5ec64d65bc26e7_69914562 (Smarty_Internal_Template $_smarty_tpl) {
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

</HEAD>
<BODY BGCOLOR=#FFFFFF LEFTMARGIN=0 TOPMARGIN=0>

<div class="col-xs-12 col-lg-10">
<ul class="nav nav-tabs">
<li <?php if ($_smarty_tpl->tpl_vars['act']->value != "create") {?>class="active"<?php }?>><a href="manager.php?act=list">管理</a></li>
<li <?php if ($_smarty_tpl->tpl_vars['act']->value == "create") {?>class="active"<?php }?>><a href="manager.php?act=create">添加</a></li>
</ul>

























<TABLE WIDTH=98% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
<TR>
    <TD HEIGHT=6></TD>
  </TR>
</TABLE>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "create") {?>


<form id="defaultForm" name="create" method="post" action="manager.php?act=createsave" enctype="multipart/form-data">
<input name="id" type="hidden" id="id" value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" />
<div class="panel panel-default">
<div class="panel-heading">编辑用户</div>
<div class="panel-body">	
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">用户组：</label>
<div class="col-sm-4 col-xs-12">
<select name="groupid" class="form-control" id="groupid">
<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['manager_dir_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<option value="<?php echo $_smarty_tpl->tpl_vars['manager_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
" <?php if ($_smarty_tpl->tpl_vars['edit']->value['groupid'] == $_smarty_tpl->tpl_vars['manager_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id']) {?>selected="selected"<?php }?>><?php echo $_smarty_tpl->tpl_vars['manager_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'];?>
</option>                    
<?php
}
}
?>
</select>
<span class="help-block"></span>
</div>
</div>

<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">主机名：</label>
<div class="col-sm-4 col-xs-12">
<input name="hostname" type="text" class="form-control" id="hostname" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['hostname'];?>
" />
<span class="help-block"></span>
</div>
</div>


<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">用户名：</label>
<div class="col-sm-4 col-xs-12">
<input name="username" type="text" class="form-control" id="username" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['username'];?>
" data-rule-required="true" data-msg-required="请输入用户名" />
<span class="help-block"></span>
</div>
</div>
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">密码：</label>
<div class="col-sm-4 col-xs-12">
<input name="password" type="password" class="form-control" id="password" />
<span class="help-block"></span>
</div>
</div>
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">是否有效：</label>
<div class="col-sm-4 col-xs-12">
<select name="available"  class="form-control" id="available">
<option value="1" selected>有效</option>
<option value="0">无效</option>
</select>
<span class="help-block"></span>
</div>
</div>

<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">真实姓名：</label>
<div class="col-sm-4 col-xs-12">
<input name="truename" type="text" class="form-control" id="truename" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['truename'];?>
" />
<span class="help-block"></span>
</div>
</div>
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">性别：</label>
<div class="col-sm-4 col-xs-12">
<select name="gender"  class="form-control" id="gender">
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['gender'] == 0) {?>selected<?php }?>>男</option>
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['gender'] == 1) {?>selected<?php }?>>女</option>
</select>
<span class="help-block"></span>
</div>
</div>


<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手　　机：</label>
<div class="col-sm-4 col-xs-12">
<input name="mobile" type="text" class="form-control" id="mobile" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['mobile'];?>
" />
<span class="help-block"></span>
</div>
</div>

<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">咨询二维码：</label>
<?php $_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>"avatar",'showpic'=>true), 0, false);
?>
</div>




<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">关注二维码：</label>
<?php $_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>"wcpic",'showpic'=>true), 0, true);
?>
</div>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">价格上浮：</label>
<div class="col-sm-9 col-xs-12">
<div class="input-group">
<span class="input-group-addon" id="prefix">上浮：</span><input name="discount" type="text" value="10" class="form-control" id="discount"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['discount'];?>
"  />
<span class="input-group-addon curpoint" id="copy_button" data-clipboard-text=""  >%</span>
</div>
<span class="help-block">写百分比，如上浮10%，则写10即可</span>
</div>
</div>


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">提醒公告：</label>
<div class="col-sm-9 col-xs-12">
<textarea name="content" class="form-control" ><?php echo $_smarty_tpl->tpl_vars['edit']->value['content'];?>
</textarea>
<span class="help-block">留空即使用主站公告</span>
</div>
</div>
<?php echo '<script'; ?>
 language="javascript">extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="content"]';
<?php echo '</script'; ?>
>


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">官方账户：</label>
<div class="col-sm-9 col-xs-12">
<textarea name="webacc" class="form-control" ><?php echo $_smarty_tpl->tpl_vars['edit']->value['webacc'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
<?php echo '<script'; ?>
 language="javascript">extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="webacc"]';
<?php echo '</script'; ?>
>


<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">当用户组为子站帐号是时，是否允许子站帐号登陆后台：</label>
<div class="col-sm-4 col-xs-12">
<select name="islogin"  class="form-control" id="islogin">
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['islogin'] == 0) {?>selected<?php }?>>禁止</option>
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['islogin'] == 1) {?>selected<?php }?>>允许</option>

</select>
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
<a class="btn btn-primary" href="manager.php?act=create"><i class="fa fa-plus"></i> 添加新用户</a>
</div>


<FORM name="templetser" action="manager.php" method="get">
<input name="act" type="hidden" id="act" value="list">
<input name="ser" type="hidden" id="ser" value="1">
<div class="panel panel-info">
<div class="panel-heading">用户搜索</div>
<div class="panel-body">
<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">选择用户组</label>
<div class="col-sm-3">
<select class="form-control" name="did" id="did">
<option value="0" <?php if ($_smarty_tpl->tpl_vars['did']->value == 0 || $_smarty_tpl->tpl_vars['ser']->value != 1) {?>selected="selected"<?php }?>>所有用户组</option> 
<?php
$__section_loop_1_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['manager_dir_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_1_total = $__section_loop_1_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_1_total !== 0) {
for ($__section_loop_1_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_1_iteration <= $__section_loop_1_total; $__section_loop_1_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<option value="<?php echo $_smarty_tpl->tpl_vars['manager_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
" <?php if ($_smarty_tpl->tpl_vars['did']->value == $_smarty_tpl->tpl_vars['manager_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id']) {?>selected="selected"<?php }?>><?php echo $_smarty_tpl->tpl_vars['manager_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'];?>
</option>
<?php
}
}
?>
</select>	
</div>
<div class="col-sm-3">
<select class="form-control" name="key" id="key">
<option value="uid" <?php if ($_smarty_tpl->tpl_vars['key']->value == "id") {?>selected<?php }?>>id</option>
<option value="username" <?php if ($_smarty_tpl->tpl_vars['key']->value == "username" || $_smarty_tpl->tpl_vars['ser']->value != 1) {?>selected<?php }?>>用户名</option>
<option value="city" <?php if ($_smarty_tpl->tpl_vars['key']->value == "city") {?>selected<?php }?>>城市</option>
<option value="address" <?php if ($_smarty_tpl->tpl_vars['key']->value == "address") {?>selected<?php }?>>地址</option>  
</select>		
</div>
<div class="col-sm-3">
<select name="available" id="select2" class="form-control">
<option value="1" <?php if ($_smarty_tpl->tpl_vars['available']->value == 1) {?>selected<?php }?>>有效</option>
<option value="0" <?php if ($_smarty_tpl->tpl_vars['available']->value == 0) {?>selected<?php }?>>无效</option>
<option value="2" <?php if ($_smarty_tpl->tpl_vars['available']->value == 2 || $_smarty_tpl->tpl_vars['ser']->value != 1) {?>selected<?php }?>>不限</option>
</select>
</div>
</div>



<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">排序条件</label>
<div class="col-sm-3">
<select class="form-control" name="order" id="order">
<option value="uid" <?php if ($_smarty_tpl->tpl_vars['order']->value == "id" || $_smarty_tpl->tpl_vars['ser']->value != 1) {?>selected<?php }?>>id</option>                
<option value="regdate" <?php if ($_smarty_tpl->tpl_vars['order']->value == "regdate") {?>selected<?php }?>>加入时间</option>  
</select>	
</div>


<div class="col-sm-3">
<select class="form-control" name="sc" id="sc">
<option value="desc" <?php if ($_smarty_tpl->tpl_vars['sc']->value == "desc" || $_smarty_tpl->tpl_vars['ser']->value != 1) {?>selected<?php }?>>降序</option>
<option value="asc" <?php if ($_smarty_tpl->tpl_vars['sc']->value == "asc") {?>selected<?php }?>>升序</option> 
</select>		
</div>

<div class="col-sm-3">
<select name="pe" id="pe" class="form-control">
<option value="1" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "1") {?>selected<?php }?>>1</option>
<option value="2" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "2") {?>selected<?php }?>>2</option>
<option value="5" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "5") {?>selected<?php }?>>5</option>
<option value="8" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "8") {?>selected<?php }?>>8</option>
<option value="10" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "10" || $_smarty_tpl->tpl_vars['ser']->value != 1) {?>selected<?php }?>>10</option>
<option value="12" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "12") {?>selected<?php }?>>12</option>
<option value="15" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "15") {?>selected<?php }?>>15</option>
<option value="20" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "20") {?>selected<?php }?>>20</option>
<option value="25" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "25") {?>selected<?php }?>>25</option>
<option value="30" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "30") {?>selected<?php }?>>30</option>
<option value="50" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "50") {?>selected<?php }?>>50</option>
<option value="70" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "70") {?>selected<?php }?>>70</option>
<option value="85" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "85") {?>selected<?php }?>>85</option>
<option value="100" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "100") {?>selected<?php }?>>100</option>
<option value="200" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "200") {?>selected<?php }?>>200</option>
</select>
</div>
</div>




<div class="form-group clearfix">

<label class="col-xs-12 col-sm-3 col-md-2 control-label">搜索关键词</label>
<div class="col-sm-6 col-lg-8 col-xs-12">
<input name="ss" type="text" class="form-control" value="<?php if ($_smarty_tpl->tpl_vars['ser']->value == 1) {
echo $_smarty_tpl->tpl_vars['ss']->value;
}?>" placeholder="请输入搜索关键词">
</div>
<div class="pull-right col-xs-12 col-sm-3 col-lg-2"><button class="btn btn-default"><i class="fa fa-search"></i> 搜索</button></div>
</div>
</div>
</div>
</FORM>








<form action="manager.php?act=groupconfirm&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
" method="post">
<div class="cleatfix">
			<div class="panel panel-info">
		<div class="panel-heading">用户管理</div>
		<div class="panel-body">
<div class="table-responsive panel-body">
<table class="table table-hover">
					<thead>
						<tr>
						<th style="width:30px"></th>
							<th class="row-hover">用户名<i></i></th>
							<th style="width:160px;">用户组<i></i></th>
							<th style="width:230px;">姓名<i></i></th>
							<th style="width:100px;">是否有效</th>
							<th style="width:150px;">操作</th>
						</tr>
</thead>
<tbody>
<?php
$__section_loop_2_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['manager_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_2_total = $__section_loop_2_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_2_total !== 0) {
for ($__section_loop_2_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_2_iteration <= $__section_loop_2_total; $__section_loop_2_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<tr>
<td><input name="moderate[]" type="checkbox" id="moderate" value="<?php echo $_smarty_tpl->tpl_vars['manager_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['uid'];?>
"></td>
<td><?php if ($_smarty_tpl->tpl_vars['manager_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['groupid'] == 6) {?><a target="_blank" href="<?php echo $_smarty_tpl->tpl_vars['manager_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['url'];?>
"><i class="fa fa-link" aria-hidden="true"></i></a><?php }?> <?php echo $_smarty_tpl->tpl_vars['manager_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['username'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['manager_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['d_title'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['manager_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['truename'];?>
</td>
<td><?php if ($_smarty_tpl->tpl_vars['manager_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['available'] == 1) {?><img src="skins/default/images/check_inline.gif" width="12" height="14" border="0" /><?php } else { ?><img src="skins/default/images/decline_inline.gif" width="12" height="14" /><?php }?></td>
<td class="manage-menu"><a href="manager.php?act=edit&id=<?php echo $_smarty_tpl->tpl_vars['manager_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['uid'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">编辑</a> <?php if ($_smarty_tpl->tpl_vars['openwx']->value && ($_smarty_tpl->tpl_vars['manager_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['groupid'] == 1 || $_smarty_tpl->tpl_vars['manager_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['groupid'] == 2)) {?><a href="manager.php?act=edit&id=<?php echo $_smarty_tpl->tpl_vars['manager_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['uid'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
#weichat">微信授权</a> <?php }?><a href="manager.php?act=delconfirm&id=<?php echo $_smarty_tpl->tpl_vars['manager_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['uid'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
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

<input name="button" type="button" class="btn btn-primary col-lg-1" value="全选"  onclick='CheckAll(this.form,4)'>
<input type="submit" class="btn btn-danger" value="提交" /> 
<input type="radio" name="operation" value="available" checked="checked" /><font color="#0066ff"> 有效</font>
<input name="operation" type="radio" value="del"  /><font color="#FF5B5B"> 删除</font>
<input type="radio" name="operation" value="move">
批移至
<select name="did" class="fmInput" id="did">                        
<?php
$__section_loop_3_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['manager_dir_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_3_total = $__section_loop_3_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_3_total !== 0) {
for ($__section_loop_3_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_3_iteration <= $__section_loop_3_total; $__section_loop_3_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<option value="<?php echo $_smarty_tpl->tpl_vars['manager_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['manager_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'];?>
</option>                    
<?php
}
}
?>
</select>
<div class="pull-right"><?php echo $_smarty_tpl->tpl_vars['page']->value;?>
</div>
</form>
<?php }?>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "edit") {?>
<form id="defaultForm" enctype="multipart/form-data" method="post" action="manager.php?act=editsave&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">
<input name="id" type="hidden" id="id" value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" />
<div class="panel panel-default">
<div class="panel-heading">编辑用户</div>
<div class="panel-body">	

<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">主机名：</label>
<div class="col-sm-4 col-xs-12">
<input name="hostname" type="text" class="form-control" id="hostname" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['hostname'];?>
" />
<span class="help-block"></span>
</div>
</div>

<?php if ($_smarty_tpl->tpl_vars['groupid']->value == 1) {?>
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">用户组：</label>
<div class="col-sm-4 col-xs-12">
<select name="groupid" class="form-control" id="groupid">
<?php
$__section_loop_4_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['manager_dir_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_4_total = $__section_loop_4_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_4_total !== 0) {
for ($__section_loop_4_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_4_iteration <= $__section_loop_4_total; $__section_loop_4_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<option value="<?php echo $_smarty_tpl->tpl_vars['manager_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
" <?php if ($_smarty_tpl->tpl_vars['edit']->value['groupid'] == $_smarty_tpl->tpl_vars['manager_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id']) {?>selected="selected"<?php }?>><?php echo $_smarty_tpl->tpl_vars['manager_dir_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'];?>
</option>                    
<?php
}
}
?>
</select>
<span class="help-block"></span>
</div>
</div>
<?php }?>

<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">用户名：</label>
<div class="col-sm-4 col-xs-12">
<input name="username" type="text" class="form-control" id="username" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['username'];?>
" data-rule-required="true"  data-msg-required="请输入用户名" />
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
<label class="col-xs-12 col-sm-3 col-md-2 control-label">是否有效：</label>
<div class="col-sm-4 col-xs-12">
<select name="available"  class="form-control" id="available">
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['available'] == 1) {?>selected<?php }?>>有效</option>
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['available'] == 0) {?>selected<?php }?>>无效</option>
</select>
<span class="help-block"></span>
</div>
</div>

<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">真实姓名：</label>
<div class="col-sm-4 col-xs-12">
<input name="truename" type="text" class="form-control" id="truename" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['truename'];?>
" />
<span class="help-block"></span>
</div>
</div>

<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手　　机：</label>
<div class="col-sm-4 col-xs-12">
<input name="mobile" type="text" class="form-control" id="mobile" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['mobile'];?>
" />
<span class="help-block"></span>
</div>
</div>

<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">咨询二维码：</label>
<?php $_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>"avatar",'showpic'=>true), 0, true);
?>
</div>


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">关注二维码：</label>
<?php $_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>"wcpic",'showpic'=>true), 0, true);
?>
</div>


<?php if ($_smarty_tpl->tpl_vars['openwx']->value) {?>
<a name="weichat"></a>
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">扫一扫授权：</label>
<div class="col-sm-4 col-xs-12">
<?php 
global $weixin_setup,$root,$editlist;
$time=strtotime($date . ' +2 day');
$rename=md5($editlist['username'].$editlist['password']);
$url=urlencode($root.'/'.ADMINURL.'/index.php?act=oauth&user='.$editlist['username'].'&authcode='.$rename.'&time='.$time);
$adminurl="https://open.weixin.qq.com/connect/oauth2/authorize?appid=".$weixin_setup['wechat_appid']."&redirect_uri=".$url."&response_type=code&scope=snsapi_userinfo&state=STATE#wechat_redirect";
$rename=$rename.$time;

include_once('../phpqrcode/admin.php');
?>
<span class="help-block">让指定微信号扫一扫，无需管理员帐号密码，即可登陆后台。(该二维码48小时内有效)<Br /><Br />
如出现《redirect_uri参数错误》，请前往 MP后台->《公众号设置》->《功能设置》，设置《JS接口安全域名》及《网页授权域名》</span>
</div>
</div>


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">价格上浮：</label>
<div class="col-sm-9 col-xs-12">
<div class="input-group">
<span class="input-group-addon" id="prefix">上浮：</span><input name="discount" type="text" class="form-control" id="discount"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['discount'];?>
"  />
<span class="input-group-addon curpoint" id="copy_button" data-clipboard-text=""  >%</span>
</div>
<span class="help-block">写百分比，如上浮10%，则写10即可</span>
</div>
</div>
<?php if ($_smarty_tpl->tpl_vars['groupid']->value == 1) {?>
	  <div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">当用户组为子站帐号是时，是否允许子站帐号登陆后台：</label>
<div class="col-sm-4 col-xs-12">
<select name="islogin"  class="form-control" id="islogin">
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['islogin'] == 0) {?>selected<?php }?>>禁止</option>
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['islogin'] == 1) {?>selected<?php }?>>允许</option>
</select>
<span class="help-block"></span>
</div>
</div>
<?php }?>
	  
	  
	  
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">提醒公告：</label>
<div class="col-sm-9 col-xs-12">
<textarea name="content" class="form-control" ><?php echo $_smarty_tpl->tpl_vars['edit']->value['content'];?>
</textarea>
<span class="help-block">留空即使用主站公告</span>
</div>
</div>
<?php echo '<script'; ?>
 language="javascript">extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="content"]';
<?php echo '</script'; ?>
>


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">官方账户：</label>
<div class="col-sm-9 col-xs-12">
<textarea name="webacc" class="form-control" ><?php echo $_smarty_tpl->tpl_vars['edit']->value['webacc'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
<?php echo '<script'; ?>
 language="javascript">extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="webacc"]';
<?php echo '</script'; ?>
>



<?php if ($_smarty_tpl->tpl_vars['c']->value) {?>
<link rel="stylesheet" href="resource/css/bootstrap-tagsinput.css">
<div class="form-group clearfix" id="account">
<label class="col-md-2 control-label">已授权人员：</label>
<div class="col-md-10">
<input name="weixin_acount" id="weixin_acount" type="text" />
<span class="help-block">删除授权人员后，必须点击“提交”，才正式生效</span>
</div>
</div>
<?php echo '<script'; ?>
 src="resource/js/bootstrap-tagsinput.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 src="resource/js/app.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 src="resource/js/app_bs3.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
>
$('#weixin_acount').tagsinput({
  itemValue: 'value',
  itemText: 'text',
});
<?php
$__section_loop_5_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['c']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_5_total = $__section_loop_5_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_5_total !== 0) {
for ($__section_loop_5_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_5_iteration <= $__section_loop_5_total; $__section_loop_5_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
$('#weixin_acount').tagsinput('add', { "value": "<?php echo $_smarty_tpl->tpl_vars['c']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['openid'];?>
" , "text": "<?php echo $_smarty_tpl->tpl_vars['c']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['nickname'];?>
"  });
<?php
}
}
echo '</script'; ?>
>
<?php }?>

<?php }?>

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
