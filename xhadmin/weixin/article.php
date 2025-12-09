<?php
include dirname(__FILE__).'/../../lanewechat/lanewechat.php';
use LaneWeChat\Core\UserManage;
use LaneWeChat\Core\Media;

$smarty->assign('url', base64_encode(request_uri())); // 记住url，以便返回

$realpath=str_ireplace($_SERVER['DOCUMENT_ROOT']."/",'',$_SERVER['SCRIPT_FILENAME']);


//$c=Media::material_del('QK2OUIec2c6-wI3UuLwePQ0XDHJ_TDEVDngI2y6sBEo');
//print_r($c);
//exit;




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


switch($act) {

case 'fetch':
$id=$_REQUEST['id'];
$data=array();
$re1s = $db->query("select * from {$prefix}_product where  id = '$id'");
$re1r = $db->getarray($re1s);
$data['id']=$re1r['id'];
$data['author']=$re1r['cn_author'];

if($re1r['pic']){
$data['only_pic']=$re1r['pic'];
$data['pic']=$root."/upload/system/".$re1r['pic'];
}else{
$data['only_pic']="";
$data['pic']="";
}


$data['route']=$root."/".$re1r['prefix']."/p-".$re1r['route'];


$bewrite=makedesction(stripslashes($re1r['cn_bewrite']),54);


$data['bewrite']=empty($bewrite)?makedesction(stripslashes($re1r['cn_content']),54):$bewrite;

$data['content']=stripslashes($re1r['cn_content']);




echo json_encode($data);		
exit();		
break;


case 'search':
$keyword   = DeleteHtml(mysql_real_escape_string($_REQUEST['keyword'])); // 关键字转义
$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_product where cn_title like '%".$keyword."%' or tk_title like '%".$keyword."%' or en_title like '%".$keyword."%'")); // 总记录条数
$total   = $tal['total'];			
$sql="select id,cn_title,tk_title,en_title from {$prefix}_product where cn_title like '%".$keyword."%' or tk_title like '%".$keyword."%' or en_title like '%".$keyword."%'";
$re1s = $db->query($sql);
if($re1s){
$i=0;
$c='{"message": "","value": [';
while($re1r = $db->getarray($re1s)) {
$i++;
$c=$c.'{"标题": "'.$re1r['cn_title'].'","作者": "'.$re1r['cn_author'].'","ID":'.$re1r['id'].'}';
if($i!=$total)$c=$c.',';
}
$c=$c.'
	],
	"code": 200,
	"redirect": ""
}';
}
echo $c;
exit();
break;




case 'list':


		// - 参数设置
		$ser = $_GET['ser'];
		$perpage = empty($_GET['pe']) ? 21 : $_GET['pe']; // 每页显示记录条数
		$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
		$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据


        $tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_weixin_article where did=0")); // 总记录条数
        $total   = $tal['total'];
        $re1s = $db->query("select * from {$prefix}_weixin_article where did=0 order by id desc limit $pbegin,$perpage");

		
		while($re1r = $db->getarray($re1s)) {
		$d = 0;
		if($re1r['pic']) $re1r['pic']=$root."/upload/system/".$re1r['pic'];
		
$re3s = $db->query("select * from {$prefix}_weixin_onclick where type='article' and tid = ".$re1r['id']." order by time desc limit 0,1");
$re3r = $db->getarray($re3s);
$re1r['ctrler']=$re3r['ctrler'];

		 $re2s = $db->query("select * from {$prefix}_weixin_article where did={$re1r['id']} order by compositor asc");
			while($re2r = $db->getarray($re2s)) {
			 if($re2r['pic']) $re2r['pic']=$root."/upload/system/".$re2r['pic'];
			 $re1r['dlist'][$d]= smarrayall($re2r);
			 $d++;
         }





			$article_list_array[] = smarrayall($re1r);
		}

		$smarty->assign('article_list_array', $article_list_array);

		// - 分页

		$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
		$smarty->assign('page', $fpage->show(2)); // 输出分页
		$smarty->assign('url', base64_encode($fpage->_get_url($page))); // 记住url，以便返回
		
		
		
break;

case 'ctrl':
		$id   = $_GET['id'];
		$url = $_GET['url'];
		$smarty->assign('id', $id); // 定义显示url
		$smarty->assign('url', $url); // 定义显示url
		$i=0;
		
		
