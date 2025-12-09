<?php
session_start();
require_once('purview.php'); // 后台安全权限文件
//note 加载MooPHP框架
require dirname(__FILE__) . '/MooPHP/MooPHP.php';
//note:加载配置文件
require dirname(__FILE__) . '/MooPHP/MooConfig.php';
$admin = $db->getOne("SELECT * FROM {$tablePre}admin WHERE id='1'");
$pass = $admin['pass'];
$document=$_SERVER['DOCUMENT_ROOT'];
header("Content-type: text/html; charset=".$charset);

$action  = isset($action) ? $action : 'formlist';
if($action == 'delform') {
	$datalist = $db->getAll("SELECT id FROM {$tablePre}form_data WHERE fid=$fid ORDER BY id DESC");
	$typelist = $db->getAll("SELECT id FROM {$tablePre}form_type WHERE fid='$fid' ORDER BY id DESC");
	if(count($datalist)) {
		foreach($datalist AS $v) {
			$dataid[] = $v['id'];
		}
		$dataid = implode(",", $dataid);
		$dataid = preg_replace("/([\d]+)/", "'\\1'", $dataid);
		$db->query("DELETE FROM {$tablePre}form_data WHERE id IN ($dataid)");
	}
	if(count($typelist)) {
		foreach($typelist AS $t) {
			$typeid[] = $t['id'];
		}
		$typeid = implode(",", $typeid);
		$typeid = preg_replace("/([\d]+)/", "'\\1'", $typeid);
		$db->query("DELETE FROM {$tablePre}form_type WHERE id IN ($typeid)");
	}
	if(file_exists($document."/moudel/formsb/$fid.html")) {
		@unlink($document."/moudel/formsb/$fid.html");
	}
	$db->query("DELETE FROM {$tablePre}form WHERE fid='$fid'");
	msg('表单已删除', 'subok', '?action=formlist');
} elseif ($action == 'deloption') {
	if($id && $fid) {
	$db->query("DELETE FROM {$tablePre}form_type WHERE fid='$fid' AND id='$id'");
	}
	msg('表单选项已删除', 'subok', '?action=listoption&fid='.$fid);

} elseif ($action == 'display') {
	$f = $db->getOne("SELECT * FROM {$tablePre}form WHERE fid='$fid'");
	$display = $f['display'] ? 0 : 1;
	$db->query("UPDATE {$tablePre}form SET display='$display' WHERE fid='$fid'");
	if($display == 0){
		if(file_exists($document."/moudel/formsb/$fid.html")) {
			@unlink($document."/moudel/formsb/$fid.html");
		}
		echo "启用";
	} else {
		echo "禁用";
	}

} elseif ($action == 'delmsg') {
	if(count($del)) {
		$delid = implode(",", $del);
		$delid = preg_replace("/([\d]+)/", "'\\1'", $delid);
		$db->query("DELETE FROM {$tablePre}form_data WHERE id IN ($delid)");
	}
	msg('表单内容已删除', 'subok', '?action=list&fid='.$fid);

} elseif ($action == 'saveform') {
	if(!$content['cn_fname'] and !$content['tk_fname'] and !$content['en_fname'] ) {
		msg("表单名称不能为空");
	} else {
		$cn_fname = $content['cn_fname'];
		$tk_fname = $content['tk_fname'];
		$en_fname = $content['en_fname'];
		
		$fmsg = $content['fmsg'];
		$fid = $content['fid'];
		$uid = $content['uid'];
		$ismail = $content['ismail'];
		$addtime = time();
		if($fid) {
			$db->query("UPDATE {$tablePre}form SET cn_fname='$cn_fname',tk_fname='$tk_fname',en_fname='$en_fname', fmsg='$fmsg',  ismail='$ismail', uid='$uid' WHERE fid='$fid'");
			msg('更新完成','subok','?action=formlist');
		} else {
			$db->query("INSERT INTO {$tablePre}form (cn_fname,tk_fname,en_fname,fmsg,addtime,ismail,uid) VALUES ('$cn_fname','$tk_fname','$en_fname', '$fmsg', '$addtime', '$ismail', '$uid')");
			msg('添加完成','subok','?action=formlist');
		}
	}
} elseif ($action == 'saveadmin') {
	$name = trim($content['name']);
	$newpass = trim($content['newpass']);
	$oldpass = trim($content['oldpass']);
	if(MD5(trim($content['pass'])) != $oldpass) {
		msg('原密码错误');
		exit;
	}
	$pass = $newpass ? MD5($newpass) : $oldpass;
	if($name && $pass) {
		$db->query("UPDATE {$tablePre}admin SET name='$name',pass='$pass' WHERE id='1'");
		msg("修改成功","subok","?action=admin");
	} else {
		msg("信息填写不完整");
	}
} elseif ($action == 'makjs') {
	if($fid) {
		$jsStr = @file_get_contents($siteUrl."/formsbindex.php?fid=".$fid."&lang=".$lang);
		$jsStr = str_replace('action="?action=savecontent"', "action=\"".$siteUrl."/formsbindex.php?action=savecontent\"", $jsStr);
	//	$jsStr = str_replace('"', '\"', $jsStr);
		$jsArr = array();
		$jsArr = explode("\r|\n", $jsStr);
		$jsContent = '';
		foreach($jsArr AS $val) {
			if($val) {
				$jsContent .= "$val\n";
			}
		}
		$fp = @fopen($document."/moudel/formsb/$fid.html", 'w');
		if($fp) {
			@fwrite($fp, $jsContent);
			echo '更新完成';
		}
	}
} elseif ($action == 'saveaddoption') {
	if($fid && $type && ($cn_title or $tk_title or $en_title)) {
		$db->query("INSERT INTO {$tablePre}form_type (fid,orderid,type,cn_title,tk_title,en_title,cn_msg,tk_msg,en_msg,cn_options,tk_options,en_options,cn_defaultvalue,tk_defaultvalue,en_defaultvalue,ismust,format) VALUES ('$fid', '$orderid', '$type', '$cn_title','$tk_title','$en_title', '$cn_msg','$tk_msg','$en_msg', '$cn_options', '$tk_options', '$en_options', '$cn_defaultvalue','$tk_defaultvalue','$en_defaultvalue', '$ismust', '$format')");
		msg('添加完成','subok','?action=listoption&fid='.$fid);
	}
} elseif ($action == 'saveeditoption') {

	if($type && ($cn_title or $tk_title or $en_title)) {
		$db->query("UPDATE {$tablePre}form_type SET orderid='$orderid',type='$type',cn_title='$cn_title',tk_title='$tk_title',en_title='$en_title',cn_msg='$cn_msg',tk_msg='$tk_msg',en_msg='$en_msg',cn_options='$cn_options',tk_options='$tk_options',en_options='$en_options',cn_defaultvalue='$cn_defaultvalue',tk_defaultvalue='$tk_defaultvalue',en_defaultvalue='$en_defaultvalue',ismust='$ismust',format='$format' WHERE id='$id'");
		msg('修改成功','subok','?action=listoption&fid='.$fid);
	}
}

