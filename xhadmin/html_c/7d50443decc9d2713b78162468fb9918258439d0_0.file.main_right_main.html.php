<?php
/* Smarty version 3.1.33, created on 2019-07-19 16:59:12
  from '/file/wwwroot/gzjuteng.cn/adminc/skins/default/main_right_main.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d318660012eb2_36524381',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '7d50443decc9d2713b78162468fb9918258439d0' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/skins/default/main_right_main.html',
      1 => 1563526725,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
  ),
),false)) {
function content_5d318660012eb2_36524381 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML><HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</HEAD>

<BODY>

<div class="col-xs-12 col-lg-10">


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

  
  
</table>
</div>
</div>
</div>
</BODY></HTML><?php }
}
