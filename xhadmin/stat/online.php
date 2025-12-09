<?php
// - SESSION安全检测
@session_start();
if (empty($_SESSION['userid'])) {
	exit('您没有权限进入该页面!!!!');
}

// - 调用配置文件
require_once('../../include/config.php'); // 调用配置文件
require_once('../../include/db_mysql.php'); // 调用数据库类
require_once('../../include/common.inc.php'); // 调用公共配置文件
require_once('../../include/colib/Smarty.class.php'); // 调用Smarty模板处理程序
require_once("../../include/smarty_adminc_con.php"); // 调用smarty配置文件

// - 用户组安全检测
$re01s = $db->query("select uid,username,password,groupid from {$prefix}_members where uid={$_SESSION['userid']}");
$re01r = $db->getarray($re01s);
$re02s = $db->query("select * from {$prefix}_groups where id={$re01r['groupid']}");
$re02r = $db->getarray($re02s);
if ($re02r['manager']!=1) {
	exit('您没有权限进入后台管理系统!!!!');
}

$prefixsql = $prefix."_stat";
$prefixsql2 = $prefix."_stath";
$prefixsql3 = $prefix."_statd";
$prefixsql4 = $prefix."_statip";
$prefixsql5 = $prefix."_statt";
$prefixsql6 = $prefix."_stat_ipk";
$prefixsql7 = $prefix."_stat_site";
$prefixsql8 = $prefix."_stat_acc";
$prefixsql9 = $prefix."_stat_ser";
$prefixsql10 = $prefix."_stat_serkey";

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>统计系统</title>
<link href="../skins/default/images/css.css" rel="stylesheet" type="text/css">
</head>
<body bgcolor="#FFFFFF" leftmargin="0" topmargin="0">
<table width="90%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
<TABLE align=center bgColor=#c4c4c4 border=0 cellPadding=0 cellSpacing=0 
      width="96%">
  <TBODY>
    <TR>
      <TD><table width="100%" border=0 align="center" cellpadding=4 cellspacing=1 class="a">
        <tbody>
          <tr id=cat>
            <td height="25" valign="bottom" background="../skins/default/images/cat.gif" bgcolor=#f1f1f1 class="txt" colspan="2"><div align="left"><b><img src="../skins/default/images/mac.gif" width="10" height="10"> 当前在线用户列表 </b> </div></td>
          </tr>
          <tr align=middle>
            <td width="23%" height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">IP</div></td>
            <td width="77%"  align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">来自</div></td>
            </tr>
          <?
$time10=time()-900;
$re1s=$db->query("SELECT DISTINCT ip FROM $prefixsql where time>='$time10' order by id");				
while($re1r=$db->getarray($re1s)){
?>
          <tr align=middle>
            <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center"><?echo $re1r[ip];?></div></td>
            <td height="22" background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="left">
              <?
			  $ip=$re1r[ip];
			  						$ip2=explode(".", $ip);
						$ipn=($ip2[0]*256*256*256)+($ip2[1]*256*256)+($ip2[2]*256)+$ip2[3];
						$re16s=$db->query("SELECT * FROM $prefixsql6 where ip1<='$ipn' order by ip1 desc limit 0,1");				
						$re16r=$db->getarray($re16s);
						if($re16r[city]=="myphp.cn"){
							$city="";
						}else{
							$city=$re16r[city];
						}
						$come=$re16r[country].$city;	
						echo $come;
								  ?></div></td>
            </tr>
          <?
}
?>
          <tr align=middle>
            <td colspan="2" align=middle 
                background="../skins/default/images/bg.gif" 
                bgcolor=#ffffff></td>
          </tr>
      </table></TD>
    </TR>
  </TBODY>
</TABLE>
<table width="90%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>