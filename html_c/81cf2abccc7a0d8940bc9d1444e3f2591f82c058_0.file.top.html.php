<?php
/* Smarty version 3.1.33, created on 2020-06-18 14:36:29
  from '/wwwroot/xuanhao.com/webse/common/top.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5eeb0b6d63d1c6_54784482',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '81cf2abccc7a0d8940bc9d1444e3f2591f82c058' => 
    array (
      0 => '/wwwroot/xuanhao.com/webse/common/top.html',
      1 => 1592462187,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5eeb0b6d63d1c6_54784482 (Smarty_Internal_Template $_smarty_tpl) {
?><!-- xuanhao.com Baidu tongji analytics -->
<?php echo '<script'; ?>
>
var _hmt = _hmt || [];
(function() {
  var hm = document.createElement("script");
  hm.src = "https://hm.baidu.com/hm.js?65f0ddf74ad97fc382ce18d55752079e";
  var s = document.getElementsByTagName("script")[0]; 
  s.parentNode.insertBefore(hm, s);
})();
<?php echo '</script'; ?>
>




<div class="topBar">

<div class="topBar_Main">

<span><?php echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['truename'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['name'] : $tmp);
echo $_smarty_tpl->tpl_vars['weblang']->value['top_welcome'];?>
</span>

<?php echo $_smarty_tpl->tpl_vars['weblang']->value['top_welcome_more'];?>


</div>

</div>

<div id="header">

<div id="logo"><a href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/index.php"><img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/uploads/images/log.png" alt="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['truename'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['name'] : $tmp);?>
" /></a></div>

<div class="header-city" style="display:block;"><span id="curCity">

<?php if ($_smarty_tpl->tpl_vars['shucity']->value) {
echo $_smarty_tpl->tpl_vars['shucity']->value;
} else { ?>

<?php echo $_smarty_tpl->tpl_vars['weblang']->value['top_global'];
}?></span><a href="javascript:void(0);" id="changeCity-top" class="changeCity">[<?php echo $_smarty_tpl->tpl_vars['weblang']->value['top_switch_city'];?>
]</a></div>

<div class="top-so">
	<i class="fa fa-search fa-lg"></i>
<input id="txtKey" class="v-search-box-input" value="" type="text" placeholder="<?php echo $_smarty_tpl->tpl_vars['weblang']->value['top_put_keywords'];?>
" autocomplete="off" />

<button type="button" class="v-search-box-button" onclick="search();" ><i class="v-icon"></i><?php echo $_smarty_tpl->tpl_vars['weblang']->value['top_find_mob'];?>
</button>
<ul>
	<li>热门搜索:</li>
<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['topsearch']->value, 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>	
	<li><a href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/pcmobile.php?<?php echo $_smarty_tpl->tpl_vars['newview']->value[1];?>
"><?php echo $_smarty_tpl->tpl_vars['newview']->value[0];?>
</a></li>
<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
</ul>


</div>

<div class="top-3">

<div class="top-tel"><?php echo $_smarty_tpl->tpl_vars['weblang']->value['top_global_mobile'];?>
<span><?php echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['mobile'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['notice_tel'] : $tmp);?>
</span></div>


<div class="top-time">
	<span>工作时间:</span>
	<span>9:00-23:00</span>
</div>
</div>



</div>



<div class="nav-container">

<div class="nav">

<div class="nav-cats"  onmouseover="$('#nav-cats-pop').show();" onmouseout="$('#nav-cats-pop').hide();"><?php echo $_smarty_tpl->tpl_vars['weblang']->value['top_mob_select'];?>


<?php if (!@constant('HIDETOP')) {?>
<div class="searchItem nav-cats-pop"  id="nav-cats-pop">

<table>



<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['webpc']->value, 'newview', false, 'keytop', 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['keytop']->value => $_smarty_tpl->tpl_vars['newview']->value) {
?>

<?php if ($_smarty_tpl->tpl_vars['newview']->value['hiden'] == 0) {?>

<tr><th><?php echo $_smarty_tpl->tpl_vars['newview']->value['name'];
if ($_smarty_tpl->tpl_vars['newview']->value['name']) {?>：<?php }?></th><td>

<?php if (!$_smarty_tpl->tpl_vars['newview']->value['hideall']) {?><a class='<?php if ($_GET[$_smarty_tpl->tpl_vars['keytop']->value] == '') {?>selected<?php }?>'  href='<?php echo $_smarty_tpl->tpl_vars['newview']->value['url'];?>
'><?php echo $_smarty_tpl->tpl_vars['weblang']->value['top_all_select'];?>
</a><?php }?>

 <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['newview']->value['keyvalue'], 'newviewed', false, 'key', 'fooed', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['key']->value => $_smarty_tpl->tpl_vars['newviewed']->value) {
?>

<a class='<?php if ($_GET[$_smarty_tpl->tpl_vars['keytop']->value] != null && $_GET[$_smarty_tpl->tpl_vars['keytop']->value] == $_smarty_tpl->tpl_vars['key']->value) {?>selected<?php }?>' href='<?php echo $_smarty_tpl->tpl_vars['newviewed']->value['topurl'];?>
'><?php echo $_smarty_tpl->tpl_vars['newviewed']->value[0];?>
</a> <?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?></td></tr>

<?php }?>

<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>





</table>



</div>
<?php }?>

</div>

<ul>

<li><a href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/index.php"><?php echo $_smarty_tpl->tpl_vars['lang']->value['top_home'];?>
</a></li><li class="line"></li>

<li><a href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/pcmobile.php?company=<?php echo $_smarty_tpl->tpl_vars['weblang']->value['guide_yd'];?>
"><?php echo $_smarty_tpl->tpl_vars['weblang']->value['guide_yd'];
echo $_smarty_tpl->tpl_vars['weblang']->value['guide_lianghao'];?>
</a></li><li class="line"></li>

<li><a href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/pcmobile.php?company=<?php echo $_smarty_tpl->tpl_vars['weblang']->value['guide_lt'];?>
"><?php echo $_smarty_tpl->tpl_vars['weblang']->value['guide_lt'];
echo $_smarty_tpl->tpl_vars['weblang']->value['guide_lianghao'];?>
</a></li><li class="line"></li>

<li><a href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/pcmobile.php?company=<?php echo $_smarty_tpl->tpl_vars['weblang']->value['guide_dx'];?>
"><?php echo $_smarty_tpl->tpl_vars['weblang']->value['guide_dx'];
echo $_smarty_tpl->tpl_vars['weblang']->value['guide_lianghao'];?>
</a></li><li class="line"></li>

<li><a href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/pcmobile.php?company=<?php echo $_smarty_tpl->tpl_vars['weblang']->value['guide_xs'];?>
"><?php echo $_smarty_tpl->tpl_vars['weblang']->value['guide_xs'];
echo $_smarty_tpl->tpl_vars['weblang']->value['guide_lianghao'];?>
</a></li><li class="line"></li>

<li><a href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/pcmobile.php?morefilter=free|">免费号码</a></li><li class="line"></li>

<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['product_dir']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>

<li><a href="<?php echo $_smarty_tpl->tpl_vars['product_dir']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['route'];?>
"><?php echo $_smarty_tpl->tpl_vars['product_dir']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'];?>
</a></li><li class="line"></li>

<?php
}
}
?>

<li><a href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/porder.php?act=hs"><?php echo $_smarty_tpl->tpl_vars['weblang']->value['guide_sale'];?>
</a></li><li class="line"></li>

</ul>

</div>

<div class="clear"></div>

</div>

<!--nav end-->



<?php echo '<script'; ?>
 type="text/javascript">

function search()

						{

						    var key=document.getElementById("txtKey").value;

						    if(key=='' || key=='请输入任意数字搜索') 

						    {alert('请输入任意数字搜索');return;}

						    window.location.href = "<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/pcmobile.php?keyword=" + key;

						}

<?php echo '</script'; ?>
>



<!--top end--><!--top end--><?php }
}
