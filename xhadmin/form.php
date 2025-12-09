<?php
/**
 * 后台联系我们程序
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-04-20
 */
require_once('purview.php'); // 后台安全权限文件
require_once('../include/function.php'); // 调用函数库
require_once('page.system.php'); // 调用分页类
/**
 +-------------------------------------------------------------------
 * 主体处理程序 $act
 +-------------------------------------------------------------------
 * list  数据列表
 * view  详细资料
 * create  创建联系我们
 * createsave  创建联系我们提交
 * edit  编辑列表
 * editsave  编辑联系我们提交
 * groupconfirm 批量处理确认
 * group 批量处理
 * delconfirm 确认删除
 * del 正式删除
 +-------------------------------------------------------------------
 */
$act = empty($_GET['act']) ? 'list' : $_GET['act'];

switch($act) {

	case 'list':
$fid   = f_int($_GET['fid']);

$re1s = $db->query("select * from {$prefix}_moo_form where fid = '$fid'");
$re1r = $db->getarray($re1s);
$view = smarrayall($re1r);
$smarty->assign('view', $view); // 定义显示数组
		
		
		
		// - 参数设置
		$perpage = empty($_GET['pe']) ? 20 : $_GET['pe']; // 每页显示记录条数
		$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
		$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据
		$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_moo_form_data WHERE fid='$fid'")); // 总记录条数
		$total   = $tal['total'];

		// - 输出列表

		$re1s = $db->query("select * from {$prefix}_moo_form_data  WHERE fid='$fid' order by passed asc, id DESC,id asc limit $pbegin,$perpage");
		while($re1r = $db->getarray($re1s)) {
		    $re1r["addtime"] = date("Y-m-d", $re1r["addtime"]);
			$c = unserialize($re1r["content"]);
			$a = '';
		        if(count($c['title'])) {
			foreach($c['title'] AS $k => $title) {
				$content = $c['content'][$k];
				if(is_array($content)) {
					$content = implode(',', $content);
				}
				$content = str_replace("\r\n","<br>",$content);
				$a=$a."$title".":".$content."<br>";
//				$a = $a.'<tr><th width="25%">'.$title.':</th><td width="75%">'.$content.'</td></tr>';
				
			}
	//		$a = $a.'</table>';
		}
		
		
		
		
		
			$re1r["content"] = $a;
			$form_list_array[] = smarrayall($re1r);
		}
		$smarty->assign('form_list', $form_list_array);

		// - 分页

		$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
		$smarty->assign('page', $fpage->show(2)); // 输出分页
		$smarty->assign('url', base64_encode($fpage->_get_url($page))); // 记住url，以便返回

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

		// - 输出编辑列表
		$re1s = $db->query("select * from {$prefix}_contact where id = '$id'");
		$re1r = $db->getarray($re1s);
		$re1r['timed'] = date("Y-m-d",$re1r[time]);
		$re1r['timet'] = date("H:i:s",$re1r[time]);
		$editlist = smarrayall($re1r);
		$smarty->assign('edit', $editlist); // 定义显示数组

		break;

	case 'editsave':

		// - 安全检查、变量设置
		$id       = f_int($_POST['id']);
		$cn_title = $_POST['cn_title']; // 简体标题
		$tk_title = $_POST['tk_title']; // 繁体标题
		$en_title = $_POST['en_title']; // 英文标题
		$jumpurl = 'contact.php?act=create'; // 跳转链接，默认返回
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
				$_POST['time'] = time();
                $_POST['cn_pic']  = $uploadList['cn_pic'];
				$_POST['tk_pic']  = $uploadList['tk_pic'];
				$_POST['en_pic']  = $uploadList['en_pic'];	
				$condition = 'id='.$id; // 条件
				
				// - 处理图片
				$re1s = $db->query("select cn_pic,tk_pic,en_pic from {$prefix}_contact where  id = '$id'");
				$re1r = $db->getarray($re1s);
				if (!empty($_FILES['cn_pic']['name'])) {
					if (!empty($re1r['cn_pic'])) {
						@unlink("../upload/system/".$re1r['cn_pic']);
					}
					$db->update_list("{$prefix}_contact", $_POST, $condition, '|cn_pic');
				}
				if (!empty($_FILES['tk_pic']['name'])) {
					if (!empty($re1r['tk_pic'])) {
						@unlink("../upload/system/".$re1r['tk_pic']);
					}
					$db->update_list("{$prefix}_contact", $_POST, $condition, '|tk_pic');
				}
				if (!empty($_FILES['en_pic']['name'])) {
					if (!empty($re1r['en_pic'])) {
						@unlink("../upload/system/".$re1r['en_pic']);
					}
					$db->update_list("{$prefix}_contact", $_POST, $condition, '|en_pic');
				}
				
				// - 编辑数据
				$db->update_list("{$prefix}_contact", $_POST, $condition, '|cn_title|tk_title|en_title|link|aid|compositor|available|cn_content|tk_content|en_content|cn_other|tk_other|en_other');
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
		$re1s = $db->query("select * from {$prefix}_contact where id = '$id'");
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
		if ($operation == 'available') {
			$operationtxt = '<font color=#0066ff>显示</font>';
		} elseif ($operation == 'del') {
			$operationtxt = '<font color=#FF5B5B>删除</font>';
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
			$re1s         = $db->query("select * from {$prefix}_moo_form_data where id = '$val'");
			$re1r         = $db->getarray($re1s);
			$message     .= '确认要'.$operationtxt."ID:".$re1r['id'].'吗..<br>';
		}
		$moderatelist = substr($moderatelist, 0, -1);

		$action  = 'form.php?act=group&operation='.$operation.'&moderatelist='.$moderatelist.'&url='.$url;

		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('action', $action); // 跳转url
		$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
		exit();

		break;

	case 'group':

		// - 设定参数
		$operation    = $_GET['operation'];
		$moderatelist = $_GET[moderatelist];
		$moderate     = explode(",",$moderatelist);

		// - 操作
		if ($operation == 'available') { // 选择可用操作
			$operationtxt = '<font color=#0066ff>显示</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select * from {$prefix}_moo_form_data where id = '$val'");
				$re1r = $db->getarray($re1s);
				if ($re1r['available'] == 0) {
					$db->update("update {$prefix}_moo_form_data set available=1 where id='$val'");
				} else {
					$db->update("update {$prefix}_moo_form_data set available=0 where id='$val'");
				}
				$message .= "ID:".$re1r['cn_title'].'已经'.$operationtxt.'操作成功..<br>';
			}
		} elseif ($operation == 'del') { // 选择删除操作
			$operationtxt = '<font color=#FF5B5B>删除</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select * from {$prefix}_moo_form_data where id = '$val'");
				$re1r = $db->getarray($re1s);
				$db->del("delete from {$prefix}_moo_form_data where id='$val'");
				$message .= "ID:".$re1r['id'].'已经'.$operationtxt.'操作成功..<br>';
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
		$re1s    = $db->query("select * from {$prefix}_moo_form_data where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$action  = 'form.php?act=del&id='.$id.'&page='.$page.'&url='.$url;
		$message = '确认要删除ID:'.$re1r['id'].'吗';

		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('action', $action); // 跳转url
		$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
		exit();

		break;

	case 'del':

		// 提交示例contact.php?act=del&id=5
		$id      = f_int($_GET['id']);
		$re1s    = $db->query("select * from {$prefix}_moo_form_data where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$message = "ID:".$re1r['id'].'已经被删除,正在返回!';
		$jumpurl = base64_decode($_GET['url']);
		// 删除操作
		$db->del("delete from {$prefix}_moo_form_data where id='$id'");

		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;


	case 'passed':

		// 提交示例contact.php?act=del&id=5
		$id      = f_int($_GET['id']);
		$re1s    = $db->query("select * from {$prefix}_moo_form_data where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$message = "ID:".$re1r['id'].'审核成功,正在返回!';
		$jumpurl = base64_decode($_GET['url']);
		// 删除操作
		$db->update("update {$prefix}_moo_form_data set passed=1 where id='$id'");

		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;
		
		
		
		
case 'excle':
$fid = f_int($_GET['fid']);
$stime     = $_GET['stime']; // 开始时间
$etime     = $_GET['etime']; // 结束时间
$name=$stime."至".$etime."的数据";
header("Content-type:application/vnd.ms-excel");
header("Content-Disposition:attachment;filename=".$name.".xls");	
			




$stime = strtotime($stime);
$etime = strtotime($etime)+3600*24;

$re1s = $db->query("select * from {$prefix}_moo_form_data WHERE fid='$fid' and (addtime >= $stime and addtime <= $etime) order by addtime DESC");
$re1r = $db->getarray($re1s);
$c = unserialize($re1r["content"]);
if(count($c['title'])) {
foreach($c['title'] AS $k => $title) { 
echo iconv("utf-8","GB18030",$title)."\t"; 
}
echo "\n";
}



$re1s = $db->query("select * from {$prefix}_moo_form_data WHERE fid='$fid' and (addtime >= $stime and addtime <= $etime) order by addtime DESC");
$i=0;
while($re1r = $db->getarray($re1s)) {
$c = unserialize($re1r["content"]);
if(count($c['title'])) {
 foreach($c['title'] AS $k => $title) {
  $content = $c['content'][$k];
   if(is_array($content)) {
   $content = implode(',', $content);
   }
  $content = str_replace("\r\n","\t",$content);
echo iconv("utf-8","GB18030",$content)."\t"; 
}
echo "\n";
}
}
exit();
break;



}

/**
 +-------------------------------------------------------------------
 * 调用联系我们文件
 +-------------------------------------------------------------------
 */
// 程序结束时间
$smarty->assign('ptime', ptime($time_start));
$smarty->assign('act', $act);
$smarty->display('skins/'.$b_skins.'/zt_form.html');
?>