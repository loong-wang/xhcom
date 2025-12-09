<?php
/* Smarty version 3.1.33, created on 2019-07-20 13:39:59
  from '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_product_dir.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d32a92f1c9c51_75277031',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '201dad1a1a7b320b5c714a0bf3037b78b1d8fc72' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/skins/default/zt_product_dir.html',
      1 => 1563526727,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:model/uploadfile.html' => 6,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5d32a92f1c9c51_75277031 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<!--根据用户选择是否调用可视化代码库-->
<?php if ($_smarty_tpl->tpl_vars['html']->value == 1 || $_smarty_tpl->tpl_vars['html']->value == 2) {
echo '<script'; ?>
 language="javascript" src="../include/fckeditor/fckeditor.js"><?php echo '</script'; ?>
>
<?php }?>
<!--根据用户选择是否调用可视化代码库-->
<?php echo '<script'; ?>
 type="text/javascript" src="js/ZeroClipboard.js"><?php echo '</script'; ?>
>
<SCRIPT language=JavaScript>
var extendval='';

function CheckAll(form){
	for (var i=0;i<form.elements.length-5;i++){
		var e = form.elements[i];
		e.checked == true ? e.checked = false : e.checked = true;
	}
}
-->
</SCRIPT>
<?php echo '<script'; ?>
 language="javascript">
function show(obj,txt,page){

$(obj).parent().siblings('.load_ajax').html('<img src="images/ui-anim_basic_16x16.gif">');
if(typeof(page) == "undefined"){
type=$("#type").val();
}else{
type=page;
}
$.ajax({
type: "POST",
url: "product_dir.php?act=tempalte&offset="+txt+"&type="+type,
data: "",
success: function(msg){
$(obj).parent().siblings('.load_ajax').html(msg);
htmlfile=$("#"+txt).val();
$("input[type=radio][name='"+txt+"audio'][value='"+htmlfile+"']").attr("checked",'checked');
}
});
}

function fill_input(obj,tar){
$('#'+tar).val($(obj).val());
}
<?php echo '</script'; ?>
>
</HEAD>
<BODY>





<div class="col-xs-12 col-lg-10">
<ul class="nav nav-tabs">
<li <?php if ($_smarty_tpl->tpl_vars['act']->value != "create") {?>class="active"<?php }?>><a href="product_dir.php?act=list">管理</a></li>
<?php if ($_smarty_tpl->tpl_vars['admin']->value == 1) {?><li <?php if ($_smarty_tpl->tpl_vars['act']->value == "create") {?>class="active"<?php }?>><a href="product_dir.php?act=create">添加</a></li><?php }?>
</ul>



<?php if ($_smarty_tpl->tpl_vars['act']->value == "create") {
echo '<script'; ?>
 language="javascript" src="js/jquery-1.83.js"><?php echo '</script'; ?>
>
<form id="defaultForm" name="create" enctype="multipart/form-data" method="post" action="product_dir.php?act=createsave" onSubmit="return echeck()">
<input name="did" type="hidden" id="did" value="<?php echo $_smarty_tpl->tpl_vars['did']->value;?>
" />
<?php if ($_smarty_tpl->tpl_vars['did']->value > 0) {?><input name="csvparm" type="hidden" id="csvparm" value="<?php echo $_smarty_tpl->tpl_vars['csvparm']->value;?>
" /><?php }?>

<div class="panel panel-default">
<div class="panel-heading">添加信息目录</div>
<div class="panel-body">

<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">上级目录</label>
<div class="col-sm-9 col-xs-12">
<?php if ($_smarty_tpl->tpl_vars['did']->value != '') {
echo $_smarty_tpl->tpl_vars['cn_title']->value;?>

<?php } else { ?>
<input name="did" type="hidden" id="did" value="<?php echo $_smarty_tpl->tpl_vars['did']->value;?>
" />
<select name="did"  class="form-control" id="did">
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['did'] == 0) {?>selected<?php }?>>根目录</option>
<?php echo $_smarty_tpl->tpl_vars['product_dir_top']->value;?>

</select>
<?php }?>
<span class="help-block"></span>
</div>
</div>

<div class="form-group clearfix hide">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">选择模型</label>
<div class="col-sm-3">
<select name="type" class="form-control" id="type" onchange="hidesome()">
<option value="info" <?php if ($_smarty_tpl->tpl_vars['type']->value == 'info') {?>selected<?php }?>>单页</option>
<option value="news" <?php if ($_smarty_tpl->tpl_vars['type']->value == 'news') {?>selected<?php }?>>新闻</option>
<option value="pic" <?php if ($_smarty_tpl->tpl_vars['type']->value == 'pic') {?>selected<?php }?>>图片</option>
<option value="down" <?php if ($_smarty_tpl->tpl_vars['type']->value == 'down') {?>selected="selected"<?php }?>>下载</option>
</select>
</div>
<?php if ($_smarty_tpl->tpl_vars['edit']->value['did'] == 0) {?>
<label class="col-xs-12 col-sm-3 col-md-2 control-label">导航二级</label>
<div class="col-sm-3">
<select name="showsub" class="form-control" id="showsub">
<option value="0" >否</option>
<option value="1" selected>是</option>
</select>
</div>
<?php }?>
<div class="form-group clearfix  <?php if (!$_smarty_tpl->tpl_vars['admin']->value) {?>hide<?php }?>" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">开启图片集：</label>

<div class="col-sm-3">
<select name="ispics" class="form-control" id="ispics">
<option value="0" <?php if ($_smarty_tpl->tpl_vars['ispics']->value == '0') {?>selected="selected"<?php }?>>否</option>
<option value="1" <?php if ($_smarty_tpl->tpl_vars['ispics']->value == '1') {?>selected="selected"<?php }?>>是</option>
</select>

<span class="help-block"></span>
</div>
</div>
</div>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="cn_title" type="text" class="form-control" id="cn_title"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_title'];?>
" data-rule-required="true" data-msg-required="请输入标题"  />
<span class="help-block"></span>
</div>
</div>


<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="tk_title" type="text" class="form-control" id="tk_title"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_title'];?>
" data-rule-required="true" data-msg-required="请输入标题"  />
<span class="help-block"></span>
</div>
</div>
<?php }?>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="en_title" type="text" class="form-control" id="en_title" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_title'];?>
" />
<span class="help-block"></span>
</div>
</div>


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">路由设置：</label>
<div class="col-sm-9 col-xs-12">
<div class="input-group">
<?php if ($_smarty_tpl->tpl_vars['did']->value != '') {?><span class="input-group-addon" id="prefix"><?php echo $_smarty_tpl->tpl_vars['prefix']->value;?>
</span><?php }?>
<input name="route" type="text" class="form-control" id="route"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['route'];?>
"  />
<span class="input-group-addon curpoint" id="copy_button" data-clipboard-text=""  >复制</span>
</div>
<span class="help-block">留空则自动生成</span>
</div>
</div>
<?php echo '<script'; ?>
 type="text/javascript">
$(function() {
	var client = new ZeroClipboard($("#copy_button") );
	client.on( "ready", function( readyEvent ) {
	  client.on( "beforecopy", function( event ) {
prefix=$("#prefix").html();prefix=(typeof(prefix) == 'undefined')?"":prefix;
route=$("#route").val();route=(typeof(route) == 'undefined')?"":route;
if(route!=''){
$("#copy_button").attr("data-clipboard-text",window.location.protocol+"//"+window.location.host+"/"+prefix+route);
}else{
$("#copy_button").attr("data-clipboard-text","");
}
	  });
	  client.on( "aftercopy", function( event ) {
		  if(route){
		  alert("成功复制到粘贴版："+$("#copy_button").attr("data-clipboard-text"));
		  }else{
		  alert("路由未设置，复制失败");
		  }
	  } );
	} );
});
<?php echo '</script'; ?>
>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">跳转链接：</label>
<div class="col-sm-9 col-xs-12">
<input name="url" type="text" class="form-control" id="url"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['url'];?>
"  />
<span class="help-block">不需跳转请留空</span>
</div>
</div>


<span id="mod_extend ">
<div class="form-group hide" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">封面页：</label>
<div class="col-sm-9 col-xs-12">
<input name="extend" type="text" class="form-control" id="extend"  value="<?php echo $_smarty_tpl->tpl_vars['extend']->value;?>
"  />
<span class="help-block"></span>
</div>
</div>
</span>

<span id="mod_pagepage">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">内容页：</label>
<div class="col-sm-9 col-xs-12">
<input name="pagepage" type="text" class="form-control" id="pagepage"  value="<?php echo $_smarty_tpl->tpl_vars['pagepage']->value;?>
"   />
<span class="help-block"></span>
</div>
</div>
</span>



<span id="mod_pagesize">
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">列表分页：</label>
<div class="col-sm-2">
<div class="input-group">
<input name="pagesize" type="text" class="form-control" id="pagesize"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['pagesize'];?>
"   /><span class="input-group-addon">/页</span>
</div>
<span class="help-block"></span>
</div>
</div>
</span>


<span id="mod_addonselect">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">左侧挂接</label>
<div class="col-sm-9 col-xs-12">
<select name="addons" class="form-control" onchange="inputchang();">	
<option  value="0" >请选择</option>                  
<?php echo $_smarty_tpl->tpl_vars['product_dir_addons']->value;?>

</select>
<span class="help-block"></span>
</div>
</div>
</span>



<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">排序：</label>
<div class="col-sm-3">
<input name="compositor" type="text" class="form-control" id="compositor" value="0"  />
<span class="help-block">升序排列,支持负数</span>
</div>
</div>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">是否显示</label>
<div class="col-sm-9 col-xs-12">
<select name="available"  class="form-control" id="available">
<option value="1" selected>显示</option>
<option value="0" >不显示</option>
</select>
<span class="help-block"></span>
</div>
</div>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">目录图片：</label>
<?php $_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>"pic",'showpic'=>true), 0, false);
?>
</div>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">小图片：</label>
<?php $_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>"smpic",'showpic'=>true), 0, true);
?>
</div>
<?php if ($_smarty_tpl->tpl_vars['setup']->value['phone']) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手机端封面图：</label>
<?php $_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>"phonepic",'showpic'=>true), 0, true);
?>
</div>
<?php }?>


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">说明介绍： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea id="cn_bewrite" style="height:150px;" name="cn_bewrite" class="form-control" cols="60"><?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_bewrite'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>


<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">说明介绍： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea id="tk_bewrite" style="height:150px;" name="tk_bewrite" class="form-control" cols="60"><?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_bewrite'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">说明介绍： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea id="en_bewrite" style="height:150px;" name="en_bewrite" class="form-control" cols="60"><?php echo $_smarty_tpl->tpl_vars['edit']->value['en_bewrite'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
<?php }?>




<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">详细内容： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="cn_content" cols="50" rows="4" class="fmInput" id="cn_content"><?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_content'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>




<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">详细内容： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="tk_content" cols="50" rows="4" class="fmInput" id="tk_content"><?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_content'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
<?php }?>

<?php if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">详细内容： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="en_content" cols="50" rows="4" class="fmInput" id="en_content"><?php echo $_smarty_tpl->tpl_vars['edit']->value['en_content'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
<?php }?>



<?php if ($_smarty_tpl->tpl_vars['setup']->value['phone'] || $_smarty_tpl->tpl_vars['setup']->value['mip_active']) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手机端内容： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="cn_mob_content" cols="50" rows="6" class="form-control" id="ename4" style="width:320"><?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_mob_content'];?>
</textarea>
<span class="help-block">留空即调用具体内容</span>
</div>
</div>
<?php echo '<script'; ?>
 language="javascript">
extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="cn_mob_content"]';
<?php echo '</script'; ?>
>


<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手机端内容： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="tk_mob_content" cols="50" rows="6" class="form-control" id="ename4" style="width:320"><?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_mob_content'];?>
</textarea>
<span class="help-block">留空即调用具体内容</span>
</div>
</div>
<?php echo '<script'; ?>
 language="javascript">
extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="tk_mob_content"]';
<?php echo '</script'; ?>
>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手机端内容： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="en_mob_content" cols="50" rows="6" class="form-control" id="ename4" style="width:320"><?php echo $_smarty_tpl->tpl_vars['edit']->value['en_mob_content'];?>
</textarea>
<span class="help-block">留空即调用具体内容</span>
</div>
</div>
<?php echo '<script'; ?>
 language="javascript">
extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="en_mob_content"]';
<?php echo '</script'; ?>
>
<?php }?>

<?php }?>


<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">SEO设置： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
标题:<input name="cn_seo_title" type="text" class="form-control" id="cn_seo_title" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_seo_title'];?>
" /><Br />
关键字:<input name="cn_seo_keyword" type="text" class="form-control" id="cn_seo_keyword" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_seo_keyword'];?>
" /><Br />
描述:<input name="cn_seo_desc" type="text" class="form-control" id="cn_seo_desc" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_seo_desc'];?>
" />
<span class="help-block"></span>
</div>
</div>



<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">SEO设置： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
标题:<input name="tk_seo_title" type="text" class="form-control" id="tk_seo_title" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_seo_title'];?>
" /><Br />
关键字:<input name="tk_seo_keyword" type="text" class="form-control" id="tk_seo_keyword" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_seo_keyword'];?>
" /><Br />
描述:<input name="tk_seo_desc" type="text" class="form-control" id="tk_seo_desc" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_seo_desc'];?>
" />
<span class="help-block"></span>
</div>
</div>

<?php }?>


<?php if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">SEO设置： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
标题:<input name="en_seo_title" type="text" class="form-control" id="en_seo_title" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_seo_title'];?>
" /><Br />
关键字:<input name="en_seo_keyword" type="text" class="form-control" id="en_seo_keyword" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_seo_keyword'];?>
" /><Br />
描述:<input name="en_seo_desc" type="text" class="form-control" id="en_seo_desc" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_seo_desc'];?>
" />
<span class="help-block"></span>
</div>
</div>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['form_list']->value) {?>
<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">表单设置 </label>
<div class="col-sm-3">
<select name="addform" class="form-control" id="addform">
<option value="">请选择</option>
<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['form_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<option value="<?php echo $_smarty_tpl->tpl_vars['form_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['fid'];?>
" <?php if ($_smarty_tpl->tpl_vars['edit']->value['addform'] == $_smarty_tpl->tpl_vars['form_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['fid']) {?>selected<?php }?>><?php echo $_smarty_tpl->tpl_vars['form_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['cn_fname'];?>
</option>
<?php
}
}
?>
</select>
</div>
</div>
<?php }?>






</div></div>
<div class="form-group">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
<input type="reset" class="btn btn-danger" value="重置" /> 
</div>
</form>


<?php }
if ($_smarty_tpl->tpl_vars['act']->value == "list") {
if ($_smarty_tpl->tpl_vars['admin']->value == 1) {?>
<div class="input-group clearfix form-group">
<a class="btn btn-primary" href="product_dir.php?act=create"><i class="fa fa-plus"></i> 添加顶级栏目</a>
</div>
<?php }?>
<div class="main">
<link rel="stylesheet" type="text/css" href="css/github-dark.css" media="screen">
<style type="text/css">
	html, body, ul, li { margin:0; padding:0; }
	ul, li { list-style-type:none; }
	ul.sTree, ul{ padding:0px; }
	ul.sTree2 li,ul#sortableListsBase li{ padding-left:50px; margin:10px 0px; border:1px solid #ccc;}
	ul#sortableListsBase li{}
	li div { padding:7px;  Nborder:1px solid #3f3f3f; }
	li, ul, div { border-radius: 3px; }
	.red { background-color:#ff9999; }
	.blue { background-color:#aaaaff;}
	.green { background-color:#99ff99; }
	.gree2 { background-color:#bbffbb; }
	.yellow { background-color:#ff8; }
	.brown { background-color:#c26b2b; }
	.pT20 { padding-top:20px; }
	.pV10 { padding-top:10px; padding-bottom:10px; }
	.dN { display:none; }
	.zI1000 { z-index:1000; }
	.c1 { color:#b5e853; }
	.c2 { color:#63c0f5; }
	.c3 { color: #f77720; }
	.c4 { color: #888; }
	.bgC1 { background-color:#ccc; }
	.bgC2 { background-color:#ff8; }
	.small1 { font-size:0.8em; }
	.small2 { font-size:0.7em; }
	.small3 { font-size:0.6em; }
	.tAR { text-align:right; }
	.clear { clear:both; }
	img.descPicture { display:block; width:100%; margin:0 7px 30px 0; float:left; cursor:pointer; /*transition: all 0.5s ease;*/ }
	img.descPicture.descPictureClose { width:150px; }
	#sTree2 { margin:10px auto; }
	span.fright{ float:right;}

    .fa-exchange{ cursor:pointer;}

