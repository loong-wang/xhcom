<?php
include dirname(__FILE__).'/../../lanewechat/lanewechat.php';
use LaneWeChat\Core\CustomService;


$smarty->assign('url', base64_encode(request_uri())); // 记住url，以便返回

define("PASSWORD",md5("03111204"));

switch($act) {

case 'list':
$servicelist=CustomService::getAccountList();
foreach($servicelist['kf_list'] as $key=>$value){
$list[$key]['kf_account']=$value['kf_account'];
$list[$key]['kf_headimgurl']=$value['kf_headimgurl'];
$list[$key]['kf_id']=$value['kf_id'];
$list[$key]['kf_nick']=$value['kf_nick'];
$list[$key]['kf_wx']=$value['kf_wx'];
$list[$key]['invite_wx']=$value['invite_wx'];
$list[$key]['invite_expire_time']=$value['invite_expire_time'];
$list[$key]['invite_status']=$value['invite_status'];
}
$smarty->assign('list', $list);

break;




case 'delconfirm':
		$kfAccount      = $_GET['kfAccount'];
		$nickname     = $_GET['nickname'];
		$action  = 'weixin.php?model=service&act=del&kfAccount='.$kfAccount.'&nickname='.$nickname.'&page='.$page.'&url='.$url;
		$message = '确认要删除'.$nickname.'吗？';
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('action', $action); // 跳转url
		$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
		exit();
break;

case 'del':
$kfAccount    = $_GET['kfAccount'];
$nickname     = $_GET['nickname'];
$res=CustomService::delAccount($kfAccount, $nickname, PASSWORD);
$message=mistake($res);
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', "weixin.php?model=service"); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();



break;


case 'banging':
$id=$_GET['id'];
$kfAccount=$_GET['kfAccount'];
$invite_wx=$_GET['invite_wx'];



$res=CustomService::bingAccount($kfAccount, $invite_wx);
$message=mistake($res);
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', "weixin.php?model=service"); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();
break;

case 'ctrl':
$id=$_GET['id'];
$edit['kfAccount']=$_GET['kfAccount'];
$edit['nickname']=$_GET['nickname'];
$edit['kf_headimgurl']=$_GET['kf_headimgurl'];
$smarty->assign('edit', $edit);
$smarty->assign('id', $id);
break;



case 'control':
			$id=$_POST['id'];
			$upload = new UploadFile();
			$up = 1; // 上传状态 1 成功 0 失败
			$upload->maxSize  = -1 ; // 设置上传文件大小
			$upload->allowExts  = array('jpg'); // 设置上传文件类型
			$upload->savePath =  '../upload/system/'; // 设置附件上传目录
			$upload->saveRule =  'create_guid'; // 上传文件命名规则

			// - 执行上传操作
			if (!$upload->upload()) { // 捕获上传异常
				if ($upload->nerror!=4) { // 上传文件如果不为空
					$up = 0; // 上传状态 1 成功 0 失败
				}
			} else {
				$uploadList = $upload->getUploadFileInfo();	// 取得成功上传的文件信息
			}

			if($up == 1) { // 如果上传成功

$kfAccount      = $_POST['kfAccount'];
$nickname     = $_POST['nickname'];





if(empty($id)){
$res=CustomService::addAccount($kfAccount, $nickname, PASSWORD);
}else{
$res=CustomService::editAccount($kfAccount, $nickname, PASSWORD);
}


if($_POST['kf_headimgurl']){
$imagePath=realpath('../upload/system/'.$_POST['kf_headimgurl']);
$respic=CustomService::setAccountImage($kfAccount, $imagePath);
$message=mistake($respic)."<Br>";
}


$message.=mistake($res);

$jumpurl="weixin.php?model=service&act=list";

}else{
$message = $upload->getErrorMsg();
$jumpurl="weixin.php?model=service&act=list";
}
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $jumpurl); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();
break;

}






$smarty->display('weixin/skins/service.html');
?>