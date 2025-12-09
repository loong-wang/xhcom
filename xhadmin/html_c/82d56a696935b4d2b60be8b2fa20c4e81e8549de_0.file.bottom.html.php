<?php
/* Smarty version 3.1.33, created on 2020-04-17 15:45:57
  from '/file/wwwroot/lh/syadmin/skins/default/bottom.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5e995eb5d0a481_93844404',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '82d56a696935b4d2b60be8b2fa20c4e81e8549de' => 
    array (
      0 => '/file/wwwroot/lh/syadmin/skins/default/bottom.html',
      1 => 1584428787,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5e995eb5d0a481_93844404 (Smarty_Internal_Template $_smarty_tpl) {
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
