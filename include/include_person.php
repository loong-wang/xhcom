<?php
/**
 * 诚聘英才栏目标签调用
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.0 2007-04-19
 */



/**
 +-------------------------------------------------------------------
 * 生成诚聘英才标签列表
 +-------------------------------------------------------------------
 * 代码调用名 title
 * 默认模板 skins
 * 调用模式 showmode 0 固定目录 1 Get方式获取目录
 * 固定(默认)目录 dirs[]
 * GET方式ID名 getname
 * 标题调用字数 showword
 * 简介调用字数 showbewrite
 * 内容调用字数 showcontent
 * 每页显示条数 showitem
 * 排序类型 showorder
 * 排序方式 showsc
 * 选择分页样式 paginationstyle
 * 调用分页的程序页面 file
 * 是否启用 available
 * 代码说明 content
 +-------------------------------------------------------------------
 */

$re0s = $db->query("SELECT * FROM {$prefix}_person_include where skins='$skins' and available=1");
while($re0r = $db->getarray($re0s)) {

	// - 总记录数

	$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_person where available=1 order by id asc")); // 总记录条数
	$total   = $tal['total'];

	// - 输出数据

	$perpage = empty($_GET['pe']) ? $re0r['showitem'] : $_GET['pe']; // 每页显示记录条数
	$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
	$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据

	$showorder = $re0r['showorder'];
	$showsc    = $re0r['showsc'];
	$re1s = $db->query("SELECT * FROM {$prefix}_person where available=1 order by compositor asc,time desc limit $pbegin, $perpage");
	$person_dir_array = '';
	$person_array = '';
	while($re1r = $db->getarray($re1s)) {
		$re1r['time_year'] = date("Y-m-d H:i:s", $re1r['time']);
		$re1r['time_y'] = date("Y", $re1r['time']);
		$re1r['time_m'] = date("m", $re1r['time']);
		$re1r['time_d'] = date("d", $re1r['time']);
		$re1r['time_h'] = date("H", $re1r['time']);
		$re1r['time_i'] = date("i", $re1r['time']);
		$re1r['time_s'] = date("s", $re1r['time']);
		$re1r['place'] = msubstr($re1r['place'], 0, $re0r['showword'], 'utf-8', '..');		
		

		$person_array[] = smarrayall($re1r);
	}
	$smarty->assign($re0r['title'], $person_array);

	// - 分页处理

	$paginationstyle = $re0r['paginationstyle'];
	if ($paginationstyle == 1 or $paginationstyle == 3 or $paginationstyle == 4 or $paginationstyle == 7) {
		$paginationstyle_cn = $paginationstyle.'0'; // 简
		$paginationstyle_tk = $paginationstyle.'1'; // 繁
		$paginationstyle_en = $paginationstyle.'2'; // 英
	} else {
		$paginationstyle_cn = $paginationstyle;
		$paginationstyle_tk = $paginationstyle;
		$paginationstyle_en = $paginationstyle;
	}

	$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
	$smarty->assign($re0r['title']."_page", $fpage->show($paginationstyle_cn)); // 输出简体分页
	$smarty->assign($re0r['title']."_page_tk", $fpage->show($paginationstyle_tk)); // 输出繁体分页
	$smarty->assign($re0r['title']."_page_en", $fpage->show($paginationstyle_en)); // 输出英文分页
	
}
?>