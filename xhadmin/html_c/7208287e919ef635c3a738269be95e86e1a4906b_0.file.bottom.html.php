<?php
/* Smarty version 3.1.33, created on 2019-07-19 16:58:51
  from '/file/wwwroot/gzjuteng.cn/adminc/skins/default/bottom.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d31864b58ef01_08504445',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '7208287e919ef635c3a738269be95e86e1a4906b' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/skins/default/bottom.html',
      1 => 1563526716,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5d31864b58ef01_08504445 (Smarty_Internal_Template $_smarty_tpl) {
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
