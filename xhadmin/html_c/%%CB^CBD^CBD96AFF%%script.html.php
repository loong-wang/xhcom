<?php /* Smarty version 2.6.16, created on 2017-06-17 16:15:24
         compiled from skins/default/script.html */ ?>

<link href="./resource/css/bootstrap.min.css" rel="stylesheet">
<link href="./resource/css/font-awesome.min.css" rel="stylesheet">
<link href="skins/default/images/style.css" rel="stylesheet">

<script>var require = { urlArgs: 'v=2016011616' };</script>
<script src="./resource/js/lib/jquery-1.11.1.min.js"></script>
<script src="./resource/js/lib/jquery.validate.min.js"></script>
<link rel="stylesheet" type="text/css" href="diyUpload/css/webuploader.css">
<link rel="stylesheet" type="text/css" href="diyUpload/css/diyUpload.css">

<script src="./resource/js/lib/bootstrap.min.js"></script>

<script type="text/javascript" src="diyUpload/js/webuploader.html5only.min.js"></script>
<script type="text/javascript" src="diyUpload/js/diyUpload.js"></script>
<script src="./resource/js/app/util.js"></script>
<!--<script src="./resource/js/require.js"></script>-->


<script src="./resource/js/app/config.js"></script>


<!--[if lt IE 9]>
		<script src="./resource/js/html5shiv.min.js"></script>
		<script src="./resource/js/respond.min.js"></script>
<![endif]-->

<script src="js/common.js"></script>

<SCRIPT language="JavaScript">
	if(navigator.appName == 'Microsoft Internet Explorer'){
		if(navigator.userAgent.indexOf("MSIE 5.0")>0 || navigator.userAgent.indexOf("MSIE 6.0")>0 || navigator.userAgent.indexOf("MSIE 7.0")>0) {
			alert('您使用的 IE 浏览器版本过低, 推荐使用 360极速模式 或 火狐 浏览器或 IE9 及以上版本浏览器.');
		}
	}
function CheckAll(form,offset){
	for (var i=0;i<form.elements.length-offset;i++){
		var e = form.elements[i];
		e.checked == true ? e.checked = false : e.checked = true;
	}
}


function deleteImage(elm){
				require(["jquery"], function($){
					$(elm).prev().attr("src", "./resource/images/nopic.jpg");
					$(elm).parent().prev().find("input").val("");
				});
}
</SCRIPT>