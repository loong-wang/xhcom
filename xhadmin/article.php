<?php
/**
 * 后台文章程序
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v4.0 2007-06-06
 */
require_once('purview.php'); // 后台安全权限文件
require_once('../include/function.php'); // 调用函数库
require_once('../include/page.class.php'); // 调用分页类
require_once('../include/uploadfile.class.php'); // 调用上传类
/**
 +-------------------------------------------------------------------
 * 主体处理程序 $act
 +-------------------------------------------------------------------
 * list  数据列表
 * view  详细资料
 * create  创建文章
 * createsave  创建文章提交
 * edit  编辑列表
 * editsave  编辑文章提交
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
		$ser = $_GET['ser'];
		$perpage = empty($_GET['pe']) ? 10 : $_GET['pe']; // 每页显示记录条数
		$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
		$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据

		if($ser == 1) {
			$did       = $_GET['did']; // 目录id
			$key       = $_GET['key']; // 字段
			$available = $_GET['available']; // 是否可用
			$stime     = $_GET['stime']; // 开始时间
			$etime     = $_GET['etime']; // 结束时间
			$ss        = $_GET['ss']; // 搜索字段
			$order     = empty($_GET['order']) ? 'time' : $_GET['order']; // 排序
			$sc        = empty($_GET['sc']) ? 'desc' : $_GET['sc']; // 排序方式

			$smarty->assign('ser', $ser);
			$smarty->assign('did', $did);
			$smarty->assign('key', $key);
			$smarty->assign('available', $available);
			$smarty->assign('ss', $ss);
			$smarty->assign('stime', $stime);
			$smarty->assign('etime', $etime);
			$smarty->assign('pe', $perpage);
			$smarty->assign('order', $order);
			$smarty->assign('sc', $sc);
			$smarty->assign('b_skins', $skins); // 当前默认模板

			if ($available == 0) {
				$avail = 'available=0 and';
			} elseif ($available == 1) {
				$avail = 'available=1 and ';
			} else {
				$avail = '';
			}

			if ($did == 0) {
				$did = '';
			} else {
				$re1s = $db->query("select * from {$prefix}_article_dir where id='$did'");
				$re1r = $db->getarray($re1s);
				if ($re1r['did']==0) {
					$did = $re1r['id'].',';
					$re2s = $db->query("select * from {$prefix}_article_dir where did='{$re1r['id']}' and available=1 order by compositor asc,id desc limit 0, 100");
					while($re2r = $db->getarray($re2s)) {
						$did .= $re2r['id'].',';
					}
					$did = substr($did, 0, -1);
					$did = 'did in ('.$did.') and ';
				} else {
					$did = "did=$did and ";
				}

			}

//			$time1 = explode('-', $stime);
//			$time2 = explode('-', $etime);
//			$stime = @mktime( 0, 0, 0, $time1[1], $time1[2], $time1[0]);
//			$etime = @mktime( 24, 0, 0, $time2[1], $time2[2], $time2[0]);
			$stime = strtotime($stime);
			$etime = strtotime($etime) + 24*3600;
			

			if ($key == 'id') {
				$total = 1; // 总记录条数
			} else {
				$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_article where $avail $did (time >= $stime and time <= $etime) and $key LIKE '%$ss%'")); // 总记录条数
				$total   = $tal['total'];
			}

		} else {

			$stime   = (date("Y")-1)."-".date("m-d"); // 开始时间
			$etime   = date("Y-m-d"); // 结束时间
			$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_article order by id asc")); // 总记录条数
			$total   = $tal['total'];
			$smarty->assign('stime', $stime);
			$smarty->assign('etime', $etime);
		}

		// - 输出目录列表

		$re1s = $db->query("select * from {$prefix}_article_dir where did=0 and available=1 order by compositor asc,id desc limit 0, 50");
		while($re1r = $db->getarray($re1s)) {
			$re2s = $db->query("select * from {$prefix}_article_dir where did={$re1r['id']} and available=1 order by compositor asc,id desc limit 0, 100");
			while($re2r = $db->getarray($re2s)) {
				$re1r['dlist'][] = smarrayall($re2r);
			}
			$article_dir_list_array[] = smarrayall($re1r);
		}
		$smarty->assign('article_dir_list', $article_dir_list_array);


		// - 输出列表
		if($ser == 1) {
			if ($key == 'id') {
				$re1s = $db->query("select * from {$prefix}_article where id='$ss'"); // sql
			} else {
				$re1s = $db->query("select * from {$prefix}_article where $avail $did (time >= $stime and time <= $etime) and $key LIKE '%".$ss."%' order by ontop desc, $order $sc limit $pbegin,$perpage"); // sql
			}
		} else {
			$re1s = $db->query("select * from {$prefix}_article order by ontop desc,compositor asc,id desc limit $pbegin,$perpage");
		}
		while($re1r = $db->getarray($re1s)) {
			$did  = $re1r['did'];
			$re2s = $db->query("select * from {$prefix}_article_dir where id='$did'");
			$re2r = $db->getarray($re2s);
			$re1r['d_title'] = $re2r['cn_title'];
			$article_list_array[] = smarrayall($re1r);
		}
		$smarty->assign('article_list', $article_list_array);

		// - 分页

		$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
		$smarty->assign('page', $fpage->show(2)); // 输出分页
		$smarty->assign('url', base64_encode($fpage->_get_url($page))); // 记住url，以便返回

		break;

	case 'create':

		$cn   = $_POST['tj']==1 ? $_POST['cn'] : $_SESSION['cn'];
		$tk   = $_POST['tj']==1 ? $_POST['tk'] : $_SESSION['tk'];
		$en   = $_POST['tj']==1 ? $_POST['en'] : $_SESSION['en'];
		$html = $_POST['tj']==1 ? $_POST['html'] : $_SESSION['html'];

		$smarty->assign('cn', $cn); // 简
		$smarty->assign('tk', $tk); // 繁
		$smarty->assign('en', $en); // 英
		$smarty->assign('html', $html); // 用来控制可视化编辑器

		// - 输出目录列表

		$re1s = $db->query("select * from {$prefix}_article_dir where did=0 and available=1 order by compositor asc,id desc limit 0, 50");
		while($re1r = $db->getarray($re1s)) {
			$re2s = $db->query("select * from {$prefix}_article_dir where did={$re1r['id']} and available=1 order by compositor asc,id desc limit 0, 100");
			while($re2r = $db->getarray($re2s)) {
				$re1r['dlist'][] = smarrayall($re2r);
			}
			$article_dir_list_array[] = smarrayall($re1r);
		}
		$smarty->assign('article_dir_list', $article_dir_list_array);

		// 输出当前日期

		$smarty->assign('update', date("Y-m-d", time()));
		$smarty->assign('uptime', date("H:i:s", time()));

		break;


	case 'createsave':

		$cn_title = $_POST['cn_title']; // 简体标题
		$tk_title = $_POST['tk_title']; // 繁体标题
		$en_title = $_POST['en_title']; // 英文标题
		$jumpurl = 'article.php?act=create'; // 跳转链接，默认返回
		if (empty($cn_title) && empty($tk_title) && empty($en_title)) {
			$message = '标题不能为空';
		} else {

			// - 设定参数
			$upload = new UploadFile();
			$up = 1; // 上传状态 1 成功 0 失败
			$upload->maxSize  = -1 ; // 设置上传文件大小
			$upload->allowExts  = array('gif', 'jpg', 'png', 'jpeg'); // 设置上传文件类型
			$upload->savePath =  '../upload/system/'; // 设置附件上传目录
			$upload->saveRule =  'create_guid'; // 上传文件命名规则

			// - 执行上传操作
			if (!$upload->upload()) { // 捕获上传异常
				if ($upload->nerror!=4) { // 上传文件如果不为空
					$up = 0; // 上传状态 1 成功 0 失败
				}
			} else {
				$uploadList = $upload->getUploadFileInfo();	// 取得成功上传的文件信息
			}

			if($up == 1) { // 如果上传成功

				// - 参数设置
				$time    = strtotime($_POST['update'].' '.$_POST['uptime']);
				$_POST['time'] = empty($time) ? time() : $time;
				$_POST['pic']  = $uploadList['pic'];

				// - 插入数据表
				$db->insert_list("{$prefix}_article", $_POST, '|did|news|newsday|hot|ontop|passed|strong|em|underline|titlecolor|cn_title|tk_title|en_title|pic|keyword|time|linkurl|cn_author|tk_author|en_author|cn_editor|tk_editor|en_editor|source|compositor|available|hits|readlevel|stars|cn_content|tk_content|en_content');
				$message = $cn_title.'已经添加成功,正在返回文章列表!';
				$jumpurl = 'article.php?act=list'; // 成功后跳转回
			} else {
				$message = $upload->getErrorMsg();
			}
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

		$id   = f_int($_GET['id']);
		$url = $_GET['url'];
		$smarty->assign('id', $id); // 定义显示url
		$smarty->assign('url', $url); // 定义显示url

		$cn   = $_POST['tj']==1 ? $_POST['cn'] : $_SESSION['cn'];
		$tk   = $_POST['tj']==1 ? $_POST['tk'] : $_SESSION['tk'];
		$en   = $_POST['tj']==1 ? $_POST['en'] : $_SESSION['en'];
		$html = $_POST['tj']==1 ? $_POST['html'] : $_SESSION['html'];

		$smarty->assign('cn', $cn); // 简
		$smarty->assign('tk', $tk); // 繁
		$smarty->assign('en', $en); // 英
		$smarty->assign('html', $html); // 用来控制可视化编辑器

		// - 输出目录列表

		$re1s = $db->query("select * from {$prefix}_article_dir where did=0 and available=1 order by compositor asc,id desc limit 0, 50");
		while($re1r = $db->getarray($re1s)) {
			$re2s = $db->query("select * from {$prefix}_article_dir where did={$re1r['id']} and available=1 order by compositor asc,id desc limit 0, 100");
			while($re2r = $db->getarray($re2s)) {
				$re1r['dlist'][] = smarrayall($re2r);
			}
			$article_dir_list_array[] = smarrayall($re1r);
		}
		$smarty->assign('article_dir_list', $article_dir_list_array);

		// - 输出编辑列表
		$re1s = $db->query("select * from {$prefix}_article where id = '$id'");
		$re1r = $db->getarray($re1s);
		$re1r['timed'] = date("Y-m-d",$re1r['time']);
		$re1r['timet'] = date("H:i:s",$re1r['time']);
		$editlist = smarrayall($re1r);
		$smarty->assign('edit', $editlist); // 定义显示数组

		break;

	case 'editsave':

		// - 安全检查、变量设置
		$id       = f_int($_POST['id']);
		$cn_title = $_POST['cn_title']; // 简体标题
		$tk_title = $_POST['tk_title']; // 繁体标题
		$en_title = $_POST['en_title']; // 英文标题
		$jumpurl = 'article.php?act=create'; // 跳转链接，默认返回
		if (empty($cn_title) && empty($tk_title) && empty($en_title)) {
			$message = '标题不能为空';
		} else {

			// - 上传文件
			$upload = new UploadFile();
			$up = 1; // 上传状态 1 成功 0 失败
			$upload->maxSize  = -1 ; // 设置上传文件大小
			$upload->allowExts  = array('gif','jpg','png','jpeg'); // 设置上传文件类型
			$upload->savePath =  '../upload/system/'; // 设置附件上传目录
			$upload->saveRule =  'create_guid'; // 上传文件命名规则

			// - 执行上传操作
			if (!$upload->upload()) { // 捕获上传异常
				if ($upload->nerror!=4) { // 上传文件如果不为空
					$up = 0; // 上传状态 1 成功 0 失败
				}
			} else {
				$uploadList = $upload->getUploadFileInfo();	// 取得成功上传的文件信息
			}

			if($up == 1) { // 如果上传成功

				// - 设定参数
				$condition    = 'id='.$id; // 条件
				$_POST['pic'] = $uploadList['pic'];

				$_POST['passed'] = empty($_POST['passed']) ? 0 : $_POST['passed'];
				$_POST['news']   = empty($_POST['news']) ? 0 : $_POST['news'];
				$_POST['hot']    = empty($_POST['hot']) ? 0 : $_POST['hot'];
				$_POST['ontop']  = empty($_POST['ontop']) ? 0 : $_POST['ontop'];
				$_POST['passed'] = empty($_POST['passed']) ? 0 : $_POST['passed'];
				$_POST['strong'] = empty($_POST['strong']) ? 0 : $_POST['strong'];
				$_POST['em']     = empty($_POST['em']) ? 0 : $_POST['em'];
				$_POST['underline'] = empty($_POST['underline']) ? 0 : $_POST['underline'];

				// - 处理图片
				$re1s = $db->query("select pic from {$prefix}_article where  id = '$id'");
				$re1r = $db->getarray($re1s);
				if (!empty($_FILES['pic']['name'])) {
					if (!empty($re1r['pic'])) {
						@unlink("../upload/system/".$re1r['pic']);
					}
					$db->update_list("{$prefix}_article", $_POST, $condition, '|pic');
				}

				// - 更改除图片外的其它数据

				$time    = strtotime($_POST['update'].' '.$_POST['uptime']);

				$_POST['time']   = empty($time) ? time() : $time;
				$_POST['passed'] = empty($_POST['passed']) ? 0 : $_POST['passed'];
				$_POST['ynpic'] = empty($_POST['ynpic']) ? 0 : $_POST['ynpic'];

				// - 编辑数据
				$db->update_list("{$prefix}_article", $_POST, $condition, '|did|news|newsday|hot|ontop|passed|strong|em|underline|titlecolor|cn_title|tk_title|en_title|pic|keyword|time|linkurl|cn_author|tk_author|en_author|cn_editor|tk_editor|en_editor|source|compositor|available|hits|readlevel|stars|cn_content|tk_content|en_content');
				$message = $cn_title.'已经编辑成功,正在返回!';
				$jumpurl = base64_decode($_GET['url']); // 成功后跳转回

			} else {
				$message = $upload->getErrorMsg();
			}

		}
		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;

	case 'view':

		// - 安全检查
		$id = f_int($_GET['id']);

		// - 输出列表
		$re1s = $db->query("select * from {$prefix}_article where id = '$id'");
		$re1r = $db->getarray($re1s);
		$re1r['time'] = date("Y-m-d H:s" ,$re1r['time']);
		$re2s = $db->query("select * from {$prefix}_article_dir where id='{$re1r['did']}'");
		$re2r = $db->getarray($re2s);
		$re1r['d_cn_title'] = $re2r['cn_title'];
		$re1r['d_tk_title'] = $re2r['tk_title'];
		$re1r['d_en_title'] = $re2r['en_title'];

		$viewlist = smarrayall($re1r);
		$smarty->assign('view', $viewlist); // 定义显示数组

		break;

	case 'groupconfirm':

		// - 设定参数
		$url       = $_GET['url'];
		$operation = $_POST['operation'];
		$moderate  = $_POST['moderate'];
		$did       = $_POST['did'];

		if ($operation == 'available') {
			$operationtxt = '<font color=#0066ff>显示</font>';
		} elseif ($operation == 'del') {
			$operationtxt = '<font color=#FF5B5B>删除</font>';
		} elseif ($operation == 'passed') {
			$operationtxt = '<font color=#006600>审核</font>';
		} elseif ($operation == 'move') {
			$operationtxt = '<font color=#000000>批移</font>';
		}
		if (empty($moderate)) {
			$smarty->assign('message', '您没有选择任选项,请返回重新选择!'); // 跳转消息
			$smarty->assign('jumpurl', base64_decode($_GET['url'])); // 跳转url
			$smarty->assign('jumptime', 2); // 跳转时间
			$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
			exit();
		}
		foreach ($moderate as $val) {
			$moderatelist = $moderatelist.$val.',';
			$re1s         = $db->query("select cn_title from {$prefix}_article where id = '$val'");
			$re1r         = $db->getarray($re1s);
			$message     .= '确认要'.$operationtxt.$re1r['cn_title'].'吗..<br>';
		}
		$moderatelist = substr($moderatelist, 0, -1);

		$action  = 'article.php?act=group&operation='.$operation.'&moderatelist='.$moderatelist.'&did='.$did.'&url='.$url;

		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('action', $action); // 跳转url
		$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
		exit();

		break;

	case 'group':

		// - 设定参数
		$operation    = $_GET['operation'];
		$moderatelist = $_GET['moderatelist'];
		$did          = $_GET['did'];
		$moderate     = explode(",", $moderatelist);

		// - 操作
		if ($operation == 'available') { // 选择可用操作
			$operationtxt = '<font color=#0066ff>显示</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select available,cn_title from {$prefix}_article where id = '$val'");
				$re1r = $db->getarray($re1s);
				if ($re1r['available'] == 0) {
					$db->update("update {$prefix}_article set available=1 where id='$val'");
				} else {
					$db->update("update {$prefix}_article set available=0 where id='$val'");
				}
				$message .= $re1r['cn_title'].'已经'.$operationtxt.'操作成功..<br>';
			}
		} elseif ($operation == 'del') { // 选择删除操作
			$operationtxt = '<font color=#FF5B5B>删除</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select cn_title from {$prefix}_article where id = '$val'");
				$re1r = $db->getarray($re1s);
				// 删除图片操作
				if (!empty($re1r['pic'])) {
					@unlink("../upload/system/".$re1r['pic']);
				}
				// 删除操作
				$db->del("delete from {$prefix}_article where id='$val'");
				$message .= $re1r['cn_title'].'已经'.$operationtxt.'操作成功..<br>';
			}
		} elseif ($operation == 'passed') { // 选择审核操作
			$operationtxt = '<font color=#006600>审核</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select passed,cn_title from {$prefix}_article where id = '$val'");
				$re1r = $db->getarray($re1s);
				if ($re1r['passed'] == 0) {
					$db->update("update {$prefix}_article set passed=1 where id='$val'");
				} else {
					$db->update("update {$prefix}_article set passed=0 where id='$val'");
				}
				$message .= $re1r['cn_title'].'已经'.$operationtxt.'操作成功..<br>';
			}
		} elseif ($operation == 'move') { // 批量移动到目录
			$operationtxt = '<font color=#000000>批移</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select cn_title from {$prefix}_article where id = '$val'");
				$re1r = $db->getarray($re1s);
				$db->update("update {$prefix}_article set did='$did' where id='$val'");
				$message .= $re1r['cn_title'].'已经'.$operationtxt.'操作成功..<br>';
			}
		}

		// 跳转
		$jumpurl = base64_decode($_GET['url']); // 跳转回路径
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;

	case 'delconfirm':

		$id      = f_int($_GET['id']);
		$url     = $_GET['url'];
		$re1s    = $db->query("select * from {$prefix}_article where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$action  = 'article.php?act=del&id='.$id.'&page='.$page.'&url='.$url;
		$message = '确认要删除'.$re1r['cn_title'].'吗';

		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('action', $action); // 跳转url
		$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
		exit();

		break;

	case 'del':

		// 提交示例article.php?act=del&id=5
		$id      = f_int($_GET['id']);
		$re1s    = $db->query("select * from {$prefix}_article where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$message = $re1r['cn_title'].'已经被删除,正在返回!';
		$jumpurl = base64_decode($_GET['url']);
		// 删除图片操作
		if (!empty($re1r['pic'])) {
			@unlink("../upload/system/".$re1r['pic']);
		}
		// 删除操作
		$db->del("delete from {$prefix}_article where id='$id'");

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
 * 调用文章文件
 +-------------------------------------------------------------------
 */
// 程序结束时间
$smarty->assign('ptime', ptime($time_start));
$smarty->assign('act', $act);
$smarty->display('skins/'.$b_skins.'/zt_article.html');
?>