<?php
/* Smarty version 3.1.33, created on 2019-06-19 08:54:09
  from 'E:\web\kh165\adminc\skins\default\bottom.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d0987b19873c4_31154307',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '2363afcccb86a2a66e6d35adfa059cc6a16a9692' => 
    array (
      0 => 'E:\\web\\kh165\\adminc\\skins\\default\\bottom.html',
      1 => 1477299796,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5d0987b19873c4_31154307 (Smarty_Internal_Template $_smarty_tpl) {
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
