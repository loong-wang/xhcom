<?php /* Smarty version 2.6.16, created on 2017-06-17 16:15:39
         compiled from skins/default/main_ipanel.html */ ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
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
</HTML>