if($id){
        $re1s = $db->query("select * from {$prefix}_weixin_article where id=$id or did=$id  order by compositor asc");
		while($re1r = $db->getarray($re1s)) {
		$re1r['only_pic']=$re1r['pic'];
		$re1r['title_num']=64-mb_strlen($re1r['title'],'utf8');
		$re1r['writer_num']=8-mb_strlen($re1r['writer'],'utf8');
		$re1r['bewrite_num']=(54-mb_strlen($re1r['bewrite'],'utf8'))<0?0:54-mb_strlen($re1r['bewrite'],'utf8');
		if($re1r['pic']) $re1r['pic']=$root."/upload/system/".$re1r['pic'];
		$i++;
		$article_view_array[] = smarrayall($re1r);
}
		$smarty->assign('i', $i);
		$smarty->assign('article_view_array', $article_view_array);
		


$re2s = $db->query("select * from {$prefix}_weixin_onclick where tid = $id order by time desc limit 0,1");
$re2r = $db->getarray($re2s);
$re2r['ctrlid']=$re2r['id'];
$editlist = smarrayall($re2r);
$smarty->assign('edit', $editlist); // 定义显示数组


}

break;

case 'control':

$media_id      = $_GET['media_id'];
$oldcount      = $_GET['oldcount'];
$size=sizeof($_POST['title']);
$newcount=0;
if($oldcount - $size > 0){
$newcount=1;
}



$data=array();





foreach($_POST['title'] as $key => $value){
$title=addslashes($_POST['title'][$key]);
$id=$_POST['id'][$key];
$writer=addslashes($_POST['writer'][$key]);
$pic=addslashes($_POST['pic'][$key]);
$url=addslashes($_POST['url'][$key]);
$islink=$_POST['islink'][$key];
$dirlink=$_POST['dirlink'][$key];
$content=$_POST['content'][$key];

$str=$content;


if(preg_match_all('/url\((.+?)\)/i', $str, $imgArr)) {
$imgArr=array_unique($imgArr[1]);
foreach($imgArr as $k=>$v){
downloadpic($v);
}
}

$preg = '/<img.*? src=[\"|\']?(.*?)[\"|\']?\s.*?>/i';
if(preg_match_all($preg, $str, $imgArr)) {
$imgArr=array_unique($imgArr[1]);
foreach($imgArr as $k=>$v){
downloadpic($v);
}
}

$content=addslashes($str);

$bewrite=$_POST['bewrite'][$key];
//$bewrite=makedesction(addslashes($_POST['bewrite'][$key]),54);
//$bewrite=empty($bewrite)?makedesction($content,54):$bewrite;
$compositor=$key;
if(empty($id)){
if($key==0) $did=0;
$db->query("INSERT INTO {$prefix}_weixin_article SET time='".time()."', title ='".$title."', did ='".$did."', writer ='".$writer."', pic ='".$pic."', url ='".$url."', islink ='".$islink."',dirlink ='".$dirlink."', bewrite ='".$bewrite."', content ='".$content."', compositor ='".$compositor."'");
$inid=$db->getid();


$db->query("UPDATE {$prefix}_weixin_article SET url ='".$url."' where id=".$db->getid());
if($key==0){$did=$inid;ctlr($_REQUEST['ctrlid'],'article',$inid);}
}else{
$db->query("UPDATE {$prefix}_weixin_article SET time='".time()."', title ='".$title."', did ='".$did."', writer ='".$writer."', pic ='".$pic."', url ='".$url."', islink ='".$islink."', dirlink ='".$dirlink."', bewrite ='".$bewrite."', content ='".$content."', compositor ='".$compositor."' where id=$id");
if($key==0){$did=$id;ctlr($_REQUEST['ctrlid'],'article',$id);}




$db->query("UPDATE {$prefix}_weixin_article SET url ='".$url."' where id=".$id);
}
}



$delid=$_POST['delid'];
if($delid){
$db->del("delete from {$prefix}_weixin_article where id in($delid)");
}


Media::material_del($media_id);
$db->query("UPDATE {$prefix}_weixin_article SET media_id ='' where media_id='".$media_id."'");
$db->query("UPDATE {$prefix}_weixin_article SET wx_path ='' where media_id='".$media_id."'");


