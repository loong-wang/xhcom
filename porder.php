<?php
session_start();
/**
 * 前台关于我们页面主文件
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author 梨子 http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v4.0 2007-06-10
 */

require_once('include/config.php');             // 调用配置文件
require_once('include/db_mysql.php');           // 调用数据库类
require_once('include/common.inc.php');         // 调用公共配置文件
require_once('include/smarty_con.php');         // 调用smarty文件
require_once('include/function.php');           // 调用基本函数库
require_once('include/page.class.php');         // 调用分页类

require_once('include/include_default.php');    // 调用默认固定标签
require_once('include/include_top.php');        // 调用头部标签

//require_once('include/include_contact.php');    // 调用联系我们标签
//require_once('include/include_down.php');       // 调用下载标签签
//require_once('include/include_news.php');       // 调用新闻标签
//require_once('include/include_person.php');     // 调用诚聘英才标签
//require_once('include/include_product.php');    // 调用产品标签
//require_once('include/include_resource.php');   // 调用资源标签
//require_once('include/include_vote.php');       // 调用投票标签
//require_once('include/include_blog.php');       // 调用博客标签

/**
 +-------------------------------------------------------------------
 * 主体处理程序
 +-------------------------------------------------------------------
 */ 
 
 
 if (version_compare( phpversion(), "5.0.0", ">=")) {
include("include/auth/AuthCode.class.php5"); // 调用验证码类
} else {
include("include/auth/AuthCode.class.php"); // 调用验证码类
}
$auth_code_obj = new AuthCode();
$code      = $_REQUEST['code'];



$allow=array("dz","jb","ts","hs","pr");
$act=$_GET['act'];
$smarty->assign('act', $act);
in_array($act,$allow) or die('ERROR');


$title=array("dz"=>"号码定制","jb"=>"举报有奖","ts"=>"投诉建议","hs"=>"靓号回收","pr"=>"号码预约");
$smarty->assign('title', $title[$act]);

