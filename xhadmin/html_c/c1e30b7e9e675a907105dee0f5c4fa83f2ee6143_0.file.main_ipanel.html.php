<?php
/* Smarty version 3.1.33, created on 2020-04-24 10:42:41
  from 'E:\web\lh.020jt.com\syadmin\skins\default\main_ipanel.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ea25221b58b93_91758908',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'c1e30b7e9e675a907105dee0f5c4fa83f2ee6143' => 
    array (
      0 => 'E:\\web\\lh.020jt.com\\syadmin\\skins\\default\\main_ipanel.html',
      1 => 1585015419,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5ea25221b58b93_91758908 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML><HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<LINK href="skins/default/images/style.css" type=text/css rel=stylesheet>
<META content="MSHTML 6.00.2900.2876" name=GENERATOR>
<?php echo '<script'; ?>
 src="resource/js/lib/jquery-1.11.1.min.js"><?php echo '</script'; ?>
>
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
window.onload=function(){
 
 
  $(window.frames["menu"].document).find("#frame").find("li").each(function(){
    url = $(this).find("a").attr("href");
	str = $(this).html().replace(/<\/?[^>]*>/g, '');
    $(window.parent.document).find("#phoneli").append('<h4><a href="'+url+'" target="right_main">'+str+'</a></h4><bR>');
  });
  
  $(window.frames["menu"].document).find("#frame1").find("li").each(function(){
    url = $(this).find("a").attr("href");
	str = $(this).html().replace(/<\/?[^>]*>/g, '');
    $(window.parent.document).find("#orderli").append('<h4><a href="'+url+'" target="right_main">'+str+'</a></h4><bR>');
  });
  
}
</SCRIPT>
</HEAD>
<FRAMESET id=frame1 name="frame1" border=0 frameSpacing=0 frameBorder=no>
<FRAME name=menu src="main_menu.php" frameBorder=0 noResize>
</FRAMESET><noframes></noframes>
</HTML><?php }
}
