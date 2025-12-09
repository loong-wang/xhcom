<?php
require_once "weixin/wxpayp_init.php";


function export_csv($filename,$data)   
    {   
        header("Content-type:text/csv");   
        header("Content-Disposition:attachment;filename=".$filename);   
        header('Cache-Control:must-revalidate,post-check=0,pre-check=0');   
        header('Expires:0');   
        header('Pragma:public');   
        echo $data;
		exit();
}  


function sql(){
$timelimit='';
if($_GET['stime'] and $_GET['etime']){
$timelimit=" and pay_time >=".strtotime($_GET['stime']." 00:00:00")." and pay_time <= ".strtotime($_GET['etime']." 23:59:59");
}

$mineylimit='';
if($_GET['min_money']>0){$mineylimit.=" and total_fee >=".$_GET['min_money'];}
if($_GET['max_money']>0){$mineylimit.=" and total_fee <=".$_GET['max_money'];}

$keysql='';
if($_GET['ss']){
$ss=$_GET['ss'];
$keysql.=" and (out_trade_no='$ss' or transaction_id='$ss' or title LIKE '%$ss%' or  attach LIKE '%$ss%')";
}


$statesql='';
if($_GET['trade_state']){
$statesql.=" and trade_state='".$_GET['trade_state']."'";
}

return $timelimit.$mineylimit.$keysql.$statesql;
}


switch($act) {

case 'list':
$qst=$_SERVER['QUERY_STRING'];
$qst=$_SERVER['SCRIPT_NAME']."?".$qst;
$smarty->assign('qst', $qst);
$product_id=empty($_REQUEST['product_id'])?0:$_REQUEST['product_id'];
if($product_id<0){
$psql="product_id>0";
}else{
$psql="product_id=$product_id";
}

$smarty->assign('product_id', $product_id);
$querysql=sql();


	// - 参数设置
		$ser = $_GET['ser'];
		$perpage = empty($_GET['pe']) ? 20 : $_GET['pe']; // 每页显示记录条数
		$smarty->assign('pe', $perpage); // 输出分页
		$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
		$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据


$output= $_GET['output']; 
if($output){
$str = "订单标题,备注,支付方式,支付金额,币种,商户订单号,订单金额,交易状态,支付时间,微信支付单号,退款金额\n";
$str = iconv('utf-8','gb2312',$str);
$re1s = $db->query("select * from {$prefix}_weixin_payment where $psql $querysql order by id asc");
while($re1r = $db->getarray($re1s)) {
$title = iconv('utf-8','gb2312',$re1r['title']);
$attach = iconv('utf-8','gb2312',$re1r['attach']);
$bank_type = iconv('utf-8','gb2312',$re1r['bank_type']);
$cash_fee = iconv('utf-8','gb2312',$re1r['cash_fee']);
$fee_type = iconv('utf-8','gb2312',$re1r['fee_type']);
$out_trade_no = $re1r['out_trade_no']."\t";
$total_fee = iconv('utf-8','gb2312',$re1r['total_fee']);
if($re1r['trade_state']=='SUCCESS') $re1r['trade_state']='买家已支付';
if($re1r['trade_state']=='FAIL') $re1r['trade_state']='支付失败';
if($re1r['trade_state']=='REFUND_ALL') $re1r['trade_state']='全额退款';
if($re1r['trade_state']=='REFUND_SOME') $re1r['trade_state']='部分退款';
$trade_state = iconv('utf-8','gb2312',$re1r['trade_state']);
$pay_time = date("Y-m-d H:i",$re1r['pay_time']);
$transaction_id = $re1r['transaction_id']."\t";
$refund_fee = iconv('utf-8','gb2312',$re1r['refund_fee']);
$str .= $title.",".$attach.",".$bank_type.",".$cash_fee.",".$fee_type.",".$out_trade_no.",".$total_fee.",".$trade_state.",".$pay_time.",".$transaction_id.",".$refund_fee.","."\n";
}
$filename = '订单支付数据导出表.csv'; //设置文件名   
export_csv($filename,$str); //导出 
}

$delall= $_GET['delall']; 
if($delall){
$db->del("delete from {$prefix}_weixin_payment where trade_state='' and time_end>0 and time_end<".time());
$message='过期订单删除成功！';
$jumpurl = $_SERVER['HTTP_REFERER'];
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $jumpurl); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();
}

