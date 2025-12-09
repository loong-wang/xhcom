<?php
require_once('purview.php'); // 后台安全权限文件
require_once('../include/function.php'); // 调用函数库


$smarty->assign('setup', $setup);
$smarty->assign('opensms', $opensms);
/**
 * 后台主文件
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-04-19
 */

/**
 +-------------------------------------------------------------------
 * 调用模板文件
 +-------------------------------------------------------------------
 */

$fileurl="../ordercache.php";
if(file_exists($fileurl)){
$fp=fopen($fileurl,"r");
$counter=fgets($fp,9);
fclose($fp);
}
$smarty->assign('counter', $counter);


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




$re1s = $db->query("select * from {$prefix}_moo_form where display=1  order by addtime asc");
while($re1r = $db->getarray($re1s)) {
$form_list[] = smarrayall($re1r);
}
$smarty->assign('form_list', $form_list);





$smarty->display('skins/'.$b_skins.'/main.html');
?>