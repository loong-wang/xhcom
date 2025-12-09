<?php
session_start();
ob_start(); //打开缓冲区
/**
 * 前台首页文件
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author 梨子 http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v4.0 2007-06-10
 */
 
define("MIP",true);
require_once('../include/config.php');             // 调用配置文件
require_once('../include/db_mysql.php');           // 调用数据库类
require_once('../include/common.inc.php');         // 调用公共配置文件
require_once('../include/smarty_con.php');         // 调用smarty文件
require_once('../include/function.php');           // 调用基本函数库
require_once('../include/page.class.php');         // 调用分页类

require_once('../include/include_default.php');    // 调用默认固定标签
require_once('../include/include_top.php');        // 调用头部标签
require_once('../include/include_about.php');      // 调用关于我们标签
require_once('../include/include_ad.php');         // 调用广告标签
//require_once('../include/include_article.php');    // 调用文章标签
require_once('../include/include_case.php');       // 调用项目标签
require_once('../include/include_contact.php');    // 调用联系我们标签
//require_once('../include/include_down.php');       // 调用下载标签
require_once('../include/include_link.php');       // 调用友情链接标签
require_once('../include/include_news.php');       // 调用新闻标签
//require_once('../include/include_person.php');     // 调用诚聘英才标签
require_once('../include/include_product.php');    // 调用产品标签
//require_once('../include/include_resource.php');   // 调用资源标签
//require_once('../include/include_service.php');    // 调用客户服务标签
require_once('../include/include_vote.php');       // 调用投票标签
require_once('../include/include_blog.php');       // 调用博客标签
require_once('../include/include_photo.php');      // 图片标签
require_once('php/common.php');      // 图片标签



$re1s = $db->query("select *,CONCAT('".$rturl."',prefix,'p-',route) as route from {$prefix}_product where ".SELECTOR."!='' and passed=1 and available=1 and hot=1 order by compositor asc,id desc limit 0, 6");
while($re1r = $db->getarray($re1s)) {
$re1r['title']=$re1r[$language."_title"];
$re1r['pic']=$root."/upload/system/".$re1r['pic'];
$re1r['time'] = date("Y-m-d" ,$re1r['time']);
$re1r['descrition'] = makedesction($re1r[$language.'_content'],80);
$mip_index_hot[] = smarrayall($re1r);
}
$smarty->assign('mip_index_hot', $mip_index_hot);
$smarty->display($disk.'/'.'mip/skins/index.html');
?>