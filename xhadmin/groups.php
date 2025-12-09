<?php
/**
 * 后台用户组程序
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-06-05
 */
require_once('purview.php'); // 后台安全权限文件
require_once('../include/function.php'); // 调用函数库
/**
 +-------------------------------------------------------------------
 * 主体处理程序 $act
 +-------------------------------------------------------------------
 * list  数据列表
 * view  详细资料
 * create  创建用户组
 * createsave  创建用户组提交
 * edit  编辑列表
 * editsave  编辑用户组提交
 * groupconfirm 批量处理确认
 * group 批量处理
 * delconfirm 确认删除
 * del 正式删除
 +-------------------------------------------------------------------
 */
$act = empty($_GET['act']) ? 'list' : $_GET['act'];

switch($act) {

	case 'list':

		// - 参数设置
		$perpage = empty($_GET['pe']) ? 10 : $_GET['pe']; // 每页显示记录条数
		$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
		$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据
		$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_groups")); // 总记录条数
		$total   = $tal['total'];

		// - 输出列表

		$re1s = $db->query("select * from {$prefix}_groups order by id asc limit 0, 200");
		while($re1r = $db->getarray($re1s)) {
			$groups_list_array[] = smarrayall($re1r);
		}
		$smarty->assign('groups_list', $groups_list_array);

		break;

	case 'create':

		break;


	case 'createsave':

		$title   = $_POST['title']; // 简体标题
		$jumpurl = 'groups.php?act=create'; // 跳转链接，默认返回
		if (empty($title)) {
			$message = '标题不能为空';
		} else {
			// - 插入数据表
			$db->insert_list("{$prefix}_groups", $_POST, '|title|manager|setup|other|include|user|about|news|product|case|service|person|resource|contact|ad|groups|article|down|mpb|stat|skins|backup|blog|plugins|photo');
			$message = $title.'已经添加成功,正在返回用户组列表!';
			$jumpurl = 'groups.php?act=list'; // 成功后跳转回
		}
		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;

	case 'edit':

		// - 安全检查、变量设置

		$id  = f_int($_GET['id']);
		$url = $_GET['url'];
		$smarty->assign('id', $id); // 定义显示url
		$smarty->assign('url', $url); // 定义显示url

		// - 输出编辑列表
		$re1s = $db->query("select * from {$prefix}_groups where id = '$id'");
		$re1r = $db->getarray($re1s);
		$editlist = smarrayall($re1r);
		$smarty->assign('edit', $editlist); // 定义显示数组

		break;

	case 'editsave':

		// - 安全检查、变量设置
//		pa($_POST);
		$id    = f_int($_POST['id']);
		$title = $_POST['title']; // 简体标题

		if (empty($title)) {
			$message = '标题不能为空';
		} else {
			// - 设定参数
			
			$_POST['manager']   = empty($_POST['manager']) ? 0 : $_POST['manager'];
			$_POST['setup']     = empty($_POST['setup']) ? 0 : $_POST['setup'];
			$_POST['other']     = empty($_POST['other']) ? 0 : $_POST['other'];
			$_POST['include']   = empty($_POST['include']) ? 0 : $_POST['include'];
			$_POST['user']      = empty($_POST['user']) ? 0 : $_POST['user'];
			$_POST['about']     = empty($_POST['about']) ? 0 : $_POST['about'];
			$_POST['news']      = empty($_POST['news']) ? 0 : $_POST['news'];
			$_POST['product']   = empty($_POST['product']) ? 0 : $_POST['product'];
			$_POST['case']      = empty($_POST['case']) ? 0 : $_POST['case'];
			$_POST['service']   = empty($_POST['service']) ? 0 : $_POST['service'];
			$_POST['person']    = empty($_POST['person']) ? 0 : $_POST['person'];
			$_POST['resource']  = empty($_POST['resource']) ? 0 : $_POST['resource'];
			$_POST['contact']   = empty($_POST['contact']) ? 0 : $_POST['contact'];
			$_POST['ad']        = empty($_POST['ad']) ? 0 : $_POST['ad'];
			$_POST['article']   = empty($_POST['article']) ? 0 : $_POST['article'];
			$_POST['down']      = empty($_POST['down']) ? 0 : $_POST['down'];
			$_POST['photo']     = empty($_POST['photo']) ? 0 : $_POST['photo'];
			$_POST['mpb']       = empty($_POST['mpb']) ? 0 : $_POST['mpb'];
			$_POST['stat']      = empty($_POST['stat']) ? 0 : $_POST['stat'];
			$_POST['skins']     = empty($_POST['skins']) ? 0 : $_POST['skins'];
			$_POST['backup']    = empty($_POST['backup']) ? 0 : $_POST['backup'];
			$_POST['groups']    = empty($_POST['groups']) ? 0 : $_POST['groups'];
			$_POST['blog']      = empty($_POST['blog']) ? 0 : $_POST['blog'];
			$_POST['plugins']   = empty($_POST['plugins']) ? 0 : $_POST['plugins'];

			
			// - 编辑数据
			$condition = 'id='.$id; // 条件
			$db->update_list("{$prefix}_groups", $_POST, $condition, '|title|manager|setup|other|include|user|about|news|product|case|service|person|resource|contact|ad|groups|article|down|mpb|stat|skins|backup|blog|plugins|photo');
			$message = $title.'已经编辑成功,正在返回!';
			$jumpurl = base64_decode($_GET['url']); // 成功后跳转回

		}
		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', 'groups.php?act=list'); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;

	case 'delconfirm':

		$id      = f_int($_GET['id']);
		$url     = $_GET['url'];
		$re1s    = $db->query("select * from {$prefix}_groups where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$action  = 'groups.php?act=del&id='.$id.'&page='.$page;
		$message = '确认要删除'.$re1r['title'].'吗';

		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('action', $action); // 跳转url
		$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
		exit();

		break;

	case 'del':

		// 提交示例groups.php?act=del&id=5
		$id      = f_int($_GET['id']);
		$re1s    = $db->query("select * from {$prefix}_groups where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$message = $re1r['title'].'已经被删除,正在返回!';
		$jumpurl = 'groups.php?act=list';

		// 删除操作
		$db->del("delete from {$prefix}_groups where id='$id'");

		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;
}

/**
 +-------------------------------------------------------------------
 * 调用用户组文件
 +-------------------------------------------------------------------
 */
// 程序结束时间
$smarty->assign('ptime', ptime($time_start));
$smarty->assign('act', $act);
$smarty->display('skins/'.$b_skins.'/zt_groups.html');
?>