<?php
/**
 * 前台关于我们页面主文件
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

require_once('include/include_default.php');    // 调用默认固定标签
require_once('include/include_top.php');        // 调用头部标签

//require_once('include/include_contact.php');    // 调用联系我们标签
//require_once('include/include_down.php');       // 调用下载标签签
//require_once('include/include_news.php');       // 调用新闻标签
//require_once('include/include_person.php');     // 调用诚聘英才标签
//require_once('include/include_product.php');    // 调用产品标签
//require_once('include/include_resource.php');   // 调用资源标签
//require_once('include/include_vote.php');       // 调用投票标签
//require_once('include/include_blog.php');       // 调用博客标签

/**
 +-------------------------------------------------------------------
 * 主体处理程序
 +-------------------------------------------------------------------
 */ 
define("HIDETOP",1);

$defat=$_SERVER["REQUEST_URI"].($_SERVER["QUERY_STRING"]?"":"?");

$defat=preg_replace("/&page=[-a-zA-Z0-9\x{4e00}-\x{9fa5}]*/u","",$defat);

$pageurl=$defat;
$smarty->assign('pageurl', $pageurl);


$defat=preg_replace("/&orderby=[-a-zA-Z0-9\x{4e00}-\x{9fa5}]*/u","",$defat);

$defat=$root.$defat;
$smarty->assign('defat', $defat);
$smarty->assign('orderby', $_REQUEST['orderby']);
$keywordurl=preg_replace("/&keyword=[-a-zA-Z0-9\x{4e00}-\x{9fa5}]*/u","",$defat);
$keywordurl=preg_replace("/keyword=[-a-zA-Z0-9\x{4e00}-\x{9fa5}]*/u","",$keywordurl);
$keywordurl=preg_replace("/&lastkey=[-a-zA-Z0-9\x{4e00}-\x{9fa5}]*/u","",$keywordurl);
$smarty->assign('keywordurl', $keywordurl);

$numburl=preg_replace("/&d[0-9]{1,10}=[-a-zA-Z0-9\x{4e00}-\x{9fa5}]*/u","",$defat);
$smarty->assign('numburl', $numburl);


$priceurl=preg_replace("/&pricebet=[0-9-0-9]*/u","",$defat);
$smarty->assign('priceurl', $priceurl);



$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
$smarty->assign('page', $page);



$smarty->display($disk.'/'.'skins/'.$skins.$app.'/pcmobile.html');
?>