$message="操作成功，正在返回...";
$jumpurl='weixin.php?model=article';
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $jumpurl); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();
break;

case 'public':
$id      = $_GET['id'];





$re1s = $db->query("select * from {$prefix}_weixin_article where id=$id or did=$id order by compositor asc");
$key=0;
while($re1r = $db->getarray($re1s)) {



$articles[$key]['title']=$re1r['title'];
if($re1r['pic']){




$c=Media::material_upload(realpath('../upload/system/'.$re1r['pic']));
$thumb_media_id=$c['media_id'];
$articles[$key]['thumb_media_id']=$thumb_media_id;
}


$articles[$key]['author']=$re1r['writer'];
$articles[$key]['digest']=makedesction(addslashes($re1r['bewrite']),54);
$articles[$key]['show_cover_pic']=$re1r['dirlink'];

//$articles[$key]['content']="<img src='".$root."/upload/system/".$re1r['pic']."'>";
//die(cutstr_html(addslashes($re1r['content'])));

$articles[$key]['content']=cutstr_html($re1r['content']);

$str=$articles[$key]['content'];

$rep=array();


if(preg_match_all('/url\((.+?)\)/i', $str, $imgArr)) {
$imgArr=array_unique($imgArr[1]);
foreach($imgArr as $k=>$v){
if(strstr($v,"://mmbiz.")){
}else{
$rep[]="'".$v."'";
}
}
}




$preg = '/<img.*? src=[\"|\']?(.*?)[\"|\']?\s.*?>/i';
if(preg_match_all($preg, $str, $imgArr)) {
$imgArr=array_unique($imgArr[1]);
foreach($imgArr as $k=>$v){

if(strstr($v,"://mmbiz.")){
}else{
$rep[]="'".$v."'";
}
}
}

$rep=array_unique($rep);
$rep=array_values($rep);


if(sizeof($rep)>0){
$rep=implode(",",$rep);



$re0s = $db->query("select * from {$prefix}_weixin_resource where realpath in($rep) and med_id!='' and med_str!=''");
while($re0r = $db->getarray($re0s)) {
$str=str_ireplace($re0r['realpath'],$re0r['med_str'],$str);
}
}


if(preg_match_all('/url\((.+?)\)/i', $str, $imgArr)) {
$imgArr=array_unique($imgArr[1]);
foreach($imgArr as $k=>$v){
if(strstr($v,"://mmbiz.")){
}else{
$picmedia=str_ireplace("http://".$_SERVER['HTTP_HOST'],'',$v);
$insrealpath=$picmedia;

$relpath=getRelativePath($picmedia,$realpath);


if(file_exists($relpath)){
$picmedia=realpath($relpath);
$c=Media::material_upload($picmedia);
$media_id=$c['media_id'];
$media_url=$c['url'];
$str=str_ireplace($v,$media_url,$str);
$db->query("INSERT INTO {$prefix}_weixin_resource SET realpath ='".$insrealpath."', med_id ='".$media_id."', med_str ='".$media_url."'");
}


}


}
}

$preg = '/<img.*? src=[\"|\']?(.*?)[\"|\']?\s.*?>/i';
if(preg_match_all($preg, $str, $imgArr)) {
$imgArr=array_unique($imgArr[1]);
foreach($imgArr as $k=>$v){

if(strstr($v,"://mmbiz.")){
}else{
$picmedia=str_ireplace("http://".$_SERVER['HTTP_HOST'],'',$v);
$insrealpath=$picmedia;
$relpath=getRelativePath($picmedia,$realpath);


if(file_exists($relpath)){
$picmedia=realpath($relpath);
$c=Media::material_upload($picmedia);
$media_id=$c['media_id'];
$media_url=$c['url'];
$str=str_ireplace($v,$media_url,$str);
$db->query("INSERT INTO {$prefix}_weixin_resource SET realpath ='".$insrealpath."', med_id ='".$media_id."', med_str ='".$media_url."'");
}
}

}
}


unset($out);
$out=array();
unset($arr);
$arr=array();
unset($newar);
$newar=array();
preg_match_all('/<embed[^>]*src=[\'"]?([^>\'"\s]*)[\'"]?[^>]*>/i', $str, $out); 
$arr['src']=$out[1];
preg_match_all('/<embed[^>]*width=[\'"]?([^>\'"\s]*)[\'"]?[^>]*>/i',$str,$out);
$arr['width']=$out[1];
preg_match_all('/<embed[^>]*height=[\'"]?([^>\'"\s]*)[\'"]?[^>]*>/i',$str,$out);
$arr['height']=$out[1];
foreach ($arr['src'] as $key_as => $value){
$newar[$key_as]['src']=$value;
$newar[$key_as]['width']=$arr['width'][$key_as];
$newar[$key_as]['height']=$arr['height'][$key_as];
$patterns="/<embed(.*)(src=\"[^\"]+\")[^>]+>/isU";
$replacements = "{^iframe^}_".$key_as;
$str=preg_replace($patterns, $replacements, $str,1); 
}


foreach ($newar as $key_bs => $value){
$v='<iframe class="video_iframe" data-vidtype="1" style="z-index:1;" frameborder="0" allowfullscreen="" width="'.$value['width'].'" height="'.$value['height'].'" data-src="'.$value['src'].'" ></iframe>';
$str=str_ireplace("{^iframe^}_".$key_bs,$v,$str);
}




$articles[$key]['content']=cutstr_html(addslashes($str));

//die(addslashes($re1r['content']));
//$articles[$key]['content']='<section class=\"article135\" label=\"powered by 135editor.com\" style=\"font-family:微软雅黑;font-size:16px;-webkit-border-image:url(http://remote.wx135.com/img/stats.gif);\"><section class=\"135editor\" style=\"position: static; box-sizing: border-box; border: 0px none; padding: 0px;\" data-id=\"27\"><section style=\"border: none; margin: 0.8em 0px 0.3em; box-sizing: border-box; padding: 0px;\"><section style=\"text-align: center; text-decoration: inherit; color: rgb(255, 255, 255); border-color: rgb(0, 112, 192); box-sizing: border-box;\"><section style=\"width: 0px; margin: 0px 0px 0px 90px; border-bottom-width: 0.8em; border-bottom-style: solid; border-bottom-color: rgb(0, 112, 192); border-top-color: rgb(0, 112, 192); box-sizing: border-box; height: 10px; border-left-width: 0.8em !important; border-left-style: solid !important; border-left-color: transparent !important; border-right-width: 0.8em !important; border-right-style: solid !important; border-right-color: transparent !important; color: inherit;\"></section><section class=\"135brush\" data-brushtype=\"text\" style=\"padding: 0.5em; line-height: 1.2em; font-size: 1em; box-sizing: border-box; color: inherit; border-color: rgb(61, 161, 233); background-color: rgb(0, 112, 192);border-radius: 4px;\"><strong style=\"color:inherit\">点击标题下「蓝色微信名」可快速关注</strong></section></section></section></section><p style=\"white-space: normal;\"><br></p><section class=\"135editor\" style=\"position: static; box-sizing: border-box; border: 0px none; padding: 0px;\" data-id=\"42\"><blockquote style=\"max-width: 100%; margin: 0px; padding: 5px 15px; color: rgb(160, 160, 162); line-height: 25px; font-weight: bold; text-align: left; border-radius: 5px 5px 0px 0px; border: 0px none; background-color: rgb(33, 33, 34); box-sizing: border-box;\"><span class=\"135brush\" data-brushtype=\"text\" style=\"color:#FFFFFF\">'.$re1r['title'].'</span></blockquote><blockquote class=\"135brush\" data-style=\"font-size:14px\" style=\"max-width: 100%; margin: 0px; padding: 10px 15px 20px; border-radius: 0px 0px 5px 5px; border: 1px solid rgb(33, 33, 34); line-height: 25px; box-sizing: border-box;\"><p style=\"color: inherit; white-space: normal;\">'.nl2br($re1r['bewrite']).'</p></blockquote></section><p style=\"white-space: normal;\"><br></p><section class=\"135editor\" style=\"position: static; box-sizing: border-box; border: 0px none; padding: 0px;\" data-id=\"28\"><p class=\"135brush\" style=\"margin-top: 0px; margin-bottom: 0px; font-size: 15.5556px; padding: 0px; max-width: 100%; min-height: 1.5em; line-height: 2em; word-wrap: break-word; word-break: normal; border-radius: 5px; color: rgb(255, 255, 255); text-align: center; background-color: rgb(89, 150, 235); white-space: normal;\" data-brushtype=\"text\">↓↓↓ 点击\"阅读原文\" 【更多信息】 &nbsp;</p></section><p style=\"white-space: normal;\"><br></p></section>';

$articles[$key]['content_source_url']=empty($re1r['url'])?$root:$re1r['url'];
$key++;
}

