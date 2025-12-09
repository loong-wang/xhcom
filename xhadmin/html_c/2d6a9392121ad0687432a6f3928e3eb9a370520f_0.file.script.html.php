<?php
/* Smarty version 3.1.33, created on 2019-07-19 16:58:51
  from '/file/wwwroot/gzjuteng.cn/adminc/skins/default/script.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d31864b588ad0_51578688',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '2d6a9392121ad0687432a6f3928e3eb9a370520f' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/skins/default/script.html',
      1 => 1563526717,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5d31864b588ad0_51578688 (Smarty_Internal_Template $_smarty_tpl) {
?>
<link href="./resource/css/bootstrap.min.css" rel="stylesheet">
<link href="./resource/css/font-awesome.min.css" rel="stylesheet">
<link href="skins/default/images/style.css" rel="stylesheet">

<?php echo '<script'; ?>
>var require = { urlArgs: 'v=2016011616' };<?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 src="./resource/js/lib/jquery-1.11.1.min.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 src="./resource/js/lib/jquery.validate.min.js"><?php echo '</script'; ?>
>
<link rel="stylesheet" type="text/css" href="diyUpload/css/webuploader.css">
<link rel="stylesheet" type="text/css" href="diyUpload/css/diyUpload.css">

<?php echo '<script'; ?>
 src="./resource/js/lib/bootstrap.min.js"><?php echo '</script'; ?>
>

<?php echo '<script'; ?>
 type="text/javascript" src="diyUpload/js/webuploader.html5only.min.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 type="text/javascript" src="diyUpload/js/diyUpload.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 src="./resource/js/app/util.js"><?php echo '</script'; ?>
>
<!--<?php echo '<script'; ?>
 src="./resource/js/require.js"><?php echo '</script'; ?>
>-->


<?php echo '<script'; ?>
 src="./resource/js/app/config.js"><?php echo '</script'; ?>
>


<!--[if lt IE 9]>
		<?php echo '<script'; ?>
 src="./resource/js/html5shiv.min.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 src="./resource/js/respond.min.js"><?php echo '</script'; ?>
>
<![endif]-->

<?php echo '<script'; ?>
 src="js/common.js"><?php echo '</script'; ?>
>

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




<?php echo '<script'; ?>
 src="../include/ckfinder/model/js/sf.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 src="../include/ckfinder/model/js/tree-a.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 src="../include/ckfinder/ckfinder.js"><?php echo '</script'; ?>
>

<?php echo '<script'; ?>
>
$(function() {
$.each($("button[name^='selector_ckfinder']"), function(i, aa){ 
$(this).bind("click",function(){
 selectFileWithCKFinder($(this).attr("id")+"-target",$(this).attr("id")+"-img");
});
});


		
function selectFileWithCKFinder( elementId,tarpic ) {
	CKFinder.popup( {
		chooseFiles: true,
		width: 800,
		height: 600,
		onInit: function( finder ) {
			finder.on( 'files:choose', function( evt ) {
				var file = evt.data.files.first();
				var output = document.getElementById( elementId );
				var picurl=file.getUrl();
				newvalue = picurl.replace("upload/system//","");
				newvalue = newvalue.replace("/upload/system//","");
				newvalue = newvalue.replace("/upload/system/","");
				newvalue = newvalue.replace("upload/system/","");
				output.value=newvalue;
				$("#"+tarpic).attr("src","/"+picurl);
				
			} );
			finder.on( 'file:choose:resizedImage', function( evt ) {
				var output = document.getElementById( elementId );
				var picurl=evt.data.resizedUrl;
				newvalue = picurl.replace("upload/system//","");
				newvalue = newvalue.replace("/upload/system//","");
				newvalue = newvalue.replace("/upload/system/","");
				newvalue = newvalue.replace("upload/system/","");
				output.value=newvalue;
				$("#"+tarpic).attr("src","/"+picurl);
			} );
		}
	} );
}

$(".delbro").click(function(){
 $(this).parents(".input-group").children("input").val("");
 $(this).parents(".input-group").siblings(".help-block").children("img").attr("src","./resource/images/nopic.jpg")
}); 
});
<?php echo '</script'; ?>
><?php }
}
