<?php
/**
 * Blog设置
 * @copyright Copyright (c) 2002 - 2007 blogbus.com (www.blogbus.com)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-09-15
 */
require_once('purview.php'); // 后台安全权限文件
require_once('../include/function.php'); // 调用函数库
require_once('../include/page.class.php'); // 调用分页类
require_once('../include/uploadfile.class.php'); // 调用上传类
/**
 +-------------------------------------------------------------------
 * 主体处理程序 $act
 +-------------------------------------------------------------------
 * index  默认
 * login  验证
 +-------------------------------------------------------------------
 */

$act = empty($_GET['act']) ? 'setup' : $_GET['act'];

switch($act) {

	case 'setup':

		// - 安全检查、变量设置
		$id  = 1;

		// - 输出配置列表
		$re1s = $db->query("select * from {$prefix}_blog_setup where id = '$id'");
		$re1r = $db->getarray($re1s);
		$editlist = smarrayall($re1r);
		$smarty->assign('edit', $editlist); // 定义显示数组

		break;


	case 'setupsave':

		// - 安全检查、变量设置
		$id       = 1;
		$blogname = $_POST['blogname'];
		$url      = $_POST['url'];
		$jumpurl = 'blog_setup.php'; // 跳转链接，默认返回
		if (empty($blogname) || empty($jumpurl)) {
			$message = '博客名称和博客地址不能为空';
			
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
				$_POST['photo'] = $uploadList['photo'];

				// - 处理图片
				$re1s = $db->query("select photo from {$prefix}_blog_setup where  id = '$id'");
				$re1r = $db->getarray($re1s);
				if (!empty($_FILES['photo']['name'])) {
					if (!empty($re1r['photo'])) {
						@unlink("../upload/system/".$re1r['photo']);
					}
					$db->update_list("{$prefix}_blog_setup", $_POST, $condition, '|photo');
				}

				// - 更改除图片外的其它数据

				// - 编辑数据
				$db->update_list("{$prefix}_blog_setup", $_POST, $condition, '|blogname|url|bewrite|hits');
				$message = $blogname.'已经编辑成功,正在返回!';
				$jumpurl = 'blog_setup.php'; // 成功后跳转回

			} else {
				$message = $upload->getErrorMsg();
			}

		}
		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 5); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;

}


/**
 +-------------------------------------------------------------------
 * 调用模板文件
 +-------------------------------------------------------------------
 */

// 程序结束时间
$smarty->assign('ptime', ptime($time_start));
$smarty->assign('act', $act);
$smarty->display('skins/'.$b_skins.'/zt_blog_setup.html');
?>