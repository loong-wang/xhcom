<?php
/* Smarty version 3.1.33, created on 2020-02-06 00:22:49
  from '/www/wwwroot/zblhao/moudel/info/info.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5e3aebd9389830_49344098',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '519d8685616a374fbb8a94120db23458e802fd34' => 
    array (
      0 => '/www/wwwroot/zblhao/moudel/info/info.html',
      1 => 1562057803,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5e3aebd9389830_49344098 (Smarty_Internal_Template $_smarty_tpl) {
$_block_plugin2 = isset($_smarty_tpl->smarty->registered_plugins['block']['setconf'][0]) ? $_smarty_tpl->smarty->registered_plugins['block']['setconf'][0] : null;
if (!is_callable($_block_plugin2)) {
throw new SmartyException('block tag \'setconf\' not callable or registered');
}
$_smarty_tpl->smarty->_cache['_tag_stack'][] = array('setconf', array('title'=>"默认样式",'pic'=>"images/info.jpg",'filename'=>basename($_smarty_tpl->source->filepath)));
$_block_repeat=true;
echo $_block_plugin2(array('title'=>"默认样式",'pic'=>"images/info.jpg",'filename'=>basename($_smarty_tpl->source->filepath)), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();
$_block_repeat=false;
echo $_block_plugin2(array('title'=>"默认样式",'pic'=>"images/info.jpg",'filename'=>basename($_smarty_tpl->source->filepath)), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);
echo $_smarty_tpl->tpl_vars['minfo']->value['content'];?>

<?php if ($_smarty_tpl->tpl_vars['minfo']->value['addform']) {
$_smarty_tpl->_subTemplateRender($_smarty_tpl->tpl_vars['minfo']->value['addform'], $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
}
}
}