</style>


<?php echo '<script'; ?>
 src="js/jquery-sortable-lists-mobile.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 type="text/javascript">
var isalert=true;
$(function()
{
	var options = {
			placeholderCss: {'background-color': '#ff8'},
			hintCss: {'background-color':'#bbf'},
			isAllowed: function(cEl, hint, target)
			{
				if(hint.parents('li').first().data('module') === 'c')
				{
					hint.css('background-color', '#ff9999');
					return false;
				}
				else
				{
					hint.css('background-color', '#99ff99');
					return true;
				}
			},
ignoreClass: 'clickable',
	
		onChange: function(cEl)
	{
	if(cEl.parents("li").hasClass("idtruee")){
	cEl.attr("data-module","c");
	}else{
	cEl.attr("data-module","");
	}
prev=((typeof(cEl.prev().children().children().children(".orders").val()) == 'undefined')?"0":cEl.prev().children().children().children(".orders").val());
next=((typeof(cEl.next().children().children().children(".orders").val()) == 'undefined')?"0":cEl.next().children().children().children(".orders").val());
deval=cEl.children().children().children(".orders").val();

cEl.children().children().children(".orders").val(Math.round((parseInt(next)+parseInt(prev))/2));
if(prev==0) cEl.children().children().children(".orders").val(parseInt(next)-500);
if(next==0) cEl.children().children().children(".orders").val(parseInt(prev)+500);
if(prev==0 && next==0) cEl.children().children().children(".orders").val(Math.round(parseInt(deval)));




thiid=((typeof(cEl.parent().parent().children().children().children(".thiid").val()) == 'undefined')?"0":cEl.parent().parent().children().children().children(".thiid").val());
cEl.children().children().children(".didnum").val(thiid);
//alert(cEl.parent().find(".thiid").val());
//alert(cEl.find(".thiid").val());
//thiid=((typeof(cEl.parent("").find(".orders").val()) == 'undefined')?"0":cEl.prev().find(".orders").val());


if(isalert){
 alert('调整栏目后，需要选中页面下面的“排序”，并提交服务器!');
 isalert=false;
}
//alert($(cEl).parents("li").parents("li").attr("class"));
	},
			opener: {
				 active: true,
				 close: 'images/Remove2.png',
				 open: 'images/Add2.png',
				 openerCss: {
					 'display': 'inline-block',
					 'width': '18px',
					 'height': '18px',
					 'float': 'left',
					 'margin-left': '-35px',
					 'margin-right': '5px',
					 'background-position': 'center center',
					 'background-repeat': 'no-repeat'
				 },
				 openerClass: ''
			}
		},

		sWrapper = $('#settingsWrapper');
$("#main_content").find("li.sortableListsOpen").parents("li.clickable").addClass("sortableListsOpen");
	$('#sTree2').sortableLists(options);

});
<?php echo '</script'; ?>
>
				
