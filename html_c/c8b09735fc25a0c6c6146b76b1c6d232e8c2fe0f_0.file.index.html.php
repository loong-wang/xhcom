<?php
/* Smarty version 3.1.33, created on 2020-06-22 09:47:30
  from '/wwwroot/xuanhao.com/skins/default/index.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ef00db214a465_42011790',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'c8b09735fc25a0c6c6146b76b1c6d232e8c2fe0f' => 
    array (
      0 => '/wwwroot/xuanhao.com/skins/default/index.html',
      1 => 1592790444,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:webse/common/top.html' => 1,
    'file:webse/common/bottom.html' => 1,
  ),
),false)) {
function content_5ef00db214a465_42011790 (Smarty_Internal_Template $_smarty_tpl) {
if ($_GET['page'] > 0) {
$_smarty_tpl->assign("artvalue" , insert_mobRes (array('num' => 16, 'company' => $_GET['company']),$_smarty_tpl), true);
$_smarty_tpl->_subTemplateRender(($_smarty_tpl->tpl_vars['disk']->value).("/webse/common/moblist.html"), $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('parm'=>$_smarty_tpl->tpl_vars['artvalue']->value['data']), 0, true);
} else { ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="renderer" content="webkit" />
<title><?php if ($_smarty_tpl->tpl_vars['shucity']->value) {
echo $_smarty_tpl->tpl_vars['shucity']->value;
}
echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['truename'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['name'] : $tmp);?>
</title>
<meta name="Keywords" content="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['truename'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['key'] : $tmp);?>
" />
<meta name="Description" content="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['truename'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['other'] : $tmp);?>
" />
<link href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/fontawesome/css/fontawesome.css" rel="stylesheet" type="text/css" />
<link href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/fontawesome/css/all.css" rel="stylesheet" type="text/css" />
<link href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/statics/style/global.css" rel="stylesheet" type="text/css" />
<link href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/scssapi/?tar=webse/scss/commons.scss" rel="stylesheet" type="text/css" />
<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/statics/js/jquery.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/statics/js/jquery.cookie.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/statics/js/public.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/statics/js/changestyle.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/statics/js/product.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/statics/plus/gg.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/statics/plus/scrill.js"><?php echo '</script'; ?>
>
</head>
<body>
<?php $_smarty_tpl->_subTemplateRender("file:webse/common/top.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<div style="width:100%;height:360px;overflow:hidden;position:relative; left:0px;">
  <div id="focus">
    <ul>
<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['contact_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
        <li><a href="<?php echo $_smarty_tpl->tpl_vars['contact_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['link'];?>
" target="_blank"><img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/upload/system/<?php echo $_smarty_tpl->tpl_vars['contact_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['pic'];?>
" /></a></li>
<?php
}
}
?>
        </ul>
    </div>
</div>
<div class="container-main">
<div class="margintop5"></div>
<div style="float:left; width:280px;">
 <div class="tit-1" style="width:100%;padding-left:0;"><?php echo $_smarty_tpl->tpl_vars['weblang']->value['index_wechat'];?>

</div>
<div class="commonBox_content" style=" width:290px;padding:0; margin:0;">
 <br /><img src="<?php $_smarty_tpl->_assignInScope('qrcode', ($_smarty_tpl->tpl_vars['root']->value).("/upload/system/qrcode/maincode.png"));
echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['avatar'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['qrcode']->value : $tmp);?>
" /><h3>［扫描二维码，加微信直接聊］
</h3>
</div>
</div>
<div class="topNum" style="width:856px; float:right;">
<div class="tit-1" style="width:846px; padding-left:0;"><?php echo $_smarty_tpl->tpl_vars['weblang']->value['index_tiejia'];?>

<div class="tit-1-sub" style="background:none;"><a href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/pcmobile.php?morefilter=isrecom|">[更多]</a>
</div>
</div>
<?php $_smarty_tpl->assign("artvalue" , insert_mobRes (array('num' => 12, 'isrecom' => 1),$_smarty_tpl), true);?>
<ul class="TBmobileData topNum-right" style="width:856px; border:0;">
<?php $_smarty_tpl->_subTemplateRender(($_smarty_tpl->tpl_vars['disk']->value).("/webse/common/moblist.html"), $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('parm'=>$_smarty_tpl->tpl_vars['artvalue']->value['data'],'style'=>'style="width:212.6px;"'), 0, true);
?>
</ul>
</div>
<div class="margintop5"></div>
<div style="width:1170px; overflow:hidden;">
<div class='adposition'><p><img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/uploads/images/de.jpg" height="180" width="1200" alt="" /></p></div>
</div>
<div class="margintop5"></div>
<div class="topNum">
<div class="tit-1 dy">
<?php if ($_smarty_tpl->tpl_vars['shucity']->value) {
echo $_smarty_tpl->tpl_vars['shucity']->value;
echo $_smarty_tpl->tpl_vars['weblang']->value['guide_yd'];?>

<?php } else {
echo $_smarty_tpl->tpl_vars['weblang']->value['guide_yd'];
echo $_smarty_tpl->tpl_vars['weblang']->value['guide_phone'];?>

<?php }
echo $_smarty_tpl->tpl_vars['weblang']->value['guide_lianghao'];?>
 <a href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/pcmobile.php?company=<?php echo $_smarty_tpl->tpl_vars['weblang']->value['guide_yd'];?>
">[更多]</a>
<div class="tit-1-sub"><span class="watiload"></span><a class="morehyp" href="javascript:;;" rel="1"><?php echo $_smarty_tpl->tpl_vars['weblang']->value['index_hyp'];?>
</a></div>
</div>
<a href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/pcmobile.php?company=<?php echo $_smarty_tpl->tpl_vars['weblang']->value['guide_yd'];?>
"><div class="topNum-left f1"></div></a>
<?php $_smarty_tpl->assign("artvalue" , insert_mobRes (array('num' => 16, 'company' => $_smarty_tpl->tpl_vars['weblang']->value['guide_yd'], 'isrecom' => 0),$_smarty_tpl), true);?>
<ul class="TBmobileData topNum-right" style="width:936px;">
<?php $_smarty_tpl->_subTemplateRender(($_smarty_tpl->tpl_vars['disk']->value).("/webse/common/moblist.html"), $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('parm'=>$_smarty_tpl->tpl_vars['artvalue']->value['data']), 0, true);
?>
</ul>
</div>
<div class="margintop5"></div>
<div class="topNum">
<?php $_smarty_tpl->_assignInScope('num', "16");?>
<div class="tit-1 lt">
<?php if ($_smarty_tpl->tpl_vars['shucity']->value) {
echo $_smarty_tpl->tpl_vars['shucity']->value;
echo $_smarty_tpl->tpl_vars['weblang']->value['guide_lt'];?>

<?php } else {
echo $_smarty_tpl->tpl_vars['weblang']->value['guide_lt'];
echo $_smarty_tpl->tpl_vars['weblang']->value['guide_phone'];?>

<?php }
echo $_smarty_tpl->tpl_vars['weblang']->value['guide_lianghao'];?>
 <a href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/pcmobile.php?company=<?php echo $_smarty_tpl->tpl_vars['weblang']->value['guide_lt'];?>
">[更多]</a>
<div class="tit-1-sub"><span class="watiload"></span><a class="morehyp" href="javascript:;;" rel="1"><?php echo $_smarty_tpl->tpl_vars['weblang']->value['index_hyp'];?>
</a>
</div>
</div>
<a href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/pcmobile.php?company=<?php echo $_smarty_tpl->tpl_vars['weblang']->value['guide_lt'];?>
"><div class="topNum-left f2"></div></a>
<?php $_smarty_tpl->assign("artvalue" , insert_mobRes (array('num' => $_smarty_tpl->tpl_vars['num']->value, 'company' => $_smarty_tpl->tpl_vars['weblang']->value['guide_lt'], 'isrecom' => 0),$_smarty_tpl), true);?>
<ul class="TBmobileData topNum-right" style="width:936px;">
<?php $_smarty_tpl->_subTemplateRender(($_smarty_tpl->tpl_vars['disk']->value).("/webse/common/moblist.html"), $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('parm'=>$_smarty_tpl->tpl_vars['artvalue']->value['data']), 0, true);
?>
</ul>
</div>
<div class="margintop5"></div>
<div class="topNum">
<div class="tit-1 dx">
<?php if ($_smarty_tpl->tpl_vars['shucity']->value) {
echo $_smarty_tpl->tpl_vars['shucity']->value;
echo $_smarty_tpl->tpl_vars['weblang']->value['guide_dx'];?>

<?php } else {
echo $_smarty_tpl->tpl_vars['weblang']->value['guide_dx'];
echo $_smarty_tpl->tpl_vars['weblang']->value['guide_phone'];?>

<?php }
echo $_smarty_tpl->tpl_vars['weblang']->value['guide_lianghao'];?>
 <a href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/pcmobile.php?company=<?php echo $_smarty_tpl->tpl_vars['weblang']->value['guide_dx'];?>
">[更多]</a>
<div class="tit-1-sub"><span class="watiload"></span><a class="morehyp" href="javascript:;;" rel="1"><?php echo $_smarty_tpl->tpl_vars['weblang']->value['index_hyp'];?>
</a>
</div>
</div>
<a href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/pcmobile.php?company=<?php echo $_smarty_tpl->tpl_vars['weblang']->value['guide_dx'];?>
"><div class="topNum-left f3"></div></a>
<?php $_smarty_tpl->assign("artvalue" , insert_mobRes (array('num' => 16, 'company' => $_smarty_tpl->tpl_vars['weblang']->value['guide_dx'], 'isrecom' => 0),$_smarty_tpl), true);?>
<ul class="TBmobileData topNum-right" style="width:936px;">
<?php $_smarty_tpl->_subTemplateRender(($_smarty_tpl->tpl_vars['disk']->value).("/webse/common/moblist.html"), $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('parm'=>$_smarty_tpl->tpl_vars['artvalue']->value['data']), 0, true);
?>
</ul>
</div>
<div class="margintop5"></div>
<div class="topNum">
<div class="tit-1 xs">
<?php if ($_smarty_tpl->tpl_vars['shucity']->value) {
echo $_smarty_tpl->tpl_vars['shucity']->value;
echo $_smarty_tpl->tpl_vars['weblang']->value['guide_xs'];?>

<?php } else {
echo $_smarty_tpl->tpl_vars['weblang']->value['guide_xs'];
echo $_smarty_tpl->tpl_vars['weblang']->value['guide_phone'];?>

<?php }
echo $_smarty_tpl->tpl_vars['weblang']->value['guide_lianghao'];?>
 <a href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/pcmobile.php?company=<?php echo $_smarty_tpl->tpl_vars['weblang']->value['guide_xs'];?>
">[更多]</a>
<div class="tit-1-sub"><span class="watiload"></span><a class="morehyp" href="javascript:;;" rel="1"><?php echo $_smarty_tpl->tpl_vars['weblang']->value['index_hyp'];?>
</a>
</div>
</div>
<a href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/pcmobile.php?company=<?php echo $_smarty_tpl->tpl_vars['weblang']->value['guide_xs'];?>
"><div class="topNum-left f4"></div></a>
<?php $_smarty_tpl->assign("artvalue" , insert_mobRes (array('num' => 16, 'company' => $_smarty_tpl->tpl_vars['weblang']->value['guide_xs'], 'isrecom' => 0),$_smarty_tpl), true);?>
<ul class="TBmobileData topNum-right" style="width:936px;">
<?php $_smarty_tpl->_subTemplateRender(($_smarty_tpl->tpl_vars['disk']->value).("/webse/common/moblist.html"), $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('parm'=>$_smarty_tpl->tpl_vars['artvalue']->value['data']), 0, true);
?>
</ul>
</div>
<div class="margintop5"></div>


</div>
<div class="margintop5"></div>
<!-- 行业动态开始 -->
<div class="dynamic">
	<section class="dynamic-content">
		<ul>
<?php $_smarty_tpl->assign("artvalue" , insert_getlist (array('type' => "list", 'pid' => 28, 'num' => 3),$_smarty_tpl), true);
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['artvalue']->value, 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>
			<li>
				<div class="dynamic-all clearfix">
					<span><?php echo $_smarty_tpl->tpl_vars['newview']->value['title'];?>
</span>
						<a href="<?php echo $_smarty_tpl->tpl_vars['newview']->value['route'];?>
">更多</a>
				</div>
				<div class="dynamic-text">
<?php $_smarty_tpl->assign("artvalue" , insert_getlist (array('type' => "article", 'pid' => $_smarty_tpl->tpl_vars['newview']->value['id'], 'num' => 5, 'title_num' => 40, 'text_num' => 200),$_smarty_tpl), true);
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['artvalue']->value, 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>
<p><a href="<?php echo $_smarty_tpl->tpl_vars['newview']->value['myurl'];?>
"><i class="fa fa-caret-right" aria-hidden="true"></i> <?php echo $_smarty_tpl->tpl_vars['newview']->value['title'];?>
</a></p>
<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
				</div>
			</li>
<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
		</ul>
	</section>
</div>
<!-- 行业动态结束 -->

<div class="margintop5"></div>

<!-- 链接 -->
<?php
$__section_loop_1_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['link_1']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_1_total = $__section_loop_1_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_1_total !== 0) {
for ($__section_loop_1_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_1_iteration <= $__section_loop_1_total; $__section_loop_1_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
 <?php if ($_smarty_tpl->tpl_vars['link_1']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['type'] == 1) {
$_smarty_tpl->_assignInScope('citylink', ((((($_smarty_tpl->tpl_vars['citylink']->value).("<a target='_blank' href='")).($_smarty_tpl->tpl_vars['link_1']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['link'])).("'>")).($_smarty_tpl->tpl_vars['link_1']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'])).("</a>"));
}?>
 <?php if ($_smarty_tpl->tpl_vars['link_1']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['type'] == 2) {
$_smarty_tpl->_assignInScope('innerlink', ((((($_smarty_tpl->tpl_vars['innerlink']->value).("<a target='_blank' href='")).($_smarty_tpl->tpl_vars['link_1']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['link'])).("'>")).($_smarty_tpl->tpl_vars['link_1']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'])).("</a>"));
}?>
 <?php if ($_smarty_tpl->tpl_vars['link_1']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['type'] == 3) {
$_smarty_tpl->_assignInScope('comlink', ((((($_smarty_tpl->tpl_vars['comlink']->value).("<a target='_blank' href='")).($_smarty_tpl->tpl_vars['link_1']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['link'])).("'>")).($_smarty_tpl->tpl_vars['link_1']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'])).("</a>"));
}
}
}
?>
	<div class="nav-link">
		<div class="lianghao clearfix">
			<div class="lianghao-l">
				<h3>城市靓号</h3>
			</div>
			<div class="lianghao-r"><?php echo $_smarty_tpl->tpl_vars['citylink']->value;?>

			</div>
		</div>
		<div class="lianghao clearfix">
			<div class="lianghao-l">
				<h3>站内导航</h3>
			</div>
			<div class="lianghao-r"><?php echo $_smarty_tpl->tpl_vars['innerlink']->value;?>

			</div>
		</div>
		<div class="lianghao clearfix">
			<div class="lianghao-l">
				<h3>友情链接</h3>
			</div>
			<div class="lianghao-r"><?php echo $_smarty_tpl->tpl_vars['comlink']->value;?>

			</div>
		</div>
	</div>
<!-- 链接 -->

<section class="newss" style="background: #000;">
</section>
<div class="margintop5"></div>
<section class="container07">
  <div class="w1200">
      <ul>
          <li>
          	<div class="boxed">
<div><img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/upload/system/pcindex/img01.png" alt=""><?php echo $_smarty_tpl->tpl_vars['weblang']->value['index_img01'];?>
</div></div>
            </li>
            <li>
            	<div class="boxed">
<div><img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/upload/system/pcindex/img02.png" alt=""><?php echo $_smarty_tpl->tpl_vars['weblang']->value['index_img02'];?>
</div></div>
            </li>
            <li>
            	<div class="boxed">
<div><img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/upload/system/pcindex/img03.png" alt=""><?php echo $_smarty_tpl->tpl_vars['weblang']->value['index_img03'];?>
</div></div>
            </li>
            <li>
            <div class="boxed">
<div><img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/upload/system/pcindex/img04.png" alt=""><?php echo $_smarty_tpl->tpl_vars['weblang']->value['index_img04'];?>
</div></div>
            </li>
        </ul>
    </div>
</section>

<?php echo '<script'; ?>
 language="javascript">
$("a.morehyp").click(function(e){
   e.preventDefault();
   page=Number($(this).attr("rel"))+1;
   if(page>=5){
    page=1;
   }
//   $(this).parents(".topNum").find(".TBmobileData").html("acbd");
   $(this).parents(".topNum").find(".tit-1").find("span").addClass('loadinger');
   href=$(this).parents(".topNum").find(".tit-1").find("a").attr('href');
   var href = href.replace(/pcmobile.php/i,"index.php");
   htmlobj=$.ajax({url:href+"&page="+page,async:false});
   if((htmlobj.responseText).trim()==""){
     alert("没有更多了");   
   }else{
   $(this).parents(".topNum").find(".TBmobileData").html(htmlobj.responseText);
   $(this).attr("rel",page);
   }
   $(this).parents(".topNum").find(".tit-1").find("span").removeClass('loadinger');
});
<?php echo '</script'; ?>
>
<?php $_smarty_tpl->_subTemplateRender("file:webse/common/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</body>
</html>
<?php }
}
}
