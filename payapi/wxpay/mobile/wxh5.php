<?php

namespace weixinpayApp;


require_once __DIR__."/../lib/WxPay.Api.php";
require_once __DIR__."/wechatH5Pay.php";
require_once __DIR__."/../WxPay.Config.php";
require_once __DIR__.'/../log.php';


class wxh5{
    //$data 金额和订单号
    public function wxh5Request($data){
	    $_GET['WIDtotal_amount']=$_GET['WIDtotal_amount']*100;
	    $_GET['WIDtotal_amount']=intval($_GET['WIDtotal_amount']); 
        $appid = $GLOBALS['payment']['wechat_appid'];
        $mch_id = $GLOBALS['payment']['wxmerchantid'];//商户号
        $key = $GLOBALS['payment']['wxkey'];//商户key
        $notify_url = getAPIURL(WXNOT)."/notify.php";//回调地址
        $wechatAppPay = new \wechatAppPay($appid, $mch_id, $notify_url, $key);
        $params['body'] = $_GET['WIDsubject'];                       //商品描述
        $params['out_trade_no'] = $_GET['WIDout_trade_no'];    //自定义的订单号
        $params['total_fee'] = $_GET['WIDtotal_amount'];                       //订单金额 只能为整数 单位为分
        $params['trade_type'] = 'MWEB';                   //交易类型 JSAPI | NATIVE | APP | WAP 
		$redirect_url=$GLOBALS['root'].'/payapi/index.php?tradeno='.$_GET['WIDout_trade_no'].'&token='.md5(KEYINNER.$_GET['WIDout_trade_no']);
		$redirect_url=urlencode($redirect_url);
        $params['scene_info'] = '{"h5_info": {"type":"Wap","wap_url": "'.$redirect_url.'","wap_name": "支付订金"}}';
        $result = $wechatAppPay->unifiedOrder( $params );
        $url = $result['mweb_url']."&redirect_url=".$redirect_url;//redirect_url 是支付完成后返回的页面
        return $url;
    }
}

$n=new wxh5();

header('Location: ' . $n->wxh5Request()); 