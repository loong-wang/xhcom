<?php
include dirname(__FILE__).'/../../lanewechat/lanewechat.php';
use LaneWeChat\Core\UserManage;
use LaneWeChat\Core\Media;

$smarty->assign('url', base64_encode(request_uri())); // 记住url，以便返回

function showcontent(){
global $re1r,$root;
if($re1r['msgtype']=='text'){
$re1r['content']="<div class='word'>".qqface_convert_html($re1r['content'])."</div>";
}
if($re1r['msgtype']=='location'){
$re1r['content']="<div class='word'>【用户已应用定位，标记为】：".qqface_convert_html($re1r['content'])."</div>";
}
if($re1r['msgtype']=='image'){
$re1r['content']="<div class='word'><a target='_blank' href='".$re1r['content']."'><img src='http://read.html5.qq.com/image?src=forum&q=5&r=0&imgflag=7&imageUrl=".$re1r['content']."'></a></div>";
}
if($re1r['msgtype']=='voice'){
$newfile=substr(md5($re1r['content']),-12).".mp3";
$newdir="media/mp3/".$newfile;
if(!file_exists($newdir)){
$amr=$root.'/'.ADMINURL.'/media.php?msgtype='.$re1r['msgtype'].'&id='.$re1r['content'];//你amr文件路
$file=  base64_encode(base64_encode($amr));//对文件路径进行base64加密
$back=file_get_contents("http://api.yizhancms.com/video/index.php?i=1&f=$file");
$result=(array)json_decode($back);//接口返回status和f’’参数,f为转换后mp3的文件路径:
copy($result['f'],$newdir);//把接口返回的mp3文件重命名为new.mp3保存到当目录
}
$re1r['content']='<div><audio src="'.$newdir.'" preload="auto"></audio></div>';

}
if($re1r['msgtype']=='video' or $re1r['msgtype']=='shortvideo'){


$newfile=substr(md5($re1r['content']),-12).".jpg";
$newdir="media/pic/".$newfile;
if(!file_exists($newdir)){
$thumb=$root."/".ADMINURL."/media.php?msgtype=thumb&id=".$re1r['thumbmediaid'];
file_put_contents($newdir,$thumb);
}





$re1r['content']="<div><div style='width:480px; margin:0;'><video id='example_video_".$re1r['id']."' class='video-js vjs-default-skin' controls preload='none' width='480' height='360' poster='".$newdir."' data-setup='{}'><source src='".$root."/".ADMINURL."/media.php?msgtype=image&id=".$re1r['content']."' type='video/mp4' /><track kind='captions' src='demo.captions.vtt' srclang='en' label='English'></track><!-- Tracks need an ending tag thanks to IE9 --><track kind='subtitles' src='demo.captions.vtt' srclang='en' label='English'></track><!-- Tracks need an ending tag thanks to IE9 --></video></div></div>";
}
}


