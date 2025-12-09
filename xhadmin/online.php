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
require_once('page.system.php'); // 调用分页类
$smarty->assign('root', $root);
/**
 +-------------------------------------------------------------------
 * 主体处理程序 $act
 +-------------------------------------------------------------------
 * setup  常用配置
 +-------------------------------------------------------------------
 */
$act = empty($_GET['act']) ? 'list' : $_GET['act'];
		$cn   = $_POST['tj']==1 ? $_POST['cn'] : $_SESSION['cn'];
		$tk   = $_POST['tj']==1 ? $_POST['tk'] : $_SESSION['tk'];
		$en   = $_POST['tj']==1 ? $_POST['en'] : $_SESSION['en'];
		$smarty->assign('cn', $cn); // 简
		$smarty->assign('tk', $tk); // 繁
		$smarty->assign('en', $en); // 英
		$smarty->assign('admin', $admin);


function getLine($file, $line, $length = 4096){
    $returnTxt = null; // 初始化返回
    $i = 1; // 行数
 
    $handle = @fopen($file, "r");
    if ($handle) {
        while (!feof($handle)) {
            $buffer = fgets($handle, $length);
            if($line == $i) $returnTxt = $buffer;
            $i++;
        }
        fclose($handle);
    }
    return $returnTxt;
}
$setapp=dirname(__FILE__).'/../livechat/php/config/app.settings.php';