<form action="product_dir.php?act=groupconfirm&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
" method=post>
<section id="main_content">
	<ul class="sTree2 listsClass" id="sTree2">
	 <?php echo $_smarty_tpl->tpl_vars['product_dir_list']->value;?>

	</ul>
</section>
<input name="button" type="button" class="btn btn-primary col-lg-1" value="全选"  onclick='CheckAll(this.form,4)'>
<input type="submit" class="btn btn-danger" value="提交" /> 
<input type="radio" name="operation" value="available"/><font color="#0066ff"> 显示</font>
<input name="operation" type="radio" value="del"  /><font color="#FF5B5B"> 删除</font>
<input name="operation" type="radio" value="compositor" checked="checked"   /><font color="#CCCC66"> 排序</font>
</form>
</div>
<?php }?>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "edit") {?>

<?php echo '<script'; ?>
 language="javascript" src="js/jquery-1.83.js"><?php echo '</script'; ?>
>

<form id="defaultForm" name="edit" enctype="multipart/form-data" method="post" action="product_dir.php?act=editsave&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
" onSubmit="return echeck()">
<input name="id" type="hidden" id="id" value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" />
<div class="panel panel-default">
<div class="panel-heading">编辑信息目录</div>
<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">上级目录</label>
<div class="col-sm-9 col-xs-12">

<select name="did"  class="form-control" id="did">
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['did'] == 0) {?>selected<?php }?>>根目录</option>
<?php echo $_smarty_tpl->tpl_vars['product_dir_top']->value;?>