switch($act) {


case 'list':


		// - 参数设置
		$ser = $_GET['ser'];
		$perpage = empty($_GET['pe']) ? 20 : $_GET['pe']; // 每页显示记录条数
		$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
		$groupid    = empty($_GET['groupid']) ? '-1' : $_GET['groupid']; // 当页页数
		$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据

$start_time=strtotime(date("Y-m-d",time()));
		if($ser == 1) {
			$groupid       = $_GET['groupid']; // 目录id
			$stime     = $_GET['stime']; // 开始时间
			$etime     = $_GET['etime']; // 结束时间
            $smarty->assign('stime', $stime);
			$smarty->assign('etime', $etime);
            $stime = strtotime($stime);
			$etime = strtotime($etime) + 24*3600;
			$ss        = $_GET['ss']; // 搜索字段
if($ss) $nkna=" and nickname LIKE '%$ss%' ";
			if($groupid>=0){
			$gidsql=" groupid=$groupid and ";
			}
			$smarty->assign('groupid', $groupid);
			$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_weixin_user where $gidsql (subscribe_time >= $stime and subscribe_time <= $etime) and nickname LIKE '%$ss%'")); // 总记录条数
			$total   = $tal['total'];
			$re1s = $db->query("select u.*,(select COUNT(*) from {$prefix}_weixin_query q where isdel=0 and u.id=q.wid and q.addtime >".$start_time.") as used,(select COUNT(*) from {$prefix}_weixin_query d where isdel=1 and u.id=d.wid and d.addtime >".$start_time.") as useddel from {$prefix}_weixin_user  u  where  $gidsql  (subscribe_time >= $stime and subscribe_time <= $etime) $nkna order by lasttime desc,subscribe_time desc limit $pbegin,$perpage");
		}else{
            $stime   = (date("Y")-10)."-".date("m-d"); // 开始时间
			$etime   = date("Y-m-d"); // 结束时间
			$smarty->assign('stime', $stime);
			$smarty->assign('etime', $etime);
			$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_weixin_user")); // 总记录条数
			$total   = $tal['total'];
			$re1s = $db->query("select u.*,(select COUNT(*) from {$prefix}_weixin_query q where isdel=0 and u.id=q.wid and q.addtime >".$start_time.") as used,(select COUNT(*) from {$prefix}_weixin_query d where isdel=1 and u.id=d.wid and d.addtime >".$start_time.") as useddel from {$prefix}_weixin_user u order by u.lasttime desc,u.subscribe_time desc limit $pbegin,$perpage");






		}
		// - 输出列表

		
		while($re1r = $db->getarray($re1s)) {
		$nonetal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_weixin_dialog where isread=0 and openid='".$re1r['openid']."'")); // 总记录条数
		$nonetaltotal   = $nonetal['total'];
		$re1r['nonetaltotal']=$nonetaltotal;
		$re1r['subscribe_time']=date("Y-m-d H:i:s",$re1r['subscribe_time']);
			$user_list_array[] = smarrayall($re1r);
		}
		$smarty->assign('user_list_array', $user_list_array);

		// - 分页
$smarty->assign('total', $total); // 输出分页
		$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
		$smarty->assign('page', $fpage->show(2)); // 输出分页
		$smarty->assign('url', base64_encode($fpage->_get_url($page))); // 记住url，以便返回



break;


case 'history':
$actdel=$_GET['actdel'];
$wid=$_GET['id'];
		$perpage = empty($_GET['pe']) ? 50 : $_GET['pe']; // 每页显示记录条数
		$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
		$groupid    = empty($_GET['groupid']) ? '-1' : $_GET['groupid']; // 当页页数
		$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据


$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_weixin_query where isdel=".$actdel." and wid=$wid")); // 总记录条数
$total   = $tal['total'];
$re1s = $db->query("select * from {$prefix}_weixin_query where isdel=".$actdel." and wid=$wid order by addtime desc limit $pbegin,$perpage");

		// - 输出列表

		
		while($re1r = $db->getarray($re1s)) {
			$history_list_array[] = smarrayall($re1r);
		}
		$smarty->assign('history_list_array', $history_list_array);
		
				// - 分页
$smarty->assign('total', $total); // 输出分页
		$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
		$smarty->assign('page', $fpage->show(2)); // 输出分页
		$smarty->assign('url', base64_encode($fpage->_get_url($page))); // 记住url，以便返回
		
		
$jumpurl = base64_decode($_GET['url']); // 跳转回路径
$smarty->assign('jumpurl', $jumpurl); // 输出分页

break;
case 'create':
$returnarray=array();
function allfans($next_openId=''){
global $returnarray;
$c=UserManage::getFansList($next_openId='');
$returnarray = array_merge($returnarray, $c['data']['openid']);
$total=$c['total'];
$count=$c['count'];
$next_openid=$c['next_openid'];
if($total>10000 and $count==10000) allfans($next_openid);
return $returnarray;
}

$allfans=allfans();
//$db->query("truncate table php_weixin_user");
while (list ($key, $val) = each ($allfans)){
$user=UserManage::getUserInfo($val);
$_POST['subscribe']=$user['subscribe'];
$_POST['openid']=$user['openid'];
$_POST['nickname']=$user['nickname'];
$_POST['sex']=$user['sex'];
$_POST['language']=$user['language'];
$_POST['city']=$user['city'];
$_POST['province']=$user['province'];
$_POST['country']=$user['country'];
$_POST['headimgurl']=$user['headimgurl'];
$_POST['subscribe_time']=$user['subscribe_time'];
$_POST['unionid']=$user['unionid'];
$_POST['remark']=unicode2utf8($user['remark']);
$_POST['groupid']=$user['groupid'];

$db->query("INSERT INTO {$prefix}_weixin_user (`subscribe`,`openid`,`nickname`,`sex`,`language`,`city`,`province`,`country`,`headimgurl`,`subscribe_time`,`unionid`,`remark`,`groupid`) VALUES ('".$_POST['subscribe']."','".$_POST['openid']."','".$_POST['nickname']."','".$_POST['sex']."','".$_POST['language']."','".$_POST['city']."','".$_POST['province']."','".$_POST['country']."','".$_POST['headimgurl']."','".$_POST['subscribe_time']."','".$_POST['unionid']."','".$_POST['remark']."','".$_POST['groupid']."') ON DUPLICATE KEY UPDATE subscribe='".$_POST['subscribe']."',nickname='".$_POST['nickname']."',sex='".$_POST['sex']."',language='".$_POST['language']."',city='".$_POST['city']."',province='".$_POST['province']."',country='".$_POST['country']."',headimgurl='".$_POST['headimgurl']."',subscribe_time='".$_POST['subscribe_time']."',unionid='".$_POST['unionid']."',remark='".$_POST['remark']."',groupid='".$_POST['groupid']."'");
//$db->insert_list("{$prefix}_weixin_user", $_POST, '|subscribe|openid|nickname|sex|language|city|province|country|headimgurl|subscribe_time|unionid|remark|groupid');
}
$message="会员拉取成功，正在返回.";
$jumpurl=$_SERVER['HTTP_REFERER'];
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $jumpurl); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();
break;