$tophtml = <<< EOT
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href="style.css" rel="stylesheet" type="text/css" />
<title>巨腾通用表单系统</title>
</head>
<body>
<div align="center"><h3>巨腾通用表单系统</h3></div>
<table width="100%" class="top"><tr><td><a href="?action=formlist">表单管理</a> ｜ <a href="?action=admin">管理员管理 </a> | <a href="login.php?action=exit">退出管理 </a></td></tr></table>
<SCRIPT LANGUAGE="JavaScript" src="js/jquery.js"></SCRIPT>
<SCRIPT LANGUAGE="JavaScript" src="js/check.js"></SCRIPT>
EOT;

$foothtml = <<< EOT

<div id="wait"></div>
</body>
</html>
EOT;

 if ($action == 'list') {
	echo $tophtml;
	$pageSize = 20;
	$currepage = ($_GET['page'] == '') ? 1 : intval($_GET['page']);
	$start = ($currepage - 1) * $pageSize;
	$num = $db->numRows("SELECT * FROM {$tablePre}form_data WHERE fid='$fid'");
	$list = $db->getAll("SELECT * FROM {$tablePre}form_data WHERE fid='$fid' ORDER BY id DESC LIMIT $start,$pageSize");
	echo showForm('formhead','?action=delmsg&fid='.$fid);
	echo '<table class="listtable" width="100%"><tr><td width="10%">删</td><td width="85%" align="center">内容</td></tr>';
	foreach($list AS $key=>$v) {
		$addtime = date("Y-m-d", $list[$key]['addtime']);
		$c = unserialize($v['content']);
		echo '<tr><td width="5%"><input name="del[]" type="checkbox" value="'.$list[$key]['id'].'"></td><td width="90%"><table width="100%">';
		if(count($c['title'])) {
			foreach($c['title'] AS $k => $title) {
				$content = $c['content'][$k];
				if(is_array($content)) {
					$content = implode(',', $content);
				}
				$content = str_replace("\r\n","<br>",$content);
				echo '<tr><td></td><td width="10%">'.$title.'</td><td width="90%">'.$content.'</td></tr>';
				
			}
		}
		echo '<tr><td></td><td width="10%"><b>提交日期</b></td><td width="90%">'.$addtime.'</td></tr></table>';

	}
	echo '</td></tr><tr><td width="10%"><input type="button" id="checkall1" value="全选"> <input type="button" id="checktog1" value="反选"></td><td width="90%"> <input type="submit" name="delmsg" value="删除所选">';
	echo '</td></tr></table>';
	echo '<div align="center">'.multi($num, $pageSize, $currepage,'admin.php?action=list&fid='.$fid).'</div><br />';
	echo $foothtml;
} elseif ($action == 'formlist') {
	echo $tophtml;
	$formlist = $db->getAll("SELECT * FROM {$tablePre}form ORDER BY fid DESC");
	echo '<table class="listtable" width="100%"><tr><td width="5%">fid</td><td width="10%">表单名称</td><td width="75%" align="center">操作</td><td width="10%">添加时间</td></tr>';
	foreach($formlist AS $form) {
		$fid = $form['fid'];
		$cn_fname = $form['cn_fname'];
		$tk_fname = $form['tk_fname'];
		$en_fname = $form['en_fname'];
		$lang = $form['lang'];
		$display = $form['display'];
		$addtime = date("Y-m-d", $form['addtime']);
		$display = $display ? '禁用' : '启用';
		echo '<tr><td width="5%">'.$fid.'</td><td width="10%"><a target="_blank "href="formsbindex.php?fid='.$fid.'">'.$cn_fname.'</a></td><td width="75%" align="center">';
		echo '<a href="?action=formlist&fid='.$fid.'">修改表单</a> | <a href="?action=list&fid='.$fid.'">查看内容</a> | ';
		echo "<a href=\"?action=listoption&fid=$fid\">选项列表</a> ｜ <a id=\"display_$fid\" href=\"###\" onclick=\"changeform('display',$fid)\">$display</a> | <a href=\"?action=delform&fid=$fid\">删除</a> | <a href=\"###\" onclick=\"changeform('makjs',$fid,'$lang')\">更新JS</a><a class=\"showmsg\" id=\"makjs_$fid\"></a></td>";
		echo '<td width="10%">'.$addtime.'</td></tr>';

	}
	$editFid = intval($_GET['fid']);
	if($editFid) {
		$editForm = $db->getOne("SELECT * FROM {$tablePre}form WHERE fid='$editFid'");
	}
	echo '</table>';
	echo '<br /><h3>添加/修改表单</h3><table class="listtable" width="100%">';
	echo showForm('formhead', '?action=saveform');
	 if($setup['cn'])  echo showForm('text', '表单名称('.$setup["cn_lang"].')', '', $editForm['cn_fname'], '', 'cn_fname');
	 if($setup['tk'])  echo showForm('text', '表单名称('.$setup["tk_lang"].')', '', $editForm['tk_fname'], '', 'tk_fname');
	 if($setup['en'])  echo showForm('text', '表单名称('.$setup["en_lang"].')', '', $editForm['en_fname'], '', 'en_fname');
	echo showForm('textarea', '表单说明', '', $editForm['fmsg'], '', 'fmsg');
if($setup['cn']) $op.="cn";
if($setup['tk']) $op.="\n"."tk";
if($setup['en']) $op.="\n"."en";
	echo showForm('hidden', 'fid', '', $editForm['fid'], '', 'fid');
	echo showForm('hidden', 'uid', '', $editForm['uid']?$editForm['uid']:$_SESSION['userid'], '', uid);
$cp.="0";
$cp.="\n"."1";

	echo showForm('select', '抄送到管理员邮箱', $cp, $editForm['ismail'], '', 'ismail');
	
	
	
	
	
	echo showForm('submit', 'saveform').'</td></tr></table>';
	echo $foothtml;

} elseif ($action == 'editoption') {
	echo $tophtml;
	$optionmsg = $db->getOne("SELECT * FROM {$tablePre}form_type WHERE id='$id'");
	$type = $optionmsg['type'];
	$ismust = $optionmsg['ismust'];
	$format = $optionmsg['format'];
	if($type == 'text') {
		$stext = '单行文本(text)';
		$diplay = 'display:none';
		$sdiplay = '';
	}
	if($type == 'textarea') { 
		$stext = '多行文本(textarea)';
		$diplay = "display:none";
		$sdiplay = '';
	}
	if($type == 'select') {
		$stext = '下拉框(select)';
		$diplay = "";
		$sdiplay = "display:none";
	}
	if($type == 'radio') {
		$stext = '单选框(radio)';
		$diplay = "";
		$sdiplay = "display:none";
	}
	if($type == 'checkbox') {
		$stext = '多选框(checkbox)';
		$diplay = "";
		$sdiplay = "display:none";
	}
	if($type == 'pass') {
		$stext = '密码框(password)';
		$diplay = 'display:none';
		$sdiplay = "";
	}

	if($type == 'hidden') {
		$stext = '隐藏域(hidden)';
		$diplay = 'display:none';
		$sdiplay = "display:none";
	}
	if($type == 'file') {
		$stext = '上传器(file)';
		$diplay = 'display:none';
		$sdiplay = "display:none";
	}


if($format == '') {
		$itext = '任意输入';
	}
	if($format == 'email') {
		$itext = '邮件格式';
	}
	if($format == 'phone') {
		$itext = '电话号码';
	}
	if($format == 'mobile') {
		$itext = '手机号码';
	}
	if($format == 'url') {
		$itext = '网址格式';
	}
	if($format == 'number') {
		$itext = '数字格式';
	}
	if($format == 'post') {
		$itext = '邮政编码';
	}
	if($format == 'mobile') {
		$itext = '手机格式';
	}
	if($format == 'qq') {
		$itext = 'QQ号码';
	}
	if($format == 'english') {
		$itext = '英文字母';
	}
	if($format == 'number') {
		$itext = '数字格式';
	}
	
	
	?>
<form action="?action=saveeditoption" method="post" name="myform">
<input type="hidden" name="id" value="<?=$optionmsg['id']?>">
<input type="hidden" name="fid" value="<?=$optionmsg['fid']?>">
<table cellpadding="0" cellspacing="0" border="0" width="100%" height="10">
	<tr>
		<td></td>
	</tr>
</table><table cellpadding="2" cellspacing="1" class="tableborder">

<?php
if($setup['cn']){
?>
    <tr>
      <td class='tablerow'><strong>选项名称[<?php echo $setup["cn_lang"]; ?>]</strong></td>
      <td class='tablerow'>
          <input type="text" name="cn_title" value="<?=$optionmsg['cn_title']?>">
	  </td>
    </tr>
    <tr>
      <td class='tablerow'><strong>错误提示[<?php echo $setup["cn_lang"]; ?>]</strong></td>
      <td class='tablerow'>
          <input type="text" name="cn_msg" size="50" value="<?=$optionmsg['cn_msg']?>">
	  </td>
    </tr>
<?php
}
?>
	
<?php
if($setup['tk']){
?>
    <tr>
      <td class='tablerow'><strong>选项名称[<?php echo $setup["tk_lang"]; ?>]</strong></td>
      <td class='tablerow'>
          <input type="text" name="tk_title" value="<?=$optionmsg['tk_title']?>">
	  </td>
    </tr>
    <tr>
      <td class='tablerow'><strong>错误提示[<?php echo $setup["tk_lang"]; ?>]</strong></td>
      <td class='tablerow'>
          <input type="text" name="tk_msg" size="50" value="<?=$optionmsg['tk_msg']?>">
	  </td>
    </tr>
<?php
}
?>

<?php
if($setup['en']){
?>
    <tr>
      <td class='tablerow'><strong>选项名称[<?php echo $setup["en_lang"]; ?>]</strong></td>
      <td class='tablerow'>
          <input type="text" name="en_title" value="<?=$optionmsg['en_title']?>">
	  </td>
    </tr>
    <tr>
      <td class='tablerow'><strong>错误提示[<?php echo $setup["en_lang"]; ?>]</strong></td>
      <td class='tablerow'>
          <input type="text" name="en_msg" size="50" value="<?=$optionmsg['en_msg']?>">
	  </td>
    </tr>
<?php
}
?> 


    <tr> 
      <td class="tablerow"><strong>选项类型</strong></td>
      <td class="tablerow">
<select name="type" id="type">
<option value='<?=$type?>' selected><?=$stext?></option>
<option value='text'>单行文本(text)</option>
<option value='textarea'>多行文本(textarea)</option>
<option value='select'>下拉框(select)</option>
<option value='radio'>单选框(radio)</option>
<option value='checkbox'>多选框(checkbox)</option>
<option value='password'>密码框(password)</option>
<option value='hidden'>隐藏域(hidden)</option>
<option value='file'>上传器(file)</option>
</select>
	 </td>
    </tr>
<?php
if($setup['cn']){
?>
    <tr class="default">
      <td class='tablerow'><strong>默认值[<?php echo $setup["cn_lang"]; ?>]</strong></td>
      <td class='tablerow'>
          <textarea name='cn_defaultvalue' rows='1' cols='50' onkeypress="javascript:checktextarealength('cn_defaultvalue',30);"><?=$optionmsg['cn_defaultvalue']?></textarea>
	  </td>
    </tr>
    <tr class='trOptions' style='<?=$diplay?>'>
      <td  class='tablerow'><strong>表单选项[<?php echo $setup["cn_lang"]; ?>]：</strong><br>每行一个</td>
      <td class='tablerow'><textarea name='cn_options' cols='40' rows='5' id='cn_options'><?=$optionmsg['cn_options']?></textarea></td>
    </tr>
<?php
}
?>

<?php
if($setup['tk']){
?>
    <tr class="default">
      <td class='tablerow'><strong>默认值[<?php echo $setup["tk_lang"]; ?>]</strong></td>
      <td class='tablerow'>
          <textarea name='tk_defaultvalue' rows='1' cols='50' onkeypress="javascript:checktextarealength('tk_defaultvalue',30);"><?=$optionmsg['tk_defaultvalue']?></textarea>
	  </td>
    </tr>
    <tr class='trOptions' style='<?=$diplay?>'>
      <td  class='tablerow'><strong>表单选项[<?php echo $setup["tk_lang"]; ?>]：</strong><br>每行一个</td>
      <td class='tablerow'><textarea name='tk_options' cols='40' rows='5' id='tk_options'><?=$optionmsg['tk_options']?></textarea></td>
    </tr>
<?php
}
?>

<?php
if($setup['en']){
?>
    <tr class="default">
      <td class='tablerow'><strong>默认值[<?php echo $setup["en_lang"]; ?>]</strong></td>
      <td class='tablerow'>
          <textarea name='en_defaultvalue' rows='1' cols='50' onkeypress="javascript:checktextarealength('en_defaultvalue',30);"><?=$optionmsg['en_defaultvalue']?></textarea>
	  </td>
    </tr>
    <tr class='trOptions' style='<?=$diplay?>'>
      <td  class='tablerow'><strong>表单选项[<?php echo $setup["en_lang"]; ?>]：</strong><br>每行一个</td>
      <td class='tablerow'><textarea name='en_options' cols='40' rows='5' id='en_options'><?=$optionmsg['en_options']?></textarea></td>
    </tr>
<?php
}
?>
       <tr>
      <td class='tablerow'><strong>排列顺序</strong></td>
      <td class='tablerow'>
          <input type="text" name="orderid" value="<?=$optionmsg['orderid']?>">
	  </td>
    </tr>
        <tr id='ismustselect'> 
      <td class="tablerow"><strong>内容限制</strong></td>
      <td class="tablerow">
<select name="ismust">
<option value='' <?php if($ismust=='') echo 'selected'?>>不做限制</option>
<option value='must' <?php if($ismust=='must') echo 'selected'?>>不能为空</option>
</select>
	 </td>
    </tr>

        <tr id='formatselect' style='<?=$sdiplay?>'> 
      <td class="tablerow"><strong>格式限制</strong></td>
      <td class="tablerow">
<select name="format">
<option value='<?=$format?>' selected><?=$itext?></option>
<option value="">任意输入</option>
<option value='email'>邮件格式</option>
<option value='mobile'>手机号码</option>
<option value='phone'>电话号码</option>
<option value='url'>网址格式</option>
<option value='post'>邮政编码</option>
<option value='qq'>QQ号码</option>
<option value='number'>数字格式</option>
<option value='english'>英文字母</option>
</select>



	 </td>
    </tr>	
	
	
	
    <tr> 
      <td class="tablerow"></td>
      <td class="tablerow"> <input type="submit" name="submit" value=" 确定 "> 
        &nbsp; <input type="reset" name="reset" value=" 清除 "> </td>
    </tr>
  </form>
</table>
	<?php

	echo $foothtml;
} elseif ($action == 'listoption') {
	echo $tophtml;
	$optionlist = $db->getAll("SELECT * FROM {$tablePre}form_type WHERE fid='$fid' ORDER BY orderid ASC");
	echo '<table class="listtable" width="100%"><tr><td width="10%">选项名称</td><td width="80%" align="center">操作</td></tr>';
	foreach($optionlist AS $option) {
		$id = $option['id'];
		$fid = $option['fid'];
		$cn_title = $option['cn_title'];
		echo '<tr><td width="10%">'.$cn_title.'</td><td width="80%" align="center">';
		echo '<a href="?action=editoption&id='.$id.'">修改选项</a> ｜ <a href="?action=deloption&fid='.$fid.'&id='.$id.'">删除</a></td></tr>';

	}
	echo '</table>';
	?>
<br />
<h3>添加选项</h3>
<form action="?action=saveaddoption" method="post" name="myform">
<input type="hidden" name="fid" value="<?=$fid?>">
<table cellpadding="0" cellspacing="0" border="0" width="100%" height="10">
	<tr>
		<td></td>
	</tr>
</table><table cellpadding="2" cellspacing="1" class="tableborder">

<?php
if($setup['cn']){
?>
    <tr>
      <td class='tablerow'><strong>选项名称[<?php echo $setup["cn_lang"]; ?>]</strong></td>
      <td class='tablerow'>
          <input type="text" name="cn_title" value="<?=$optionmsg['cn_title']?>">
	  </td>
    </tr>
    <tr>
      <td class='tablerow'><strong>错误提示[<?php echo $setup["cn_lang"]; ?>]</strong></td>
      <td class='tablerow'>
          <input type="text" name="cn_msg" size="50" value="<?=$optionmsg['cn_msg']?>">
	  </td>
    </tr>
<?php
}
?>
	
<?php
if($setup['tk']){
?>
    <tr>
      <td class='tablerow'><strong>选项名称[<?php echo $setup["tk_lang"]; ?>]</strong></td>
      <td class='tablerow'>
          <input type="text" name="tk_title" value="<?=$optionmsg['tk_title']?>">
	  </td>
    </tr>
    <tr>
      <td class='tablerow'><strong>错误提示[<?php echo $setup["tk_lang"]; ?>]</strong></td>
      <td class='tablerow'>
          <input type="text" name="tk_msg" size="50" value="<?=$optionmsg['tk_msg']?>">
	  </td>
    </tr>
<?php
}
?>

<?php
if($setup['en']){
?>
    <tr>
      <td class='tablerow'><strong>选项名称[<?php echo $setup["en_lang"]; ?>]</strong></td>
      <td class='tablerow'>
          <input type="text" name="en_title" value="<?=$optionmsg['en_title']?>">
	  </td>
    </tr>
    <tr>
      <td class='tablerow'><strong>错误提示[<?php echo $setup["en_lang"]; ?>]</strong></td>
      <td class='tablerow'>
          <input type="text" name="en_msg" size="50" value="<?=$optionmsg['en_msg']?>">
	  </td>
    </tr>
<?php
}
?> 
    <tr> 
      <td class="tablerow"><strong>选项类型</strong></td>
      <td class="tablerow">
<select name="type" id="type">
<option value='text' selected>单行文本(text)</option>
<option value='textarea'>多行文本(textarea)</option>
<option value='select'>下拉框(select)</option>
<option value='radio'>单选框(radio)</option>
<option value='checkbox'>多选框(checkbox)</option>
<option value='password'>密码框(password)</option>
<option value='hidden'>隐藏域(hidden)</option>
<option value='file'>上传器(file)</option>
</select>
	 </td>
    </tr>
<?php
if($setup['cn']){
?>
    <tr class="default">
      <td class='tablerow'><strong>默认值[<?php echo $setup["cn_lang"]; ?>]</strong></td>
      <td class='tablerow'>
          <textarea name='cn_defaultvalue' rows='1' cols='50' onkeypress="javascript:checktextarealength('cn_defaultvalue',30);"><?=$optionmsg['cn_defaultvalue']?></textarea>
	  </td>
    </tr>
    <tr class='trOptions' style="display:none;">
      <td  class='tablerow'><strong>表单选项[<?php echo $setup["cn_lang"]; ?>]：</strong><br>每行一个</td>
      <td class='tablerow'><textarea name='cn_options' cols='40' rows='5' id='cn_options'><?=$optionmsg['cn_options']?></textarea></td>
    </tr>
<?php
}
?>

<?php
if($setup['tk']){
?>
    <tr class="default">
      <td class='tablerow'><strong>默认值[<?php echo $setup["tk_lang"]; ?>]</strong></td>
      <td class='tablerow'>
          <textarea name='tk_defaultvalue' rows='1' cols='50' onkeypress="javascript:checktextarealength('tk_defaultvalue',30);"><?=$optionmsg['tk_defaultvalue']?></textarea>
	  </td>
    </tr>
    <tr class='trOptions' style="display:none;">
      <td  class='tablerow'><strong>表单选项[<?php echo $setup["tk_lang"]; ?>]：</strong><br>每行一个</td>
      <td class='tablerow'><textarea name='tk_options' cols='40' rows='5' id='tk_options'><?=$optionmsg['tk_options']?></textarea></td>
    </tr>
<?php
}
?>

<?php
if($setup['en']){
?>
    <tr class="default">
      <td class='tablerow'><strong>默认值[<?php echo $setup["en_lang"]; ?>]</strong></td>
      <td class='tablerow'>
          <textarea name='en_defaultvalue' rows='1' cols='50' onkeypress="javascript:checktextarealength('en_defaultvalue',30);"><?=$optionmsg['en_defaultvalue']?></textarea>
	  </td>
    </tr>
    <tr class='trOptions' style="display:none;">
      <td  class='tablerow'><strong>表单选项[<?php echo $setup["en_lang"]; ?>]：</strong><br>每行一个</td>
      <td class='tablerow'><textarea name='en_options' cols='40' rows='5' id='en_options'><?=$optionmsg['en_options']?></textarea></td>
    </tr>
<?php
}
?>
       <tr>
      <td class='tablerow'><strong>排列顺序</strong></td>
      <td class='tablerow'>
          <input type="text" name="orderid" value="255">
	  </td>
    </tr>
      
	  <tr id='ismustselect'> 
      <td class="tablerow"><strong>内容限制</strong></td>
      <td class="tablerow">
<select name="ismust">
<option value='' <?php if($ismust=='') echo 'selected'?>>不做限制</option>
<option value='must' <?php if($ismust=='must') echo 'selected'?>>不能为空</option>
</select>
	 </td>
    </tr>

        <tr id='formatselect' style='<?=$sdiplay?>'> 
      <td class="tablerow"><strong>格式限制</strong></td>
      <td class="tablerow">
<select name="format">
<option value="">任意输入</option>
<option value='email'>邮件格式</option>
<option value='mobile'>手机号码</option>
<option value='phone'>电话号码</option>
<option value='url'>网址格式</option>
<option value='post'>邮政编码</option>
<option value='qq'>QQ号码</option>
<option value='number'>数字格式</option>
<option value='english'>英文字母</option>
</select>



	 </td>
    </tr>	
	
	
    <tr> 
      <td class="tablerow"></td>
      <td class="tablerow"> <input type="submit" name="submit" value=" 确定 "> 
        &nbsp; <input type="reset" name="reset" value=" 清除 "> </td>
    </tr>
  </form>
</table>

	<?php
	echo $foothtml;

} elseif ($action == 'admin') {
	echo $tophtml;
	$admin = $db->getOne("SELECT * FROM {$tablePre}admin WHERE id='1'");
	echo '<br /><h3>管理员</h3><table class="listtable" width="100%">';
	echo showForm('formhead', '?action=saveadmin');
	echo showForm('text', '帐号', '', $admin['name'], '', 'name');
	echo showForm('password', '原密码', '', '', '', 'pass');
	echo showForm('hidden', 'oldpass', $admin['pass']);
	echo showForm('password', '新密码', '', '', '', 'newpass');
	echo showForm('submit', 'saveadmin', '提交').'</td></tr></table>';
	echo $foothtml;

}

?>
