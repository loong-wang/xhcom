<?php
/* Smarty version 3.1.33, created on 2020-06-20 12:07:06
  from '/wwwroot/xuanhao.com/webse/common/moblist.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5eed8b6a986cc5_55136887',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '1a763e8563447d49796b023868d52b77deca9124' => 
    array (
      0 => '/wwwroot/xuanhao.com/webse/common/moblist.html',
      1 => 1592626021,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5eed8b6a986cc5_55136887 (Smarty_Internal_Template $_smarty_tpl) {
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['parm']->value, 'newview', false, NULL, 'foo', array (
  'iteration' => true,
  'last' => true,
  'total' => true,
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['last'] = $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration'] === $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['total'];
if (!$_smarty_tpl->tpl_vars['fixborder']->value) {
$_smarty_tpl->_assignInScope('fixborder', 4);
}?>
<li <?php echo $_smarty_tpl->tpl_vars['style']->value;?>
 <?php if ((isset($_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration'] : null)%$_smarty_tpl->tpl_vars['fixborder']->value == 0 || (isset($_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['last']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['last'] : null)) {?>class="fixborder"<?php }?>>
<a href="<?php echo $_smarty_tpl->tpl_vars['newview']->value['myurl'];?>
" target="_blank"><?php echo $_smarty_tpl->tpl_vars['newview']->value['mobile'];?>
</a>
<div class="top_d">
<span class="top_brand"><?php echo $_smarty_tpl->tpl_vars['newview']->value['city'];
echo $_smarty_tpl->tpl_vars['newview']->value['company'];?>
</span>
<span class="top_price"><?php echo $_smarty_tpl->tpl_vars['newview']->value['price1'];?>
<i>(<?php echo $_smarty_tpl->tpl_vars['weblang']->value['huafei'];
echo $_smarty_tpl->tpl_vars['newview']->value['price3'];
echo $_smarty_tpl->tpl_vars['weblang']->value['yuan'];?>
)</i></span>
</div>



<div class="homeProul_02" onclick="window.open('<?php echo $_smarty_tpl->tpl_vars['newview']->value['myurl'];?>
')"><div class="homeProul_mobile2"><?php echo $_smarty_tpl->tpl_vars['newview']->value['mobile'];?>
</div>
<div class="homeProul_tk"><a  href="<?php echo $_smarty_tpl->tpl_vars['newview']->value['myurl'];?>
" class="homeProul_gm"><img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/images/407.png">
<?php if ($_smarty_tpl->tpl_vars['newview']->value['issale']) {
echo $_smarty_tpl->tpl_vars['weblang']->value['hasyuyue'];?>

<?php } else {
echo $_smarty_tpl->tpl_vars['weblang']->value['yuyue'];?>

<?php }?>

</a></div>
</div>

</li>



<?php
}
} else {
if ($_smarty_tpl->tpl_vars['showerror']->value) {?><div class="errornone"><?php echo $_smarty_tpl->tpl_vars['weblang']->value['errornone'];?>
</div><?php }
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);
}
}
