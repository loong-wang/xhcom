<?php
// - SESSION安全检测
@session_start();
if (empty($_SESSION['userid'])) {
	exit('您没有权限进入该页面!!!!');
}

// - 调用配置文件
require_once('../include/config.php'); // 调用配置文件
require_once('../include/db_mysql.php'); // 调用数据库类
require_once('../include/common.inc.php'); // 调用公共配置文件
require_once('../include/colib/Smarty.class.php'); // 调用Smarty模板处理程序
require_once("../include/smarty_adminc_con.php"); // 调用smarty配置文件

// - 用户组安全检测
$re01s = $db->query("select uid,username,password,groupid from {$prefix}_members where uid={$_SESSION['userid']}");
$re01r = $db->getarray($re01s);
$re02s = $db->query("select * from {$prefix}_groups where id={$re01r['groupid']}");
$re02r = $db->getarray($re02s);
if ($re02r['manager']!=1) {
	exit('您没有权限进入后台管理系统!!!!');
}

// - 更高权限的安全认证

$MPID = substr(md5($_SERVER['REMOTE_ADDR'].$_SERVER['HTTP_USER_AGENT'].$safe), 7, 5);
if ($MPID != $_SESSION['MPID']) {
	// 如果正常情况下出现以下警告语句，请将下行注释或者删除
	exit('警告!你的资料已被系统记录，请务非法进入系统!!!!');
}
require_once('../include/function.php'); // 调用函数库
require_once('../include/phpzip.php');

