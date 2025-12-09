<?php
/* Smarty version 3.1.33, created on 2020-05-28 16:45:25
  from '/wwwroot/xuanhao.com/moudel/page/default.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ecf7a2525d2d2_47352055',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '586bc34e8061278f942ad3ab9ae064270965e1f1' => 
    array (
      0 => '/wwwroot/xuanhao.com/moudel/page/default.html',
      1 => 1589861528,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5ecf7a2525d2d2_47352055 (Smarty_Internal_Template $_smarty_tpl) {
$_block_plugin1 = isset($_smarty_tpl->smarty->registered_plugins['block']['setconf'][0]) ? $_smarty_tpl->smarty->registered_plugins['block']['setconf'][0] : null;
if (!is_callable($_block_plugin1)) {
throw new SmartyException('block tag \'setconf\' not callable or registered');
}
$_smarty_tpl->smarty->_cache['_tag_stack'][] = array('setconf', array('title'=>"默认样式",'pic'=>"images/page.jpg",'filename'=>basename($_smarty_tpl->source->filepath)));
$_block_repeat=true;
echo $_block_plugin1(array('title'=>"默认样式",'pic'=>"images/page.jpg",'filename'=>basename($_smarty_tpl->source->filepath)), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();
$_block_repeat=false;
echo $_block_plugin1(array('title'=>"默认样式",'pic'=>"images/page.jpg",'filename'=>basename($_smarty_tpl->source->filepath)), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);?>

<style>

.xwnr h1{font-size:24px; font-weight:700; line-height:150%;}

.xwnr h3,.xwnr h4{ font-weight:normal; font-size:12px; padding:0; margin:0; height:30px; line-height:30px;}



.xwnr p.back{ text-align:left; height:44px; line-height:44px; margin-top:10px;}

.xwnr p.back a{ color:#FFF;color: #FFF;
  
    padding-left: 70px;
    padding-right: 30px;
    display: inline-block;}
    .xwnr p.back .fa-plus{padding-left: 40px;}
.xwnr div.tonext{ line-height:180%; font-size:12px; display:block; clear:both;}

</style>

<div class="xwnr">

<h3><?php echo $_smarty_tpl->tpl_vars['view']->value['time'];?>
</h3>

<h1><?php echo $_smarty_tpl->tpl_vars['view']->value['title'];?>
</h1>

<h4><?php echo $_smarty_tpl->tpl_vars['lang']->value['sys_author'];
echo $_smarty_tpl->tpl_vars['view']->value['author'];?>
&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $_smarty_tpl->tpl_vars['lang']->value['sys_hits'];
echo $_smarty_tpl->tpl_vars['view']->value['hits'];?>
</h4>

<div class="clearfix"></div>

<?php $_smarty_tpl->_subTemplateRender(($_smarty_tpl->tpl_vars['disk']->value).("/moudel/addons/baidu_share.html"), $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

<div class="hei20"></div>

<div class="clearfix"></div>

<?php echo $_smarty_tpl->tpl_vars['view']->value['content'];?>


<div class="clearfix"></div>

<div class="hei20"></div>

<p class="back font12"><a href="<?php echo $_smarty_tpl->tpl_vars['minfo']->value['route'];?>
"><?php echo $_smarty_tpl->tpl_vars['lang']->value['sys_backlist'];?>
<i class="fa fa-plus" aria-hidden="true"></i></a></p>

<div class="hei20"></div>

<?php if ($_smarty_tpl->tpl_vars['minfo']->value['addform'] && $_smarty_tpl->tpl_vars['view']->value['isform'] == -1) {
$_smarty_tpl->_subTemplateRender($_smarty_tpl->tpl_vars['minfo']->value['addform'], $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
}?>

<?php if ($_smarty_tpl->tpl_vars['view']->value['isform']) {
$_smarty_tpl->_subTemplateRender($_smarty_tpl->tpl_vars['view']->value['isform'], $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
}?>

<div class="tonext"><?php echo $_smarty_tpl->tpl_vars['lang']->value['pre'];
if ($_smarty_tpl->tpl_vars['nexttitle']->value) {?><a href="<?php echo $_smarty_tpl->tpl_vars['nextmyurl']->value;?>
" title="<?php echo $_smarty_tpl->tpl_vars['nexttitle']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['nexttitle']->value;?>
</a><?php } else {
echo $_smarty_tpl->tpl_vars['lang']->value['none'];
}?></div>

<div class="tonext"><?php echo $_smarty_tpl->tpl_vars['lang']->value['next'];
if ($_smarty_tpl->tpl_vars['pretitle']->value) {?><a href="<?php echo $_smarty_tpl->tpl_vars['premyurl']->value;?>
" title="<?php echo $_smarty_tpl->tpl_vars['pretitle']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['pretitle']->value;?>
</a><?php } else {
echo $_smarty_tpl->tpl_vars['lang']->value['none'];
}?></div>

</div><?php }
}
