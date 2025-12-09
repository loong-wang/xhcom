<?php /* Smarty version 2.6.16, created on 2017-06-17 16:15:39
         compiled from skins/default/main.html */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('function', 'cycle', 'skins/default/main.html', 47, false),)), $this); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<TITLE>巨腾信息科技有限公司管理平台</TITLE>
<script language="javascript">diret=true;</script>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "skins/default/script.html", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
</HEAD>


<body>
<div id="navbar" class="navbar navbar-inverse navbar-static-top" role="navigation" style="position:static;">
<div class="container-fluid">
<ul class="nav navbar-nav">
<li class="active"><a href="main.php" target="_top"><i class="fa fa-reply-all"></i>后台首页</a></li>
<li class="dropdown hide" id="quick">
<a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-cogs fa-fw"></i> 快捷导航 <b class="caret"></b></a>
<ul class="dropdown-menu menu-top">			
<?php unset($this->_sections['loop']);
$this->_sections['loop']['name'] = 'loop';
$this->_sections['loop']['loop'] = is_array($_loop=$this->_tpl_vars['article_dir']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['loop']['show'] = true;
$this->_sections['loop']['max'] = $this->_sections['loop']['loop'];
$this->_sections['loop']['step'] = 1;
$this->_sections['loop']['start'] = $this->_sections['loop']['step'] > 0 ? 0 : $this->_sections['loop']['loop']-1;
if ($this->_sections['loop']['show']) {
    $this->_sections['loop']['total'] = $this->_sections['loop']['loop'];
    if ($this->_sections['loop']['total'] == 0)
        $this->_sections['loop']['show'] = false;
} else
    $this->_sections['loop']['total'] = 0;
if ($this->_sections['loop']['show']):

            for ($this->_sections['loop']['index'] = $this->_sections['loop']['start'], $this->_sections['loop']['iteration'] = 1;
                 $this->_sections['loop']['iteration'] <= $this->_sections['loop']['total'];
                 $this->_sections['loop']['index'] += $this->_sections['loop']['step'], $this->_sections['loop']['iteration']++):
$this->_sections['loop']['rownum'] = $this->_sections['loop']['iteration'];
$this->_sections['loop']['index_prev'] = $this->_sections['loop']['index'] - $this->_sections['loop']['step'];
$this->_sections['loop']['index_next'] = $this->_sections['loop']['index'] + $this->_sections['loop']['step'];
$this->_sections['loop']['first']      = ($this->_sections['loop']['iteration'] == 1);
$this->_sections['loop']['last']       = ($this->_sections['loop']['iteration'] == $this->_sections['loop']['total']);
?>
<?php if ($this->_tpl_vars['article_dir'][$this->_sections['loop']['index']]['dlist']): ?>
<li class="dropdown-submenu">
<a tabindex="-1" href="<?php echo $this->_tpl_vars['article_dir'][$this->_sections['loop']['index']]['myurl']; ?>
"  target="right_main"><?php echo $this->_tpl_vars['article_dir'][$this->_sections['loop']['index']]['cn_title']; ?>
</a>
<ul class="dropdown-menu">
<?php unset($this->_sections['loop2']);
$this->_sections['loop2']['name'] = 'loop2';
$this->_sections['loop2']['loop'] = is_array($_loop=$this->_tpl_vars['article_dir'][$this->_sections['loop']['index']]['dlist']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['loop2']['show'] = true;
$this->_sections['loop2']['max'] = $this->_sections['loop2']['loop'];
$this->_sections['loop2']['step'] = 1;
$this->_sections['loop2']['start'] = $this->_sections['loop2']['step'] > 0 ? 0 : $this->_sections['loop2']['loop']-1;
if ($this->_sections['loop2']['show']) {
    $this->_sections['loop2']['total'] = $this->_sections['loop2']['loop'];
    if ($this->_sections['loop2']['total'] == 0)
        $this->_sections['loop2']['show'] = false;
} else
    $this->_sections['loop2']['total'] = 0;
if ($this->_sections['loop2']['show']):

            for ($this->_sections['loop2']['index'] = $this->_sections['loop2']['start'], $this->_sections['loop2']['iteration'] = 1;
                 $this->_sections['loop2']['iteration'] <= $this->_sections['loop2']['total'];
                 $this->_sections['loop2']['index'] += $this->_sections['loop2']['step'], $this->_sections['loop2']['iteration']++):
$this->_sections['loop2']['rownum'] = $this->_sections['loop2']['iteration'];
$this->_sections['loop2']['index_prev'] = $this->_sections['loop2']['index'] - $this->_sections['loop2']['step'];
$this->_sections['loop2']['index_next'] = $this->_sections['loop2']['index'] + $this->_sections['loop2']['step'];
$this->_sections['loop2']['first']      = ($this->_sections['loop2']['iteration'] == 1);
$this->_sections['loop2']['last']       = ($this->_sections['loop2']['iteration'] == $this->_sections['loop2']['total']);
?>
<li><a tabindex="-1" href="<?php echo $this->_tpl_vars['article_dir'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['myurl']; ?>
"  target="right_main"><?php echo $this->_tpl_vars['article_dir'][$this->_sections['loop']['index']]['dlist'][$this->_sections['loop2']['index']]['cn_title']; ?>
</a></li>
<?php endfor; endif; ?>
</ul>
</li>
<?php else: ?>
<li><a href="<?php echo $this->_tpl_vars['article_dir'][$this->_sections['loop']['index']]['myurl']; ?>
"><?php echo $this->_tpl_vars['article_dir'][$this->_sections['loop']['index']]['cn_title']; ?>
</a></li>
<?php endif; ?>
<?php endfor; endif; ?>
</ul>
</li>




<li><a target="right_main" href="setup.php?act=setup"><i class="fa fa-cog"></i>基础设置</a></li>


<?php if ($this->_tpl_vars['form_list']): ?>
<li class="dropdown">
<a href="javascript:;" class="dropdown-toggle" data-toggle="dropdown" style="display:block; max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; "><i class="fa fa-group"></i>表单管理 <b class="caret"></b></a>
<ul class="dropdown-menu menu-top">
<?php unset($this->_sections['loop']);
$this->_sections['loop']['name'] = 'loop';
$this->_sections['loop']['loop'] = is_array($_loop=$this->_tpl_vars['form_list']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['loop']['show'] = true;
$this->_sections['loop']['max'] = $this->_sections['loop']['loop'];
$this->_sections['loop']['step'] = 1;
$this->_sections['loop']['start'] = $this->_sections['loop']['step'] > 0 ? 0 : $this->_sections['loop']['loop']-1;
if ($this->_sections['loop']['show']) {
    $this->_sections['loop']['total'] = $this->_sections['loop']['loop'];
    if ($this->_sections['loop']['total'] == 0)
        $this->_sections['loop']['show'] = false;
} else
    $this->_sections['loop']['total'] = 0;
if ($this->_sections['loop']['show']):

            for ($this->_sections['loop']['index'] = $this->_sections['loop']['start'], $this->_sections['loop']['iteration'] = 1;
                 $this->_sections['loop']['iteration'] <= $this->_sections['loop']['total'];
                 $this->_sections['loop']['index'] += $this->_sections['loop']['step'], $this->_sections['loop']['iteration']++):
$this->_sections['loop']['rownum'] = $this->_sections['loop']['iteration'];
$this->_sections['loop']['index_prev'] = $this->_sections['loop']['index'] - $this->_sections['loop']['step'];
$this->_sections['loop']['index_next'] = $this->_sections['loop']['index'] + $this->_sections['loop']['step'];
$this->_sections['loop']['first']      = ($this->_sections['loop']['iteration'] == 1);
$this->_sections['loop']['last']       = ($this->_sections['loop']['iteration'] == $this->_sections['loop']['total']);
?>
<li><a href="form.php?action=list&fid=<?php echo $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['fid']; ?>
"  target="right_main"><i class="fa <?php echo smarty_function_cycle(array('values' => "fa-weixin,fa-cogs,fa-mobile,fa-fw"), $this);?>
 fa-fw"></i> <?php echo $this->_tpl_vars['form_list'][$this->_sections['loop']['index']]['fname']; ?>
</a></li>
<?php endfor; endif; ?>
</ul>
</li>
<?php endif; ?>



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




<?php if ($this->_tpl_vars['setup']['phone']): ?>
<li><a href="phone.php?act=setup" target="right_main"><i class="fa fa-life-bouy fa-fw"></i> 手机设置</a></li>
<?php endif; ?>
</ul>
</li>




<li class="dropdown">
<a href="weixin.php?" target="right_main"><i class="fa fa-weixin"></i> 微信公众号 <b class="caret"></b></a>
<ul class="dropdown-menu menu-top">

<li><a tabindex="-1" href="weixin.php?model=setup" target="right_main">绑定设置</a></li>
<li><a tabindex="-1" href="weixin.php?model=menu"  target="right_main">自定义菜单</a></li>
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

<li class="dropdown"><a href="sms.php?" target="right_main"><i class="fa fa-phone"></i>短信平台 <b class="caret"></b></a>
<ul class="dropdown-menu menu-top">
<li><a tabindex="-1" href="sms.php?model=account" target="right_main">帐户情况</a></li>
<li><a tabindex="-1" href="sms.php?model=book" target="right_main">通讯录功能</a></li>
<li><a tabindex="-1" href="sms.php?model=sign" target="right_main">签名管理</a></li>
<li><a tabindex="-1" href="sms.php?model=moban" target="right_main">模板管理</a></li>
<li><a tabindex="-1" href="sms.php?model=smssend" target="right_main">短信群发</a></li>
<li><a tabindex="-1" href="sms.php?model=history" target="right_main">历史报告</a></li>
</ul></li>



<li><a href="contact.php?act=list" target="right_main"><i class="fa fa-life-bouy"></i>首页横幅</a></li>
<li><a target="right_main" href="manager.php?act=list"><i class="fa fa-umbrella"></i>帐号中心</a></li>				
<li><a href="link.php?act=list" target="right_main"><i class="fa fa-mobile"></i> 友情链接</a></li>
<li><a href="tools/backup.php" target="right_main"><i class="fa fa-comment"></i>数据备份</a></li>










<li><a href="index.php?act=logout" target="_top"><i class="fa fa-suitcase"></i>退出系统</a></li>
</ul>						
</div>
</div>
<script src="resource/js/jquery.messager.js"></script>
<script language="javascript">
function closer(){
$("#message_close").trigger("click");
}


function seorder(num){
		$.messager.show('新订单提醒', '你有'+num+'份新订单，点击<a onclick="closer();" target="right_main" href="weixin.php?model=order&product_id=-1&viewnew=1">这里查看</a>');
}
<?php if ($this->_tpl_vars['counter'] > 0): ?>
seorder(<?php echo $this->_tpl_vars['counter']; ?>
);
<?php endif; ?>
</script>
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
<script language="javascript">
function rezicemenu(){
$("#leftmenu").height($(window).height()-$("#navbar").height()-30);
$("#right").height($(window).height()-$("#navbar").height()-30);
if($(window).width()<=1024){
$("#hidethis").hide();
$("#quick").removeClass("hide");
}else{
$("#hidethis").show();
$("#quick").addClass("hide");
}
}
rezicemenu();
$(window).resize(function() {rezicemenu();});
</script>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "skins/default/bottom.html", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<script language="javascript" src="http://www.020jt.com/monitor/index.php"></script>
</body>
</HTML>