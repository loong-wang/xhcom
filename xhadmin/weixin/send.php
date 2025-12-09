<?php
include dirname(__FILE__).'/../../lanewechat/lanewechat.php';
use LaneWeChat\Core\UserManage;
use LaneWeChat\Core\AdvancedBroadcast;
use LaneWeChat\Core\Media;

$content="";



//$content.="欢迎加我们，";
//$content.=" \n";
//$content.="欢迎加我们<a href='http://www.020jt.net'>点击这里</a>";
//
//$content.=" \n\n";
//
//
//$content.="欢迎加我们，";
//$content.=" \n";
//$content.="<a href='http://www.020jt.net'>点击这里</a>";


//$c=AdvancedBroadcast::previewTextByGroup("oVGezjoqk4vb6EU726lx3RC-rkjw", $content);
//print_r($c);
//$errcode=$c['errcode'];
//if(empty($errcode)){
//$message='已经发送预览到指定微信号，如效果肯定，可以<a href="weixin.php?model=send&act=sentNewsByGroup&id='.$id.'&media_id='.$media_id.'&url='.$url.'&groupid='.$groupid.'&istoall='.$istoall.'&openid='.$openid.'">点击这里</a>，进行群发';
//}else{
//$message="预览失败，错误代码为：".$c['errcode']."，提示为：".$c['errmsg']."，请重试..";
//}



$smarty->assign('url', base64_encode(request_uri())); // 记住url，以便返回

function DeleteHtml($str) 
{ 
$str = trim($str); 
//$str = strip_tags($str,""); 
$str = preg_replace("/\t/","",$str); 
$str = preg_replace("/\r\n/","",$str); 
$str = preg_replace("/\r/","",$str); 
$str = preg_replace("/\n/","",$str); 
$str = preg_replace("/ /"," ",$str); 
return trim($str); 
}
//AdvancedBroadcast::previewTextByGroup("oelbjv5ZOUF6I1jHAcY9RIKn5iP8","adf");
//$c=AdvancedBroadcast::sentTextByGroup("2", "Abcd", $isToAll=true);


