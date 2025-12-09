<?php
require_once "weixin/wxpayp_init.php";

$authback=@$_COOKIE['authback'];
$smarty->assign('authback', $authback); // 跳转消息
switch($act) {


case 'list':

		// - 输出编辑列表
		$re1s = $db->query("select * from {$prefix}_weixin_setup where id = 1");
		$re1r = $db->getarray($re1s);
		if(empty($re1r['paymen_key'])) $re1r['paymen_key']=md5(md5($root));
		$editlist = smarrayall($re1r);
		$smarty->assign('edit', $editlist); // 定义显示数组
break;

case 'return':

$jumpurl = base64_decode($_GET['url']);
$jumpurl=empty($jumpurl)?$_SERVER['HTTP_REFERER']:$jumpurl;



if($_REQUEST["total_fee"]>0) $_REQUEST["total_fee"]=$_REQUEST["total_fee"]*100;
if($_REQUEST["refund_fee"]>0) $_REQUEST["refund_fee"]=$_REQUEST["refund_fee"]*100;

function returnbackmsg($obj){
global $smarty,$b_skins,$jumpurl,$db,$prefix;
if($obj['err_code']){
$message = $obj['err_code_des']."，请返回重试";
}else{
$refund_fee=$obj['refund_fee']/100;
$message = "成功退回：".$refund_fee."元，正在返回";


//print_r($obj);
$condition = "transaction_id='".$obj['transaction_id']."'";



$transaction_id = $obj["transaction_id"];
$input = new WxPayRefundQuery();
$input->SetTransaction_id($transaction_id);
$c=WxPayApi::refundQuery($input);
	

if($c['cash_fee']==$c['refund_fee']){
$_POST['trade_state']='REFUND_ALL';
}else{
$_POST['trade_state']='REFUND_SOME';
}

$_POST['refund_fee']=$c['refund_fee']/100;
$db->update_list("{$prefix}_weixin_payment", $_POST, $condition, '|trade_state|refund_fee');


}
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $jumpurl); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();
}

if(empty($authback)){
$password = md5($_POST['password']);
$username = $_COOKIE['username'];
$re1s = $db->query("select uid,username,password,groupid from {$prefix}_members where username='$username' and password='$password'");
$re1r = $db->getarray($re1s);
if ($re1r) {
setcookie("authback", "1", time()+1800, '/');
}else{
$smarty->assign('message', "管理员密码错误，请重试"); // 跳转消息
$smarty->assign('jumpurl', $_SERVER['HTTP_REFERER']); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();
}
}



if(isset($_REQUEST["transaction_id"]) && $_REQUEST["transaction_id"] != ""){
	$transaction_id = $_REQUEST["transaction_id"];
	$total_fee = $_REQUEST["total_fee"];
	$refund_fee = $_REQUEST["refund_fee"];
	$input = new WxPayRefund();
	$input->SetTransaction_id($transaction_id);
	$input->SetTotal_fee($total_fee);
	$input->SetRefund_fee($refund_fee);
    $input->SetOut_refund_no(WxPayConfig::MCHID.date("YmdHis"));
    $input->SetOp_user_id(WxPayConfig::MCHID);
	returnbackmsg(WxPayApi::refund($input));
}

//$_REQUEST["out_trade_no"]= "122531270220150304194108";
///$_REQUEST["total_fee"]= "1";
//$_REQUEST["refund_fee"] = "1";
if(isset($_REQUEST["out_trade_no"]) && $_REQUEST["out_trade_no"] != ""){
	$out_trade_no = $_REQUEST["out_trade_no"];
	$total_fee = $_REQUEST["total_fee"];
	$refund_fee = $_REQUEST["refund_fee"];
	$input = new WxPayRefund();
	$input->SetOut_trade_no($out_trade_no);
	$input->SetTotal_fee($total_fee);
	$input->SetRefund_fee($refund_fee);
    $input->SetOut_refund_no(WxPayConfig::MCHID.date("YmdHis"));
    $input->SetOp_user_id(WxPayConfig::MCHID);
    returnbackmsg(WxPayApi::refund($input));
}






$message = '微信订单号和商户订单号选少填一个,请重新操作....!';
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $jumpurl); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();
break;

}

$smarty->display('weixin/skins/returnback.html');
?>