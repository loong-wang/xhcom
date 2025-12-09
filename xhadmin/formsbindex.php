<?php
/*
	More & Original PHP Framwork
	Copyright (c) 2007 - 2008 IsMole Inc.
*/
//note 加载MooPHP框架

session_start();
header("Content-Type: text/html; charset=UTF-8");
require dirname(__FILE__) . '/MooPHP/MooPHP.php';
//note:加载配置文件
require dirname(__FILE__) . '/MooPHP/MooConfig.php';

if($action == 'savecontent') {


	if($secCode) {
		if (version_compare( phpversion(), "5.0.0", ">=")) {
			include(dirname(__FILE__)."/../include/auth/AuthCode.class.php5"); // 调用验证码类
		} else {
            include(dirname(__FILE__)."/../include/auth/AuthCode.class.php"); // 调用验证码类
		}

		$auth_code_obj = new AuthCode();
		$validate      = $_POST['validate'];
		if ($auth_code_obj->validate($validate, false)) {
		
		}else{
			msg($lang_system['error_auth_code']);
			exit;
		}

//		$inputCode = $_POST['seccode'];
//		session_start();
//		$num = MD5(strtoupper($inputCode));
//		$sess = $_SESSION['code'];
//		if($num != $sess) {
//			msg("验证码错误");
//			exit;
//		}
//		
	} 
	$titleList = $db->getAll("SELECT cn_title,ismust FROM {$tablePre}form_type WHERE fid='$fid' ORDER BY orderid ASC,id asc");
	//echo "SELECT cn_title,ismust FROM {$tablePre}form_type WHERE fid='$fid' ORDER BY orderid ASC,id asc";

	foreach($titleList AS $k=>$t) {
		if($titleList[$k]['ismust']) {
		//	checkMust($content[$k], $titleList[$k]['ismust']);
		}
		$title[] = $t['cn_title'];
	}
	
	$content = MooHtmlspecialchars($content);
	$array = array('content' => $content,'title' => $title);



$ismail = $db->getOne("SELECT ismail,cn_fname,tk_fname,en_fname FROM {$tablePre}form WHERE fid='$fid'");

if($ismail["ismail"] and $setup['email']){
foreach($array['title'] AS $k=>$t){
$e=$e.$t.":".$array['content'][$k]."<Br>";
}

require_once(dirname(__FILE__).'/../include/mail.php');
$title=$ismail["fname"]." - " .$root;
systemmail($setup['email'],$title,$e);
}

	$intoArr = addslashes(serialize($array));
	$time = time();	
	$fotitle=$_POST['fotitle'];
    $uid=$_POST['uid'];
    $pid=$_POST['pid'];
    $mid=$_POST['mid'];
	$db->query("INSERT INTO {$tablePre}form_data (fid,content,addtime,fotitle,uid,pid,mid) VALUES ('$fid', '$intoArr', '$time', '$fotitle', '$uid', '$pid', '$mid')");
	if($_POST['url']){
	msg($lang_system['success_message'],'subok',$_POST['url']);
	}else{
	msg($lang_system['success_message']);
	}
	
} elseif ($action == 'checkcode') {
	$inputCode = $_POST['seccode'];
	session_start();
	$num = MD5(strtoupper($inputCode));
	$sess = $_SESSION['code'];
	if($num == $sess) {
		echo '<img src="'.$siteUrl.'/images/check_right.gif">';
	} else {
		echo '<img src="'.$siteUrl.'/images/check_error.gif">';
	}
} elseif ($action == 'checkinput') {
	$val= $_POST['val'];
	$fid= $_POST['fid'];
	$ikey= $_POST['ikey'];
	$t = $db->getAll("SELECT title,ismust FROM {$tablePre}form_type WHERE fid='$fid' ORDER BY orderid ASC");
	$ismust = $t[$ikey]['ismust'];
	if($ismust) {
		if(checkInput($val, $ismust)) {
			echo '<img src="'.$siteUrl.'/images/check_right.gif">';
		} else {
			echo '<img src="'.$siteUrl.'/images/check_error.gif">';
		}
	}
} else {
	$f = $db->getOne("SELECT * FROM {$tablePre}form WHERE fid='$fid' AND display='1'");
	if(!$f){ 
		exit;
	}
	$fmsg = str_replace("\r\n", "<br />" ,$f['fmsg']);
	?>

	<?php
   
	$formList = $db->getAll("SELECT * FROM {$tablePre}form_type WHERE fid='$fid' ORDER BY orderid ASC,id asc");
	


if($setup['cn']){
$option .='<!--{if $language=="cn"}-->';
    $option .='<h3>'.$f['cn_fname'].'</h3><hr>';
	$option .= showForm('formhead', '<!--{$root}-->/include/submit_form.php?action=savecontent&lang=cn');
	$option .= '<input type="hidden" name="fid" value="'.$fid.'" /><input name="url" type="hidden" value="<!--{$form_url}-->"><input name="fotitle" type="hidden" value="<!--{$view.title|default:$minfo.title}-->">
	<!--{if $showuid}--><input name="uid" type="hidden" value="<!--{$c_userid|default:0}-->"><!--{/if}-->
	<input name="mid" type="hidden" value="<!--{$minfo.id}-->">
	<input name="pid" type="hidden" value="<!--{$view.id}-->">';
	foreach($formList AS $k=>$form) {
		$k = (!$k) ? 0 : $k++;
		$title=$form['cn_title'];
		$options=$form['cn_options'];
		$defaultvalue=$form['cn_defaultvalue'];
		$msg=$form['cn_msg'];
		$option .= showForm($form['type'], $title, $options, $defaultvalue, "<label class='msg'>".$msg."</label>" ,$k, $form['ismust'], $fid,$form['format']);
	}
	
	if($secCode) {
$option.='<div class="clearfix form-group col-md-6"><label for="firstname" class="col-md-4 control-label"><span class="text-danger">*</span><!--{$lang_system.form_auth}--></label><div class="col-md-4"><input class="form-control" dataType="Require" msg="<!--{$lang_system.error_auth_code}-->" size="8" name="validate" type="text" onblur="checkcode(this.value)"></div><div class="col-md-4"><img src="<!--{$root}-->/include/auth/getimg.php" border="0" onClick="regetImage(this);" /></div></div>';





	
     //   $option .= '<h2>'.$lang_system['form_auth'].'<font color="red"> <b>*</b> </font></h2><p><input dataType="Require" msg="'.$lang_system['error_auth_code'].'"  size="8" name="validate" type="text" onblur="checkcode(this.value)"><img src="<!--{$root}-->/include/auth/getimg.php" border="0" onClick="regetImage(this);" /></p>';
			
	}
//	$option .= '<input type="hidden" name="siteurl" id="siteurl" value="'.$siteUrl.'">';
	$option .= showForm('submit', 'submitcontent',$lang_system['form_submit']);
	$option .= '</form>';
	$option .= '</div>';
$option .='<!--{/if}-->';
}



if($setup['tk']){
$option .='<!--{if $language=="tk"}-->';
    $option .='<h3>'.$f['tk_fname'].'</h3><hr>';
	$option .= showForm('formhead', '<!--{$root}-->/include/submit_form.php?action=savecontent&lang=tk');
	$option .= '<input type="hidden" name="fid" value="'.$fid.'" /><input name="url" type="hidden" value="<!--{$form_url}-->"><input name="fotitle" type="hidden" value="<!--{$view.title|default:$minfo.title}-->">
	<!--{if $showuid}--><input name="uid" type="hidden" value="<!--{$c_userid|default:0}-->"><!--{/if}-->
	<input name="mid" type="hidden" value="<!--{$minfo.id}-->">
	<input name="pid" type="hidden" value="<!--{$view.id}-->">';
	foreach($formList AS $k=>$form) {
		$k = (!$k) ? 0 : $k++;
		$title=$form['tk_title'];
		$options=$form['tk_options'];
		$defaultvalue=$form['tk_defaultvalue'];
		$msg=$form['tk_msg'];
		$option .= showForm($form['type'], $title, $options, $defaultvalue, "<label class='msg'>".$msg."</label>" ,$k, $form['ismust'], $fid,$form['format']);
	}
	
	if($secCode) {
$option.='<div class="clearfix form-group col-md-6"><label for="firstname" class="col-md-4 control-label"><span class="text-danger">*</span><!--{$lang_system.form_auth}--></label><div class="col-md-4"><input class="form-control" dataType="Require" msg="<!--{$lang_system.error_auth_code}-->" size="8" name="validate" type="text" onblur="checkcode(this.value)"></div><div class="col-md-4"><img src="<!--{$root}-->/include/auth/getimg.php" border="0" onClick="regetImage(this);" /></div></div>';





	
     //   $option .= '<h2>'.$lang_system['form_auth'].'<font color="red"> <b>*</b> </font></h2><p><input dataType="Require" msg="'.$lang_system['error_auth_code'].'"  size="8" name="validate" type="text" onblur="checkcode(this.value)"><img src="<!--{$root}-->/include/auth/getimg.php" border="0" onClick="regetImage(this);" /></p>';
			
	}
//	$option .= '<input type="hidden" name="siteurl" id="siteurl" value="'.$siteUrl.'">';
	$option .= showForm('submit', 'submitcontent',$lang_system['form_submit']);
	$option .= '</form>';
	$option .= '</div>';
$option .='<!--{/if}-->';
}



if($setup['en']){
$option .='<!--{if $language=="en"}-->';
    $option .='<h3>'.$f['en_fname'].'</h3><hr>';
	$option .= showForm('formhead', '<!--{$root}-->/include/submit_form.php?action=savecontent&lang=en');
	$option .= '<input type="hidden" name="fid" value="'.$fid.'" /><input name="url" type="hidden" value="<!--{$form_url}-->"><input name="fotitle" type="hidden" value="<!--{$view.title|default:$minfo.title}-->">
	<!--{if $showuid}--><input name="uid" type="hidden" value="<!--{$c_userid|default:0}-->"><!--{/if}-->
	<input name="mid" type="hidden" value="<!--{$minfo.id}-->">
	<input name="pid" type="hidden" value="<!--{$view.id}-->">';
	foreach($formList AS $k=>$form) {
		$k = (!$k) ? 0 : $k++;
		$title=$form['en_title'];
		$options=$form['en_options'];
		$defaultvalue=$form['en_defaultvalue'];
		$msg=$form['en_msg'];
		$option .= showForm($form['type'], $title, $options, $defaultvalue, "<label class='msg'>".$msg."</label>" ,$k, $form['ismust'], $fid,$form['format']);
	}
	
	if($secCode) {
$option.='<div class="clearfix form-group col-md-6"><label for="firstname" class="col-md-4 control-label"><span class="text-danger">*</span><!--{$lang_system.form_auth}--></label><div class="col-md-4"><input class="form-control" dataType="Require" msg="<!--{$lang_system.error_auth_code}-->" size="8" name="validate" type="text" onblur="checkcode(this.value)"></div><div class="col-md-4"><img src="<!--{$root}-->/include/auth/getimg.php" border="0" onClick="regetImage(this);" /></div></div>';





	
     //   $option .= '<h2>'.$lang_system['form_auth'].'<font color="red"> <b>*</b> </font></h2><p><input dataType="Require" msg="'.$lang_system['error_auth_code'].'"  size="8" name="validate" type="text" onblur="checkcode(this.value)"><img src="<!--{$root}-->/include/auth/getimg.php" border="0" onClick="regetImage(this);" /></p>';
			
	}
//	$option .= '<input type="hidden" name="siteurl" id="siteurl" value="'.$siteUrl.'">';
	$option .= showForm('submit', 'submitcontent','<!--{$lang_system.form_submit}-->');
	$option .= '</form>';
	$option .= '</div>';
$option .='<!--{/if}-->';
}
	echo $option;


	?>

<?php
}

?>