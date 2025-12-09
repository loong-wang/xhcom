<?php
/* Smarty version 3.1.33, created on 2019-10-25 19:09:31
  from '/www/wwwroot/zblhao/adminc/weixin/skins/menu_include.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5db2d7eb97dad2_53474496',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '9cf727907329f595c9a12ec7783e2f5780fa188d' => 
    array (
      0 => '/www/wwwroot/zblhao/adminc/weixin/skins/menu_include.html',
      1 => 1562055128,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5db2d7eb97dad2_53474496 (Smarty_Internal_Template $_smarty_tpl) {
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
