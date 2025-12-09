<?php
/* Smarty version 3.1.33, created on 2020-05-20 15:09:45
  from '/wwwroot/xuanhao.com/xhadmin/bootscity.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ec4d7b971fa67_64995186',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '89351ea54f9347a7cc49f95e0edb8fb89940b34f' => 
    array (
      0 => '/wwwroot/xuanhao.com/xhadmin/bootscity.html',
      1 => 1584764212,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5ec4d7b971fa67_64995186 (Smarty_Internal_Template $_smarty_tpl) {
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
