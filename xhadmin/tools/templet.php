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

// - 更高权限的安全认证

$MPID = substr(md5($_SERVER['REMOTE_ADDR'].$_SERVER['HTTP_USER_AGENT'].$safe), 7, 5);
if ($MPID != $_SESSION['MPID']) {
	// 如果正常情况下出现以下警告语句，请将下行注释或者删除
	exit('警告!你的资料已被系统记录，请务非法进入系统!!!!');
}

$act = empty($_GET['act']) ? 'manage' : $_GET['act'];

function htmlchars($chars) { 
	$chars=str_replace("\r\n","\n",$chars);
	//$chars=str_replace("<","&lt;",$chars);
	//$chars=str_replace("\"","&quot;",$chars);
	//$chars=str_replace("&","&amp;",$chars);
	//$chars=str_replace("'","&acute;",$chars);	
	return $chars;
}

$presql_setup = $prefix."_setup"; 
$re1s = $db->query("SELECT * FROM $presql_setup where id=1");
$re1r = $db->getarray($re1s);
$skins = $re1r['skins'];
$sort = empty($_GET['sort']) ? 4 : $_GET['sort'];
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML>
	<HEAD>
		<META http-equiv=Content-Type content="text/html; charset=utf-8">
		<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
		<link href="../skins/default/images/css.css" rel="stylesheet" type="text/css">
		<link href="include/editor.css" rel="stylesheet" type="text/css">
		<script language="javascript" type="text/javascript" src="include/editor.js"></script>
		<script language="Javascript" type="text/javascript" src="../../include/edit_area/edit_area_full.js"></script>
		<title>MYPHP</title>
	    <style type="text/css">
			<!--
			.style1 {color: #D4D4D4}
			.style2 {LINE-HEIGHT: normal; font-size: 9pt;}
			-->
        </style>
	</HEAD>
	<BODY BGCOLOR=#FFFFFF LEFTMARGIN=0 TOPMARGIN=0>
		<table width="96%"  border="0" align="center" cellpadding="0" cellspacing="0">
  			<tr>
				<td height="4"></td>
  			</tr>
		</table>
		<?php
		if($act=="manage") {
		?>
		<table width="96%"  border="0" align="center" cellpadding="0" cellspacing="0">
          <tr>
            <td width="100%" height="20"><TABLE align=center bgColor=#c4c4c4 border=0 cellPadding=0 cellSpacing=0 width="100%">
                <TR>
                  <TD><TABLE border=0 cellPadding=4 cellSpacing=1 width="100%">
                      <TR id=cat>
                        <TD width="100%" height="25" valign="bottom" background="../skins/default/images/cat.gif" bgColor=#f1f1f1 class="txt">模板类别</TD>
                      </TR>
                      <TR align=middle>
                        <TD height="22" align=middle background="../skins/default/images/bg.gif" bgColor=#ffffff><table width="100%"  border="0" cellspacing="0" cellpadding="3">
                              <tr>
                                <td width="2%" align="right" class="txt"><div align="left"></div></td>
                                <td width="98%" align="right" class="txt"><div align="left"><a href="templet.php?act=manage&sort=4"><font color="#666666"><?php if($sort==4){ echo "<b>CSS样式</b>";}else{ echo "CSS样式";}?></font></a> <font color="#999999">|</font> <a href="templet.php?act=manage&sort=1"><font color="#666666"><?php if($sort==1){ echo "<b>常用模板</b>";}else{ echo "常用模板";}?></font></a> <font color="#999999">|</font> <a href="templet.php?act=manage&sort=2"><font color="#666666"><?php if($sort==2){ echo "<b>栏目模板</b>";}else{ echo "栏目模板";}?></font></a> <font color="#999999">|</font> <a href="templet.php?act=manage&sort=3"><font color="#666666"><?php if($sort==3){ echo "<b>产品资源模板</b>";}else{ echo "产品资源模板";}?></font></a></div></td>
                              </tr>
                        </table></TD>
                      </TR>
                  </TABLE></TD>
                </TR>
            </TABLE></td>
          </tr>
        </table>
		<br>
		
		
		<?php
		if($sort==4) {
		?>
		<TABLE WIDTH=96% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
          <TR>
            <TD WIDTH=100% HEIGHT=20><TABLE ALIGN=CENTER BGCOLOR=#C4C4C4 BORDER=0 CELLPADDING=0 CELLSPACING=0 WIDTH=100%>
                <TBODY>
                  <TR>
                    <TD><TABLE BORDER=0 CELLPADDING=4 CELLSPACING=1 WIDTH=100%>
                        <TBODY>
                          <TR id=cat>
                            <TD width="37%" HEIGHT=25 VALIGN=BOTTOM BACKGROUND="../skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt><div align="center">模板名称</div></TD>
                            <TD width="33%" HEIGHT=25 VALIGN=BOTTOM BACKGROUND="../skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt><div align="center">模板文件</div></TD>
                            <TD width="10%" VALIGN=BOTTOM BACKGROUND="../skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt><div align="center">模板状态</div></TD>
                            <TD width="20%" VALIGN=BOTTOM BACKGROUND="../skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt><div align="center">编辑模板</div></TD>
                          </TR>
                          <TR ALIGN=MIDDLE class="txt">
                            <TD HEIGHT=23 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="left"><img src="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10> <?php echo $skins;?>风格CSS </div>
                            <TD height="22" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>/skins/<?php echo $skins;?>/images/<?php echo $skins;?>.css
                            
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><B>√</B></div>
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><a href="templet.php?act=tem&url=images/<?php echo $skins;?>.css&sort=4&mode=css">编辑模板</a></div>
                          <TR ALIGN=MIDDLE>
                            <TD colspan="4" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF></TD>
                          </TR>
                        </TBODY>
                    </TABLE></TD>
                  </TR>
                </TBODY>
            </TABLE></TD>
          </TR>
        </TABLE>
		<?php
		}
		?>
		
		<?php
		if($sort==1){
		?>
		<TABLE WIDTH=96% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
          <TR>
            <TD WIDTH=100% HEIGHT=20><TABLE ALIGN=CENTER BGCOLOR=#C4C4C4 BORDER=0 CELLPADDING=0 CELLSPACING=0 WIDTH=100%>
                <TBODY>
                  <TR>
                    <TD><TABLE BORDER=0 CELLPADDING=4 CELLSPACING=1 WIDTH=100%>
                        <TBODY>
                          <TR id=cat>
                            <TD width="37%" HEIGHT=25 VALIGN=BOTTOM BACKGROUND="../skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt><div align="center">模板名称</div></TD>
                            <TD width="33%" HEIGHT=25 VALIGN=BOTTOM BACKGROUND="../skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt><div align="center">模板文件</div></TD>
                            <TD width="10%" VALIGN=BOTTOM BACKGROUND="../skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt><div align="center">模板状态</div></TD>
                            <TD width="20%" VALIGN=BOTTOM BACKGROUND="../skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt><div align="center">编辑模板</div></TD>
                          </TR>
                          <TR ALIGN=MIDDLE class="txt">
                            <TD HEIGHT=23 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="left"><img src="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10> 网站首页模板 </div>
                            <TD height="22" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>/skins/<?php echo $skins;?>/(cn、tk、en)_index.html                            
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><B>√</B></div>
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><a href="templet.php?act=tem&url=cn_index.html&sort=1&mode=html">简</a> <a href="templet.php?act=tem&url=tk_index.html&sort=1&mode=html">繁</a> <a href="templet.php?act=tem&url=en_index.html&sort=1&mode=html">英</a></div>
                          <TR ALIGN=MIDDLE class="txt">
                            <TD HEIGHT=23 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="left"><img src="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10> 网站头部模板 </div>
                            <TD height="22" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>/skins/<?php echo $skins;?>/(cn、tk、en)_top.html                            
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><B>√</B></div>
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><a href="templet.php?act=tem&url=zt_top.htm&sort=1"></a><a href="templet.php?act=tem&url=cn_top.html&sort=1&mode=html">简</a> <a href="templet.php?act=tem&url=tk_top.html&sort=1&mode=html">繁</a> <a href="templet.php?act=tem&url=en_top.html&sort=1&mode=html">英</a></div>
                          <TR ALIGN=MIDDLE class="txt">
                            <TD HEIGHT=23 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="left"><img src="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10> 网站底部模板 </div>
                            <TD height="22" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>/skins/<?php echo $skins;?>/(cn、tk、en)_bottom.html                            
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><B>√</B></div>
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><a href="templet.php?act=tem&url=zt_bottom.htm&sort=1"></a><a href="templet.php?act=tem&url=cn_bottom.html&sort=1&mode=html">简</a> <a href="templet.php?act=tem&url=tk_bottom.html&sort=1&mode=html">繁</a> <a href="templet.php?act=tem&url=en_bottom.html&sort=1&mode=html">英</a></div>
                          <TR ALIGN=MIDDLE class="txt">
                            <TD HEIGHT=23 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="left"><img src="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10> 用户管理模板 </div>
                            <TD height="22" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>/skins/<?php echo $skins;?>/(cn、tk、en)_member.html                            
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><B>√</B></div>
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><a href="templet.php?act=tem&url=zt_member.htm&sort=1"></a><a href="templet.php?act=tem&url=cn_member.html&sort=1&mode=html">简</a> <a href="templet.php?act=tem&url=tk_member.html&sort=1&mode=html">繁</a> <a href="templet.php?act=tem&url=en_member.html&sort=1&mode=html">英</a></div>
                          <TR ALIGN=MIDDLE>
                            <TD colspan="4" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF></TD>
                          </TR>
                        </TBODY>
                    </TABLE></TD>
                  </TR>
                </TBODY>
            </TABLE></TD>
          </TR>
        </TABLE>
		<?php
		}
		?>
		<?php
		if($sort==2){
		?>
        <TABLE WIDTH=96% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
          <TR>
            <TD WIDTH=100% HEIGHT=20><TABLE ALIGN=CENTER BGCOLOR=#C4C4C4 BORDER=0 CELLPADDING=0 CELLSPACING=0 WIDTH=100%>
                <TBODY>
                  <TR>
                    <TD><TABLE BORDER=0 CELLPADDING=4 CELLSPACING=1 WIDTH=100%>
                        <TBODY>
                          <TR id=cat>
                            <TD width="37%" HEIGHT=25 VALIGN=BOTTOM BACKGROUND="../skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt><div align="center">模板名称</div></TD>
                            <TD width="33%" HEIGHT=25 VALIGN=BOTTOM BACKGROUND="../skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt><div align="center">模板文件</div></TD>
                            <TD width="10%" VALIGN=BOTTOM BACKGROUND="../skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt><div align="center">模板状态</div></TD>
                            <TD width="20%" VALIGN=BOTTOM BACKGROUND="../skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt><div align="center">编辑模板</div></TD>
                          </TR>
                          <TR ALIGN=MIDDLE class="txt">
                            <TD HEIGHT=23 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="left"><img src="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10> 关于我们模板 </div>
                            <TD height="22" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>/skins/<?php echo $skins;?>/(cn、tk、en)_about.html                            
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><B>√</B></div>
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><a href="templet.php?act=tem&url=zt_about.htm&sort=2"></a><a href="templet.php?act=tem&url=cn_about.html&sort=1&mode=html">简</a> <a href="templet.php?act=tem&url=tk_about.html&sort=1&mode=html">繁</a> <a href="templet.php?act=tem&url=en_about.html&sort=1&mode=html">英</a></div>
                          <TR ALIGN=MIDDLE class="txt">
                                                <TD HEIGHT=23 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="left"><img src="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10> 客户案例模板 </div>
                                                <TD height="22" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>/skins/<?php echo $skins;?>/(cn、tk、en)_case.html                            
                                                <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><B>√</B></div>
                                                <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><a href="templet.php?act=tem&url=cn_case.html&sort=1&mode=html">简</a> <a href="templet.php?act=tem&url=tk_case.html&sort=1&mode=html">繁</a> <a href="templet.php?act=tem&url=en_case.html&sort=1&mode=html">英</a></div>
                          <TR ALIGN=MIDDLE class="txt">
                                                <TD HEIGHT=23 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="left"><img src="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10> 联系我们模板 </div>
                                                <TD height="22" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>/skins/<?php echo $skins;?>/(cn、tk、en)_contact.html                            
                                                <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><B>√</B></div>
                                                <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>
                                                  <div align="center"><a href="templet.php?act=tem&url=cn_contact.html&sort=1&mode=html">简</a> <a href="templet.php?act=tem&url=tk_contact.html&sort=1&mode=html">繁</a> <a href="templet.php?act=tem&url=en_contact.html&sort=1&mode=html">英</a></div>
                          <TR ALIGN=MIDDLE class="txt">
                            <TD HEIGHT=23 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="left"><img src="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10> 联系我们-意见反馈模板 </div>
                            <TD height="22" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>/skins/<?php echo $skins;?>/(cn、tk、en)_feedback.html<TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><B>√</B></div>
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>
                              <div align="center"><a href="templet.php?act=tem&url=cn_feedback.html&sort=1&mode=html">简</a> <a href="templet.php?act=tem&url=tk_feedback.html&sort=1&mode=html">繁</a> <a href="templet.php?act=tem&url=en_feedback.html&sort=1&mode=html">英</a></div>
                          <TR ALIGN=MIDDLE class="txt">
                            <TD HEIGHT=23 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="left"><img src="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10> 联系我们-客户留言模板 </div>
                            <TD height="22" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>/skins/<?php echo $skins;?>/(cn、tk、en)_guest.html                            
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><B>√</B></div>
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>
                              <div align="center"><a href="templet.php?act=tem&url=cn_guest.html&sort=1&mode=html">简</a> <a href="templet.php?act=tem&url=tk_guest.html&sort=1&mode=html">繁</a> <a href="templet.php?act=tem&url=en_guest.html&sort=1&mode=html">英</a></div>
                          <TR ALIGN=MIDDLE class="txt">
                            <TD HEIGHT=23 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="left"><img src="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10> 资源下载模板 </div>
                            <TD height="22" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>/skins/<?php echo $skins;?>/(cn、tk、en)_down.html                            
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><B>√</B></div>
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>
                              <div align="center"><a href="templet.php?act=tem&url=cn_down.html&sort=1&mode=html">简</a> <a href="templet.php?act=tem&url=tk_down.html&sort=1&mode=html">繁</a> <a href="templet.php?act=tem&url=en_down.html&sort=1&mode=html">英</a></div>
                          <TR ALIGN=MIDDLE class="txt">
                            <TD HEIGHT=23 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="left"><img src="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10> 文章模板 </div>
                            <TD height="22" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>/skins/<?php echo $skins;?>/(cn、tk、en)_article.html                            
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><B>√</B></div>
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><a href="templet.php?act=tem&url=cn_article.html&sort=1&mode=html">简</a> <a href="templet.php?act=tem&url=tk_article.html&sort=1&mode=html">繁</a> <a href="templet.php?act=tem&url=en_article.html&sort=1&mode=html">英</a></div>
                          <TR ALIGN=MIDDLE class="txt">
                            <TD HEIGHT=23 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="left"><img src="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10> 公司动态模板 </div>
                            <TD height="22" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>/skins/<?php echo $skins;?>/(cn、tk、en)_news.html                            
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><B>√</B></div>
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>
                              <div align="center"><a href="templet.php?act=tem&url=cn_news.html&sort=1&mode=html">简</a> <a href="templet.php?act=tem&url=tk_news.html&sort=1&mode=html">繁</a> <a href="templet.php?act=tem&url=en_news.html&sort=1&mode=html">英</a></div>
                          <TR ALIGN=MIDDLE class="txt">
                            <TD HEIGHT=23 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="left"><img src="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10> 诚聘英才模板 </div>
                            <TD height="22" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>/skins/<?php echo $skins;?>/(cn、tk、en)_person.html
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><B>√</B></div>
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>
                              <div align="center"><a href="templet.php?act=tem&url=cn_person.html&sort=1&mode=html">简</a> <a href="templet.php?act=tem&url=tk_person.html&sort=1&mode=html">繁</a> <a href="templet.php?act=tem&url=en_person.html&sort=1&mode=html">英</a></div>
                          <TR ALIGN=MIDDLE class="txt">
                            <TD HEIGHT=23 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="left"><img src="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10> 在线社区模板 </div>
                            <TD height="22" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>/skins/<?php echo $skins;?>/(cn、tk、en)_mpb.html                            
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><B>√</B></div>
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>
                              <div align="center"><a href="templet.php?act=tem&url=cn_mpb.html&sort=1&mode=html">简</a> <a href="templet.php?act=tem&url=tk_mpb.html&sort=1&mode=html">繁</a> <a href="templet.php?act=tem&url=en_mpb.html&sort=1&mode=html">英</a></div>
                          <TR ALIGN=MIDDLE class="txt">
                            <TD HEIGHT=23 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="left"><img src="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10> 客服中心模板 </div>
                            <TD height="22" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>/skins/<?php echo $skins;?>/(cn、tk、en)_service.html                            
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><B>√</B></div>
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>
                              <div align="center"><a href="templet.php?act=tem&url=cn_service.html&sort=1&mode=html">简</a> <a href="templet.php?act=tem&url=tk_service.html&sort=1&mode=html">繁</a> <a href="templet.php?act=tem&url=en_service.html&sort=1&mode=html">英</a></div>
                          <TR ALIGN=MIDDLE class="txt">
                            <TD HEIGHT=23 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="left"><img src="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10> 客服中心-在线咨询模板 </div>
                            <TD height="22" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>/skins/<?php echo $skins;?>/(cn、tk、en)_service_online.html                            
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><B>√</B></div>
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>
                              <div align="center"><a href="templet.php?act=tem&url=cn_service_online.html&sort=1&mode=html">简</a> <a href="templet.php?act=tem&url=tk_service_online.html&sort=1&mode=html">繁</a> <a href="templet.php?act=tem&url=en_service_online.html&sort=1&mode=html">英</a></div>
                          <TR ALIGN=MIDDLE class="txt">
                            <TD HEIGHT=23 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="left"><img src="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10> 客服中心-常见问题模板 </div>
                            <TD height="22" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>/skins/<?php echo $skins;?>/(cn、tk、en)_service_question.html                            
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><B>√</B></div>
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>
                              <div align="center"><a href="templet.php?act=tem&url=cn_service_question.html&sort=1&mode=html">简</a> <a href="templet.php?act=tem&url=tk_service_question.html&sort=1&mode=html">繁</a> <a href="templet.php?act=tem&url=en_service_question.html&sort=1&mode=html">英</a></div>
                            <TR ALIGN=MIDDLE>
                                                <TD colspan="4" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF></TD>
                          </TR>
                        </TBODY>
                    </TABLE></TD>
                  </TR>
                </TBODY>
            </TABLE></TD>
          </TR>
        </TABLE>
        <?php
		}
		?>
        <?php
		if($sort==3){
		?>
        <TABLE WIDTH=96% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
          <TR>
            <TD WIDTH=100% HEIGHT=20><TABLE ALIGN=CENTER BGCOLOR=#C4C4C4 BORDER=0 CELLPADDING=0 CELLSPACING=0 WIDTH=100%>
                <TBODY>
                  <TR>
                    <TD><TABLE BORDER=0 CELLPADDING=4 CELLSPACING=1 WIDTH=100%>
                        <TBODY>
                          <TR id=cat>
                            <TD width="37%" HEIGHT=25 VALIGN=BOTTOM BACKGROUND="../skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt><div align="center">模板名称</div></TD>
                            <TD width="33%" HEIGHT=25 VALIGN=BOTTOM BACKGROUND="../skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt><div align="center">模板文件</div></TD>
                            <TD width="10%" VALIGN=BOTTOM BACKGROUND="../skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt><div align="center">模板状态</div></TD>
                            <TD width="20%" VALIGN=BOTTOM BACKGROUND="../skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt><div align="center">编辑模板</div></TD>
                          </TR>
                          <TR ALIGN=MIDDLE class="txt">
                            <TD HEIGHT=23 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="left"><img src="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10> 产品展示模板 </div>
                            <TD height="22" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>/skins/<?php echo $skins;?>/(cn、tk、en)_product.html                            
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><B>√</B></div>
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><a href="templet.php?act=tem&url=zt_product.htm&sort=3"></a><a href="templet.php?act=tem&url=cn_product.html&sort=1&mode=html">简</a> <a href="templet.php?act=tem&url=tk_product.html&sort=1&mode=html">繁</a> <a href="templet.php?act=tem&url=en_product.html&sort=1&mode=html">英</a></div>
                          <TR ALIGN=MIDDLE class="txt">
                                                <TD HEIGHT=23 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="left"><img src="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10> 产品展示-购物车模板 </div>
                                                <TD height="22" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>/skins/<?php echo $skins;?>/(cn、tk、en)_product_cart.html                            
                                                <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><B>√</B></div>
                                                <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><a href="templet.php?act=tem&url=zt_product_cart.htm&sort=3"></a><a href="templet.php?act=tem&url=cn_product_cart.html&sort=1&mode=html">简</a> <a href="templet.php?act=tem&url=tk_product_cart.html&sort=1&mode=html">繁</a> <a href="templet.php?act=tem&url=en_product_cart.html&sort=1&mode=html">英</a></div>
                          <TR ALIGN=MIDDLE class="txt">
                                                                    <TD HEIGHT=23 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="left"><img src="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10> 产品展示-定单模板 </div>
                                                                    <TD height="22" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>/skins/<?php echo $skins;?>/(cn、tk、en)_product_order.html                            
                                                                    <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><B>√</B></div>
                                                                    <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><a href="templet.php?act=tem&url=zt_product_order.htm&sort=3"></a><a href="templet.php?act=tem&url=cn_product_order.html&sort=1&mode=html">简</a> <a href="templet.php?act=tem&url=tk_product_order.html&sort=1&mode=html">繁</a> <a href="templet.php?act=tem&url=en_product_order.html&sort=1&mode=html">英</a></div>
                          <TR ALIGN=MIDDLE class="txt">
                            <TD HEIGHT=23 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="left"><img src="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10> 资源信息模板 </div>
                            <TD height="22" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>/skins/<?php echo $skins;?>/(cn、tk、en)_resource.html                            
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><B>√</B></div>
                            <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><div align="center"><a href="templet.php?act=tem&url=zt_site.htm&sort=3"></a><a href="templet.php?act=tem&url=cn_resource.html&sort=1&mode=html">简</a> <a href="templet.php?act=tem&url=tk_resource.html&sort=1&mode=html">繁</a> <a href="templet.php?act=tem&url=en_service_question.html&sort=1&mode=html">英</a></div>
                          <TR ALIGN=MIDDLE>
                                                                    <TD colspan="4" ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF></TD>
                          </TR>
                        </TBODY>
                    </TABLE></TD>
                  </TR>
                </TBODY>
            </TABLE></TD>
          </TR>
        </TABLE>
        <?php
		}
		?>
        <table width="96%"  border="0" align="center" cellpadding="0" cellspacing="0">
          <tr>
            <td bgcolor="#FFFFFF">&nbsp;</td>
          </tr>
          <tr>
            <td bgcolor="#999999"><table width="100%"  border="0" align="center" cellpadding="5" cellspacing="1">
                <tr bgcolor="#FFFFFF">
                  <td height="22" background="../skins/default/images/bg.gif" bgcolor="#FFFFFF" class="a"><div align="left"><font color="#A87E00">※ 在线编辑模板前最好请先行<a href="../skins/skins.php"><font color="#FF0000">备份模板</font></a></font></div></td>
                </tr>
                <tr bgcolor="#FFFFFF">
                  <td height="22" background="../skins/default/images/bg.gif" bgcolor="#FFFFFF" class="a"><font color="#A87E00">※ 建议用DreamWeaver打开/skins/<?php echo $skins;?>/下html文件进行编辑 </font></td>
                </tr>
            </table></td>
          </tr>
    </table>
		<?php
		}elseif($act=="tem") {	
		$filename = "../../skins/".$skins."/".$_GET['url'];
		//$filename = "../../skins/default/images/default.css";
		$fp = fopen( $filename, "r" );
		$content = fread($fp, filesize($filename));
		fclose( $fp );		
		
		?>
		<script language="Javascript" type="text/javascript">
		// initialisation
		
		editAreaLoader.init({
			id: "content"	// id of the textarea to transform	
			,start_highlight: true	
			,font_size: "8"
			,font_family: "verdana, monospace"
			,allow_resize: "y"
			,allow_toggle: false
			,language: "fr"
			,syntax: "<?php echo $_GET['mode'];?>"	
			,toolbar: " charmap, |, search, go_to_line, |, undo, redo, |, select_font, |, change_smooth_selection, highlight, reset_highlight, |, help"
			,load_callback: "my_load"
			,save_callback: "my_save"
			,plugins: "charmap"
			,charmap_default: "arrows"
				
		});
		

		
		// callback functions
		function my_save(id, content){
			alert("Here is the content of the EditArea '"+ id +"' as received by the save callback function:\n"+content);
		}
		
		function my_load(id){
			editAreaLoader.setValue(id, "The content is loaded from the load_callback function into EditArea");
		}
		
		function test_setSelectionRange(id){
			editAreaLoader.setSelectionRange(id, 100, 150);
		}
		
		function test_getSelectionRange(id){
			var sel =editAreaLoader.getSelectionRange(id);
			alert("start: "+sel["start"]+"\nend: "+sel["end"]); 
		}
		
		function test_setSelectedText(id){
			text= "[REPLACED SELECTION]"; 
			editAreaLoader.setSelectedText(id, text);
		}
		
		function test_getSelectedText(id){
			alert(editAreaLoader.getSelectedText(id)); 
		}
		
		function editAreaLoaded(id){
			if(id=="exemple_2")
			{
				open_file1();
				open_file2();
			}
		}
		
		function open_file1()
		{
			var new_file= {id: "to\\ é # € to", text: "$authors= array();\n$news= array();", syntax: 'php', title: 'beautiful title'};
			editAreaLoader.openFile('exemple_2', new_file);
		}
		
		function open_file2()
		{
			var new_file= {id: "Filename", text: "<a href=\"toto\">\n\tbouh\n</a>\n<!-- it's a comment -->", syntax: 'html'};
			editAreaLoader.openFile('exemple_2', new_file);
		}
		
		function close_file1()
		{
			editAreaLoader.closeFile('exemple_2', "to\\ é # € to");
		}
	
	</script>
    <div align="left">
          <TABLE WIDTH=96% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
            <TR>
              <TD WIDTH=100% HEIGHT=20><TABLE ALIGN=CENTER BGCOLOR=#C4C4C4 BORDER=0 CELLPADDING=0 CELLSPACING=0 WIDTH=100%>
                  <TR>
                    <TD><TABLE BORDER=0 CELLPADDING=4 CELLSPACING=1 WIDTH=100%>
                        <FORM name="tem" ACTION="templet.php?act=temsave&url=<?php echo $_GET['url'];?>&sort=<?php echo $_GET['sort'];?>" METHOD=POST>
                          <TR>
                            <TD HEIGHT=25 COLSPAN=2 VALIGN=BOTTOM BACKGROUND="../skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt><IMG SRC="../skins/default/images/mac.gif" WIDTH=10 HEIGHT=10>&nbsp;模板编辑</TD>
                          </TR>
                          <TR ALIGN=MIDDLE>
                            <TD width="89" HEIGHT=22 ALIGN=RIGHT BACKGROUND="../skins/default/images/bg.gif" CLASS=txt><div align="left">文件：</div></TD>
                            <TD ALIGN=LEFT BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF CLASS=txt><div align="left">
                              /skins/<?php echo $skins;?>/<?php echo $_GET['url'];?></div></TD>
                          </TR>
                          <TR ALIGN=MIDDLE>
                            <TD HEIGHT=22 ALIGN=RIGHT BACKGROUND="../skins/default/images/bg.gif" CLASS=txt><div align="left">内容：</div></TD>
                            <TD width="899" ALIGN=LEFT BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF CLASS=txt><span class="tdbg"><font color="#D4D4D4" class="txt">
                            <textarea id="content" style="height: 450px; width: 650px;" name="content"><?php echo $content;?></textarea> 
                            </font></span> </TD>
                          </TR>
                          <TR ALIGN=MIDDLE>
                            <TD HEIGHT=22 ALIGN=RIGHT BACKGROUND="../skins/default/images/bg.gif" CLASS=txt></TD>
                            <TD ALIGN=LEFT BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF CLASS=txt><input name="Submit" type="submit" class="fmButton" value="编辑">
                                <INPUT TYPE=RESET VALUE="重置" CLASS=fmButton>                            </TD>
                          </TR>
                        </FORM>
                    </TABLE></TD>
                  </TR>
                </TABLE>
              </TD>
            </TR>
          </TABLE>
          <table width="96%"  border="0" align="center" cellpadding="0" cellspacing="0">
            <tr>
              <td bgcolor="#FFFFFF">&nbsp;</td>
            </tr>
            <tr>
              <td bgcolor="#999999"><table width="100%"  border="0" align="center" cellpadding="5" cellspacing="1">
                  <tr bgcolor="#FFFFFF">
                    <td height="22" background="../skins/default/images/bg.gif" bgcolor="#FFFFFF" class="a"><div align="left"><font color="#A87E00">※ 在线编辑模板前最好请先行<a href="../skins/skins.php"><font color="#FF0000">备份模板</font></a></font></div></td>
                  </tr>
                  <tr bgcolor="#FFFFFF">
                    <td height="22" background="../skins/default/images/bg.gif" bgcolor="#FFFFFF" class="a"><font color="#A87E00">※ 建议用DreamWeaver打开/skins/<?php echo $skins;?> 下html文件进行编辑 </font></td>
                  </tr>
              </table></td>
            </tr>
          </table>
          <?php
		  
	}elseif($act=="temsave"){	
		$content=htmlchars(stripslashes($_POST["content"]));
		$filename = "../../skins/".$skins."/".$_GET[url];
		if (is_writable($filename)) {	
	   // 在这个例子里，我们将使用添加模式打开$filename，
	   // 因此，文件指针将会在文件的开头，
	   // 那就是当我们使用fwrite()的时候，$somecontent将要写入的地方。
		   if (!$handle = fopen($filename, 'w+')) {
				 //echo "不能打开文件 $filename";
				 exit;
		   }
	   // 将$somecontent写入到我们打开的文件中。
		   if (fwrite($handle, $content) === FALSE) {
			   echo "不能写入到文件 $filename";
			   exit;
		   }
	   //echo "成功地将 $somecontent 写入到文件$filename";
		 fclose($handle);
	} else {
	   //echo "文件 $filename 不可写";
	}
		?>
		<meta http-equiv='refresh' content='1;url=templet.php?act=manage&sort=<?php echo $_GET[sort];?>'>
          <TABLE WIDTH=96% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
            <TR>
              <TD WIDTH=100% HEIGHT=20><TABLE ALIGN=CENTER BGCOLOR=#C4C4C4 BORDER=0 CELLPADDING=0 CELLSPACING=0 WIDTH=100%>
                  <TR>
                    <TD><TABLE BORDER=0 CELLPADDING=4 CELLSPACING=1 WIDTH=100%>
                        <TR id=cat>
                          <TD WIDTH=100% HEIGHT=25 VALIGN=BOTTOM BACKGROUND="../skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt>首页首页模板已经编辑成功</TD>
                        </TR>
                        <TR ALIGN=MIDDLE>
                          <TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><TABLE WIDTH=100% BORDER=0 CELLPADDING=0 CELLSPACING=1>
                              <TR>
                                <TD><DIV ALIGN=CENTER CLASS=txt>模板已经编辑成功</DIV></TD>
                              </TR>
                              <TR>
                                <TD HEIGHT=30><DIV ALIGN=CENTER CLASS=txt><a href="templet.php?act=manage"><U>正在跳转中..如果无法跳转，请点击此处！</U></A></DIV></TD>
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
          <?php
		}
		?>
      <div align="left"></div>
</div>
</BODY>
</HTML>