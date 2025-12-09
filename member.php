<?php
/**
 * 前台新闻页面主文件
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author 梨子 http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v4.0 2007-06-10
 */
session_start();
header("Content-Type: text/html; charset=UTF-8");
require_once('include/config.php'); // 调用配置文件
require_once('include/db_mysql.php'); // 调用数据库类
require_once('include/common.inc.php'); // 调用公共配置文件
require_once('include/smarty_no_con.php'); // 调用smarty文件
require_once('include/function.php'); // 调用基本函数库
require_once('include/page.class.php');         // 调用分页类

require_once('include/include_default.php');    // 调用默认固定标签
require_once('include/include_top.php');        // 调用头部标签
require_once('include/include_ad.php');         // 调用广告标签
require_once('include/include_link.php');       // 调用友情链接标签
require_once('include/uploadfile.class.php'); // 调用上传类
require_once('include/mail.php');

/**
 +-------------------------------------------------------------------
 * 主体处理程序 $act
 +-------------------------------------------------------------------
 * reg  注册
 * regsave 注册处理
 * login  验证
 * loginsave 验证处理
 * logout 登出
 * edit 编辑
 * editsave 编辑保存
 +-------------------------------------------------------------------
 */ 
if (version_compare( phpversion(), "5.0.0", ">=")) {
include("include/auth/AuthCode.class.php5"); // 调用验证码类
} else {
include("include/auth/AuthCode.class.php"); // 调用验证码类
}
$auth_code_obj = new AuthCode();
$validate      = $_REQUEST['validate'];


$l=($c_userid>0)?'index':'login';
$act = empty($_GET['act']) ? $l : $_GET['act'];


$smarty->assign('c_username', $_COOKIE['c_username']); // 用户名
$smarty->assign('c_userid', $_COOKIE['c_userid']); // 密码


$smarty->assign('ltitle', $lang['system_member_cp_'.$act]);


switch($act) {

case 'reg':
break;



case 'regsave':
if ($auth_code_obj->validate($validate, false)) {
$username = unhtmlchars($_POST['username']);
$password = unhtmlchars($_POST['password']);
$email = unhtmlchars($_POST['email']);

$re2s = $db->query("select * from {$prefix}_members where username='$username'");
$re2r = $db->getarray($re2s);
if ($re2r) {
$message = $lang['system_member_notice_username_usedby'];
$jumpurl = 'javascript:history.go(-1);'; // 跳转链接，默认返回
} else {
$_POST['regdate']  = time();
$_POST['regip']    = getip();
$_POST['password'] = md5($_POST['password']);
$_POST['groupid']  = 4;
$db->insert_list("{$prefix}_members", $_POST, '|username|password|gender|regip|groupid|regdate|lastactivity|lastpost|posts|oltime|pageviews|credits|email|bday|truename|byear|bmonth|idtype|idcard|city|industry|edulevel|occupation|income|telephone|mobile|address|postid|homepage|qq|msn|alipay|avatar|content');
$message = $lang['system_member_notice_reg_ok'];
$jumpurl = 'member.php?act=login';
$title = sprintf("%s-%s",$lang["system_member_reg_ok"],$setup[$language."_name"]);
$i='<table width="570"  border="0"  align="center"  cellpadding="0"  cellspacing="0"><tr><td><br/><table width="100%"  border="0"  cellspacing="0"  cellpadding="0">
<tr><td align="center"><font size="+1"><b>'.$_SERVER['HTTP_HOST'].'</b></font></td></tr></table>
<hr width="100%"  size="1" />
<p><br/>'.$username.','.$lang['system_member_regok_hello'].'<br/><br/>&nbsp;&nbsp;&nbsp; '.$lang['system_member_regok_thank'].'<b><a target="_blank" href="http://'.$_SERVER['HTTP_HOST'].'">'.$_SERVER['HTTP_HOST'].'</a></b><br/><br/>&nbsp;&nbsp;&nbsp; '.$lang['system_member_reg_username'].':'.$username.'<br/>&nbsp;&nbsp;&nbsp; '.$lang['system_member_reg_password'].':'.$password.'<br/><br/>&nbsp;&nbsp;&nbsp; '.$lang['system_member_regok_emailauto'].'<br/><br/>&nbsp;&nbsp;&nbsp; '.$lang['system_member_regok_support'].'('.$_SERVER['HTTP_HOST'].').<br/></p><p align="right">'.$_SERVER['HTTP_HOST'].'</p><p align="right">'.date("Y-m-d H:i:s").'</p></td></tr><tr><td></td></tr></table>';
systemmail($email,$title,$i);
}
} else {
$message = $lang['system_member_notice_reg_ok'];
$jumpurl = 'javascript:history.go(-1);';  // 跳转链接，默认返回
}
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $jumpurl); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$skins.'/messjump.html');
exit;
break;



