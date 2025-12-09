
<?php
/*
	More & Original PHP Framwork
	Copyright (c) 2007 - 2008 IsMole Inc.
	常用函数
	$Id: Global.function.php 102 2008-04-14 05:32:47Z aming $
*/

function checkSecCode($inputCode) {
	session_start();
	$num = MD5(strtoupper($inputCode));
	$sess = $_SESSION['code'];
	if($num != $sess) {
		msg('验证码错误');
		exit;
	}
}

function checkInput($str, $strType) {
	$type = array(
	'must' => '/[^\s]+/',
	'email' => '/^\w+([-+.]\w+)*@\w+([-.]\w+)*\.\w+([-.]\w+)*$/',
	'mobile' => '/^(\d{11,12})$/',
	'phone' => '/^(\d{3,4})(-)?(\d{7,8})$/',
	'url' => '/^http:\/\/[A-Za-z0-9]+\.[A-Za-z0-9]+[\/=\?%\-&_~`@[\]\':+!]*([^<>\"\"])*$/',
	'number' => '/^\d+$/',
	'post' => '/^[1-9]\d{5}$/',
	'qq' => '/^[1-9]\d{4,10}$/',
	'english' => '/^[A-Za-z]+$/');

	if(array_key_exists($strType, $type)) {
		return preg_match($type[$strType], $str);
	}
	
}


/**
*分页函数
*
*
*/
function multi($num, $perpage, $curpage, $mpurl, $maxpages = 0, $page = 10, $autogoto = TRUE, $simple = FALSE) {
	$multipage = '';
	$mpurl .= strpos($mpurl, '?') ? '&amp;' : '?';
	$realpages = 1;
	if($num > $perpage) {
		$offset = 2;

		$realpages = @ceil($num / $perpage);
		$pages = $maxpages && $maxpages < $realpages ? $maxpages : $realpages;

		if($page > $pages) {
			$from = 1;
			$to = $pages;
		} else {
			$from = $curpage - $offset;
			$to = $from + $page - 1;
			if($from < 1) {
				$to = $curpage + 1 - $from;
				$from = 1;
				if($to - $from < $page) {
					$to = $page;
				}
			} elseif($to > $pages) {
				$from = $pages - $page + 1;
				$to = $pages;
			}
		}

		$multipage = ($curpage - $offset > 1 && $pages > $page ? '<a href="'.$mpurl.'page=1" class="first"'.$ajaxtarget.'>1 ...</a>' : '').
			($curpage > 1 && !$simple ? '<a href="'.$mpurl.'page='.($curpage - 1).'" class="prev"'.$ajaxtarget.'>&lsaquo;&lsaquo;</a>' : '');
		for($i = $from; $i <= $to; $i++) {
			$multipage .= $i == $curpage ? '<strong>'.$i.'</strong>' :
				'<a href="'.$mpurl.'page='.$i.($ajaxtarget && $i == $pages && $autogoto ? '#' : '').'"'.$ajaxtarget.'>'.$i.'</a>';
		}

		$multipage .= ($curpage < $pages && !$simple ? '<a href="'.$mpurl.'page='.($curpage + 1).'" class="next"'.$ajaxtarget.'>&rsaquo;&rsaquo;</a>' : '').
			($to < $pages ? '<a href="'.$mpurl.'page='.$pages.'" class="last"'.$ajaxtarget.'>... '.$realpages.'</a>' : '').
			(!$simple && $pages > $page && !$ajaxtarget ? '<kbd><input type="text" name="custompage" size="3" onkeydown="if(event.keyCode==13) {window.location=\''.$mpurl.'page=\'+this.value; return false;}" /></kbd>' : '');

		$multipage = $multipage ? '<div class="pages">'.(!$simple ? '<em>&nbsp;'.$num.'&nbsp;</em>' : '').$multipage.'</div>' : '';
	}
	$maxpage = $realpages;
	return $multipage;
}

