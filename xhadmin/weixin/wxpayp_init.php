<?php
require_once dirname(__FILE__)."/../../wxpay/lib/WxPay.Api.php";
require_once dirname(__FILE__).'/../../wxpay/payment/WxPay.NativePay.php';
require_once dirname(__FILE__).'/../../wxpay/payment/log.php';
$logHandler= new CLogFileHandler(dirname(__FILE__)."/../../wxpay/logs/".date('Y-m-d').'.log');
$log = Log::Init($logHandler, 15);
?>