$act = $_GET['act'];
if($act == ""){
	$act = "manage";
} 
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML>
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=utf-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<link href="../adminc/skins/default/images/css.css" rel="stylesheet" type="text/css">
<script language="javascript" type="text/javascript" src="../adminc/skins/include/editor.js"></script>
<title>硕美网站管理平台</title>
<style type="text/css">
			<!--
			.style1 {color: #D4D4D4}
			-->
        </style>
<SCRIPT language=JavaScript>
		function check() {
			if (skins.skinsname.value==""){
				alert("请输入模板套系标题！");
				skins.skinsname.focus();		
				return false;
			}
		}
		</SCRIPT>
</HEAD>
<BODY BGCOLOR=#FFFFFF LEFTMARGIN=0 TOPMARGIN=0>
<table width="96%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td height="4"></td>
  </tr>
</table>
<?
if($act=="bak"){
	$time=getdate(time());
	$urlzip=$_GET[url]."_".$time["year"]."-".$time["mon"]."-".$time["mday"].".zip";
	$archive = new PclZip($urlzip);
	$v_list = $archive->create($_GET[url]."/");
	if ($v_list === 0) {
		die("没有发现这个模板套系目录");
	}
	$text="模板套系已经备份成功";
?>
<TABLE WIDTH=96% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
  <TR>
    <TD WIDTH=100% HEIGHT=20><TABLE ALIGN=CENTER BGCOLOR=#C4C4C4 BORDER=0 CELLPADDING=0 CELLSPACING=0 WIDTH=100%>
      <TR>
        <TD><TABLE BORDER=0 CELLPADDING=4 CELLSPACING=1 WIDTH=100%>
          <TR id=cat>
            <TD WIDTH=100% HEIGHT=25 VALIGN=BOTTOM BACKGROUND="../adminc/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt>模板套系已经备份成功</TD>
          </TR>
          <TR ALIGN=MIDDLE>
            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../adminc/images/bg.gif" BGCOLOR=#FFFFFF><TABLE WIDTH=100% BORDER=0 CELLPADDING=0 CELLSPACING=1>
              <TR>
                <TD height="25"><DIV ALIGN=CENTER CLASS=txt><? echo "已经备份成功,路径为/skins/".$urlzip." 文件大小为".ceil(filesize($urlzip)/1000)."K";?></DIV></TD>
              </TR>
              <TR>
                <TD HEIGHT=25><div align="center"><span class="txt"><a href="<? echo $urlzip;?>">点击下载</a> <a href="skins.php?act=filedel&url=<? echo $urlzip;?>">删除</a></span></div></TD>
              </TR>
              <TR>
                <TD HEIGHT=25><DIV ALIGN=CENTER CLASS=txt><a href="../adminc/skins/skins.php?act=manage"><U>点击这里返回模板套系信息管理...</U></A></DIV></TD>
              </TR>
              <TR>
                <TD HEIGHT=2 BGCOLOR=#F2F2F2></TD>
              </TR>
            </TABLE></TD>
          </TR>
        </TABLE></TD>
      </TR>
    </TABLE></TD>
  </TR>
</TABLE>
<?
}elseif($act=="addsave"){
	$upload_file=$_FILES['skins']['tmp_name'];
	$itime=time();	
	$upload_file_name=$_FILES['skins']['name'];
	$urlname = explode(".", $upload_file_name);
	$urlname2 = substr($upload_file_name,strrpos($upload_file_name,'.')+1);  
	if($urlname[1]=="zip" and $urlname2=="zip"){
		if($upload_file){
			$file_size_max = 100000000000;// 1M限制文件上传最大容量(bytes)
			$store_dir = "../skins/";// 上传文件的储存位置
			$accept_overwrite = 0;//是否允许覆盖相同文件
					// 检查文件大小
			if ($upload_file_size > $file_size_max) {
				$text1="对不起，你的文件容量大于规定";
				exit;
			}	
			if (file_exists($store_dir.$upload_file_name) && !$accept_overwrite) {
				$text2="服务器上已有相同文件名的模板套系文件";
				//exit;
			}else{
				if (!move_uploaded_file($upload_file,$store_dir.$upload_file_name)) {
					$text3="复制文件失败";
					exit;
				} else{
					$text3="你已成功导入了模板套系文件";
				}
			}
		}
	}else{
		$text1="";
		$text2="";
		$text3="请上传模板格式文件";
	}
	//$url="../skins/".$_FILES['skins']['name'];
	//$urlname = explode(".", $url);
	//$archive = new PclZip($url);
	//echo $archive->create('41/');	
	//if ($archive->extract(PCLZIP_OPT_ADD_PATH, $urlname[0], PCLZIP_OPT_REMOVE_PATH, "41") === 0) {
	//	die("上传模板套系出错");
	//}
	//@unlink("../skins/".$url);	
?>
<meta http-equiv='refresh' content='2;url=../adminc/skins/skins.php'>
<table width="96%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td width="100%" height="20"><TABLE align=center bgColor=#c4c4c4 border=0 cellPadding=0 cellSpacing=0 width="100%">
      <TR>
        <TD><TABLE border=0 cellPadding=4 cellSpacing=1 width="100%">
          <TR align=middle>
            <TD width="100%" height="22" align=middle background="../adminc/images/bg.gif" bgColor=#ffffff><table width="100%"  border="0" cellpadding="0" cellspacing="1">
              <tr>
                <td height="5"></td>
              </tr>
              <tr>
                <td height="22"><div align="center" class="txt"><?echo $text1.$text2.$text3;?></div></td>
              </tr>
              <tr>
                <td height="2" bgcolor="#F2F2F2"></td>
              </tr>
              
            </table></TD>
          </TR>
        </TABLE></TD>
      </TR>
    </TABLE></td>
  </tr>
</table>
<?
} elseif($act=="dirdel") {
	$time = getdate(time());
	$urlzip=$_GET['url'].'_'.$time['year'].'-'.$time['mon'].'-'.$time['mday'].'.zip';
	$archive = new PclZip($urlzip);
	$v_list = $archive->create($_GET['url'].'/');
	if ($v_list === 0) {
		die("没有发现这个模板套系目录");
	}
	
	$re01s = $db->query("select * from {$prefix}_setup where id=1");
	$re01r = $db->getarray($re01s);	
	if($re01r['skins'] == $_GET['url']) {
		$db->update("update {$prefix}_setup set skins='default' where id=1");
	}
	mydelete($_GET['url']);	
	
?>
<TABLE WIDTH=96% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
  <meta http-equiv='refresh' content='1;url=../adminc/skins/skins.php?act=manage'>
  <TR>
    <TD WIDTH=100% HEIGHT=20><TABLE ALIGN=CENTER BGCOLOR=#C4C4C4 BORDER=0 CELLPADDING=0 CELLSPACING=0 WIDTH=100%>
      <TR>
        <TD><TABLE BORDER=0 CELLPADDING=4 CELLSPACING=1 WIDTH=100%>
          <TR id=cat>
            <TD WIDTH=100% HEIGHT=25 VALIGN=BOTTOM BACKGROUND="../adminc/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt>模板套系已经删除成功</TD>
          </TR>
          <TR ALIGN=MIDDLE>
            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../adminc/images/bg.gif" BGCOLOR=#FFFFFF><TABLE WIDTH=100% BORDER=0 CELLPADDING=0 CELLSPACING=1>
              <TR>
                <TD><DIV ALIGN=CENTER CLASS=txt>模板套系已经删除成功....</DIV></TD>
              </TR>
              <TR>
                <TD HEIGHT=30><DIV ALIGN=CENTER CLASS=txt><a href="../adminc/skins/skins.php?act=manage"><U>正在跳转中..如果无法跳转，请点击此处！</U></A></DIV></TD>
              </TR>
              <TR>
                <TD HEIGHT=2 BGCOLOR=#F2F2F2></TD>
              </TR>
            </TABLE></TD>
          </TR>
        </TABLE></TD>
      </TR>
    </TABLE></TD>
  </TR>
</TABLE>
<?
}elseif($act=="filedel"){
	@unlink($_GET[url]);
?>
<TABLE WIDTH=96% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
  <meta http-equiv='refresh' content='1;url=../adminc/skins/skins.php?act=manage'>
  <TR>
    <TD WIDTH=100% HEIGHT=20><TABLE ALIGN=CENTER BGCOLOR=#C4C4C4 BORDER=0 CELLPADDING=0 CELLSPACING=0 WIDTH=100%>
      <TR>
        <TD><TABLE BORDER=0 CELLPADDING=4 CELLSPACING=1 WIDTH=100%>
          <TR id=cat>
            <TD WIDTH=100% HEIGHT=25 VALIGN=BOTTOM BACKGROUND="../adminc/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt>模板文件已经删除成功</TD>
          </TR>
          <TR ALIGN=MIDDLE>
            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../adminc/images/bg.gif" BGCOLOR=#FFFFFF><TABLE WIDTH=100% BORDER=0 CELLPADDING=0 CELLSPACING=1>
              <TR>
                <TD><DIV ALIGN=CENTER CLASS=txt>模板文件已经删除成功....</DIV></TD>
              </TR>
              <TR>
                <TD HEIGHT=30><DIV ALIGN=CENTER CLASS=txt><a href="../adminc/skins/skins.php?act=manage"><U>正在跳转中..如果无法跳转，请点击此处！</U></A></DIV></TD>
              </TR>
              <TR>
                <TD HEIGHT=2 BGCOLOR=#F2F2F2></TD>
              </TR>
            </TABLE></TD>
          </TR>
        </TABLE></TD>
      </TR>
    </TABLE></TD>
  </TR>
</TABLE>
<?
}elseif($act=="unbak"){
	$url = "../skins/".$_GET['url'];
	$urlname = explode(".", $url);
	$archive = new PclZip($url);
	//echo $archive->create('41/');	
	if ($archive->extract(PCLZIP_OPT_ADD_PATH, $urlname[0], PCLZIP_OPT_REMOVE_PATH, "41") === 0) {
		die("恢复模板套系出错");
	}
?>
<TABLE WIDTH=96% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
  <meta http-equiv='refresh' content='1;url=../adminc/skins/skins.php?act=manage'>
  <TR>
    <TD WIDTH=100% HEIGHT=20><TABLE ALIGN=CENTER BGCOLOR=#C4C4C4 BORDER=0 CELLPADDING=0 CELLSPACING=0 WIDTH=100%>
      <TR>
        <TD><TABLE BORDER=0 CELLPADDING=4 CELLSPACING=1 WIDTH=100%>
          <TR id=cat>
            <TD WIDTH=100% HEIGHT=25 VALIGN=BOTTOM BACKGROUND="../adminc/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt>模板套系已经恢复成功</TD>
          </TR>
          <TR ALIGN=MIDDLE>
            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../adminc/images/bg.gif" BGCOLOR=#FFFFFF><TABLE WIDTH=100% BORDER=0 CELLPADDING=0 CELLSPACING=1>
              <TR>
                <TD><DIV ALIGN=CENTER CLASS=txt>模板套系已经恢复成功....</DIV></TD>
              </TR>
              <TR>
                <TD HEIGHT=30><DIV ALIGN=CENTER CLASS=txt><a href="../adminc/skins/skins.php?act=manage"><U>正在跳转中..如果无法跳转，请点击此处！</U></A></DIV></TD>
              </TR>
              <TR>
                <TD HEIGHT=2 BGCOLOR=#F2F2F2></TD>
              </TR>
            </TABLE></TD>
          </TR>
        </TABLE></TD>
      </TR>
    </TABLE></TD>
  </TR>
</TABLE>
<?
}
?>
</BODY>
</HTML>