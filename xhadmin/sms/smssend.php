<?php
/**
 * 后台配置程序
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-05-22
 */
//error_reporting(0);



$filter_file=$_SERVER['DOCUMENT_ROOT']."/include/filter.php";

if(file_exists($filter_file) and (filemtime($filter_file)+86400)>time()){
}else{

$new_message = array('type'=>'update_fileter');
$filter_content=http_post_json(APIURL, json_encode($new_message));
$myfile = fopen($filter_file, "w") or die("Unable to open file!");
$txt = $txt."<?php"."\n ";
$txt = $txt."return array ("."\n ";
$txt = $txt.$filter_content;
$txt = $txt."\n ";
$txt = $txt.");";
$txt = $txt."?>";
fwrite($myfile, $txt);
fclose($myfile);
}






$WA = include $_SERVER['DOCUMENT_ROOT']."/include/filter.php";



switch($act) {

 
 case 'list':
 
$re1s = $db->query("select * from {$prefix}_sms_phone_dir order by time desc");
while($re1r=$db->getarray($re1s)){
$re1r['num']=$db->getcount("select id from {$prefix}_sms_phone where did=".$re1r['id']);
$book_list[] = smarrayall($re1r);
}
$smarty->assign("book_list", $book_list);


$new_message = array('type'=>'signlist');
$addsign=http_post_json(APIURL, json_encode($new_message));
$addsign = json_decode($addsign,true);
$smarty->assign("signlist", $addsign['data']);



$new_message = array('type'=>'listmoban');
$listmoban=http_post_json(APIURL, json_encode($new_message));
$listmoban = json_decode($listmoban,true);
$smarty->assign("listmoban", $listmoban['data']);


 break;

 case 'sendmult':
$ajax   = $_REQUEST['ajax'];
$book   = $_REQUEST['book'];
$sign   = f_int($_REQUEST['sign']);
$moban  = f_int($_REQUEST['moban']);
$sendtype   = $_REQUEST['sendtype'];
$singphone   = $_REQUEST['singphone'];


$signtxt   = $_REQUEST['signtxt'];
$mobantxt   = $_REQUEST['mobantxt'];





$sign_text="【".$signtxt."】";




$moban_text = $mobantxt;

$msg="";
$flag=0;
$i=0;
$lever=0;



$content=$moban_text;
if($sign_text) $content=$sign_text.$content;


$parm=array();
$parm_1   = $_REQUEST['parm_1'];
if(stripos($content,"{1}")) array_push($parm,$parm_1);

$parm_2   = $_REQUEST['parm_2'];
if(stripos($content,"{2}")) array_push($parm,$parm_2);


$parm_3   = $_REQUEST['parm_3'];
if(stripos($content,"{3}")) array_push($parm,$parm_3);




$content=str_replace("{1}",$parm_1,$content);
$content=str_replace("{2}",$parm_2,$content);
$content=str_replace("{3}",$parm_3,$content);

if(mb_strlen($content,'utf-8')>450){
 if($ajax){
   $new_message = array('error'=>'1','retmsg'=>'短信字数不能超过450字','msg'=>'短信字数不能超过450字');
   echo json_encode($new_message);
   exit();
 }else{
   showMsg('短信字数不能超过450字');
 }
}


$ret=SensitiveFilter::filter($content);
if(gettype($ret)==string){
$ret=str_replace($ret,"<span class='red'>".$ret."</span>",$content);
$msg=$msg.'<div class="red"><span>[ 存在敏感词 ]</span> -> '.$ret.'<br /></div>';
$flag=1;
}else{
$msg=$msg.'<div class="green"><span>[ 通过 ]</span> -> '.$content.'<br /></div>';
}

if(empty($flag)){



$totel='将发送短信至以下手机号码：';
if($sendtype=='mult'){
$tel=array();
$re1s = $db->query("select * from {$prefix}_sms_phone where did=$book");
while($re1r=$db->getarray($re1s)){
$tel[$i]=$re1r['phone'];
$totel=$totel.$re1r['phone'].",";
//$lever=$lever+ceil(mb_strlen($content,'utf-8')/70);

$lever=$lever+((mb_strlen($content,'utf-8')<=70)?1:1+ceil((mb_strlen($content,'utf-8')-70)/67));
$i++;
}
}elseif($sendtype=='sing'){
$singphone=str_replace("\t","",trim($singphone));
if(!preg_match("/^1[34578]\d{9}$/", $singphone)){
$new_message = array('error'=>'1','retmsg'=>'号码错误','msg'=>$singphone.'：不是有效的手机号码，请重新复核。');
echo json_encode($new_message);
exit();
}


$i=1;
$totel=$totel.$singphone;
$lever=(mb_strlen($content,'utf-8')<=70)?1:1+ceil((mb_strlen($content,'utf-8')-70)/67);
$tel[0]=$singphone;
}



$new_message = array('type'=>'account');
$account=http_post_json(APIURL, json_encode($new_message));
$account = json_decode($account,true);
$num=$account['num'];
if($lever>$num){
 if($ajax){
   $new_message = array('error'=>'1','retmsg'=>'(帐户目前剩余条数不足) 共给 '.$i.' 个手机发短信，估算扣除条数 '.$lever.' 条，帐户目前剩余 '.$num.' 条 (单条短信长度为70字，超过70字后，按67字/条分隔成多条)','msg'=>$msg);
 }else{
   showMsg('(帐户目前剩余条数不足) 共给 '.$i.' 个手机发短信，估算扣除条数 '.$lever.' 条，帐户目前剩余 '.$num.' 条 (单条短信长度为70字，超过70字后，按67字/条分隔成多条)');
 }
}else{
 if($ajax){
  $new_message = array('error'=>'0','retmsg'=>'共给 '.$i.' 个手机发短信，估算扣除条数 '.$lever.' 条，帐户目前剩余 '.$num.' 条 (单条短信长度为70字，超过70字后，按67字/条分隔成多条)','msg'=>$totel."<Br><Br>".$msg); 
 }else{ 
 $new_message = array('type'=>$act,'tel'=>$tel,'sign'=>$sign,'tpl_id'=>$moban,'parm'=>$parm);
 $send=http_post_json(APIURL, json_encode($new_message));
 $send=json_decode($send,true);
    if(empty($send['error'])){
     showMsg("已成功发送，请稍后致发送历史上查看发送回执。","sms.php?model=history");
    }else{
     showMsg($send['error']);
    }
 }

}
}else{
 if($ajax){
  $new_message = array('error'=>'1','retmsg'=>'短信阵列存在关键字，审查未通过','msg'=>$msg);
 }else{
  showMsg('短信阵列存在关键字，审查未通过');
 }
}
echo json_encode($new_message);
exit();
break;	
}
$smarty->display('sms/skins/smssend.html');
?>