case 'clkuser':
$username = strtolower(unhtmlchars($_GET['username']));
$re2s = $db->query("select * from {$prefix}_members where lower(username)='$username'");
$re2r = $db->getarray($re2s);

if ($re2r) {
die('exist');
}else{
die('ok');
}
break;


case 'vfycode':
if ($auth_code_obj->validate($validate, false)) {
die('ok');
}else{
die('error');
}
break;

case 'activepwd':
$npd=$_REQUEST['npd'];
$uid=$_REQUEST['uid'];
$hashid=$_REQUEST['hashid'];
if(empty($npd) or empty($uid) or empty($hashid)){
$smarty->assign('message', $lang['system_member_newpwd_error']);
$smarty->assign('jumpurl', "./");
}

$re2s = $db->query("select * from {$prefix}_members where uid='$uid'");
$re2r = $db->getarray($re2s);
if($hashid==md5($re2r['password'].$npd)){
mysql_query("UPDATE {$prefix}_members SET password='".md5($npd)."' where uid='$uid'");
$smarty->assign('message', $lang['system_member_newpwd_success']);
$smarty->assign('jumpurl', "./member.php?act=login");
}else{
$smarty->assign('message', $lang['system_member_newpwd_error']);
$smarty->assign('jumpurl', "./");
}
$smarty->assign('jumptime', 2);
$smarty->display('skins/'.$skins.'/messjump.html');
exit();
break;



case 'sendpwd':
function randomkeys($length)
{
 $pattern='1234567890abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLOMNOPQRSTUVWXYZ';
 for($i=0;$i<$length;$i++)
 {
   $key .= $pattern{mt_rand(0,35)};    //生成php随机数
 }
 return $key;
}
if ($auth_code_obj->validate($validate, false)) {$auth_obj = 1;}
if ($auth_obj == 1){}else{
$smarty->assign('message', $lang['system_member_error_code']); // 跳转消息
$smarty->assign('jumpurl', $_SERVER['HTTP_REFERER']); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$skins.'/messjump.html');
exit;
}
$username=unhtmlchars($_POST['username']);
$re2s = $db->query("select * from {$prefix}_members where username='$username'");
$re2r = $db->getarray($re2s);
if ($re2r['email']) {
$title = sprintf("%s-%s",$lang["system_member_findbut"],$setup[$language."_name"]);
$re_pass_1=randomkeys(6);
$setlink=$root.$_SERVER['REQUEST_URI'];
$setlink=str_replace("sendpwd","activepwd",$setlink);
$hashid=md5($re2r['password'].$re_pass_1);
$setlink=$setlink."&npd=".$re_pass_1."&uid=".$re2r['uid']."&hashid=".$hashid;
$i=$lang['system_member_newpwd'].":$re_pass_1<Br><Br>".$lang['system_member_newpwd_setlink'].":<Br><a target='_blank' href='".$setlink."'>".$setlink."</a>";
systemmail($re2r['email'],$title,$i);
$smarty->assign('message', $lang['system_member_newpwd_hassent'].$re2r['email']); // 跳转消息
$smarty->assign('jumpurl', 'member.php?act=login'); // 跳转url
$smarty->assign('jumptime', 10); // 跳转时间
$smarty->display('skins/'.$skins.'/messjump.html');
exit;
}else{
$smarty->assign('message', $lang['system_member_username_unexist']); // 跳转消息
$smarty->assign('jumpurl', $_SERVER['HTTP_REFERER']); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$skins.'/messjump.html');
exit;
}
break;



case 'login':
break;




case 'loginsave':
if ($auth_code_obj->validate($validate, false)) {
$username = unhtmlchars($_POST['username']);
$password = md5($_POST['password']);
$re1s = $db->query("select uid,username,password,groupid from {$prefix}_members where username='$username' and password='$password'");
$re1r = $db->getarray($re1s);
if ($re1r) {
setcookie('c_username', $re1r['username'], 0, '/');
setcookie('c_userid', $re1r['uid'], 0, '/');
setcookie('c_groupid', $re1r['groupid'], 0, '/');	
$jumpurl = "member.php";		
$message = $lang['system_member_login_success'];
} else {
setcookie('c_username', '', 0, '/');
setcookie('c_userid', '', 0, '/');
setcookie('c_groupid', '', 0, '/');
$jumpurl = $_SERVER['HTTP_REFERER'];
$message = $lang['system_member_login_error'];
}
} else {
$jumpurl = $_SERVER['HTTP_REFERER'];
$message = $lang['system_member_error_code'];
}

$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $jumpurl); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$skins.'/messjump.html');
exit;
break;




