<?php
/* Smarty version 3.1.33, created on 2019-07-22 10:31:03
  from '/file/wwwroot/gzjuteng.cn/adminc/weixin/skins/wxpay.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d351fe70aa459_06417048',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '500ba327ba782a2a9eb6ab82957b09a054a0b114' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/weixin/skins/wxpay.html',
      1 => 1562055131,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5d351fe70aa459_06417048 (Smarty_Internal_Template $_smarty_tpl) {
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
		<li class="active"><a href="javascript:;;"><i class="icon-user"></i> 微信支付接口设置</a></li>	</ul>
		
		
<div class="alert alert-danger">
注意事项：<BR />
1)：使用该系统时，请确认该服务号(订阅号)已经成功认证；<br />
2)：请确认已经在MP后台开通了微信支付功能；<Br />
3)：确认证书已经安装，请将开通时官方发送过来的cert.zip文件，解压所有内容并复制到［<strong>根目录\wxpay\cert</strong>］上
</div>


		
<div class="main">
<form id="defaultForm" name="setupsave" method="post" action="weixin.php?model=<?php echo $_smarty_tpl->tpl_vars['model']->value;?>
&act=save" enctype="multipart/form-data">
		<div class="panel panel-default">
			<div class="panel-heading">
				<?php echo $_smarty_tpl->tpl_vars['atitle']->value;?>

			</div>

<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">微信支付商户号</label>
<div class="col-sm-9 col-xs-12">
<input name="mchid" type="text" class="form-control" id="mchid" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['mchid'];?>
" data-rule-required="true" data-msg-required="请输入微信支付商户号" />
<span class="help-block">成功开通微信支付的时候，让官方提供</span>
</div>
</div>
</div>

<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">API密钥</label>
<div class="col-sm-9 col-xs-12">
<input readonly="" name="paymen_key" type="text" class="form-control" id="paymen_key" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['paymen_key'];?>
" />
<span class="help-block">此内容自动生成，请复制到微信支付商户后台上，点<a href="https://pay.weixin.qq.com/index.php/account/api_cert" target="_blank">这里</a></span>
</div>
</div>
</div>


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">支付授权目录</label>
<div class="col-sm-9 col-xs-12">
<input readonly="" name="squrl" type="text" class="form-control" id="squrl" value="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/wxpay/payment/"  />
<span class="help-block">此内容自动生成，请复制到这［<strong>MP后台</strong> -> <strong>微信支付</strong> -> <strong>开发配置</strong> -> <strong>支付授权目录</strong>］</span>
</div>
</div>
</div>


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">测试授权目录</label>
<div class="col-sm-9 col-xs-12">
<input readonly="" name="texturl" type="text" class="form-control" id="texturl" value="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/wxpay/example/"  />
<span class="help-block">此内容自动生成，请复制到这［<strong>MP后台</strong> -> <strong>微信支付</strong> -> <strong>开发配置</strong> -> <strong>测试授权目录</strong>］</span>
</div>
</div>
</div>

<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">支付回调URL</label>
<div class="col-sm-9 col-xs-12">
<input readonly="" name="returnurl" type="text" class="form-control" id="returnurl" value="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/wxpay/payment/native_notify.php"  />
<span class="help-block">此内容自动生成，请复制到这［<strong>MP后台</strong> -> <strong>微信支付</strong> -> <strong>开发配置</strong> -> <strong>支付回调URL</strong>］</span>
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