</select>
<span class="help-block"></span>
</div>
</div>

<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">选择模型</label>
<div class="col-sm-3">
<select name="type" class="form-control" id="type" onchange="hidesome()">
<option value="info" <?php if ($_smarty_tpl->tpl_vars['edit']->value['type'] == 'info') {?>selected<?php }?>>单页</option>
<option value="news" <?php if ($_smarty_tpl->tpl_vars['edit']->value['type'] == 'news') {?>selected<?php }?>>新闻</option>
<option value="pic" <?php if ($_smarty_tpl->tpl_vars['edit']->value['type'] == 'pic') {?>selected<?php }?>>图片</option>
<option value="down" <?php if ($_smarty_tpl->tpl_vars['edit']->value['type'] == 'down') {?>selected="selected"<?php }?>>下载</option>
</select>
</div>
<?php if ($_smarty_tpl->tpl_vars['edit']->value['did'] == 0) {?>
<label class="col-xs-12 col-sm-3 col-md-2 control-label">导航二级</label>
<div class="col-sm-3">
<select name="showsub" class="form-control" id="showsub">
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['showsub'] == '0') {?>selected="selected"<?php }?>>否</option>
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['showsub'] == '1') {?>selected="selected"<?php }?>>是</option>
</select>
</div>
<?php }?>
</div>



