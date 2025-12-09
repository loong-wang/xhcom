<?php
@session_start();
/**
 * 后台入口文件
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-04-19
 */
 
if($_GET['act']=='checkin'){
if(file_exists(dirname(__FILE__).'/ouathfile.php')) include(dirname(__FILE__).'/ouathfile.php');
$client=$_COOKIE['client'];
if($client!=$oath['client']) die();
}

require_once('../include/config.php'); // 调用配置文件
require_once('../include/db_mysql.php'); // 调用数据库类
require_once('../include/common.inc.php'); // 调用公共配置文件
require_once('../include/function.php'); // 调用公共配置文件
require_once('../include/colib/SmartyBC.class.php'); // 调用Smarty模板处理程序
require_once("../include/smarty_adminc_con.php"); // 调用smarty配置文件
$re1s  = $db->query("SELECT * FROM {$prefix}_weixin_setup where id=1");
$weixin_setup = $db->getarray($re1s);
$smarty->assign('weixin_setup', $weixin_setup); // 定义是否验证

//换成自己的接口信息
$appid = $weixin_setup['wechat_appid'];
$appsecret = $weixin_setup['wechat_appsecret'];

$smarty->assign('openwx', $openwx); // 定义是否验证





$todaystart=strtotime(date("Y-m-d",time()));
$todayend=$todaystart+86399;
$firstime=$time=time();
$ip=getip();

$re1s = $db->query("select * from {$prefix}_admin_records where (time>$todaystart and time<$todayend) and ip='$ip' and status=0 and error=5");
$re1r = $db->getarray($re1s);
if ($re1r) {
die('当天记录错误达到5次，请次日重试!');
}


function record_ip($username,$okorno){
global $db,$prefix;
$ip=getip();
$todaystart=strtotime(date("Y-m-d",time()));
$todayend=$todaystart+86399;
$firstime=$time=time();

if($okorno==1) $db->query("UPDATE {$prefix}_admin_records SET error=0 where (time>$todaystart and time<$todayend) and username='$username' and ip='$ip' and status=0");
if($okorno==0) $db->query("UPDATE {$prefix}_admin_records SET error=error+1 where (time>$todaystart and time<$todayend) and username='$username' and ip='$ip' and status=0");


$re1s = $db->query("select * from {$prefix}_admin_records where (time>$todaystart and time<$todayend) and username='$username' and ip='$ip' and status=$okorno");
$re1r = $db->getarray($re1s);
if ($re1r) {
$db->query("UPDATE {$prefix}_admin_records SET time=$time, qs =qs+1 where id='".$re1r['id']."'");
}else{
$data = file_get_contents('http://ip.taobao.com/service/getIpInfo.php?ip='.$ip);
$data=json_decode($data,true);
if(empty($data['code'])){
$local=$data['data']['country'].$data['data']['region'].$data['data']['city'];
}
$db->query("insert into {$prefix}_admin_records (username,ip,local,firstime,time,status) values('$username','$ip','$local',$firstime,$time,$okorno)");
}

}




$act = empty($_GET['act']) ? 'index' : $_GET['act'];

//后台二维码授权代码

