<?php


require_once('include/config.php');             // 调用配置文件
require_once('include/db_mysql.php');           // 调用数据库类
require_once('include/common.inc.php');         // 调用公共配置文件
require_once('include/smarty_con.php');         // 调用smarty文件
require_once('include/function.php');           // 调用基本函数库
require_once('include/page.class.php');         // 调用分页类

require_once('include/include_default.php');    // 调用默认固定标签
require_once('include/include_top.php');        // 调用头部标签
//require_once('include/include_about.php');      // 调用关于我们标签
require_once('include/include_ad.php');         // 调用广告标签
//require_once('include/include_article.php');    // 调用文章标签
//require_once('include/include_case.php');       // 调用项目标签
//require_once('include/include_contact.php');    // 调用联系我们标签
//require_once('include/include_down.php');       // 调用下载标签
require_once('include/include_link.php');       // 调用友情链接标签
//require_once('include/include_news.php');       // 调用新闻标签
//require_once('include/include_person.php');     // 调用诚聘英才标签
require_once('include/include_product.php');    // 调用产品标签
//require_once('include/include_resource.php');   // 调用资源标签
//require_once('include/include_service.php');    // 调用客户服务标签
//require_once('include/include_vote.php');       // 调用投票标签
//require_once('include/include_blog.php');       // 调用博客标签
$re1s = $db->query("select id,did,cn_title,tk_title,en_title,compositor,available,type,CONCAT('".$rturl."',prefix,route) as route from {$prefix}_product_dir order by compositor asc,id asc");
$prodir=array();
while($re1r = $db->getarray($re1s)) {
 $prodir[]=array('id'=>$re1r['id'], 'parent'=>$re1r['did'], 'name' => $re1r[$language.'_title'],'compositor'=> $re1r['compositor'],'available'=> $re1r['available'],'type'=> $re1r['type'],'route'=> $re1r['route']);
}
$smarty->assign('sitemap', TREE::parseTree($prodir,0));


$smarty->display($disk.'/'.'skins/'.$skins.$app.'/sitemap.html');