<div class="form-group clearfix  <?php if (!$_smarty_tpl->tpl_vars['admin']->value) {?>hide<?php }?>" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">开启图片集：</label>

<div class="col-sm-3">
<select name="ispics" class="form-control" id="ispics">
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['ispics'] == '0') {?>selected="selected"<?php }?>>否</option>
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['ispics'] == '1') {?>selected="selected"<?php }?>>是</option>
</select>

<span class="help-block"></span>
</div>
</div>



</span>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="cn_title" type="text" class="form-control" id="cn_title"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_title'];?>
" data-rule-required="true" data-msg-required="请输入标题"  />
<span class="help-block"></span>
</div>
</div>


<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="tk_title" type="text" class="form-control" id="tk_title"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_title'];?>
" data-rule-required="true" data-msg-required="请输入标题"  />
<span class="help-block"></span>
</div>
</div>
<?php }?>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="en_title" type="text" class="form-control" id="en_title" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_title'];?>
"  />
<span class="help-block"></span>
</div>
</div>





<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">路由设置：</label>



<div class="col-sm-9 col-xs-12">
<div class="input-group">
<?php if ($_smarty_tpl->tpl_vars['edit']->value['prefix']) {?><span class="input-group-addon" id="prefix"><?php echo $_smarty_tpl->tpl_vars['edit']->value['prefix'];?>
</span><?php }?>
<input name="route" type="text" class="form-control" id="route"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['route'];?>
"  />
<span class="input-group-addon curpoint" id="copy_button" data-clipboard-text=""  >复制</span>
</div>
<span class="help-block">留空则自动生成</span>
</div>
</div>

