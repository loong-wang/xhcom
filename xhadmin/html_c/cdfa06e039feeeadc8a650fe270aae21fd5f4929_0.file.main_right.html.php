<?php
/* Smarty version 3.1.33, created on 2020-03-14 11:59:26
  from '/wwwroot/91yffs.com/adminc/skins/default/main_right.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5e6c569e31ceb8_99317054',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'cdfa06e039feeeadc8a650fe270aae21fd5f4929' => 
    array (
      0 => '/wwwroot/91yffs.com/adminc/skins/default/main_right.html',
      1 => 1563526716,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5e6c569e31ceb8_99317054 (Smarty_Internal_Template $_smarty_tpl) {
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
