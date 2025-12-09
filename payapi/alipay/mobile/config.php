<?php

if(!function_exists('getAPIURL')){
 require_once('../../../include/config.php');
 require_once('../../../include/db_mysql.php');
 require_once('../../../include/common.inc.php');
 require_once(__DIR__.'/../../functions.php');
}




$config = array (	
		//应用ID,您的APPID。
		'app_id' => $payment['app_id'],

		//商户私钥
		'merchant_private_key' => $payment['merchant_private_key'],
		
		//异步通知地址
		'notify_url' => getAPIURL(__FILE__)."/notify_url.php",
		
		//同步跳转
		'return_url' => getAPIURL(__FILE__)."/return_url.php",

		//编码格式
		'charset' => "UTF-8",

		//签名方式
		'sign_type'=>"RSA2",

		//支付宝网关
		'gatewayUrl' => "https://openapi.alipay.com/gateway.do",

		//支付宝公钥,查看地址：https://openhome.alipay.com/platform/keyManage.htm 对应APPID下的支付宝公钥。
		'alipay_public_key' => $payment['merchant_public_key'],
		
	
);