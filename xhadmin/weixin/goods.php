<?php
require_once "weixin/wxpayp_init.php";


switch($act) {

case 'list':

$ser = $_GET['ser'];
$perpage = empty($_GET['pe']) ? 20 : $_GET['pe']; // 每页显示记录条数
$smarty->assign('pe', $perpage); // 输出分页
$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据



$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_weixin_goods" )); // 总记录条数
$total   = $tal['total'];

$re1s = $db->query("select * from {$prefix}_weixin_goods order by id desc limit $pbegin,$perpage");
while($re1r = $db->getarray($re1s)) {


$countgoods     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_weixin_payment where product_id=".$re1r['id'])); // 总记录条数
$num= $countgoods['total'];
$re1r['num']=$num;
$re1r['url']="weixin.php?model=goods&act=makeurl&id=".$re1r['id'];
$goods_list_array[] = smarrayall($re1r);
}
$smarty->assign('goods_list_array', $goods_list_array);
$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
$smarty->assign('page', $fpage->show(2)); // 输出分页
$smarty->assign('url', base64_encode($fpage->_get_url($page))); // 记住url，以便返回
break;

case 'ctrl':
$url = $_GET['url'];
$smarty->assign('url', $url); // 定义显示url
$id=$_REQUEST['id'];
if($id>0){
$re1s = $db->query("select * from {$prefix}_weixin_goods where id = '$id'");
$re1r = $db->getarray($re1s);
$editlist = smarrayall($re1r);
$smarty->assign('edit', $editlist); // 定义显示数组
}
break;


case 'ctrlsave':
$id=$_REQUEST['id'];
if($_REQUEST['store']===''){
$_POST['store']="-1";
}else{
$_POST['store']=$_REQUEST['store'];
}




if($id>0){
$condition = 'id='.$id; // 条件
$db->update_list("{$prefix}_weixin_goods", $_POST, $condition, '|title|attach|total_fee|available|store');
$message = '修改商品成功，正在返回.....!';
$jumpurl = base64_decode($_GET['url']); // 成功后跳转回
}else{
$db->insert_list("{$prefix}_weixin_goods", $_POST, '|title|attach|total_fee|available|store');
$message = '新建商品成功，正在返回.....!';
$jumpurl = 'weixin.php?model=goods'; // 成功后跳转回
}


$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $jumpurl); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();
break;

case 'makeurl':
error_reporting(0);
$id= f_int($_GET['id']);
$input = new WxPayUnifiedOrder();
$notify = new NativePay();
$url1 = $notify->GetPrePayUrl($id);
die('<center><img src="'.PAYDIR.'/qrcode.php?data='.urlencode($url1).'" style="width:240px;height:240px;"/><Br><Br>(***右键图片“另存为”***)</center>');
exit;
break;








case 'delconfirm':
$id      = f_int($_GET['id']);
$url     = $_GET['url'];
$re1s    = $db->query("select * from {$prefix}_weixin_goods where id = '$id'");
$re1r    = $db->getarray($re1s);
$action  = 'weixin.php?model=goods&act=del&id='.$id.'&page='.$page.'&url='.$url;
$message = '确认要删除'.$re1r['title'].'吗?(注：商品对应的订单也被删除)';
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('action', $action); // 跳转url
$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
exit();
break;
		
		
case 'del':
		$id      = f_int($_GET['id']);
		$re1s    = $db->query("select * from {$prefix}_weixin_goods where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$message = $re1r['title'].'已经被删除,正在返回!';
		$jumpurl = base64_decode($_GET['url']);
		// 删除操作
		$db->del("delete from {$prefix}_weixin_goods where id='$id'");
		$db->del("delete from {$prefix}_weixin_payment where product_id='$id'");
		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();
break;	
		





}

$smarty->display('weixin/skins/goods.html');
?>