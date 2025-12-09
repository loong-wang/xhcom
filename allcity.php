<?php
session_start();
ob_start(); //打开缓冲区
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
require_once('include/include_link.php');       // 调用友情链接标签
require_once('include/include_news.php');       // 调用新闻标签
//require_once('include/include_person.php');     // 调用诚聘英才标签
require_once('include/include_product.php');    // 调用产品标签
//require_once('include/include_resource.php');   // 调用资源标签
//require_once('include/include_service.php');    // 调用客户服务标签
require_once('include/include_vote.php');       // 调用投票标签
require_once('include/include_blog.php');       // 调用博客标签
require_once('include/include_photo.php');      // 图片标签


//$list=array();
//$re1s = $db->query("select * from php_citys where text!='辖区' order by parentid asc");
//while($re1r = $db->getarray($re1s)) {
// if($re1r['parentid']==0){
//   $city=array("name"=>$re1r['text'],"pinyin"=>$re1r['pinyin'],"citys"=>array());
//   $list[$re1r['id']]=$city;
// }else{
//   $modcity=array("name"=>$re1r['text'],"pinyin"=>$re1r['pinyin']);
//   array_push($list[$re1r['parentid']]['citys'],$modcity);
// }
//}
//$smarty->assign('list', $list);
function IsAllChinese($str)
 {
  $len = preg_match('/^[\x{4e00}-\x{9fa5}]+$/u',$str);
  if ($len)
   {
    return true;
   }
    return false;
}

$re1s = $db->query("select a.*,c.pinyin from {$prefix}_area_count a left join {$prefix}_citys c on a.area=c.text order by a.count desc");
while($re1r = $db->getarray($re1s)) {
if(!IsAllChinese($re1r['area'])) continue;
 if($re1r['super']==""){
   $city=array("name"=>$re1r['area'],"pinyin"=>$re1r['pinyin'],"citys"=>array());
   $list[$re1r['area']]=$city;
 }else{
   $modcity=array("name"=>$re1r['area'],"pinyin"=>$re1r['pinyin']);
   array_push($list[$re1r['super']]['citys'],$modcity);
 }

}
$smarty->assign('list', $list);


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

$smarty->display($disk.'/'.'skins/'.$skins.$app.'/allcity.html');

?>