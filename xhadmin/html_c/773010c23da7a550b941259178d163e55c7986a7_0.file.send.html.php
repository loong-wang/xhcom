<?php
/* Smarty version 3.1.33, created on 2019-07-05 11:04:34
  from '/file/wwwroot/gzjuteng.cn/adminc/weixin/skins/send.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d1ebe42774c02_94174412',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '773010c23da7a550b941259178d163e55c7986a7' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/weixin/skins/send.html',
      1 => 1562055129,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5d1ebe42774c02_94174412 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>巨腾信息科技有限公司管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
echo '<script'; ?>
 language="javascript" src="../include/fckeditor/fckeditor.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 language="javascript" src="js/suggest.js"><?php echo '</script'; ?>
>
</HEAD>
<BODY BGCOLOR=#FFFFFF LEFTMARGIN=0 TOPMARGIN=0>

<div class="col-xs-12 col-lg-10">

<ul class="nav nav-tabs">
<li class="active"><a href="weixin.php?model=send&act=list">管理</a></li>
</ul>























<TABLE WIDTH=98% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
<TR>
    <TD HEIGHT=6></TD>
  </TR>
</TABLE>
<?php if ($_smarty_tpl->tpl_vars['act']->value == "stroy") {?>
<table class="table datatable table-bordered">
					<thead>
						<tr class="success">
							<th width="120px" height="auto" class="row-hover">MSG_ID<i></i></th>
							<th width="120px" class="text-center">群发时间</th>
							<th width="100px" class="text-center">内容类型</th>
							<th class="text-center">群发内容</th>
							<th class="text-center">发送结果</th>
						</tr>
</thead>
<tbody>
<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['rec_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<tr>
<td><?php echo $_smarty_tpl->tpl_vars['rec_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['msg_id'];?>
</td>
<td class="text-center"><?php echo $_smarty_tpl->tpl_vars['rec_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['time'];?>
</td>
<td class="text-center"><?php echo $_smarty_tpl->tpl_vars['rec_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['msgtype'];?>
</td>
<td class="text-center"><pre><?php echo preg_replace('!<[^>]*?>!', ' ', $_smarty_tpl->tpl_vars['rec_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['content']);?>
</pre></td>
<td class="text-center result">
<?php if ($_smarty_tpl->tpl_vars['rec_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['result']) {
echo $_smarty_tpl->tpl_vars['rec_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['result'];?>
 <a href="weixin.php?model=send&act=result&msg_id=<?php echo $_smarty_tpl->tpl_vars['rec_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['msg_id'];?>
" class="btn btn-primary review" role="button">重新检测</a>
<?php } else { ?>
<a href="weixin.php?model=send&act=result&msg_id=<?php echo $_smarty_tpl->tpl_vars['rec_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['msg_id'];?>
" class="btn btn-primary review" role="button">查看</a>
<?php }?>
</td>
</tr>
<?php
}
}
?>
</tbody>
</table>


<?php echo '<script'; ?>
 language="javascript">
$(".review").click(function(){
$(this).addClass('disabled'); // Disables visually
$(this).html('获取中...'); // Disables visually
$(this).prop('disabled', true); // Disables visually + functionall
var mythis = $(this);
url=$(this).attr('href');
$.post(url, { content: ''},
function(data){
mythis.parent('.result').html(data);
});
return false;
});
<?php echo '</script'; ?>
>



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
"bFilter": false,
        				"oLanguage": {
								"sUrl": "zh_CN.json"
							} 
					});
} );<?php echo '</script'; ?>
>
<input name="button" type="button" class="btn btn-danger" value="返回"  onclick='javascript:history.go(-1);'>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['act']->value == "list") {?>


<div class="alert alert-danger">
注意事项：<BR />
1)：微信公众平台群发消息的人数没有限制，只能群发给粉丝，不支持群发给非订阅用户；<br />
2)：订阅号（认证用户、非认证用户）在1天只能群发1条消息（每天0点更新，次数不会累加）；<Br />
3)：服务号（认证用户、非认证用户），1个月（按自然月）内可发送4条群发消息（每月月底0点更新，次数不会累加）；<Br />
4)：公众平台群发消息目前只支持中文和英文，暂时不支持其他语言；<Br />
5)：只有<strong>用户组</strong>设置为<strong>所有用户</strong>时，该群发才会进入历史消息<Br />
6)：为保障用户体验，微信公众平台严禁恶意营销以及诱导分享朋友圈，严禁发布色情低俗、暴力血腥、政治谣言等各类违反法律法规及相关政策规定的信息。一旦发现，我们将严厉打击和处理。
</div>


<form id="defaultForm" name="create" method="post" action="weixin.php?model=send&act=step2&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
" enctype="multipart/form-data">
<input name="id" type="hidden" id="id" value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" />
<div class="panel panel-default">
<div class="panel-heading">创建群发</div>
<div class="panel-body">	

<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">用户组：</label>
<div class="col-sm-4 col-xs-12">
<select name="groupid" class="form-control" id="groupid">
<option value="-1">所有用户</option>
<?php
$__section_loop_1_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['group']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_1_total = $__section_loop_1_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_1_total !== 0) {
for ($__section_loop_1_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_1_iteration <= $__section_loop_1_total; $__section_loop_1_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<option value="<?php echo $_smarty_tpl->tpl_vars['group']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['groupid'];?>
"><?php echo $_smarty_tpl->tpl_vars['group']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['name'];?>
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
<label class="col-xs-12 col-sm-3 col-md-2 control-label">消息类型：</label>
<div class="col-sm-4 col-xs-12">
<select name="type" class="form-control" id="type">
<option value="picword">图文消息</option>  
<option value="word">文本消息</option>  
<option style="display:none;" value="voice">语音消息</option>  
<option style="display:none;" value="pic">图片消息</option>  
<option style="display:none;" value="video">视频消息</option>  
</select>
<span class="help-block"></span>
</div>
</div>



<div class="form-group clearfix" id="account" style="position:relative;">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">预览帐号：</label>
<div class="col-sm-4 col-xs-12">
<input data-rule-required="true" data-msg-required="请选择预览帐号"  id="kw" class="form-control" name="test_account" type="input" onblur="closediv();if(this.value=='') this.value=this.defaultValue" onclick="keyupdeal(event,this.value);" onkeydown="keydowndeal(event);" onkeyup="keyupdeal(event,this.value);" onfocus="if(this.value==this.defaultValue) this.value='';" autocomplete="off" /><div onmouseout="javascript:_out();" onmouseover="javascript:_over();" style="display: none; top: 154px; left: 10px;" id="search_suggest"></div>
<span class="help-block">搜索帐号，必须是已经关注公众号，并在“用户管理”中成功拉取</span>
</div>




</div>



</div>
</div>
<div class="form-group clearfix" id="account">
<input id="openid" name="openid" value="" type="hidden" />
<input type="submit" name="submit" value="下一步" class="btn btn-primary col-lg-1" />
<input type="button" name="button" value="群发历史" class="btn btn-success" onclick="location.href='weixin.php?model=send&act=stroy'" />
<input type="hidden" name="token" value="56fde7ce" />
</div>
</form>
<?php echo '<script'; ?>
 language="javascript">
$("#defaultForm").submit(function(){
kw=$("#kw").val();
htmlobj=$.ajax({url:"weixin.php?model=send&act=check&test_account="+kw,async:false});
//$("#myDiv").html(htmlobj.responseText);
if(htmlobj.responseText){
$("#openid").val(htmlobj.responseText);
}else{
alert("无效的预览帐号，请重新选择");
return false;
}
});
<?php echo '</script'; ?>
>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['act']->value == "step2") {?>




<?php if ($_smarty_tpl->tpl_vars['type']->value == "picword") {?>


<div class="alert alert-danger alert-dismissable">
注意事项：<BR />
1)：需要先在“图文消息”中建立条文，<a href="weixin.php?model=article&act=ctrl">我要发布图文</a>；<br />
2)：图文消息必须先发布后，才可以在此处群发<Br />
</div>



<div id="messageid" class="alert alert-success hide" style="position:fixed; top:0; z-index:1; width:98%;"><button type="button" class="close"  onclick="hidethis();">&times;</button><span></span></div>



<div class="row masonry-container">
<?php
$__section_loop_2_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['article_list_array']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_2_total = $__section_loop_2_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_2_total !== 0) {
for ($__section_loop_2_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_2_iteration <= $__section_loop_2_total; $__section_loop_2_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>

          <div class="col-md-4 col-sm-6 item">
		  
            <div class="thumbnail">
			
              <img src="<?php echo $_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['pic'];?>
" alt="">
              <div class="caption">
			  
                <h3><?php echo $_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'];?>
</h3>
                <p><?php echo $_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['bewrite'];?>
</p>
				<p>
				<ul>
<?php
$__section_loop2_3_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist']) ? count($_loop) : max(0, (int) $_loop));
$__section_loop2_3_total = $__section_loop2_3_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop2'] = new Smarty_Variable(array());
if ($__section_loop2_3_total !== 0) {
for ($__section_loop2_3_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] = 0; $__section_loop2_3_iteration <= $__section_loop2_3_total; $__section_loop2_3_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']++){
?>
<li><?php if ($_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['pic']) {?><img src="<?php echo $_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['pic'];?>
"><?php }
echo $_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['title'];?>
</li>
<?php
}
}
?>
				</ul>
				</p>
                <p><a href="weixin.php?model=send&act=review&id=<?php echo $_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
&media_id=<?php echo $_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['media_id'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
&groupid=<?php echo $_smarty_tpl->tpl_vars['groupid']->value;?>
&istoall=<?php echo $_smarty_tpl->tpl_vars['istoall']->value;?>
&openid=<?php echo $_smarty_tpl->tpl_vars['openid']->value;?>
" class="btn btn-primary review" role="button">测试预览</a></p>
              </div>
            </div>
          </div><!--/.item  -->
<?php
}
}
?>

</div>
<input name="button" type="button" class="btn btn-danger" value="返回"  onclick='javascript:history.go(-1);'>

<?php echo '<script'; ?>
 language="javascript">
$(".statu").click(function(){
$(this).siblings('span').children("img").removeClass('hide');
varurl=$(this).attr('href');

htmlobj=$.ajax({url:varurl,async:false});
if(htmlobj.responseText){
$(this).siblings('span').children("img").addClass('hide');
$(this).siblings('span').html(htmlobj.responseText);
}
return false;
});





messageid=$("#messageid").children("span").html();

$(".review").click(function(){

varurl=$(this).attr('href');

htmlobj=$.ajax({url:varurl,async:false});
if(htmlobj.responseText){
$("#messageid").children("span").html(htmlobj.responseText);
}else{
$("#messageid").children("span").html(messageid);
}

$('#messageid').removeClass('hide');

return false;

});


<?php echo '</script'; ?>
>

<?php }
if ($_smarty_tpl->tpl_vars['type']->value == "word") {?>
<div class="alert alert-danger alert-dismissable">
注意事项：<BR />
1)：需要先在“短语设置”中建立条文，<a href="weixin.php?model=short">我要设置短语</a>；<br />
2)：预览会先发送到测试帐号的手机微信上，效果肯定后，再进行群发<Br />
</div>
<div id="messageid" class="alert alert-success hide" style="position:fixed; top:0; z-index:1; width:98%;"><button type="button" class="close"  onclick="hidethis();">&times;</button><span></span></div>

<div class="col-sm-8">
<table width="100%" border="0" cellspacing="10" cellpadding="10">

  <tr>
    <td width="24">1.</td><td>
<select class="form-control shorter" >
<option value="">请选择</option>
<?php
$__section_loop_4_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['article_list_array']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_4_total = $__section_loop_4_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_4_total !== 0) {
for ($__section_loop_4_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_4_iteration <= $__section_loop_4_total; $__section_loop_4_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<option value="<?php echo $_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['short'];?>
"><?php echo $_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['keyer'];?>
</option>
<?php
}
}
?>
</select>
</td>
  </tr>
  
<tR><td height="12" colspan="2"></td></tR>


  <tr>
    <td width="24"></td><td>
<a href="weixin.php?model=send&act=reviewword&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
&groupid=<?php echo $_smarty_tpl->tpl_vars['groupid']->value;?>
&istoall=<?php echo $_smarty_tpl->tpl_vars['istoall']->value;?>
&openid=<?php echo $_smarty_tpl->tpl_vars['openid']->value;?>
" class="btn btn-primary review" role="button">测试预览</a>
<input name="button" type="button" class="btn btn-danger" value="返回"  onclick='javascript:history.go(-1);'>
</td>
  </tr>
</table>
</div>
<?php echo '<script'; ?>
 language="javascript">


$(".review").click(function(){
$(this).addClass('disabled'); // Disables visually
$(this).html('正在测试，请勿重复提交'); // Disables visually
$(this).prop('disabled', true); // Disables visually + functionall
var mythis = $(this);

url=$(this).attr('href');
$.post(url, { content: $("#content").html()},
   function(data){
$("#messageid").children("span").html(data);
$('#messageid').removeClass('hide');
mythis.removeClass('disabled'); // Disables visually
mythis.html('重新测试'); // Disables visually
mythis.prop('disabled', false); // Disables visually + functionall
});



return false;

});




<?php echo '</script'; ?>
>


<div class="wx_phone_preview">
<table width="94%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td height="60">&nbsp;</td>
  </tr>
  <tr>
    <td align="center" height="30" style="color:#fff; font-size:12px;">公众号名称</td>
  </tr>
  <tr>
    <td>
<div class="previcebox">
<ul>
<li class="img"><img src="images/wechat.png" /></li>
<li class="cartme"></li>
<li id="content" class="content"></li>
</ul>
</div>
	</td>
  </tr>
</table>
</div>
<?php echo '<script'; ?>
 language="javascript">
$(".shorter").change(function(){
dfvalue='';
$("#content").html('');
value=$(this).children('option:selected').val();
if(value){
if(dfvalue) dfvalue=dfvalue;
dfvalue=dfvalue+value;
}else{
}
$("#content").html(dfvalue);
}); 
<?php echo '</script'; ?>
>




<?php }
if ($_smarty_tpl->tpl_vars['type']->value == "voide") {?>c<?php }
if ($_smarty_tpl->tpl_vars['type']->value == "pic") {?>d<?php }
if ($_smarty_tpl->tpl_vars['type']->value == "video") {?>e<?php }?>


<?php }
if ($_smarty_tpl->tpl_vars['act']->value == "view") {
}?>
</div>
<?php echo '<script'; ?>
 language="javascript">
function hidethis(){
$('#messageid').addClass('hide');
}

<?php echo '</script'; ?>
>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML><?php }
}
