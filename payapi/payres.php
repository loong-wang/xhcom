<!DOCTYPE html><head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<script src="http://apps.bdimg.com/libs/jquery/1.6.4/jquery.js"></script>
<link href="http://libs.baidu.com/bootstrap/3.0.3/css/bootstrap.css" rel="stylesheet">
<script src="http://libs.baidu.com/bootstrap/3.0.3/js/bootstrap.js"></script>
</head>

<style>
div.payedDiv{
	border: 1px solid #D4D4D4;
	max-width: 1013px;
	margin: 10px auto 20px auto;
}
div.payedTextDiv{
	height: 61px;
	background-color: #ECFFDC;
	padding: 17px 0px 0px 25px;
}
div.payedTextDiv span{
	font-weight: bold;
	font-size: 14px;
	margin-left: 10px;
}
div.payedAddressInfo{
	padding: 26px 35px;
}
div.payedAddressInfo li{
	background-image:url(<?php echo $root;?>/payapi/img/li_dot.png);
	background-repeat: no-repeat;
	background-color: transparent;
	background-attachment: scroll;
	background-position: 0px 13px;
	list-style-type: none;
	color: #333333;
	padding-left: 15px;
	padding-top: 5px;
}
span.payedInfoPrice{
	color: #B10000;
	font-weight: bold;
	font-size: 14px;
	font-family: arial;
}
div.paedCheckLinkDiv{
	margin-left: 38px;
}
a.payedCheckLink{
	color: #2D8CBA;
}
a.payedCheckLink:hover{
	color: #2D8CBA;
	text-decoration: underline;
}
div.payedSeperateLine{
	border-top: 1px dotted #D4D4D4;
	margin: 0px 31px;
}
div.warningDiv{
	margin: 23px 45px;
	color:black;
}
body{
	font-size: 12px;
	font-family: Arial;
}
.boldWord{
	font-weight: bold;
}
.redColor{
	color: #C40000;
}
</style>
<div class="payedDiv">

<?php
 if($url2){
?>


	<div class="payedTextDiv">
		<img src="<?php echo $root;?>/payapi/img/payPending.png">
		<span>请打开微信，扫描以下二维码进行支付。</span> 
	</div>
	<div class="payedAddressInfo">
	 <center>
	  <img src="wxpay/qrcode.php?data=<?php echo urlencode($url2);?>" width="350" height="350"  /><Br />
<span class="redColor boldWord" style="font-size:2em;">支付金额：&yen; <?php echo $_GET['WIDtotal_amount'];?> 元</span>
<br /><br />
请在 <span class="redColor boldWord timeBar " data="600"></span> 内完成支付 (过期将自动刷新二维码，且旧的二维码失效)
	 </center>
	</div>
	
<script src="countdown.js"></script>
<script type="text/javascript">
	$(function(){
		$(".timeBar").each(function () {
			$(this).countdownsync({
				dayTag: "",
				hourTag: "",
				minTag: "<label class='tt mm dib vam'>00</label><span>分</span>",
				secTag: "<label class='tt ss dib vam'>00</label><span>秒</span>",
				dayClass: ".dd",
				hourClass: ".hh",
				minClass: ".mm",
				secClass: ".ss",
				isDefault: false,
				showTemp:1

			}, function () {
			    getRoll(1);
			});
		});
	});


function getRoll(force){
 htmlobj=$.ajax({url:"?web_trade_no=<?php echo $web_trade_no;?>",async:false});
 if(htmlobj.responseText) {
   location.href=htmlobj.responseText;
 }else{
   if(force==1) location.reload();
 }

}


function timeInt(){ 
getRoll(0);
}setInterval("timeInt()",3000);



</script>

<?php
}else{
?>

	<div class="payedTextDiv">
		<img src="<?php echo $root;?>/payapi/img/paySuccess.png">
		<span>您已成功付款</span> 
	</div>
	<div class="payedAddressInfo">
		<ul>
			<li>系统订单号： <?php echo $out_trade_no;?></li>
			<li>支付交易号： <?php echo $trade_no;?></li>
			<li>实付款：<span class="payedInfoPrice">￥<?php echo $total_amount;?></span></li>
		</ul>
		<div class="paedCheckLinkDiv">
			您可以
			<a href="<?php echo $root;?>" class="payedCheckLink">返回网站首页</a>
			<a href="<?php echo $ret_url;?>" class="payedCheckLink">查看已支付的宝贝</a>
		</div>
	</div>

<?php
}
?>


	
	
	
	
	<div class="payedSeperateLine">
	</div>
	<div class="warningDiv">
		<img src="<?php echo $root;?>/payapi/img/warning.png">
		<b>安全提醒：</b>下单后，<span class="redColor boldWord">用QQ或微信给您发送链接办理退款的都是骗子！</span>系统不存在系统升级，订单异常等问题，谨防假冒客服电话诈骗！
	</div>
</div>

