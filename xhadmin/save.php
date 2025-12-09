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
       $db->update_list("{$prefix}_setup", $_POST, $condition, '|defent_right|defent_other|defent_other_domain');
       $message = '统计设计已经成功,正在返回....!';
			

		$jumpurl = 'save.php?act=setup'; // 成功后跳转回



$defent_other=$_POST['defent_other'];
if($defent_other==1){
$str_tmp="RewriteEngine on\r\n";
$str_tmp.="RewriteCond %{HTTP_REFERER} !^$\r\n";
$str_tmp.="RewriteCond %{HTTP_REFERER} !^http://(www\.)?baidu.com(/)?.*$ [NC]\r\n";
$str_tmp.="RewriteCond %{HTTP_REFERER} !^http://(www\.)?google.com(/)?.*$ [NC]\r\n";
$str_tmp.="RewriteCond %{HTTP_REFERER} !^http://(www\.)?sogou.com(/)?.*$ [NC]\r\n";
$str_tmp.="RewriteCond %{HTTP_REFERER} !^http://(www\.)?soso.com(/)?.*$ [NC]\r\n";
$str_tmp.="RewriteCond %{HTTP_REFERER} !^http://(www\.)?youdao.com(/)?.*$ [NC]\r\n";
$str_tmp.="RewriteCond %{HTTP_REFERER} !^http://(www\.)?yahoo.cn(/)?.*$ [NC]\r\n";
$ddom=str_ireplace("https://","",$root);
$ddom=str_ireplace("http://","",$ddom);
$ddom=str_ireplace("www.","",$ddom);
$str_tmp.="RewriteCond %{HTTP_REFERER} !^http://(www\.)?".$ddom."(/)?.*$ [NC]\r\n";
$str_tmp.="RewriteCond %{HTTP_REFERER} !^https://(www\.)?".$ddom."(/)?.*$ [NC]\r\n";
$defent_other_domain=$_POST['defent_other_domain'];
$groupData = explode(PHP_EOL,$defent_other_domain);
foreach($groupData as $key=>$val) {
$ddom=str_ireplace("https://","",$val);
$ddom=str_ireplace("http://","",$ddom);
$ddom=str_ireplace("www.","",$ddom);
$str_tmp.="RewriteCond %{HTTP_REFERER} !^http://(www\.)?".$ddom."(/)?.*$ [NC]\r\n";
$str_tmp.="RewriteCond %{HTTP_REFERER} !^https://(www\.)?".$ddom."(/)?.*$ [NC]\r\n";
}
$str_tmp.="RewriteRule (.*) http://imgcache.qq.com/qzone/client/photo/swf/no.gif [R,NC,L]\r\n";
$myfile = fopen("../dataimage/.htaccess", "w") or die("Unable to open file!");
fwrite($myfile, $str_tmp);
fclose($myfile);
$myfile = fopen("../images/.htaccess", "w") or die("Unable to open file!");
fwrite($myfile, $str_tmp);
fclose($myfile);
$myfile = fopen("../upload/.htaccess", "w") or die("Unable to open file!");
fwrite($myfile, $str_tmp);
fclose($myfile);
}else{
@unlink("../dataimage/.htaccess");
@unlink("../images/.htaccess");
@unlink("../upload/.htaccess");
}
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
$smarty->display('skins/'.$b_skins.'/zt_save.html');
?>