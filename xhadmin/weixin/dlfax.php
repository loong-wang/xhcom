<?php
require_once "weixin/wxpayp_init.php";
switch($act) {
case 'list':
break;
case 'download':
header("Content-Type:application/force-download");
header("Content-Disposition:attachment;filename=".$_REQUEST["bill_date"].".txt");

if(isset($_REQUEST["bill_date"]) && $_REQUEST["bill_date"] != ""){
	$bill_date = $_REQUEST["bill_date"];
    $bill_type = $_REQUEST["bill_type"];
	$input = new WxPayDownloadBill();
	$input->SetBill_date($bill_date);
	$input->SetBill_type($bill_type);
	$file = WxPayApi::downloadBill($input);
	echo $file;
	//TODO 对账单文件处理
    exit(0);
}
exit;
break;
}
$smarty->display('weixin/skins/dlfax.html');
?>