<?php
/**
 * 后台配置程序
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-05-22
 */
require_once('purview.php'); // 后台安全权限文件
require_once('../include/function.php'); // 调用函数库
require_once('../include/uploadfile.class.php'); // 调用上传类
/**
 +-------------------------------------------------------------------
 * 主体处理程序 $act
 +-------------------------------------------------------------------
 * setup  常用配置
 +-------------------------------------------------------------------
 */
$act = empty($_GET['act']) ? 'setup' : $_GET['act'];
		$cn   = $_POST['tj']==1 ? $_POST['cn'] : $_SESSION['cn'];
		$tk   = $_POST['tj']==1 ? $_POST['tk'] : $_SESSION['tk'];
		$en   = $_POST['tj']==1 ? $_POST['en'] : $_SESSION['en'];
		$smarty->assign('cn', $cn); // 简
		$smarty->assign('tk', $tk); // 繁
		$smarty->assign('en', $en); // 英
		$smarty->assign('admin', $admin);
$smarty->assign('setup', $setup);
		
		$re1s = $db->query("select * from {$prefix}_product_dir where did=0 order by compositor asc,id asc limit 0, 200");
		while($re1r = $db->getarray($re1s)) {
			$d = 0;
			$re2s = $db->query("select * from {$prefix}_product_dir where did={$re1r['id']} order by compositor asc,id asc limit 0, 300");
			while($re2r = $db->getarray($re2s)) {
				$re1r['dlist'][$d] = smarrayall($re2r);
				$re3s = $db->query("select * from {$prefix}_product_dir where did={$re2r['id']} order by compositor asc,id asc limit 0, 300");
				$t=0;
				while($re3r = $db->getarray($re3s)) {
					$re1r['dlist'][$d]['dlist'][] = smarrayall($re3r);
					$re4s = $db->query("select * from {$prefix}_product_dir where did={$re3r['id']} order by compositor asc,id asc limit 0, 300");
					while($re4r = $db->getarray($re4s)) {
$re4r['myurl']="product.php?did=".$re4r['id']."&key=cn_title&available=2&stime=".$lastyear."&etime=".$thisyear."&ss=&order=compositor&sc=desc&pe=10&act=list&ser=1&Submit=%E6%90%9C%E7%B4%A2";
					$re1r['dlist'][$d]['dlist'][$t]['dlist'][] = smarrayall($re4r);
					}
					$t++;
				}
				$d++;
			}
			$product_dir_list_array[] = smarrayall($re1r);
		}
		$smarty->assign('product_dir_list', $product_dir_list_array);
switch($act) {


	case 'setup':




		$re1s = $db->query("select * from {$prefix}_phone_index order by compositor asc,id asc");
		while($re1r = $db->getarray($re1s)) {
			$phone_index_array[] = smarrayall($re1r);
		}
		$smarty->assign('phone_index', $phone_index_array);
		
		
		
		



		// - 输出编辑列表
		$re1s = $db->query("select * from {$prefix}_phone where id = 1");
$re1r = $db->getarray($re1s);
		
		$applyto=$re1r['applyto'];
if($applyto){
$list = explode(',', $applyto);
$smarty->assign('applyto', $list);
}

		$editlist = smarrayall($re1r);
		$smarty->assign('edit', $editlist); // 定义显示数组

		// - 输出模板列表
		$handle = @opendir('../skins');
		while ($file = @readdir($handle)) {
			if($file!="." and $file!=".." and is_dir("../skins/".$file)==true) {
				$skins_list_array[] = $file;
			}
		}

		$smarty->assign('skins_list', $skins_list_array);
		$smarty->assign('b_skins', $skins); // 当前默认模板 // 当前默认模板

		break;

	case 'setupsave':

		// - 安全检查、变量设置
		$id   = 1;

		// - 插入数据表
		$condition = 'id='.$id; // 条件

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



if($_POST['icover_1_del']){
$_POST['icover_1']  ='';
}


if($_POST['icover_2_del']){
$_POST['icover_2']  ='';
}


if($_POST['icover_3_del']){
$_POST['icover_3']  ='';
}



if($_POST['icover_4_del']){
$_POST['icover_4']  ='';
}


if($_POST['icover_5_del']){
$_POST['icover_5']  ='';
}


			
		
			// - 处理非图片数据
if($_POST['applyto']){
$_POST['applyto']=implode(",", $_POST['applyto']);
}



			
			

			$db->update_list("{$prefix}_phone", $_POST, $condition, '|color|isvar|issound|number|sms|applyto|logo|icover_1|icover_2|icover_3|icover_4|icover_5');
			$message = '通用设置已经成功,正在返回....!';
		} else {
			$message = $upload->getErrorMsg();
		}

		$jumpurl = 'phone.php?act=setup'; // 成功后跳转回

		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;
		
		
		


