<?php
require_once "weixin/wxpayp_init.php";
switch($act) {


case 'list':

		// - 输出编辑列表
		$re1s = $db->query("select * from {$prefix}_weixin_setup where id = 1");
		$re1r = $db->getarray($re1s);
		if(empty($re1r['paymen_key'])) $re1r['paymen_key']=md5(md5($root));
		$editlist = smarrayall($re1r);
		$smarty->assign('edit', $editlist); // 定义显示数组
break;

case 'save':
$id   = 1;
$condition = 'id='.$id; // 条件
$db->update_list("{$prefix}_weixin_setup", $_POST, $condition, '|mchid|paymen_key');
$message = '接口设置成功,正在返回....!';
$jumpurl = $_SERVER['HTTP_REFERER']; // 成功后跳转回
		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();
		break;

}

$smarty->display('weixin/skins/wxpay.html');
?>