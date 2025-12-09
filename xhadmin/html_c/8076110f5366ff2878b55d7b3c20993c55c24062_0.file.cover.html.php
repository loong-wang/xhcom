<?php
/* Smarty version 3.1.33, created on 2020-02-06 00:22:49
  from '/www/wwwroot/zblhao/moudel/info/cover.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5e3aebd9379f24_46586529',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '8076110f5366ff2878b55d7b3c20993c55c24062' => 
    array (
      0 => '/www/wwwroot/zblhao/moudel/info/cover.html',
      1 => 1562057803,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5e3aebd9379f24_46586529 (Smarty_Internal_Template $_smarty_tpl) {
$_block_plugin1 = isset($_smarty_tpl->smarty->registered_plugins['block']['setconf'][0]) ? $_smarty_tpl->smarty->registered_plugins['block']['setconf'][0] : null;
if (!is_callable($_block_plugin1)) {
throw new SmartyException('block tag \'setconf\' not callable or registered');
}
$_smarty_tpl->smarty->_cache['_tag_stack'][] = array('setconf', array('title'=>"子分类封面",'pic'=>"images/cover.jpg",'filename'=>basename($_smarty_tpl->source->filepath),'onlycenter'=>1));
$_block_repeat=true;
echo $_block_plugin1(array('title'=>"子分类封面",'pic'=>"images/cover.jpg",'filename'=>basename($_smarty_tpl->source->filepath),'onlycenter'=>1), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
ob_start();
$_block_repeat=false;
echo $_block_plugin1(array('title'=>"子分类封面",'pic'=>"images/cover.jpg",'filename'=>basename($_smarty_tpl->source->filepath),'onlycenter'=>1), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
array_pop($_smarty_tpl->smarty->_cache['_tag_stack']);?>


<style>
dl.cover{ width:29%; padding:1%; height:300px; float:left; background:#f8f8f8; margin:1%;box-shadow:3px 5px 6px #e8e8e8;}
dl.cover h1{ line-height:50px; width:100%;font-size:16px; font-weight:bold}
dl.cover dt img{width:100%;}
dl.cover dd p{ line-height:200%; width:100%;height:80px; overflow: hidden; font-size:14px;}
dl.cover dd span{width:70px; height:25px; line-height:25px; border:1px solid #ccc; display:block; margin-top:7px;}
dl.cover dd span a{ font-size:12px; text-align:center; display:block}
</style>
<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['nextcat']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<dl class="cover">
<h1><a href="<?php echo $_smarty_tpl->tpl_vars['nextcat']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['route'];?>
"><?php echo $_smarty_tpl->tpl_vars['nextcat']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'];?>
</a></h1>
<dt><img src="<?php echo insert_tool_image(array('width' => 300, 'height' => 160, 'filename' => $_smarty_tpl->tpl_vars['prolist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['pic']),$_smarty_tpl);?>"/></dt>
<dd><p><a href="<?php echo $_smarty_tpl->tpl_vars['nextcat']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['route'];?>
"><?php echo $_smarty_tpl->tpl_vars['nextcat']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['bewrite'];?>
</a></p>
<span><a href="<?php echo $_smarty_tpl->tpl_vars['nextcat']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['route'];?>
"><?php echo $_smarty_tpl->tpl_vars['lang']->value['sys_more'];?>
</a></span>
</dd></dl>
<?php
}
}
}
}
