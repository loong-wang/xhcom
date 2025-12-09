<?php
/**
 * 后台诚聘英才程序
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
 * create  创建诚聘英才
 * createsave  创建诚聘英才提交
 * edit  编辑列表
 * editsave  编辑诚聘英才提交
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
		$perpage = empty($_GET['pe']) ? 100 : $_GET['pe']; // 每页显示记录条数
		$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
		$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据

		$stime   = (date("Y")-1)."-".date("m-d"); // 开始时间
		$etime   = date("Y-m-d"); // 结束时间
		$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_person order by id asc")); // 总记录条数
		$total   = $tal['total'];
		$smarty->assign('stime', $stime);
		$smarty->assign('etime', $etime);

		// - 输出列表

		$re1s = $db->query("select * from {$prefix}_person order by compositor asc,id desc limit $pbegin,$perpage");
		while($re1r = $db->getarray($re1s)) {
		//$id=$re1r['request'];
		//$re2s = $db->query("select * from {$prefix}_product where id=$id");
	//	$re2r = $db->getarray($re2s);
	//	$re1r['requestbh']=$re2r['cn_serial'];
	//	$re1r['requestcx']=$re2r['cn_other'];
			//$ptal   = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_person3 where ppid={$re1r['id']}")); // 总记录条数
			$re1r['ptotal']  = $ptal['total'];
			$person_list_array[] = smarrayall($re1r);
		}
		$smarty->assign('person_list', $person_list_array);

		// - 分页

		$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
		$smarty->assign('page', $fpage->show(2)); // 输出分页
		$smarty->assign('url', base64_encode($fpage->_get_url($page))); // 记住url，以便返回

		break;


	case 'plist':

		// - 参数设置
		$id = intval($_GET['id']);
		$perpage = empty($_GET['pe']) ? 10 : $_GET['pe']; // 每页显示记录条数
		$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
		$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据

		$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_person3 where ppid='$id'")); // 总记录条数
		$total   = $tal['total'];

		// - 输出列表

		$re1s = $db->query("select * from {$prefix}_person3 where ppid='$id' order by ppid desc limit $pbegin,$perpage");
		while($re1r = $db->getarray($re1s)) {
			$person_list_array[] = smarrayall($re1r);
		}
		$smarty->assign('person_list', $person_list_array);

		// - 分页

		$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
		$smarty->assign('page', $fpage->show(2)); // 输出分页
		$smarty->assign('url', base64_encode($fpage->_get_url($page))); // 记住url，以便返回

		break;

	case 'create':


		// 输出当前日期

		$smarty->assign('time1', date("Y年m月d日", time()));
		$smarty->assign('time2', date("Y年m月d日", time()+14*3600*24));

		break;


	case 'createsave':

		$place = $_POST['place']; // 职位名称
		$jumpurl = 'person.php?act=create&pid='.$pid; // 跳转链接，默认返回
		if (empty($place)) {
			$message = '验证码不能为空';
		} else {

			// - 参数设置

			$_POST['time'] = time();

			// - 插入数据表
			$db->insert_list("{$prefix}_person", $_POST, '|place|ptime|co|time|num|city|duty|bewrite|request|compositor|available|exp|pnum|pay');
			$message = $place.'已经添加成功,正在返回诚聘英才列表!';
			$jumpurl = 'person.php?act=list&pid='.$pid; // 成功后跳转回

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

		// - 输出编辑列表
		$re1s = $db->query("select * from {$prefix}_person where id = '$id'");
		$re1r = $db->getarray($re1s);
		$re1r['timed'] = date("Y-m-d",$re1r['time']);
		$re1r['timet'] = date("H:i:s",$re1r['time']);
		$editlist = smarrayall($re1r);
		$smarty->assign('edit', $editlist); // 定义显示数组

		break;

	case 'editsave':

		// - 安全检查、变量设置
		$id       = f_int($_POST['id']);
		$place = $_POST['place']; // 职位名称
		$jumpurl = 'person.php'; // 跳转链接，默认返回
		if (empty($place)) {
			$message = '职位不能为空';
		} else {

			// - 设定参数
			$condition    = 'id='.$id; // 条件

			// - 编辑数据
			$db->update_list("{$prefix}_person", $_POST, $condition, '|place|ptime|co|time|num|city|duty|bewrite|request|compositor|available|exp|pnum|pay');
			$message = $place.'已经编辑成功,正在返回!';
			$jumpurl = base64_decode($_GET['url']); // 成功后跳转回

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
		$re1s = $db->query("select * from {$prefix}_person where id = '$id'");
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
			$re1s         = $db->query("select place from {$prefix}_person where id = '$val'");
			$re1r         = $db->getarray($re1s);
			$message     .= '确认要'.$operationtxt.$re1r['place'].'吗..<br>';
		}
		$moderatelist = substr($moderatelist, 0, -1);

		$action  = 'person.php?act=group&operation='.$operation.'&moderatelist='.$moderatelist.'&did='.$did.'&url='.$url;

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
				$re1s = $db->query("select available,place from {$prefix}_person where id = '$val'");
				$re1r = $db->getarray($re1s);
				if ($re1r['available'] == 0) {
					$db->update("update {$prefix}_person set available=1 where id='$val'");
				} else {
					$db->update("update {$prefix}_person set available=0 where id='$val'");
				}
				$message .= $re1r['place'].'已经'.$operationtxt.'操作成功..<br>';
			}
		} elseif ($operation == 'del') { // 选择删除操作
			$operationtxt = '<font color=#FF5B5B>删除</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select place from {$prefix}_person where id = '$val'");
				$re1r = $db->getarray($re1s);
				// 删除操作
				$db->del("delete from {$prefix}_person where id='$val'");
				$message .= $re1r['place'].'已经'.$operationtxt.'操作成功..<br>';
			}
		} elseif ($operation == 'passed') { // 选择审核操作
			$operationtxt = '<font color=#006600>审核</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select passed,place from {$prefix}_person where id = '$val'");
				$re1r = $db->getarray($re1s);
				if ($re1r['passed'] == 0) {
					$db->update("update {$prefix}_person set passed=1 where id='$val'");
				} else {
					$db->update("update {$prefix}_person set passed=0 where id='$val'");
				}
				$message .= $re1r['place'].'已经'.$operationtxt.'操作成功..<br>';
			}
		} elseif ($operation == 'move') { // 批量移动到目录
			$operationtxt = '<font color=#000000>批移</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select place from {$prefix}_person where id = '$val'");
				$re1r = $db->getarray($re1s);
				$db->update("update {$prefix}_person set did='$did' where id='$val'");
				$message .= $re1r['place'].'已经'.$operationtxt.'操作成功..<br>';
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
		$re1s    = $db->query("select * from {$prefix}_person where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$action  = 'person.php?pid='.$pid.'&act=del&id='.$id.'&page='.$page.'&url='.$url;
		$message = '确认要删除'.$re1r['place'].'吗';

		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('action', $action); // 跳转url
		$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
		exit();

		break;

	case 'del':

		// 提交示例person.php?act=del&id=5
		$id      = f_int($_GET['id']);
		$re1s    = $db->query("select * from {$prefix}_person where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$message = $re1r['place'].'已经被删除,正在返回!';
		$jumpurl = base64_decode($_GET['url']);

		// 删除操作
		$db->del("delete from {$prefix}_person where id='$id'");

		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;


	case 'delpconfirm':

		$id      = f_int($_GET['id']);
		$url     = $_GET['url'];
		$re1s    = $db->query("select * from {$prefix}_person3 where pid = '$id'");
		$re1r    = $db->getarray($re1s);
		$action  = 'person.php?pid='.$pid.'&act=delp&id='.$id.'&page='.$page.'&url='.$url;
		$message = '确认要删除'.$re1r['username'].'吗';

		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('action', $action); // 跳转url
		$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
		exit();

		break;

	case 'delp':

		// 提交示例person.php?act=del&id=5
		$id      = f_int($_GET['id']);
		$re1s    = $db->query("select * from {$prefix}_person3 where pid = '$id'");
		$re1r    = $db->getarray($re1s);
		$message = $re1r['username'].'已经被删除,正在返回!';
		$jumpurl = base64_decode($_GET['url']);

		// 删除操作
		$db->del("delete from {$prefix}_person3 where pid='$id'");

		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;

case 'excle':
header("Content-Type: application/vnd.ms-excel");
header("Accept-Ranges:bytes");        
header("Content-type:charset=utf-8");        
header("Content-Disposition: attachment; filename=card.xls");
header("Pragma: no-cache");
header("Expires: 0");

$ca=iconv("utf-8", "gb2312", "验证码");
$nm=iconv("utf-8", "gb2312", "产品名称");
$jh=iconv("utf-8", "gb2312", "编号");
$mm=iconv("utf-8", "gb2312", "车型");
$used=iconv("utf-8", "gb2312", "联系人");
$tel=iconv("utf-8", "gb2312", "联系电话");
$date=iconv("utf-8", "gb2312", "销售日期");
$shop=iconv("utf-8", "gb2312", "销售店");
echo "$ca\t $nm\t $jh\t $mm\t $used\t $tel\t $date\t $shop\n";


$re1s = $db->query("select t.*,o.* from {$prefix}_product t,{$prefix}_person o where o.request=t.id");
while($re1r = $db->getarray($re1s)){
$re1r[63]=iconv("utf-8", "gb2312", $re1r[63]);
$re1r[cn_title]=iconv("utf-8", "gb2312", $re1r['cn_title']);
$re1r[27]=iconv("utf-8", "gb2312", $re1r[27]);
$re1r[56]=iconv("utf-8", "gb2312", $re1r[56]);
$re1r[68]=iconv("utf-8", "gb2312", $re1r[68]);
$re1r[69]=iconv("utf-8", "gb2312", $re1r[69]);
$re1r[65]=iconv("utf-8", "gb2312", $re1r[65]);
$re1r[64]=iconv("utf-8", "gb2312", $re1r[64]);
echo "{$re1r[63]}\t $re1r[cn_title]\t {$re1r[27]}\t {$re1r[56]}\t {$re1r[68]}\t {$re1r[69]}\t {$re1r[65]}\t {$re1r[64]}\n";
}

exit;
break;


case 'check':
$place=$_GET['place'];

$re1s = $db->query("select * from {$prefix}_person where place = '".$place."'");
$re1r = $db->getarray($re1s);
if($re1r){
echo "false";
}
exit;
break;
}

/**
 +-------------------------------------------------------------------
 * 调用诚聘英才文件
 +-------------------------------------------------------------------
 */
// 程序结束时间
$smarty->assign('ptime', ptime($time_start));
$smarty->assign('act', $act);
$smarty->assign('pid', $pid);
$smarty->display('skins/'.$b_skins.'/zt_person.html');
?>