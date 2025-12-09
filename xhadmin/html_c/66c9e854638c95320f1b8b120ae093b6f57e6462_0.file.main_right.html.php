<?php
/* Smarty version 3.1.33, created on 2019-07-24 18:38:37
  from '/www/wwwroot/zblhao/adminc/skins/default/main_right.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d38352d3b78b4_49765536',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '66c9e854638c95320f1b8b120ae093b6f57e6462' => 
    array (
      0 => '/www/wwwroot/zblhao/adminc/skins/default/main_right.html',
      1 => 1563526716,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5d38352d3b78b4_49765536 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML><HEAD><TITLE>right</TITLE>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2900.2876" name=GENERATOR>
</HEAD>
<SCRIPT language="JavaScript">
function openParentURL(URL)
{
    parent.document.location.href=URL;
}
function leftmenu_ctrl()
{
	parent.leftmenu_ctrl();
}
<?php echo '</script'; ?>
>
<style type="text/css">
<!--
body {
	background-image: url(skins/default/images/mainbg.gif);background-repeat: no-repeat; background-attachment: fixed;
}
-->
</style>


<?php echo '<script'; ?>
 language="javascript">
function ret(obj){
if(typeof(top.msg)=='undefined') return;
curWwwPath=obj.contentWindow.location.href;
top.msg(curWwwPath);	
}
<?php echo '</script'; ?>
>




<FRAMESET border=0 frameSpacing=0 frameBorder=NO cols="*">
	<FRAME onload="ret(this);" name=right_main src="main_right_main.php" frameBorder=0 noResize>
</FRAMESET>

<noframes></noframes>
</HTML>
<?php }
}
