<?php
/* Smarty version 3.1.33, created on 2019-07-03 10:54:12
  from '/file/wwwroot/gzjuteng.cn/adminc/weixin/skins/menu.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d1c18d48fd543_50709041',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e12237682db8689d05c30b105c70e8d54e14503d' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/weixin/skins/menu.html',
      1 => 1562055128,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:weixin/skins/menu_include.html' => 19,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5d1c18d48fd543_50709041 (Smarty_Internal_Template $_smarty_tpl) {
if ($_smarty_tpl->tpl_vars['act']->value == "view") {?>
<input name="menuid" type="hidden" value="<?php echo $_smarty_tpl->tpl_vars['menuid']->value;?>
">
<div class="row">
<div class="form-group" id="account">
<div class="col-sm-3">

<select class="form-control" name="typeselect" onChange="typeselect(this);">
<option value="">请选择类型</option>
<option value="dir">目录</option>
<option value="article">文章</option>
</select>
</div>

<div class="col-sm-9 hide" id="boxdir">
<select name="did"  class="form-control" id="did">
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['did'] == 0) {?>selected<?php }?>>根目录</option>                  
<?php echo $_smarty_tpl->tpl_vars['product_dir_top']->value;?>

</select>
</div>
</div>
<Br><Br>
<div class="form-group hide"  id="articledir" >
<div class="col-sm-12" style="position:relative;">
<input id="kw" name="keyword" class="form-control" placeholder="搜索文章" onBlur="closediv();if(this.value=='') this.value=this.defaultValue" onClick="keyupdeal(event,this.value);" onKeyDown="keydowndeal(event);" onKeyUp="keyupdeal(event,this.value);" onFocus="if(this.value==this.defaultValue) this.value='';" autocomplete="off" ><div onMouseOut="javascript:_out();" onMouseOver="javascript:_over();" style="display: none; top: 154px; left: 100px;" id="search_suggest"></div>
</div>
<input id="acleid" type="hidden" value="">
</div>
</div>


<?php } elseif ($_smarty_tpl->tpl_vars['act']->value == "click") {?>
<input name="menuid" type="hidden" value="<?php echo $_smarty_tpl->tpl_vars['menuid']->value;?>
">
<div class="row">
<div class="form-group" id="account">
<div class="col-sm-3">

<select class="form-control" name="typeselect" onChange="typeselect(this);">
<option value="">请选择类型</option>
<option value="tuwen">图文</option>
<option value="short">短语</option>
</select>
</div>

<div class="col-sm-9 hide" id="boxtuwen">
<select name="did"  class="form-control" id="did">
<option>请选择封面</option>                  
<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['weixin_article_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<option value="<?php echo $_smarty_tpl->tpl_vars['weixin_article_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['weixin_article_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'];?>
</option>
<?php
}
}
?>
</select>
</div>



<div class="col-sm-9 hide" id="boxshort">
<select name="shortid"  class="form-control" id="shortid">
<option>请选择短语</option>                  
<?php
$__section_loop_1_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['short_article_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_1_total = $__section_loop_1_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_1_total !== 0) {
for ($__section_loop_1_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_1_iteration <= $__section_loop_1_total; $__section_loop_1_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<option value="<?php echo $_smarty_tpl->tpl_vars['short_article_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['short_article_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['keyer'];?>
</option>
<?php
}
}
?>
</select>
</div>



</div>


</div>


<?php } else { ?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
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
<?php echo '<script'; ?>
 language="javascript" src="js/suggestart.js"><?php echo '</script'; ?>
>
</HEAD>
<BODY BGCOLOR=#FFFFFF LEFTMARGIN=0 TOPMARGIN=0>
<div class="col-xs-12 col-lg-10">
<TABLE WIDTH=98% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
<TR>
    <TD HEIGHT=6></TD>
  </TR>
</TABLE>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "list") {?>



<!-- Button trigger modal -->
<!-- Modal -->

<div style="display: none;z-index:1050;position:fixed;width:90%;" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document" style="width:100%;">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">菜单设置 - <span id="comname"></span> - <span id="comtype"></span></h4>
      </div>
      <div class="modal-body" id="comhtml">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">关闭</button>
        <button type="button" class="btn btn-primary" onClick="save(this);" data-dismiss="modal">保存</button>
      </div>
    </div>
  </div>
</div>




<div id="messageid" class="alert alert-success" style=" azimuth:center;position:fixed; bottom:0; z-index:1; width:98%;">
<a class="btn btn-success pubut" href="weixin.php?model=menu&act=public"><i class="fa fa-plane"></i> 点击发布</a>
发布前，请确认已经进行了保存操作
<a class="btn btn-primary pull-right savebut" href="weixin.php?model=menu&act=save"><i class="fa fa-save"></i> 保存设置</a>
</div>





<div class="alert alert-danger">
注意事项：<BR />
1)：完成设置后，需要点击“发布”才可以更新到公众号上；<br />
2)：如果设置了二级菜单，则所属一级菜单中的“动作”、“菜单内容”所设置内容失效；<Br />
3)：自定义菜单最多包括3个一级菜单，每个一级菜单最多包含5个二级菜单；<Br />
4)：一级菜单最多4个汉字，二级菜单最多7个汉字，多出来的部分将会以“...”代替；<Br />
5)：创建自定义菜单后，由于微信客户端缓存，需要24小时微信客户端才会展现出来。测试时可以尝试取消关注公众账号后再次关注，则可以看到创建后的效果。<Br />
</div>



<div class="cleatfix">



<form id="weixinform" method="post" action="weixin.php?model=menu&act=save">

<div class="panel panel-default">
		<div class="panel-body table-responsive">
		<table class="table table-hover" border="0">
			<thead>
				<tr>
					<th style="width:20%; text-align:center;">菜单名称</th>
					<th style="width:15%;">动作</th>
					<th style="width:55%; text-align:center;">菜单内容</th>
					<th class="text-right" style="width:10%; text-align:center">操作</th>
				</tr>
			</thead>
			
			<tbody>
<tr><td colspan="4">以下设置第一级菜单 (注：可以单独设置顶级栏目，但不可以只设置二级栏目，而忽略其顶级)</td></tr>
<?php $_smarty_tpl->_subTemplateRender("file:weixin/skins/menu_include.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('id'=>1,'attr'=>$_smarty_tpl->tpl_vars['edit1']->value), 0, false);
$_smarty_tpl->_subTemplateRender("file:weixin/skins/menu_include.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('submenu'=>1,'id'=>2,'attr'=>$_smarty_tpl->tpl_vars['edit2']->value), 0, true);
$_smarty_tpl->_subTemplateRender("file:weixin/skins/menu_include.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('submenu'=>1,'id'=>3,'attr'=>$_smarty_tpl->tpl_vars['edit3']->value), 0, true);
$_smarty_tpl->_subTemplateRender("file:weixin/skins/menu_include.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('submenu'=>1,'id'=>4,'attr'=>$_smarty_tpl->tpl_vars['edit4']->value), 0, true);
$_smarty_tpl->_subTemplateRender("file:weixin/skins/menu_include.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('submenu'=>1,'id'=>5,'attr'=>$_smarty_tpl->tpl_vars['edit5']->value), 0, true);
$_smarty_tpl->_subTemplateRender("file:weixin/skins/menu_include.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('submenu'=>1,'id'=>6,'attr'=>$_smarty_tpl->tpl_vars['edit6']->value), 0, true);
?>

<tr><td colspan="4">以下设置第二级菜单 (注：可以单独设置顶级栏目，但不可以只设置二级栏目，而忽略其顶级)</td></tr>

<?php $_smarty_tpl->_subTemplateRender("file:weixin/skins/menu_include.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('id'=>7,'attr'=>$_smarty_tpl->tpl_vars['edit7']->value), 0, true);
$_smarty_tpl->_subTemplateRender("file:weixin/skins/menu_include.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('submenu'=>1,'id'=>8,'attr'=>$_smarty_tpl->tpl_vars['edit8']->value), 0, true);
$_smarty_tpl->_subTemplateRender("file:weixin/skins/menu_include.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('submenu'=>1,'id'=>9,'attr'=>$_smarty_tpl->tpl_vars['edit9']->value), 0, true);
$_smarty_tpl->_subTemplateRender("file:weixin/skins/menu_include.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('submenu'=>1,'id'=>10,'attr'=>$_smarty_tpl->tpl_vars['edit10']->value), 0, true);
$_smarty_tpl->_subTemplateRender("file:weixin/skins/menu_include.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('submenu'=>1,'id'=>11,'attr'=>$_smarty_tpl->tpl_vars['edit11']->value), 0, true);
$_smarty_tpl->_subTemplateRender("file:weixin/skins/menu_include.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('submenu'=>1,'id'=>12,'attr'=>$_smarty_tpl->tpl_vars['edit12']->value), 0, true);
?>
<tr><td colspan="4">以下设置第三级菜单 (注：可以单独设置顶级栏目，但不可以只设置二级栏目，而忽略其顶级)</td></tr>

<?php $_smarty_tpl->_subTemplateRender("file:weixin/skins/menu_include.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('id'=>13,'attr'=>$_smarty_tpl->tpl_vars['edit13']->value), 0, true);
$_smarty_tpl->_subTemplateRender("file:weixin/skins/menu_include.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('submenu'=>1,'id'=>14,'attr'=>$_smarty_tpl->tpl_vars['edit14']->value), 0, true);
$_smarty_tpl->_subTemplateRender("file:weixin/skins/menu_include.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('submenu'=>1,'id'=>15,'attr'=>$_smarty_tpl->tpl_vars['edit15']->value), 0, true);
$_smarty_tpl->_subTemplateRender("file:weixin/skins/menu_include.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('submenu'=>1,'id'=>16,'attr'=>$_smarty_tpl->tpl_vars['edit16']->value), 0, true);
$_smarty_tpl->_subTemplateRender("file:weixin/skins/menu_include.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('submenu'=>1,'id'=>17,'attr'=>$_smarty_tpl->tpl_vars['edit17']->value), 0, true);
$_smarty_tpl->_subTemplateRender("file:weixin/skins/menu_include.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('submenu'=>1,'id'=>18,'attr'=>$_smarty_tpl->tpl_vars['edit18']->value), 0, true);
?>

<tr><td colspan="4">粉丝关注时默认显示的内容</td></tr>

<?php $_smarty_tpl->_subTemplateRender("file:weixin/skins/menu_include.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('id'=>19,'attr'=>$_smarty_tpl->tpl_vars['edit19']->value,'defaultitle'=>'关注欢迎词'), 0, true);
?>


</tbody></table>							
</div></div>
</form>		
</div>
<p>&nbsp;</p><p>&nbsp;</p>




<?php echo '<script'; ?>
 language="javascript">
$(".add_project").click(function(){
rel=$(this).attr('rel');
namebox='name_'+rel;
namevalue=$("input[name="+namebox+"]").val();
if(namevalue==''){
alert('未设置菜单名称，无法进行下一步');
return;
}
selectbox='event_'+rel;
selectvalue=$("select[name="+selectbox+"]").find("option:selected").val();
selecttext=$("select[name="+selectbox+"]").find("option:selected").text();
if(selectvalue==''){
alert('未设置动作，无法进行下一步');
return;
}
$("#comname").html(namevalue);
$("#comtype").html(selecttext+"模式");
var htmlObj = $.ajax({url:"weixin.php?model=menu&menuid="+rel+"&act="+selectvalue,async:false});
$("#comhtml").html(htmlObj.responseText);
$("#myModal").modal("show");
});




$(".reset_project").click(function(){
rel=$(this).attr('rel');
namebox='name_'+rel;
$("input[name="+namebox+"]").val('');
selectbox='event_'+rel;
$("select[name="+selectbox+"] option:first").prop("selected", 'selected');
$("#content_"+rel).html('');

type='type_'+rel;
$("input[name="+type+"]").val('');
inner_id='inner_id_'+rel;
$("input[name="+inner_id+"]").val('');


});
<?php echo '</script'; ?>
>


<?php echo '<script'; ?>
 language="javascript">
function typeselect(obj){
typevalue=$(obj).find("option:selected").val();

if(typevalue==''){
$("#boxdir").addClass('hide');
$("#articledir").addClass('hide');
}

if(typevalue=='dir'){
$("#boxdir").removeClass('hide');
$("#articledir").addClass('hide');
}
if(typevalue=='article'){
$("#articledir").removeClass('hide');
$("#boxdir").addClass('hide');
}



if(typevalue=='tuwen'){
$("#boxtuwen").removeClass('hide');
$("#boxshort").addClass('hide');
}


if(typevalue=='short'){
$("#boxshort").removeClass('hide');
$("#boxtuwen").addClass('hide');
}






}
<?php echo '</script'; ?>
>


<?php echo '<script'; ?>
 language="javascript">
function save(obj){


typeselectid=$(obj).parent().siblings("#comhtml").find("select[name='typeselect'] option:selected").val();
if(typeselectid=='') return;

if(typeselectid=="dir" || typeselectid=="tuwen"){
did=$(obj).parent().siblings("#comhtml").find("select[name='did'] option:selected").val();
}


if(typeselectid=="short"){
did=$(obj).parent().siblings("#comhtml").find("select[name='shortid'] option:selected").val();
}




if(typeselectid=="article"){
did=$(obj).parent().siblings("#comhtml").find("#acleid").val();
}
if(Number(did)>0){
menuid=$(obj).parent().siblings("#comhtml").find("input[name='menuid']").val();
$("input[name=type_"+menuid+"]").val("");
$("input[name=inner_id_"+menuid+"]").val("");
$("input[name=type_"+menuid+"]").val(typeselectid);
$("input[name=inner_id_"+menuid+"]").val(did);
var htmlObj = $.ajax({url:"weixin.php?model=menu&type="+typeselectid+"&id="+did+"&act=response",async:false});
$("#content_"+menuid).html(htmlObj.responseText);
}
}
<?php echo '</script'; ?>
>




<?php echo '<script'; ?>
 language="javascript">
$(".savebut").click(function(){
$(this).addClass('disabled'); // Disables visually
$(this).html('正在保存中...'); // Disables visually
$(this).prop('disabled', true); // Disables visually + functionall
$("#weixinform").submit();
return false;
});

$(".pubut").click(function(){
$(this).addClass('disabled'); // Disables visually
$(this).html('正在发布中...'); // Disables visually
$(this).prop('disabled', true); // Disables visually + functionall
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
        				"oLanguage": {
								"sUrl": "zh_CN.json"
							} 
					});
} );


$('#myModal').modal('hide');


<?php echo '</script'; ?>
>


		
<?php }?>

</div>

<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML>
<?php }
}
}
