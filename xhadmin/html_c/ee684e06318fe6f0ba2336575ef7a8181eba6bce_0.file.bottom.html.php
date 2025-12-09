<?php
/* Smarty version 3.1.33, created on 2020-05-20 14:53:06
  from '/wwwroot/xuanhao.com/xhadmin/skins/default/bottom.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ec4d3d24fe2b6_36426122',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ee684e06318fe6f0ba2336575ef7a8181eba6bce' => 
    array (
      0 => '/wwwroot/xuanhao.com/xhadmin/skins/default/bottom.html',
      1 => 1584428786,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5ec4d3d24fe2b6_36426122 (Smarty_Internal_Template $_smarty_tpl) {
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
