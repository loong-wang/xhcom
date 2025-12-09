<?php
/**
 * 关于我们栏目配置及固定标签调用
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.0 2007-11-9
 */


/**
 +-------------------------------------------------------------------
 * 生成目录标签列表
 +-------------------------------------------------------------------
 * 
 +-------------------------------------------------------------------
 */

$re0s = $db->query("SELECT * FROM {$prefix}_about_setup where id=1");
$re0r = $db->getarray($re0s);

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

$re1s = $db->query("SELECT * FROM {$prefix}_about where available=1 $did order by compositor asc,id asc limit 50");
$about_dir_array = '';
while($re1r = $db->getarray($re1s)) {
	if ($re0r['toc'] == 0) { // 表格模式

		$about_menu .= '<tr '.$re0r['tr'].'><td '.$re0r['td'].'>'.$re0r['atitle'];
		if ($re1r['link']=="") { // 没有外链
			if($re1r['aid']==0) { // 不是文章
				$about_menu .= '<a href="about.php?aid='.$re1r['id'].'">'.$re0r['title_head'].$re1r['cn_title'].$re0r['title_bottom'].'</a>';
			} else {
				$about_menu .= '<a href="about.php?aid='.$re1r['id'].'&arid='.$re1r['aid'].'">'.$re0r['title_head'].$re1r['cn_title'].$re0r['title_bottom'].'</a>';
			}
		} else {
			$about_menu .= '<a href="'.$re1r['link'].'" target="_blank">'.$re0r['title_head'].$re1r['cn_title'].$re0r['title_bottom'].'</a>';
		}
		$about_menu .= '</td></tr>';

	} else { // div+css模式

		$about_menu .= '<li>';
		if ($re1r['link']=="") { // 没有外链
			if($re1r['aid']==0) { // 不是文章
				$about_menu .= '<a href="about.php?aid='.$re1r['id'].'">'.$re1r['cn_title'].'</a>';
			} else {
				$about_menu .= '<a href="about.php?aid='.$re1r['id'].'&arid='.$re1r['aid'].'">'.$re1r['cn_title'].'</a>';
			}
		} else {
			$about_menu .= '<a href="'.$re1r['link'].'" target="_blank">'.$re1r['cn_title'].'</a>';
		}
		$about_menu .= '</li>';

	}
}
if ($re0r['toc'] == 0) { // 表格模式
	$about_menu = $re0r['table_head'].$about_menu.$re0r['table_bottom']; // 加上表格头及表格尾
} else { // div+css模式
	$about_menu = $re0r['div_css'].$re0r['div_head'].$about_menu.$re0r['div_bottom']; // 加上css及div头及div尾
}


$smarty->assign('about_menu', $about_menu); // 定义菜单标签

/**
 +-------------------------------------------------------------------
 * 生成关于我们标签列表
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

//$re0s = $db->query("SELECT * FROM {$prefix}_about_include where skins='$skins' and available=1");
//while($re0r = $db->getarray($re0s)) {
//
//	// - 调用模式 showmode 0 固定目录 1 Get方式获取目录
//	if($re0r['showmode'] == 1) { // Get调用目录
//		$getname = $re0r['getname'];
//		$id = intval($_REQUEST[$getname]);
//		if (empty($id)) {
//			// - 获取id为空情况下的默认目录
//			if (empty($re0r['dir'])) { // 如果为空值
//				$id = 0;
//			} else {
//				$id = $re0r['dir'];
//			}
//		} else { // id非空
//			$id = $id;
//		}
//
//	} else { // 调用固定目录
//		if (empty($re0r['dir'])) { // 如果为空值
//			$id = 0;
//		} else {
//			$id = $re0r['dir'];
//		}
//	}
//
//	// - 输出数据
//
//	$re1s = $db->query("select * from {$prefix}_about where id = '$id'");
//	$re1r = $db->getarray($re1s);
//	if ($re0r['showword'] > 0) {
//		$re1r['cn_content'] = msubstr($re1r['cn_content'], 0, $re0r['showword'], 'utf-8', '..');
//		$re1r['tk_content'] = msubstr($re1r['tk_content'], 0, $re0r['showword'], 'utf-8', '..');
//		$re1r['en_content'] = msubstr($re1r['en_content'], 0, $re0r['showword']*2, 'utf-8', '..');
//	}
//	$viewlist = '';
//
//	$viewlist = smarrayall($re1r);
//	$smarty->assign($re0r['title'].'_view', $viewlist); // 定义显示数组
//
//}
?>