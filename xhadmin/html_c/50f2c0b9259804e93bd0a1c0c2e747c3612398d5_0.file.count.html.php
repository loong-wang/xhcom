<?php
/* Smarty version 3.1.33, created on 2019-07-03 15:45:59
  from '/file/wwwroot/gzjuteng.cn/adminc/weixin/skins/count.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d1c5d3724ed28_70144487',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '50f2c0b9259804e93bd0a1c0c2e747c3612398d5' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/weixin/skins/count.html',
      1 => 1562055126,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5d1c5d3724ed28_70144487 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>巨腾信息科技有限公司管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
echo '<script'; ?>
 src="js/date-time/bootstrap-datepicker.min.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 src="js/date-time/bootstrap-timepicker.min.js"><?php echo '</script'; ?>
>
<link rel="stylesheet" href="skins/default/images/datepicker.css" />
<link rel="stylesheet" href="skins/default/images/bootstrap-timepicker.css" />

</HEAD>
<BODY BGCOLOR=#FFFFFF LEFTMARGIN=0 TOPMARGIN=0>

<div class="col-xs-12 col-lg-10">

























<TABLE WIDTH=98% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
<TR>
    <TD HEIGHT=6></TD>
  </TR>
</TABLE>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "list") {?>

<FORM name="templetser" action="weixin.php" method="get">
<input name="model" type="hidden" id="model" value="count">
<input name="act" type="hidden" id="act" value="list">
<input name="ser" type="hidden" id="ser" value="1">
<input name="url" type="hidden" id="url" value="<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">


<div class="panel panel-info">
<div class="panel-heading">搜索</div>
<div class="panel-body">

<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">时间段</label>

                <div class="form_date col-lg-8 col-xs-12 col-md-2 col-sm-3 pull-left">
                    <input name="stime" class="date-pickercount form-control" size="16" type="text" value="<?php echo $_smarty_tpl->tpl_vars['stime']->value;?>
" readonly  data-date-format="yyyy-mm-dd"  data-rule-required="true" data-msg-required="请选择初始日期">
                </div><label for="dtp_input2" class="pull-left control-label">-</label>
                <div class="form_date col-lg-8 col-xs-12 col-md-2 pull-left col-sm-3">
                    <input name="etime" class="date-pickercount form-control" size="16" type="text" value="<?php echo $_smarty_tpl->tpl_vars['etime']->value;?>
" readonly  data-date-format="yyyy-mm-dd"  data-rule-required="true" data-msg-required="请选择结束日期">
                </div>
				<div class="pull-left col-xs-12 col-sm-3 col-lg-2"><button class="btn btn-default"><i class="fa fa-search"></i> 搜索</button></div>
</div>
</div>
</div>
</FORM>
<?php echo '<script'; ?>
 type="text/javascript">
$(document).ready(function() {
$('.date-pickercount').datepicker();
});
<?php echo '</script'; ?>
>

<div class="input-group clearfix form-group">
<a target="_blank" class="btn btn-primary" href="weixin.php?model=count&act=list&ser=<?php echo $_smarty_tpl->tpl_vars['ser']->value;?>
&stime=<?php echo $_smarty_tpl->tpl_vars['stime']->value;?>
&etime=<?php echo $_smarty_tpl->tpl_vars['etime']->value;?>
&output=1"><i class="fa fa-plus"></i> 下载EXCLE表格</a>
</div>
<div class="cleatfix">
			<div class="panel panel-info">
		<div class="panel-heading">用户统计</div>
		<div class="panel-body">
<div class="table-responsive panel-body">
<table class="table table-hover datatable">
					<thead>
						<tr>
							<th class="row-hover">时间<i></i></th>
							<th class="text-center">新关注人数</th>
							<th class="text-center">取消关注人数</th>
							<th class="text-center">净增关注人数</th>
							<th class="text-center">累积关注人数</th>
						</tr>
</thead>
<tbody>
<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['rec_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_start = $__section_loop_0_loop - 1;
$__section_loop_0_total = min(($__section_loop_0_start+ 1), $__section_loop_0_loop);
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = $__section_loop_0_start; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] -= 1){
?>
<tr>
<td><?php echo $_smarty_tpl->tpl_vars['rec_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['ref_date'];?>
</td>
<td class="text-center"><?php echo $_smarty_tpl->tpl_vars['rec_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['new_user'];?>
</td>
<td class="text-center"><?php echo $_smarty_tpl->tpl_vars['rec_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['cancel_user'];?>
</td>
<td class="text-center"><?php echo $_smarty_tpl->tpl_vars['rec_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['jing_user'];?>
</td>
<td class="text-center"><?php echo $_smarty_tpl->tpl_vars['rec_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['cumulate_user'];?>
</td>
</tr>
<?php
}
}
?>
</tbody>
</table>
</div>
</div>
</div>
</div>

<link rel="stylesheet" type="text/css" href="./resource/css/dataTables.bootstra.css">

<?php echo '<script'; ?>
 type="text/javascript" src="./resource/js/lib/jquery.dataTables.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 type="text/javascript" src="./resource/js/lib/dataTables.bootstrap.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
>$(document).ready(function() {
    			$('.datatable').dataTable( {        				
        				"oLanguage": {
								"sUrl": "zh_CN.json"
							} 
					});
} );<?php echo '</script'; ?>
>


		
<?php }?>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "edit") {?>
<form id="defaultForm" enctype="multipart/form-data" method="post" action="weixin.php?model=user&act=editsave&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">
<input name="id" type="hidden" id="id" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['id'];?>
" />
<input name="openid" type="hidden" id="openid" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['openid'];?>
" />
<div class="panel panel-default">
<div class="panel-heading">编辑用户</div>
<div class="panel-body">	

<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">昵称：</label>
<div class="col-sm-4 col-xs-12">
<?php echo $_smarty_tpl->tpl_vars['edit']->value['nickname'];?>

<span class="help-block"></span>
</div>
</div>



<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">分组：</label>
<div class="col-sm-4 col-xs-12">
<select class="form-control" name="groupid" id="groupid">
<?php
$__section_loop_1_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['group']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_1_total = $__section_loop_1_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_1_total !== 0) {
for ($__section_loop_1_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_1_iteration <= $__section_loop_1_total; $__section_loop_1_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<option value="<?php echo $_smarty_tpl->tpl_vars['group']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['groupid'];?>
" <?php if ($_smarty_tpl->tpl_vars['edit']->value['groupid'] == $_smarty_tpl->tpl_vars['group']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['groupid']) {?>selected<?php }?>><?php echo $_smarty_tpl->tpl_vars['group']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['name'];?>
</option>  
<?php
}
}
?>
</select>
<span class="help-block"></span>
</div>
</div>




<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">备注：</label>
<div class="col-sm-4 col-xs-12">
<textarea name="remark" cols="50" rows="6" class="form-control" id="remark" style="width:320"><?php echo $_smarty_tpl->tpl_vars['edit']->value['remark'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>

</div>
</div>
<div class="form-group clearfix" id="account">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
<input type="button" class="btn btn-danger" value="返回"  onclick='javascript:history.go(-1);' /> 
</div>
</form>
<?php }
if ($_smarty_tpl->tpl_vars['act']->value == "dialog") {?>


<?php echo '<script'; ?>
 src="audiojs/audio.min.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
>
audiojs.events.ready(function() {
	audiojs.createAll();
	
	var aAudiojs=getByClass(document, 'audiojs');
	for(var i=0; i<aAudiojs.length; i++){
		var aAudio=aAudiojs[i].getElementsByTagName('audio')[0];
		var oSpan=aAudiojs[i].getElementsByTagName('span')[0];
		var fxg='/';
		var url=aAudio.src;
		url=url.replace(/\\/g,fxg);
		url=url.split("/");
		this.playname=url[url.length-1];
		oSpan.innerHTML=decodeURI(this.playname);
	}
});
<?php echo '</script'; ?>
>

<!-- Chang URLs to wherever Video.js files will be hosted -->
<link href="video-js/video-js.css" rel="stylesheet" type="text/css">
<!-- video.js must be in the <head> for older IEs to work. -->
<?php echo '<script'; ?>
 src="js/video.js"><?php echo '</script'; ?>
>

<!-- Unless using the CDN hosted version, update the URL to the Flash SWF -->
<?php echo '<script'; ?>
>
videojs.options.flash.swf = "video-js.swf";
<?php echo '</script'; ?>
>





<div class="panel panel-default">
<div class="panel-heading"><?php echo $_smarty_tpl->tpl_vars['nickname']->value;?>
</div>






<div class="panel-body" style="overflow:auto; height:350px; background:#EEEEEE;">	

<ul class="dialog">
<?php
$__section_loop_2_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['dialog_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_2_total = $__section_loop_2_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_2_total !== 0) {
for ($__section_loop_2_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_2_iteration <= $__section_loop_2_total; $__section_loop_2_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<li <?php if ($_smarty_tpl->tpl_vars['dialog_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['openid'] == '') {?> class="copythat"<?php }?>>
<?php if ($_smarty_tpl->tpl_vars['dialog_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['openid'] == '') {?><img src="images/wechat.png" /><?php } else { ?><img src="<?php echo $_smarty_tpl->tpl_vars['headimgurl']->value;?>
" /><?php }
echo $_smarty_tpl->tpl_vars['dialog_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['content'];?>

</li>
<?php
}
}
?>
</ul>



</div>

</div>



<form>
<div class="clearfix"></div><Br />

<div class="form-group" id="account">
<label class="col-sm-12 control-label">上传图片：</label>
<div class="col-sm-12">
<input name="pic" type="file" class="form-control" id="pic" size="50"/>
<span class="help-block"></span>
</div>
</div>
</form>




<form id="reply" method="post" action="">
<textarea id="recontent" name="content"></textarea>
<div class="clearfix"></div><Br />
<input name="submit" type="submit" class="btn btn-primary col-lg-1" value="提交">
<input type="button" class="btn btn-danger" value="返回" onclick="location.href='<?php echo $_smarty_tpl->tpl_vars['backurl']->value;?>
'" />
</form>
<?php echo '<script'; ?>
 language="javascript">
$("#reply").submit(function(e){

content=$(this).children('textarea[name="content"]').val();
$.ajax({
   type: "POST",
   url: "weixin.php?model=user&act=submit&openid=<?php echo $_smarty_tpl->tpl_vars['openid']->value;?>
",
   data: "content="+content,
   success: function(msg){
     if(msg){
	   $(".dialog").append(msg);
	   $(".panel-body").scrollTop($('.dialog').height());
	   KindEditor.instances[0].html("");
	 }
   }
});
 return false;
}); 
<?php echo '</script'; ?>
>






<?php echo '<script'; ?>
 language="javascript" src="../include/fckeditor/fckeditor.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 language="javascript">
extendval=((typeof(extendval) == 'undefined')?'':extendval);
var editor;
			KindEditor.ready(function(K) {
				editor = K.create('textarea[name="content"]', {
				    filterMode: false,
					resizeType : 2,
					urlType : 'absolute',
					hiddenName : 'content',
					allowPreviewEmoticons : false,
					height : '260px',
					width : '100%',
					autoHeightMode : true,
					allowFileManager : true,
					allowImageUpload : true,
afterCreate:function() {this.sync();},
afterBlur:function(){this.sync();},
afterUpload : function(url) {
alert(url);
},
items : ['emoticons']
});
});

<?php echo '</script'; ?>
>




<?php echo '<script'; ?>
 language="javascript">



$(document).ready(function(){
function getajax(){
  htmlobj=$.ajax({url:"weixin.php?model=user&act=ajax&openid=<?php echo $_smarty_tpl->tpl_vars['openid']->value;?>
",async:false});
 if(htmlobj.responseText){
  $(".dialog").append(htmlobj.responseText);
  $(".panel-body").scrollTop($('.dialog').height());
 }
}
setInterval(getajax,3000);// 注意函数名没有引号和括弧！
$(".panel-body").scrollTop($('.dialog').height());
});
<?php echo '</script'; ?>
>
<?php }?>
</div>

<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
echo '<script'; ?>
 type="text/javascript">
$(document).ready(function() {
$('.date-picker').datepicker();
});

<?php echo '</script'; ?>
>
</BODY></HTML><?php }
}
