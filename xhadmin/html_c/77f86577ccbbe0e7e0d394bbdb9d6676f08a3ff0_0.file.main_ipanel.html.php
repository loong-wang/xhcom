<?php
/* Smarty version 3.1.33, created on 2019-07-19 16:59:11
  from '/file/wwwroot/gzjuteng.cn/adminc/skins/default/main_ipanel.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d31865fc24425_03281418',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '77f86577ccbbe0e7e0d394bbdb9d6676f08a3ff0' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/skins/default/main_ipanel.html',
      1 => 1563526716,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5d31865fc24425_03281418 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML><HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<LINK href="skins/default/images/style.css" type=text/css rel=stylesheet>
<META content="MSHTML 6.00.2900.2876" name=GENERATOR>
<SCRIPT language=JavaScript>
var menu_id=1;

function setPointer(element,over_flag,menu_id_over) {
  if(menu_id!=menu_id_over) {
     if(over_flag==1)
        element.bgColor="#B3D1FF";
     else
        element.bgColor="#EEEEEE";
  }
}

var init_flag=0;
function init_menu() {
  init_flag++;

  if(init_flag==2)
     view_menu(1);
}

function view_menu(id) {
  menu_id=id;
  for(i=1;i<=6;i++) {
     menu_i="menu_"+i;
     if(i==id)
        color_i="#D9E8FF";
     else
        color_i="#EEEEEE";

     if(i<=3)
        menu_top.document.all(menu_i).bgColor=color_i;
     else
        menu_bottom.document.all(menu_i).bgColor=color_i;
  }
}

function openURL(URL) {
    parent.table_index.main.location=URL;
}
</SCRIPT>
</HEAD>
<FRAMESET id=frame1 name="frame1" border=0 frameSpacing=0 frameBorder=no>
<FRAME name=menu src="main_menu.php" frameBorder=0 noResize>
</FRAMESET><noframes></noframes>
</HTML><?php }
}
