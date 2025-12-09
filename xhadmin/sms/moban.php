<?php
/**
 * 后台配置程序
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-05-22
 */
//error_reporting(0);


$new_message = array('type'=>'listmoban');
$listmoban=http_post_json(APIURL, json_encode($new_message));
$listmoban = json_decode($listmoban,true);

$maxsize=5;
$smarty->assign('maxsize', $maxsize);
$sizeof=sizeof($listmoban['data']);
$smarty->assign('size', $sizeof);



switch($act) {
    case 'list':
      $smarty->assign('listmoban', $listmoban['data']);
	break;
	
	
	
	
	case 'del':
	
	 $id   = f_int($_GET['id']);
     $new_message = array('type'=>'delmoban','id'=>$id);
     $delmoban=http_post_json(APIURL, json_encode($new_message));
	 
	 
	 
if($delmoban){
$delmoban = json_decode($delmoban,true);
if(empty($delmoban['error'])){
$message='模板已删除成功，正在返回';
$jumpurl='sms.php?model=moban';
}else{
$message=$delmoban['error'];
$jumpurl=$_SERVER['HTTP_REFERER'];
}
showMsg($message,$jumpurl);
}
exit();
	break;
	
	
	case 'ctrl':
	   if($sizeof>=$maxsize) showMsg('最多提交'.$maxsize.'个模板进行报备','sms.php?model=moban');
	break;
	
	
	
	case 'ctrlsave':
      if($sizeof>=$maxsize) showMsg('最多提交'.$maxsize.'个模板进行报备','sms.php?model=moban');
      $title=trim($_POST['title']);
      if(mb_strlen($title,'utf-8')>8){	  
	  showMsg('签名超过了8个字符',$_SERVER['HTTP_REFERER']);
      }
	  
      $text=trim($_POST['text']);
      if(mb_strlen($text,'utf-8')>450){	  
	  showMsg('签名超过了450个字符',$_SERVER['HTTP_REFERER']);
      }
	  
if(empty($title) or empty($text)){
$message="模版名称以及短信内容，均不能为空";
showMsg($message);
}
     $new_message = array('type'=>'addmoban','title'=>$title,'motype'=>$_POST['type'],'text'=>$text,'bewrite'=>$_POST['bewrite']);
     $addmoban=http_post_json(APIURL, json_encode($new_message));
	 
	 
	 
if($addmoban){
$addmoban = json_decode($addmoban,true);
if(empty($addmoban['error'])){
$message='模板已提交，请耐心等待审核！';
$jumpurl='sms.php?model=moban';
}else{
$message=$addmoban['error'];
$jumpurl=$_SERVER['HTTP_REFERER'];
}
showMsg($message,$jumpurl);
}
	 
	 
	 
	break;
}

$smarty->display('sms/skins/moban.html');
?>