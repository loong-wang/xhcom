<?php
/**
 +-------------------------------------------------------------------
 * top头调用代码
 +-------------------------------------------------------------------
 */ 
$skins = $setup['skins'];
$tal   = $db->getarray($db->query("SELECT COUNT(*) as total FROM {$prefix}_menu where available=1 and skins='$skins'")); // 总记录条数
$total = $tal['total'];
$i     = 0;
$re1s  = $db->query("SELECT * FROM {$prefix}_menu where available=1 and skins='$skins' order by compositor asc,id asc limit 0, 50");
while($re1r = $db->getarray($re1s)) {
	$i++;
	$re1r['compart'] = $i==$total ? '' : $compart; // 顶部菜单分隔符,可以自已替换
	$menu_array[] = smarrayall($re1r);
}
$smarty->assign('menu_list', $menu_array);


define("HTTP",HELPER::is_https());
define("TOPURL",HELPER::getdomain($_SERVER['HTTP_HOST']));





$root=HTTPRO.$_SERVER['HTTP_HOST'];
$disk=$_SERVER['DOCUMENT_ROOT'];
$LANG=$_GET['language'];
$language=empty($LANG)?$setup['language']:$LANG;

if($setup['language']==$language){
$rturl=$root."/";
}else{
$rturl=$root."/".$language."/";
}


//if(constant("MIP")) $rturl=$root."/mip/";

$smarty->assign('root', $root);
$smarty->assign('rturl', $rturl);
$smarty->assign('disk', $disk);
$smarty->assign('language', $language);


if($setup['setobs']){
$ip = getip();
$ip = ip2long($ip);
$re1s = $db->query("select city from {$prefix}_ip WHERE $ip BETWEEN ip_start_num AND ip_end_num LIMIT 1");
$re1r = $db->getarray($re1s);
$city=$re1r['city'];
if($city){
 $city=str_replace("市","",$city);
 $smarty->assign('city', $city);
}
}



require_once(dirname(__FILE__).'/../language/common.php');
require_once(dirname(__FILE__).'/../language/webse.php');
$smarty->assign('weblang', $weblang);

require_once(dirname(__FILE__).'/../language/lib/'.$language.'.lib.php');

if(file_exists(dirname(__FILE__).'/../language/'.$app.'/'.$language.'.php')){
require_once(dirname(__FILE__).'/../language/'.$app.'/'.$language.'.php');
$smarty->assign('lang', $lang);
}
require_once(dirname(__FILE__).'/../language/system/'.$language.'.php');
$smarty->assign('lang_system', $lang_system);



$home['cn']="您的当前位置：<a href='./'>首页</a>";
$home['en']="You are here: <a href='./'>Home</a>";
$home=$home[$language];
$smarty->assign('home', $home);




function deldou($str){
if(substr($str,-1) ==","){
 return substr($str,0,strlen($str)-1);
 }else{
 return $str;
 } 
}


//顶级目录
function totop($id){
global $prefix,$db,$root,$language,$pagepage;
$re1s = $db->query("select id,did,pic,smpic,cn_bewrite,en_bewrite,cn_title,tk_title,en_title,extend,pagepage,addons from {$prefix}_product_dir where id=$id");
$re1r = $db->getarray($re1s);
$re1r['title']=$re1r[$language."_title"];
$re1r['title']=$re1r[$language."_title"];
if($re1r['pic']) $re1r['pic']=$root."/upload/system/".$re1r['pic'];
if($re1r['smpic']) $re1r['smpic']=$root."/upload/system/".$re1r['smpic'];

//if($re1r['extend']) $re1r['extend']="common/$language"."_".$re1r['extend'];
if($re1r['pagepage']) $pagepage="common/page/$language"."_".$re1r['pagepage'];


if($re1r['did']==0){
$re1r['pagepage']=$pagepage;


$t = smarrayall($re1r);
return $t;
}
return totop($re1r['did']);
}


