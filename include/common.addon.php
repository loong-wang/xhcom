<?php

require_once(__DIR__."/../vendor/autoload.php");

// 计算程序开始时间
function get_microtime() {
	list($usec, $sec) = explode(' ', microtime());
	return ((float)$usec + (float)$sec);
}
$time_start = get_microtime();
$order_st=array(0=>"订单生成中",1=>"追踪中",2=>"交易失败",3=>"交易成功");
$feedback_st=array(0=>"初始化",1=>"已处理",2=>"追踪中",3=>"作废了");


// 计算执行时间
function ptime($time_start) {
	$time_end = get_microtime();
	$ptime = $time_end - $time_start;
	
	return "<script language=\"javascript\">
extendval=((typeof(extendval) == 'undefined')?'':extendval);
itemlist=((typeof(itemlist) == 'undefined')?'':itemlist);
defalutitem=[
		'source', '|', 'undo', 'redo', '|', 'preview', 'print', 'template', 'code', 'cut', 'copy', 'paste',
		'plainpaste', 'wordpaste', '|', 'justifyleft', 'justifycenter', 'justifyright',
		'justifyfull', 'insertorderedlist', 'insertunorderedlist', 'indent', 'outdent', 'subscript',
		'superscript', 'clearhtml', 'quickformat', 'selectall', '|', 'fullscreen', '/',
		'formatblock', 'fontname', 'fontsize', '|', 'forecolor', 'hilitecolor', 'bold',
		'italic', 'underline', 'strikethrough', 'lineheight', 'removeformat', '|', 'image', 'multiimage',
		'media', 'insertfile', 'table', 'hr', 'emoticons', 'baidumap', 'pagebreak',
		'anchor', 'link', 'unlink', '|', 'about'
	];
if(itemlist) defalutitem=itemlist;
var editor;
			KindEditor.ready(function(K) {
				editor = K.create('textarea[name=\"cn_content\"],textarea[name=\"tk_content\"],textarea[name=\"en_content\"]'+extendval, {
				    filterMode: false,
					resizeType : 2,
					urlType : 'absolute',
					hiddenName : 'cn_content',
					allowPreviewEmoticons : false,
					height : '460px',
					width : '100%',
					fixToolBar : true,
					allowFileManager : true,
					allowImageUpload : true,
afterCreate:function() {this.sync();},
afterBlur:function(){this.sync();},
										items : defalutitem
});
});

</script>";
}

// 调试及简化操作
function pa($array) {
	print_r($array);
	echo '</pre>';
}




$re1s  = $db->query("SELECT * FROM {$prefix}_phone where id=1");
$phone = $db->getarray($re1s);




$re1s  = $db->query("SELECT p.*,w.wechat_appid,w.wechat_appsecret FROM {$prefix}_payment_setup p,{$prefix}_weixin_setup w where p.id=1 and w.id=1");

$payment = $db->getarray($re1s);

if($payment['alipay_status'] or $payment['wxpay_status']) $payment['open']=1;


$re1s  = $db->query("SELECT * FROM {$prefix}_setup where id=1");

$setup = $db->getarray($re1s);


$root=HTTPRO.$_SERVER['HTTP_HOST'];


$disk=$_SERVER['DOCUMENT_ROOT'];
$LANG=$_GET['language'];
$language=empty($LANG)?$setup['language']:$LANG;
$selector=$language."_title";
if($setup['language']==$language){
$rturl=$root."/";
}else{
$rturl=$root."/".$language."/";
}

//if(constant("MIP")) $rturl=$root."/mip/";

define("SELECTOR",$selector);
$setup['name']=$setup[$language."_name"];
$setup['key']=$setup[$language."_key"];
$setup['other']=$setup[$language."_other"];

//$re2s  = $db->query("SELECT * FROM {$prefix}_blog_setup where id=1"); // 读取博客相关内容
//$re2r  = $db->getarray($re2s);
//$setup['blogname']    = $re2r['blogname']; // 博客名
//$setup['blogurl']     = $re2r['url']; // 博客链接
//$setup['blogphoto']   = $re2r['photo']; // 博客图片
//$setup['blogbewrite'] = $re2r['bewrite']; // 博客简介
//$setup['hits']        = $re2r['hits']; // 浏览数
//
//
//
//$db->update("update {$prefix}_blog_setup set hits=hits+1 where id=1"); // 更新浏览数

$skins = empty($setup['skins']) ? 'default' : $setup['skins']; // 默认前台模板风格名
$b_skins = 'default'; // 默认后台风格名

// 默认语言
//$language = $_COOKIE['language'];
//if (empty($language)) {
//	if (empty($setup['language'])) {
//		@setcookie('language', 'cn', 0, '/');
//		$language = 'cn';
//	} else {
//		@setcookie('language', $setup['language'], 0, '/');
//		$language = $setup['language'];
//	}
//}


// 定义前台调用cookie
$c_userid   = $_COOKIE['c_userid'];
$c_username = $_COOKIE['c_username'];




?>