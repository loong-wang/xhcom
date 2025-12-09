<?php
/* Smarty version 3.1.33, created on 2019-07-21 18:20:22
  from '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_extend.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d343c66d0a024_31994146',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '1d4c20a7656185da81ec74a667485ae0e60cce8a' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_extend.html',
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
function content_5d343c66d0a024_31994146 (Smarty_Internal_Template $_smarty_tpl) {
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
<?php }
echo '<script'; ?>
 language="javascript" src="js/jquery-1.83.js"><?php echo '</script'; ?>
>
</HEAD>
<BODY>
<div class="col-xs-12 col-lg-10">
<ul class="nav nav-tabs">
<li <?php if ($_smarty_tpl->tpl_vars['act']->value != "create") {?>class="active"<?php }?>><a href="extend.php?act=list">管理</a></li>
<?php if ($_smarty_tpl->tpl_vars['admin']->value == 1) {?><li <?php if ($_smarty_tpl->tpl_vars['act']->value == "create") {?>class="active"<?php }?>><a href="extend.php?act=create">添加</a></li><?php }?>
</ul>


<TABLE WIDTH=98% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
<TR>
    <TD HEIGHT=6></TD>
  </TR>
</TABLE>
<?php if ($_smarty_tpl->tpl_vars['act']->value == "create") {?>
<form id="defaultForm" name="create" enctype="multipart/form-data" method="post" action="extend.php?act=createsave">
<div class="panel panel-default">
<div class="panel-heading">编辑扩展字段</div>
			<div class="panel-body">
<?php if ($_smarty_tpl->tpl_vars['cn']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="cn_value" type="text" class="form-control" id="cn_value"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_value'];?>
" data-rule-required="true" data-msg-required="请输入标题"  />
<span class="help-block"></span>
</div>
</div>
<?php }
if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="tk_value" type="text" class="form-control" id="tk_value"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_value'];?>
" data-rule-required="true" data-msg-required="请输入标题"  />
<span class="help-block"></span>
</div>
</div>
<?php }
if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="en_value" type="text" class="form-control" id="en_value" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_value'];?>
" data-rule-required="true" data-msg-required="请输入标题"  />
<span class="help-block"></span>
</div>
</div>
<?php }?>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">排序： </label>
<div class="col-sm-9 col-xs-12">
<input name="compositor" type="text" class="form-control" id="compositor" value="0"   />
<span class="help-block"></span>
</div>
</div>




<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">类型：</label>
<div class="col-sm-9 col-xs-12">
<select id="typeof" name="typeof" onchange="hidesome();" class="form-control">
<option value="text" <?php if ($_smarty_tpl->tpl_vars['edit']->value['typeof'] == "text") {?>selected<?php }?>>文本框</option>
<option value="option" <?php if ($_smarty_tpl->tpl_vars['edit']->value['typeof'] == "option") {?>selected<?php }?>>下拉单选</option>
<option style="display:none;" value="checkbox" <?php if ($_smarty_tpl->tpl_vars['edit']->value['typeof'] == "checkbox") {?>selected<?php }?>>多选项</option>
<option value="file" <?php if ($_smarty_tpl->tpl_vars['edit']->value['typeof'] == "file") {?>selected<?php }?>>上传框</option>
<option value="textarea" <?php if ($_smarty_tpl->tpl_vars['edit']->value['typeof'] == "textarea") {?>selected<?php }?>>多行文本</option>
<option value="kindeditor" <?php if ($_smarty_tpl->tpl_vars['edit']->value['typeof'] == "kindeditor") {?>selected<?php }?>>编辑器</option>
</select>
<span class="help-block"></span>
</div>
</div>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">自动化：</label>
<div class="col-sm-9 col-xs-12">
<select id="automa" name="automa" class="form-control">
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['automa'] == "1") {?>selected<?php }?>>是</option>
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['automa'] == "0") {?>selected<?php }?>>否</option>
</select>
<span class="help-block"></span>
</div>
</div>



<?php if ($_smarty_tpl->tpl_vars['cn']->value == 1) {?>
<div class="form-group mod_pagesize" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">可选项目： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="cn_option" cols="30" rows="6" class="form-control"><?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_option'];?>
</textarea>
<span class="help-block">选项分别用,隔开，注意是英字状态下的逗号</span>
</div>
</div>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group mod_pagesize" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">可选项目： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="tk_option" cols="30" rows="6" class="form-control"><?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_option'];?>
</textarea>
<span class="help-block">选项分别用,隔开，注意是英字状态下的逗号</span>
</div>
</div>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group mod_pagesize" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">可选项目： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="en_option" cols="30" rows="6" class="form-control"><?php echo $_smarty_tpl->tpl_vars['edit']->value['en_option'];?>
</textarea>
<span class="help-block">选项分别用,隔开，注意是英字状态下的逗号</span>
</div>
</div>
<?php }?>


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">应用目录：</label>
<div class="col-sm-9 col-xs-12">
<table class="table table-hover">
<tbody><?php echo $_smarty_tpl->tpl_vars['product_dir_extend']->value;?>

</tbody>
</table>
<span class="help-block"></span>
</div>
</div>
</div></div>
<div class="form-group">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
</div>
</form>



<table width="98%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td height="16" class="a">&nbsp;</td>
  </tr>
  <tr>
    <td height="22" class="a"><font color="#A87E00">※ 请按要求填写相应内容。 </font></td>
  </tr>
  <tr>
    <td height="22" class="a"><font color="#A87E00">※ 如果需要在编辑器中上传图片请不要使用Maxthon等多窗口浏览器,推荐使用IE。 </font></td>
  </tr>
  <tr>
    <td height="22" class="a"><font color="#A87E00">※ 浏览器的广告拦截等功能可能会造成可视化编辑无法正常使用,解决方法是在广告拦截中添加本站点为白名单。</font></td>
  </tr>
</table>
<?php }
if ($_smarty_tpl->tpl_vars['act']->value == "list") {
if ($_smarty_tpl->tpl_vars['admin']->value == 1) {?>
<div class="input-group clearfix form-group">
<a class="btn btn-primary" href="extend.php?act=create"><i class="fa fa-plus"></i> 添加新字段</a>
</div>
<?php }?>
<form action="contact.php?act=groupconfirm&url=L2FkbWluYy9jb250YWN0LnBocD9hY3Q9bGlzdCZwYWdlPTE=" method="post">
<div class="cleatfix">
<div class="panel panel-info">
<div class="panel-heading">扩展字段管理(*系统自带扩展不可删除*)</div>
<div class="panel-body">
<div class="table-responsive panel-body">
<table class="table table-hover">
					<thead>
						<tr>
							<th class="row-hover">标题<i></i></th>
							<th style="width:100px;">应用ID<i></i></th>
							<th style="width:50px;">类型<i></i></th>
							<th style="width:250px;">列表调用<i></i></th>
							<th style="width:250px;">内容页调用</th>
							<th style="width:130px;">操作</th>
						</tr>
			</thead>
					<tbody>
<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['extend_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
 <tr>
<td><?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['cn_value'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['applyto'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['typeof'];?>
</td>
<td><pre>&lt;!--{insert name="get_parms" did=$prolist[loop].id langs=$language exid=<?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
}--&gt;</pre></td>
<td><pre>&lt;!--{insert name="get_parms" did=$view.id langs=$language exid=<?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
}--&gt;</pre></td>
<td class="manage-menu"><a href="extend.php?act=edit&id=<?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">编辑</a>
 <a href="extend.php?act=truconfirm&id=<?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">清空</a> 
<?php if ($_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['isdef']) {
} else { ?><a href="extend.php?act=delconfirm&id=<?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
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
</form>
<?php }?>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "edit") {?>



<form id="defaultForm" name="edit" enctype="multipart/form-data" method="post" action="extend.php?act=editsave&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">
<input name="id" type="hidden" id="id" value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" />
<div class="panel panel-default">
<div class="panel-heading">编辑扩展字段</div>
			<div class="panel-body">
<?php if ($_smarty_tpl->tpl_vars['cn']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="cn_value" type="text" class="form-control" id="cn_value"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_value'];?>
" data-rule-required="true" data-msg-required="请输入标题"  />
<span class="help-block"></span>
</div>
</div>
<?php }
if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="tk_value" type="text" class="form-control" id="tk_value"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_value'];?>
" data-rule-required="true" data-msg-required="请输入标题"  />
<span class="help-block"></span>
</div>
</div>
<?php }
if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="en_value" type="text" class="form-control" id="en_value" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_value'];?>
" data-rule-required="true" data-msg-required="请输入标题"  />
<span class="help-block"></span>
</div>
</div>
<?php }?>


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">排序： </label>
<div class="col-sm-9 col-xs-12">
<input name="compositor" type="text" class="form-control" id="compositor" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['compositor'];?>
"   />
<span class="help-block"></span>
</div>
</div>


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">类型：</label>
<div class="col-sm-9 col-xs-12">
<select id="typeof" name="typeof" onchange="hidesome();" class="form-control">
<option value="text" <?php if ($_smarty_tpl->tpl_vars['edit']->value['typeof'] == "text") {?>selected<?php }?>>文本框</option>
<option value="option" <?php if ($_smarty_tpl->tpl_vars['edit']->value['typeof'] == "option") {?>selected<?php }?>>下拉单选</option>
<option style="display:none;" value="checkbox" <?php if ($_smarty_tpl->tpl_vars['edit']->value['typeof'] == "checkbox") {?>selected<?php }?>>多选项</option>
<option value="file" <?php if ($_smarty_tpl->tpl_vars['edit']->value['typeof'] == "file") {?>selected<?php }?>>上传框</option>
<option value="textarea" <?php if ($_smarty_tpl->tpl_vars['edit']->value['typeof'] == "textarea") {?>selected<?php }?>>多行文本</option>
<option value="kindeditor" <?php if ($_smarty_tpl->tpl_vars['edit']->value['typeof'] == "kindeditor") {?>selected<?php }?>>编辑器</option>
</select>
<span class="help-block"></span>
</div>
</div>


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">自动化：</label>
<div class="col-sm-9 col-xs-12">
<select id="automa" name="automa" class="form-control">
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['automa'] == "1") {?>selected<?php }?>>是</option>
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['automa'] == "0") {?>selected<?php }?>>否</option>
</select>
<span class="help-block"></span>
</div>
</div>




<?php if ($_smarty_tpl->tpl_vars['cn']->value == 1) {?>
<div class="form-group mod_pagesize" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">可选项目： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="cn_option" cols="30" rows="6" class="form-control"><?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_option'];?>
</textarea>
<span class="help-block">选项分别用,隔开，注意是英字状态下的逗号</span>
</div>
</div>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group mod_pagesize" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">可选项目： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="tk_option" cols="30" rows="6" class="form-control"><?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_option'];?>
</textarea>
<span class="help-block">选项分别用,隔开，注意是英字状态下的逗号</span>
</div>
</div>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group mod_pagesize" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">可选项目： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="en_option" cols="30" rows="6" class="form-control"><?php echo $_smarty_tpl->tpl_vars['edit']->value['en_option'];?>
</textarea>
<span class="help-block">选项分别用,隔开，注意是英字状态下的逗号</span>
</div>
</div>
<?php }?>


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">应用目录：</label>
<div class="col-sm-9 col-xs-12">



<table class="table table-hover">
<tbody>
<?php echo $_smarty_tpl->tpl_vars['product_dir_extend']->value;?>

</tbody>
</table>
<span class="help-block"></span>
</div>
</div>
</div></div>
<div class="form-group">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
</div>
</form>





<?php }
if ($_smarty_tpl->tpl_vars['act']->value == "view") {
}?>

<?php echo '<script'; ?>
 language="javascript">
function downup(obj){
cname=$jq(obj).attr('id');
ischeck=$jq(obj).attr('checked');
$jq(":checkbox[id^='"+cname+"']").each(function(){
if (typeof(ischeck) == "undefined") {
   $jq(this).attr("checked", false);
}else{
   $jq(this).attr("checked", true);
}
});
}
<?php
$__section_loop_1_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['applyto']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_1_total = $__section_loop_1_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_1_total !== 0) {
for ($__section_loop_1_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_1_iteration <= $__section_loop_1_total; $__section_loop_1_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
$jq(":checkbox[value='<?php echo $_smarty_tpl->tpl_vars['applyto']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)];?>
']").attr("checked", true);
<?php
}
}
echo '</script'; ?>
>
<?php echo '<script'; ?>
 language="javascript">
function hidesome(){
typeid=$jq("#typeof").val();
if(typeid=='option' || typeid=='checkbox'){
$jq(".mod_pagesize").show();
}else{
$jq(".mod_pagesize").hide();
}
}
hidesome();
<?php echo '</script'; ?>
>
</div>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML><?php }
}
