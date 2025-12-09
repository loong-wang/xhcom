<?php
/* Smarty version 3.1.33, created on 2021-08-11 18:31:59
  from '/wwwroot/xuanhao.com/skins/default/viewmobile.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_6113a71f52a2b8_07777575',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '34e7876ded8031308f79a0966a3bafb199929826' => 
    array (
      0 => '/wwwroot/xuanhao.com/skins/default/viewmobile.html',
      1 => 1628677918,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:moudel/system/wxshare.html' => 1,
    'file:webse/common/top.html' => 1,
    'file:webse/common/here.html' => 1,
    'file:webse/common/orderform.html' => 1,
    'file:webse/common/left.html' => 1,
    'file:webse/common/bottom.html' => 1,
  ),
),false)) {
function content_6113a71f52a2b8_07777575 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="renderer" content="webkit" />
<title><?php echo $_smarty_tpl->tpl_vars['view']->value['mobile'];?>
-<?php if ($_smarty_tpl->tpl_vars['shucity']->value) {
echo $_smarty_tpl->tpl_vars['shucity']->value;
}
echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['truename'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['name'] : $tmp);?>
</title>
<meta name="keywords" content="<?php echo (($tmp = @(($tmp = @$_smarty_tpl->tpl_vars['view']->value['seo_keyword'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['minfo']->value['seo_keyword'] : $tmp))===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['key'] : $tmp);?>
" />
<meta name="description" content="<?php echo (($tmp = @(($tmp = @$_smarty_tpl->tpl_vars['view']->value['seo_desc'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['minfo']->value['seo_desc'] : $tmp))===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['other'] : $tmp);?>
"/>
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
/webse/statics/js/public.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/statics/js/tab.js"><?php echo '</script'; ?>
>
<link href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/statics/style/Fytx_Tips.css" rel="stylesheet" type="text/css" />
<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/statics/js/Fytx_Tips_Config.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/statics/js/Fytx_Tips.js"><?php echo '</script'; ?>
>
<meta name="robots" contect="all"/>
<?php if ($_smarty_tpl->tpl_vars['setup']->value['sha_actvie']) {
$_smarty_tpl->_subTemplateRender("file:moudel/system/wxshare.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('defpic'=>(($_smarty_tpl->tpl_vars['root']->value).('/upload/system/')).($_smarty_tpl->tpl_vars['setup']->value['sha_logo'])), 0, false);
}?>
</head>

<body>
<?php $_smarty_tpl->_subTemplateRender("file:webse/common/top.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
if ($_smarty_tpl->tpl_vars['act']->value == 'list') {
ob_start();
$_smarty_tpl->_subTemplateRender($_smarty_tpl->tpl_vars['minfo']->value['extend'], $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
$_smarty_tpl->assign('content', ob_get_clean());
}
if ($_smarty_tpl->tpl_vars['act']->value == 'page') {
ob_start();
$_smarty_tpl->_subTemplateRender($_smarty_tpl->tpl_vars['minfo']->value['pagepage'], $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
$_smarty_tpl->assign('content', ob_get_clean());
}?>

<div class="c-main">
<div class="cBox">
<div class="mainpage">

<div class="c-right">
<?php $_smarty_tpl->_subTemplateRender("file:webse/common/here.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('static'=>$_smarty_tpl->tpl_vars['weblang']->value['mob_detail']), 0, false);
?><Br />
<table class="table tbe1" border="0" width="100%" cellspacing="0" cellpadding="6">
          <thead>
            <tr>
              <td width="80px"><strong><?php echo $_smarty_tpl->tpl_vars['weblang']->value['mob_haoma'];?>
</strong></td>
              <td class="mobdetail"><?php echo $_smarty_tpl->tpl_vars['view']->value['mobilespan'];?>
</td>
              <td colspan="2">
<?php if ($_smarty_tpl->tpl_vars['view']->value['issale']) {
} else { ?>
			  <input id="buynow"  type="button" value="立即预定" class="buynow" onclick="TscrollTo('#formele');" /><input id="addcart"  type="button" value="加入购物车" class="addcart" />
<?php }?></td>
              
            </tr>
            <tr>
              <td><strong><?php echo $_smarty_tpl->tpl_vars['weblang']->value['mob_cardfei'];?>
</strong></td>
              <td><span class="h-s"><?php if ($_smarty_tpl->tpl_vars['view']->value['face']) {?><font color="#FF0000"><strong><?php echo $_smarty_tpl->tpl_vars['weblang']->value['mob_face'];?>
</strong></font>
			  <?php } else { ?>
			  <?php echo $_smarty_tpl->tpl_vars['view']->value['price1'];?>
 <?php echo $_smarty_tpl->tpl_vars['weblang']->value['yuan'];?>
</span><?php }?></td>
              <td><strong><?php echo $_smarty_tpl->tpl_vars['weblang']->value['huafei'];?>
：</strong> <?php echo $_smarty_tpl->tpl_vars['view']->value['price3'];?>
 <?php echo $_smarty_tpl->tpl_vars['weblang']->value['yuan'];?>
</td>
              <td></td>
 
            </tr>
			



								
								
								
            <tr>
              <td><strong><?php echo $_smarty_tpl->tpl_vars['weblang']->value['mob_area'];?>
</strong></td>
              <td><?php echo $_smarty_tpl->tpl_vars['view']->value['area'];?>
</td>
              <td colspan="2"><strong><?php echo $_smarty_tpl->tpl_vars['weblang']->value['mob_company'];?>
</strong> <?php echo $_smarty_tpl->tpl_vars['view']->value['company'];?>
</td>
             
             
            </tr>
            <tr>
              <td><strong><?php echo $_smarty_tpl->tpl_vars['weblang']->value['mob_shenming'];?>
</strong></td>
              <td colspan="3"><?php echo $_smarty_tpl->tpl_vars['weblang']->value['mob_shenming_info'];?>
</td>
             
            </tr>

            <tr>
              <td><strong><?php echo $_smarty_tpl->tpl_vars['weblang']->value['mob_tishi'];?>
</strong></td>
              <td colspan="5"><font color="#0000FF"><?php echo $_smarty_tpl->tpl_vars['weblang']->value['mob_tishi_info'];?>
</font></td>
            </tr>
            <tr>
              <td><strong><?php echo $_smarty_tpl->tpl_vars['weblang']->value['mob_remark'];?>
</strong></td>
              <td colspan="5"><font color="#FF0000"><?php echo $_smarty_tpl->tpl_vars['weblang']->value['mob_remark_info'];?>
</font></td>
            </tr>
			
<tr>
              <td valign="top"><strong><?php echo $_smarty_tpl->tpl_vars['weblang']->value['mob_taocan'];?>
</strong></td>
              <td colspan="5">
<?php $_smarty_tpl->assign("artvalue" , insert_gettags (array('id' => 0, 'prodir' => $_smarty_tpl->tpl_vars['prodir']->value, 'pid' => 0, 'num' => 1, 'title_num' => 20, 'text_num' => 200, 'tags' => $_smarty_tpl->tpl_vars['view']->value['init']),$_smarty_tpl), true);
if ($_smarty_tpl->tpl_vars['artvalue']->value) {
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['artvalue']->value, 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
echo $_smarty_tpl->tpl_vars['newview']->value['content'];?>

<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);
} else {
echo $_smarty_tpl->tpl_vars['view']->value['init'];?>

<?php }?>

</td>
</tr>
			
			
          </thead>
        </table>
<?php echo '<script'; ?>
 language="javascript">
  function TscrollTo(element,speed) {
    if(!speed){
      speed = 300;
    }
    if(!element){
      $("html,body").animate({scrollTop:0},speed);
    }else{
      if(element.length>0){
        $("html,body").animate({scrollTop:$(element).offset().top},speed);
      }
    }
  }
  
$("#addcart").click(function(){
  htmlobj=$.ajax({url:"<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/addcart.php?act=addCart&id=<?php echo $_smarty_tpl->tpl_vars['view']->value['id'];?>
",async:false});
  location.href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/addcart.php";
//  $.confirm(htmlobj.responseText,"如果想查看购物车里所有内容，请点确定。");
//  $.isok=function(){
//    location.href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/addcart.php";
//  }
//  $.iscancel=function(){}





}); 
 
 
  
  
  
<?php echo '</script'; ?>
>
		
<div style="margin-top: 5px;"><center><img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/upload/system/mobdet.png"></center></div>	
<?php if ($_smarty_tpl->tpl_vars['view']->value['issale']) {
} else {
$_smarty_tpl->_subTemplateRender("file:webse/common/orderform.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('formview'=>1), 0, false);
}?>
</div>

<?php $_smarty_tpl->_subTemplateRender("file:webse/common/left.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('mod'=>"view"), 0, false);
?>
</div>

</div></div>



<?php $_smarty_tpl->_subTemplateRender("file:webse/common/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

</body>

</html><?php }
}
