<?php
/* Smarty version 3.1.33, created on 2020-05-20 14:53:07
  from '/wwwroot/xuanhao.com/xhadmin/skins/default/main.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ec4d3d3842305_38251058',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '857732351c5fff2b9f4b9e7812b70c67aff340a5' => 
    array (
      0 => '/wwwroot/xuanhao.com/xhadmin/skins/default/main.html',
      1 => 1589768488,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5ec4d3d3842305_38251058 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/wwwroot/xuanhao.com/include/colib/plugins/function.cycle.php','function'=>'smarty_function_cycle',),));
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<TITLE>管理平台</TITLE>
<?php echo '<script'; ?>
 language="javascript">diret=true;<?php echo '</script'; ?>
>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</HEAD>


<body>
<div id="navbar" class="navbar navbar-inverse navbar-static-top" role="navigation" style="position:static;">
<div class="container-fluid">
<ul class="nav navbar-nav">
<li class="active"><a href="main.php" target="_top"><i class="fa fa-reply-all"></i>后台首页</a></li>
<li class="dropdown hide quick">
<a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-cogs fa-fw"></i> 快捷导航 <b class="caret"></b></a>
<ul class="dropdown-menu menu-top">			
<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['article_dir']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
if ($_smarty_tpl->tpl_vars['article_dir']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist']) {?>
<li class="dropdown-submenu">
<a tabindex="-1" href="<?php echo $_smarty_tpl->tpl_vars['article_dir']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['myurl'];?>
"  target="right_main"><?php echo $_smarty_tpl->tpl_vars['article_dir']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['cn_title'];?>
</a>
<ul class="dropdown-menu">
<?php
$__section_loop2_1_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['article_dir']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist']) ? count($_loop) : max(0, (int) $_loop));
$__section_loop2_1_total = $__section_loop2_1_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop2'] = new Smarty_Variable(array());
if ($__section_loop2_1_total !== 0) {
for ($__section_loop2_1_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] = 0; $__section_loop2_1_iteration <= $__section_loop2_1_total; $__section_loop2_1_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']++){
?>
<li><a tabindex="-1" href="<?php echo $_smarty_tpl->tpl_vars['article_dir']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['myurl'];?>
"  target="right_main"><?php echo $_smarty_tpl->tpl_vars['article_dir']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['cn_title'];?>
</a></li>
<?php
}
}
?>
</ul>
</li>
<?php } else { ?>
<li><a href="<?php echo $_smarty_tpl->tpl_vars['article_dir']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['myurl'];?>
"><?php echo $_smarty_tpl->tpl_vars['article_dir']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['cn_title'];?>
</a></li>
<?php }
}
}
?>
</ul>
</li>


<li class="dropdown hide quick" id="shortmob">
<a href="javascript" data-toggle="modal" data-target="#myModal"><i class="fa fa-cogs fa-fw"></i> 号码管理</a>

</li>


<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" 
						aria-hidden="true">×
				</button>
				<h4 class="modal-title" id="myModalLabel">
					号码管理
				</h4>
			</div>
			<div class="modal-body" id="modal-body">
			<div class="container"><div class="row"><div class="col-xs-6" id="phoneli"></div> <div class="col-xs-6" id="orderli"></div></div></div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" 
						data-dismiss="modal">关闭
				</button>
				
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>




<li><a target="right_main" href="setup.php?act=setup"><i class="fa fa-cog"></i>基础设置</a></li>


<?php if ($_smarty_tpl->tpl_vars['form_list']->value) {?>
<li class="dropdown">
<a href="javascript:;" class="dropdown-toggle" data-toggle="dropdown" style="display:block; max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; "><i class="fa fa-group"></i>表单管理 <b class="caret"></b></a>
<ul class="dropdown-menu menu-top">
<?php
$__section_loop_2_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['form_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_2_total = $__section_loop_2_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_2_total !== 0) {
for ($__section_loop_2_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_2_iteration <= $__section_loop_2_total; $__section_loop_2_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<li><a href="form.php?action=list&fid=<?php echo $_smarty_tpl->tpl_vars['form_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['fid'];?>
"  target="right_main"><i class="fa <?php echo smarty_function_cycle(array('values'=>"fa-weixin,fa-cogs,fa-mobile,fa-fw"),$_smarty_tpl);?>
 fa-fw"></i> <?php echo $_smarty_tpl->tpl_vars['form_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['cn_fname'];?>
</a></li>
<?php
}
}
?>
</ul>
</li>
<?php }?>



<li class="dropdown">
<a href="javascript:;" class="dropdown-toggle" data-toggle="dropdown" style="display:block; max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; "><i class="fa fa-group"></i>开发中心 <b class="caret"></b></a>
<ul class="dropdown-menu menu-top">
<li><a href="product_dir.php?act=list" target="right_main"><i class="fa fa-weixin fa-fw"></i> 目录管理</a></li>
<li><a href="language.php?act=list" target="right_main"><i class="fa fa-cogs fa-fw"></i> 语言字目</a></li>
<li><a href="extend.php?act=list" target="right_main"><i class="fa fa-mobile fa-fw"></i> 字段扩展</a></li>
<li class="dropdown-submenu"><a href="javascript:;"><i class="fa fa-cog"></i> 浏览器下载</a>
<ul class="dropdown-menu">
<li><a href="http://www.020jt.com/360se8_8.1.1.122_XiaZaiBa.exe" target="_blank"><i class="fa fa-cogs fa-fw"></i> 360浏览器(极速)</a></li>
<li><a href="http://www.020jt.com/FirefoxPortable.rar" target="_blank"><i class="fa fa-mobile fa-fw"></i> 火狐浏览器</a></li>
<li><a href="javascript:alert('请通过WINDOW系统升级安装');"><i class="fa fa-life-bouy fa-fw"></i> IE9+</a></li>
</ul>
</li>




<?php if ($_smarty_tpl->tpl_vars['setup']->value['phone']) {?>
<li><a href="phone.php?act=setup" target="right_main"><i class="fa fa-life-bouy fa-fw"></i> 手机设置</a></li>
<?php }?>
</ul>
</li>




<li class="dropdown">
<a href="weixin.php?" target="right_main"><i class="fa fa-weixin"></i> 微信公众号 <b class="caret"></b></a>
<ul class="dropdown-menu menu-top">
<li><a tabindex="-1" href="weixin.php?model=setup" target="right_main">绑定设置</a></li>
<li><a tabindex="-1" href="weixin.php?model=menu"  target="right_main">自定义菜单</a></li>
<li><a tabindex="-1" href="share.php?act=list"  target="right_main">微信分享</a></li>
<li role="separator" class="divider"></li>
<li><a tabindex="-1" href="weixin.php?model=short"  target="right_main">短语设置</a></li>
<li><a tabindex="-1" href="weixin.php?model=article"  target="right_main">图文消息</a></li>
<li role="separator" class="divider"></li>
<li><a tabindex="-1" href="weixin.php?model=group"  target="right_main">分组管理</a></li>
<li><a tabindex="-1" href="weixin.php?model=user"  target="right_main">用户管理</a></li>
<li><a tabindex="-1" href="weixin.php?model=count"  target="right_main">用户统计</a></li>
<li role="separator" class="divider"></li>
<li class="dropdown-submenu"><a href="weixin.php?model=stat" target="right_main">微信支付</a>
<ul class="dropdown-menu">
<li><a href="weixin.php?model=wxpay" target="right_main">接口设置</a></li>
<li><a href="weixin.php?model=goods" target="right_main">商品支付</a></li>
<li><a href="weixin.php?model=order" target="right_main">订单支付</a></li>
<li><a href="weixin.php?model=returnback" target="right_main">退款操作</a></li>
<li><a href="weixin.php?model=dlfax" target="right_main">下载对帐单</a></li>
</ul>
</li>
<li role="separator" class="divider"></li>
<li><a tabindex="-1" href="weixin.php?model=send"  target="right_main">群发功能</a></li>
<li><a tabindex="-1" href="weixin.php?model=service"  target="right_main">客服设置</a></li>
<li><a tabindex="-1" href="weixin.php?model=pic"  target="_blank">公众号二维码</a></li>
</ul>
</li>

<li><a target="right_main" href="baidu.php?act=setup"><i class="fa fa-cog"></i>移动网页加速</a></li>
<li><a href="save.php?act=setup" target="right_main"><i class="fa fa-umbrella fa-fw"></i> 防护功能</a></li>
<li><a target="right_main" href="online.php?act=list"><i class="fa fa-comment"></i>在线客服</a></li>
<li class="dropdown"><a href="javascript:;" target="right_main"><i class="fa fa-phone"></i>流量统计 <b class="caret"></b></a>
<ul class="dropdown-menu menu-top">
<li><a tabindex="-1" href="twatch.php" target="right_main">功能设置</a></li>
<li><a tabindex="-1" href="/twatch/" target="right_main">通用统计</a></li>
<li><a tabindex="-1" href="/twatch/latest.php" target="right_main">最近访客</a></li>
</ul></li>
<li><a href="contact.php?act=list" target="right_main"><i class="fa fa-life-bouy"></i>首页横幅</a></li>
<li><a target="right_main" href="manager.php?act=list"><i class="fa fa-umbrella"></i>帐号中心</a></li>				
<li><a href="link.php?act=list" target="right_main"><i class="fa fa-mobile"></i> 友情链接</a></li>
<li><a target="_self" href="javascript:;;" onclick="image_manager();"><i class="fa fa-cog"></i>资源管理器</a></li>
<li><a href="payment.php" target="right_main"><i class="fa fa-life-bouy"></i>支付设置</a></li>
<li><a href="records.php" target="right_main"><i class="fa fa-life-bouy"></i>登陆记录</a></li>
<li><a href="tools/backup.php" target="right_main"><i class="fa fa-comment"></i>数据备份</a></li>
<li><a href="index.php?act=logout" target="_top"><i class="fa fa-suitcase"></i>退出系统</a></li>
</ul>						
</div>
</div>
<?php echo '<script'; ?>
 src="resource/js/jquery.messager.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 language="javascript">
function closer(){
$("#message_close").trigger("click");
}
function seorder(num){
		$.messager.show('新订单提醒', '你有'+num+'份新订单，点击<a onclick="closer();" target="right_main" href="weixin.php?model=order&product_id=-1&viewnew=1">这里查看</a>');
}
<?php if ($_smarty_tpl->tpl_vars['counter']->value > 0) {?>
seorder(<?php echo $_smarty_tpl->tpl_vars['counter']->value;?>
);
<?php }?>



function image_manager() {
CKFinder.popup( {
		chooseFiles: true,
		width: 800,
		height: 600,
		
});
}
<?php echo '</script'; ?>
>
<table width="96%" align="center" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td colspan="2">

</td>
  </tr>
  <tr>
    <td id="hidethis" width="280"><iFRAME name="leftmenu" id="leftmenu" src="main_ipanel.php" frameBorder="0" width="250"></iFRAME></td>
    <td><iFRAME name="right" id="right" src="main_right.php" frameBorder="0" width="100%"></iFRAME></td>
  </tr>
</table>
<?php echo '<script'; ?>
 language="javascript">
function rezicemenu(){
$("#leftmenu").height($(window).height()-$("#navbar").height()-30);
$("#right").height($(window).height()-$("#navbar").height()-30);
if($(window).width()<=1024){
$("#hidethis").hide();
$(".quick").removeClass("hide");
}else{
$("#hidethis").show();
$(".quick").addClass("hide");
}
}
rezicemenu();
$(window).resize(function() {rezicemenu();});
<?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 language="javascript">
$().ready(function() {
// alert($("#leftmenu").contents().find("body"));

//alert($(window.frames["leftmenu"].frames["menu"].document).find("#frame").html());
//var menu=leftmenu.frames["menu"].document;
//alert(menu.find("body").html());
//$("#leftmenu").contents().find("frame[name='menu']").contents.find("a").bind("click",function(){
//    window.open($(this).attr("href")+"&username="+username+"&password="+pwd);
//    return false;
//})

// $(".dropdown-menu").find("a").on("click",function(e){
//   $(this).parent().parent().css("display","none");
// });
//
//
//
//
//$('.dropdown').hover(function(){
//   $(this).children(".dropdown-menu").css("display","block");
//},function(){
//   $(this).children(".dropdown-menu").css("display","none");
//})




});



//alert($("#leftmenu").contents().find("frame[name='theName']").find("#frame").html());    
<?php echo '</script'; ?>
>

<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
echo '<script'; ?>
 language="javascript" src="http://www.020jt.com/monitor/index.php"><?php echo '</script'; ?>
>
</body>
</HTML><?php }
}
