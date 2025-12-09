<?php
/* Smarty version 3.1.33, created on 2020-05-27 14:10:40
  from '/wwwroot/xuanhao.com/webse/common/here.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ece0460f28167_89878053',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '14980356f33d33d998979e925ed4a3538af8b2f6' => 
    array (
      0 => '/wwwroot/xuanhao.com/webse/common/here.html',
      1 => 1587867700,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5ece0460f28167_89878053 (Smarty_Internal_Template $_smarty_tpl) {
?><div class="innerhere"><span class="bragtitle"><?php echo $_smarty_tpl->tpl_vars['weblang']->value['here'];?>
<a href="<?php echo $_smarty_tpl->tpl_vars['rturl']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['lang']->value['top_home'];?>
</a>
<?php if ($_smarty_tpl->tpl_vars['static']->value) {?> > <?php echo $_smarty_tpl->tpl_vars['static']->value;?>

<?php } else {
echo $_smarty_tpl->tpl_vars['value']->value;
}?>

</span><?php echo (($tmp = @$_smarty_tpl->tpl_vars['static']->value)===null||$tmp==='' ? $_smarty_tpl->tpl_vars['minfo']->value['title'] : $tmp);?>
</div>
 
 <?php }
}
