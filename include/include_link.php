<?php
/**
 * 友情链接栏目标签调用
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.0 2007-08-22
 */


/**
 +-------------------------------------------------------------------
 * 生成目录标签列表
 +-------------------------------------------------------------------
 * 
 +-------------------------------------------------------------------
 */

$re0s = $db->query("SELECT * FROM {$prefix}_link_include where skins='$skins' and available=1");
while($re0r = $db->getarray($re0s)) {

	$dirslist = ''; // 清空目录数据列表
	$list_ = explode("|", $re0r['dirs']);
	foreach ($list_ as $val) {
		$list__ = 'id='.$val.' || ';
		$dirslist = $dirslist.$list__;
	}
	$dirslist = substr($dirslist, 0, -4);

	if (empty($dirslist)) {
		$did = 'and 1>2';
	} else {
		$did = 'and '.$dirslist;
	}

	// 如果为调用所有目录
	if ($re0r['includetype'] == 0) {
		$did = '';
	}

	// - 输出数据

	$re1s = $db->query("SELECT * FROM {$prefix}_link where ".SELECTOR."!='' and available=1 $did order by compositor asc,id asc limit 50");
	$link_dir_array = '';
	while($re1r = $db->getarray($re1s)) {
	$re1r['title']=$re1r[$language."_title"];
		$link_dir_array[] = smarrayall($re1r);
	}
	$smarty->assign($re0r['title'], $link_dir_array);
}

?>