<?php
/* Smarty version 3.1.33, created on 2020-06-19 17:41:45
  from '/wwwroot/xuanhao.com/skins/default/pcmobile.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5eec8859e5e404_40674631',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'd3691cc5ee1f040f00655edb8e36900019c571bf' => 
    array (
      0 => '/wwwroot/xuanhao.com/skins/default/pcmobile.html',
      1 => 1592559704,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:moudel/system/wxshare.html' => 1,
    'file:webse/common/top.html' => 1,
    'file:webse/common/bottom.html' => 1,
  ),
),false)) {
function content_5eec8859e5e404_40674631 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/wwwroot/xuanhao.com/include/colib/plugins/modifier.replace.php','function'=>'smarty_modifier_replace',),));
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="renderer" content="webkit" />
<title><?php if ($_smarty_tpl->tpl_vars['shucity']->value) {
echo $_smarty_tpl->tpl_vars['shucity']->value;
}
echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['truename'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['name'] : $tmp);?>
-选号中心</title>
<meta name="keywords" content="<?php echo (($tmp = @(($tmp = @$_smarty_tpl->tpl_vars['view']->value['seo_keyword'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['minfo']->value['seo_keyword'] : $tmp))===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['key'] : $tmp);?>
" />
<meta name="description" content="<?php echo (($tmp = @(($tmp = @$_smarty_tpl->tpl_vars['view']->value['seo_desc'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['minfo']->value['seo_desc'] : $tmp))===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['other'] : $tmp);?>
"/>
<link href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/fontawesome/css/fontawesome.css" rel="stylesheet" type="text/css" />
<link href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/fontawesome/css/all.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/3party/css/layui.css"  media="all">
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

<meta name="robots" contect="all"/>
<?php if ($_smarty_tpl->tpl_vars['setup']->value['sha_actvie']) {
$_smarty_tpl->_subTemplateRender("file:moudel/system/wxshare.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('defpic'=>(($_smarty_tpl->tpl_vars['root']->value).('/upload/system/')).($_smarty_tpl->tpl_vars['setup']->value['sha_logo'])), 0, false);
}?>
</head>

<body>
<?php $_smarty_tpl->_subTemplateRender("file:webse/common/top.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>




<div class="container-main">

<div class="searchItem">
<table>
<tr><th>模糊搜索：</th><td>
<form class="numsub" method="post" action="<?php echo $_smarty_tpl->tpl_vars['keywordurl']->value;?>
">
<input name="keyword" type="text" id="keyword" placeholder="输入要包含的数字" value="<?php echo $_GET['keyword'];?>
" class="keyword" /> 

<input <?php if ($_GET['lastkey'] != 1) {?>checked="checked"<?php }?> name="lastkey" type="radio" value="" /> 任意 <input <?php if ($_GET['lastkey'] == 2) {?>checked="checked"<?php }?> name="lastkey" type="radio" value="2" /> 开头 <input <?php if ($_GET['lastkey'] == 1) {?>checked="checked"<?php }?> name="lastkey" type="radio" value="1" /> 尾数 


<input type="submit" value="确定" /> <input type="button" value="清空" class="btnCancel" id="firstcan" />
</form>

<?php if ($_GET['keyword']) {?>
 <?php if ($_GET['lastkey'] != 1) {?>
  <?php $_smarty_tpl->_assignInScope('selected', ((((($_smarty_tpl->tpl_vars['selected']->value).('<a href="')).($_smarty_tpl->tpl_vars['keywordurl']->value)).('">任意：')).($_GET['keyword'])).('<i></i></a>'));?>
 <?php }?>
 <?php if ($_GET['lastkey'] == 1) {?>
  <?php $_smarty_tpl->_assignInScope('selected', ((((($_smarty_tpl->tpl_vars['selected']->value).('<a href="')).($_smarty_tpl->tpl_vars['keywordurl']->value)).('">尾数：')).($_GET['keyword'])).('<i></i></a>'));?>
 <?php }
}?>
 


</td></tr>

<tr><th>按位搜索：</th><td>
<form class="numsub" method="post" action="<?php echo $_smarty_tpl->tpl_vars['numburl']->value;?>
">
<div class="searchNum" id="searchNum">
<ul>		
<li><input name="d1" type="text" maxlength="1" value="1" readonly="readonly" class="layui-disabled" /></li>
<li><input name="d2" type="text" maxlength="1" value="<?php echo $_GET['d2'];?>
"   /></li>
<li><input name="d3" type="text" maxlength="1" value="<?php echo $_GET['d3'];?>
"  /></li>
<li><input name="d4" type="text" maxlength="1" value="<?php echo $_GET['d4'];?>
"  /></li>
<li><input name="d5" type="text" maxlength="1" value="<?php echo $_GET['d5'];?>
"  /></li>
<li><input name="d6" type="text" maxlength="1" value="<?php echo $_GET['d6'];?>
"  /></li>
<li><input name="d7" type="text" maxlength="1" value="<?php echo $_GET['d7'];?>
"  /></li>
<li><input name="d8" type="text" maxlength="1" value="<?php echo $_GET['d8'];?>
"  /></li>
<li><input name="d9" type="text" maxlength="1" value="<?php echo $_GET['d9'];?>
"  /></li>
<li><input name="d10" type="text" maxlength="1" value="<?php echo $_GET['d10'];?>
"  /></li>
<li><input name="d11" type="text" maxlength="1" value="<?php echo $_GET['d11'];?>
"  /></li>
<li><input type="submit" value="确定" /> <input type="button" value="清空" class="btnCancel" /></li>
<li class="bigfont">←不确定则留空</li>
</ul>
</div>
</form>
</td></tr>
<?php if ($_GET['d2'] || $_GET['d3'] || $_GET['d4'] || $_GET['d5'] || $_GET['d6'] || $_GET['d7'] || $_GET['d8'] || $_GET['d9'] || $_GET['d10'] || $_GET['d11']) {
$_smarty_tpl->_assignInScope('d1', 1);
$_smarty_tpl->_assignInScope('d2', (($tmp = @$_GET['d2'])===null||$tmp==='' ? "?" : $tmp));
$_smarty_tpl->_assignInScope('d3', (($tmp = @$_GET['d3'])===null||$tmp==='' ? "?" : $tmp));
$_smarty_tpl->_assignInScope('d4', (($tmp = @$_GET['d4'])===null||$tmp==='' ? "?" : $tmp));
$_smarty_tpl->_assignInScope('d5', (($tmp = @$_GET['d5'])===null||$tmp==='' ? "?" : $tmp));
$_smarty_tpl->_assignInScope('d6', (($tmp = @$_GET['d6'])===null||$tmp==='' ? "?" : $tmp));
$_smarty_tpl->_assignInScope('d7', (($tmp = @$_GET['d7'])===null||$tmp==='' ? "?" : $tmp));
$_smarty_tpl->_assignInScope('d8', (($tmp = @$_GET['d8'])===null||$tmp==='' ? "?" : $tmp));
$_smarty_tpl->_assignInScope('d9', (($tmp = @$_GET['d9'])===null||$tmp==='' ? "?" : $tmp));
$_smarty_tpl->_assignInScope('d10', (($tmp = @$_GET['d10'])===null||$tmp==='' ? "?" : $tmp));
$_smarty_tpl->_assignInScope('d11', (($tmp = @$_GET['d11'])===null||$tmp==='' ? "?" : $tmp));
$_smarty_tpl->_assignInScope('dnum', (((((((((($_smarty_tpl->tpl_vars['d1']->value).($_smarty_tpl->tpl_vars['d2']->value)).($_smarty_tpl->tpl_vars['d3']->value)).($_smarty_tpl->tpl_vars['d4']->value)).($_smarty_tpl->tpl_vars['d5']->value)).($_smarty_tpl->tpl_vars['d6']->value)).($_smarty_tpl->tpl_vars['d7']->value)).($_smarty_tpl->tpl_vars['d8']->value)).($_smarty_tpl->tpl_vars['d9']->value)).($_smarty_tpl->tpl_vars['d10']->value)).($_smarty_tpl->tpl_vars['d11']->value));?>
 <?php $_smarty_tpl->_assignInScope('selected', ((((($_smarty_tpl->tpl_vars['selected']->value).('<a href="')).($_smarty_tpl->tpl_vars['numburl']->value)).('">按位：')).($_smarty_tpl->tpl_vars['dnum']->value)).('<i></i></a>'));
}?>



<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['webpc']->value, 'newview', false, 'keytop', 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['keytop']->value => $_smarty_tpl->tpl_vars['newview']->value) {
if ($_GET[$_smarty_tpl->tpl_vars['keytop']->value] != null && $_smarty_tpl->tpl_vars['newview']->value['typei'] == 'multi') {
$_smarty_tpl->_assignInScope('explodevalue', explode("|",$_GET[$_smarty_tpl->tpl_vars['keytop']->value]));
}?>
<tr <?php if ($_smarty_tpl->tpl_vars['newview']->value['hiden'] == 1) {?> style=" display:none;"<?php }?>><th><?php echo $_smarty_tpl->tpl_vars['newview']->value['name'];
if ($_smarty_tpl->tpl_vars['newview']->value['name']) {?>：<?php }?></th><td style="line-height:200%;">
<?php if (!$_smarty_tpl->tpl_vars['newview']->value['hideall']) {?><a class='<?php if ($_GET[$_smarty_tpl->tpl_vars['keytop']->value] == '') {?>selected<?php }?>'  href='<?php echo (($tmp = @$_smarty_tpl->tpl_vars['newview']->value['allurl'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['newview']->value['url'] : $tmp);?>
'><?php echo $_smarty_tpl->tpl_vars['weblang']->value['top_all_select'];?>
</a><?php }?>
 <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['newview']->value['keyvalue'], 'newviewed', false, 'key', 'fooed', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['key']->value => $_smarty_tpl->tpl_vars['newviewed']->value) {
?>
<a class='
<?php if ($_GET[$_smarty_tpl->tpl_vars['keytop']->value] != null && $_smarty_tpl->tpl_vars['newview']->value['typei'] != 'multi' && $_GET[$_smarty_tpl->tpl_vars['keytop']->value] == $_smarty_tpl->tpl_vars['key']->value) {?>
selected
<?php if (!$_smarty_tpl->tpl_vars['newview']->value['hideall']) {
$_smarty_tpl->_assignInScope('delurl', $_smarty_tpl->tpl_vars['newview']->value['url']);
$_smarty_tpl->_assignInScope('selected', ((((($_smarty_tpl->tpl_vars['selected']->value).('<a href="')).($_smarty_tpl->tpl_vars['newview']->value['url'])).('">')).($_smarty_tpl->tpl_vars['newviewed']->value[0])).('<i></i></a>'));
}
}?>


<?php if ($_GET[$_smarty_tpl->tpl_vars['keytop']->value] != null && $_smarty_tpl->tpl_vars['newview']->value['typei'] == 'multi') {
$_smarty_tpl->_assignInScope('explodevalue', explode("|",$_GET[$_smarty_tpl->tpl_vars['keytop']->value]));
if (in_array(smarty_modifier_replace($_smarty_tpl->tpl_vars['key']->value,'|',''),$_smarty_tpl->tpl_vars['explodevalue']->value)) {?>
selected
<?php $_smarty_tpl->_assignInScope('mulurl', $_smarty_tpl->tpl_vars['newview']->value['url']);
$_smarty_tpl->_assignInScope('mulurl', smarty_modifier_replace($_smarty_tpl->tpl_vars['mulurl']->value,$_smarty_tpl->tpl_vars['key']->value,''));
$_smarty_tpl->_assignInScope('delurl', $_smarty_tpl->tpl_vars['mulurl']->value);
$_smarty_tpl->_assignInScope('selected', ((((($_smarty_tpl->tpl_vars['selected']->value).('<a href="')).($_smarty_tpl->tpl_vars['mulurl']->value)).('">')).($_smarty_tpl->tpl_vars['newviewed']->value[0])).('<i></i></a>'));
}
}?>
' href='<?php echo (($tmp = @$_smarty_tpl->tpl_vars['delurl']->value)===null||$tmp==='' ? $_smarty_tpl->tpl_vars['newviewed']->value['url'] : $tmp);?>
'><?php echo $_smarty_tpl->tpl_vars['newviewed']->value[0];
if ($_smarty_tpl->tpl_vars['delurl']->value) {?><i style="color:#FC862E;">&times;</i><?php }
$_smarty_tpl->_assignInScope('delurl', '');?></a> <?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);
echo $_smarty_tpl->tpl_vars['newview']->value['addhtml'];?>
</td></tr>
<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
</table>
<div class="currentItem"><span>已选条件：</span><?php echo $_smarty_tpl->tpl_vars['selected']->value;?>
<a href='<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/pcmobile.php?' class='sel_clr'>清空选项</a> <span class="bigfont" style="color:Red;">备注：筛选条件太多会导致部分号码无法显示，如果没有合适的号码，请适当减少筛选条件。</span></div>


</div>
<!--号码筛选 end-->
<div class="margintop5"></div>
<!--靓号 begin-->
<div>
<!--begin-->

<div class="so-titBar">


<a <?php if ($_smarty_tpl->tpl_vars['orderby']->value == '') {?>class="cur"<?php }?> href="<?php echo $_smarty_tpl->tpl_vars['defat']->value;?>
">默认排序</a> <a <?php if ($_smarty_tpl->tpl_vars['orderby']->value == 2) {?>class="cur"<?php }?> href="<?php echo $_smarty_tpl->tpl_vars['defat']->value;?>
&orderby=2">价格由低至高</a> <a <?php if ($_smarty_tpl->tpl_vars['orderby']->value == 1) {?>class="cur"<?php }?> href="<?php echo $_smarty_tpl->tpl_vars['defat']->value;?>
&orderby=1">价格由高至低</a> <a <?php if ($_smarty_tpl->tpl_vars['orderby']->value == 3) {?>class="cur"<?php }?> href="<?php echo $_smarty_tpl->tpl_vars['defat']->value;?>
&orderby=3">按号码升序</a> <a <?php if ($_smarty_tpl->tpl_vars['orderby']->value == 4) {?>class="cur"<?php }?> href="<?php echo $_smarty_tpl->tpl_vars['defat']->value;?>
&orderby=4">按号码降序</a> <a <?php if ($_smarty_tpl->tpl_vars['orderby']->value == 5) {?>class="cur"<?php }?> href="<?php echo $_smarty_tpl->tpl_vars['defat']->value;?>
&orderby=5">按更新时间</a>
</div>


<?php $_smarty_tpl->assign("artvalue" , insert_mobRes (array('showpage' => 1),$_smarty_tpl), true);?>
<div class="topNum">
<ul class="TBmobileData" style="border-right:0;">
<?php $_smarty_tpl->_subTemplateRender(($_smarty_tpl->tpl_vars['disk']->value).("/webse/common/moblist.html"), $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('parm'=>$_smarty_tpl->tpl_vars['artvalue']->value['data'],'showerror'=>1,'fixborder'=>5), 0, true);
?>
</ul>
</div>
<ul class="pagination"><?php echo $_smarty_tpl->tpl_vars['artvalue']->value['btpage'];?>
</ul>





</div>


</div>


<?php echo '<script'; ?>
 type="text/javascript">
    $(document).ready(function () {
	  $("form.pricesub").submit(function(e){
	    e.preventDefault();
		action="<?php echo $_smarty_tpl->tpl_vars['priceurl']->value;?>
";
		price1_min=$(this).find('input[name="price1_min"]').val();
		price1_min=(price1_min=="")?0:price1_min;
		price1_max=$(this).find('input[name="price1_max"]').val();
		price1_max=(price1_max=="")?0:price1_max;
		pricebet=price1_min+"-"+price1_max;
		location.href=action+"&pricebet="+pricebet;
	  });
	
	
	  $("form.numsub").submit(function(e){
        e.preventDefault();
		that=this;
        action=$(that).attr("action");
		$.each($(that).find("input:text,input:checkbox:checked,input:radio:checked"),function(i, item){
           if($(this).val().trim()) action=action+"&"+$(this).attr('name')+"="+$(this).val();
	    });
	 
	    location.href=action;
	  });
	  
	  
	  $(".btnCancel").click(function () {
	    that=$(this).parents("form");
		action=$(that).attr("action");
        $.each($(that).find("input:text,input:checkbox:checked"),function(i, item){     
           $(this).val('');
		   $(this).prop("checked",false);
	    });
       location.href=action;
    })
	
$(".cancellist").click(function () {
 $('#firstcan').trigger("click");
});








	
$("#searchNum").find("input").keyup(function(event){

            switch(event.which){

                case 8://back
                $(this).parents("li").prev().find("input:not(.layui-disabled)").focus();break;

                case 37://left
                $(this).parents("li").prev().find("input:not(.layui-disabled)").focus();break;


                case 39://right
                $(this).parents("li").next().find("input").focus();break;

                default:

                    var t=$(this).val();

                    var reg=/[\d]/g;

                    if (reg.test(t)){
                        $(this).parents("li").next().find("input").focus();

                        $("#txtKeyword").val('');

                    }

                    else{

                        t=t.replace(/[^\d]/g,'');

                        $(this).val(t);

                    }

                    break;

            }

});



	  
	  
	});


<?php echo '</script'; ?>
>
<?php $_smarty_tpl->_subTemplateRender("file:webse/common/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

</body>

</html><?php }
}
