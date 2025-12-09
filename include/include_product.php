<?php
/**
 * 产品栏目标签调用
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.0 2007-04-19
 */


/**
 +-------------------------------------------------------------------
 * 生成目录标签列表
 +-------------------------------------------------------------------
 * 
 +-------------------------------------------------------------------
 */

$re0s = $db->query("SELECT * FROM {$prefix}_product_dir_include where skins='$skins' and available=1");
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

	$re1s = $db->query("select * from {$prefix}_product_dir where did=0 $did order by compositor asc,id asc limit 0, 200");
	while($re1r = $db->getarray($re1s)) {
		$d = 0;
		$re2s = $db->query("select * from {$prefix}_product_dir where did={$re1r['id']} order by compositor asc,id asc limit 0, 300");
		while($re2r = $db->getarray($re2s)) {
			$re1r['dlist'][$d] = smarrayall($re2r);
			$re3s = $db->query("select * from {$prefix}_product_dir where did={$re2r['id']} order by compositor asc,id asc limit 0, 300");
			while($re3r = $db->getarray($re3s)) {
				$re1r['dlist'][$d]['dlist'][] = smarrayall($re3r);
			}
			$d++;
		}
		$product_dir_list_array[] = smarrayall($re1r);
	}
	$smarty->assign($re0r['title'], $product_dir_list_array);
}

/**
 +-------------------------------------------------------------------
 * 生成产品标签列表
 +-------------------------------------------------------------------
 * 代码调用名 title
 * 默认模板 skins
 * 调用模式 showmode 0 固定目录 1 Get方式获取目录
 * 固定(默认)目录 dirs[]
 * GET方式ID名 getname
 * 调用字数 showword
 * 显示条数 showitem
 * 排序类型 showorder
 * 排序方式 showsc
 * 选择分页样式 paginationstyle
 * 调用分页的程序页面 file
 * 是否启用 available
 * 代码说明 content
 +-------------------------------------------------------------------
 */