<?php echo '<script'; ?>
 type="text/javascript">
$(function() {
	var client = new ZeroClipboard($("#copy_button") );
	client.on( "ready", function( readyEvent ) {
	  client.on( "beforecopy", function( event ) {
prefix=$("#prefix").html();prefix=(typeof(prefix) == 'undefined')?"":prefix;
route=$("#route").val();route=(typeof(route) == 'undefined')?"":route;
if(route!=''){
$("#copy_button").attr("data-clipboard-text",window.location.protocol+"//"+window.location.host+"/"+prefix+route);
}else{
$("#copy_button").attr("data-clipboard-text","");
}
	  });
	  client.on( "aftercopy", function( event ) {
		  if(route){
		  alert("成功复制到粘贴版："+$("#copy_button").attr("data-clipboard-text"));
		  }else{
		  alert("路由未设置，复制失败");
		  }
	  } );
	} );
});
<?php echo '</script'; ?>
>


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">跳转链接：</label>
<div class="col-sm-9 col-xs-12">
<input name="url" type="text" class="form-control" id="url"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['url'];?>
"  />
<span class="help-block">不需跳转请留空</span>
</div>
</div>




<span id="mod_extend">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">封面页：</label>
<div class="col-sm-9 col-xs-12">
<div class="input-group">
<input name="extend" type="text" class="form-control" id="extend"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['extend'];?>
" />
<?php if ($_smarty_tpl->tpl_vars['admin']->value) {?><span class="input-group-addon curpoint"  onclick="show($('#extend'),'extend')" >模型库</span><?php }?>
</div>
<input type="checkbox" name="extend_sub" value="1"> 继承到同类型子类
<div class="input-group load_ajax" style="margin-top:.5em;"></div>
</div>