function dhtmlspecialchars($string) {
	if(is_array($string)) {
		foreach($string as $key => $val) {
			$string[$key] = dhtmlspecialchars($val);
		}
	} else {
		$string = preg_replace('/&amp;((#(\d{3,5}|x[a-fA-F0-9]{4})|[a-zA-Z][a-z0-9]{2,5});)/', '&\\1',
		str_replace(array('&', '"', '<', '>'), array('&amp;', '&quot;', '&lt;', '&gt;'), $string));
	}
	return $string;
}

function checkMust($str, $strType) {
global $lang_system;
	 if(!checkInput($str, $strType)) {
			msg($lang_system['error_auth_incorrect']);
			exit;
	 }
}







function showForm($type = '', $title = '', $options = '' ,$default = '', $msg = '' ,$name = '' ,$must = '', $fid = '' ,$format='') {
global $lang_system;
$mt=$must;

$mg=strip_tags($msg);

if(empty($mg)){
$msg='<!--{$lang_system.form_pls_enter_or_select}-->'.$title;
}else{
$msg=strip_tags($msg);
}


if($type=='select' or $type=='radio' or $type=='checkbox'){
if($must){
$addva='dataType="Require" msg="'.$msg.'"';
}
}else{
if(empty($must)){
$addva=' require="false" ';
}

if(!empty($format)){
if($format=='email') $tp='Email';
if($format=='mobile') $tp='Mobile';
if($format=='phone') $tp='Phone';
if($format=='url') $tp='Url';
if($format=='post') $tp='Zip';
if($format=='qq') $tp='QQ';
if($format=='number') $tp='Number';
if($format=='english') $tp='English';
$addva=$addva.' dataType="'.$tp.'" msg="'.$msg.'" ';
}

if($must=='must' and empty($format)){
$addva='dataType="Require" msg="'.$msg.'"';
}
}



	$must = $must ? '<span class="text-danger">*</span>' : '';
	if($fid) {
		$onblur = 'onblur="checkinput(this.value,'.$fid.','.$name.')"';
		$ahtml = '<a id="s_'.$name.'"></a>';
	}
	
	
	switch ($type) {
		case 'text':
			//文本框
			
$option .='<div class="form-group col-md-6"><label class="col-md-4 control-label">'.$must.$title.'</label><div class="col-md-8"><input '.$addva.' type="text" class="form-control" id="'.$name.'" value="'.$default.'" name="content['.$name.']" ></div></div>';

	
	
			break;

		case 'hidden':
			//隐藏表单
			$option .= '<input type="hidden" name="content['.$name.']" value="'.$default.'" />';
			break;

		case 'file':
			//上传表单
			
$option .='<div class="form-group col-md-6"><label class="col-md-4 control-label">'.$must.$title.'</label><div class="col-md-8"><input '.$addva.' type="file" class="form-control" id="'.$name.'" name="content['.$name.']" ></div></div>';


			break;

		case 'select':
			//下拉菜单
			
$option .='<div class="form-group col-md-6"><label class="col-md-4 control-label">'.$must.$title.'</label><div class="col-md-8">';
$option .='<select class="form-control"  '.$addva.' name="content['.$name.']"><option value=""><!--{$lang_system.form_pls_select}--></option>';
$arr = explode("\n", $options);
			foreach($arr AS $k=>$val) {
				$option .= '<option';
				if($default==$val) $option .= ' selected="selected" ';
				$option.=' value="'.$val.'">'.$val.'</option>';
			}
$option .='</select></div></div>';


			
			
			
			break;

		case 'checkbox':
			//复选框
			
if($mt) $tolast='dataType="Group" msg="'.strip_tags($msg).'"'; 




$option .='<div class="form-group col-md-6"><label class="col-md-4 control-label">'.$must.$title.'</label><div class="col-md-8">';
			$arr = explode("\n", $options);
			foreach($arr AS $k=>$v) {
			if(sizeof($arr)==$k+1){$t=$tolast;}
			$option .= '<input  '.$t.' name="content['.$name.'][]" value="'.$v.'" type="checkbox" id="spid'.$name.$k.'" /><label for="spid'.$name.$k.'">'.$v.'</label>&nbsp;';
			}

$option .='</div></div>';


			break;

		case 'radio':
			//单选按钮

if($mt) $tolast='dataType="Group" msg="'.strip_tags($msg).'"'; 



$option .='<div class="form-group col-md-6">';
$option .='<label class="col-md-4 control-label">'.$must.$title.'</label><div class="col-md-8">';


$arr = explode("\n", $options);
foreach($arr AS $k=>$v) {
if(sizeof($arr)==$k+1){$t=$tolast;}
$option .= '<label class="radio-inline"><input '.$t.' type="radio"  value="'.$v.'" name="content['.$name.']"  id="spid'.$name.$k.'">'.$v.'</label>';
}



$option .='</div></div>';



			break;

		case 'textarea':
			//文本区域
			
$option .= '<div class="form-group col-md-12"><label class="col-md-2 control-label">'.$must.$title.'</label><div class="col-md-10"><textarea  class="form-control" '.$addva.'  name="content['.$name.']"  >'.$default.'</textarea></div></div>';
	

			break;
		case 'password':
			//密码表单
			$option .= '<h2>'.$title.$must.'</h2><p><input  '.$addva.' name="content['.$name.']" type="password" ></p>';
			break;
		
		case 'submit' :
			$val = (!$options) ? '提交' : $options;
			
$option .='<div class="form-group col-md-12 text-center"><button type="submit" class="btn btn-primary">'.$val.'</button></div>';

			break;

		case 'formhead' :
			$name = 'myform';

			$option .= '<div class="row"><form class="form-horizontal" role="form" name="'.$name.'" onSubmit="return Validator.Validate(this,2)"  method="post" enctype="multipart/form-data" action="'.$title.'">';
		break;

	}
	return $option;
	
}


