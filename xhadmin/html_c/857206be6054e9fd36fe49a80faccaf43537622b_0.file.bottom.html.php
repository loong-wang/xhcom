<?php
/* Smarty version 3.1.33, created on 2019-07-24 18:36:50
  from '/www/wwwroot/zblhao/adminc/skins/default/bottom.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d3834c230ed59_63541623',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '857206be6054e9fd36fe49a80faccaf43537622b' => 
    array (
      0 => '/www/wwwroot/zblhao/adminc/skins/default/bottom.html',
      1 => 1563526716,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5d3834c230ed59_63541623 (Smarty_Internal_Template $_smarty_tpl) {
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
