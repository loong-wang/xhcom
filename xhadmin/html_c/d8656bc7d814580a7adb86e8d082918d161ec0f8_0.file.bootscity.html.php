<?php
/* Smarty version 3.1.33, created on 2020-04-17 15:58:54
  from '/file/wwwroot/lh/syadmin/bootscity.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5e9961be6a6369_90697306',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'd8656bc7d814580a7adb86e8d082918d161ec0f8' => 
    array (
      0 => '/file/wwwroot/lh/syadmin/bootscity.html',
      1 => 1584764213,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5e9961be6a6369_90697306 (Smarty_Internal_Template $_smarty_tpl) {
?>function getmodcity(provice){
str="";
$.ajax({
	     type: "POST",
	     url: "/ajax.php?act=city",
	     dataType: "JSON",
         data: { "parentid": provice},
	     async: false,
	     success: function (data) {
             $.each(data, function (i, item) {
               str += "<option rel="+item.id+" value=" + item.text + ">" + item.text + "</option>";
            })
			if(provice==0){
			 $("#newpro").empty().html('<option value="">请选择</option>').append(str);
			}else{
			 $("#newcity").empty().html('<option value="">请选择</option>').append(str);
			}
	     },
	     error: function () {layer.msg('操作失败，请重试');}
});
}

getmodcity(0);

$('#newpro').on('change', function(e) {
  getmodcity($(this).find("option:selected").attr("rel"));
});
<?php }
}