function random($length){
    $captchaSource = "0123456789abcdefghijklmnopqrstuvwxyz";

    $captchaResult = "2015"; // 随机数返回值
    $captchaSentry = ""; // 随机数中间变量
    for($i=0;$i<$length;$i++){
        $n = rand(0, 35); #strlen($captchaSource));
        if($n >= 36){
            $n = 36 + ceil(($n-36)/3) * 3;
            $captchaResult .= substr($captchaSource, $n, 3);
        }else{
            $captchaResult .= substr($captchaSource, $n, 1);
        }
    }
    return $captchaResult;
}

$magic_quotes_gpc = get_magic_quotes_gpc();
$allowedExts = array("gif", "jpeg", "jpg", "png", "doc", "docx", "pdf", "xlsx","xls","bmp","csv","csvx","rar","zip","7z");
foreach($_FILES['content']['tmp_name'] as $key => $val){




$extension = end(explode(".", $_FILES['content']['name'][$key]));


if($_FILES['content']['size'][$key]>20971520) die($lang_system['file_too_large']);
if(!in_array(strtolower($extension), $allowedExts)) die($lang_system['file_extension_error']);


$_POST['content'][$key]='';
 if(empty($_FILES['content']['error'][$key])){
$filename = end(explode(".", $_FILES['content']['name'][$key]));
   $filename=random(12).".".$filename[1];
   move_uploaded_file($_FILES["content"]["tmp_name"][$key],$_SERVER['DOCUMENT_ROOT']."/upload/system/form/".$filename);
    $_POST['content'][$key]=$root."/upload/system/form/".$filename;
 }

}


@extract(daddslashes($_POST));
@extract(daddslashes($_GET));
if(!$magic_quotes_gpc) {
	$_FILES = daddslashes($_FILES);
}

function daddslashes($string, $force = 0)
{
	if(!$GLOBALS["magic_quotes_gpc"] || $force)
	{
		if(is_array($string))
		{
			foreach($string as $key => $val)
			{
				$string[$key] = daddslashes($val, $force);
			}
		}
		else
		{
			$string = addslashes($string);
		}
	}
	return $string;
}

function msg($msg,$back = '',$url = '') {
	if(empty($msg)) $msg = "出错";
	if(empty($back)) {
		echo "<script type='text/javascript'> alert('$msg');history.go(-1);</script>";
	}
	elseif ($back=="subok") {
		echo "<script type='text/javascript'> alert('$msg');</script>";
		echo "<script>location.href='$url';</script>";
	}
}