function exist($val){
global $db,$prefix;
static $vaus;
 $re1s = $db->query("select * from {$prefix}_product_dir where id = '$val'");
 $re1r = $db->getarray($re1s);
 $vaus=$vaus.$re1r['id'].",";
 if(!empty($re1r['did'])) exist($re1r['did']);
 return $vaus;
}

//$smarty->assign('lefthot', getnews(385,4,'hot'));  //头部会飞
//$smarty->assign('scrollimg', getnews(122,12,'news'));  //头部会飞
//$smarty->assign('dir316', getdirs(316)); 




$smarty->register_block("setconf", "do_config",false);
function do_config($params, $content, &$smarty, &$repeat) {
//global $root;
//$onlycenter = $params['onlycenter'];
//if($onlycenter){
//$smarty->assign('onlycenter', "abcd");
//}
}


$domain = $_SERVER['HTTP_HOST'];
$smarty->assign('domain', $domain);
$n = str_replace(TOPURL,"",$domain);
$matches=explode(".",$n);
if(!empty($matches[0]) and $matches[0]!='www'){
 $sub=str_replace(".","",$matches[0]);
 if($sub=="pcsearch"){
  $app="/pcsearch";
  $pcsearch=1;
 }else{

if(sizeof($matches)>2){

 $sub=$matches[1];define("SUBURL",$sub.".");
}else{
 $sub=$matches[0];
}



 $re2s  = $db->query("SELECT * FROM {$prefix}_members where groupid=6 and available=1 and hostname='".$sub."'"); // 读取博客相关内容
 $re2r  = $db->getarray($re2s);
 if(empty($re2r) and !filter_var($_SERVER["HTTP_HOST"], FILTER_VALIDATE_IP)){
//  Header("Location: //www.".str_replace($matches[1],'',$matches[0])); 
//  exit();
 }
 if($matches[0]!='www' and $re2r['uid']) define("SUBURL",$sub.".");
 $re2r['avatar']=empty($re2r['avatar'])?"":$root."/upload/system/".$re2r['avatar'];
 $re2r['wcpic']=empty($re2r['wcpic'])?"":$root."/upload/system/".$re2r['wcpic'];

 $discount=$re2r['discount'];
 $content=$re2r['content'];
 $groupid=$re2r['groupid'];
 $smarty->assign('groupid', $groupid);
 $uid=$re2r['uid'];
 $islogin=$re2r['islogin'];
 $smarty->assign('subroot', $re2r);
 
 }
 

}



 $re2s = $db->query("select text,pinyin from {$prefix}_citys where pinyin='".$matches[0]."'");
 $re2r = $db->getarray($re2s);
 if($re2r){
$_REQUEST['city']=$re2r['pinyin'];
$areaurl=$_REQUEST['city']?$root."/city/".$_REQUEST['city']:$root;
if($_REQUEST['city']){
 $re2s = $db->query("select a.text as province,b.text as city from {$prefix}_citys a left join {$prefix}_citys b on a.id=b.parentid where b.pinyin='".$_REQUEST['city']."'");
 $re2r = $db->getarray($re2s);
 if($re2r){
 $_REQUEST['province']=$re2r['province'];
 $_REQUEST['city']=$re2r['city'];
 }else{
  $re2s = $db->query("select text from {$prefix}_citys where pinyin='".$_REQUEST['city']."'");
  $re2r = $db->getarray($re2s);
 $_REQUEST['province']=$re2r['text'];
 $_REQUEST['city']='';
 }
}
$smarty->assign('shucity', (empty($_REQUEST['city'])?$_REQUEST['province']:$_REQUEST['city']));
$smarty->assign('areaurl', $areaurl);
}


$smarty->assign('payment', $payment);

//$smarty->assign('index122_news', getnews(122,6,'news')); 
//$smarty->assign('index122_hot', getnews(122,15,'hot')); 

require_once(dirname(__FILE__).'/dbpatten.php');
require_once(dirname(__FILE__).'/pcsear.php');
require_once(dirname(__FILE__).'/system.php');
?>