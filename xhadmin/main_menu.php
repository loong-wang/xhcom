<?php
/**
 * 左侧菜单主文件
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-04-19
 */
require_once('purview.php'); // 后台安全权限文件
require_once('../include/function.php'); // 调用函数库
$act = empty($_GET['act']) ? 'basis' : $_GET['act'];
$smarty->assign('admin', $admin);
/**
 +-------------------------------------------------------------------
 * 主体处理程序 
 +-------------------------------------------------------------------
 * 
 +-------------------------------------------------------------------
 */
// 权限管理
$groupid = $_SESSION['groupid'];
$re1s = $db->query("select * from {$prefix}_groups where id = '$groupid'");
$re1r = $db->getarray($re1s);
$viewlist = smarrayall($re1r);
$smarty->assign('purview', $viewlist); // 定义显示数组

// 插件列表
$i = 0;
$res = $db->query("select * from {$prefix}_plugins order by id asc limit 0, 25");
while($rer = $db->getarray($res)) {	
	$rer['i'] = $i+1;
	$i++;
	$plugins_list_array[] = smarrayall($rer);
}
$smarty->assign('plugins_total', count($plugins_list_array));
$smarty->assign('plugins_list', $plugins_list_array);


$thisyear=date("Y-m-d",time());$smarty->assign('thisyear', $thisyear);
$lastyear=(date("Y")-10)."-".date("m-d");$smarty->assign('lastyear', $lastyear);
$re1s = $db->query("select * from {$prefix}_product_dir where did=0  order by compositor asc,id asc limit 0, 200");
while($re1r = $db->getarray($re1s)) {
	$d = 0;
	$re2s = $db->query("select * from {$prefix}_product_dir where did={$re1r['id']} order by compositor asc,id asc limit 0, 300");
	while($re2r = $db->getarray($re2s)) {


if($re2r['type']!='info'){
$re2r['myurl']="product.php?did=".$re2r['id']."&key=cn_title&available=2&stime=".$lastyear."&etime=".$thisyear."&ss=&order=compositor&sc=asc&pe=20&act=list&ser=1&Submit=%E6%90%9C%E7%B4%A2";
}else{
$re2r['myurl']="product_dir.php?act=edit&id=".$re2r['id'];
}


	$re1r['dlist'][$d] = smarrayall($re2r);
	$d++;
	}
	
	



if($re1r['type']!='info'){
$re1r['myurl']="product.php?did=".$re1r['id']."&key=cn_title&available=2&stime=".$lastyear."&etime=".$thisyear."&ss=&order=compositor&sc=asc&pe=20&act=list&ser=1&Submit=%E6%90%9C%E7%B4%A2";
}else{
$re1r['myurl']="product_dir.php?act=edit&id=".$re1r['id'];
}



$article_dir_list_array[] = smarrayall($re1r);
}
$smarty->assign('article_dir', $article_dir_list_array);
$smarty->assign('setup', $setup);
/**
 +-------------------------------------------------------------------
 * 调用模板文件
 +-------------------------------------------------------------------
 */ 
$smarty->assign('act', $act);
$smarty->display('skins/'.$b_skins.'/main_menu.html');
?>