<span class="help-block"></span>
</div>
</span>

<span id="mod_pagepage">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">内容页：</label>
<div class="col-sm-9 col-xs-12">
<div class="input-group">
<input name="pagepage" type="text" class="form-control" id="pagepage"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['pagepage'];?>
" />
<?php if ($_smarty_tpl->tpl_vars['admin']->value) {?><span class="input-group-addon curpoint" onclick="show($('#pagepage'),'pagepage','page')"  >模型库</span><?php }?>
</div>
<input type="checkbox" name="pagepage_sub" value="1"> 继承到同类型子类
<div class="input-group load_ajax" style="margin-top:.5em;"></div>
<span class="help-block"></span>
</div>
</div>

<?php if ($_smarty_tpl->tpl_vars['upload_by_csv']->value) {?>




<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">CSV参数：</label>
<div class="col-sm-9 col-xs-12">
<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['csvtitle']->value, 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>
<label class="checkbox-inline"><input name="csvparm[]" <?php if ($_smarty_tpl->tpl_vars['newview']->value['allow'] == 1) {?>checked="checked"<?php }?> type="checkbox"  value="<?php echo $_smarty_tpl->tpl_vars['newview']->value['name'];?>
"><?php echo $_smarty_tpl->tpl_vars['newview']->value['title'];?>
</label>
<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
<span class="help-block"></span>
</div>
</div>
 
<?php }?>
</span>



<span id="mod_pagesize">
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">列表分页：</label>
<div class="col-sm-2">
<div class="input-group">
<input name="pagesize" type="text" class="form-control" id="pagesize"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['pagesize'];?>
"   /><span class="input-group-addon">/页</span>
</div>
<input type="checkbox" name="pagesize_sub"> 继承到所有子类
<span class="help-block"></span>
</div>
</div>
</span>

<span id="mod_addonselect">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">左侧挂接</label>
<div class="col-sm-9 col-xs-12">
<select name="addons" class="form-control" onchange="inputchang();">	
<option  value="0" >请选择</option>  <?php echo $_smarty_tpl->tpl_vars['product_dir_addons']->value;?>

</select>
<span class="help-block"></span>
</div>
</div>
</span>



<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">排序：</label>
<div class="col-sm-3">
<input name="compositor" type="text" class="form-control" id="compositor" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['compositor'];?>
"  />
<span class="help-block">升序排列,支持负数</span>
</div>
</div>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">是否显示</label>
<div class="col-sm-9 col-xs-12">
<select name="available"  class="form-control" id="available">
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['available'] == 1) {?>selected<?php }?>>显示</option>
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['available'] == 0) {?>selected<?php }?>>不显示</option>
</select>
<span class="help-block"></span>
</div>
</div>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">目录图片：</label>
<?php $_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>"pic",'showpic'=>true), 0, true);
?>
</div>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">小图片：</label>
<?php $_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>"smpic",'showpic'=>true), 0, true);
?>
</div>
<?php if ($_smarty_tpl->tpl_vars['setup']->value['phone']) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手机端封面图：</label>
<?php $_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>"phonepic",'showpic'=>true), 0, true);
?>
</div>
<?php }?>





<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">说明介绍： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea id="cn_bewrite" style="height:150px;" name="cn_bewrite" class="form-control" cols="60"><?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_bewrite'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>


<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">说明介绍： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea id="tk_bewrite" style="height:150px;" name="tk_bewrite" class="form-control" cols="60"><?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_bewrite'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">说明介绍： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea id="en_bewrite" style="height:150px;" name="en_bewrite" class="form-control" cols="60"><?php echo $_smarty_tpl->tpl_vars['edit']->value['en_bewrite'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
<?php }?>




<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">详细内容： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="cn_content" cols="50" rows="4" class="fmInput" id="cn_content"><?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_content'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>




<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">详细内容： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="tk_content" cols="50" rows="4" class="fmInput" id="tk_content"><?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_content'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
<?php }?>

