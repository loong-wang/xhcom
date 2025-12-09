<?php
/* Smarty version 3.1.33, created on 2020-03-21 12:16:54
  from '/file/wwwroot/lh/adminc/bootscity.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5e7595362f95b8_93875302',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'bc7fbcfa1ed3ebc6135e5f5340d9695c99d4e902' => 
    array (
      0 => '/file/wwwroot/lh/adminc/bootscity.html',
      1 => 1584764213,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5e7595362f95b8_93875302 (Smarty_Internal_Template $_smarty_tpl) {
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
