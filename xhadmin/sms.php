<?php
/**
 * 后台配置程序
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-05-22
 */
error_reporting(0);
set_time_limit(0);
header("Content-Type: text/html; charset=UTF-8");
ini_set('date.timezone','Asia/Shanghai');
//error_reporting(E_ERROR);
require_once('purview.php'); // 后台安全权限文件
require_once('../include/function.php'); // 调用函数库
require_once('../include/referer.php'); // 调用函数库
require_once('page.system.php'); // 调用分页类
require_once('../include/uploadfile.class.php'); // 调用上传类
require_once('sms/common.php'); // 调用函数库
require_once('../include/smsapi.php'); 


//define("APIURL","http://sms.020jt.com/sms/api.php?token=".$token);
$token=@$_SESSION['token'];

define("APIURL",SMSURL.$token);
$smarty->assign('opensms', $opensms);




if(!$token){

$token_file=dirname(__FILE__)."/../sms_token";
if(file_exists($token_file)){
$handle = fopen($token_file, "r");;
$sms_token = fread($handle, filesize ($token_file));
fclose($handle);

$new_message = array('type'=>'login');
$login=http_post_json($routeurl.$sms_token, json_encode($new_message));

$login=json_decode($login,true);
if(empty($login['error'])){
$_SESSION['token']=$login['token'];
$token=$login['token'];
Header("Location: ".$_SERVER["REQUEST_URI"]); 
exit();
}else{
showMsg($login['error'],$url="main_right_main.php",$jumptime=2);
}


}else{
showMsg("授权文件不存在",$url="main_right_main.php",$jumptime=2);
}

}







$act = empty($_GET['act']) ? 'list' : $_GET['act'];
$model = empty($_GET['model']) ? 'cover' : $_GET['model'];
$smarty->assign('ptime', ptime($time_start));
$smarty->assign('act', $act);
$smarty->assign('model', $model);


function mistake($res){
if($res['errcode']=='0'){
return '已经操作成功，正在返回...';
}else{
return '操作出错，错误代码：'.$res['errcode'].'，错误信息：'.$res['errmsg'];
}
}




/**
 +-------------------------------------------------------------------
 * 主体处理程序 $act
 +-------------------------------------------------------------------
 * setup  常用配置
 +-------------------------------------------------------------------
 */

$cn   = $_POST['tj']==1 ? $_POST['cn'] : $_SESSION['cn'];
$tk   = $_POST['tj']==1 ? $_POST['tk'] : $_SESSION['tk'];
$en   = $_POST['tj']==1 ? $_POST['en'] : $_SESSION['en'];
$smarty->assign('cn', $cn); // 简
$smarty->assign('tk', $tk); // 繁
$smarty->assign('en', $en); // 英
$smarty->assign('admin', $admin);
$atitle=array("setup"=>"帐户情况");
$smarty->assign('atitle', $atitle[$model]);
if(file_exists("sms/".$model.".php")){
include_once("sms/".$model.".php");
exit();
}

?>