<?php if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">详细内容： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="en_content" cols="50" rows="4" class="fmInput" id="en_content"><?php echo $_smarty_tpl->tpl_vars['edit']->value['en_content'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['setup']->value['phone'] || $_smarty_tpl->tpl_vars['setup']->value['mip_active']) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手机端内容： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="cn_mob_content" cols="50" rows="6" class="form-control" id="ename4" style="width:320"><?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_mob_content'];?>
</textarea>
<span class="help-block">留空即调用具体内容</span>
</div>
</div>
<?php echo '<script'; ?>
 language="javascript">
extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="cn_mob_content"]';
<?php echo '</script'; ?>
>


<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手机端内容： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="tk_mob_content" cols="50" rows="6" class="form-control" id="ename4" style="width:320"><?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_mob_content'];?>
</textarea>
<span class="help-block">留空即调用具体内容</span>
</div>
</div>
<?php echo '<script'; ?>
 language="javascript">
extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="tk_mob_content"]';
<?php echo '</script'; ?>
>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手机端内容： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="en_mob_content" cols="50" rows="6" class="form-control" id="ename4" style="width:320"><?php echo $_smarty_tpl->tpl_vars['edit']->value['en_mob_content'];?>
</textarea>
<span class="help-block">留空即调用具体内容</span>
</div>
</div>
<?php echo '<script'; ?>
 language="javascript">
extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="en_mob_content"]';
<?php echo '</script'; ?>
>
<?php }
}?>



<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">SEO设置： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
标题:<input name="cn_seo_title" type="text" class="form-control" id="cn_seo_title" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_seo_title'];?>
" /><Br />
关键字:<input name="cn_seo_keyword" type="text" class="form-control" id="cn_seo_keyword" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_seo_keyword'];?>
" /><Br />
描述:<input name="cn_seo_desc" type="text" class="form-control" id="cn_seo_desc" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_seo_desc'];?>
" />
<span class="help-block"></span>
</div>
</div>



<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">SEO设置： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
标题:<input name="tk_seo_title" type="text" class="form-control" id="tk_seo_title" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_seo_title'];?>
" /><Br />
关键字:<input name="tk_seo_keyword" type="text" class="form-control" id="tk_seo_keyword" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_seo_keyword'];?>
" /><Br />
描述:<input name="tk_seo_desc" type="text" class="form-control" id="tk_seo_desc" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_seo_desc'];?>
" />
<span class="help-block"></span>
</div>
</div>

<?php }?>


<?php if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">SEO设置： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
标题:<input name="en_seo_title" type="text" class="form-control" id="en_seo_title" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_seo_title'];?>
" /><Br />
关键字:<input name="en_seo_keyword" type="text" class="form-control" id="en_seo_keyword" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_seo_keyword'];?>
" /><Br />
描述:<input name="en_seo_desc" type="text" class="form-control" id="en_seo_desc" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_seo_desc'];?>
" />
<span class="help-block"></span>
</div>
</div>
<?php }?>

<?php if ($_smarty_tpl->tpl_vars['form_list']->value) {?>
<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">表单设置 </label>
<div class="col-sm-3">
<select name="addform" class="form-control" id="addform">
<option value="">请选择</option>
<?php
$__section_loop_1_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['form_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_1_total = $__section_loop_1_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_1_total !== 0) {
for ($__section_loop_1_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_1_iteration <= $__section_loop_1_total; $__section_loop_1_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<option value="<?php echo $_smarty_tpl->tpl_vars['form_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['fid'];?>
" <?php if ($_smarty_tpl->tpl_vars['edit']->value['addform'] == $_smarty_tpl->tpl_vars['form_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['fid']) {?>selected<?php }?>><?php echo $_smarty_tpl->tpl_vars['form_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['cn_fname'];?>
</option>
<?php
}
}
?>
</select>
</div>
</div>
<?php }?>






</div></div>
<div class="form-group">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
<input type="reset" class="btn btn-danger" value="重置" /> 
</div>
</form>

<?php }
if ($_smarty_tpl->tpl_vars['act']->value == "view") {
}?>

</div>

<?php echo '<script'; ?>
 language="javascript">
function hidesome(){
$('.load_ajax').html('');
typeid=$("#type").val();
if(typeid=='info'){
$("#mod_pagesize,#mod_pagepage").hide();
}else{
$("#mod_pagesize,#mod_pagepage").show();
}
}
hidesome();
<?php echo '</script'; ?>
>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML><?php }
}
