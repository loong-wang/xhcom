<?php
/**
 * 后台配置程序
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-05-22
 */
//error_reporting(0);

$new_message = array('type'=>'signlist');
$addsign=http_post_json(APIURL, json_encode($new_message));
$addsign = json_decode($addsign,true);
$maxsize=2;
$smarty->assign('maxsize', $maxsize);
$sizeof=sizeof($addsign['data']);
$smarty->assign('size', $sizeof);

switch($act) {
    case 'list':
      $smarty->assign('signlist', $addsign['data']);
	break;
	case 'del':
	 $id   = f_int($_GET['id']);
     $new_message = array('type'=>'delsign','id'=>$id);
     $delsign=http_post_json(APIURL, json_encode($new_message));
if($delsign){
$delsign = json_decode($delsign,true);
if(empty($delsign['error'])){
$message='签名已删除成功，正在返回';
$jumpurl='sms.php?model=sign';
}else{
$message=$delsign['error'];
$jumpurl=$_SERVER['HTTP_REFERER'];
}
showMsg($message,$jumpurl);
}
exit();
	break;
	
	case 'ctrl':
      if($sizeof>=$maxsize) showMsg('最多提交'.$maxsize.'个签名进行报备','sms.php?model=sign');
	break;
	case 'ctrlsave':
      if($sizeof>=$maxsize) showMsg('最多提交'.$maxsize.'个签名进行报备','sms.php?model=sign');
      $title=$_POST['title'];
      if(mb_strlen($title,'utf-8')>8){	  
	  showMsg('签名超过了8个字符',$_SERVER['HTTP_REFERER']);
      }
     $new_message = array('type'=>'addsign','content'=>$title);
     $addsign=http_post_json(APIURL, json_encode($new_message));
	 if($addsign){
	 $addsign = json_decode($addsign,true);
if(empty($addsign['error'])){
$message='签名已提交，请耐心等待审核！';
$jumpurl='sms.php?model=sign';
}else{
$message=$addsign['error'];
$jumpurl=$_SERVER['HTTP_REFERER'];
}
showMsg($message,$jumpurl);
	 }
	break;
}

$smarty->display('sms/skins/sign.html');
?>