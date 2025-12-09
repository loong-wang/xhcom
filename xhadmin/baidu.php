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
$root="http://".$_SERVER['SERVER_NAME'];
$smarty->assign('root', $root);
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
switch($act) {


	case 'setup':

		// - 输出编辑列表
		$re1s = $db->query("select * from {$prefix}_setup where id = 1");
		$re1r = $db->getarray($re1s);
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
       $db->update_list("{$prefix}_setup", $_POST, $condition, '|mip_active|mip_stats_token|mip_push_url');



function toid($pid){
if(!$pid) return;
 unset($id_array);
 global $db,$prefix,$smarty;
 $id_array="0";
 $id_array.=",".$pid;
 
 $re1s = $db->query("select * from {$prefix}_product_dir where did=$pid");
 while($re1r = $db->getarray($re1s)) {
  $id_array.=",".$re1r['id'];
  $unid=$re1r['id'];
   $re2s = $db->query("select * from {$prefix}_product_dir where did=$unid");
   while($re2r = $db->getarray($re2s)) {
    $id_array.=",".$re2r['id'];
	$unid=$re2r['id'];
	 $re3s = $db->query("select * from {$prefix}_product_dir where did=$unid");
	 while($re3r = $db->getarray($re3s)) {
	  $id_array.=",".$re3r['id'];
	 }
   }
 }
 
  return $id_array;
}
$mip_active=$_POST['mip_active'];
if($mip_active==1){
copy("../mip/active.htaccess","../mip/.htaccess");


if (!file_exists('../mip/install.lock')){

$urls = array();
$home=$root."/mip/";
array_push($urls,$home);
$re1s = $db->query("select id,CONCAT('".$home."',prefix,route) as route from {$prefix}_product_dir where  did=0  and available=1 and type!='down'");
while($re1r = $db->getarray($re1s)) {
array_push($urls,$re1r['route']);
$re2s = $db->query("select *,CONCAT('".$rturl."',prefix,route) as route from {$prefix}_product_dir where  did={$re1r['id']}  and available=1 and type!='down'");
while($re2r = $db->getarray($re2s)) {
array_push($urls,$re2r['route']);
$re3s = $db->query("select *,CONCAT('".$rturl."',prefix,route) as route from {$prefix}_product_dir where  did={$re2r['id']}  and available=1 and type!='down'");
while($re3r = $db->getarray($re3s)) {
array_push($urls,$re3r['route']);
$re4s = $db->query("select *,CONCAT('".$rturl."',prefix,route) as route from {$prefix}_product_dir where  did={$re3r['id']}  and available=1 and type!='down'");
while($re4r = $db->getarray($re4s)) {
array_push($urls,$re4r['route']);
}
}
}
$n=toid($re1r['id']);
$re0s = $db->query("select CONCAT('".$home."',prefix,'p-',route) as route from {$prefix}_product where passed=1 and available=1 and did in($n)");
while($re0r = $db->getarray($re0s)) {
array_push($urls,$re0r['route']);
}
}



$success=mip_save($urls);


if($success>0){
$myfile = fopen("../mip/install.lock", "w") or die("Unable to open file!");
$txt = "";
fwrite($myfile, $txt);
fclose($myfile);
}

}

}else{
copy("../mip/suspend.htaccess","../mip/.htaccess");
}



       $message = "移动网页加速设置成功。";
	   if($success>0) $message = $message."并成功推送了".$success."条。";
	   $jumpurl = 'baidu.php?act=setup'; // 成功后跳转回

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
$smarty->display('skins/'.$b_skins.'/zt_baidu.html');
?>