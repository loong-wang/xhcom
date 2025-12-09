<?php
/* Smarty version 3.1.33, created on 2019-06-19 08:54:16
  from 'E:\web\kh165\adminc\skins\default\main_right_main.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d0987b85141c1_28090500',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'f1c55dc6bad60051864e7f34c9ddca43c1f0d6ae' => 
    array (
      0 => 'E:\\web\\kh165\\adminc\\skins\\default\\main_right_main.html',
      1 => 1547279128,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
  ),
),false)) {
function content_5d0987b85141c1_28090500 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML><HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>巨腾信息科技有限公司管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</HEAD>

<BODY>

<div class="col-xs-12 col-lg-10">
<div class="panel panel-info">
		<div class="panel-heading">欢迎使用巨腾信息网站管理系统</div>
		<div class="panel-body table-responsive">
		<table class="table table-hover">
			<tr>
				<th style="width:250px;">程序版本</th>
				<td>巨腾 JTWEB 5.0 网站专业定制版</td>
			</tr>
			<tr>
				<th>产品系列</th>
				<td>						您的产品是商业版, 没有官方授权, 不能用于其它用途
									</td>
			</tr>
			<tr>
				<th>联系电话</th>
				<td>020- 82568945 82568946</td>
			</tr>
			<tr>
				<th>公司网站</th>
				<td><a href="http://www.020jt.com" target="_blank"><font color="#CCCCCC">http://www.020jt.com</font></a></td>
			</tr>
			<tr>
				<th>公司地址</th>
				<td>广州市天河区东圃黄村大道2号润农商务中心2栋2210房</td>
			</tr>
		</table>
</div>
</div>

<div class="panel panel-info">
<div class="panel-heading">服务器参数</div>
<div class="panel-body table-responsive">
<table width="100%" cellpadding="3" cellspacing="0" class="table table-hover">
  <tr>
    <td>服务器域名/IP地址</td>
    <td colspan="3">
<?php echo @get_current_user();?> - <?php echo $_SERVER['SERVER_NAME'];?>(<?php if('/'==DIRECTORY_SEPARATOR){echo $_SERVER['SERVER_ADDR'];}else{echo @gethostbyname($_SERVER['SERVER_NAME']);} ?>)&nbsp;&nbsp;你的IP地址是：<?php echo @$_SERVER['REMOTE_ADDR'];?></td>
  </tr>
  <tr>
    <td>服务器标识</td>
    <td colspan="3"><?php if($sysInfo['win_n'] != ''){echo $sysInfo['win_n'];}else{echo @php_uname();};?></td>
  </tr>
  <tr>
    <td width="13%">服务器操作系统</td>
    <td width="37%"><?php $os = explode(" ", php_uname()); echo $os[0];?> &nbsp;内核版本：<?php if('/'==DIRECTORY_SEPARATOR){echo $os[2];}else{echo $os[1];} ?></td>
    <td width="13%">服务器解译引擎</td>
    <td width="37%"><?php echo $_SERVER['SERVER_SOFTWARE'];?></td>
  </tr>
    <tr>
    <td>服务器端口</td>
    <td><?php echo $_SERVER['SERVER_PORT'];?></td>
    <td>系统平均负载</td>
    <td><em><span id="loadAvg"><?php echo $load;?></span></em></td>
  </tr>
  <tr>
    <td>服务器语言</td>
    <td><?php echo getenv("HTTP_ACCEPT_LANGUAGE");?></td>
    <td>绝对路径</td>
    <td><?php echo $_SERVER['DOCUMENT_ROOT']?str_replace('\\','/',$_SERVER['DOCUMENT_ROOT']):str_replace('\\','/',dirname(__FILE__));?></td>
  </tr>

  
  <tr>
    <td>操作文档</td>
    <td><a target="_blank" href="http://www.020jt.com/panle-pdf.pdf">PDF点击下载</a></td>
    <td></td>
    <td></td>
  </tr>
</table>
</div>
</div>
</div>
</BODY></HTML><?php }
}
