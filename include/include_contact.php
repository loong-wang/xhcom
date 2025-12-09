<?php
/**
 * 联系我们栏目标签调用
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

$re0s = $db->query("SELECT * FROM {$prefix}_contact_include where skins='$skins' and available=1");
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

	$re1s = $db->query("SELECT * FROM {$prefix}_contact where available=1 $did order by compositor asc,id asc limit 50");
	$contact_dir_array = '';
	while($re1r = $db->getarray($re1s)) {
	$re1r['title']=$re1r[$language."_title"];
	$re1r['pic']=$re1r[$language."_pic"];
		$contact_dir_array[] = smarrayall($re1r);
	}
	$smarty->assign($re0r['title'], $contact_dir_array);
}
/**
 +-------------------------------------------------------------------
 * 生成联系我们标签列表
 +-------------------------------------------------------------------
 * 代码调用名 title
 * 默认模板 skins
 * 调用模式 showmode 0 固定目录 1 Get方式获取目录
 * 固定(默认)目录 dirs
 * GET方式ID名 getname
 * 调用字数 showword
 * 是否启用 available
 * 代码说明 content
 +-------------------------------------------------------------------
 */

$re0s = $db->query("SELECT * FROM {$prefix}_contact_include where skins='$skins' and available=1");
while($re0r = $db->getarray($re0s)) {

	// - 调用模式 showmode 0 固定目录 1 Get方式获取目录
	if($re0r['showmode'] == 1) { // Get调用目录
		$getname = $re0r['getname'];
		$id = intval($_REQUEST[$getname]);
		if (empty($id)) {
			// - 获取id为空情况下的默认目录
			if (empty($re0r['dir'])) { // 如果为空值
				$id = 0;
			} else {
				$id = $re0r['dir'];
			}
		} else { // id非空
			$id = $id;
		}

	} else { // 调用固定目录
		if (empty($re0r['dir'])) { // 如果为空值
			$id = 0;
		} else {
			$id = $re0r['dir'];
		}
	}

	// - 输出数据

	$re1s = $db->query("select * from {$prefix}_contact where id = '$id'");
	$re1r = $db->getarray($re1s);
	if ($re0r['showword'] > 0) {
		$re1r['cn_content'] = msubstr($re1r['cn_content'], 0, $re0r['showword'], 'utf-8', '..');
		$re1r['tk_content'] = msubstr($re1r['tk_content'], 0, $re0r['showword'], 'utf-8', '..');
		$re1r['en_content'] = msubstr($re1r['en_content'], 0, $re0r['showword']*2, 'utf-8', '..');		
	}
	$viewlist = '';

	$viewlist = smarrayall($re1r);	
	$smarty->assign($re0r['title'].'_view', $viewlist); // 定义显示数组
	
}
?>