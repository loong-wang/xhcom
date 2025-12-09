<?php
/**
 * 后台案例程序
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v4.0 2007-06-06
 */
require_once('purview.php'); // 后台安全权限文件
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Myphp</title>
<link href="skins/default/images/css.css" rel="stylesheet" type="text/css">
<?
if($_GET['act']==1) {
	$upload_file = $_FILES['picture']['tmp_name'];
	$imgtype_type = strtolower(strrchr($_FILES['picture']['name'],"."));//取得小写的扩展名
	$down_type=".doc|.zip|.rar|.gif|.jpg|.jpeg|.png|.xls|.pdf|.ppt|.exe";
	if (!strstr($down_type, $imgtype_type)) {
			echo "<span class=txt>请上传".$down_type."类型文件</span>";
			exit;
	}
	$imgtype = strtolower($_FILES['picture']['name']);//取得小写的文件名
	$image   = "down_".time()."_".$imgtype;
	$upload_file_name = $image;
	if($upload_file) {
		$file_size_max = 100000000;// 100M限制文件上传最大容量(bytes)
		$store_dir = "../upload/down/";// 上传文件的储存位置
		$accept_overwrite = 0;//是否允许覆盖相同文件
		// 检查文件大小
		if ($upload_file_size > $file_size_max) {
			echo "<span class=txt>对不起，你的文件容量大于规定</span>";
			exit;
		}	
		if (file_exists($store_dir.$upload_file_name) && !$accept_overwrite) {
			echo "<span class=txt>存在相同文件名的文件</span>";
			exit;
		}
		if (!move_uploaded_file($upload_file,$store_dir.$upload_file_name)) {
			echo "<span class=txt>复制文件失败</span>";
			exit;
		} else{
?>
<SCRIPT LANGUAGE=JavaScript><!--
	parent.opli("<? echo $upload_file_name;?>");
	//-->
</SCRIPT>
<?		
			//echo "你已成功上传了文件:";		
		}
	}  
}
?>
</head>
<body leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
<form name="form1" enctype="multipart/form-data" method="post" action="down_upload.php?act=1">
  <table width="100%"  border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td><input name="picture" type="file" class="fmInput" id="picture" style="WIDTH:350" size="46">
        <input name="Submit3" type="submit" class="fmInput" value="上传 "></td>
    </tr>
  </table>
</form>
</body>
</html>
