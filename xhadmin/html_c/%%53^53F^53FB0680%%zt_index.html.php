<?php /* Smarty version 2.6.16, created on 2017-06-17 16:15:24
         compiled from skins/default/zt_index.html */ ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<TITLE>巨腾信息科技有限公司管理平台</TITLE>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "skins/default/script.html", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<script language="javascript" src="../include/ajax/jquery.pack.js"></script>
<script language="javascript" type="text/javascript"> 
// 加载后执行的代码
$(document).ready(function() {
	$(".username").focus();  
});
function regetImage(obj) {
    var today = new Date();
	var today_ms = ""
		+ today.getFullYear() + (today.getMonth() + 1) + today.getDate()
		+ today.getMinutes() + today.getSeconds() + today.getMilliseconds();
    obj.src = '../include/auth/getimage.php?' + today_ms;
}
</script>


<script type="text/javascript">
function showTime()
{


var today = new Date();


$.ajax({
   type: "POST",
   url: "index.php?act=checkin"+"&time="+today.toString(),
   data: "",
   success: function(msg){
     if(msg){
      location.href='main.php';
	 }
   }
});



}
 
 
 
$(function(){ 
 setInterval (showTime, 3000);
});


</script>



</head>

<body>

<!--[if lt IE 9]>
            <div id="shadeBg" class="update-layer"></div>
            <div id="update-dialog" class="noticeFrame">
                <div class="frameTop">
                    <span class="frameClsBtn" id="frameCloseBtn"></span>
                    <span class="notcieTitle">系统提示：</span>
                </div>
                <p class="noticeContent">
                    尊敬的用户：
                    <br />
                    <span>您好，系统已暂停对IE8及以下浏览器的支持，请尽快更新浏览器版本或使用巨腾推荐浏览器。</span>
                </p>
                <div class="frameImg"></div>
                <div class="frameFooter">
                    <a class="downloadBrowserBtn" href="http://www.020jt.com/FirefoxPortable.rar" target="_blank"><span></span>推荐下载</a>
                </div>
            </div>
<link href="skins/default/images/index.css" rel="stylesheet">
<!--<![endif]-->

<script language="javascript">
$("#frameCloseBtn").click(function(){ $("#shadeBg,#update-dialog").hide();}); 

</script>





<style>
	@media screen and (max-width:767px){.login .panel.panel-default{width:90%; min-width:300px;}}
	@media screen and (min-width:768px){.login .panel.panel-default{width:70%;}}
	@media screen and (min-width:1200px){.login .panel.panel-default{width:50%;}}
</style>


<?php if ($this->_tpl_vars['openwx']): ?>
<div id="contactweixin">
<?php 
global $weixin_setup,$root;
$client=md5(time());
if($_COOKIE['client']){
$client=$_COOKIE['client'];
}else{
setcookie('client', $client,0);
}
$url=urlencode($root.'/adminc/index.php?act=mflogin&client='.$client);
$adminurl="https://open.weixin.qq.com/connect/oauth2/authorize?appid=".$weixin_setup['wechat_appid']."&redirect_uri=".$url."&response_type=code&scope=snsapi_userinfo&state=STATE#wechat_redirect";
include_once('../phpqrcode/admin.php');
echo '<br /><br />已授权微信号<br />可直接扫一扫登录后台';
 ?>
</div>
<?php endif; ?>

<form name="loginform" id="defaultForm" action="index.php?act=login" method="post">
<div class="login">
<div class="logo">
		<a href="./?refresh" ></a>
	</div>
	<div class="clearfix" style="margin-bottom:5em;">
	
		<div class="panel panel-default container">
			<div class="panel-body">

					<div class="form-group input-group">
						<div class="input-group-addon"><i class="fa fa-user"></i></div>
						<input name="username" type="text" class="form-control input-lg" placeholder="请输入用户名登录"  data-rule-required="true" data-msg-required="请输入用户名登录" >
					</div>
					<div class="form-group input-group">
						<div class="input-group-addon"><i class="fa fa-unlock-alt"></i></div>
						<input name="password" type="password" class="form-control input-lg" placeholder="请输入登录密码"  data-rule-required="true" data-msg-required="请输入登录密码" >
					</div>
<?php if ($this->_tpl_vars['auth'] == 1): ?>
					<div class="form-group input-group" style="width:300px;">
						<div class="input-group-addon"><i class="fa fa-cog fa-spin"></i></div>
						<input name="validate" type="text" class="form-control input-lg" placeholder="请输入验证码"  data-rule-required="true" data-msg-required="请输入验证码" >
<span class="input-group-addon"><img src="../include/auth/getimage.php" style="cursor: 'pointer';" onClick="regetImage(this);" alt="如果看不清楚验证码，可以点击更换新的验证码。" /></span>
						
					</div>
<?php endif; ?>
<div class="form-group">
						
						<div class="pull-left"><input type="submit" id="submit"  name="submit"  value="登录" class="btn btn-primary btn-lg" />
						</div>
					</div>
			</div>
		</div>
	</div>
	<div class="center-block footer" role="footer">
		<div class="text-center">
			<a href="http://www.020jt.com/about/093042008.html" target="_blank">关于巨腾</a>&nbsp;&nbsp;<a href="http://www.020jt.com/about/093052008.html" target="_blank">联系巨腾</a> &nbsp; &nbsp; 		</div>
		<div class="text-center">
© Powered by 020jt.com. 2008-2016, All Rights Reserved.</div>
	</div>
</div>
</form>

<script>
var h = document.documentElement.clientHeight-80;
$('#imgverify').prop('src', './index.php?c=utility&a=code&r='+Math.round(new Date().getTime()));
$(".login").css('min-height',h);
$('#toggle').click(function() {
	$('#imgverify').prop('src', './index.php?c=utility&a=code&r='+Math.round(new Date().getTime()));
	return false;
});
</script>







</body>
</html>