case 'edit':
$id    = $_REQUEST['id'];
$re1s = $db->query("select * from {$prefix}_weixin_user where id = ".$id);
$re1r = $db->getarray($re1s);
$editlist = smarrayall($re1r);
$smarty->assign('edit', $editlist); // 定义显示数组
$smarty->assign('id', $id); // 定义显示url
$url = $_GET['url'];
$smarty->assign('url', $url); // 定义显示url
break;



case 'editsave':
$id    = $_REQUEST['id'];
$openid    = $_REQUEST['openid'];
$groupid    = $_REQUEST['groupid'];
$remark    = $_REQUEST['remark'];
UserManage::editUserGroup($openid, $groupid);
UserManage::setRemark($openid, $remark);
$condition    = 'id='.$id; // 条件
$db->update_list("{$prefix}_weixin_user", $_POST, $condition, '|remark|groupid|nums|delnums');
$message = '编辑用户成功,正在返回....!';
$jumpurl = base64_decode($_GET['url']); // 跳转回路径
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $jumpurl); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit;
break;


case 'auth':
$id    = $_REQUEST['id'];
$condition    = 'id='.$id; // 条件
$checkmob= $_REQUEST['checkmob'];

$db->query("update {$prefix}_weixin_user set checkmob=".$checkmob." where id = ".$id);
$message = '权限处理成功,正在返回....!';
$jumpurl = base64_decode($_GET['url']); // 跳转回路径
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $jumpurl); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit;
break;

case 'dialog':
$id    = $_REQUEST['id'];
$re1s = $db->query("select * from {$prefix}_weixin_user where id = ".$id);
$re1r = $db->getarray($re1s);
$headimgurl=$re1r['headimgurl'];
$smarty->assign('headimgurl', $headimgurl); // 定义显示url

$nickname=$re1r['nickname'];
$smarty->assign('nickname', $nickname);

$openid=$re1r['openid'];

$re1s = $db->query("select * from {$prefix}_weixin_dialog where openid='".$openid."' or toopenid='".$openid."' order by time asc limit 0,200");
while($re1r = $db->getarray($re1s)) {
showcontent();
$dialog_list[] = smarrayall($re1r);
}
$smarty->assign('dialog_list', $dialog_list);
$db->query(" update {$prefix}_weixin_dialog set isread=1 where openid='".$openid."'");
$backurl = base64_decode($_GET['url']);
$smarty->assign('backurl', $backurl); // 定义显示url
$smarty->assign('url', $url); // 定义显示url
$smarty->assign('openid', $openid); // 定义显示url
break;


case 'ajax':
$openid    = $_REQUEST['openid'];
$re1s = $db->query("select * from {$prefix}_weixin_user where openid ='".$openid."'");
$re1r = $db->getarray($re1s);
$headimgurl=$re1r['headimgurl'];
$smarty->assign('headimgurl', $headimgurl); // 定义显示url
$re1s = $db->query("select * from {$prefix}_weixin_dialog where openid='".$openid."' and isread=0 order by time asc");
while($re1r = $db->getarray($re1s)) {
showcontent();
$ajax_list[] = smarrayall($re1r);
}
$smarty->assign('ajax_list', $ajax_list); // 定义显示url
$db->query(" update {$prefix}_weixin_dialog set isread=1 where openid='".$openid."'");
$smarty->display('weixin/skins/dialog.html');
exit();
break;


case 'submit':
$string=$_POST['content'];
if($string){
$pattern = '/<img src="\/include\/kindeditor\/plugins\/emoticons\/images\/(\d+).gif" alt="" border="0" \/>/e';
$replacement = 'kac(${1})';
$_POST['content']=preg_replace($pattern,$replacement,$string);
$_POST['time']=time();
$_POST['toopenid']=$_REQUEST['openid'];
$_POST['msgtype']='text';
$db->insert_list("{$prefix}_weixin_dialog", $_POST, '|content|time|toopenid|msgtype');

$id=$db->getid();
$re1s = $db->query("select * from {$prefix}_weixin_dialog where id=".$id);
$re1r = $db->getarray($re1s);
showcontent();
echo '<li class="copythat"><img src="images/wechat.png" />'.$re1r['content']."</li>";
}
exit();
break;


case 'media':
header('Content-type: audio/amr');
$mediaId=$_GET['id'];
echo Media::download($mediaId);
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


$smarty->assign('groupid', $groupid); // 跳转消息


$smarty->display('weixin/skins/user.html');
?>