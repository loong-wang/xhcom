<?php
/**
 * 支付宝配置文件
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author 梨子 http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v4.0 2007-10-31
 */
$partner = $setup['ali_partner']; //合作伙伴ID
$security_code = $setup['ali_code']; //安全检验码
$seller_email = $setup['ali_email']; //卖家邮箱
$_input_charset = "utf-8"; //字符编码格式
$sign_type = "MD5"; //加密方式
$transport = "http";//访问模式,你可以根据自己的服务器是否支持ssl访问而选择http以及https访问模式
$discount = ""; //折扣
$payment_type = 1; // 商品支付类型 1 ＝商品购买 2＝服务购买 3＝网络拍卖 4＝捐赠 5＝邮费补偿 6＝奖金
$show_url = $setup['url'];  //商品相关网站
$logistics_type = "EXPRESS"; //物流类型：VIRTUAL＝虚拟物品 POST＝平邮 EMS＝EMS EXPRESS＝其他快递公司
$logistics_fee = $setup['ali_fee']; //物流费用
$logistics_payment = "SELLER_PAY"; //物流支付类型: SELLER_PAY=卖家支付 BUYER_PAY=买家支付 BUYER_PAY_AFTER_RECEIVE=货到付款
$service = "trade_create_by_buyer"; //交易类型，必填实物交易＝trade_create_by_buyer（需要填写物流） 虚拟物品交易＝create_digital_goods_trade_p 捐赠＝create_donate_trade_p
//$notify_url = "http://www.XXXX/notify_url.php";// 异步返回地址
//$return_url = "http://www.XXXX/return_url.php"; //同步返回地址
?>