$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_weixin_payment where $psql $querysql" )); // 总记录条数
$total   = $tal['total'];
$stat     = $db->getarray($db->query("SELECT sum(total_fee) as total_fee,sum(cash_fee) as cash_fee,sum(refund_fee) as refund_fee from {$prefix}_weixin_payment where $psql $querysql")); // 总记录条数
$smarty->assign('stat', $stat); // 输出分页
$re1s = $db->query("select * from {$prefix}_weixin_payment where $psql $querysql order by id desc limit $pbegin,$perpage");
while($re1r = $db->getarray($re1s)) {
$re1r['status']= 'normal';
if($re1r['time_end'] < time()) $re1r['status']= 'passby';
if($re1r['trade_state']=='SUCCESS') $re1r['status']= 'paid';
if($re1r['trade_state']=='REFUND_ALL') $re1r['status']= 'refund_all';
if($re1r['trade_state']=='REFUND_SOME') $re1r['status']= 'refund_some';

$re1r['url']= ROOTDIR."/weixin.php?model=order&act=makeurl&title={$re1r['title']}&attach={$re1r['attach']}&out_trade_no={$re1r['out_trade_no']}&total_fee={$re1r['total_fee']}&time_start={$re1r['time_start']}&time_end={$re1r['time_end']}";
$payment_list_array[] = smarrayall($re1r);
}
$smarty->assign('payment_list_array', $payment_list_array);
$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
$smarty->assign('page', $fpage->show(2)); // 输出分页
$smarty->assign('url', base64_encode($fpage->_get_url($page))); // 记住url，以便返回

if($product_id!=0){
$re1s = $db->query("select * from {$prefix}_weixin_goods order by id desc");
while($re1r = $db->getarray($re1s)) {
$goods_list_array[] = smarrayall($re1r);
}
$smarty->assign('goods_list_array', $goods_list_array);


if($product_id>0){
$re1s = $db->query("select * from {$prefix}_weixin_goods where id=$product_id");
$re1r = $db->getarray($re1s);
$view = smarrayall($re1r);
$smarty->assign('view', $view);
}

if($_GET['viewnew']){
$fileurl="../ordercache.php";
$fp=fopen($fileurl,"w");
fputs($fp,0);
fclose($fp);
}

}



break;


case 'makeurl':
error_reporting(0);
$input = new WxPayUnifiedOrder();
$notify = new NativePay();

$title=$_REQUEST['title'];
$attach=$_REQUEST['attach'];
$out_trade_no=$_REQUEST['out_trade_no'];
$total_fee=$_REQUEST['total_fee'];
$time_start=$_REQUEST['time_start'];
$time_end=$_REQUEST['time_end'];

$input->SetBody($title);
$input->SetAttach($attach);
$input->SetOut_trade_no($out_trade_no);
$input->SetTotal_fee($total_fee*100);
$input->SetTime_start(date("YmdHis",$time_start));
$input->SetTime_expire(date("YmdHis",$time_end));
$input->SetGoods_tag("");
$input->SetNotify_url(PAYDIR."/notify.php");
$input->SetTrade_type("NATIVE");
$input->SetProduct_id();
$result = $notify->GetPayUrl($input);
if($result['err_code']) die('<center>出错了<Br>错误代码：'.$result['err_code'].'<Br>错误提示：'.$result['err_code_des'].'</center>');

if($result['return_msg']!='OK') die('<center>出错了<Br>错误提示：'.$result['return_msg'].'</center>');


$url2 = $result["code_url"];
die('<center><img src="'.PAYDIR.'/qrcode.php?data='.urlencode($url2).'" style="width:240px;height:240px;"/><Br><Br>(***右键图片“另存为”***)</center>');



break;



case 'createsave':

$_POST['out_trade_no']=WxPayConfig::MCHID.date("YmdHis");
$_POST['time_start']=strtotime($_POST['time_start']);
$_POST['time_end']=$_POST['time_start']+7200;
$db->insert_list("{$prefix}_weixin_payment", $_POST, '|title|attach|total_fee|out_trade_no|time_start|time_end');

$message = '订单二维码生成成功，请在有效时段内进行支付....!';
$jumpurl = 'weixin.php?model=order'; // 成功后跳转回
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $jumpurl); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();
break;

