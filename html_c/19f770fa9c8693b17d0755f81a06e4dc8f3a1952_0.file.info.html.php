<?php
/* Smarty version 3.1.33, created on 2020-05-27 14:10:40
  from '/wwwroot/xuanhao.com/moudel/info/info.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ece0460f1f1a0_85984302',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '19f770fa9c8693b17d0755f81a06e4dc8f3a1952' => 
    array (
      0 => '/wwwroot/xuanhao.com/moudel/info/info.html',
      1 => 1562057802,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5ece0460f1f1a0_85984302 (Smarty_Internal_Template $_smarty_tpl) {
$_block_plugin1 = isset($_smarty_tpl->smarty->registered_plugins['block']['setconf'][0]) ? $_smarty_tpl->smarty->registered_plugins['block']['setconf'][0] : null;
if (!is_callable($_block_plugin1)) {
throw new SmartyException('block tag \'setconf\' not callable or registered');
}
$_smarty_tpl->smarty->_cache['_tag_stack'][] = array('setconf', array('title'=>"默认样式",'pic'=>"images/info.jpg",'filename'=>basename($_smarty_tpl->source->filepath)));
$_block_repeat=true;
echo $_block_plugin1(array('title'=>"默认样式",'pic'=>"images/info.jpg",'filename'=>basename($_smarty_tpl->source->filepath)), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();
$_block_repeat=false;
echo $_block_plugin1(array('title'=>"默认样式",'pic'=>"images/info.jpg",'filename'=>basename($_smarty_tpl->source->filepath)), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);
echo $_smarty_tpl->tpl_vars['minfo']->value['content'];?>

<?php if ($_smarty_tpl->tpl_vars['minfo']->value['addform']) {
$_smarty_tpl->_subTemplateRender($_smarty_tpl->tpl_vars['minfo']->value['addform'], $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
}
}
}