$res=Media::material_News($articles);
if($res['media_id']){
$db->query("UPDATE {$prefix}_weixin_article SET media_id ='".$res['media_id']."' where (id=$id or did=$id)");
$message='已经操作成功，正在返回...';
}else{
$message='操作出错，错误代码：'.$res['errcode'].'，错误信息：'.$res['errmsg'];
}



$re0s = $db->query("select * from {$prefix}_weixin_article where id=$id or did=$id order by compositor asc");
$i=0;
$c=Media::download_tuwen($res['media_id']);
$c=json_decode($c,true);


while($re0r = $db->getarray($re0s)) {
$db->query("UPDATE {$prefix}_weixin_article SET wx_path='".$c['news_item'][$i]['url']."' where id=".$re0r['id']);
$i++;
}



$jumpurl = base64_decode($_GET['url']); // 跳转回路径
$smarty->assign('message', $message); // 跳转消息
$smarty->assign('jumpurl', $jumpurl); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();


break;

case 'delconfirm':
		$id      = $_GET['id'];
		$media_id      = $_GET['media_id'];
		$url     = $_GET['url'];
		$action  = 'weixin.php?model=article&act=del&id='.$id.'&media_id='.$media_id.'&page='.$page.'&url='.$url;
		$message = '确认要删除吗？';
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('action', $action); // 跳转url
		$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
		exit();
