<?php

/**
 * 前台首页文件
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author 梨子 http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v4.0 2007-06-10
 */
 

require_once('include/config.php');             // 调用配置文件
require_once('include/db_mysql.php');           // 调用数据库类
require_once('include/common.inc.php');         // 调用公共配置文件
require_once('include/smarty_con.php');         // 调用smarty文件
require_once('include/function.php');           // 调用基本函数库
require_once('include/page.class.php');         // 调用分页类


require_once('include/include_top.php');        // 调用头部标签
require_once('include/include_default.php');    // 调用默认固定标签
require_once('include/include_about.php');      // 调用关于我们标签
require_once('include/include_ad.php');         // 调用广告标签
//require_once('include/include_article.php');    // 调用文章标签
require_once('include/include_case.php');       // 调用项目标签
require_once('include/include_contact.php');    // 调用联系我们标签
//require_once('include/include_down.php');       // 调用下载标签
require_once('include/include_news.php');       // 调用新闻标签
//require_once('include/include_person.php');     // 调用诚聘英才标签
require_once('include/include_product.php');    // 调用产品标签
//require_once('include/include_resource.php');   // 调用资源标签
//require_once('include/include_service.php');    // 调用客户服务标签
require_once('include/include_vote.php');       // 调用投票标签
require_once('include/include_blog.php');       // 调用博客标签
require_once('include/include_photo.php');      // 图片标签
// 为了程序效率，可以用“//”注释掉一些不需要的调用

//function convertCurrency($from, $to, $amount){
//$data = file_get_contents("http://www.baidu.com/s?wd={$from}%20{$to}&rsv_spt={$amount}");
//preg_match("/<div>1\D*=(\d*\.\d*)\D*<\/div>/",$data, $converted);
//$converted = preg_replace("/[^0-9.]/", "", $converted[1]);
//return number_format(round($converted, 3), 2);
//}
//$get_cur = convertCurrency("USD", "CNY", "1");
//echo $get_cur;
$y=0;
foreach( HELPER::$qlrule as $key => $value){
 $qlatt[$y]=array('qlid'=>$key,'qlvalue'=>$value);
 $y++;
}
$smarty->assign('qlatt', $qlatt);

$y=0;
foreach( HELPER::$srrule as $key => $value){
 $sratt[$y]=array('srid'=>$key,'srvalue'=>$value);
 $y++;
}


$y=0;
foreach( HELPER::$mulrule as $key => $value){
 $muatt[$y]=array('muid'=>$key,'muvalue'=>$value);
 $y++;
}
$smarty->assign('muatt', $muatt);



$smarty->assign('sratt', $sratt);

$modset=array("sr"=>"生日号","ql"=>"情侣号","fengshui"=>"风水号");
if($_REQUEST['modset']){
 $smarty->assign('modsettitle', $modset[$_REQUEST['modset']]);
}


$re1s = $db->query("select CONCAT('".$rturl."',prefix,route) as route,id,did,cn_title,tk_title,en_title,compositor,available,type from {$prefix}_product_dir order by compositor asc,id asc");
$prodir=array();
while($re1r = $db->getarray($re1s)) {
 $prodir[]=array('id'=>$re1r['id'], 'parent'=>$re1r['did'], 'title' => $re1r[$language.'_title'],'compositor'=> $re1r['compositor'],'available'=> $re1r['available'],'type'=> $re1r['type'],'route'=> $re1r['route']);
}
$smarty->assign('prodir', $prodir);
/**
 +-------------------------------------------------------------------
 * 主体处理程序
 +-------------------------------------------------------------------
 */ 

$act = empty($_GET['act']) ? 'list' : $_GET['act'];
//
//$re1s = $db->query("select * from {$prefix}_product");
//while($re1r = $db->getarray($re1s)) {
//if(empty($re1r['route'])){
//$id=$re1r['id'];
//mysql_query("UPDATE {$prefix}_product SET route = '".md5($id).".html' WHERE id=".$id);
//}
//}


$indexcur="curthis";
$smarty->assign('indexcur', $indexcur);



switch($act) {

	case 'list':

$smarty->assign('index480', getnews(480,3,'hot'));
$smarty->assign('index478', getnews(478,8,'hot'));






$smarty->assign('index449', getnews(449,6,'news'));
if($app){
$re1s = $db->query("select *, a.".$language."_title as moudel_title,CONCAT('".$rturl."',b.prefix,b.route) as route,a.did as fid from {$prefix}_phone_index a left join {$prefix}_product_dir b on a.did = b.id order by a.compositor asc,a.id asc");


while($re1r = $db->getarray($re1s)) {
if(!empty($re1r['url'])) $re1r['route']=$re1r['url'];
$re1r['title']=$re1r[$language."_title"];
$re1r['bewrite']=$re1r[$language."_bewrite"];
$re1r['informatoin']=$re1r[$language."_informatoin"];
if($re1r['news']+$re1r['hot']==2){
$addon=" news=1 and hot";
}elseif($re1r['news']){
$addon='news';
}elseif($re1r['hot']){
$addon='hot';
}




if(empty($re1r['moudel'])) $re1r['article']=getnews($re1r['fid'],$re1r['number'],$addon);

$app_index[] = smarrayall($re1r);
}
$smarty->assign('app_index', $app_index);
}
















		break;
		

}


/* ***********************************************************
* 调用模板文件
*********************************************************** */
$smarty->assign('act', $act);
$setuplist = smarrayall($setup);
$smarty->assign('setup', $setuplist); // 定义显示数组
$smarty->assign('ptime', ptime($time_start)); // 程序结束时间
$smarty->assign('c_userid', $c_userid); // Cookie userid
$smarty->assign('c_username', $c_username);  // Cookie username
//$smarty->display('skins/'.$skins.'/zt_index.html');
// 调用相对应的模板文件，$skins是默认风格，$language是默认语言
//echo '程序运行时间:'.ptime($time_start);

$smarty->display($disk.'/'.'skins/'.$skins.$app.'/index.html');
require_once('seo.php');  
?>