if($act=='oauth'){

$user=$_GET['user'];
$authcode=$_GET['authcode'];
$time=$_GET['time'];
if($user and $authcode and $time){
if(time()>$time){
$class='icon67_status warn';
$message='该二维码已停用，请联系管理员重新索取';
}else{
$user=mysql_real_escape_string(rawurldecode($user));
$authcode=mysql_real_escape_string(rawurldecode($authcode));
$re1s  = $db->query("SELECT * FROM {$prefix}_members where username='".$user."' and available=1");
$weixinlog = $db->getarray($re1s);
$auth=md5($weixinlog['username'].$weixinlog['password']);
if($auth!=$authcode){
$class='icon67_status warn';
$message='验证不通过，可能由于：<Br>1)管理员密码已改；<Br>2)管理员帐号已停用';
}else{
}


$code = $_GET['code'];
$state = $_GET['state'];
if (empty($code)){
$class='icon67_status warn';
$message='授权失败';
$smarty->assign('class', $class); $smarty->assign('message', $message);$smarty->display('skins/'.$b_skins.'/zt_weixinmess.html');exit;
}
$token_url = 'https://api.weixin.qq.com/sns/oauth2/access_token?appid='.$appid.'&secret='.$appsecret.'&code='.$code.'&grant_type=authorization_code';

$token = json_decode(file_get_contents($token_url));
if (isset($token->errcode)) {
$class='icon67_status warn';
$message='错误：'.$token->errcode.'<br/>错误信息：'.$token->errmsg;
$smarty->assign('class', $class); $smarty->assign('message', $message);$smarty->display('skins/'.$b_skins.'/zt_weixinmess.html');exit;
}
$access_token_url = 'https://api.weixin.qq.com/sns/oauth2/refresh_token?appid='.$appid.'&grant_type=refresh_token&refresh_token='.$token->refresh_token;
//转成对象
$access_token = json_decode(file_get_contents($access_token_url));
if (isset($access_token->errcode)) {
$class='icon67_status warn';
$message='错误：'.$access_token->errcode.'<br/>错误信息：'.$access_token->errmsg;
$smarty->assign('class', $class); $smarty->assign('message', $message);$smarty->display('skins/'.$b_skins.'/zt_weixinmess.html');exit;
}
$user_info_url = 'https://api.weixin.qq.com/sns/userinfo?access_token='.$access_token->access_token.'&openid='.$access_token->openid.'&lang=zh_CN';
//转成对象
$user_info = json_decode(file_get_contents($user_info_url));
if (isset($user_info->errcode)) {
$class='icon67_status warn';
$message='错误：'.$user_info->errcode.'<br/>错误信息：'.$user_info->errmsg;
$smarty->assign('class', $class); $smarty->assign('message', $message);$smarty->display('skins/'.$b_skins.'/zt_weixinmess.html');exit;
}

$openid=$user_info->openid;


$re0s  = $db->query("SELECT * FROM {$prefix}_members where (groupid=1 or groupid=2) and weixin_acount LIKE '%".$openid."%'");
$re0r = $db->getarray($re0s);
if($re0r){
$class='icon67_status warn';
$message='授权失败：您的微信号早已授权给：'.$re0r['username'];
$smarty->assign('class', $class); $smarty->assign('message', $message);$smarty->display('skins/'.$b_skins.'/zt_weixinmess.html');exit;
}


$weixin_acount=$weixinlog['weixin_acount'];
if(empty($weixin_acount)){
$weixin_acount=$openid;
}else{
$weixin_acount=$weixin_acount.','.$openid;
}
$db->query("UPDATE {$prefix}_members SET weixin_acount ='".$weixin_acount."' where username='".$weixinlog['username']."'");
$class='icon80_smile';
$message='授权成功';
}
$smarty->assign('class', $class); $smarty->assign('message', $message);$smarty->display('skins/'.$b_skins.'/zt_weixinmess.html');exit;
}

}
//后台二维码授权代码结束


if($act=='mflogin'){


$code = $_GET['code'];
$state = $_GET['state'];
if (empty($code)){
$class='icon67_status warn';
$message='授权失败';
$smarty->assign('class', $class); $smarty->assign('message', $message);$smarty->display('skins/'.$b_skins.'/zt_weixinmess.html');exit;
}
$token_url = 'https://api.weixin.qq.com/sns/oauth2/access_token?appid='.$appid.'&secret='.$appsecret.'&code='.$code.'&grant_type=authorization_code';
$token = json_decode(file_get_contents($token_url));
if (isset($token->errcode)) {
$class='icon67_status warn';
$message='错误：'.$token->errcode.'<br/>错误信息：'.$token->errmsg;
$smarty->assign('class', $class); $smarty->assign('message', $message);$smarty->display('skins/'.$b_skins.'/zt_weixinmess.html');exit;
}
$access_token_url = 'https://api.weixin.qq.com/sns/oauth2/refresh_token?appid='.$appid.'&grant_type=refresh_token&refresh_token='.$token->refresh_token;
//转成对象
$access_token = json_decode(file_get_contents($access_token_url));
if (isset($access_token->errcode)) {
$class='icon67_status warn';
$message='错误：'.$access_token->errcode.'<br/>错误信息：'.$access_token->errmsg;
$smarty->assign('class', $class); $smarty->assign('message', $message);$smarty->display('skins/'.$b_skins.'/zt_weixinmess.html');exit;
}
$user_info_url = 'https://api.weixin.qq.com/sns/userinfo?access_token='.$access_token->access_token.'&openid='.$access_token->openid.'&lang=zh_CN';
//转成对象
$user_info = json_decode(file_get_contents($user_info_url));
if (isset($user_info->errcode)) {
$class='icon67_status warn';
$message='错误：'.$user_info->errcode.'<br/>错误信息：'.$user_info->errmsg;
$smarty->assign('class', $class); $smarty->assign('message', $message);$smarty->display('skins/'.$b_skins.'/zt_weixinmess.html');exit;
}
$openid=$user_info->openid;



$client=$_GET['client'];
$myfile = fopen("ouathfile.php", "w") or die("Unable to open file!");
$str_tmp="<?php\r\n"; //得到php的起始符。$str_tmp将累加
$str_tmp.='$oath = array (';
$str_tmp.="'openid'=>'".$openid."','client'=>'".$client."'";
$str_tmp.=");\r\n";
$str_end="?>"; //php结束符
$str_tmp.=$str_end;
fwrite($myfile, $str_tmp);
fclose($myfile);
$class='icon80_smile';
$message='微信登陆成功，PC端3秒内将自动跳转';
$smarty->assign('class', $class); $smarty->assign('message', $message);$smarty->display('skins/'.$b_skins.'/zt_weixinmess.html');exit;
}



