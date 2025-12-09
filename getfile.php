<?php
/**
 * 前台客服中心页面主文件
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author 梨子 http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v4.0 2007-06-10
 */
header("Content-type: text/html; charset=utf-8"); 
$contenttitle='实蝇鉴定手册&nbsp; <span class="l_w_1 uppercase3">Our books</span>'; 
require_once('include/config.php'); // 调用配置文件
require_once('include/db_mysql.php'); // 调用数据库类
require_once('include/common.inc.php'); // 调用公共配置文件
require_once('include/smarty_con.php'); // 调用smarty文件
require_once('include/function.php'); // 调用基本函数库
require_once('include/page.class.php'); // 调用分页类

require_once('include/include_default.php');    // 调用默认固定标签
require_once('include/include_top.php');        // 调用头部标签
//require_once('include/include_about.php');      // 调用关于我们标签
require_once('include/include_ad.php');         // 调用广告标签
require_once('include/include_article.php');    // 调用文章标签
//require_once('include/include_case.php');       // 调用项目标签
//require_once('include/include_contact.php');    // 调用联系我们标签
//require_once('include/include_down.php');       // 调用下载标签
require_once('include/include_link.php');       // 调用友情链接标签
//require_once('include/include_news.php');       // 调用新闻标签
//require_once('include/include_person.php');     // 调用诚聘英才标签
//require_once('include/include_product.php');    // 调用产品标签
//require_once('include/include_resource.php');   // 调用资源标签
//require_once('include/include_service.php');    // 调用客户服务标签
//require_once('include/include_vote.php');       // 调用投票标签
//require_once('include/include_blog.php');       // 调用博客标签


/**
 +-------------------------------------------------------------------
 * 主体处理程序
 +-------------------------------------------------------------------
 */ 

$act = empty($_GET['act']) ? 'list' : $_GET['act'];
$id=$_GET['id'];
$re1s = $db->query("select * from {$prefix}_product where id = '$id'");
$re1r = $db->getarray($re1s);



mysql_query("UPDATE {$prefix}_product SET hits = hits+1 WHERE id=$id");
$link=$re1r['bigpic'];
$re1r['bigpic']=$link;
if(!empty($re1r['bigpic'])){

$file_name = $re1r['bigpic'];
$file_dir =$_SERVER["DOCUMENT_ROOT"]."/upload/system/";
$file =@fopen($file_dir . $file_name,"r");


if(!$file) die('文件找不到');
Header("Content-type: application/octet-stream");
Header("Accept-Ranges: bytes");
Header("Accept-Length: ".filesize($file_dir . $file_name));
$ext=explode('.', $file_name);


$fn=str_replace(" ","-",$re1r['cn_title']);

Header("Content-Disposition: attachment; filename=".$fn.".".$ext[1]);

echo fread($file,filesize($file_dir.$file_name));


fclose ($file);
exit;
}

switch($act) {

	case 'list':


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
// 调用相对应的模板文件，$skins是默认风格，$language是默认语言
$smarty->display('skins/'.$skins.'/'.$language.'_books.html', cache_id('books.php'));
?>