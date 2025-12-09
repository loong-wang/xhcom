<?php
/* Smarty version 3.1.33, created on 2019-07-23 20:27:34
  from '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_share.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d36fd36be6403_92348115',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a55a3711e7ecc102f9b463f5f9b7eb2504020084' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_share.html',
      1 => 1563526727,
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
function content_5d36fd36be6403_92348115 (Smarty_Internal_Template $_smarty_tpl) {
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

<?php if ($_smarty_tpl->tpl_vars['act']->value == "list") {?>

<img src="images/share_phone.jpg" /><Br /><Br />
<div class="alert alert-danger">
注意事项：<BR />
1)：使用该功能时，请确认该服务号已经成功认证；<br />
2)：该页面的操作设置，请由服务商进行，非专业人员请勿操作；<Br />
</div>



<form id="defaultForm" name="setupsave" method="post" action="share.php?act=setupsave" enctype="multipart/form-data">
<div class="panel panel-default">
<div class="panel-heading">手机分享</div>
<div class="panel-body">


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">启用：</label>
<div class="col-sm-9 col-xs-12">
<select name="sha_actvie"  class="form-control" id="sha_actvie">
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['sha_actvie'] == 1) {?>selected="selected"<?php }?>>是</option>
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['sha_actvie'] == 0) {?>selected="selected"<?php }?>>否</option>
</select>
<span class="help-block"></span>
</div>
</div>




<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">默认图标：</label>
<?php $_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>"sha_logo",'showpic'=>true), 0, false);
?>


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">公众号APPID：</label>
<div class="col-sm-9 col-xs-12">
<input name="sha_appid" type="text" class="form-control" id="sha_appid" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['sha_appid'];?>
" data-rule-required="true" data-msg-required="公众号APPID" />
<span class="help-block"></span>
</div>
</div>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">公众号APPSECRET：</label>
<div class="col-sm-9 col-xs-12">
<input name="sha_appsecret" type="text" class="form-control" id="sha_appsecret" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['sha_appsecret'];?>
" data-rule-required="true" data-msg-required="公众号APPSECRET" />
<span class="help-block"></span>
</div>
</div>





</div></div>
<div class="form-group">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
<input type="reset" class="btn btn-danger" value="重置" /> 
</div>
</form>	




<?php }
$_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML><?php }
}
