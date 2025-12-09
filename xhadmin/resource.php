<?php
/**
 * 后台资源程序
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
 * create  创建资源
 * createsave  创建资源提交
 * edit  编辑列表
 * editsave  编辑资源提交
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
				$did = "did=$did and ";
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
				$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_resource where $avail $did (time >= $stime and time <= $etime) and $key LIKE '%$ss%'")); // 总记录条数
				$total   = $tal['total'];
			}

		} else {

			$stime   = (date("Y")-1)."-".date("m-d"); // 开始时间
			$etime   = date("Y-m-d"); // 结束时间
			$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_resource order by id asc")); // 总记录条数
			$total   = $tal['total'];
			$smarty->assign('stime', $stime);
			$smarty->assign('etime', $etime);
		}

		// - 输出目录列表

		$re0s = $db->query("select * from {$prefix}_resource_dir order by compositor asc,id asc limit 0,50");
		while($re0r = $db->getarray($re0s)) {
			$resource_dir_list_array[] = smarrayall($re0r);
		}
		$smarty->assign('resource_dir_list', $resource_dir_list_array);

		// - 输出列表
		if($ser == 1) {
			if ($key == 'id') {
				$re1s = $db->query("select * from {$prefix}_resource where id='$ss'"); // sql
			} else {
				$re1s = $db->query("select * from {$prefix}_resource where $avail $did (time >= $stime and time <= $etime) and $key LIKE '%".$ss."%' order by $order $sc limit $pbegin,$perpage"); // sql
			}
		} else {
			$re1s = $db->query("select * from {$prefix}_resource order by compositor asc,id desc limit $pbegin,$perpage");
		}
		while($re1r = $db->getarray($re1s)) {
			$did  = $re1r['did'];
			$re2s = $db->query("select * from {$prefix}_resource_dir where id='$did'");
			$re2r = $db->getarray($re2s);
			$re1r['d_title'] = $re2r['cn_title'];
			$resource_list_array[] = smarrayall($re1r);
		}
		$smarty->assign('resource_list', $resource_list_array);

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

		$re1s = $db->query("select * from {$prefix}_resource_dir order by compositor asc,id asc limit 0,50");
		while($re1r = $db->getarray($re1s)) {
			$resource_dir_list_array[] = smarrayall($re1r);
		}
		$smarty->assign('resource_dir_list', $resource_dir_list_array);

		// 输出当前日期

		$smarty->assign('update', date("Y-m-d", time()));
		$smarty->assign('uptime', date("H:i:s", time()));

		break;


	case 'createsave':

		$cn_title = $_POST['cn_title']; // 简体标题
		$tk_title = $_POST['tk_title']; // 繁体标题
		$en_title = $_POST['en_title']; // 英文标题
		$jumpurl = 'resource.php?act=create'; // 跳转链接，默认返回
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
				//$timed = explode('-', $_POST['update']);
				//$timet = explode(':', $_POST['uptime']);
				//$time  = @mktime($timet[0], $timet[1], $timet[2],$timed[1],$timed[2],$timed[0]);
				$time  = strtotime($_POST['update'].' '.$_POST['uptime']);
				$_POST['time'] = empty($time) ? time() : $time;
				$_POST['pic']  = $uploadList['pic'];

				// - 插入数据表
				$db->insert_list("{$prefix}_resource", $_POST, '|did|cn_title|tk_title|en_title|pic|time|compositor|available|cn_material|tk_material|en_material|cn_spec|tk_spec|en_spec|cn_price|tk_price|en_price|cn_number|tk_number|en_number|cn_factory|tk_factory|en_factory|cn_consignment|tk_consignment|en_consignment|cn_depot|tk_depot|en_depot|cn_linkman|tk_linkman|en_linkman|cn_tel|tk_tel|en_tel|cn_other1|tk_other1|en_other1|cn_other2|tk_other2|en_other2|cn_other3|tk_other3|en_other3|cn_other4|tk_other4|en_other4|cn_other5|tk_other5|en_other5|cn_content|tk_content|en_content');
				$message = $cn_title.'已经添加成功,正在返回资源列表!';
				$jumpurl = 'resource.php?act=list'; // 成功后跳转回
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

		$re0s = $db->query("select * from {$prefix}_resource_dir order by compositor asc,id asc limit 0,50");
		while($re0r = $db->getarray($re0s)) {
			$resource_dir_list_array[] = smarrayall($re0r);
		}
		$smarty->assign('resource_dir_list', $resource_dir_list_array);

		// - 输出编辑列表
		$re1s = $db->query("select * from {$prefix}_resource where id = '$id'");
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
		$jumpurl = 'resource.php?act=create'; // 跳转链接，默认返回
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

				// - 处理图片
				$re1s = $db->query("select pic from {$prefix}_resource where  id = '$id'");
				$re1r = $db->getarray($re1s);
				if (!empty($_FILES['pic']['name'])) {
					if (!empty($re1r['pic'])) {
						@unlink("../upload/system/".$re1r['pic']);
					}
					$db->update_list("{$prefix}_resource", $_POST, $condition, '|pic');
				}

				// - 更改除图片外的其它数据

				//$timed = explode("-", $_POST['update']);
				//$timet = explode(":", $_POST['uptime']);
				//$time  = @mktime($timet[0], $timet[1], $timet[2],$timed[1],$timed[2],$timed[0]);
				$time  = strtotime($_POST['update'].' '.$_POST['uptime']);
				$_POST['time']   = empty($time) ? time() : $time;
				$_POST['passed'] = empty($_POST['passed']) ? 0 : $_POST['passed'];
				
				// - 编辑数据
				$db->update_list("{$prefix}_resource", $_POST, $condition, '|did|cn_title|tk_title|en_title|time|compositor|available|cn_material|tk_material|en_material|cn_spec|tk_spec|en_spec|cn_price|tk_price|en_price|cn_number|tk_number|en_number|cn_factory|tk_factory|en_factory|cn_consignment|tk_consignment|en_consignment|cn_depot|tk_depot|en_depot|cn_linkman|tk_linkman|en_linkman|cn_tel|tk_tel|en_tel|cn_other1|tk_other1|en_other1|cn_other2|tk_other2|en_other2|cn_other3|tk_other3|en_other3|cn_other4|tk_other4|en_other4|cn_other5|tk_other5|en_other5|cn_content|tk_content|en_content');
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
		$re1s = $db->query("select * from {$prefix}_resource where id = '$id'");
		$re1r = $db->getarray($re1s);
		$re1r['time'] = date("Y-m-d H:s" ,$re1r['time']);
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
			$re1s         = $db->query("select cn_title from {$prefix}_resource where id = '$val'");
			$re1r         = $db->getarray($re1s);
			$message     .= '确认要'.$operationtxt.$re1r['cn_title'].'吗..<br>';
		}
		$moderatelist = substr($moderatelist, 0, -1);

		$action  = 'resource.php?act=group&operation='.$operation.'&moderatelist='.$moderatelist.'&did='.$did.'&url='.$url;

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
				$re1s = $db->query("select available,cn_title from {$prefix}_resource where id = '$val'");
				$re1r = $db->getarray($re1s);
				if ($re1r['available'] == 0) {
					$db->update("update {$prefix}_resource set available=1 where id='$val'");
				} else {
					$db->update("update {$prefix}_resource set available=0 where id='$val'");
				}
				$message .= $re1r['cn_title'].'已经'.$operationtxt.'操作成功..<br>';
			}
		} elseif ($operation == 'del') { // 选择删除操作
			$operationtxt = '<font color=#FF5B5B>删除</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select cn_title from {$prefix}_resource where id = '$val'");
				$re1r = $db->getarray($re1s);
				// 删除图片操作
				if (!empty($re1r['pic'])) {
					@unlink("../upload/system/".$re1r['pic']);
				}
				// 删除操作
				$db->del("delete from {$prefix}_resource where id='$val'");
				$message .= $re1r['cn_title'].'已经'.$operationtxt.'操作成功..<br>';
			}
		} elseif ($operation == 'passed') { // 选择审核操作
			$operationtxt = '<font color=#006600>审核</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select passed,cn_title from {$prefix}_resource where id = '$val'");
				$re1r = $db->getarray($re1s);
				if ($re1r['passed'] == 0) {
					$db->update("update {$prefix}_resource set passed=1 where id='$val'");
				} else {
					$db->update("update {$prefix}_resource set passed=0 where id='$val'");
				}
				$message .= $re1r['cn_title'].'已经'.$operationtxt.'操作成功..<br>';
			}
		} elseif ($operation == 'move') { // 批量移动到目录
			$operationtxt = '<font color=#000000>批移</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select cn_title from {$prefix}_resource where id = '$val'");
				$re1r = $db->getarray($re1s);
				$db->update("update {$prefix}_resource set did='$did' where id='$val'");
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
		$re1s    = $db->query("select * from {$prefix}_resource where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$action  = 'resource.php?act=del&id='.$id.'&page='.$page.'&url='.$url;
		$message = '确认要删除'.$re1r['cn_title'].'吗';

		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('action', $action); // 跳转url
		$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
		exit();

		break;

	case 'del':

		// 提交示例resource.php?act=del&id=5
		$id      = f_int($_GET['id']);
		$re1s    = $db->query("select * from {$prefix}_resource where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$message = $re1r['cn_title'].'已经被删除,正在返回!';
		$jumpurl = base64_decode($_GET['url']);
		// 删除图片操作
		if (!empty($re1r['pic'])) {
			@unlink("../upload/system/".$re1r['pic']);
		}
		// 删除操作
		$db->del("delete from {$prefix}_resource where id='$id'");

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
 * 调用资源文件
 +-------------------------------------------------------------------
 */
// 程序结束时间
$smarty->assign('ptime', ptime($time_start));
$smarty->assign('act', $act);
$smarty->display('skins/'.$b_skins.'/zt_resource.html');
?>