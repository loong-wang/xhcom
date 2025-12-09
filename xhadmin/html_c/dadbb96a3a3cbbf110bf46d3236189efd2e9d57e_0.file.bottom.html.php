<?php
/* Smarty version 3.1.33, created on 2020-03-14 11:59:23
  from '/wwwroot/91yffs.com/adminc/skins/default/bottom.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5e6c569b8b4b43_52385069',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'dadbb96a3a3cbbf110bf46d3236189efd2e9d57e' => 
    array (
      0 => '/wwwroot/91yffs.com/adminc/skins/default/bottom.html',
      1 => 1563526716,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5e6c569b8b4b43_52385069 (Smarty_Internal_Template $_smarty_tpl) {
echo '<script'; ?>
 type="text/javascript">
//require(['bootstrap']);
//$('.js-clip').each(function(){
//util.clip(this, $(this).attr('data-url'));
//});

$().ready(function() {
$("#defaultForm").validate();
});
<?php echo '</script'; ?>
>
<font color="#A87E00"><?php echo $_smarty_tpl->tpl_vars['ptime']->value;?>
</font><?php }
}
