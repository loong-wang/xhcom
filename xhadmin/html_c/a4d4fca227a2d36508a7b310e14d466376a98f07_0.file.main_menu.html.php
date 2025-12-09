<?php
/* Smarty version 3.1.33, created on 2019-08-02 17:22:15
  from '/www/wwwroot/zblhao/adminc/skins/default/main_menu.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d4400c743d903_89571530',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a4d4fca227a2d36508a7b310e14d466376a98f07' => 
    array (
      0 => '/www/wwwroot/zblhao/adminc/skins/default/main_menu.html',
      1 => 1564737727,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5d4400c743d903_89571530 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML>
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2900.2876" name=GENERATOR>
<TITLE>管理平台</TITLE>
<?php echo '<script'; ?>
 language="javascript">diret=true;<?php echo '</script'; ?>
>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</HEAD>
<BODY>



<div class="container-fluid">
				<div class="row">
<div class="col-xs-12 col-sm-3 col-lg-2 big-menu">




<div class="panel panel-default">


						<div class="panel-heading">
<h4 class="panel-title">号码管理</h4>
<a class="panel-collapse collapsed" data-toggle="collapse" href="#frame"><i class="fa fa-chevron-circle-down" style="margin-top:10px;"></i></a>
</div>
<ul class="list-group collapse in" id="frame">
<li onClick="window.top.right.right_main.location.href  = 'mobile.php?act=dopost';" style="cursor:pointer; overflow:hidden;"  class="list-group-item" kw="发布电话号码"><a class="pull-right" href="mobile.php?act=dopost" target="right_main"><i class="fa fa-plus"></i></a>发布电话号码</li>
<li onClick="window.top.right.right_main.location.href  = 'mobile.php?act=excle';" style="cursor:pointer; overflow:hidden;"  class="list-group-item" kw="发布电话号码"><a class="pull-right" href="mobile.php?act=excle" target="right_main"><i class="fa fa-plus"></i></a>导入电话号码</li>
<li onClick="window.top.right.right_main.location.href  = 'mobile.php?act=list';" style="cursor:pointer; overflow:hidden;"  class="list-group-item" kw="发布电话号码"><a class="pull-right" href="mobile.php?act=list" target="right_main"><i class="fa fa-plus"></i></a>号码管理</li>
<li onClick="window.top.right.right_main.location.href  = 'mobile.php?act=apilist';" style="cursor:pointer; overflow:hidden;"  class="list-group-item" kw="发布电话号码"><a class="pull-right" href="mobile.php?act=apilist" target="right_main"><i class="fa fa-plus"></i></a>计算运属</li>
<li onClick="window.top.right.right_main.location.href  = 'mobile.php?act=records';" style="cursor:pointer; overflow:hidden;"  class="list-group-item" kw="发布电话号码"><a class="pull-right" href="mobile.php?act=records" target="right_main"><i class="fa fa-plus"></i></a>上传日志</li>
<li onClick="window.top.right.right_main.location.href  = 'mobile.php?act=areacount';" style="cursor:pointer; overflow:hidden;"  class="list-group-item" kw="发布电话号码"><a class="pull-right" href="mobile.php?act=areacount" target="right_main"><i class="fa fa-plus"></i></a>地区统计</li>
<li onClick="window.top.right.right_main.location.href  = 'mobile.php?act=modall';" style="cursor:pointer; overflow:hidden;"  class="list-group-item" kw="发布电话号码"><a class="pull-right" href="mobile.php?act=modall" target="right_main"><i class="fa fa-plus"></i></a>批量操作</li>
<li onClick="window.top.right.right_main.location.href  = 'mobile.php?act=priceset';" style="cursor:pointer; overflow:hidden;"  class="list-group-item" kw="发布电话号码"><a class="pull-right" href="mobile.php?act=priceset" target="right_main"><i class="fa fa-plus"></i></a>自动加价</li>
<li onClick="window.top.right.right_main.location.href  = 'mobile.php?act=deldup';" style="cursor:pointer; overflow:hidden;"  class="list-group-item" kw="发布电话号码"><a class="pull-right" href="mobile.php?act=deldup" target="right_main"><i class="fa fa-plus"></i></a>号码去重</li>
<li onClick="window.top.right.right_main.location.href  = 'mobile.php?act=supplyin';" style="cursor:pointer; overflow:hidden;"  class="list-group-item" kw="发布电话号码"><a class="pull-right" href="mobile.php?act=supplyin" target="right_main"><i class="fa fa-plus"></i></a>供应商刷新</li>
</ul>
</div>







</div></div></div>

<?php echo '<script'; ?>
 language="javascript">
$(".list-group-item").click(function(){
$(".list-group-item").each(function(){
$(this).removeClass("active");
});
$(this).addClass("active");
});

$(".single").click(function(){
$(".list-group-item").each(function(){
$(this).removeClass("active");
});
});

<?php echo '</script'; ?>
>

<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
								
								
			
								


</BODY>
</HTML><?php }
}
