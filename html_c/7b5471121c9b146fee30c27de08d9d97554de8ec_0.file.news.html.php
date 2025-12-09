<?php
/* Smarty version 3.1.33, created on 2020-05-27 14:12:09
  from '/wwwroot/xuanhao.com/moudel/news/news.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ece04b9afd693_96072418',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '7b5471121c9b146fee30c27de08d9d97554de8ec' => 
    array (
      0 => '/wwwroot/xuanhao.com/moudel/news/news.html',
      1 => 1589867418,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:moudel/system/fpage.html' => 1,
  ),
),false)) {
function content_5ece04b9afd693_96072418 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/wwwroot/xuanhao.com/include/colib/plugins/modifier.mbtruncate.php','function'=>'smarty_modifier_mbtruncate',),));
$_block_plugin1 = isset($_smarty_tpl->smarty->registered_plugins['block']['setconf'][0]) ? $_smarty_tpl->smarty->registered_plugins['block']['setconf'][0] : null;
if (!is_callable($_block_plugin1)) {
throw new SmartyException('block tag \'setconf\' not callable or registered');
}
$_smarty_tpl->smarty->_cache['_tag_stack'][] = array('setconf', array('title'=>"默认样式",'pic'=>"images/news.jpg",'filename'=>basename($_smarty_tpl->source->filepath)));
$_block_repeat=true;
echo $_block_plugin1(array('title'=>"默认样式",'pic'=>"images/news.jpg",'filename'=>basename($_smarty_tpl->source->filepath)), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();
$_block_repeat=false;
echo $_block_plugin1(array('title'=>"默认样式",'pic'=>"images/news.jpg",'filename'=>basename($_smarty_tpl->source->filepath)), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);?>

<div class="divdescin"><?php echo $_smarty_tpl->tpl_vars['minfo']->value['content'];?>
</div>

<ul class="e2">

<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['prolist']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>

<li>

<?php if ($_smarty_tpl->tpl_vars['prolist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['truepic'] != '') {?><a href='<?php echo $_smarty_tpl->tpl_vars['prolist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['myurl'];?>
' class='preview'><img src="<?php echo insert_tool_image(array('width' => 120, 'height' => 90, 'filename' => $_smarty_tpl->tpl_vars['prolist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['pic']),$_smarty_tpl);?>"/></a><?php }?><a title="<?php echo $_smarty_tpl->tpl_vars['prolist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'];?>
" href="<?php echo $_smarty_tpl->tpl_vars['prolist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['myurl'];?>
" class="title"><?php echo $_smarty_tpl->tpl_vars['prolist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'];?>
</a>

<span class="info">

<small><?php echo $_smarty_tpl->tpl_vars['lang']->value['sys_date'];?>
</small><?php echo $_smarty_tpl->tpl_vars['prolist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['time'];?>


<small><?php echo $_smarty_tpl->tpl_vars['lang']->value['sys_hits'];?>
</small><?php echo $_smarty_tpl->tpl_vars['prolist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['hits'];?>
 

<small><?php echo $_smarty_tpl->tpl_vars['lang']->value['sys_author'];?>
</small><?php echo $_smarty_tpl->tpl_vars['prolist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['author'];?>
 

</span>

<p class="intro"><?php echo smarty_modifier_mbtruncate($_smarty_tpl->tpl_vars['prolist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['descrition'],200);?>
</p>

</li>

<?php
}
}
?>

</ul>

<?php $_smarty_tpl->_subTemplateRender("file:moudel/system/fpage.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}
}
