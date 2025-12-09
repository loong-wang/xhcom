<?php
include dirname(__FILE__).'/../../lanewechat/lanewechat.php';
use LaneWeChat\Core\UserManage;


$smarty->assign('url', base64_encode(request_uri())); // 记住url，以便返回

function makefile(){

$c=UserManage::getGroupList();
$groups=$c['groups'];

$str_tmp="<?php\r\n"; //得到php的起始符。$str_tmp将累加
$str_tmp.='$group = array (';
$str_end="?>"; //php结束符

while (list ($key, $val) = each ($groups)){
$str_tmp.="'".$key."'=>array('groupid'=>".$val['id'].",'count'=>".$val['count'].",'name'=>'".$val['name']."')";
if($key!=(sizeof($groups)-1)) $str_tmp.=",\r\n";

}

$str_tmp.=");\r\n";

$str_tmp.=$str_end; //加入结束符
//保存文件f
$sf="cachegrou.php"; //文件名
$fp=fopen($sf,"w"); //写方式打开文件
fwrite($fp,$str_tmp); //存入内容
fclose($fp); //关闭文件

}

makefile();
switch($act) {


case 'list':
$c=UserManage::getGroupList();
$groups=$c['groups'];
while (list ($key, $val) = each ($groups)){
$b[] = smarrayall($val);
}
$smarty->assign('b', $b);
break;




case 'createsave':
$group   = $_POST['group']; // 简体标题
UserManage::createGroup($group);
$message = '添加分组成功,正在返回....!';
$jumpurl = 'weixin.php?model=group&act=list'; // 成功后跳转回

		// 跳转
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $jumpurl); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();
break;


case 'edit':
$id    = $_REQUEST['id'];
$smarty->assign('id', $id); // 跳转消息
$url = $_GET['url'];
$smarty->assign('url', $url); // 定义显示url

break;



case 'editsave':
$group   = $_POST['group']; // 简体标题
$id    = $_REQUEST['id'];
UserManage::editGroupName($id, $group);
$message = '修改分组成功,正在返回....!';
$jumpurl = base64_decode($_GET['url']); // 跳转回路径

$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $jumpurl); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit;
break;



case 'delconfirm':
		$id      = $_GET['id'];
		$url     = $_GET['url'];
		$action  = 'weixin.php?model=group&act=del&id='.$id.'&page='.$page.'&url='.$url;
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
UserManage::deleteGroupName($id);
$message = '删除分组成功,正在返回....!';
$jumpurl = base64_decode($_GET['url']); // 跳转回路径

		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();
		
		
break;

}






$smarty->display('weixin/skins/group.html');
?>