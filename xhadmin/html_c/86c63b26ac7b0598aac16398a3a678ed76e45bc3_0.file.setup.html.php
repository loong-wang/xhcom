<?php
/* Smarty version 3.1.33, created on 2019-07-03 10:54:11
  from '/file/wwwroot/gzjuteng.cn/adminc/weixin/skins/setup.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d1c18d35d3222_42520329',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '86c63b26ac7b0598aac16398a3a678ed76e45bc3' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/weixin/skins/setup.html',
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
function content_5d1c18d35d3222_42520329 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>巨腾信息科技有限公司管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</HEAD>
<BODY >



<div class="col-xs-12 col-lg-10">
<ul class="nav nav-tabs">
		<li class="active"><a href="javascript:;;"><i class="icon-user"></i> 微信公众号</a></li>	</ul>
		
		
<div class="alert alert-danger">
注意事项：<BR />
1)：使用该系统时，请确认该服务号(订阅号)已经成功认证；<br />
2)：该页面的操作设置，请由服务商进行，非专业人员请勿操作；<Br />
</div>


		
<div class="main">
<form id="defaultForm" name="setupsave" method="post" action="weixin.php?model=<?php echo $_smarty_tpl->tpl_vars['model']->value;?>
&act=setupsave" enctype="multipart/form-data">
		<div class="panel panel-default">
			<div class="panel-heading">
				<?php echo $_smarty_tpl->tpl_vars['atitle']->value;?>

			</div>

<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">URL</label>
<div class="col-sm-9 col-xs-12">
<input name="wechat_url" type="text" class="form-control" id="wechat_url" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['wechat_url'];?>
" data-rule-required="true" data-msg-required="请输入URL" />
<span class="help-block">由制作方提供系统与公众号连接。</span>
</div>
</div>
</div>

<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">TOKEN</label>
<div class="col-sm-9 col-xs-12">
<input name="wechat_token" type="text" class="form-control" id="wechat_token" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['wechat_token'];?>
" data-rule-required="true" data-msg-required="请输入TOKEN" />
<span class="help-block">请自行填写字符串，然后提交到公众号设置上。</span>
</div>
</div>
</div>


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">ENCODING_AES_KEY</label>
<div class="col-sm-9 col-xs-12">
<input name="encoding_aes_key" type="text" class="form-control" id="encoding_aes_key" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['encoding_aes_key'];?>
" data-rule-required="true" data-msg-required="请输入ENCODING_AES_KEY" />
</div>
</div>
</div>



<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">APPID</label>
<div class="col-sm-9 col-xs-12">
<input name="wechat_appid" type="text" class="form-control" id="wechat_appid" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['wechat_appid'];?>
" data-rule-required="true" data-msg-required="请输入APPID" />
</div>
</div>
</div>

<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">APPSECRET</label>
<div class="col-sm-9 col-xs-12">
<input name="wechat_appsecret" type="text" class="form-control" id="wechat_appsecret" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['wechat_appsecret'];?>
" data-rule-required="true" data-msg-required="请输入APPSECRET" />
</div>
</div>
</div>








<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">进度模式</label>
<div class="col-sm-9 col-xs-12">
<select name="status" class="form-control" id="status">
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['status'] == 0) {?>selected<?php }?>>微信对接中</option>
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['status'] == 1) {?>selected<?php }?>>正式使用</option>
</select>

</div>
</div>
</div>

			

			
		</div>
<div class="form-group">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
<input type="hidden" name="token" value="56fde7ce" />
 <input name="button" type="button" class="btn btn-danger pull-right" value="模块数据初始化"  onclick='clearall();'>
 <input name="button" type="button" class="btn btn-success  pull-center" value="授权修复"  onclick='rebuit();'>
</div>





</form>
</div>
</div>

<?php echo '<script'; ?>
 language="javascript">
function clearall(){
var result = confirm('确认要模块数据初始化吗？进程进行后，本系统记录的公众号数据将被清空(网站数据不受影响)');  
if(result){}else{return;}
location.href='weixin.php?model=<?php echo $_smarty_tpl->tpl_vars['model']->value;?>
&act=clearall';
}


function rebuit(){
var result = confirm('出现错误代码为40001，微信返回错误信息：invalid credential时，可使用此功能进行修改');  
if(result){}else{return;}
location.href='weixin.php?model=<?php echo $_smarty_tpl->tpl_vars['model']->value;?>
&act=rebuit';
}


<?php echo '</script'; ?>
>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML><?php }
}
