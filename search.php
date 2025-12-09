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

$act = empty($_GET['act']) ? 'list' : $_GET['act'];

$baimg="product.jpg";
$smarty->assign('baimg', $baimg);

$isproduct=1;
$smarty->assign('isproduct', $isproduct);
 
 
$lefttitle['cn']="产品展厅";
$lefttitle['en']="PRODUCTS";
$lefttitle=$lefttitle[$language];
$smarty->assign('lefttitle', $lefttitle);



//首页&gt;&gt;大众健康
$keyword=$_REQUEST['keyword'];
$keyword=htmlspecialchars($keyword);
if(empty($keyword)){
die("ERROR");
}
$smarty->assign('keyword', $keyword);
$keywor_url_1=$_GET['keyword'];
$keywor_url_2=rawurlencode($_REQUEST['keyword']);

$keyword=mysql_real_escape_string(rawurldecode($keyword));

$condition=$_REQUEST['condition'];$smarty->assign('condition', $condition);
$select=$_REQUEST['select'];$smarty->assign('select', $select);
$language=$_REQUEST['language'];

if(!empty($language)) $la="language=".$language."&";
if(empty($keywor_url_1)){
Header("Location: search.php?".$la."keyword=$keywor_url_2&condition=$condition&select=$select");
}

if(empty($select)){
$select="1=1";
}else{
$thisid=toid($_GET['select']); //得到所有下级ID
$select="did in($thisid)";
}


if(empty($condition)){

$condition="{$language}_title LIKE '%".$keyword."%' or {$language}_content LIKE '%".$keyword."%' or  {$language}_seo_title LIKE '%".$keyword."%' or {$language}_seo_keyword LIKE '%".$keyword."%' or {$language}_seo_desc LIKE '%".$keyword."%'";
}else{
$condition="$condition LIKE '%".$keyword."%'";
}




$sql="
(SELECT p.time,p.available,p.id,CONCAT('".$rturl."',p.prefix,'p-',p.route) as route,p.{$language}_title,p.{$language}_bewrite,p.{$language}_content,p.pic,p.{$language}_seo_title,p.{$language}_seo_keyword,p.{$language}_seo_desc from {$prefix}_product p where {$language}_title!='' and  $select and available=1 and $condition)
union ALL
(SELECT  UNIX_TIMESTAMP() as 'd.time',d.available,d.id,CONCAT('".$rturl."',d.prefix,d.route) as route,d.{$language}_title,d.{$language}_bewrite,d.{$language}_content,d.pic,d.{$language}_seo_title,d.{$language}_seo_keyword,d.{$language}_seo_desc from {$prefix}_product_dir d where {$language}_title!='' and  $select and available=1 and $condition)";




		$perpage = empty($_GET['pe']) ? 12 : $_GET['pe']; // 每页显示记录条数
		$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
		$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据
		$total   =$db->getcount($sql);
		$smarty->assign('total', $total);
$re1s = $db->query("$sql limit $pbegin, $perpage");



while($re1r = $db->getarray($re1s)) {
	    $prnew[]=HELPER::mak_array($re1r);		
		
}
$smarty->assign('listarray', $prnew);
		// - 分页
		$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
		$smarty->assign('page', $fpage->show(8)); // 输出分页
		$smarty->assign('url', base64_encode($fpage->_get_url($page))); // 记住url，以便返回

/* ***********************************************************
* 调用模板文件
*********************************************************** */
$smarty->assign('act', $act);
$setuplist = smarrayall($setup);
$smarty->assign('setup', $setuplist); // 定义显示数组
$smarty->assign('ptime', ptime($time_start)); // 程序结束时间
$smarty->assign('c_userid', $c_userid); // Cookie userid
$smarty->assign('c_username', $c_username);  // Cookie username
//echo ptime($time_start);
//$smarty->display('skins/'.$skins.'/cn_about.html'); // 只调中文默板
// 调用相对应的模板文件，$skins是默认风格，$language是默认语言
$file = 'search.php';
$cache_id = cache_id($file);
$smarty->display('skins/'.$skins.$app.'/search.html', cache_id('search.php'));
?>