switch($act) {


	case 'list':
	
		$perpage = empty($_GET['pe']) ? 10 : $_GET['pe']; // 每页显示记录条数
		$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
		$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据
		
		$re1s = $db->query("select * from mirrormx_customer_chat_user where roles!='guest' order by id asc limit $pbegin,$perpage");
		$tal     = $db->getarray($db->query("select COUNT(*) as total from mirrormx_customer_chat_user where roles!='guest'")); // 总记录条数
		$total   = $tal['total'];
		while($re1r = $db->getarray($re1s)) {
			$did  = $re1r['did'];
			$re2s = $db->query("select * from {$prefix}_groups where id={$re1r['groupid']}");
			$re2r = $db->getarray($re2s);
			$re1r['d_title'] = $re2r['title'];
			$manager_list_array[] = smarrayall($re1r);
		}
		$smarty->assign('manager_list', $manager_list_array);
		$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
		$smarty->assign('page', $fpage->show(2)); // 输出分页
		$smarty->assign('url', base64_encode($fpage->_get_url($page))); // 记住url，以便返回
		
	



$email=str_replace("contactMail=","",getLine($setapp, 9));
$sharedFileMaxSize=str_replace("sharedFileMaxSize=","",getLine($setapp, 25));
$primaryColor=str_replace("primaryColor=","",getLine($setapp, 3));
$secondaryColor=str_replace("secondaryColor=","",getLine($setapp, 4));
$labelColor=str_replace("labelColor=","",getLine($setapp, 5));
$askForMail=str_replace("askForMail=","",getLine($setapp, 10));
$widgetWidth=str_replace("widgetWidth=","",getLine($setapp, 13));
$widgetHeight=str_replace("widgetHeight=","",getLine($setapp, 14));
$widgetSide=str_replace("widgetSide=","",getLine($setapp, 15));
$widgetOffset=str_replace("widgetOffset=","",getLine($setapp, 16));

$email=str_replace(PHP_EOL,"",$email);
$sharedFileMaxSize=str_replace(PHP_EOL,"",$sharedFileMaxSize);
$primaryColor=str_replace(PHP_EOL,"",$primaryColor);
$secondaryColor=str_replace(PHP_EOL,"",$secondaryColor);
$labelColor=str_replace(PHP_EOL,"",$labelColor);
$askForMail=str_replace(PHP_EOL,"",$askForMail);
$widgetWidth=str_replace(PHP_EOL,"",$widgetWidth);
$widgetHeight=str_replace(PHP_EOL,"",$widgetHeight);
$widgetSide=str_replace(PHP_EOL,"",$widgetSide);
$widgetOffset=str_replace(PHP_EOL,"",$widgetOffset);




		$re1s = $db->query("select online_pc,online_mob,online_type,online_code,online_notice,id from {$prefix}_setup where id = 1");
		$re1r = $db->getarray($re1s);
$re1r['contactMail']=$contactMail;
$re1r['email']=$email;
$re1r['sharedFileMaxSize']=$sharedFileMaxSize;
$re1r['primaryColor']=$primaryColor;
$re1r['secondaryColor']=$secondaryColor;
$re1r['labelColor']=$labelColor;
$re1r['askForMail']=$askForMail;
$re1r['widgetWidth']=$widgetWidth;
$re1r['widgetHeight']=$widgetHeight;
$re1r['widgetSide']=$widgetSide;
$re1r['widgetOffset']=$widgetOffset;
		$editlist = smarrayall($re1r);
		$smarty->assign('edit', $editlist); // 定义显示数组
		break;

	case 'setupsave':

		// - 安全检查、变量设置
		$id   = 1;
		$_POST['online_pc'] = $_POST['online_pc']==1 ? 1 : 0;
		$_POST['tk'] = $_POST['tk']==1 ? 1 : 0;
		$_POST['online_mob'] = $_POST['online_mob']==1 ? 1 : 0;


$contactMail="contactMail=".$_POST['email'];
$sharedFileMaxSize="sharedFileMaxSize=".$_POST['sharedFileMaxSize'];
$primaryColor="primaryColor=".$_POST['primaryColor'];
$secondaryColor="secondaryColor=".$_POST['secondaryColor'];
$labelColor="labelColor=".$_POST['labelColor'];
$_POST['askForMail'] = $_POST['askForMail']==true ? true: false;
$askForMail="askForMail=".$_POST['askForMail'];
$widgetWidth="widgetWidth=".$_POST['widgetWidth'];
$widgetHeight="widgetHeight=".$_POST['widgetHeight'];
$widgetSide="widgetSide=".$_POST['widgetSide'];
$widgetOffset="widgetOffset=".$_POST['widgetOffset'];


$origin_str = file_get_contents(dirname(__FILE__).'/../livechat/php/config/app.settings.php');
$update_str = str_replace(getLine($setapp, 9), $contactMail.PHP_EOL, $origin_str);
$update_str = str_replace(getLine($setapp, 25), $sharedFileMaxSize.PHP_EOL, $update_str);

$update_str = str_replace(getLine($setapp, 3), $primaryColor.PHP_EOL, $update_str);
$update_str = str_replace(getLine($setapp, 4), $secondaryColor.PHP_EOL, $update_str);
$update_str = str_replace(getLine($setapp, 5), $labelColor.PHP_EOL, $update_str);
$update_str = str_replace(getLine($setapp, 10), $askForMail.PHP_EOL, $update_str);
$update_str = str_replace(getLine($setapp, 13), $widgetWidth.PHP_EOL, $update_str);
$update_str = str_replace(getLine($setapp, 14), $widgetHeight.PHP_EOL, $update_str);
$update_str = str_replace(getLine($setapp, 15), $widgetSide.PHP_EOL, $update_str);
$update_str = str_replace(getLine($setapp, 16), $widgetOffset.PHP_EOL, $update_str);



//$update_str = str_replace(getLine($setapp, 3), $widgetOffset.PHP_EOL, $update_str);
//$update_str = str_replace(getLine($setapp, 4), $primaryColor.PHP_EOL, $update_str);
//$update_str = str_replace(getLine($setapp, 5), $secondaryColor.PHP_EOL, $update_str);
//$update_str = str_replace(getLine($setapp, 10), $labelColor.PHP_EOL, $update_str);
//$update_str = str_replace(getLine($setapp, 13), $askForMail.PHP_EOL, $update_str);
//$update_str = str_replace(getLine($setapp, 14), $widgetWidth.PHP_EOL, $update_str);
//$update_str = str_replace(getLine($setapp, 15), $widgetHeight.PHP_EOL, $update_str);
//$update_str = str_replace(getLine($setapp, 16), $widgetSide.PHP_EOL, $update_str);



file_put_contents(dirname(__FILE__).'/../livechat/php/config/app.settings.php', $update_str);
		// - 插入数据表
		$condition = 'id='.$id; // 条件
		$db->update_list("{$prefix}_setup", $_POST, $condition, '|online_pc|online_mob|online_type|online_code|online_notice');
		



		$message="设置成功，正在返回";
		$jumpurl = 'online.php?act=list'; // 成功后跳转回

		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();


break;

	case 'delconfirm':

		$id      = f_int($_GET['id']);
		$url     = $_GET['url'];
		$re1s    = $db->query("select * from mirrormx_customer_chat_user where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$action  = 'online.php?act=del&id='.$id.'&page='.$page.'&url='.$url;
		$message = '确认要删除'.$re1r['name'].'吗';

		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('action', $action); // 跳转url
		$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
		exit();

		break;

	case 'del':

		// 提交示例manager.php?act=del&id=5
		$id      = f_int($_GET['id']);
		$re1s    = $db->query("select * from mirrormx_customer_chat_user where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$message = $re1r['name'].'已经被删除,正在返回!';
		$jumpurl = base64_decode($_GET['url']);

		// 删除操作
		$db->del("delete from mirrormx_customer_chat_user where id='$id'");

		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;
		
case 'edituser':
        $id  = f_int($_GET['id']);
		$url = $_GET['url'];
		$smarty->assign('id', $id); // 定义显示url
		$smarty->assign('url', $url); // 定义显示url
		$re1s = $db->query("select * from mirrormx_customer_chat_user where id = '$id'");
		$re1r = $db->getarray($re1s);
		$editlist = smarrayall($re1r);
		$smarty->assign('edit', $editlist); // 定义显示数组
break;

case 'editsave':
		$id       = f_int($_POST['id']);
		$condition    = 'id='.$id; // 条件
		$name  = $_POST['name']; // 用户名
		$password  = $_POST['password'];
		$mail  = $_POST['mail'];
			if (!empty($password)) {
				$_POST['password'] = sha1(md5($password));
				$db->update_list("mirrormx_customer_chat_user", $_POST, $condition, '|password');
			}
			$db->update_list("mirrormx_customer_chat_user", $_POST, $condition, '|name|mail');
			$message = $username.'已经编辑成功,正在返回!';
			$jumpurl = base64_decode($_GET['url']); // 成功后跳转回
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
$smarty->display('skins/'.$b_skins.'/zt_online.html');
?>