break;


case 'del':
		$id      = $_GET['id'];
		$media_id      = $_GET['media_id'];
		$jumpurl = base64_decode($_GET['url']);



/*****
$rep=array();
$re1s = $db->query("select * from {$prefix}_weixin_article where id=$id or did=$id  order by compositor asc");
while($re1r = $db->getarray($re1s)) {
if (!empty($re1r['pic'])) @unlink("../upload/system/".$re1r['pic']);
@unlink($re1r['pic']);
$str=$re1r['content'];
if(preg_match_all('/url\((.+?)\)/i', $str, $imgArr)) {
$imgArr=array_unique($imgArr[1]);
foreach($imgArr as $k=>$v){
if(strstr($v,"http://mmbiz.qpic.cn/")){
}else{
$rep[]="'".$v."'";
}
}
}
$preg = '/<img.*? src=[\"|\']?(.*?)[\"|\']?\s.*?>/i';
if(preg_match_all($preg, $str, $imgArr)) {
$imgArr=array_unique($imgArr[1]);
foreach($imgArr as $k=>$v){
if(strstr($v,"http://mmbiz.qpic.cn/")){
}else{
$rep[]="'".$v."'";
}
}
}
$rep=array_unique($rep);
$rep=array_values($rep);
}
if(sizeof($rep)>0){
$rep=implode(",",$rep);
$re0s = $db->query("select * from {$prefix}_weixin_resource where realpath in($rep)");
while($re0r = $db->getarray($re0s)) {
$picmedia=str_ireplace("http://".$_SERVER['HTTP_HOST'],'',$re0r['realpath']);
$picmedia=getRelativePath($picmedia,$realpath);
@unlink($picmedia);
$c=Media::material_del($re0r['med_id']);
if($c['errcode']){
$db->query("UPDATE {$prefix}_weixin_resource SET stay =1 where med_id='".$re0r['med_id']."'");
}else{
$db->del("delete from {$prefix}_weixin_resource where med_id='".$re0r['med_id']."'");
}
}
}
***/







if(empty($media_id)){
$db->del("delete from {$prefix}_weixin_article where id='$id'");
$db->del("delete from {$prefix}_weixin_article where did='$id'");
$message="操作成功，正在返回...";
}else{
$res=Media::material_del($media_id);
$message = mistake($res);
if($res['errmsg']=='ok'){
$db->del("delete from {$prefix}_weixin_article where id='$id'");
$db->del("delete from {$prefix}_weixin_article where did='$id'");
}
}




$jumpurl = base64_decode($_GET['url']); // 跳转回路径
		// 跳转
		
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();
		
		
break;

}






$smarty->display('weixin/skins/article.html');
?>