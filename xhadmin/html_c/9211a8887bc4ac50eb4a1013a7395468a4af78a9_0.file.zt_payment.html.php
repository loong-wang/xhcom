<?php
/* Smarty version 3.1.33, created on 2020-05-21 17:21:37
  from '/wwwroot/xuanhao.com/xhadmin/skins/default/zt_payment.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ec6482128c986_62756958',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '9211a8887bc4ac50eb4a1013a7395468a4af78a9' => 
    array (
      0 => '/wwwroot/xuanhao.com/xhadmin/skins/default/zt_payment.html',
      1 => 1590049202,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5ec6482128c986_62756958 (Smarty_Internal_Template $_smarty_tpl) {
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
		<li class="active"><a href="javascript:;;"><i class="icon-user"></i> 支付设置</a></li>	</ul>
<div class="main">
<form id="defaultForm" name="setupsave" method="post" action="payment.php?act=setupsave" enctype="multipart/form-data">
		<div class="panel panel-default">
			<div class="panel-heading">
				支付宝设置
			</div>
<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">开启支付宝</label>
<div class="col-sm-9 col-xs-12">
<select name="alipay_status"  id="alipay_status" class="form-control" onchange="panleshow(this);">
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['alipay_status'] == 0) {?>selected="selected"<?php }?>>否</option>
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['alipay_status'] == 1) {?>selected="selected"<?php }?>>是</option>
</select>
<span class="help-block"></span>
</div>
</div>
</div>
<div id="party_panle" class="<?php if ($_smarty_tpl->tpl_vars['edit']->value['alipay_status'] == '0') {?>hide<?php }?>">
<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">应用ID,您的APPID</label>
<div class="col-sm-9 col-xs-12">
<input id="app_id" name="app_id" class="form-control" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['app_id'];?>
"></textarea>
<span class="help-block"></span>
</div>
</div>
</div>


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">商户私钥</label>
<div class="col-sm-9 col-xs-12">
<textarea id="merchant_private_key" style="height:150px;" name="merchant_private_key" class="form-control" cols="60"><?php echo $_smarty_tpl->tpl_vars['edit']->value['merchant_private_key'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
</div>


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">支付宝公钥</label>
<div class="col-sm-9 col-xs-12">
<textarea id="merchant_public_key" style="height:150px;" name="merchant_public_key" class="form-control" cols="60"><?php echo $_smarty_tpl->tpl_vars['edit']->value['merchant_public_key'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
</div>


</div>
</div>
		
		



<div class="panel panel-default">
			<div class="panel-heading">
				微信支付设置
			</div>
<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">开启微信支付</label>
<div class="col-sm-9 col-xs-12">
<select name="wxpay_status"  id="wxpay_status" class="form-control" onchange="panleshowed(this);">
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['wxpay_status'] == 0) {?>selected="selected"<?php }?>>否</option>
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['wxpay_status'] == 1) {?>selected="selected"<?php }?>>是</option>
</select>
<span class="help-block"></span>
</div>
</div>
</div>
<div id="party11_panle" class="<?php if ($_smarty_tpl->tpl_vars['edit']->value['wxpay_status'] == '0') {?>hide<?php }?>">
<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">商户号</label>
<div class="col-sm-9 col-xs-12">
<input id="wxmerchantid" name="wxmerchantid" class="form-control" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['wxmerchantid'];?>
">
<span class="help-block"></span>
</div>
</div>
</div>


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">商户私钥</label>
<div class="col-sm-9 col-xs-12">
<input id="wxkey" name="wxkey" class="form-control" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['wxkey'];?>
">
<span class="help-block"></span>
</div>
</div>
</div>

<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">公众号设置</label>
<div class="col-sm-9 col-xs-12">
 请先到《微信公众号》->《绑定设置》中进行绑定
<span class="help-block"></span>
</div>
</div>
</div>

</div>
</div>


<div class="alert alert-danger">
注意事项：<BR />
如需要原价支付，支付比例请设为 100，上限设置设为 0，即可。
</div>

<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">支付比例</label>
<div class="col-sm-9 col-xs-12">
<input id="percent" name="percent" class="form-control" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['percent'];?>
"></textarea>
<span class="help-block">单位%，填写范围1-100</span>
</div>
</div>
</div>


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">上限设置</label>
<div class="col-sm-9 col-xs-12">
<input id="maxpay" name="maxpay" class="form-control" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['maxpay'];?>
"></textarea>
<span class="help-block"></span>
</div>
</div>
</div>

<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">文本提示</label>
<div class="col-sm-9 col-xs-12">
<textarea id="remark" style="height:150px;" name="remark" class="form-control" cols="60"><?php echo $_smarty_tpl->tpl_vars['edit']->value['remark'];?>
</textarea>
<span class="help-block"></span>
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
</div>
</div>




<?php echo '<script'; ?>
 language="javascript">
function panleshow(obj){
val=$(obj).find("option:selected").val();
if(val==0){
$("#party_panle").addClass('hide');
}else{
$("#party_panle").removeClass('hide');
}
}


function panleshowed(obj){
val=$(obj).find("option:selected").val();
if(val==0){
$("#party11_panle").addClass('hide');
}else{
$("#party11_panle").removeClass('hide');
}
}


<?php echo '</script'; ?>
>




<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML><?php }
}