case 'logout':

		setcookie('c_username', '', 0, '/');
		setcookie('c_userid', '', 0, '/');
		setcookie('c_groupid', '', 0, '/');


		$smarty->assign('message', '退出成功'); // 跳转消息
		$smarty->assign('jumpurl', './'); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间

        $smarty->display('skins/'.$skins.'/messjump.html');
		exit;
		
		
		
		break;


	case 'edit':

		// - 安全检查、变量设置

		$c_userid  = f_int($_COOKIE['c_userid']);
		if (empty($c_userid)) {
			$smarty->assign('c_userid', $c_userid); // 定义显示url
		} else {
			// - 输出编辑列表
			$re1s = $db->query("select * from {$prefix}_members where uid = '$c_userid'");
			$re1r = $db->getarray($re1s);
			$editlist = smarrayall($re1r);
			$smarty->assign('edit', $editlist); // 定义显示数组

		}

		break;
		
	case 'mail':

		// - 安全检查、变量设置

		$c_userid  = f_int($_COOKIE['c_userid']);
		if (empty($c_userid)) {
			$smarty->assign('c_userid', $c_userid); // 定义显示url
		} else {
			// - 输出编辑列表
			$re1s = $db->query("select * from {$prefix}_members where uid = '$c_userid'");
			$re1r = $db->getarray($re1s);
			$editlist = smarrayall($re1r);
			$smarty->assign('edit', $editlist); // 定义显示数组

		}

		break;
	case 'index':

		// - 安全检查、变量设置

		$c_userid  = f_int($_COOKIE['c_userid']);
		if (empty($c_userid)) {
			$smarty->assign('c_userid', $c_userid); // 定义显示url
		} else {
			// - 输出编辑列表
			$re1s = $db->query("select *,g.title,g.id from {$prefix}_members m , {$prefix}_groups g where m.groupid=g.id and m.uid = '$c_userid'");
			$re1r = $db->getarray($re1s);

			$re1r['regdate']=date("Y-m-d H:i:s",$re1r['regdate']);
			$editlist = smarrayall($re1r);
			$smarty->assign('index', $editlist); // 定义显示数组

		}

		break;
		
		
		
	case 'editsave':

		// - 安全检查、变量设置
		$uid = $_COOKIE['c_userid']; // 获取用户名
		$condition    = 'uid='.$uid; // 条件
		$jumpurl  =$_SERVER['HTTP_REFERER']; // 跳转链接，默认返回
if (!empty($_POST['npassword'])) {
		$password = md5($_POST['password']);
		$re1s = $db->query("select uid,username,password,groupid from {$prefix}_members where uid='$uid' and password='$password'");
		$re1r = $db->getarray($re1s);
		     if($re1r){
				$_POST['password'] = md5($_POST['npassword']);
				$db->update_list("{$prefix}_members", $_POST, $condition, '|password');
				$message = $lang['system_member_cp_edit_success_password'];
			     }else{
                $message = $lang['system_member_cp_edit_error_password'];
				 }
		} else {

			// - 设定参数
			

			// - 处理密码
			if (!empty($_POST['npassword'])) {
				$_POST['password'] = md5($_POST['npassword']);
				$db->update_list("{$prefix}_members", $_POST, $condition, '|password');
			}

			// - 更改其它数据

			// - 编辑数据
			$db->update_list("{$prefix}_members", $_POST, $condition, '|truename|gender|postid|telephone|mobile|city|email|address|idcard|homepage|qq');
			$message = $username.'已经编辑成功,正在返回!';
			$jumpurl = 'member.php?act=edit'; // 成功后跳转回
		}
		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $_SERVER['HTTP_REFERER']); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间

        $smarty->display('skins/'.$skins.'/messjump.html');
		exit;
		break;
		
		
		
case 'sendsave':
if ($auth_code_obj->validate($validate, false)) {
$mail = unhtmlchars($_POST['mail']);
$title = unhtmlchars($_POST['title']);
$content = unhtmlchars($_POST['content']);

systemmail($setup['email'],$title,$content,$mail);
$message = $lang['system_member_cp_edit_mail_success'];
}else{
$message = $lang['system_member_error_code'];
}
			
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $_SERVER['HTTP_REFERER']); // 跳转url
$smarty->assign('jumptime', 5); // 跳转时间
$smarty->display('skins/'.$skins.'/messjump.html');
exit;
break;
		




}


/* ***********************************************************
* 调用模板文件
*********************************************************** */
$smarty->assign('act', $act);
$setuplist = smarrayall($setup);
$smarty->assign('setup', $setuplist); // 定义显示数组
$smarty->assign('ptime', ptime($time_start)); // 程序结束时间
$smarty->assign('c_userid', $c_userid); // Cookie userid
$smarty->assign('c_username', $c_username);  // Cookie username
$smarty->assign('c_groupid', $c_groupid);  // Cookie username
// $smarty->display("skins/".$skins."/zt_member.html");
// 调用相对应的模板文件，$skins是默认风格，$language是默认语言
$smarty->display('skins/'.$skins.'/member.html');
?>