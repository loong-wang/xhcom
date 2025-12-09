<?php
/* Smarty version 3.1.33, created on 2020-03-09 15:33:52
  from '/wwwroot/dahaowang.com/adminc/skins/default/bottom.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5e65f160bd6db8_77849275',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a33ea16b8a35f01da9e1fd44c4fb92bd522b2dce' => 
    array (
      0 => '/wwwroot/dahaowang.com/adminc/skins/default/bottom.html',
      1 => 1563526716,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5e65f160bd6db8_77849275 (Smarty_Internal_Template $_smarty_tpl) {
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
