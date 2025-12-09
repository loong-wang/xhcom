<?php
include dirname(__FILE__).'/../../lanewechat/lanewechat.php';
use LaneWeChat\Core\UserManage;


$smarty->assign('url', base64_encode(request_uri())); // 记住url，以便返回

switch($act) {


case 'list':


		// - 参数设置
		$ser = $_GET['ser'];
		$perpage = empty($_GET['pe']) ? 20 : $_GET['pe']; // 每页显示记录条数
		$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
		$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据


		if($ser == 1) {
		
			$ss        = $_GET['ss']; // 搜索字段

			$smarty->assign('ss', $ss);
			$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_weixin_short where short LIKE '%$ss%' or  keyer LIKE '%$ss%' or  url LIKE '%$ss%'")); // 总记录条数
			$total   = $tal['total'];
			$re1s = $db->query("select * from {$prefix}_weixin_short where short LIKE '%$ss%'  or  keyer LIKE '%$ss%' or  url LIKE '%$ss%' order by id desc limit $pbegin,$perpage");
		}else{
			$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_weixin_short")); // 总记录条数
			$total   = $tal['total'];
			$re1s = $db->query("select * from {$prefix}_weixin_short order by id desc limit $pbegin,$perpage");
		}
		// - 输出列表

		
		while($re1r = $db->getarray($re1s)) {
$re2s = $db->query("select * from {$prefix}_weixin_onclick where type='short' and tid = ".$re1r['id']." order by time desc limit 0,1");
$re2r = $db->getarray($re2s);
$re1r['ctrler']=$re2r['ctrler'];


		
			$short_list_array[] = smarrayall($re1r);
		}
		$smarty->assign('short_list_array', $short_list_array);

		// - 分页

		$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
		$smarty->assign('page', $fpage->show(2)); // 输出分页
		$smarty->assign('url', base64_encode($fpage->_get_url($page))); // 记住url，以便返回
		
		
		
break;




case 'createsave':
$short   = $_POST['short']; // 简体标题
$keyer   = $_POST['keyer']; // 简体标题
$url   = $_POST['url']; // 简体标题


$db->insert_list("{$prefix}_weixin_short", $_POST, '|short|keyer|url');





ctlr($_REQUEST['ctrlid'],'short',$db->getid());





$message="添加短语成功，正在返回.";
$jumpurl='weixin.php?model=short';

		// 跳转
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $jumpurl); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();
break;


case 'edit':


$id    = $_REQUEST['id'];
$re1s = $db->query("select * from {$prefix}_weixin_short where id = ".$id);
$re1r = $db->getarray($re1s);


$re2s = $db->query("select * from {$prefix}_weixin_onclick where tid = $id order by time desc limit 0,1");
$re2r = $db->getarray($re2s);
$re1r['ctrler']=$re2r['ctrler'];
$re1r['ctrlid']=$re2r['id'];



$editlist = smarrayall($re1r);
$smarty->assign('edit', $editlist); // 定义显示数组
$smarty->assign('id', $id); // 定义显示url
$url = $_GET['url'];
$smarty->assign('url', $url); // 定义显示url



break;



case 'editsave':



$short   = $_POST['short']; // 简体标题
$keyer   = $_POST['keyer']; // 简体标题
$url   = $_POST['url']; // 简体标题



$id    = $_REQUEST['id'];
$condition    = 'id='.$id; // 条件
$db->update_list("{$prefix}_weixin_short", $_POST, $condition, '|short|keyer|url');


ctlr($_REQUEST['ctrlid'],'short',$id);


$message="修改短语成功，正在返回.";
$jumpurl='weixin.php?model=short';


$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $jumpurl); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit;
break;



case 'delconfirm':
		$id      = $_GET['id'];
		$url     = $_GET['url'];
		$action  = 'weixin.php?model=short&act=del&id='.$id.'&page='.$page.'&url='.$url;
		$message = '确认要删除吗？';
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('action', $action); // 跳转url
		$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
		exit();
break;


case 'del':
		$id      = $_GET['id'];
		$jumpurl = base64_decode($_GET['url']);

		// 删除操作
$db->del("delete from {$prefix}_weixin_short where id='$id'");
$message = '删除短语成功,正在返回....!';
$jumpurl = base64_decode($_GET['url']); // 跳转回路径
		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();
		
		
break;

}






$smarty->display('weixin/skins/short.html');
?>