if($act=='checkin'){


if(file_exists(dirname(__FILE__).'/ouathfile.php')) include(dirname(__FILE__).'/ouathfile.php');
$client=$_COOKIE['client'];

if($client!=$oath['client']) die();


$openid=$oath['openid'];
$re1s  = $db->query("SELECT * FROM {$prefix}_members where available=1 and (groupid=1 or groupid=2) and weixin_acount LIKE '%".$openid."%' order by uid asc limit 0,1");
$re1r = $db->getarray($re1s);
if ($re1r) {
				$re2s = $db->query("select * from {$prefix}_groups where id={$re1r['groupid']}");
				$re2r = $db->getarray($re2s);

				if ($re2r['manager']==1) {
					$_SESSION['userid']    = $re1r['uid'];
					$_SESSION['username']  = $re1r['username'];
					$_SESSION['groupid']   = $re2r['id'];
					$_SESSION['groupname'] = $re2r['title'];
					record_ip($re1r['username'],1);
					$_SESSION['MPID']      = substr(md5($_SERVER['REMOTE_ADDR'].$_SERVER['HTTP_USER_AGENT'].$safe), 7, 5);
					// 获取系统配置表中的数据
					$re2s = $db->query("select * from {$prefix}_setup where id=1");
					$re2r = $db->getarray($re2s);
					$_SESSION['cn']   = $re2r['cn'];
					$_SESSION['tk']   = $re2r['tk'];
					$_SESSION['en']   = $re2r['en'];
					$_SESSION['html'] = $re2r['html'];
$logintime=time()+8640000;
setcookie('username', $re1r['username'], $logintime, '/');
setcookie('password', $p, $logintime, '/');
unlink('ouathfile.php');
echo "success";
} 
}				
				
				
exit();
}


/**
 +-------------------------------------------------------------------
 * 主体处理程序 $act
 +-------------------------------------------------------------------
 * index  默认
 * login  验证
 +-------------------------------------------------------------------
 */

$act = empty($_GET['act']) ? 'index' : $_GET['act'];