case 'update':
$id=$_REQUEST['id'];
$condition = 'id='.$id; // 条件
$_POST['time_start']=time();
$_POST['time_end']=$_POST['time_start']+7200;
$db->update_list("{$prefix}_weixin_payment", $_POST, $condition, '|time_start|time_end');

$message = '支付有效期已经更新，正在返回....!';
$jumpurl = base64_decode($_GET['url']); // 跳转回路径
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $jumpurl); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();
break;

case 'newstatus':
$id      = f_int($_GET['id']);
$re1s    = $db->query("select * from {$prefix}_weixin_payment where id = '$id'");
$re1r    = $db->getarray($re1s);
if($re1r['trade_state']){
die('ok');
}else{
die('no');
}
break;



case 'infor':
$id      = f_int($_GET['id']);
$re1s    = $db->query("select * from {$prefix}_weixin_payment where id = '$id'");
$re1r    = $db->getarray($re1s);
if($re1r['trade_type']=='JSAPI') $re1r['trade_type']='公众号支付';
if($re1r['trade_type']=='NATIVE') $re1r['trade_type']='扫码支付';
if($re1r['trade_type']=='APP') $re1r['trade_type']='APP支付';
if($re1r['is_subscribe']=='Y'){
 $re1r['is_subscribe']='已关注';
}else{
 $re1r['is_subscribe']='未关注';
}
if($re1r['trade_state']=='SUCCESS') $re1r['trade_state']='买家已支付';
if($re1r['trade_state']=='FAIL') $re1r['trade_state']='支付失败';
if($re1r['trade_state']=='REFUND_ALL') $re1r['trade_state']='全额退款';
if($re1r['trade_state']=='REFUND_SOME') $re1r['trade_state']='部分退款';
$re1r['pay_time']=date("Y-m-d H:s",$re1r['pay_time']);
$payment_info = smarrayall($re1r);
$smarty->assign('payment_info', $payment_info); // 跳转消息
break;



case 'refund':
$transaction_id= f_int($_GET['transaction_id']);

$transaction_id = $_REQUEST["transaction_id"];
$input = new WxPayRefundQuery();
$input->SetTransaction_id($transaction_id);
$b=WxPayApi::refundQuery($input);

$datalist['cash_fee']=$b['cash_fee']/100;
$datalist['out_trade_no']=$b['out_trade_no'];
$datalist['refund_count']=$b['refund_count'];
$datalist['refund_fee']=$b['refund_fee']/100;
$datalist['total_fee']=$b['total_fee']/100;
$datalist['transaction_id']=$b['transaction_id'];

$smarty->assign('datalist', $datalist);




$arraylist=array();
$i=0;
while($b["out_refund_no_$i"]){
$arraylist[$i]['out_refund_no']=$b["out_refund_no_$i"];
$arraylist[$i]['refund_channel']=$b["refund_channel_$i"];
if($arraylist[$i]['refund_channel']=='ORIGINAL') $arraylist[$i]['refund_channel']='原路退回';

$arraylist[$i]['refund_fee']=$b["refund_fee_$i"]/100;
$arraylist[$i]['refund_id']=$b["refund_id_$i"];
$arraylist[$i]['refund_recv_accout']=$b["refund_recv_accout_$i"];
$arraylist[$i]['refund_status']=$b["refund_status_$i"];

if($arraylist[$i]['refund_status']=='SUCCESS') $arraylist[$i]['refund_status']='退款成功';
if($arraylist[$i]['refund_status']=='PROCESSING') $arraylist[$i]['refund_status']='系统退款中';

$i++;
}
$smarty->assign('arraylist', $arraylist);

break;




case 'delconfirm':
		$id      = f_int($_GET['id']);
		$url     = $_GET['url'];
		$re1s    = $db->query("select * from {$prefix}_weixin_payment where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$action  = 'weixin.php?model=order&act=del&id='.$id.'&page='.$page.'&url='.$url;
		$message = '确认要删除'.$re1r['title'].'吗';
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('action', $action); // 跳转url
		$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
		exit();
break;
		
		
case 'del':
		$id      = f_int($_GET['id']);
		$re1s    = $db->query("select * from {$prefix}_weixin_payment where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$message = $re1r['title'].'已经被删除,正在返回!';
		$jumpurl = base64_decode($_GET['url']);
		// 删除操作
		$db->del("delete from {$prefix}_weixin_payment where id='$id'");
		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();
break;	
		





}

$smarty->display('weixin/skins/order.html');
?>