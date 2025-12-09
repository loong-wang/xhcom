<?php
include dirname(__FILE__).'/../../lanewechat/lanewechat.php';
use LaneWeChat\Core\CountManage;


function DeleteHtml($str) 
{ 
$str = trim($str); 
$str = strip_tags($str,""); 
$str = ereg_replace("\t","",$str); 
$str = ereg_replace("\r\n","",$str); 
$str = ereg_replace("\r","",$str); 
$str = ereg_replace("\n","",$str); 
$str = ereg_replace(" "," ",$str); 
return trim($str); 
}
function restext($type,$id){
global $prefix,$db;
if($type=="dir"){
$re1s = $db->query("select * from {$prefix}_product_dir where id=$id");
$text="点击链接目录->";
}
if($type=="article"){
$re1s = $db->query("select * from {$prefix}_product where id=$id");
$text="点击链接文章->";
}

if($type=="tuwen"){
$re1s = $db->query("select * from {$prefix}_weixin_article where id=$id");
$text="展示图文列表->";
}

if($type=="short"){
$re1s = $db->query("select * from {$prefix}_weixin_short where id=$id");
$text="展示短词->";
}
$re1r = $db->getarray($re1s);
return $text.'"'.$re1r['cn_title'].$re1r['title'].$re1r['keyer'].'"';
}



$smarty->assign('url', base64_encode(request_uri())); // 记住url，以便返回

$menuid=$_REQUEST['menuid'];
$smarty->assign('menuid', $menuid);

switch($act) {

case 'list':
for($i=1;$i<=19;$i++){
$edit="edit".$i;
$re1s = $db->query("select * from {$prefix}_weixin_menu where id = ".$i);
$re1r = $db->getarray($re1s);
if($re1r['type'] and $re1r['inner_id']) $re1r['content']=restext($re1r['type'],$re1r['inner_id']);
$$edit = smarrayall($re1r);
$smarty->assign("$edit", $$edit);
}
break;

case 'public':
include dirname(__FILE__).'/../../lanewechat/lanewechat.php';



function maketree($org,$min,$max){
global $db,$prefix,$root,$menu;
$v='';
for($i=$min;$i<=$max;$i++){
$re1s = $db->query("select * from {$prefix}_weixin_menu where id = ".$i);
$re1r = $db->getarray($re1s);

$name=$re1r['name'];
$event=$re1r['event'];
$type=$re1r['type'];
$inner_id=$re1r['inner_id'];

if(!empty($name) and !empty($event) and !empty($type) and !empty($inner_id)){
$v=$v.$name;
$code="key_$i";
if($event=="view"){
if($type=="dir"){
$re2s = $db->query("select *,CONCAT('".$root."','/',prefix,route) as route from {$prefix}_product_dir where id = ".$inner_id);
$re2r = $db->getarray($re2s);
if($re2r['url']) $re2r['route']=$re2r['url'];
$code=$re2r['route'];
}
if($type=="article"){
$re2s = $db->query("select *,CONCAT('".$root."','/',prefix,'p-',route) as route from {$prefix}_product where id = ".$inner_id);
$re2r = $db->getarray($re2s);
$code=$re2r['route'];
}
}
$menu[]=array("id"=>"$i", "pid"=>$org, "name"=>"$name","type"=>"$event", "code"=>"$code");
}
}

$re1s = $db->query("select * from {$prefix}_weixin_menu where id =".$org );
$re1r = $db->getarray($re1s);
$name=$re1r['name'];
$event=$re1r['event'];
$type=$re1r['type'];
$inner_id=$re1r['inner_id'];
if(!empty($name) and !empty($event) and !empty($type) and !empty($inner_id)){
if($v){
$event='';
$code='';
}else{
$code="key_".$org;
if($event=="view"){
if($type=="dir"){
$re2s = $db->query("select *,CONCAT('".$root."','/',prefix,route) as route from {$prefix}_product_dir where id = ".$inner_id);
$re2r = $db->getarray($re2s);
if($re2r['url']) $re2r['route']=$re2r['url'];
$code=$re2r['route'];
}
if($type=="article"){
$re2s = $db->query("select *,CONCAT('".$root."','/',prefix,'p-',route) as route from {$prefix}_product where id = ".$inner_id);
$re2r = $db->getarray($re2s);
$code=$re2r['route'];
}
}
}
$menu[]=array("id"=>$org, "pid"=>"0", "name"=>"$name", "type"=>"$event", "code"=>"$code");
}


}


maketree(1,2,6);
maketree(7,8,12);
maketree(13,14,18);


//$menuList = array(
//			
//                array('id'=>'1', 'pid'=>'0', 'name'=>'菜单1', 'type'=>'', 'code'=>''),
//
//                array('id'=>'2', 'pid'=>'0', 'name'=>'菜单2', 'type'=>'', 'code'=>''),
//
//                array('id'=>'3', 'pid'=>'0', 'name'=>'地理位置', 'type'=>'location_select', 'code'=>'key_7'),
//
//                array('id'=>'4', 'pid'=>'1', 'name'=>'点击推事件', 'type'=>'click', 'code'=>'key_1'),
//
//                array('id'=>'5', 'pid'=>'1', 'name'=>'跳转URL', 'type'=>'view', 'code'=>'http://www.lanecn.com/'),
//
//                array('id'=>'6', 'pid'=>'2', 'name'=>'扫码推事件', 'type'=>'scancode_push', 'code'=>'key_2'),
//
//                array('id'=>'7', 'pid'=>'2', 'name'=>'扫码等收消息', 'type'=>'scancode_waitmsg', 'code'=>'key_3'),
//
//                array('id'=>'8', 'pid'=>'2', 'name'=>'系统拍照发图', 'type'=>'pic_sysphoto', 'code'=>'key_4'),
//
//                array('id'=>'9', 'pid'=>'2', 'name'=>'弹拍照或相册', 'type'=>'pic_photo_or_album', 'code'=>'key_5'),
//
//                array('id'=>'10', 'pid'=>'2', 'name'=>'弹微信相册', 'type'=>'pic_weixin', 'code'=>'key_6'),
//
//);

$result = \LaneWeChat\Core\Menu::setMenu($menu);

if($result==1){
$message="发布菜单成功，正在返回...";
}else{
$message=mistake($result);
}
$jumpurl="weixin.php?model=menu";
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $jumpurl); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();





