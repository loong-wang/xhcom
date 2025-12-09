<?php
/* Smarty version 3.1.33, created on 2020-04-24 10:42:42
  from 'E:\web\lh.020jt.com\syadmin\skins\default\main_right.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ea25222db6732_27074165',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '65feebd05e779ff9d3678f18b96b101db3ea5d5e' => 
    array (
      0 => 'E:\\web\\lh.020jt.com\\syadmin\\skins\\default\\main_right.html',
      1 => 1584428788,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5ea25222db6732_27074165 (Smarty_Internal_Template $_smarty_tpl) {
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
