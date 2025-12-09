<?php
// - SESSION安全检测
@session_start();
if (empty($_SESSION['userid'])) {
	exit('您没有权限进入该页面!!!!');
}

require_once('../../include/config.php'); // 调用配置文件
require_once('../../include/db_mysql.php'); // 调用数据库类
require_once('../../include/common.inc.php'); // 调用公共配置文件
require_once('../../include/function.php');
require_once('../../include/mail.php');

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

$act = $_GET['act'] == "" ? 'add' : $_GET['act'];
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html><head><title>myphp</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<link href="../skins/default/images/css.css" rel="stylesheet" type="text/css">
<SCRIPT language=JavaScript>
<!--
function check() {
	if (add.title.value==""){ 
		alert("您必须输入个性名称！");
		add.title.focus(); 
		return false;
	}
}
</SCRIPT>
</head>
<BODY BGCOLOR=#FFFFFF LEFTMARGIN=0 TOPMARGIN=0 MARGINWIDTH=0 marginHEIGHT=0>

<TABLE WIDTH=96% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
 <TR><TD HEIGHT=4></TD></TR>
</TABLE><?
if($act=="add"){
?>
<TABLE WIDTH=96% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
<FORM ACTION=usermail.php?act=addsave METHOD=POST name="add" onSubmit="return check()">
 <TR><TD WIDTH=100% HEIGHT=20>
  <TABLE ALIGN=CENTER BGCOLOR=#C4C4C4 BORDER=0 CELLPADDING=0 CELLSPACING=0 WIDTH=100%>
   <TR><TD>
    <TABLE BORDER=0 CELLPADDING=4 CELLSPACING=1 WIDTH=100%>
     <TR id=cat>
       <TD HEIGHT=25 COLSPAN=2 VALIGN=BOTTOM BACKGROUND="../skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt>发送邮件列表(<a href="usermail.php?act=editsmtp"><FONT COLOR=#FF0000>设置SMTP服务器</FONT></A>)<font color="#999999">发送每封信大约10秒钟，请耐心等待</font></TD>
     </TR>
     <TR ALIGN=MIDDLE CLASS=input><TD WIDTH=13% ROWSPAN=3 ALIGN=MIDDLE BACKGROUND=../skins/default/images/bg.gif BGCOLOR=#FFFFFF CLASS=txt><DIV ALIGN=RIGHT><FONT COLOR=#333333>收件人:</FONT></DIV></TD>
      <TD WIDTH=87% HEIGHT=25 ALIGN=MIDDLE BACKGROUND=../skins/default/images/bg.gif BGCOLOR=#FFFFFF><DIV ALIGN=LEFT><SPAN CLASS="tdbg"><SPAN CLASS=txt>
<INPUT name="mails" TYPE=RADIO VALUE=1 CHECKED>                      
按用户组别发邮件
                      <SELECT name="usergroupid" CLASS=fmInput style="WIDTH:221" id="usergroupid">
											<option value="" selected>任意用户组</option>
											<option value="1">超级管理员</option>
											<option value="2">管理员</option>
											<option value="3">编辑</option>
											<option value="4">注册用户</option>
										</SELECT>
                      </SPAN></SPAN></DIV></TD></TR>
                <TR ALIGN=MIDDLE CLASS=input>
                  <TD HEIGHT=25 ALIGN=MIDDLE BACKGROUND=../skins/default/images/bg.gif BGCOLOR=#FFFFFF><DIV ALIGN=LEFT><SPAN CLASS="tdbg"><SPAN CLASS=txt>
                    <INPUT TYPE=RADIO name="mails" VALUE=2>
按用户姓名发邮件
<INPUT CLASS=fmInput id=indnum SIZE=30 style="WIDTH:221" name=username>
                  </SPAN></SPAN></DIV></TD>
                </TR>
                <TR ALIGN=MIDDLE CLASS=input>
                  <TD HEIGHT=25 ALIGN=MIDDLE BACKGROUND=../skins/default/images/bg.gif BGCOLOR=#FFFFFF><DIV ALIGN=LEFT><SPAN CLASS="tdbg"><SPAN CLASS=txt>
                    <INPUT TYPE=RADIO name="mails" VALUE="3">
按用户邮件发邮件
<INPUT CLASS=fmInput id=usermail SIZE=30 style="WIDTH:221" name=usermail>
                  </SPAN></SPAN></DIV></TD>
                </TR>
                <TR ALIGN=MIDDLE CLASS=input>
                  <TD CLASS=txt ALIGN=MIDDLE BACKGROUND=../skins/default/images/bg.gif BGCOLOR=#FFFFFF HEIGHT=25><DIV ALIGN=RIGHT>邮件主题:</DIV></TD>
                  <TD ALIGN=MIDDLE BACKGROUND=../skins/default/images/bg.gif BGCOLOR=#FFFFFF><DIV ALIGN=LEFT><SPAN CLASS="tdbg"><SPAN CLASS=txt>
                    <INPUT name=subject CLASS=fmInput id=subject style="WIDTH:350" value="您好" SIZE=30>
                  </SPAN></SPAN></DIV></TD>
                </TR>
                <TR ALIGN=MIDDLE CLASS=input>
                  <TD CLASS=txt ALIGN=MIDDLE BACKGROUND=../skins/default/images/bg.gif BGCOLOR=#FFFFFF HEIGHT=25><DIV ALIGN=RIGHT>邮件内容:</DIV></TD>
                  <TD ALIGN=MIDDLE BACKGROUND=../skins/default/images/bg.gif BGCOLOR=#FFFFFF><DIV ALIGN=LEFT><SPAN CLASS="tdbg"><SPAN CLASS=txt>
                    <textarea name="content" COLS=30 rows="10" CLASS="fmInput" id="content" style="WIDTH:350"></textarea>
                  </SPAN></SPAN></DIV></TD>
                </TR>
                <TR ALIGN=MIDDLE>
                  <TD HEIGHT=22 COLSPAN=2 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><DIV ALIGN=CENTER><SPAN CLASS="tdbg3">
                      <INPUT name="Submit22" TYPE=SUBMIT CLASS=input VALUE="提交">
                      <INPUT CLASS=input2 TYPE=RESET value=重置 name=Submit22>
                  </SPAN></DIV></TD>
                </TR>
            </TABLE></TD>
          </TR>
      </TABLE></TD>
    </TR>
  </FORM>
</TABLE>
<TABLE WIDTH=96% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
 <TR><TD CLASS=a>&nbsp;</TD></TR>
 <TR><TD HEIGHT=22 CLASS=a><FONT COLOR=#A87E00>※ <SPAN CLASS=style4>SMTP服务器设置不正确邮件将无法发送!</SPAN></FONT></TD></TR>
</TABLE>
<?
}elseif($act=="addsave"){
	set_time_limit(0);
	$resultmail = $db->query("select * from {$prefix}_smtpmail where mailid=1");	
	$rowemail   = $db->getarray($resultmail);	
	$smtpserver = $rowemail['smtpserver'];//SMTP服务器
	$smtpserverport = $rowemail['smtpserverport'];//SMTP服务器端口
	$smtpusermail = $rowemail['smtpusermail'];//SMTP服务器的用户邮箱
	$smtpuser = $rowemail['smtpuser'];//SMTP服务器的用户帐号
	$smtppass = $rowemail['smtppass'];//SMTP服务器的用户密码
	$mailtype = $rowemail['mailtype'];//邮件格式（HTML/TXT）,TXT为文本邮件
	$mails    = $_POST['mails'];
	
?>
<TABLE WIDTH=96% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
 <FORM ACTION=articledir.php?act=modify&pst=1 METHOD=POST>
 <TR><TD WIDTH=100% HEIGHT=20>
  <TABLE ALIGN=CENTER BGCOLOR=#C4C4C4 BORDER=0 CELLPADDING=0 CELLSPACING=0 WIDTH=100%>
   <TR><TD>
    <TABLE BORDER=0 CELLPADDING=4 CELLSPACING=1 WIDTH=100%>
     <TR id=cat><TD WIDTH=100% HEIGHT=25 VALIGN=BOTTOM BACKGROUND="../skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt>发送邮件列表</TD></TR>
     <TR ALIGN=MIDDLE><TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>
      <TABLE WIDTH=100% BORDER=0 CELLPADDING=0 CELLSPACING=1>
       <TR><TD HEIGHT=0></TD></TR>
       <TR><TD><DIV ALIGN=CENTER CLASS=txt><?
	if($mails==1){
		if($_POST['usergroupid']==0) {
			$mailss = $db->query("SELECT * FROM {$prefix}_members order by uid asc");				
		} else {
			$mailss = $db->query("SELECT * FROM {$prefix}_members where groupid={$_POST['usergroupid']} order by uid asc");				
		}
		while($mailsr = $db->getarray($mailss)){		
			echo $mailsr['username']."的邮件已经发送成功<br>";	
			$smtpemailto = $mailsr['email'];//发送给谁	
			$mailsubject = $_POST['subject'];//邮件主题subject
			$mailbody    = $_POST['content'];//邮件内容content
			
			$smtp = new smtp($smtpserver, $smtpserverport, true, $smtpuser, $smtppass);//这里面的一个true是表示使用身份验证,否则不使用身份验证.
			$smtp->debug = FALSE;//是否显示发送的调试信息
			$smtp->sendmail($smtpemailto, $smtpusermail, $mailsubject, $mailbody, $mailtype);		
			
		}
	}elseif($mails==2){
		echo $_POST[username]."的邮件已经发送成功<br>";	
		$mailss=$db->query("select * from $prefixsql3 where username='$_POST[username]'");	
		$mailsr=$db->getarray($mailss);	
		$smtpemailto=$mailsr[email];//发送给谁	
		$mailsubject=$_POST[subject];//邮件主题subject
		$mailbody=$_POST[content];//邮件内容content
			
		$smtp = new smtp($smtpserver,$smtpserverport,true,$smtpuser,$smtppass);//这里面的一个true是表示使用身份验证,否则不使用身份验证.
		$smtp->debug = FALSE;//是否显示发送的调试信息
		$smtp->sendmail($smtpemailto, $smtpusermail, $mailsubject, $mailbody, $mailtype);		
	}elseif($mails==3){
		echo $_POST[usermail]."已经发送成功<br>";	
		$smtpemailto=$_POST[usermail];//发送给谁	
		$mailsubject=$_POST[subject];//邮件主题subject
		$mailbody=$_POST[content];//邮件内容content
			
		$smtp = new smtp($smtpserver,$smtpserverport,true,$smtpuser,$smtppass);//这里面的一个true是表示使用身份验证,否则不使用身份验证.
		$smtp->debug = FALSE;//是否显示发送的调试信息
		$smtp->sendmail($smtpemailto, $smtpusermail, $mailsubject, $mailbody, $mailtype);		
	}
?></DIV></TD></TR>
       <TR><TD HEIGHT=30><DIV ALIGN=CENTER CLASS=txt><a href="#"><U>正在跳转，如果无法跳转，请点击此处！</U></A></DIV></TD>
        <meta http-equiv='refresh' content='1;url=usermail.php?act=add'></TR>
       <TR><TD HEIGHT=2 BGCOLOR=#F2F2F2></TD></TR>
      </TABLE>
     </TD></TR>
    </TABLE>
   </TD></TR>
  </TABLE>
 </TD></TR>
 </FORM>
</TABLE>
<?
} elseif ($act=="editsmtp"){
	$resultedit=$db->query("select * from {$prefix}_smtpmail where mailid=1");
	$rowedit=$db->getarray($resultedit);	
?>
<TABLE WIDTH=96% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
<FORM ACTION=usermail.php?act=editsave METHOD=POST name="add" onSubmit="return check()">
 <TR><TD WIDTH=100% HEIGHT=20>
  <TABLE ALIGN=CENTER BGCOLOR=#C4C4C4 BORDER=0 CELLPADDING=0 CELLSPACING=0 WIDTH=100%>
   <TR><TD>
    <TABLE BORDER=0 CELLPADDING=4 CELLSPACING=1 WIDTH=100%>
     <TR id=cat>
       <TD HEIGHT=25 COLSPAN=2 VALIGN=BOTTOM BACKGROUND="../skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt>设置SMTP服务器(<a href="usermail.php?act=add"><FONT COLOR=#FF0000>发送邮件</FONT></A>)<font color="#999999">推荐TOM信箱经测试肯定可发</font></TD>
     </TR>
     <TR ALIGN=MIDDLE CLASS=input>
      <TD WIDTH=23% BACKGROUND=../skins/default/images/bg.gif BGCOLOR=#FFFFFF CLASS=txt><DIV ALIGN=RIGHT><FONT COLOR=#333333>SMTP服务器:</FONT></DIV></TD>
      <TD width="77%" ALIGN=MIDDLE BACKGROUND=../skins/default/images/bg.gif BGCOLOR=#FFFFFF><DIV ALIGN=LEFT><SPAN CLASS="tdbg"><INPUT name=smtpserver CLASS=fmInput id=title6 style="WIDTH:200" VALUE="<?echo $rowedit[smtpserver];?>" SIZE=30></SPAN></DIV></TD></TR>
     <TR ALIGN=MIDDLE CLASS=input>
      <TD CLASS=txt BACKGROUND=../skins/default/images/bg.gif BGCOLOR=#FFFFFF><DIV ALIGN=RIGHT>SMTP服务器端口<FONT COLOR=#333333>:</FONT></DIV></TD>
      <TD ALIGN=MIDDLE BACKGROUND=../skins/default/images/bg.gif BGCOLOR=#FFFFFF><DIV ALIGN=LEFT><SPAN CLASS="tdbg"><INPUT name=smtpserverport CLASS=fmInput id=smtpserver style="WIDTH:200" VALUE="<?echo $rowedit[smtpserverport];?>" SIZE=30></SPAN></DIV></TD></TR>
     <TR ALIGN=MIDDLE CLASS=input>
      <TD CLASS=txt BACKGROUND=../skins/default/images/bg.gif BGCOLOR=#FFFFFF><DIV ALIGN=RIGHT>SMTP服务器的用户邮箱<FONT COLOR=#333333>:</FONT></DIV></TD>
      <TD ALIGN=MIDDLE BACKGROUND=../skins/default/images/bg.gif BGCOLOR=#FFFFFF><DIV ALIGN=LEFT><SPAN CLASS="tdbg"><INPUT name=smtpusermail CLASS=fmInput id=smtpserverport style="WIDTH:200" VALUE="<?echo $rowedit[smtpusermail];?>" SIZE=30></SPAN></DIV></TD></TR>
     <TR ALIGN=MIDDLE CLASS=input>
      <TD CLASS=txt BACKGROUND=../skins/default/images/bg.gif BGCOLOR=#FFFFFF><DIV ALIGN=RIGHT>SMTP服务器的用户帐号<FONT COLOR=#333333>:</FONT></DIV></TD>
      <TD ALIGN=MIDDLE BACKGROUND=../skins/default/images/bg.gif BGCOLOR=#FFFFFF><DIV ALIGN=LEFT><SPAN CLASS="tdbg"><INPUT name=smtpuser CLASS=fmInput id=smtpusermail style="WIDTH:200" VALUE="<?echo $rowedit[smtpuser];?>" SIZE=30></SPAN></DIV></TD></TR>
     <TR ALIGN=MIDDLE CLASS=input>
      <TD CLASS=txt BACKGROUND=../skins/default/images/bg.gif BGCOLOR=#FFFFFF><DIV ALIGN=RIGHT><FONT COLOR=#333333>SMTP服务器的用户密码:</FONT></DIV></TD>
      <TD ALIGN=MIDDLE BACKGROUND=../skins/default/images/bg.gif BGCOLOR=#FFFFFF><DIV ALIGN=LEFT><SPAN CLASS="tdbg"><SPAN CLASS=txt><INPUT name=smtppass CLASS=fmInput id=smtpuser style="WIDTH:200" VALUE="<?echo $rowedit[smtppass];?>" SIZE=30></SPAN></SPAN></DIV></TD></TR>
     <TR ALIGN=MIDDLE CLASS=input>
      <TD CLASS=txt BACKGROUND=../skins/default/images/bg.gif BGCOLOR=#FFFFFF><DIV ALIGN=RIGHT>邮件格式:</DIV></TD>
      <TD ALIGN=MIDDLE BACKGROUND=../skins/default/images/bg.gif BGCOLOR=#FFFFFF><DIV ALIGN=LEFT><SPAN CLASS="tdbg"><SPAN CLASS=txt>
       <SELECT name="mailtype" CLASS="fmInput" id="mailtype" style="WIDTH:200">
        <OPTION VALUE="TXT" <?if($rowedit[mailtype]=="TXT"){echo "selected";}?>>TXT</OPTION>
        <OPTION VALUE="HTML" <?if($rowedit[mailtype]=="HTML"){echo "selected";}?>>HTML</OPTION></SELECT></SPAN></SPAN></DIV></TD></TR>
     <TR ALIGN=MIDDLE>
      <TD HEIGHT=22 COLSPAN=2 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF><DIV ALIGN=CENTER><SPAN CLASS="tdbg3">
       <INPUT name="Submit222" TYPE=SUBMIT CLASS=input VALUE="提交">
       <INPUT CLASS=input2 TYPE=RESET value=重置 name=Submit222></SPAN></DIV></TD></TR>
    </TABLE>
   </TD></TR>
  </TABLE>
 </TD></TR>
</FORM>
</TABLE><?
}elseif($act=="editsave"){

	$smtpserver     = $_POST['smtpserver'];
	$smtpserverport = $_POST['smtpserverport'];
	$smtpusermail   = $_POST['smtpusermail'];
	$smtpuser       = $_POST['smtpuser'];
	
	$smtppass       = $_POST['smtppass'];
	$mailtype       = $_POST['mailtype'];
	
	$db->update("update {$prefix}_smtpmail set smtpserver='$smtpserver',smtpserverport='$smtpserverport',smtpusermail='$smtpusermail',smtpuser='$smtpuser',smtppass='$smtppass',mailtype='$mailtype' where mailid=1");
?>
<TABLE WIDTH=96% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
 <TR><TD WIDTH=100% HEIGHT=20>
  <TABLE ALIGN=CENTER BGCOLOR=#C4C4C4 BORDER=0 CELLPADDING=0 CELLSPACING=0 WIDTH=100%>
   <TR><TD>
    <TABLE BORDER=0 CELLPADDING=4 CELLSPACING=1 WIDTH=100%>
     <TR id=cat><TD WIDTH=100% HEIGHT=25 VALIGN=BOTTOM BACKGROUND="../skins/default/images/cat.gif" BGCOLOR=#F1F1F1 CLASS=txt>设置SMTP服务器</TD></TR>
     <TR ALIGN=MIDDLE><TD HEIGHT=22 ALIGN=MIDDLE BACKGROUND="../skins/default/images/bg.gif" BGCOLOR=#FFFFFF>
      <TABLE WIDTH=100% BORDER=0 CELLPADDING=0 CELLSPACING=1>
       <TR><TD HEIGHT=0></TD></TR>
       <TR><TD><DIV ALIGN=CENTER CLASS=txt>SMTP服务器经编辑成功</DIV></TD></TR>
       <TR><TD HEIGHT=30><DIV ALIGN=CENTER CLASS=txt><a href="#"><U>正在跳转，如果无法跳转，请点击此处！</U></A></DIV></TD><meta http-equiv='refresh' content='1;url=usermail.php?act=add'></TR>
       <TR><TD HEIGHT=2 BGCOLOR=#F2F2F2></TD></TR>
      </TABLE>
     </TD></TR>
    </TABLE>
   </TD></TR>
  </TABLE>
 </TD></TR>
</TABLE><?
}
?>
<P>&nbsp;</P>
</BODY></HTML>