$re0s = $db->query("SELECT * FROM {$prefix}_product_include where skins='$skins' and available=1");
while($re0r = $db->getarray($re0s)) {


	// - 调用模式 showmode 0 固定目录 1 Get方式获取目录
	if($re0r['showmode'] == 1) { // Get调用目录
		$getname = $re0r['getname'];
		$id = intval($_REQUEST[$getname]);
		if (empty($id)) {
			// - 获取id为空情况下的默认目录
			$dirslist = ''; // 清空目录数据列表
			$list_ = explode("|", $re0r['dirs']);
			foreach ($list_ as $val) {
				$list__ = 'did='.$val.' || ';
				$dirslist = $dirslist.$list__;
			}
			$dirslist = substr($dirslist, 0, -4);

			if (empty($dirslist)) { // 如果为空值
				$did = 'where 1>2';
			} else {
				$did = 'and ('.$dirslist.') ';
			}
		} else { // id非空
			$re2s = $db->query("select * from {$prefix}_product_dir where id = '".$id."'");
			$re2r = $db->getarray($re2s);
			$did = '';
			if ($re2r['did'] == 0) {
				$re3s = $db->query("select * from {$prefix}_product_dir where did = '".$id."'");
				while($re3r = $db->getarray($re3s)) {
					$did .= 'did='.$re3r['id'].' || ';
					$re4s = $db->query("select * from {$prefix}_product_dir where did = '".$re3r['id']."'");
					while($re4r = $db->getarray($re4s)) {
						$did .= 'did='.$re4r['id'].' || ';
					}
				}
				$did = substr($did, 0, -4);
				if (empty($did)) { // 没有子目录的情况
					$did = 'and (did='.$id.')';
				} else {
					$did = 'and (did='.$id.' || '.$did.')';
				}
			} else {			
				$re3s = $db->query("select * from {$prefix}_product_dir where did = '".$id."'");
				while($re3r = $db->getarray($re3s)) {
					$did .= 'did='.$re3r['id'].' || ';
				}
				$did = substr($did, 0, -4);
				if (empty($did)) { // 没有子目录的情况
					$did = 'and (did='.$id.')';
				} else {
					$did = 'and (did='.$id.' || '.$did.')';
				}
			}
		}

	} else { // 调用固定目录
		
		$dirslist = ''; // 清空目录数据列表
		$list_ = explode("|", $re0r['dirs']);
		foreach ($list_ as $val) {
			$list__ = 'did='.$val.' || ';
			$dirslist = $dirslist.$list__;
		}
		$dirslist = substr($dirslist, 0, -4);

		if (empty($dirslist)) { // 如果为空值
			$did = 'and 1>2';
		} else {
			$did = 'and ('.$dirslist.') ';
		}
	}

	// - 总记录数

	$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_product where passed=1 and available=1 $did order by id asc")); // 总记录条数
	$total   = $tal['total'];

	// - 输出数据

	$perpage = empty($_GET['pe']) ? $re0r['showitem'] : $_GET['pe']; // 每页显示记录条数
	$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
	$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据

	$showorder = $re0r['showorder'];
	$showsc    = $re0r['showsc'];
	$re1s = $db->query("SELECT * FROM {$prefix}_product where passed=1 and available=1 $did order by compositor asc,$showorder $showsc limit $pbegin, $perpage");
	$product_array = '';
	while($re1r = $db->getarray($re1s)) {
		$re1r['time_year'] = date("Y-m-d H:i:s", $re1r['time']);
		$re1r['time_y'] = date("Y", $re1r['time']);
		$re1r['time_m'] = date("m", $re1r['time']);
		$re1r['time_d'] = date("d", $re1r['time']);
		$re1r['time_h'] = date("H", $re1r['time']);
		$re1r['time_i'] = date("i", $re1r['time']);
		$re1r['time_s'] = date("s", $re1r['time']);
		$re1r['cn_title'] = msubstr($re1r['cn_title'], 0, $re0r['showword'], 'utf-8', '..');
		$re1r['tk_title'] = msubstr($re1r['tk_title'], 0, $re0r['showword'], 'utf-8', '..');
		$re1r['en_title'] = msubstr($re1r['en_title'], 0, $re0r['showword']*2, 'utf-8', '..');
		$re2s = $db->query("select * from {$prefix}_product_dir where id = '".$re1r['did']."'");
		$re2r = $db->getarray($re2s);
		$re1r['d_cn_title'] = $re2r['cn_title'];
		$re1r['d_tk_title'] = $re2r['tk_title'];
		$re1r['d_en_title'] = $re2r['en_title'];

		$product_array[] = smarrayall($re1r);
	}
	$smarty->assign($re0r['title'], $product_array);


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
	$smarty->assign($re0r['title']."_page_tk", $fpage->show($paginationstyle_tk)); // 输出简体分页
	$smarty->assign($re0r['title']."_page_en", $fpage->show($paginationstyle_en)); // 输出简体分页

	// 输出父级目录信息

	if($re0r['showmode'] == 1) { // Get调用目录
		$did = intval($_GET[$re0r['getname']]);
		if (empty($did)) { // did为空
			$smarty->assign($re0r['title']."_d_cn_title",$re0r['d_name_cn']);
			$smarty->assign($re0r['title']."_d_tk_title",$re0r['d_name_tk']);
			$smarty->assign($re0r['title']."_d_en_title",$re0r['d_name_en']);
		} else {
			$re3s=$db->query("SELECT * FROM {$prefix}_product_dir where id='$did'");
			$re3r=$db->getarray($re3s);
			$smarty->assign($re0r['title']."_d_cn_title",$re3r['cn_title']);
			$smarty->assign($re0r['title']."_d_tk_title",$re3r['tk_title']);
			$smarty->assign($re0r['title']."_d_en_title",$re3r['en_title']);
		}

	} else { // 调用固定目录
		$smarty->assign($re0r['title']."_d_cn_title",$re0r['d_name_cn']);
		$smarty->assign($re0r['title']."_d_tk_title",$re0r['d_name_tk']);
		$smarty->assign($re0r['title']."_d_en_title",$re0r['d_name_en']);
	}
}
?>