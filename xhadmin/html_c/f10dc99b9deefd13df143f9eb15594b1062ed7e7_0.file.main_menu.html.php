<?php
/* Smarty version 3.1.33, created on 2019-06-26 17:48:54
  from 'E:\web\kh165\adminc\skins\default\main_menu.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d133f868df001_93814121',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'f10dc99b9deefd13df143f9eb15594b1062ed7e7' => 
    array (
      0 => 'E:\\web\\kh165\\adminc\\skins\\default\\main_menu.html',
      1 => 1561542519,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5d133f868df001_93814121 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML>
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2900.2876" name=GENERATOR>
<TITLE>巨腾信息科技有限公司管理平台</TITLE>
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
<li onClick="window.top.right.right_main.location.href  = 'mobile.php?act=modall';" style="cursor:pointer; overflow:hidden;"  class="list-group-item" kw="发布电话号码"><a class="pull-right" href="mobile.php?act=modall" target="right_main"><i class="fa fa-plus"></i></a>批量操作</li>
<li onClick="window.top.right.right_main.location.href  = 'mobile.php?act=deldup';" style="cursor:pointer; overflow:hidden;"  class="list-group-item" kw="发布电话号码"><a class="pull-right" href="mobile.php?act=deldup" target="right_main"><i class="fa fa-plus"></i></a>号码去重</li>

</ul>
</div>








<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['article_dir']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>				
<div class="panel panel-default">


						<div class="panel-heading">




							<h4 class="panel-title"><?php echo $_smarty_tpl->tpl_vars['article_dir']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['cn_title'];?>
管理</h4>
<?php if ($_smarty_tpl->tpl_vars['article_dir']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist']) {?>
<a class="panel-collapse collapsed" data-toggle="collapse" href="#frame-<?php echo (isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null);?>
"><i class="fa fa-chevron-circle-down" style="margin-top:10px;"></i></a>
<?php } else { ?>
<a class="panel-collapse collapsed single" target="right_main" href="<?php echo $_smarty_tpl->tpl_vars['article_dir']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['myurl'];?>
"><i class="fa fa-chevron-circle-down" style="margin-top:10px;"></i></a>
<?php }?>

</div>
<ul class="list-group collapse in" id="frame-<?php echo (isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null);?>
">
<?php
$__section_loop2_1_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['article_dir']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist']) ? count($_loop) : max(0, (int) $_loop));
$__section_loop2_1_total = $__section_loop2_1_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop2'] = new Smarty_Variable(array());
if ($__section_loop2_1_total !== 0) {
for ($__section_loop2_1_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] = 0; $__section_loop2_1_iteration <= $__section_loop2_1_total; $__section_loop2_1_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']++){
?>
<li onClick="window.top.right.right_main.location.href  = '<?php echo $_smarty_tpl->tpl_vars['article_dir']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['myurl'];?>
';" style="cursor:pointer; overflow:hidden;"  class="list-group-item" kw="<?php echo $_smarty_tpl->tpl_vars['article_dir']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['cn_title'];?>
管理">
<a class="pull-right" href="<?php echo $_smarty_tpl->tpl_vars['article_dir']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['myurl'];?>
" target="right_main"><i class="fa fa-plus"></i></a><?php echo $_smarty_tpl->tpl_vars['article_dir']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['cn_title'];?>
管理</li>
<?php
}
}
?>
</ul>
</div>
<?php
}
}
?>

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
