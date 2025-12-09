<?php
/* Smarty version 3.1.33, created on 2020-04-24 14:21:04
  from 'E:\web\lh.020jt.com\syadmin\skins\default\zt_setup.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ea28550dcb835_68995987',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '5c1ae871932654297dbf48e85d896702626aa68a' => 
    array (
      0 => 'E:\\web\\lh.020jt.com\\syadmin\\skins\\default\\zt_setup.html',
      1 => 1584438017,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5ea28550dcb835_68995987 (Smarty_Internal_Template $_smarty_tpl) {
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
<BODY >



<div class="col-xs-12 col-lg-10">
										<ul class="nav nav-tabs">
		<li class="active"><a href="javascript:;;"><i class="icon-user"></i> 基础设置</a></li>	</ul>
<div class="main">
<form id="defaultForm" name="setupsave" method="post" action="setup.php?act=setupsave" enctype="multipart/form-data">
		<div class="panel panel-default">
			<div class="panel-heading">
				常用配置编辑
			</div>

			<div class="panel-body <?php if (!$_smarty_tpl->tpl_vars['admin']->value) {?>hide<?php }?>">
				<div class="form-group" id="account">
					<label class="col-xs-12 col-sm-3 col-md-2 control-label">网站语言选择</label>
					<div class="col-sm-9 col-xs-12">
                <input name="cn" type="checkbox" id="cn" value="1" onclick="return false" <?php if ($_smarty_tpl->tpl_vars['edit']->value['cn'] == 1) {?>checked="checked"<?php }?> />
				<input name="cn_lang" type="text" class="fmInput" id="cn_lang" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_lang'];?>
" size="2" maxlength="2" />
				<input type="checkbox" name="tk" value="1" id="tk" <?php if ($_smarty_tpl->tpl_vars['edit']->value['tk'] == 1) {?>checked="checked"<?php }?> />
				<input name="tk_lang" type="text" class="fmInput" id="tk_lang" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_lang'];?>
" size="2" maxlength="2" />
				<input type="checkbox" name="en" value="1" id="en" <?php if ($_smarty_tpl->tpl_vars['edit']->value['en'] == 1) {?>checked="checked"<?php }?> />
				<input name="en_lang" type="text" class="fmInput" id="cn_lang" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_lang'];?>
" size="2" maxlength="2" />
						<span class="help-block">开放签约确定的语言版本，私自开放无效！</span>
					</div>
				</div>
			</div>
			<div class="panel-body <?php if (!$_smarty_tpl->tpl_vars['admin']->value) {?>hide<?php }?>">
				<div class="form-group" id="account">
					<label class="col-xs-12 col-sm-3 col-md-2 control-label">前台默认语言</label>
					<div class="col-sm-9 col-xs-12">
					<select name="language" id="language"  class="form-control">
<?php if ($_smarty_tpl->tpl_vars['cn']->value == 1) {?><option value="cn" <?php if ($_smarty_tpl->tpl_vars['edit']->value['language'] == "cn") {?>selected="selected"<?php }?>><?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_lang'];?>
</option><?php }
if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?><option value="tk" <?php if ($_smarty_tpl->tpl_vars['edit']->value['language'] == "tk") {?>selected="selected"<?php }?>><?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_lang'];?>
</option><?php }
if ($_smarty_tpl->tpl_vars['en']->value == 1) {?><option value="en" <?php if ($_smarty_tpl->tpl_vars['edit']->value['language'] == "en") {?>selected="selected"<?php }?>><?php echo $_smarty_tpl->tpl_vars['edit']->value['en_lang'];?>
</option><?php }?>
                 </select>
						<span class="help-block">由工程师选择开通，私自更改无效！</span>
					</div>
				</div>
			</div>
			
			
			<div class="panel-body <?php if (!$_smarty_tpl->tpl_vars['admin']->value) {?>hide<?php }?>">
				<div class="form-group" id="account">
					<label class="col-xs-12 col-sm-3 col-md-2 control-label">开启定位号码</label>
					<div class="col-sm-9 col-xs-12">
<select name="setobs"  id="setobs" class="form-control">
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['setobs'] == 1) {?>selected="selected"<?php }?>>是</option>
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['setobs'] == 0) {?>selected="selected"<?php }?>>否</option>
</select>


						<span class="help-block">开启后，打开网站即显示客户端所在市场的号码</span>
					</div>
				</div>
			</div>
			
			
			
			
<div class="panel-body <?php if (!$_smarty_tpl->tpl_vars['admin']->value) {?>hide<?php }?>">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">开户手机版</label>
<div class="col-sm-9 col-xs-12">
<select name="phone"  id="phone" class="form-control">
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['phone'] == 1) {?>selected="selected"<?php }?>>是</option>
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['phone'] == 0) {?>selected="selected"<?php }?>>否</option>
</select>
<span class="help-block">改变该项设置后，请重新进入后台。由工程师操作开通，私自更改无效！</span>
</div>
</div>
</div>
<div class="panel-body <?php if (!$_smarty_tpl->tpl_vars['admin']->value) {?>hide<?php }?>">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手机版模型</label>
<div class="col-sm-9 col-xs-12">
<select name="phonetype"  id="phonetype" class="form-control">
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['phonetype'] == 0) {?>selected="selected"<?php }?>>PC自适应</option>
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['phonetype'] == 1) {?>selected="selected"<?php }?>>经典版</option>
<option value="2" <?php if ($_smarty_tpl->tpl_vars['edit']->value['phonetype'] == 2) {?>selected="selected"<?php }?>>触屏版</option>
<option value="3" <?php if ($_smarty_tpl->tpl_vars['edit']->value['phonetype'] == 3) {?>selected="selected"<?php }?>>2017旧版</option>
<option value="4" <?php if ($_smarty_tpl->tpl_vars['edit']->value['phonetype'] == 4) {?>selected="selected"<?php }?>>2018新版</option>
</select>
<span class="help-block">改变该项设置后，请重新进入后台。由工程师操作开通，私自更改无效！</span>
</div>
</div>
</div>

<div class="panel-body">
<div class="form-group " id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">网站名称</label>
<div class="col-sm-9 col-xs-12">
<?php if ($_smarty_tpl->tpl_vars['cn']->value == 1) {?>
<input name="cn_name" type="text" class="form-control" id="cn_name" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_name'];?>
" data-rule-required="true" data-msg-required="请输入网站名称" />
<?php }
if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<input name="tk_name" type="text" class="form-control" id="tk_name" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_name'];?>
" data-rule-required="true" data-msg-required="请输入网站名称" />
<?php }
if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<input name="en_name" type="text" class="form-control" id="en_name" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_name'];?>
" data-rule-required="true" data-msg-required="请输入网站名称" />
<?php }?>
<span class="help-block">请按顺序写上<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_lang'];
echo $_smarty_tpl->tpl_vars['edit']->value['tk_lang'];
echo $_smarty_tpl->tpl_vars['edit']->value['en_lang'];?>
文版本的网站名称</span>
</div>
</div>
</div>


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">关键字</label>
<div class="col-sm-9 col-xs-12">
<?php if ($_smarty_tpl->tpl_vars['cn']->value == 1) {?>
<input name="cn_key" type="text" class="form-control" id="cn_key" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_key'];?>
" />
<?php }
if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<input name="tk_key" type="text" class="form-control" id="tk_key" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_key'];?>
"/>
<?php }
if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<input name="en_key" type="text" class="form-control" id="en_key" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_key'];?>
"/>
<?php }?>
<span class="help-block">请按顺序写上<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_lang'];
echo $_smarty_tpl->tpl_vars['edit']->value['tk_lang'];
echo $_smarty_tpl->tpl_vars['edit']->value['en_lang'];?>
文版本的关键字</span>
</div>
</div>
</div>




<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">网站描述</label>
<div class="col-sm-9 col-xs-12">
<?php if ($_smarty_tpl->tpl_vars['cn']->value == 1) {?>
<textarea id="cn_other" style="height:150px;" name="cn_other" class="form-control" cols="60"><?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_other'];?>
</textarea>
<?php }
if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<textarea id="tk_other" style="height:150px;" name="tk_other" class="form-control" cols="60"><?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_other'];?>
</textarea>
<?php }
if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<textarea id="en_other" style="height:150px;" name="en_other" class="form-control" cols="60"><?php echo $_smarty_tpl->tpl_vars['edit']->value['en_other'];?>
</textarea>
<?php }?>
<span class="help-block">请按顺序写上<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_lang'];
echo $_smarty_tpl->tpl_vars['edit']->value['tk_lang'];
echo $_smarty_tpl->tpl_vars['edit']->value['en_lang'];?>
文版本的网站描述</span>
</div>
</div>
</div>



<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">提醒公告</label>
<div class="col-sm-9 col-xs-12">
<textarea name="webnotice" class="form-control" cols="60"><?php echo $_smarty_tpl->tpl_vars['edit']->value['webnotice'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
</div>
<?php echo '<script'; ?>
 language="javascript">extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="webnotice"]';<?php echo '</script'; ?>
>

<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">官方账户</label>
<div class="col-sm-9 col-xs-12">
<textarea name="webacc" class="form-control" cols="60"><?php echo $_smarty_tpl->tpl_vars['edit']->value['webacc'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
</div>


<?php echo '<script'; ?>
 language="javascript">extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="webacc"]';<?php echo '</script'; ?>
>


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">默认分页</label>
<div class="col-sm-9 col-xs-12">
<input name="pagesize" type="text" class="form-control" id="pagesize" value="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['edit']->value['pagesize'])===null||$tmp==='' ? 12 : $tmp);?>
" size="4" maxlength="4" data-rule-required="true" data-msg-required="请输入默认分页" />
<span class="help-block">默认的网站列表页分页页码</span>
</div>
</div>
</div>


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">发信邮箱</label>
<div class="col-sm-9 col-xs-12">
<input name="email" type="text" class="form-control" id="email" value="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['edit']->value['email'])===null||$tmp==='' ? 'service@020jt.com' : $tmp);?>
" data-rule-required="true" data-msg-required="请输入发信邮箱" />
<span class="help-block">发信时显示的发信人邮箱</span>
</div>
</div>
</div>

<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">客服手机：</label>
<div class="col-sm-9 col-xs-12">
<input name="notice_tel" type="text" class="form-control" id="notice_tel" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['notice_tel'];?>
" />
<span class="help-block"></span>
</div>
</div>
</div>

<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">网站缓存</label>
<div class="col-sm-9 col-xs-12">
<select name="cache" class="form-control" id="cache">
                    <option value="0" selected>不启用缓存</option>
                    <option value="10" >10秒</option>
                    <option value="30" >30秒</option>
                    <option value="60" >60秒</option>
                    <option value="90" >90秒</option>
                    <option value="180" >3分钟</option>
                    <option value="300" >5分钟</option>
                    <option value="600" >10分钟</option>
                    <option value="900" >15分钟</option>
                    <option value="1800" >半小时</option>
                    <option value="2700" >45分钟</option>
                    <option value="3600" >一小时</option>
                    <option value="7200" >二小时</option>
                    <option value="21600" >六小时</option>
                    <option value="43200" >十二小时</option>
                    <option value="86400" >二十四小时</option>
                    <option value="172800" >二天</option>
                    <option value="259200" >三天</option>
                    <option value="432000" >五天</option>
                    <option value="604800" >七天</option>
                    <option value="1209600" >半个月</option>
                    <option value="2419200" >一个月</option>
</select>		
				  
				  
				  
<span class="help-block">网站缓存建议在1小时以上，如果更新速度比较慢，每天只有几条消息，建议缓存设定1天左右。</span>
</div>
</div>
</div>

<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">页面缓存</label>
<div class="col-sm-9 col-xs-12">
<select name="cache_page" class="form-control" id="cache_page">
                <option value="0" selected>不启用缓存</option>
                <option value="10" >10秒</option>
                <option value="30" >30秒</option>
                <option value="60" >60秒</option>
                <option value="90" >90秒</option>
                <option value="180" >3分钟</option>
                <option value="300" >5分钟</option>
                <option value="600" >10分钟</option>
                <option value="900" >15分钟</option>
                <option value="1800" >半小时</option>
                <option value="2700" >45分钟</option>
                <option value="3600" >一小时</option>
                <option value="7200" >二小时</option>
                <option value="21600" >六小时</option>
                <option value="43200" >十二小时</option>
                <option value="86400" >二十四小时</option>
                <option value="172800" >二天</option>
                <option value="259200" >三天</option>
                <option value="432000" >五天</option>
                <option value="604800" >七天</option>
                <option value="1209600" >半个月</option>
                <option value="2419200" >一个月</option>
</select>
<span class="help-block">页面缓存建议在3天以上，如果启用页面缓存情况下更新模板，模板更新完后手动删除/cache下面所有文件。</span>
</div>
</div>
</div>

			
<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">本站二维码</label>
<div class="col-sm-9 col-xs-12"><?php 
include_once('../phpqrcode/index.php');
?>
<span class="help-block">保存和扫描该二维码，方便手机浏览网站！</span>
</div>
</div>
</div>
			
		</div>
<div class="form-group">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
<input type="hidden" name="token" value="56fde7ce" />
</div>


<div style="display:none">
<select name="html" class="fmInput" id="html">
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['html'] == 1) {?>selected="selected"<?php }?>>可视化-全功能</option>
<option value="2" <?php if ($_smarty_tpl->tpl_vars['edit']->value['html'] == 2) {?>selected="selected"<?php }?>>可视化-简洁版</option>
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['html'] == 0) {?>selected="selected"<?php }?>>非可视化编辑</option>
</select>
<select name="rewrite" class="fmInput" id="rewrite">
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['rewrite'] == 0) {?>selected="selected"<?php }?>>关闭</option>
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['rewrite'] == 1) {?>selected="selected"<?php }?>>开启</option>                  
</select>	

<input name="url" type="text" class="fmInput" id="url" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['url'];?>
" size="57" />
<select name="skins" class="fmInput" id="skins">
<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['skins_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<option value="<?php echo $_smarty_tpl->tpl_vars['skins_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)];?>
" <?php if ($_smarty_tpl->tpl_vars['skins_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)] == $_smarty_tpl->tpl_vars['edit']->value['skins']) {?>selected="selected"<?php }?>><?php echo $_smarty_tpl->tpl_vars['skins_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)];?>
</option>
<?php
}
}
?>
</select>
<input name="cn_logo" type="file" class="fmInput" id="cn_logo" size="50"/>
<input name="tk_logo" type="file" class="fmInput" id="tk_logo" size="50"/>
<input name="en_logo" type="file" class="fmInput" id="en_logo" size="50"/>
<input name="cn_copyright" type="text" class="fmInput" id="cn_copyright" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_copyright'];?>
" size="25" />
<input name="tk_copyright" type="text" class="fmInput" id="tk_copyright" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_copyright'];?>
" size="25" />
<input name="en_copyright" type="text" class="fmInput" id="en_copyright" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_copyright'];?>
" size="25" />
<input name="cn_tel" type="text" class="fmInput" id="cn_tel" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_tel'];?>
" size="25" />
<input name="tk_tel" type="text" class="fmInput" id="tk_tel" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_tel'];?>
" size="25" />
<input name="en_tel" type="text" class="fmInput" id="en_tel" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_tel'];?>
" size="25" />
<input name="cn_fax" type="text" class="fmInput" id="cn_fax" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_fax'];?>
" size="25" />
<input name="tk_fax" type="text" class="fmInput" id="tk_fax" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_fax'];?>
" size="25" />
<input name="en_fax" type="text" class="fmInput" id="en_fax" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_fax'];?>
" size="25" />
<input name="cn_address" type="text" class="fmInput" id="cn_address" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_address'];?>
" size="25" />
<input name="tk_address" type="text" class="fmInput" id="tk_address" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_address'];?>
" size="25" />
<input name="en_address" type="text" class="fmInput" id="en_address" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_address'];?>
" size="25" />
<input name="cn_postalcode" type="text" class="fmInput" id="cn_postalcode" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_postalcode'];?>
" size="25" />
<input name="tk_postalcode" type="text" class="fmInput" id="tk_postalcode" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_postalcode'];?>
" size="25" />
<input name="en_postalcode" type="text" class="fmInput" id="en_postalcode" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_postalcode'];?>
" size="25" />
<input name="cn_email" type="text" class="fmInput" id="cn_email" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_email'];?>
" size="25" />
<input name="tk_email" type="text" class="fmInput" id="tk_email" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_email'];?>
" size="25" />
<input name="en_email" type="text" class="fmInput" id="en_email" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_email'];?>
" size="25" />
<input name="cn_icp" type="text" class="fmInput" id="cn_icp" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_icp'];?>
" size="25" />
<input name="tk_icp" type="text" class="fmInput" id="cn_icp" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_icp'];?>
" size="25" />
<input name="en_icp" type="text" class="fmInput" id="cn_icp" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_icp'];?>
" size="25" />
<input name="cn_about" type="text" class="fmInput" id="cn_about" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_about'];?>
" size="25" maxlength="255" />
<input name="tk_about" type="text" class="fmInput" id="tk_about" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_about'];?>
" size="25" maxlength="255" />
<input name="en_about" type="text" class="fmInput" id="en_about" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_about'];?>
" size="25" maxlength="255" />
</div>


</form>
</div>
</div>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML><?php }
}
