<?php
/* Smarty version 3.1.33, created on 2020-04-24 10:41:59
  from 'E:\web\lh.020jt.com\syadmin\skins\default\bottom.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ea251f7bdfe17_81999132',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3af8d8cfa26c11e66d473eef45f7f47cd3e3f7d1' => 
    array (
      0 => 'E:\\web\\lh.020jt.com\\syadmin\\skins\\default\\bottom.html',
      1 => 1584428787,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5ea251f7bdfe17_81999132 (Smarty_Internal_Template $_smarty_tpl) {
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