break;

case 'save':
for($i=1;$i<=19;$i++){
$name=$_POST["name_$i"];
$event=$_POST["event_$i"];
$type=$_POST["type_$i"];
$inner_id=$_POST["inner_id_$i"];
$db->query("UPDATE {$prefix}_weixin_menu SET name ='".$name."',event ='".$event."',type ='".$type."',inner_id ='".$inner_id."' where id=$i");
}

$message="保存设置成功";
$jumpurl="weixin.php?model=menu";
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $jumpurl); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();
break;

case 'response':
$id=$_REQUEST['id'];
$type=$_REQUEST['type'];
echo restext($type,$id);
exit;
break;


case 'search':
$keyword   = DeleteHtml(mysql_real_escape_string($_REQUEST['keyword'])); // 关键字转义
$sql="select id,cn_title,tk_title,en_title from {$prefix}_product where cn_title like '%".$keyword."%' or tk_title like '%".$keyword."%' or en_title like '%".$keyword."%'  limit 0,20";
$re1s = $db->query($sql);

$c='{"error":0,"content":"<ol>';
while($re1r = $db->getarray($re1s)) {
$c=$c."<li onmouseout='javascript:suggestOut(this);' onmouseover='javascript:suggestOver(this);' onclick='javascript:form_submit(this,".$re1r['id'].");'><span class='suggest-key'>".$re1r['cn_title']."<\/span><\/li>";
}

$c=$c.'<\/ol>"}';
echo $c;
exit();
break;






case 'view':
	// - 输出列表
break;



case 'click':
$re1s = $db->query("select * from {$prefix}_weixin_article where compositor=0 order by id desc");
while($re1r = $db->getarray($re1s)) {
$weixin_article_list[] = smarrayall($re1r);
}
$smarty->assign('weixin_article_list', $weixin_article_list);




$re1s = $db->query("select * from {$prefix}_weixin_short order by id desc");
while($re1r = $db->getarray($re1s)) {
$short_article_list[] = smarrayall($re1r);
}
$smarty->assign('short_article_list', $short_article_list);



break;

}

$smarty->display('weixin/skins/menu.html');
?>