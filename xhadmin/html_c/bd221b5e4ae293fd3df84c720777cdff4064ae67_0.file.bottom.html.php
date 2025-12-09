<?php
/* Smarty version 3.1.33, created on 2020-03-07 15:53:51
  from '/wwwroot/testweb/adminc/skins/default/bottom.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5e63530f19c284_54773832',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'bd221b5e4ae293fd3df84c720777cdff4064ae67' => 
    array (
      0 => '/wwwroot/testweb/adminc/skins/default/bottom.html',
      1 => 1563526716,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5e63530f19c284_54773832 (Smarty_Internal_Template $_smarty_tpl) {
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