switch($act) {
	case 'index':
if ($_SESSION['userid'] and ($_SESSION['groupid']==1 or $_SESSION['groupid']==2)) Header("Location: main.php");
		$smarty->assign('auth', $auth); // 定义是否验证

		break;

	case 'login':


		if (version_compare( phpversion(), "5.0.0", ">=")) {
			include("../include/auth/AuthCode.class.php5"); // 调用验证码类
		} else {
			include("../include/auth/AuthCode.class.php"); // 调用验证码类
		}

		$auth_code_obj = new AuthCode();
		$validate      = $_POST['validate'];
		$jumpurl       = 'index.php';

		$_SESSION['userid']   = '';
		$_SESSION['username'] = '';
		$_SESSION['cn']       = '';
		$_SESSION['tk']       = '';
		$_SESSION['en']       = '';
		$_SESSION['html']     = '';


		if ($auth == 1) { // 启用验证码
			if ($auth_code_obj->validate($validate, false)) {
				$auth_obj = 1;
			} else {
				$auth_obj = 0;
			}
		} else {
			$auth_obj = 1;
		}

$username = mysql_real_escape_string($_POST['username']);
		//		if ($auth_code_obj->validate($validate, false)) {
		if ($auth_obj == 1) {
			
			$p=mysql_real_escape_string($_POST['password']);
			$password = md5(mysql_real_escape_string($_POST['password']));
			$re1s = $db->query("select uid,username,password,groupid,islogin from {$prefix}_members where username='$username' and password='$password'");
			$re1r = $db->getarray($re1s);
			if($re1r['groupid']==6 and $re1r['islogin']==0) die('');
			if ($re1r) {
				$re2s = $db->query("select * from {$prefix}_groups where id={$re1r['groupid']}");
				$re2r = $db->getarray($re2s);

				if ($re2r['manager']==1) {
					$_SESSION['userid']    = $re1r['uid'];
					$_SESSION['username']  = $re1r['username'];
					$_SESSION['groupid']   = $re2r['id'];
					$_SESSION['groupname'] = $re2r['title'];
					record_ip($re1r['username'],1);
					$_SESSION['MPID']      = substr(md5($_SERVER['REMOTE_ADDR'].$_SERVER['HTTP_USER_AGENT'].$safe), 7, 5);
					// 获取系统配置表中的数据
					$re2s = $db->query("select * from {$prefix}_setup where id=1");
					$re2r = $db->getarray($re2s);
					$_SESSION['cn']   = $re2r['cn'];
					$_SESSION['tk']   = $re2r['tk'];
					$_SESSION['en']   = $re2r['en'];
					$_SESSION['html'] = $re2r['html'];


$logintime=time()+8640000;
setcookie('username', $re1r['username'], $logintime, '/');
setcookie('password', $p, $logintime, '/');






function http_post_json($url, $jsonStr)
{
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_REFERER,$_SERVER['HTTP_HOST']);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonStr);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_HTTPHEADER, array(
			'Content-Type: application/json; charset=utf-8',
			'Content-Length: ' . strlen($jsonStr)
		)
	);
	$actcode=$response = curl_exec($ch);
	$httpCode=curl_getinfo($ch, CURLINFO_HTTP_CODE);
	curl_close($ch);
	if($httpCode==200){}else{
		showMsg('远程服务器网络出错，错误码：'.$httpCode."<Br>请稍后重试！",'sms.php?');
	}
	$actcode=json_decode($actcode,true);
    if($actcode['ckact']=='account_error') showMsg('权限不足，原因：'.$actcode['ckact_error'],$url="sms.php?");
	return $response;
}


//$phonenumber = $setup['notice_tel'];
//if($phonenumber){
//if(preg_match("/^1[34578]{1}\d{9}$/",$phonenumber)){  
//
//$new_message = array(
//'tel'=>$phonenumber,
//'ip'=>getip(),
//'logintime'=>time()
//);
//
//
//
//
//
//
//
//
//$smsfile="smsfile.txt";
//if(!file_exists(dirname(__FILE__).'/'.$smsfile)){$myfile = fopen($smsfile, "w");}
//if(time()-filemtime($smsfile)>86400){$myfile = fopen($smsfile, "w");}
//$ctfile=file_get_contents($smsfile);
//if(count(file($smsfile))<3){
//
//if($ctfile){
//$myfile_sms = fopen($smsfile, "r");
//$ips=array();
//$user=array();
//$i=0;
//while(!feof($myfile_sms))
//{
// $user[$i]= str_replace(PHP_EOL, '', fgets($myfile_sms));
// $i++;
//}
//fclose($myfile_sms);
//$user=array_unique($user);
//$user=array_values($user);
// if(!in_array(getip(),$user)){
// $history_list=http_post_json("http://www.020jt.com/sms/notice.php", json_encode($new_message));
// }
//}else{
// $history_list=http_post_json("http://www.020jt.com/sms/notice.php", json_encode($new_message));
//}
//$myfile_sms = fopen($smsfile, "a");
//if($ctfile){
//fwrite($myfile_sms, PHP_EOL.getip());
//}else{
//fwrite($myfile_sms, getip());
//}
//}
//@fclose($myfile_sms);
//}
//}

					$jumpurl = 'main.php';
					$message = '登陆成功，正在进入管理平台!';
					$smarty->assign('message', $message); // 跳转消息
					$smarty->assign('jumpurl', $jumpurl); // 跳转url
					$smarty->assign('jumptime', 2); // 跳转时间
					$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
					exit();
				} else {
					$message = '您没有权限登录后台管理系统,正在返回登陆界面!!!!';
				}
			} else {
			record_ip($username,0);
				$message = '用户名或密码错误，正在返回登陆界面!!!!';
			}
		} else {
		record_ip($username,0);
			$message = '验证码有误，正在返回登陆界面!!!!';
		}

		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;

	case 'logout':

		$smarty->assign('auth', $auth); // 定义是否验证
		$_SESSION['userid']   = '';
		$_SESSION['username'] = '';
		$_SESSION['cn']       = '';
		$_SESSION['tk']       = '';
		$_SESSION['en']       = '';
		$_SESSION['html']     = '';
		$_SESSION['token']   = '';
		setcookie('authback', '0', 0, '/');
		

		break;

}
/**
 +-------------------------------------------------------------------
 * 调用模板文件
 +-------------------------------------------------------------------
 */
$smarty->display('skins/'.$b_skins.'/zt_index.html');
?>