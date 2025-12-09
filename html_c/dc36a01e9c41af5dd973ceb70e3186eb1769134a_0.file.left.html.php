<?php
/* Smarty version 3.1.33, created on 2021-01-29 16:36:19
  from '/wwwroot/xuanhao.com/webse/common/left.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_6013c903500932_19367121',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'dc36a01e9c41af5dd973ceb70e3186eb1769134a' => 
    array (
      0 => '/wwwroot/xuanhao.com/webse/common/left.html',
      1 => 1611909378,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6013c903500932_19367121 (Smarty_Internal_Template $_smarty_tpl) {
if ($_smarty_tpl->tpl_vars['mod']->value == "view") {?>

<div class="c-left">

<div class="title titlenone"><h1><?php echo $_smarty_tpl->tpl_vars['weblang']->value['left_simmobile'];?>
</h1></div>

<?php $_smarty_tpl->assign("artvalue" , insert_mobRes (array('num' => 12, 'd8' => $_smarty_tpl->tpl_vars['view']->value['d8'], 'd9' => $_smarty_tpl->tpl_vars['view']->value['d9'], 'd10' => $_smarty_tpl->tpl_vars['view']->value['d10'], 'd11' => $_smarty_tpl->tpl_vars['view']->value['d11']),$_smarty_tpl), true);?>

<div class="leftNum">

<ul class="leftdata">

<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['artvalue']->value['data'], 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>

<li ><div><?php echo $_smarty_tpl->tpl_vars['newview']->value['price1'];?>
 <?php echo $_smarty_tpl->tpl_vars['newview']->value['city'];?>
</div>

<a href="<?php echo $_smarty_tpl->tpl_vars['newview']->value['myurl'];?>
" target="_blank"><?php echo $_smarty_tpl->tpl_vars['newview']->value['mobile'];?>
</a> 

</li>

<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>

</ul></div>

<br />

<div class="title titlenone"><h1><?php echo $_smarty_tpl->tpl_vars['weblang']->value['left_history'];?>
</h1></div>
<?php if ($_smarty_tpl->tpl_vars['view']->value['ids']) {
$_smarty_tpl->assign("artvalue" , insert_mobRes (array('num' => 12, 'ids' => $_smarty_tpl->tpl_vars['view']->value['ids']),$_smarty_tpl), true);?>
<div class="leftNum">

<ul class="leftdata">

<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['artvalue']->value['data'], 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>

<li ><div><?php echo $_smarty_tpl->tpl_vars['newview']->value['price1'];?>
 <?php echo $_smarty_tpl->tpl_vars['newview']->value['city'];?>
</div>

<a href="<?php echo $_smarty_tpl->tpl_vars['newview']->value['myurl'];?>
" target="_blank"><?php echo $_smarty_tpl->tpl_vars['newview']->value['mobile'];?>
</a> 

</li>

<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>

</ul></div>
<?php }?>
</div>







<?php } else { ?>

<div class="c-left">

<div class="title"><h1><?php echo (($tmp = @$_smarty_tpl->tpl_vars['top']->value['addon_title'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['top']->value['title'] : $tmp);?>
</h1></div>

<div class="cols">

<div class="column" >



<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['plist']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>

  <h3 class="btn <?php if ($_smarty_tpl->tpl_vars['plist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'] == $_smarty_tpl->tpl_vars['thisid']->value || $_smarty_tpl->tpl_vars['plist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'] == $_smarty_tpl->tpl_vars['minfo']->value['did']) {?>active<?php }?>"><a href="<?php echo $_smarty_tpl->tpl_vars['plist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['route'];?>
"><?php echo $_smarty_tpl->tpl_vars['plist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'];?>
</a></h3>

<?php
}
}
?>

</div>

</div>

</div>

<?php }
}
}
