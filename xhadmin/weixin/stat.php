<?php
require_once "weixin/wxpayp_init.php";

$authback=@$_COOKIE['authback'];
$smarty->assign('authback', $authback); // 跳转消息
switch($act) {


case 'list':
$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_weixin_payment where trade_state!=''")); // 总记录条数
$total   = $tal['total'];
$smarty->assign('total', $total);


$stat     = $db->getarray($db->query("SELECT sum(total_fee) as total_fee from {$prefix}_weixin_payment where trade_state!=''"));
$total_fee   = $stat['total_fee'];
$smarty->assign('total_fee', $total_fee); // 输出分页

$starttime=mktime(0, 0 , 0,date("m")-1,1,date("Y"));
$endtime=mktime(23,59,59,date("m") ,0,date("Y"));

$stat     = $db->getarray($db->query("SELECT sum(total_fee) as total_fee_last from {$prefix}_weixin_payment where pay_time>=$starttime and pay_time<=$endtime"));
$total_fee_last   = $stat['total_fee_last'];
$smarty->assign('total_fee_last', $total_fee_last); // 输出分页


$dateb=array();
$menb=array();
$numb=array();



for ($i=1; $i<=7;$i++) {

$edtime=strtotime(date('Y-m-d 23:59:59', strtotime('-'.$i.' days')));
$sttime=strtotime(date('Y-m-d 00:00:00', strtotime('-'.$i.' days')));

$dateb[$i-1]=date('m/d', strtotime('-'.$i.' days'));



$stat     = $db->getarray($db->query("SELECT sum(total_fee) as total_fee_last from {$prefix}_weixin_payment where pay_time>=$sttime and pay_time<=$edtime"));
$total_fee_last   = $stat['total_fee_last'];
$total_fee_last=empty($total_fee_last)?0:$total_fee_last;
$menb[$i-1]=$total_fee_last;

$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_weixin_payment where pay_time>=$sttime and pay_time<=$edtime")); // 总记录条数
$total   = $tal['total'];
$total=empty($total)?0:$total;
$numb[$i-1]=$total;

}
$smarty->assign('dateb', $dateb);
$smarty->assign('menb', $menb);
sort($menb);$smarty->assign('menb_max', 2*$menb[count($menb)-1]);

$smarty->assign('numb', $numb);
sort($numb);$smarty->assign('numb_max', 2*$numb[count($numb)-1]);
break;
}

$sql="select pa.product_id ,COUNT(*) as total,gs.title,gs.id from {$prefix}_weixin_payment pa,{$prefix}_weixin_goods gs where gs.id=pa.product_id and pa.product_id>0 group by pa.product_id order by total desc limit 0,10";
$re1s=$db->query($sql);
while($re1r = $db->getarray($re1s)) {
$buy_more[] = smarrayall($re1r);
}
$smarty->assign('buy_more', $buy_more);




$sql="select pa.product_id ,sum(cash_fee) as cash_fee_last,gs.title,gs.id from {$prefix}_weixin_payment pa,{$prefix}_weixin_goods gs where gs.id=pa.product_id and pa.product_id>0 group by pa.product_id order by cash_fee_last desc limit 0,10";
$re1s=$db->query($sql);
while($re1r = $db->getarray($re1s)) {
$bit_more[] = smarrayall($re1r);
}
$smarty->assign('bit_more', $bit_more);


$smarty->display('weixin/skins/stat.html');
?>