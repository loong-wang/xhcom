<?php
ini_set('date.timezone','Asia/Shanghai');
error_reporting(E_ERROR);

require_once "../lib/WxPay.Api.php";
require_once '../lib/WxPay.Notify.php';
require_once 'log.php';
require_once '../lib/mysql.lib.php';









//初始化日志
$logHandler= new CLogFileHandler("../logs/".date('Y-m-d').'.log');
$log = Log::Init($logHandler, 15);


class PayNotifyCallBack extends WxPayNotify
{
	//查询订单
	public function Queryorder($transaction_id)
	{
		$input = new WxPayOrderQuery();
		$input->SetTransaction_id($transaction_id);
		$result = WxPayApi::orderQuery($input);
//Log::DEBUG("查询订单:" . json_encode($result));
		if(array_key_exists("return_code", $result)
			&& array_key_exists("result_code", $result)
			&& $result["return_code"] == "SUCCESS"
			&& $result["result_code"] == "SUCCESS")
		{
		
$result['cash_fee']=intval($result['cash_fee'])/100;
$str=$result['time_end'];
$result['pay_time']=strtotime(substr($str,0,4)."-".substr($str,4,2)."-".substr($str,6,2)." ".substr($str,8,2).":".substr($str,10,2).":".substr($str,12,2));
$re1s = Mysql::query("select * from ".PREFIX."_weixin_payment where out_trade_no='".$result['out_trade_no']."'");
$re1r = Mysql::getarray($re1s);
if($re1r){
Mysql::query("UPDATE ".PREFIX."_weixin_payment SET bank_type = '".$result['bank_type']."',cash_fee = '".$result['cash_fee']."',fee_type = '".$result['fee_type']."',is_subscribe = '".$result['is_subscribe']."',openid = '".$result['openid']."',trade_state = '".$result['trade_state']."',trade_type = '".$result['trade_type']."',pay_time = '".$result['pay_time']."',transaction_id = '".$result['transaction_id']."' WHERE out_trade_no = '".$result['out_trade_no']."'");
}else{
$result['total_fee']=intval($result['total_fee'])/100;
$re0s = Mysql::query("select id,title,attach,store from ".PREFIX."_weixin_goods where id='".$result['attach']."'");
$re0r = Mysql::getarray($re0s);
$id=$re0r['id'];
$title=$re0r['title'];
$attach=empty($re0r['attach'])?'商品下单':$re0r['attach'];
$store=$re0r['store'];

Mysql::query("INSERT INTO ".PREFIX."_weixin_payment (title,attach,bank_type,cash_fee,fee_type,is_subscribe,openid,out_trade_no,total_fee,trade_state,trade_type,pay_time,transaction_id,product_id) values('".$title."','".$attach."','".$result['bank_type']."','".$result['cash_fee']."','".$result['fee_type']."','".$result['is_subscribe']."','".$result['openid']."','".$result['out_trade_no']."','".$result['total_fee']."','".$result['trade_state']."','".$result['trade_type']."','".$result['pay_time']."','".$result['transaction_id']."','".$id."')");

$fileurl="../../ordercache.php";
if(file_exists($fileurl)){
$fp=fopen($fileurl,"r");
$counter=fgets($fp,9);
if(empty($counter)){
$counter=1;
}else{
$counter++;
}
fclose($fp);
}
$fp=fopen($fileurl,"w");
fputs($fp,$counter);
fclose($fp);

if($store>0){
Mysql::query("UPDATE ".PREFIX."_weixin_goods SET store = store-1 where id='".$result['attach']."'");
}
}




			return true;
		}
		return false;
	}
	
	//重写回调处理函数
	public function NotifyProcess($data, &$msg)
	{
	//Log::DEBUG("支付成功:" . json_encode($data));
		$notfiyOutput = array();
		
		if(!array_key_exists("transaction_id", $data)){
			$msg = "输入参数不正确";
			return false;
		}
		//查询订单，判断订单真实性
		$query=$this->Queryorder($data["transaction_id"]);
		if(!$query){
			$msg = "订单查询失败";
			return false;
		}
		
//Log::DEBUG("call back:" . $data['transaction_id']);
return true;
	}
}

//Log::DEBUG("begin notifyssss");
$notify = new PayNotifyCallBack();
$notify->Handle(false);