if($_POST){

if($act=='dz'){
$name=trim($_POST['name']);
$phone=trim($_POST['phone']);
$order_province=trim($_POST['order_province']);
$order_city=trim($_POST['order_city']);
$qq=trim($_POST['qq']);
$request=trim($_POST['request']);
$remark=trim($_POST['remark']);


$ret['status']=0;

$onlycity=array("110000","310000","120000","500000");
if(in_array($order_province,$onlycity)){}else{
 if(!$order_city) {$ret['msg']="请选择城市";exit(json_encode($ret));}
}

if(!$name) {$ret['msg']="请输入真实姓名";exit(json_encode($ret));}
if(!$phone) {$ret['msg']="请输入联系电话";exit(json_encode($ret));}
if(!$order_province) {$ret['msg']="请选择省份";exit(json_encode($ret));}
if(!$request) {$ret['msg']="请输入定制要求，如尾部8888";exit(json_encode($ret));}

$prcity='';
if($order_city>0) $addsql=" or id=$order_city ";
$re1s = $db->query("select * from {$prefix}_citys where id=$order_province $addsql order by id asc");
while($re1r = $db->getarray($re1s)) {
 $prcity=$prcity.$re1r['text'];
}
$_POST['pandc']=$prcity;
$_POST['name']=$name;
$_POST['telphone']=$phone;
$_POST['qq']=$qq;
$_POST['request']=$request;
$_POST['remark']=$remark;
$_POST['addtime']=time();
$db->insert_list("{$prefix}_dzorder", $_POST, '|pandc|name|telphone|qq|address|request|remark|addtime');
$ret['status']=1;
$ret['msg']="已成功提交，我们将会尽快为您找到你所需要的或类似的号码！";
exit(json_encode($ret));
exit();
}








if($act=='jb'){
$name=trim($_POST['name']);
$wechat=trim($_POST['wechat']);
$phone=trim($_POST['phone']);
$remark=trim($_POST['remark']);
$ret['status']=0;
if(!$name) {$ret['msg']="请输入客服微信名称";exit(json_encode($ret));}
if(!$wechat) {$ret['msg']="请输入客服联系电话或微信号";exit(json_encode($ret));}
if(!$phone) {$ret['msg']="请输入您的电话号码";exit(json_encode($ret));}
if(!$remark) {$ret['msg']="请输入事件描述";exit(json_encode($ret));}

$_POST['name']=$name;
$_POST['wechat']=$wechat;
$_POST['phone']=$phone;
$_POST['remark']=$remark;
$_POST['addtime']=time();


$db->insert_list("{$prefix}_jborder", $_POST, '|name|wechat|phone|remark|addtime');
$ret['status']=1;
$ret['msg']="已成功提交，举报人信息我司将严格保密，绝不泄露！";
exit(json_encode($ret));
exit();
}




if($act=='ts'){
$name=trim($_POST['name']);
$remark=trim($_POST['remark']);
$request=trim($_POST['request']);
$contact=trim($_POST['contact']);
$ret['status']=0;
if(!$name) {$ret['msg']="请输入购买的业务员";exit(json_encode($ret));}
if(!$remark) {$ret['msg']="请输入投诉内容或建议";exit(json_encode($ret));}
if(!$request) {$ret['msg']="请输入您的诉求";exit(json_encode($ret));}
if(!$contact) {$ret['msg']="请留下您的联系方式";exit(json_encode($ret));}

$_POST['name']=$name;
$_POST['remark']=$remark;
$_POST['request']=$request;
$_POST['contact']=$contact;
$_POST['addtime']=time();


$db->insert_list("{$prefix}_tsorder", $_POST, '|name|remark|request|contact|addtime');
$ret['status']=1;
$ret['msg']="已成功提交，我们将在看到后的第一时间处理问题！";
exit(json_encode($ret));
exit();
}


if($act=='hs'){
$mobile=trim($_POST['mobile']);
$dixiao=trim($_POST['dixiao']);
$price=trim($_POST['price']);
$phone=trim($_POST['phone']);
$remark=trim($_POST['remark']);
$ret['status']=0;

if(!$mobile) {$ret['msg']="请输入您要出售的号码";exit(json_encode($ret));}
if(!$phone) {$ret['msg']="请输入您的真实的电话";exit(json_encode($ret));}


$_POST['mobile']=$mobile;
$_POST['dixiao']=$dixiao;
$_POST['price']=$price;
$_POST['phone']=$phone;
$_POST['remark']=$remark;
$_POST['addtime']=time();


$db->insert_list("{$prefix}_hsorder", $_POST, '|mobile|dixiao|price|phone|remark|addtime');
$ret['status']=1;
$ret['msg']="已成功提交，我们将在看到后的第一时间处理问题！";
exit(json_encode($ret));
exit();
}





if($act=='pr'){
$name=trim($_POST['name']);
$mobile=trim($_POST['mobile']);
$price=trim($_POST['price']);
$mid=trim($_POST['mid']);


$phone=trim($_POST['phone']);
$order_province=trim($_POST['order_province']);
$order_city=trim($_POST['order_city']);
$address=trim($_POST['address']);
$remark=trim($_POST['remark']);
$form=trim($_POST['form']);
$method=trim($_POST['method']);

$paymethod=trim($_POST['paymethod']);

$ret['status']=0;


if ($auth_code_obj->validate($code, false)) {}else{
  $ret['msg']="验证码不正确，请重试。";exit(json_encode($ret));
}



if(!$mobile) {$ret['msg']="参数出错了。";exit(json_encode($ret));}

$onlycity=array("110000","310000","120000","500000");
if(in_array($order_province,$onlycity)){}else{
 if(!$order_city) {$ret['msg']="请选择城市";exit(json_encode($ret));}
}

if(!$name) {$ret['msg']="请输入真实姓名";exit(json_encode($ret));}
if(!$phone) {$ret['msg']="请输入联系电话";exit(json_encode($ret));}
if(!$order_province) {$ret['msg']="请选择省份";exit(json_encode($ret));}
if(!$address) {$ret['msg']="请输入详细地址";exit(json_encode($ret));}

if($payment['open'] and empty($method) and empty($_POST['face'])) {$ret['msg']="请选择支付方式";exit(json_encode($ret));}


$prcity='';
if($order_city>0) $addsql=" or id=$order_city ";
$re1s = $db->query("select * from {$prefix}_citys where id=$order_province $addsql order by id asc");
while($re1r = $db->getarray($re1s)) {
 $prcity=$prcity.$re1r['text'];
}




$_POST['name']=$name;
$_POST['mobile']=$mobile;
$_POST['price']=$price;
$_POST['mid']=$mid;
$_POST['phone']=$phone;
$_POST['address']=$prcity.$address;
$_POST['remark']=$remark;
$_POST['form']=$form;
$_POST['addtime']=time();


$listmob=explode("<Br>",$_POST['mobile']);
$listmob=array_filter($listmob);

foreach($listmob as $key => $val){
 mysql_query("update {$prefix}_mobiles set issale=1 where mobile='".trim($val)."'");
}




$db->insert_list("{$prefix}_prorder", $_POST, '|name|mobile|price|mid|phone|address|remark|form|addtime|paymethod');
$ret['status']=1;

if($payment['open'] and empty($_POST['face'])){
 $money=HELPER::payCalc($_POST['price'],$payment['percent'],$payment['maxpay']);
 
 
 $WIDtotal_amount=$money;
 $WIDsubject="号码：".$_POST['mobile']."订单支付";
 $preid=$db->getid();
 $token=md5($method.$money.$WIDsubject.$WIDtotal_amount.$preid.$redis_auth);
 $ret['link']=$root."/payapi/index.php?method=".$method."&pre_amount=$money&WIDsubject=$WIDsubject&WIDtotal_amount=".$WIDtotal_amount."&preid=$preid&token=$token";
 $ret['msg']="恭喜你预定成功，请进行订单支付！";
}else{
 $ret['msg']="恭喜你预定成功，电话客服会尽快联系您办理！";
}



session_destroy();


exit(json_encode($ret));
exit();
}






}


$smarty->display($disk.'/'.'skins/'.$skins.$app.'/porder.html');


?>