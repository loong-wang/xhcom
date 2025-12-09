<?php


//http://www.020jt.com/payapi/index.php?method=alipay

require_once('../include/config.php');
require_once('../include/db_mysql.php');
require_once('../include/common.inc.php');
require_once(__DIR__.'/functions.php');
//require_once('../include/include_top.php');



$web_trade_no=$_GET['web_trade_no'];
if($web_trade_no){
 $re2s = $db->query("select tradenopay,tradeno,paystatus from {$prefix}_prorder where tradeno='$web_trade_no' and paystatus=1");
 $re2r = $db->getarray($re2s);
 if ($re2r) {
  exit('index.php?tradenopay='.$re2r['tradenopay'].'&tradeno='.$re2r['tradeno'].'&token='.md5(KEYINNER.$re2r['tradenopay'].$re2r['tradeno']));
 }
exit();
}

$tradenopay=$_GET['tradenopay'];
$tradeno=$_GET['tradeno'];
$token=$_GET['token'];

if($tradenopay and $tradeno and $token){
 if(md5(KEYINNER.$tradenopay.$tradeno)==$token){
   $re2s = $db->query("select * from {$prefix}_prorder where tradeno='$tradeno'");
   $re2r = $db->getarray($re2s);
    $out_trade_no=$re2r['tradeno'];
	$trade_no=$re2r['tradenopay'];
	$total_amount=$re2r['total_amount'];
	$ret_url=$root."/viewmobile/".$re2r['mid'].".html";
	include_once('payres.php');
	exit();
 }
}




if($tradeno and $token){
 if(md5(KEYINNER.$tradeno)==$token){
   require_once __DIR__."/wxpay/lib/WxPay.Api.php";
   require_once __DIR__."/wxpay/WxPay.Config.php";
	try {
	
	
        $out_trade_no = $tradeno;
		$input = new WxPayOrderQuery();
		$input->SetOut_trade_no($out_trade_no);
		$config = new WxPayConfig();
		$ret=WxPayApi::orderQuery($config, $input);
		if($ret['trade_state_desc']=='支付成功'){
		 $re2s = $db->query("select * from {$prefix}_prorder where tradeno='$tradeno'");
		 $re2r = $db->getarray($re2s);
		 $out_trade_no=$re2r['tradeno'];
		 $trade_no=$re2r['tradenopay'];
		 $total_amount=$re2r['total_amount'];
		 $ret_url=$root."/mob.php?id=".$re2r['mid'];
		 include_once('payres.php');
		 exit();
		}
	} catch(Exception $e) {
	}
 }
}





$method=$_GET['method'];
$method or die();


$pre_amount=$_GET['pre_amount'];
$WIDsubject=$_GET['WIDsubject'];
$WIDtotal_amount=$_GET['WIDtotal_amount'];
$preid=$_GET['preid'];
$token=$_GET['token'];
if(md5($method.$pre_amount.$WIDsubject.$WIDtotal_amount.$preid.$redis_auth)!=$token) die("ERROR TOKEN");




$_GET['WIDout_trade_no']=$web_trade_no=!isset($_GET['WIDout_trade_no'])?$method.order_num():$_GET['WIDout_trade_no'];
$_GET['WIDbody']=!isset($_GET['WIDbody'])?'暂无商品描述':$_GET['WIDbody'];


$_GET['pre_amount']=!isset($_GET['pre_amount'])?0.02:$_GET['pre_amount'];
$_GET['WIDsubject']=!isset($_GET['WIDsubject'])?'测试支付':$_GET['WIDsubject'];
$_GET['WIDtotal_amount']=!isset($_GET['WIDtotal_amount'])?0.01:$_GET['WIDtotal_amount'];




if(!isset($_GET['code'])) $db->query("UPDATE  {$prefix}_prorder set tradeno='".$_GET['WIDout_trade_no']."',pre_amount='".$_GET['pre_amount']."' where id=$preid");



global $setup,$payment;


if(isMobile()){
 @include_once("$method/mobile/index.php");
}else{
 @include_once("$method/pc/index.php");
}

