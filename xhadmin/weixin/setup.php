<?php

switch($act) {
case 'clearall':
$db->query("TRUNCATE TABLE {$prefix}_weixin_article");
$db->query("TRUNCATE TABLE {$prefix}_weixin_dialog");
$db->query("TRUNCATE TABLE {$prefix}_weixin_goods");
$db->query("TRUNCATE TABLE {$prefix}_weixin_menu");
$db->query("TRUNCATE TABLE {$prefix}_weixin_onclick");
$db->query("TRUNCATE TABLE {$prefix}_weixin_payment");
$db->query("TRUNCATE TABLE {$prefix}_weixin_sender");
$db->query("TRUNCATE TABLE {$prefix}_weixin_short");
$db->query("TRUNCATE TABLE {$prefix}_weixin_user");
$db->query("TRUNCATE TABLE {$prefix}_weixin_resource");
$db->query("TRUNCATE TABLE {$prefix}_weixin_setup");
$_POST['id']  = 1;
$db->insert_list("{$prefix}_weixin_setup", $_POST, '|id');



for($i=1;$i<=19;$i++){
$_POST['id']  = $i;
$db->insert_list("{$prefix}_weixin_menu", $_POST, '|id');
}


@unlink("access_token");
@unlink("cachegrou.php");
$message = '已成功初始化数据,正在返回....!';
$jumpurl = $_SERVER['HTTP_REFERER']; // 成功后跳转回
// 跳转
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $jumpurl); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();
		
		
break;


case 'rebuit':

@unlink("access_token");

$message = '已经修复成功,正在返回....!';
$jumpurl = $_SERVER['HTTP_REFERER']; // 成功后跳转回
// 跳转
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $jumpurl); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');

exit();
break;

	case 'list':

		// - 输出编辑列表
		$re1s = $db->query("select * from {$prefix}_weixin_setup where id = 1");
		$re1r = $db->getarray($re1s);
		$editlist = smarrayall($re1r);
		$smarty->assign('edit', $editlist); // 定义显示数组


		break;

	case 'setupsave':
		// - 安全检查、变量设置
		$id   = 1;
$condition = 'id='.$id; // 条件
$db->update_list("{$prefix}_weixin_setup", $_POST, $condition, '|wechat_url|wechat_token|encoding_aes_key|wechat_appid|wechat_appsecret|status');
$message = '绑定设置已经成功,正在返回....!';
$jumpurl = $_SERVER['HTTP_REFERER']; // 成功后跳转回
		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();
		break;

}

$smarty->display('weixin/skins/setup.html');
?>