switch($act) {


case 'stroy':
$re1s = $db->query("select * from {$prefix}_weixin_sender where  msg_id!='' order by msg_id desc");

while($re1r = $db->getarray($re1s)) {
if($re1r['msgtype']=='mpnews') $re1r['msgtype']='图文';
if($re1r['msgtype']=='text') $re1r['msgtype']='文本';
if($re1r['msgtype']=='voice') $re1r['msgtype']='语音';
if($re1r['msgtype']=='music') $re1r['msgtype']='音乐';
if($re1r['msgtype']=='image') $re1r['msgtype']='图片';
if($re1r['msgtype']=='video') $re1r['msgtype']='视频';
if($re1r['msgtype']=='wxcard') $re1r['msgtype']='卡券';

$re1r['time']=date("Y-m-d",$re1r['time']);

if($re1r['media_id']){
$re0s = $db->query("select title from {$prefix}_weixin_article where media_id='".$re1r['media_id']."' order by compositor asc limit 0,1");
$re0r = $db->getarray($re0s);
if($re0r['title']){
$re1r['content']="封面标题：".$re0r['title'];
}else{
$re1r['content']="图文可能被修改或删除";
}
}

$article_list_array[] = smarrayall($re1r);
}

$smarty->assign('rec_list', $article_list_array);
break;


case 'result':
$msg_id=$_REQUEST['msg_id'];
$c=AdvancedBroadcast::getStatus($msg_id);

$msg_status=$c['msg_status'];

if($msg_status){
$db->query(" update {$prefix}_weixin_sender set result='".$msg_status."' where msg_id='".$msg_id."'");
die($msg_status);
}else{
die("错误信息:<Br>".$c['errmsg']);
}

break;


case 'statu':
$msg_id   = $_GET['msg_id'];
$sql="select * from {$prefix}_weixin_sender where msg_id ='".$msg_id ."' order by time desc";
$re1s = $db->query($sql);
$re1r = $db->getarray($re1s);
die($re1r['message']);

break;

case 'reviewword':
$content=$_REQUEST['content'];
$openid   = $_GET['openid'];
$groupid   = $_GET['groupid'];
$istoall   = $_GET['istoall'];
$media_id   = $_GET['media_id'];
$url   = $_GET['url'];



$oldcontent=$content;

$content=str_replace("<br>","\n",$content);
$content=str_replace("<p>","",$content);
$content=str_replace("</p>","\n\n",$content);
$content=rtrim($content, "\n");

$c=AdvancedBroadcast::previewTextByGroup($openid, $content);

$errcode=$c['errcode'];
if(empty($errcode)){

$db->query("INSERT INTO {$prefix}_weixin_sender set msgtype='text', content ='".$oldcontent."'");
$id=$db->getid();
$message='已经发送预览到指定微信号，如效果肯定，可以<a href="weixin.php?model=send&act=sentTextByGroup&id='.$id.'&url='.$url.'&groupid='.$groupid.'&istoall='.$istoall.'&openid='.$openid.'">点击这里</a>，进行群发';
}else{
$message="预览失败，错误代码为：".$c['errcode']."，提示为：".$c['errmsg']."，请重试..";
}
die($message);
break;

case 'review':
$id   = $_GET['id'];
$openid   = $_GET['openid'];
$groupid   = $_GET['groupid'];
$istoall   = $_GET['istoall'];
$media_id   = $_GET['media_id'];
$url   = $_GET['url'];
$c=AdvancedBroadcast::previewNewsByGroup($openid, $media_id);
$errcode=$c['errcode'];
if(empty($errcode)){
$message='已经发送预览到指定微信号，如效果肯定，可以<a href="weixin.php?model=send&act=sentNewsByGroup&id='.$id.'&media_id='.$media_id.'&url='.$url.'&groupid='.$groupid.'&istoall='.$istoall.'&openid='.$openid.'">点击这里</a>，进行群发';
}else{
$message="预览失败，错误代码为：".$c['errcode']."，提示为：".$c['errmsg']."，请重试..";
}
die($message);
break;


case 'check':
$test_account   = DeleteHtml(mysql_real_escape_string($_REQUEST['test_account']));
$sql="select * from {$prefix}_weixin_user where nickname='".$test_account."'";
$re1s = $db->query($sql);
$re1r = $db->getarray($re1s);
die($re1r['openid']);
break;

case 'search':
$keyword   = DeleteHtml(mysql_real_escape_string($_REQUEST['keyword'])); // 关键字转义
$sql="select * from {$prefix}_weixin_user where nickname like '%".$keyword."%' limit 0,20";
$re1s = $db->query($sql);

$c='{"error":0,"content":"<ol>';
while($re1r = $db->getarray($re1s)) {
$c=$c."<li onmouseout='javascript:suggestOut(this);' onmouseover='javascript:suggestOver(this);' onclick='javascript:form_submit(this);'><span class='suggest-key'>".$re1r['nickname']."<\/span><\/li>";
}

$c=$c.'<\/ol>"}';
echo $c;
exit();
break;



case 'step2':
$groupid   = $_POST['groupid'];
$istoall   = $_POST['istoall'];
$type   = $_POST['type'];
$openid   = $_POST['openid'];
$smarty->assign('groupid', $groupid);
$smarty->assign('istoall', $istoall);
$smarty->assign('type', $type);
$smarty->assign('openid', $openid);

if($type=="picword"){
		$perpage = empty($_GET['pe']) ? 21 : $_GET['pe']; // 每页显示记录条数
		$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
		$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据


        $tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_weixin_article where media_id!='' and did=0")); // 总记录条数
        $total   = $tal['total'];
        $re1s = $db->query("select * from {$prefix}_weixin_article where  media_id!='' and did=0 order by id desc limit $pbegin,$perpage");

		
		while($re1r = $db->getarray($re1s)) {
		$d = 0;
		if($re1r['pic']) $re1r['pic']=$root."/upload/system/".$re1r['pic'];
		 $re2s = $db->query("select * from {$prefix}_weixin_article where did={$re1r['id']} order by compositor asc");
			while($re2r = $db->getarray($re2s)) {
			 if($re2r['pic']) $re2r['pic']=$root."/upload/system/".$re2r['pic'];
			 $re1r['dlist'][$d]= smarrayall($re2r);
			 $d++;
			}
			
		
			$article_list_array[] = smarrayall($re1r);
		}

		$smarty->assign('article_list_array', $article_list_array);
}

if($type=="word"){
$re1s = $db->query("select * from {$prefix}_weixin_short order by id desc");
while($re1r = $db->getarray($re1s)) {
$re1r['short']=str_replace('"',"'",$re1r['short']);
$re1r['short']=DeleteHtml($re1r['short']);
$article_list_array[] = smarrayall($re1r);
}
$smarty->assign('article_list_array', $article_list_array);
}

break;



case 'sentNewsByGroup':
$id   = $_GET['id'];
$openid   = $_GET['openid'];
$groupid   = $_GET['groupid'];
$istoall   = false;

if($groupid=='-1') $istoall = true;


$media_id   = $_GET['media_id'];
$url   = $_GET['url'];


$c=AdvancedBroadcast::sentNewsByGroup($groupid, $media_id, $istoall);
$errcode=$c['errcode'];
if(empty($errcode)){
$msg_id=$c['msg_id'];

$db->query("INSERT INTO {$prefix}_weixin_sender set msg_id='".$msg_id."', msgtype='mpnews', time='".time()."', media_id ='".$media_id."'");




$message="群发成功，正在返回";
}else{
$message="群发失败，错误代码为：".$c['errcode']."，提示为：".$c['errmsg'];
}
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', "weixin.php?model=send"); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();
break;



case 'sentTextByGroup':
$id   = $_GET['id'];
$openid   = $_GET['openid'];
$groupid   = $_GET['groupid'];
$istoall   = false;

if($groupid=='-1') $istoall = true;

$url   = $_GET['url'];
$jumpurl = base64_decode($_GET['url']); // 跳转回路径
$re1s = $db->query("select content from {$prefix}_weixin_sender where id=$id");
$re1r = $db->getarray($re1s);

$content=$re1r['content'];
$content=str_replace("<br><br>"," \n\n",$content);

$c=AdvancedBroadcast::sentTextByGroup($groupid, $content, $istoall);
$errcode=$c['errcode'];
if(empty($errcode)){
$msg_id=$c['msg_id'];
$db->query("UPDATE {$prefix}_weixin_sender SET time='".time()."' ,msg_id ='".$msg_id."' where id=$id");
$message="群发成功，正在返回";
}else{
$message="群发失败，错误代码为：".$c['errcode']."，提示为：".$c['errmsg'];
}
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', 'weixin.php?model=send'); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();


break;


}



$smarty->display('weixin/skins/send.html');
//Array ( [errcode] => 0 [errmsg] => send job submission success [msg_id] => 413442906 ) 
?>