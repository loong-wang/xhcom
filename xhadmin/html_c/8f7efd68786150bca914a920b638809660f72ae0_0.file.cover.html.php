<?php
/* Smarty version 3.1.33, created on 2019-07-05 10:53:59
  from '/file/wwwroot/gzjuteng.cn/adminc/weixin/skins/cover.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d1ebbc76043a6_31413771',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '8f7efd68786150bca914a920b638809660f72ae0' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/weixin/skins/cover.html',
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
function content_5d1ebbc76043a6_31413771 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>巨腾信息科技有限公司管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</HEAD>
<BODY >


<?php if ($_smarty_tpl->tpl_vars['error']->value == 1) {?>
<div class="alert alert-danger">
系统未启用：<BR />
1)：系统未设置与公众号的开启设置，详情请咨询巨腾制作方
</div>
<?php }?>


<div class="container bs-docs-container" style=" width:100%;">

      <div class="row">
        <div class="col-md-12" role="main">
          <div class="bs-docs-section">
<h2 id="glyphicons" class="page-header">基本设置</h2>
<div class="bs-glyphicons"><ul class="bs-glyphicons-list">
<li><span class="glyphicon glyphicon-asterisk" aria-hidden="true"></span><span class="glyphicon-class"><a  href="weixin.php?model=setup"  target="right_main">绑定设置</a></span></li>
</ul></div>

<h2 id="glyphicons" class="page-header">素材管理</h2>
<div class="bs-glyphicons"><ul class="bs-glyphicons-list">
<li><span class="glyphicon glyphicon-cloud" aria-hidden="true"></span><span class="glyphicon-class"><a href="weixin.php?model=menu"  target="right_main">自定义菜单</a></span></li>
<li><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span><span class="glyphicon-class"><a href="weixin.php?model=short"  target="right_main">短语设置</a></span></li>
<li><span class="glyphicon glyphicon-envelope" aria-hidden="true"></span><span class="glyphicon-class"><a href="weixin.php?model=article"  target="right_main">图文消息</a></span></li>
</ul></div>

<h2 id="glyphicons" class="page-header">关注用户</h2>
<div class="bs-glyphicons"><ul class="bs-glyphicons-list">
<li><span class="glyphicon glyphicon-book" aria-hidden="true"></span><span class="glyphicon-class"><a href="weixin.php?model=group"  target="right_main">分组管理</a></span></li>
<li><span class="glyphicon glyphicon-user" aria-hidden="true"></span><span class="glyphicon-class"><a href="weixin.php?model=user"  target="right_main">用户管理</a></span></li>
<li><span class="glyphicon glyphicon-th" aria-hidden="true"></span><span class="glyphicon-class"><a href="weixin.php?model=count"  target="right_main">用户统计</a></span></li>
</ul></div>


<h2 id="glyphicons" class="page-header">高级应用</h2>
<div class="bs-glyphicons"><ul class="bs-glyphicons-list">
<li><span class="glyphicon glyphicon glyphicon-random" aria-hidden="true"></span><span class="glyphicon-class"><a href="weixin.php?model=wxpay"  target="right_main">微信支付</a></span></li>
<li><span class="glyphicon glyphicon-export" aria-hidden="true"></span><span class="glyphicon-class"><a href="weixin.php?model=send"  target="right_main">群发功能</a></span></li>
<li><span class="glyphicon glyphicon-thumbs-up" aria-hidden="true"></span><span class="glyphicon-class"><a href="weixin.php?model=service"  target="right_main">客服设置</a></span></li>
<li><span class="glyphicon glyphicon-globe" aria-hidden="true"></span><span class="glyphicon-class"><a href="weixin.php?model=pic"  target="_blank">二维码</a></span></li>
</ul></div>

</div></div></div></div>
  
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML><?php }
}
