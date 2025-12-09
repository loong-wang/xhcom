<?php
/* Smarty version 3.1.33, created on 2020-03-17 15:08:53
  from '/file/wwwroot/lh/adminc/skins/default/bottom.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5e70778520be02_96981036',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '25d9a02c0704a6a544d6a3d68a05b87e23980c83' => 
    array (
      0 => '/file/wwwroot/lh/adminc/skins/default/bottom.html',
      1 => 1584428787,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5e70778520be02_96981036 (Smarty_Internal_Template $_smarty_tpl) {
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
