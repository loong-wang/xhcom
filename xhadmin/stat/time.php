<?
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
            <td height="25" valign="bottom" background="../skins/default/images/cat.gif" bgcolor=#f1f1f1 class="txt" colspan="10"><div align="left"><b><img src="../skins/default/images/mac.gif" width="10" height="10"> 近30天动态表 </b> </div></td>
          </tr>
          <tr align=middle>
            <td width="15%" height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">日期</div></td>
            <td width="10%"  align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">点击数</div></td>
            <td width="10%"  align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">浏览量</div></td>
            <td width="10%"  align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">WIN2000</div></td>
            <td width="10%"  align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">WINXP</div></td>
            <td width="9%"  align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center"> IE6</div></td>
            <td width="9%"  align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">IE5</div></td>
            <td width="9%"  align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">firefox</div></td>
            <td width="9%"  align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">1024*768</div></td>
            <td width="9%"  align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">800*600</div>
                <div align="center"></div></td>
          </tr>
          <?
$re1s=$db->query("SELECT * FROM $prefixsql3 order by mtime desc limit 0,30");				
while($re1r=$db->getarray($re1s)){
?>
          <tr align=middle>
            <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center"><?echo $re1r[myear]."-".$re1r[mon]."-".$re1r[mday];?></div></td>
            <td height="22" background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center"><?
					$num=$re1r[ip];
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?></div></td>
            <td height="22" background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">
              <?
					$num=$re1r[pv];
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?>
            </div></td>
            <td height="22" background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">
              <?
					$num=$re1r[win2000];
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?>
            </div></td>
            <td height="22" background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">
              <?
					$num=$re1r[winxp];
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?>
            </div></td>
            <td height="22" background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">
              <?
					$num=$re1r[msie6];
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?>
            </div></td>
            <td height="22" background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">
              <?
					$num=$re1r[msie5];
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?>
            </div></td>
            <td height="22" background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">
              <?
					$num=$re1r[firefox];
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?> 
              </div></td>
            <td height="22" 
                background="../skins/default/images/bg.gif" 
                bgcolor=#ffffff><div align="center"> 
              <?
					$num=$re1r[pix1];
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?> 
              </div></td>
            <td height="22" 
                background="../skins/default/images/bg.gif" 
                bgcolor=#ffffff><div align="center"> </div>
                <div align="center">
                  <?
					$num=$re1r[pix2];
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?> 
                </div></td>
          </tr>
          <?
}
?>
          <tr align=middle>
            <td colspan="10" align=middle 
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
<TABLE align=center bgColor=#c4c4c4 border=0 cellPadding=0 cellSpacing=0 
      width="96%">
  <TBODY>
    <TR>
      <TD><table width="100%" border=0 align="center" cellpadding=4 cellspacing=1 class="a">
          <tbody>
            <tr id=cat>
              <td height="25" valign="bottom" background="../skins/default/images/cat.gif" bgcolor=#f1f1f1 class="txt" colspan="10"><div align="left"><b><img src="../skins/default/images/mac.gif" width="10" height="10"> 近24小时动态表 </b> </div></td>
            </tr>
            <tr align=middle>
              <td width="15%" height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">日期</div></td>
              <td width="10%"  align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">点击数</div></td>
              <td width="10%"  align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">浏览量</div></td>
              <td width="10%"  align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">WIN2000</div></td>
              <td width="10%"  align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">WINXP</div></td>
              <td width="9%"  align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center"> IE6</div></td>
              <td width="9%"  align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">IE5</div></td>
              <td width="9%"  align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">firefox</div></td>
              <td width="9%"  align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">1024*768</div></td>
              <td width="9%"  align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">800*600</div>
                  <div align="center"></div></td>
            </tr>
            <?
$re1s=$db->query("SELECT * FROM $prefixsql2 order by mtime desc limit 0,24");				
while($re1r=$db->getarray($re1s)){
?>
            <tr align=middle>
              <td height="22" align=middle background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center"><?echo $re1r[myear]."-".$re1r[mon]."-".$re1r[mday]." ".$re1r[hours];?></div></td>
              <td height="22" background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">
                  <?
					$num=$re1r[ip];
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?>
              </div></td>
              <td height="22" background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">
                  <?
					$num=$re1r[pv];
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?>
              </div></td>
              <td height="22" background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">
                  <?
					$num=$re1r[win2000];
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?>
              </div></td>
              <td height="22" background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">
                  <?
					$num=$re1r[winxp];
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?>
              </div></td>
              <td height="22" background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">
                  <?
					$num=$re1r[msie6];
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?>
              </div></td>
              <td height="22" background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">
                  <?
					$num=$re1r[msie5];
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?>
              </div></td>
              <td height="22" background="../skins/default/images/bg.gif" bgcolor=#ffffff><div align="center">
                  <?
					$num=$re1r[firefox];
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?>
              </div></td>
              <td height="22" 
                background="../skins/default/images/bg.gif" 
                bgcolor=#ffffff><div align="center">
                  <?
					$num=$re1r[pix1];
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?>
              </div></td>
              <td height="22" 
                background="../skins/default/images/bg.gif" 
                bgcolor=#ffffff><div align="center"> </div>
                  <div align="center">
                    <?
					$num=$re1r[pix2];
					$num1=strlen($num);
					for($i=0;$i<$num1;$i++){
						$num2=substr($num,$i,1);  
						echo "<img src=images/".$num2.".gif>";
					}				
					?>
                </div></td>
            </tr>
            <?
}
?>
            <tr align=middle>
              <td colspan="10" align=middle 
                background="../skins/default/images/bg.gif" 
                bgcolor=#ffffff></td>
            </tr>
      </table></TD>
    </TR>
  </TBODY>
</TABLE>
<table width="96%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> 
    <td height="16" class="a">&nbsp;</td>
  </tr>
  <tr> 
    <td height="16" class="a">&nbsp;</td>
  </tr>
</table>
</body>
</html>