<?php
/* Smarty version 3.1.33, created on 2020-05-27 14:56:35
  from '/wwwroot/xuanhao.com/skins/default/allcity.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ece0f234aa2a8_68703004',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '0185e77416dd2021b98bc9b0d043d1810fbc2258' => 
    array (
      0 => '/wwwroot/xuanhao.com/skins/default/allcity.html',
      1 => 1588991586,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5ece0f234aa2a8_68703004 (Smarty_Internal_Template $_smarty_tpl) {
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>城市</title>
<style type="text/css">
.city-box {
    display: block;
    width: 590px;
    padding: 10px;
	background-color: #fff;
    /*border: 1px solid #f60;*/
	margin:0;
	font-size:14px;
}
.city-header {
    border-bottom: 1px solid #eee; display:none;
}
.city-list{overflow:auto;}

.city-list dl{overflow:auto; margin:5px auto; padding-left:90px; position:relative; border-bottom: 1px solid #eee; min-height:35px;}
.city-list dt{ position:absolute; left:0; margin:3px; width:80px; min-height:26px; text-align:center; color: #666; background-color:#09f; }
.city-list dd{ margin:3px;}
.city-box dt a{ text-decoration:none; display:inline-block; padding:5px; color: #fff; font-size:14px;}

.city-box dd a { text-decoration:none; display:inline-block; padding:5px; color: #333; font-size:14px;}
.city-box dt a:hover,.city-box dd a:hover {color: red;}
.city-box dt a{ font-weight:bold;}
</style>

</head>

<body>
<div class="city-box">
<div class="city-header">
<h3>请选择城市</h3>
</div>
<div class="city-list">
<dl><dt><a target="_top" href="<?php echo @constant('HTTP');
echo @constant('SUBURL');
echo @constant('TOPURL');?>
" class="citySel">全国</a></dt><dd></dd></dl>
<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['list']->value, 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
if ($_smarty_tpl->tpl_vars['newview']->value['name']) {?>
<dl><dt>
<a target="_top" href="<?php echo @constant('HTTP');
echo $_smarty_tpl->tpl_vars['newview']->value['pinyin'];?>
.<?php echo @constant('SUBURL');
echo @constant('TOPURL');?>
" class="citySel"><?php echo $_smarty_tpl->tpl_vars['newview']->value['name'];?>
</a>
</dt>
        <dd>
		<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['newview']->value['citys'], 'newviewed', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newviewed']->value) {
?>
        <a target="_top" href="<?php echo @constant('HTTP');
echo $_smarty_tpl->tpl_vars['newviewed']->value['pinyin'];?>
.<?php echo @constant('SUBURL');
echo @constant('TOPURL');?>
"><?php echo $_smarty_tpl->tpl_vars['newviewed']->value['name'];?>
</a>
        <?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </dd>
</dl>
<?php }
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
</div>
</div>
</body>
</html><?php }
}
