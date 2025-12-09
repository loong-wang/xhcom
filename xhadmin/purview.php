<?php



session_cache_limiter("private, must-revalidate");
@session_start();
header("Cache-control: private");

/**
 * 权限管理
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.0 2007-04-19
 */
// - SESSION安全检测
if (empty($_SESSION['userid'])) {
	exit('您没有权限进入该页面!!!!');
}
define("IGONESQL",1);
// - 调用配置文件
require_once(dirname(__FILE__).'/../include/config.php'); // 调用配置文件
require_once(dirname(__FILE__).'/../include/db_mysql.php'); // 调用数据库类
require_once(dirname(__FILE__).'/../include/common.inc.php'); // 调用公共配置文件
require_once(dirname(__FILE__).'/../include/colib/Smarty.class.php'); // 调用Smarty模板处理程序
require_once(dirname(__FILE__)."/../include/smarty_adminc_con.php"); // 调用smarty配置文件
require_once(dirname(__FILE__)."/../include/system.php"); // 调用smarty配置文件

function php_self(){
    $php_self=substr($_SERVER['PHP_SELF'],strrpos($_SERVER['PHP_SELF'],'/')+1);
    return $php_self;

}

function getallow(){
$allow=array("mobile.php"=>array("list","getdata","edit","dopost","dopostsave","checkmob","batch","excle","apilist","areacount","modall","deldup","supplyin"),"main.php","main_right.php","main_ipanel.php","main_right_main.php","main_menu.php","manager.php","order.php"=>array("","list","edit","editsave",'create',"createsave","history","person","del"),

"product_dir.php"
);
foreach($allow as $key=>$val){
 if(is_array($val)){
  foreach($val as $key_1=>$val_1){
 //  if($_REQUEST['act']=='dopost' and empty($_REQUEST['id'])) die("您无权限访问此页面");
   if(php_self()==$key and $_REQUEST['act']==$val_1) return;
  }
 }else{
  if(php_self()==$val) return;
 }
}
die("您无权限访问此页面");
}


if($_SESSION['groupid']==1){}else{
getallow();
}
$smarty->assign('groupid', $_SESSION['groupid']);

$smarty->assign('upload_by_csv', $upload_by_csv);
$csvtitle=array(
"title"=>array("name"=>"标题","msg"=>"","mutilanguage"=>1,"force-int"=>0),
"pic"=>array("name"=>"图片","msg"=>"[如图片upload/system/1.jpg，则只需要写1.jpg，然后把图片1.jpg上传到upload/system/里]","mutilanguage"=>0,"force-int"=>0),
"content"=>array("name"=>"内容","msg"=>"支持HTML格式","mutilanguage"=>1,"force-int"=>0),

"tag"=>array("name"=>"关联TAG","msg"=>"用,号隔开多个","mutilanguage"=>1,"force-int"=>0),
"author"=>array("name"=>"作者","msg"=>"","mutilanguage"=>1,"force-int"=>0),
"bigpic"=>array("name"=>"附件","msg"=>"[如附件upload/system/mp4/welcome.mp4，则只需要写mp4/welcome.mp4，然后把附件welcome.mp4上传到upload/system/mp4/里]","mutilanguage"=>0,"force-int"=>0),

"hits"=>array("name"=>"点击量","msg"=>"输入字数，留空或其它则为0","mutilanguage"=>0,"force-int"=>1),
"bewrite"=>array("name"=>"信息简介","msg"=>"","mutilanguage"=>1,"force-int"=>0)
);


$bp=array(
"seo_title"=>array("name"=>"SEO标题","msg"=>"","mutilanguage"=>1,"force-int"=>0),
"seo_keyword"=>array("name"=>"SEO关键词","msg"=>"","mutilanguage"=>1,"force-int"=>0),
"seo_desc"=>array("name"=>"SEO描述","msg"=>"","mutilanguage"=>1,"force-int"=>0)
);
$a=array();
if($setup['phone'] or $setup['mip_active']) $a=array("mob_content"=>array("name"=>"手机端内容","msg"=>"不填写时，与内容一致，支持HTML格式","mutilanguage"=>1,"force-int"=>0));
$csvtitle=array_merge($csvtitle,$a,$bp);



function csvfun(){
global $csvtitle;
$k=0;
foreach ($csvtitle as $key => $value) {
$q[$k]['name']=$key;
$q[$k]['title']=$value['name'];
$q[$k]['msg']=$value['msg'];
$q[$k]['mutilanguage']=$value['mutilanguage'];
$q[$k]['force-int']=$value['force-int'];
$q[$k]['timeformat']=$value['timeformat'];
$k++;
}
return $q;
}






// - 用户组安全检测
$re01s = $db->query("select uid,username,password,groupid from {$prefix}_members where uid={$_SESSION['userid']}");
$re01r = $db->getarray($re01s);
$re02s = $db->query("select * from {$prefix}_groups where id={$re01r['groupid']}");
$re02r = $db->getarray($re02s);
if ($re02r['manager']!=1) {
	exit('您没有权限进入后台管理系统!!!!');
}


// - 更高权限的安全认证

$MPID = substr(md5($_SERVER['REMOTE_ADDR'].$_SERVER['HTTP_USER_AGENT'].$safe), 7, 5);
if ($MPID != $_SESSION['MPID']) {
	// 如果正常情况下出现以下警告语句，请将下行注释或者删除
	//exit('警告!你的资料已被系统记录，请务非法进入系统!!!!');
}



function mip_save($url){

global $setup,$root,$db,$prefix;
$size=sizeof($url);
if(empty($size)) return;

$success=0;
if($setup['mip_active']){

$mipurls=array();
$re100s = $db->query("select url from {$prefix}_mip_url");
while($re100r = $db->getarray($re100s)) {
array_push($mipurls,$re100r['url']); 
}
array_values(array_unique($mipurls));
$url=array_diff($url,$mipurls);
$cururl=array_chunk($url,2000);
$api = $setup['mip_push_url'];
$ch = curl_init();
foreach ($cururl as $key => $value) {
$options =  array(
    CURLOPT_URL => $api,
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POSTFIELDS => implode("\n", $value),
    CURLOPT_HTTPHEADER => array('Content-Type: text/plain'),
);
curl_setopt_array($ch, $options);
$result = curl_exec($ch);
$result =json_decode($result, true);
$success=$success+$result['success_mip'];
}
curl_close($ch);//关闭curl，释放资源
if($success>0){
 foreach ($value as $key_1 => $value_1) { 
  mysql_query("INSERT INTO {$prefix}_mip_url (url) VALUES ('".$value_1."')");
 }
}
return $success;
}
}

$serarray=array("main.php","main_menu.php","main_ipanel.php","main_right.php","main_right_main.php","manager.php","mobile.php");
if($_SESSION['groupid']==3){
 $filenow=$_SERVER['SCRIPT_NAME'];
 $filenow=str_replace("/adminc/","",$filenow);
 if (!in_array($filenow, $serarray)){
  		$smarty->assign('message', "您无权限管理此栏目"); // 跳转消息
		$smarty->assign('jumpurl', 'main_right.php'); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();
 }
}

?>