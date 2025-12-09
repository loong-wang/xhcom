<?php
/**
 * 图片栏目标签调用
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.0 2007-01-26
 */


/**
 +-------------------------------------------------------------------
 * 生成目录标签列表
 +-------------------------------------------------------------------
 * 
 +-------------------------------------------------------------------
 */

$re0s = $db->query("SELECT * FROM {$prefix}_photo_dir_include where skins='$skins' and available=1");
while($re0r = $db->getarray($re0s)) {
	$dirslist = ''; // 清空目录数据列表
	$list_ = explode("|", $re0r['dirs']);
	foreach ($list_ as $val) {
		$list__ = 'id='.$val.' || ';
		$dirslist = $dirslist.$list__;
	}
	$dirslist = substr($dirslist, 0, -4);
	$total = count($list_) - 1;

	if (empty($dirslist)) {
		$did = 'where 1>2';
	} else {
		$did = 'where ('.$dirslist.') ';
	}


	// - 输出数据
	$i = 0;
	if ($re0r['includetype'] == 0) { // 如果为调用所有目录
		$re1s = $db->query("SELECT * FROM {$prefix}_photo_dir where did=0 and available=1 order by compositor asc,id asc limit 50");
	} else {
		$re1s = $db->query("SELECT * FROM {$prefix}_photo_dir $did and did=0 and available=1 order by compositor asc,id asc limit 50");
	}
	$photo_dir_array = '';
	while($re1r = $db->getarray($re1s)) {
		$i++;
		$re2s = $db->query("select * from {$prefix}_photo_dir $did and did={$re1r['id']} and available=1 order by compositor asc,id desc limit 0, 100");
		while($re2r = $db->getarray($re2s)) {
			$i++;
			$re1r['dlist'][] = smarrayall($re2r);
		}
		$re1r['compart'] = $i>$total ? '' : $compart; // 顶部菜单分隔符,可以自已替换			
		$photo_dir_array[] = smarrayall($re1r);
	}
	$smarty->assign($re0r['title'], $photo_dir_array);
}

/**
 +-------------------------------------------------------------------
 * 生成图片标签列表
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
 * 图片类型 showpic 0 所有图片 1图片图片 2非图片图片
 * 选择分页样式 paginationstyle
 * 调用分页的程序页面 file
 * 是否启用 available
 * 代码说明 content
 +-------------------------------------------------------------------
 */