case 'create':	
$id   = $_GET['id'];
if($id>0){
		// - 输出编辑列表
		$re1s = $db->query("select * from {$prefix}_phone_index where id = '$id'");
		$re1r = $db->getarray($re1s);
		$editlist = smarrayall($re1r);
		$smarty->assign('edit', $editlist); // 定义显示数组

}

$list=scandir("../m/".$setup['phonetype']."/moudels/");
$x=0;
foreach ($list as $key => $value) {
if($value!="." and $value!=".."){
$row[$x]=$value;
$x++;
}
}
$smarty->assign('row', $row);
break;



	
case 'phonesave':
$cn_title = $_POST['cn_title']; // 简体标题
		$tk_title = $_POST['tk_title']; // 繁体标题
		$en_title = $_POST['en_title']; // 英文标题

if(empty($_POST['moudel_open'])) $_POST['moudel']="";


if (empty($cn_title) && empty($tk_title) && empty($en_title)) {
$message = '标题不能为空';
} else {
if($_POST['id']>0){
$condition = 'id='.$_POST['id']; // 条件
$_POST['news']   = empty($_POST['news']) ? 0 : $_POST['news'];
$_POST['hot']    = empty($_POST['hot']) ? 0 : $_POST['hot'];
$db->update_list("{$prefix}_phone_index", $_POST, $condition, '|did|cn_title|tk_title|en_title|hidesome|cn_informatoin|tk_informatoin|en_informatoin|extend|hot|news|number|compositor|available|moudel');		
$message = $cn_title.':已经修改成功!';
}else{
$db->insert_list("{$prefix}_phone_index", $_POST, '|did|cn_title|tk_title|en_title|hidesome|cn_informatoin|tk_informatoin|en_informatoin|extend|hot|news|number|compositor|available|moudel');
$message = $cn_title.':已经添加成功!';
}
}




				
				
				
$jumpurl = 'phone.php?act=setup'; // 成功后跳转回
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();
break;



	case 'delconfirm':

		$id      = f_int($_GET['id']);
		$re1s    = $db->query("select * from {$prefix}_phone_index where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$action  = 'phone.php?act=del&id='.$id;
		$message = '确认要删除'.$re1r['cn_title'].'吗';

		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('action', $action); // 跳转url
		$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
		exit();

		break;

	case 'del':

		// 提交示例about.php?act=del&id=5
		$id      = f_int($_GET['id']);
		$re1s    = $db->query("select * from {$prefix}_phone_index where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$message = $re1r['cn_title'].'已经被删除,正在返回!';
		$jumpurl = 'phone.php?act=setup';
		// 删除操作
		$db->del("delete from {$prefix}_phone_index where id='$id'");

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
 * 调用关于我们文件
 +-------------------------------------------------------------------
 */
// 程序结束时间

$smarty->assign('ptime', ptime($time_start));
$smarty->assign('act', $act);
$smarty->display('skins/'.$b_skins.'/zt_phone_'.$setup['phonetype'].'.html');
?>