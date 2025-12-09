<?php
/* Smarty version 3.1.33, created on 2020-03-09 17:11:19
  from '/wwwroot/dahaowang.com/adminc/model/uploadfile.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5e66083799ec10_61637244',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '0072dd0f1d068c25894c54ceb6c1c85ed258d9a8' => 
    array (
      0 => '/wwwroot/dahaowang.com/adminc/model/uploadfile.html',
      1 => 1562052511,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5e66083799ec10_61637244 (Smarty_Internal_Template $_smarty_tpl) {
if (!$_smarty_tpl->tpl_vars['hdheadend']->value) {?><div class="col-sm-9 col-xs-12"><?php }
if (!$_smarty_tpl->tpl_vars['cusvalue']->value) {
$_smarty_tpl->_assignInScope('cusvalue', $_smarty_tpl->tpl_vars['edit']->value[$_smarty_tpl->tpl_vars['offset']->value]);
}?>
<div class="input-group">
<span class="input-group-addon">/upload/system/</span>
<input value="<?php if ($_smarty_tpl->tpl_vars['cusvalue']->value != '') {
echo $_smarty_tpl->tpl_vars['cusvalue']->value;
}?>" <?php if ($_smarty_tpl->tpl_vars['required']->value) {?>data-rule-required="true" data-msg-required="<?php echo $_smarty_tpl->tpl_vars['required']->value;?>
"<?php }?> name="<?php echo $_smarty_tpl->tpl_vars['offset']->value;?>
" type="text" readonly="" class="form-control" id="ckfinder-popup-<?php echo $_smarty_tpl->tpl_vars['offset']->value;?>
-target">
<span class="input-group-btn"><button class="delbro btn btn-danger glyphicon glyphicon-remove" type="button"></button><button name="selector_ckfinder" id="ckfinder-popup-<?php echo $_smarty_tpl->tpl_vars['offset']->value;?>
" class="btn btn-primary" type="button">上传图片</button></span>
</div>
<span class="help-block">
<?php if ($_smarty_tpl->tpl_vars['showpic']->value) {?>
<img id="ckfinder-popup-<?php echo $_smarty_tpl->tpl_vars['offset']->value;?>
-img" class="img-responsive img-thumbnail"  width="150"  src="<?php if ($_smarty_tpl->tpl_vars['cusvalue']->value != '') {?>/upload/system/<?php echo $_smarty_tpl->tpl_vars['cusvalue']->value;
} else { ?>./resource/images/nopic.jpg<?php }?>" onerror="this.src='./resource/images/nopic.jpg'; this.title='图片未找到.'" />
<?php }?>
</span>		
<?php if (!$_smarty_tpl->tpl_vars['hdheadend']->value) {?></div><?php }
}
}
