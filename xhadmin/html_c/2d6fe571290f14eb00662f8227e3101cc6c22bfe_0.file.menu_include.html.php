<?php
/* Smarty version 3.1.33, created on 2020-03-11 12:12:00
  from '/wwwroot/dahaowang.com/adminc/weixin/skins/menu_include.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5e686510cc8108_92979104',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '2d6fe571290f14eb00662f8227e3101cc6c22bfe' => 
    array (
      0 => '/wwwroot/dahaowang.com/adminc/weixin/skins/menu_include.html',
      1 => 1562055128,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5e686510cc8108_92979104 (Smarty_Internal_Template $_smarty_tpl) {
?><tr>
<td><input value="<?php echo $_smarty_tpl->tpl_vars['attr']->value['type'];?>
" type="hidden" name="type_<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" /><input value="<?php echo $_smarty_tpl->tpl_vars['attr']->value['inner_id'];?>
" type="hidden" name="inner_id_<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" /><?php if ($_smarty_tpl->tpl_vars['submenu']->value == 1) {?><div style="padding-left:50px;height:30px;line-height:30px;background:url('./resource/images/bg_repno.gif') no-repeat -245px -545px;"><?php }?><input  class="form-control" name="name_<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" value="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['defaultitle']->value)===null||$tmp==='' ? $_smarty_tpl->tpl_vars['attr']->value['name'] : $tmp);?>
" <?php if ($_smarty_tpl->tpl_vars['defaultitle']->value) {?> readonly=""<?php }?> /><?php if ($_smarty_tpl->tpl_vars['submenu']->value == 1) {?></div><?php }?></td>
<td><select class="form-control" name="event_<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
">
<option value="">请选择</option>
<?php if (!$_smarty_tpl->tpl_vars['defaultitle']->value) {?><option <?php if ($_smarty_tpl->tpl_vars['attr']->value['event'] == 'view') {?>selected="selected"<?php }?> value="view">连接</option><?php }?>
<option <?php if ($_smarty_tpl->tpl_vars['attr']->value['event'] == 'click') {?>selected="selected"<?php }?> value="click">事件</option></select></td>
<td id="content_<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['attr']->value['content'];?>
</td>
<td><a class="add_project" href="javascript:;;" rel="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
">编辑</a> <a class="reset_project" href="javascript:;;" rel="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
">重置</a></td>
</tr><?php }
}
