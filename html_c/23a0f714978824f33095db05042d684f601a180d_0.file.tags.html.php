<?php
/* Smarty version 3.1.33, created on 2020-06-05 10:26:45
  from '/wwwroot/xuanhao.com/moudel/system/tags.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ed9ad655e3057_53449321',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '23a0f714978824f33095db05042d684f601a180d' => 
    array (
      0 => '/wwwroot/xuanhao.com/moudel/system/tags.html',
      1 => 1562057814,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5ed9ad655e3057_53449321 (Smarty_Internal_Template $_smarty_tpl) {
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['tags_data']->value, 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>
<a href="<?php echo $_smarty_tpl->tpl_vars['newview']->value['myurl'];?>
"><?php echo $_smarty_tpl->tpl_vars['newview']->value['title'];?>
</a>
<img src='<?php echo insert_tool_image(array('width' => 113, 'height' => 79, 'filename' => $_smarty_tpl->tpl_vars['newview']->value['pic']),$_smarty_tpl);?>'>
<?php echo $_smarty_tpl->tpl_vars['newview']->value['descrition'];?>

<?php echo $_smarty_tpl->tpl_vars['newview']->value['time'];?>

<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);
}
}