$re0s = $db->query("SELECT * FROM {$prefix}_photo_include where skins='$skins' and available=1");
while($re0r = $db->getarray($re0s)) {


	// - 图片类型 showpic 0 所有图片 1图片图片 2非图片图片

	if (empty($re0r['showpic'])) {
		$showpic = '';
	} elseif ($re0r['showpic']==1) {
		$showpic = 'and pic != "" ';
	} elseif ($re0r['showpic']==2) {
		$showpic = 'and pic == "" ';
	}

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
			$re2s = $db->query("select * from {$prefix}_photo_dir where id = '".$id."'");
			$re2r = $db->getarray($re2s);
			$did = '';
			if ($re2r['did'] == 0) {
				$re3s = $db->query("select * from {$prefix}_photo_dir where did = '".$id."'");
				while($re3r = $db->getarray($re3s)) {
					$did .= 'did='.$re3r['id'].' || ';
				}
				$did = substr($did, 0, -4);
				if (empty($did)) { // 没有子目录的情况
					$did = 'and (did='.$id.')';
				} else {
					$did = 'and (did='.$id.' || '.$did.')';
				}
			} else {
				$did = 'and did='.$id.' ';
			}
		}

	} else { // 调用固定目录
		$dirslist = ''; // 清空目录数据列表
		$list_ = explode("|", $re0r['dirs']);
		foreach ($list_ as $val) {
			$list__ = 'did='.$val.' || ';
			$dirslist = $dirslist.$list__;
			$re3s = $db->query("select * from {$prefix}_photo_dir where did = '".$val."'");
			while($re3r = $db->getarray($re3s)) {
				$list__ = 'did='.$re3r['id'].' || ';
				$dirslist = $dirslist.$list__;
			}
		}
		$dirslist = substr($dirslist, 0, -4);

		if (empty($dirslist)) { // 如果为空值
			$did = 'and 1>2';
		} else {
			$did = 'and ('.$dirslist.') ';
		}
	}

	// - 总记录数

	$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_photo where passed=1 $did $showpic order by id asc")); // 总记录条数
	$total   = $tal['total'];

	// - 输出数据
	
	$i     = 0;
	$perpage = empty($_GET['pe']) ? $re0r['showitem'] : $_GET['pe']; // 每页显示记录条数
	$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
	$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据

	$showorder = $re0r['showorder'];
	$showsc    = $re0r['showsc'];
	$re1s = $db->query("SELECT * FROM {$prefix}_photo where passed=1 $did $showpic order by ontop desc, $showorder $showsc limit $pbegin, $perpage");
	$photo_array = '';
	while($re1r = $db->getarray($re1s)) {
		$i++;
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
		$re2s = $db->query("select * from {$prefix}_photo_dir where id = '".$re1r['did']."'");
		$re2r = $db->getarray($re2s);
		$re1r['d_cn_title'] = $re2r['cn_title'];
		$re1r['d_tk_title'] = $re2r['tk_title'];
		$re1r['d_en_title'] = $re2r['en_title'];

		$ico = '';
		$ytime = time() - $re1r['time'];
		if($ytime <= $re1r['newsday']){
			if($re1r['news']==1){
				$ico = " <IMG SRC=skins/".$skins."/images/new.gif BORDER=0>";
			}
		}
		if($re1r['hot']==1) {
			$ico .= " <IMG SRC=skins/".$skins."/images/hot.gif BORDER=0>";
		}
		if($re1r['ontop']==1){
			$ico .= " <IMG SRC=skins/".$skins."/images/ontop.gif BORDER=0>";
		}
		$re1r['ico'] = $ico;
		
		// 处理图片
		$phu  = explode('$$$', $re1r['photourl']);		
		$phun = count($phu);
		for($i=0; $i<$phun; $i++) {
			$du['photourl'] = $phu[$i];
			$df = explode('|', $du['photourl']);
			$df['photourl'] = $df[1];
			$df['photopre'] = $df[0];
			$downurl = substr($df['photourl'], 0, 5);
			if ($downurl == "photo") {
				$re1r['dlist'][]['pic'] =  'upload/down/'.$df['photourl'];
			} else {
				$re1r['dlist'][]['pic'] =  $df['photourl'];
			}			
		}
		
		$photo_array[] = smarrayall($re1r);
	}
	$smarty->assign($re0r['title'], $photo_array);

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
			$smarty->assign($re0r['title']."_d_cn_title", $re0r['d_name_cn']);
			$smarty->assign($re0r['title']."_d_tk_title", $re0r['d_name_tk']);
			$smarty->assign($re0r['title']."_d_en_title", $re0r['d_name_en']);
			$smarty->assign($re0r['title']."_d_id", $re0r['id']);
		} else {
			$re3s = $db->query("SELECT * FROM {$prefix}_photo_dir where id='$did'");
			$re3r = $db->getarray($re3s);
			$smarty->assign($re0r['title']."_d_cn_title", $re3r['cn_title']);
			$smarty->assign($re0r['title']."_d_tk_title", $re3r['tk_title']);
			$smarty->assign($re0r['title']."_d_en_title", $re3r['en_title']);
			$smarty->assign($re0r['title']."_d_id", $re3r['id']);
		}

	} else { // 调用固定目录
		$list_ = explode("|", $re0r['dirs']);
		$re3s = $db->query("SELECT * FROM {$prefix}_photo_dir where id='$list_[0]'");
		$re3r = $db->getarray($re3s);
		if (empty($re3r)) {
			$smarty->assign($re0r['title']."_d_cn_title", $re0r['d_name_cn']);
			$smarty->assign($re0r['title']."_d_tk_title", $re0r['d_name_tk']);
			$smarty->assign($re0r['title']."_d_en_title", $re0r['d_name_en']);
			$smarty->assign($re0r['title']."_d_id", $re0r['id']);
		} else {
			$smarty->assign($re0r['title']."_d_cn_title", $re3r['cn_title']);
			$smarty->assign($re0r['title']."_d_tk_title", $re3r['tk_title']);
			$smarty->assign($re0r['title']."_d_en_title", $re3r['en_title']);
			$smarty->assign($re0r['title']."_d_id", $re3r['id']);
		}
	}
}

?>