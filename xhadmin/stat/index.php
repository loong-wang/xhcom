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
$re10s = $db->query("SELECT * FROM $prefixsql order by time desc limit 0,1");				
$re10r = $db->getarray($re10s);
$time = getdate($re10r['time']);
$oyear = $time['year'];
$omon = $time['mon'];
$oday = $time['mday'];
//$time2 = mktime(0,0,0,$omon,$oday,$oyear);
$time2 = strtotime($oyear.'-'.$omon.'-'.$oday);
$time3 = $time2+86400;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>统计系统</title>
<link href="../skins/default/images/css.css" rel="stylesheet" type="text/css">
</head>
<body bgcolor="#FFFFFF" leftmargin="0" topmargin="0">
<table width="96%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td width="6%" height="8"></td>
    <td width="94%" height="8" class="txt"></td>
  </tr>
  <tr>
    <td height="20" colspan="2"> 
        <TABLE align=center bgColor=#c4c4c4 border=0 cellPadding=0 cellSpacing=0 
      width="100%">
          <TBODY>
            <TR>
              
          <TD> 
            <table border=0 cellpadding=4 cellspacing=1 width="100%" class="a">
              <tbody> 
              <tr id=cat> 
                <td height="25" valign="bottom" background="../skins/default/images/cat.gif" 
                bgcolor=#f1f1f1 class="txt" colspan="2"><div align="left"><b><img src="../skins/default/images/mac.gif" width="10" height="10"> 站点概况 </b></div></td>
              </tr>
<?
$re1s=$db->query("SELECT * FROM $prefixsql3 order by mtime asc limit 0,1");				
$re1r=$db->getarray($re1s);
?>
              <tr align=middle>
                <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="left">开始统计时间</div></td>
                <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="left">
                    <?
					$num1=strlen($re1r[myear]);
					for($i=0;$i<$num1;$i++){
						$num2=substr($re1r[myear],$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}		
					echo "-";
					$num1=strlen($re1r[mon]);
					for($i=0;$i<$num1;$i++){
						$num2=substr($re1r[mon],$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}
					echo "-";
					$num1=strlen($re1r[mday]);
					for($i=0;$i<$num1;$i++){
						$num2=substr($re1r[mday],$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}
					?>
                </div></td>
              </tr>
<?
$num=$db->getcount("SELECT * FROM $prefixsql3");	
?>
              <tr align=middle>
                <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="left">统计天数</div></td>
                <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="left">
                    <?
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?>
                </div></td>
              </tr>
              <tr align=middle>
                <td height="25" align=middle 
                background="../skins/default/images/bg.gif" 
                bgcolor=#ffffff><div align="left"><b><font color="#A87E00">今天网站流量统计</font></b></div></td>
                <td height="22" align=middle 
                background="../skins/default/images/bg.gif" 
                bgcolor=#ffffff>&nbsp;</td>
              </tr>
<?
$num=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' order by id");
?>
              <tr align=middle>
                <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="left">IP点击统计</div></td>
                <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="left">
                    <?
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?>
                </div></td>
              </tr>
<?
$num=$db->getcount("SELECT * FROM $prefixsql where time>='$time2' and time<='$time3' order by id");	
?>
              <tr align=middle>
                <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="left">页面浏览量统计</div></td>
                <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="left">
                    <?
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?>
                </div></td>
              </tr>
<?
$time10=time()-900;
$num=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time10' order by id");	
?>
              <tr align=middle>
                <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="left">当前在线人数</div></td>
                <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="left">
                    <?
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?>
                </div></td>
              </tr>
              <tr align=middle>
                <td height="25" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff>
					<div align="left"><b><font color="#A87E00">网站IP点击量统计</font></b></div>
				</td>
                <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff>&nbsp;</td>
              </tr>
<?
$re1s=$db->query("SELECT sum(ip) as sumip FROM $prefixsql3");				
$re1r=$db->getarray($re1s);
$num=ceil($re1r[sumip]);
?>			
              <tr align=middle> 
                <td width="68%" height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff>
					<div align="left">点击总计</div>
				</td>
                <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff width="32%">
					<div align="left">
					<?
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?>
					</div>
				</td>
              </tr>
<?
$re1s=$db->query("SELECT avg(ip) as avgip FROM $prefixsql3");				
$re1r=$db->getarray($re1s);
$num=ceil($re1r[avgip]);
$tj1=$num;
?>			  
              <tr align=middle>
                <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="left">每天平均点击数</div></td>
                <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="left">
                    <?
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?>
                </div></td>
              </tr>
              <tr align=middle>
                <td height="25" align=middle 
                background="../skins/default/images/bg.gif" 
                bgcolor=#ffffff><div align="left"><b><font color="#A87E00">页面浏览量统计</font></b></div></td>
                <td height="22" align=middle 
                background="../skins/default/images/bg.gif" 
                bgcolor=#ffffff>&nbsp;</td>
              </tr>
<?
$re1s=$db->query("SELECT sum(pv) as sumpv FROM $prefixsql3");				
$re1r=$db->getarray($re1s);
$num=$re1r[sumpv];
?>			  
              <tr align=middle>
                <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="left">页面浏览总计</div></td>
                <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="left">
                    <?
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?>
                </div></td>
              </tr>
<?
$re1s=$db->query("SELECT avg(pv) as avgpv FROM $prefixsql3");				
$re1r=$db->getarray($re1s);
$num=ceil($re1r[avgpv]);
$tj2=$num;
?>		
              <tr align=middle>
                <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="left">每天平均页面浏览量</div></td>
                <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="left">
                    <?
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?>
                </div></td>
              </tr>
              <tr align=middle>
                <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="left">每访问者平均页面浏览量</div></td>
                <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="left">
                    <?
					$num=@ceil($tj2/$tj1);
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}		
					?>
                </div></td>
              </tr>

 
              <tr align=middle> 
                <td colspan="2" align=middle 
                background="../skins/default/images/bg.gif" 
                bgcolor=#ffffff> </td>
              </tr>
              </tbody> 
            </table>
          </TD>
            </TR>
          </TBODY>
      </TABLE></td>
  </tr>
</table>
<table width="96%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> 
    <td height="16" class="a">&nbsp;</td>
  </tr>
  <tr> 
    <td height="16" class="a"><font color="#A87E00">※ 当前在线人数按900秒计算 </font></td>
  </tr>
</table>
</body>
</html>