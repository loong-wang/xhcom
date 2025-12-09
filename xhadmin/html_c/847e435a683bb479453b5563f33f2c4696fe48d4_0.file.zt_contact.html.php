<?php
/* Smarty version 3.1.33, created on 2019-07-20 13:40:05
  from '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_contact.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d32a9352bc0e9_77339233',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '847e435a683bb479453b5563f33f2c4696fe48d4' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_contact.html',
      1 => 1563526725,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:model/uploadfile.html' => 6,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5d32a9352bc0e9_77339233 (Smarty_Internal_Template $_smarty_tpl) {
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
</HEAD>
<BODY>
<div class="col-xs-12 col-lg-10">
<ul class="nav nav-tabs">
<li <?php if ($_smarty_tpl->tpl_vars['act']->value != "create") {?>class="active"<?php }?>><a href="contact.php?act=list">管理</a></li>
<li <?php if ($_smarty_tpl->tpl_vars['act']->value == "create") {?>class="active"<?php }?>><a href="contact.php?act=create">添加</a></li>
</ul>



<?php if ($_smarty_tpl->tpl_vars['act']->value == "create") {?>

<form id="defaultForm" name="create" method="post" action="contact.php?act=createsave" onSubmit="return check()" enctype="multipart/form-data">
<div class="panel panel-default">
<div class="panel-heading">添加首页横幅</div>
			<div class="panel-body">
			
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="cn_title" type="text" class="form-control" id="cn_title" data-rule-required="true" data-msg-required="请输入标题" />
<span class="help-block"></span>
</div>
</div>

<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="tk_title" type="text" class="form-control" id="tk_title" data-rule-required="true" data-msg-required="请输入标题" />
<span class="help-block"></span>
</div>
</div>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="en_title" type="text" class="form-control" id="en_title" data-rule-required="true" data-msg-required="请输入标题" />
<span class="help-block"></span>
</div>
</div>
<?php }?>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">链接：</label>
<div class="col-sm-9 col-xs-12">
<input name="link" type="text" class="form-control" id="link"  data-rule-required="true" data-msg-required="请输入链接" />
<span class="help-block">使用外部链接请填写</span>
</div>
</div>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">排序：</label>
<div class="col-sm-9 col-xs-12">
<input name="compositor" type="text" class="form-control" id="compositor" value="0" />
<span class="help-block">最大6位整数，升序排列,支持负数</span>
</div>
</div>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">是否显示</label>
<div class="col-sm-9 col-xs-12">
<select name="available"  class="form-control" id="available">
<option value="1">显示</option>
<option value="0">不显示</option>
</select>
<span class="help-block"></span>
</div>
</div>





<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">图片： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<?php $_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>"cn_pic",'showpic'=>true), 0, false);
?>
</div>


<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">图片： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<?php $_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>"tk_pic",'showpic'=>true), 0, true);
?>
</div>
<?php }
if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">图片： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<?php $_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>"en_pic",'showpic'=>true), 0, true);
}?>
</div></div>
<div class="form-group">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
</div>
</div>
</form>	
<?php }
if ($_smarty_tpl->tpl_vars['act']->value == "list") {?>
<div class="input-group clearfix form-group">
<a class="btn btn-primary" href="contact.php?act=create"><i class="fa fa-plus"></i> 添加首页横幅</a>
</div>
<form action="contact.php?act=groupconfirm&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
" method="post">
<div class="cleatfix">
			<div class="panel panel-info">
		<div class="panel-heading">首页横幅</div>
		<div class="panel-body">
<div class="table-responsive panel-body">
<table class="table table-hover">
					<thead>
						<tr>
						<th style="width:30px"></th>
							<th class="row-hover">标题<i></i></th>
							<th style="width:210px;">链接<i></i></th>
							<th style="width:230px;">图片<i></i></th>
							<th style="width:50px;">排序<i></i></th>
							<th style="width:100px;">显示</th>
							<th style="width:100px;">操作</th>
						</tr>


		
		
			</thead>
					<tbody>
 <?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['contact_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<tr>
<td><input name="moderate[]" type="checkbox" id="moderate" value="<?php echo $_smarty_tpl->tpl_vars['contact_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
"></td>
<td><?php echo $_smarty_tpl->tpl_vars['contact_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['cn_title'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['contact_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['link'];?>
</td>
<td><?php if ($_smarty_tpl->tpl_vars['contact_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['cn_pic']) {?><img height="60" src="../upload/system/<?php echo $_smarty_tpl->tpl_vars['contact_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['cn_pic'];?>
"><?php }?></td>
<td><?php echo $_smarty_tpl->tpl_vars['contact_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['compositor'];?>
</td>
<td><?php if ($_smarty_tpl->tpl_vars['contact_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['available'] == 1) {?><img src="skins/default/images/check_inline.gif" width="12" height="14" border="0" /><?php } else { ?><img src="skins/default/images/decline_inline.gif" width="12" height="14" /><?php }?></td>
<td class="manage-menu"><a href="contact.php?act=edit&id=<?php echo $_smarty_tpl->tpl_vars['contact_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">编辑</a> <a href="contact.php?act=delconfirm&id=<?php echo $_smarty_tpl->tpl_vars['contact_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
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
<input type="radio" name="operation" value="available" /><font color="#0066ff"> 显示</font>
<input name="operation" type="radio" value="del" checked="checked" /><font color="#FF5B5B"> 删除</font>
<div class="pull-right"><?php echo $_smarty_tpl->tpl_vars['page']->value;?>
</div>

</form>


<?php }?>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "edit") {?>



<form id="defaultForm" name="edit" enctype="multipart/form-data" method="post" action="contact.php?act=editsave&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
" onSubmit="return echeck()">
<input name="id" type="hidden" id="id" value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" />
<div class="panel panel-default">
<div class="panel-heading">编辑首页横幅</div>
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
<label class="col-xs-12 col-sm-3 col-md-2 control-label">链接：</label>
<div class="col-sm-9 col-xs-12">
<input name="link" type="text" class="form-control" id="link"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['link'];?>
" data-rule-required="true" data-msg-required="请输入链接"   />
<span class="help-block">使用外部链接请填写</span>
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





<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">图片： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<?php $_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>"cn_pic",'showpic'=>true), 0, true);
if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">图片： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<?php $_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>"tk_pic",'showpic'=>true), 0, true);
?>
</div>
<?php }
if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">图片： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<?php $_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>"en_pic",'showpic'=>true), 0, true);
?>
</div>
<?php }?>
</div></div>
<div class="form-group">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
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
