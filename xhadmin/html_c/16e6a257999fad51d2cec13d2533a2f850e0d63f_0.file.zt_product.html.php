<?php
/* Smarty version 3.1.33, created on 2020-04-24 14:22:38
  from 'E:\web\lh.020jt.com\syadmin\skins\default\zt_product.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ea285ae028994_33030514',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '16e6a257999fad51d2cec13d2533a2f850e0d63f' => 
    array (
      0 => 'E:\\web\\lh.020jt.com\\syadmin\\skins\\default\\zt_product.html',
      1 => 1587709351,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:model/uploadfile.html' => 5,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5ea285ae028994_33030514 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>


<!--根据用户选择是否调用可视化代码库-->

<?php echo '<script'; ?>
 language="javascript" src="../include/fckeditor/fckeditor.js"><?php echo '</script'; ?>
>






<?php echo '<script'; ?>
 src="js/date-time/bootstrap-datepicker.min.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 src="js/date-time/bootstrap-timepicker.min.js"><?php echo '</script'; ?>
>
<link rel="stylesheet" href="skins/default/images/datepicker.css" />
<link rel="stylesheet" href="skins/default/images/bootstrap-timepicker.css" />





<?php echo '<script'; ?>
 type="text/JavaScript">
function html_encode(str)
	{
		var s = "";
		if (str.length == 0) return "";
		s = str.replace(/"/g, "&quot;");
		s = s.replace(/'/g, "&#039;");
		return s;
}

<!--
function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}
//-->
<?php echo '</script'; ?>
>
<SCRIPT language=JavaScript>
function demo_1_5() {
//    var content = {
//        state1: {
//            content: '重新选择目录，需要刷新页面（所作修改无效），是否继续？',
//             buttons: { '继续': 1, '取消': 0 },
//            buttonsFocus: 0,
//            submit: function (v, h, f) {
//                if (v == 0) {
//                    return true; // close the window
//                }
//                else {
//                   location.href='main.php';
//                }
//                return false;
//            }
//        }
//    };
//
//    $.jBox(content);
}
-->
</SCRIPT>

<?php echo '<script'; ?>
 type="text/javascript" src="js/jquery.dragsort-0.5.2.min.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 type="text/javascript" src="js/ZeroClipboard.js"><?php echo '</script'; ?>
>
</HEAD>
<BODY>


<div class="col-xs-12 col-lg-10">






<ul class="nav nav-tabs">
<li class="active"><a href="javascript:<?php if ($_smarty_tpl->tpl_vars['act']->value == "list") {?>;;<?php } else { ?>history.go(-1);<?php }?>">文章管理</a></li>
</ul>
<?php if ($_smarty_tpl->tpl_vars['act']->value == "list") {?>


<FORM name="templetser" action="product.php" method="get">
<input name="act" type="hidden" id="act" value="list">
<input name="ser" type="hidden" id="ser" value="1">

<div class="panel panel-info">
<div class="panel-heading">信息搜索</div>
<div class="panel-body">
<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">选择目录</label>
<div class="col-sm-3">
<select class="form-control" name="did" id="did">
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['did'] == 0) {?>selected<?php }?>>根目录</option>
<?php echo $_smarty_tpl->tpl_vars['product_dir_top']->value;?>

</select>
</div>
<div class="col-sm-3">

<select name="key" class="form-control" id="key">					 
<option value="id" <?php if ($_smarty_tpl->tpl_vars['key']->value == "id") {?>selected<?php }?>>id</option>
<option value="cn_title" <?php if ($_smarty_tpl->tpl_vars['key']->value == "cn_title" || $_smarty_tpl->tpl_vars['ser']->value != 1) {?>selected<?php }?>><?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
文名称</option>  
<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?><option value="tk_title" <?php if ($_smarty_tpl->tpl_vars['key']->value == "tk_title") {?>selected<?php }?>><?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
文名称</option><?php }?>
<option value="en_title" <?php if ($_smarty_tpl->tpl_vars['key']->value == "en_title") {?>selected<?php }?>><?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
文名称</option>     
</select>



</div>
<div class="col-sm-3">
<select name="available" id="select2" class="form-control">
<option value="1" >有效</option>
<option value="0" selected>无效</option>
<option value="2" selected>不限</option>
</select>
</div>
</div>



<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">排序条件</label>
<div class="col-sm-3">

<select class="form-control" name="order" id="order">
<option value="id" <?php if ($_smarty_tpl->tpl_vars['order']->value == "id") {?>selected<?php }?>>id</option>
<option value="compositor" <?php if ($_smarty_tpl->tpl_vars['order']->value == "compositor" || $_smarty_tpl->tpl_vars['ser']->value != 1) {?>selected<?php }?>>排序</option>
<option value="time" <?php if ($_smarty_tpl->tpl_vars['order']->value == "time") {?>selected<?php }?>>时间</option>
<option value="en_title" <?php if ($_smarty_tpl->tpl_vars['order']->value == "en_title") {?>selected<?php }?>><?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
文名</option>
<option value="hits" <?php if ($_smarty_tpl->tpl_vars['order']->value == "hits") {?>selected<?php }?>>点击量</option>
<option value="hot" <?php if ($_smarty_tpl->tpl_vars['order']->value == "hot") {?>selected<?php }?>>热门</option>
<option value="news" <?php if ($_smarty_tpl->tpl_vars['order']->value == "news") {?>selected<?php }?>>最新</option>
<option value="ontop" <?php if ($_smarty_tpl->tpl_vars['order']->value == "ontop") {?>selected<?php }?>>置顶</option>

</select>
						
						
		
</div>


<div class="col-sm-3">
<select class="form-control" name="sc" id="sc">
<option value="desc"  <?php if ($_smarty_tpl->tpl_vars['sc']->value == "desc") {?>selected<?php }?>>降序</option>
<option value="asc"  <?php if ($_smarty_tpl->tpl_vars['sc']->value == "asc") {?>selected<?php }?>>升序</option> 
</select>		
</div>

<div class="col-sm-3">
<select name="pe" id="pe" class="form-control">
 <option value="1" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "1") {?>selected<?php }?>>1</option>
                        <option value="2" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "2") {?>selected<?php }?>>2</option>
                        <option value="5" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "5") {?>selected<?php }?>>5</option>
                        <option value="8" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "8") {?>selected<?php }?>>8</option>
                        <option value="10" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "10" || $_smarty_tpl->tpl_vars['ser']->value != 1) {?>selected<?php }?>>10</option>
                        <option value="12" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "12") {?>selected<?php }?>>12</option>
                        <option value="15" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "15") {?>selected<?php }?>>15</option>
                        <option value="20" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "20") {?>selected<?php }?>>20</option>
                        <option value="25" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "25") {?>selected<?php }?>>25</option>
                        <option value="30" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "30") {?>selected<?php }?>>30</option>
                        <option value="50" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "50") {?>selected<?php }?>>50</option>
                        <option value="70" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "70") {?>selected<?php }?>>70</option>
                        <option value="85" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "85") {?>selected<?php }?>>85</option>
                        <option value="100" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "100") {?>selected<?php }?>>100</option>
                        <option value="200" <?php if ($_smarty_tpl->tpl_vars['pe']->value == "200") {?>selected<?php }?>>200</option>
</select>
</div>
</div>


<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">筛选时间段</label>

                <div class="form_date col-lg-8 col-xs-12 col-md-2 col-sm-3 pull-left">
                    <input name="stime" class="date-picker form-control" size="16" type="text" value="<?php echo $_smarty_tpl->tpl_vars['stime']->value;?>
" readonly  data-date-format="yyyy-mm-dd"  data-rule-required="true" data-msg-required="请选择初始日期">
                </div><label for="dtp_input2" class="pull-left control-label">-</label>
                <div class="form_date col-lg-8 col-xs-12 col-md-2 pull-left col-sm-3">
                    <input name="etime" class="date-picker form-control" size="16" type="text" value="<?php echo $_smarty_tpl->tpl_vars['etime']->value;?>
" readonly  data-date-format="yyyy-mm-dd"  data-rule-required="true" data-msg-required="请选择结束日期">
                </div>
</div>




<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">搜索关键词</label>
<div class="col-sm-6 col-lg-8 col-xs-12">
<input name="ss" type="text" class="form-control" value="<?php if ($_smarty_tpl->tpl_vars['ser']->value == 1) {
echo $_smarty_tpl->tpl_vars['ss']->value;
}?>" placeholder="请输入搜索关键词">
</div>
<div class="pull-right col-xs-12 col-sm-3 col-lg-2"><button class="btn btn-default"><i class="fa fa-search"></i> 搜索</button></div>
</div>







</div>
</div>
</FORM>



<?php if ($_smarty_tpl->tpl_vars['issub']->value) {?>

<div class="panel-body">

<label class="col-xs-12 col-sm-3 col-md-2 control-label">请先选择子目录：</label>
<div class="col-sm-6 col-lg-8 col-xs-12">
<select class="form-control" onChange="MM_jumpMenu('this',this,0)">
<option value="0">请选择</option>
<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['issub']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
$_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last'] = ($__section_loop_0_iteration === $__section_loop_0_total);
?>
<option value="<?php echo $_smarty_tpl->tpl_vars['issub']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['u'];?>
">
<?php echo $_smarty_tpl->tpl_vars['issub']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['cn_title'];?>

</option>
<?php
}
}
?>
</select>
</div>
</div>


<?php } else { ?>

<?php if ($_smarty_tpl->tpl_vars['upload_by_csv']->value && $_smarty_tpl->tpl_vars['showcsv']->value) {?>

<form action="product.php?act=savecsv" enctype="multipart/form-data" method="post">
<input name="did" type="hidden" value="<?php echo $_GET['did'];?>
">
<div class="panel-body">
<div class="col-sm-5"><a class="btn btn-primary" href="product.php?act=create&did=<?php echo $_GET['did'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
"><i class="fa fa-plus"></i> 添加信息</a>
<a target="_blank" class="btn btn-default" href="product.php?act=createcsv&did=<?php echo $_GET['did'];?>
"> 生成CSV文件[最多批量200条记录]</a></div>
<div class="col-sm-5"><input name="csvfile" class="form-control" type="file" accept=".csv" />
</div>
<div class="col-sm-2"><button class="btn btn-default"> 导入</button></div>
</div>
</form>
<?php } else { ?>
<div class="input-group clearfix form-group"><a class="btn btn-primary" href="product.php?act=create&did=<?php echo $_GET['did'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
"><i class="fa fa-plus"></i> 添加信息</a></div>
<?php }?>


<?php }?>




<form action="product.php?act=groupconfirm&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
" method="post">
<div class="cleatfix">
<div class="panel panel-info">
<div class="panel-heading">信息管理</div>
<div class="panel-body">
<div class="table-responsive panel-body">
<table class="table table-hover">
					<thead>
						<tr>
						<th style="width:30px"></th>
							<th class="row-hover">标题<i></i></th>
							<th style="width:80px;">目录<i></i></th>
							<th style="width:120px;">图片<i></i></th>
							<th class="text-center" style="width:130px;">自定义属性<Br />
[审] [热] [新] [顶]<i></i></th>
                            <th style="width:50px;">显示</th>
							<th style="width:106px;">排序</th>

							<th style="width:80px;">操作</th>
						</tr>


		
		
			</thead>
					<tbody id="table-hover">
 <?php
$__section_loop_1_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['product_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_1_total = $__section_loop_1_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_1_total !== 0) {
for ($__section_loop_1_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_1_iteration <= $__section_loop_1_total; $__section_loop_1_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
$_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last'] = ($__section_loop_1_iteration === $__section_loop_1_total);
?>
<tr>
<td class="moveid"><input name="moderate[]" type="checkbox" id="moderate" value="<?php echo $_smarty_tpl->tpl_vars['product_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
"></td>
<td><a target="_blank" href="../<?php echo $_smarty_tpl->tpl_vars['product_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['prefix'];?>
/p-<?php echo $_smarty_tpl->tpl_vars['product_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['route'];?>
"><?php echo $_smarty_tpl->tpl_vars['product_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['cn_title'];?>
</a></td>
<td><?php echo $_smarty_tpl->tpl_vars['product_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['d_title'];?>
</td>
<td><?php if ($_smarty_tpl->tpl_vars['product_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['pic']) {?><img height="60" src="../upload/system/<?php echo $_smarty_tpl->tpl_vars['product_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['pic'];?>
"><?php }?></td>
<td class="text-center"><?php if ($_smarty_tpl->tpl_vars['product_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['passed'] == 1) {?><img src="skins/default/images/check_inline.gif" width="12" height="14" border="0" /><?php } else { ?><img src="skins/default/images/decline_inline.gif" width="12" height="14" /><?php }?> <?php if ($_smarty_tpl->tpl_vars['product_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['hot'] == 1) {?><img src="skins/default/images/check_inline.gif" width="12" height="14" border="0" /><?php } else { ?><img src="skins/default/images/decline_inline.gif" width="12" height="14" /><?php }?> <?php if ($_smarty_tpl->tpl_vars['product_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['news'] == 1) {?><img src="skins/default/images/check_inline.gif" width="12" height="14" border="0" /><?php } else { ?><img src="skins/default/images/decline_inline.gif" width="12" height="14" /><?php }?> <?php if ($_smarty_tpl->tpl_vars['product_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['ontop'] == 1) {?><img src="skins/default/images/check_inline.gif" width="12" height="14" border="0" /><?php } else { ?><img src="skins/default/images/decline_inline.gif" width="12" height="14" /><?php }?></td>
<td class="text-center"><?php if ($_smarty_tpl->tpl_vars['product_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['available'] == 1) {?><img src="skins/default/images/check_inline.gif" width="12" height="14" border="0" /><?php } else { ?><img src="skins/default/images/decline_inline.gif" width="12" height="14" /><?php }?></td>
<td class="manage-menu nosort">
<input type="text" class="form-control text-right" name="compositor[<?php echo $_smarty_tpl->tpl_vars['product_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
]" value="<?php echo $_smarty_tpl->tpl_vars['product_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['compositor'];?>
">
</td>
<td class="manage-menu nosort">
<a href="product.php?act=edit&id=<?php echo $_smarty_tpl->tpl_vars['product_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">编辑</a> <a href="product.php?act=delconfirm&id=<?php echo $_smarty_tpl->tpl_vars['product_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">删除</a>

</td>
</tr>
<?php
}
}
?>
				
</tbody>
				</table>
</div>
</div>
</div></div>
<br /><br /><br />


<input type="hidden" class="form-control" name="displayorder" value="<?php
$__section_loop_2_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['product_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_2_total = $__section_loop_2_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_2_total !== 0) {
for ($__section_loop_2_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_2_iteration <= $__section_loop_2_total; $__section_loop_2_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
$_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last'] = ($__section_loop_2_iteration === $__section_loop_2_total);
echo $_smarty_tpl->tpl_vars['product_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['compositor'];
if (!(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last'] : null)) {?>,<?php }
}
}
?>">

<?php echo '<script'; ?>
 language="javascript">
//function saveOrder(){
//var data = $("#table-hover .moveid").map(function() { return $(this).children("input").val(); }).get();
////$("input[name=cn_parameter_1]").val(data.join("@@@"));
//ids=data;
//displayorder=$("input[name='displayorder']").val();
//$.ajax(  
//    {  
//      type:"GET", //用POST方法  
//      url:"product.php", //向这个页面传值  
//	  data:"act=reorder&ids="+ids+"&displayorder="+displayorder, //传的数据是这样  
//      success:function(data,textStatus)  
//      {  
//	  alert(data); 
//      },  
//      error:function(){  
//         alert("Error,please try again"); //出现问题时提示  
//      }  
//})
//}
//$("#table-hover").dragsort({ dragSelector: "tr", dragBetween: false,dragSelectorExclude:".nosort", dragEnd: saveOrder});
<?php echo '</script'; ?>
>





<div class="navbar-fixed-bottom bg-success " >
<div class="container">
<input name="button" type="button" class="btn btn-primary col-lg-1" value="全选"  onclick='CheckAll(this.form,9)'>
<input type="submit" class="btn btn-danger" value="提交" /> 
<input type="radio" name="operation" value="compositor" checked="checked"  />
<font color="#0066ff">排序</font>
<input type="radio" name="operation" value="passed" />
<font color="#006600">审核</font>
<input type="radio" name="operation" value="hot" />
<font color="#FF5B5B">热门</font>
<input type="radio" name="operation" value="news" />
<font color="#333">最新</font>
<input type="radio" name="operation" value="ontop" />
<font color="#006600">置顶</font>
<input type="radio" name="operation" value="available" /><font color="#0066ff"> 显示</font>
<input name="operation" type="radio" value="del" /><font color="#FF5B5B"> 删除</font>



<input type="radio" name="operation" value="move">
<font color="#006600">批移至: </font>

<select class="" name="did" id="did">

<option value="0" <?php if ($_smarty_tpl->tpl_vars['did']->value == 0 || $_smarty_tpl->tpl_vars['ser']->value != 1) {?>selected="selected"<?php }?>>所有目录</option>
<?php echo $_smarty_tpl->tpl_vars['product_dir_bottom']->value;?>

</select>
<div class="clearfix"></div>
<div class="text-center center-block"><?php echo $_smarty_tpl->tpl_vars['page']->value;?>
</div>
</div>
</div>
</form>


<?php }?>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "create" || $_smarty_tpl->tpl_vars['act']->value == "edit") {
echo '<script'; ?>
 src="js/sisyphus.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 language="javascript">
$( function() {
$(".alert").hide();
$("#defaultForm").sisyphus({
locationBased: true,
timeout: 20,
autoRelease: true,
onSave: function() {
$(".alert").show();$(".alert").fadeOut(2e3);
},
onBeforeRestore: function() {},
onRestore: function() {},
onRelease: function() {}
});
});


document.onkeydown=function(event){
e = event ? event :(window.event ? window.event : null);
if(e.keyCode==13){
//执行的方法
saveOrder();
}
}


<?php echo '</script'; ?>
>
<div class="alert alert-warning systemeg">自动保存<strong>草稿</strong>成功。</div>
<form id="defaultForm" name="form" method="post" action="product.php?act=<?php if ($_smarty_tpl->tpl_vars['act']->value == 'create') {?>createsave<?php }
if ($_smarty_tpl->tpl_vars['act']->value == 'edit') {?>editsave<?php }?>&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
" enctype="multipart/form-data">
<input name="id" type="hidden" id="id" value="<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
" />
<div class="panel panel-default">
<div class="panel-heading"><?php if ($_smarty_tpl->tpl_vars['act']->value == 'create') {?>添加新<?php }
if ($_smarty_tpl->tpl_vars['act']->value == 'edit') {?>编辑<?php }?>信息</div>
<div class="panel-body">
		
		
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">所属栏目：</label>
<div class="col-sm-9 col-xs-12">
<select class="form-control" name="did" id="did">
<?php if ($_smarty_tpl->tpl_vars['edit']->value) {?>
<option value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['did'];?>
" selected="selected"><?php echo $_smarty_tpl->tpl_vars['edit']->value['d_title'];?>
</option>
<?php } else { ?>
<option value="0" <?php if ($_smarty_tpl->tpl_vars['did']->value == 0 || $_smarty_tpl->tpl_vars['ser']->value != 1) {?>selected="selected"<?php }?>>所有目录</option>
<?php }
echo $_smarty_tpl->tpl_vars['product_dir_top']->value;?>

</select>
</div>
</div>

	
	
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">自定义属性：</label>
<div class="col-sm-9 col-xs-12">
					<div class="">
						<label class="checkbox-inline"><input name="passed" type="checkbox" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['passed'] == 1 || $_smarty_tpl->tpl_vars['act']->value == "create") {?>checked="checked"<?php }?>>  审核[P]</label>
						<label class="checkbox-inline"><input name="hot" type="checkbox" id="hot" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['hot'] == 1) {?>checked="checked"<?php }?>> 热门[H]</label>
						<label class="checkbox-inline"><input name="news" type="checkbox" id="news" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['news'] == 1) {?>checked="checked"<?php }?>> 最新[N]</label>
                        <label class="checkbox-inline"><input name="ontop" type="checkbox" id="ontop" value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['ontop'] == 1) {?>checked="checked"<?php }?>> 置顶[T]</label>
											</div>
<span class="help-block"></span>
</div>
</div>





<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="cn_title" type="text" class="form-control" id="cn_title"  value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['edit']->value['cn_title']);?>
" data-rule-required="true" data-msg-required="请输入标题"  />
<span class="help-block"></span>
</div>
</div>

<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="tk_title" type="text" class="form-control" id="tk_title"  value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['edit']->value['tk_title']);?>
" data-rule-required="true" data-msg-required="请输入标题"  />
<span class="help-block"></span>
</div>
</div>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">标题： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="en_title" type="text" class="form-control" id="en_title" value="<?php echo htmlspecialchars($_smarty_tpl->tpl_vars['edit']->value['en_title']);?>
" data-rule-required="true" data-msg-required="请输入标题"  />
<span class="help-block"></span>
</div>
</div>
<?php }?>




<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">关联TAG： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="cn_tag" type="text" class="form-control" id="cn_tag"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_tag'];?>
" />
<span class="help-block">可用多个，纯英文状态下用逗号隔开，如：发展,文献,市区</span>
</div>
</div>

<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">关联TAG： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="tk_tag" type="text" class="form-control" id="tk_tag"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_tag'];?>
"  />
<span class="help-block">可用多个，纯英文状态下用逗号隔开，如：发展,文献,市区</span>
</div>
</div>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">关联TAG： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="en_tag" type="text" class="form-control" id="en_tag" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_tag'];?>
"  />
<span class="help-block">可用多个，纯英文状态下用逗号隔开，如：发展,文献,市区</span>
</div>
</div>
<?php }?>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">作者： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="cn_author" type="text" class="form-control" id="cn_author"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_author'];?>
"   />
<span class="help-block"></span>
</div>
</div>

<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">作者： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="tk_author" type="text" class="form-control" id="tk_author"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_author'];?>
" />
<span class="help-block"></span>
</div>
</div>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">作者： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<input name="en_author" type="text" class="form-control" id="en_author" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_author'];?>
"   />
<span class="help-block"></span>
</div>
</div>
<?php }?>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">路由设置：</label>
<div class="col-sm-9 col-xs-12">

<div class="input-group">
<span class="input-group-addon" id="prefix"><?php echo (($tmp = @$_smarty_tpl->tpl_vars['prefix']->value)===null||$tmp==='' ? $_smarty_tpl->tpl_vars['edit']->value['prefix'] : $tmp);?>
p-</span>
<input name="route" type="text" class="form-control" id="route"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['route'];?>
" />
<span class="input-group-addon curpoint" id="copy_button" data-clipboard-text=""  >复制</span>
</div>
<span class="help-block">使用外部链接请填写</span>
</div>
</div>

<?php echo '<script'; ?>
 type="text/javascript">
$(function() {
	var client = new ZeroClipboard($("#copy_button") );
	client.on( "ready", function( readyEvent ) {
	  client.on( "beforecopy", function( event ) {
prefix=$("#prefix").html();prefix=(typeof(prefix) == 'undefined')?"":prefix;
route=$("#route").val();route=(typeof(route) == 'undefined')?"":route;
if(route!=''){
$("#copy_button").attr("data-clipboard-text",window.location.protocol+"//"+window.location.host+"/"+prefix+route);
}else{
$("#copy_button").attr("data-clipboard-text","");
}
	  });
	  client.on( "aftercopy", function( event ) {
		  if(route){
		  alert("成功复制到粘贴版："+$("#copy_button").attr("data-clipboard-text"));
		  }else{
		  alert("路由未设置，复制失败");
		  }
	  } );
	} );
});
<?php echo '</script'; ?>
>

<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">图片：</label>
<?php $_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>"pic",'showpic'=>true), 0, false);
?>
</div>


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">附件：</label>
<?php $_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>"bigpic",'showpic'=>false), 0, true);
?>
</div>

<?php if ($_smarty_tpl->tpl_vars['edit']->value['ispics'] == 1) {?>
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">图片集：</label>
<div class="col-sm-9 col-xs-12">
<span class="clearfix" id="picsbox"><div class='hide'></div></span>
<span class="help-block">(单图不能超过500k) 新增或删除图片后，请提交表单，方可完成图片集操作。(PS:拖拽操作可排序图片集)</span>
<button onclick="mult_pics_func()" name="mult_pics" id="ckfinder-popup-pic" class="btn btn-primary" type="button">从图片库中选择</button>
</div>
</div>



<?php $_smarty_tpl->_assignInScope('cn_parameter_1', $_smarty_tpl->tpl_vars['edit']->value['cn_parameter_1']);?>
<input name="cn_parameter_1" id="cn_parameter_1" type="hidden" value="<?php echo $_smarty_tpl->tpl_vars['cn_parameter_1']->value;?>
" />


<?php echo '<script'; ?>
 language="javascript">
function mult_pics_func() {
	CKFinder.popup( {
		chooseFiles: true,
		width: 800,
		height: 600,
		onInit: function( finder ) {
			finder.on( 'files:choose', function( evt ) {
				var file = evt.data.files.first();
				var picurl=file.getUrl();
				newvalue = picurl.replace("upload/system//","");
				newvalue = newvalue.replace("/upload/system//","");
				newvalue = newvalue.replace("/upload/system/","");
				newvalue = newvalue.replace("upload/system/","");
				 cp=$("#cn_parameter_1").val();
				 if(cp){
				 	$("#cn_parameter_1").val(cp+"@@@"+newvalue);
				 	}else{
				 	$("#cn_parameter_1").val(newvalue);
				  }
				 setpic();
			} );
			finder.on( 'file:choose:resizedImage', function( evt ) {
				var picurl=evt.data.resizedUrl;
				newvalue = picurl.replace("upload/system//","");
				newvalue = newvalue.replace("/upload/system//","");
				newvalue = newvalue.replace("/upload/system/","");
				newvalue = newvalue.replace("upload/system/","");
				 cp=$("#cn_parameter_1").val();
				 if(cp){
				 	$("#cn_parameter_1").val(cp+"@@@"+newvalue);
				 	}else{
				 	$("#cn_parameter_1").val(newvalue);
				  }
				 setpic();
			} );
		}
	} );
}
<?php echo '</script'; ?>
>

<?php echo '<script'; ?>
 language="javascript">


function saveOrder() {
var data = $("#picsbox div").map(function() {

imgtagcn=$(this).children("input[name='imgtagcn[]']").val();
imgtagcn=(typeof(imgtagcn) == 'undefined')?"":imgtagcn;


imgtagtk=$(this).children("input[name='imgtagtk[]']").val();
imgtagtk=(typeof(imgtagtk) == 'undefined')?"":imgtagtk;


imgtagen=$(this).children("input[name='imgtagen[]']").val();
imgtagen=(typeof(imgtagen) == 'undefined')?"":imgtagen;


d=$(this).children("img").attr('rel');
if($(this).children("input").val()) d=d+"|||cn="+imgtagcn+"%%%tk="+imgtagtk+"%%%en="+imgtagen;
return d;
}).get();
$("input[name=cn_parameter_1]").val(data.join("@@@"));
setpic();
//alert($("input[name=cn_parameter_1]").val());
}
$("#picsbox").dragsort({ dragSelector: "div", dragBetween: false, dragEnd: saveOrder});

function imgtag_blur(obj){
$(obj).css({"background-color":"#e1e1e1"});
saveOrder();
}
function imgtag_click(obj){
$(obj).css({"background-color":"#fff"});
}

<?php echo '</script'; ?>
>




<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label"></label>
<div class="col-sm-9 col-xs-12">
<div id="box"><div id="test" ></div></div>
<span class="help-block"></span>
</div>
</div>


<style>
		#picsbox{ width:350px; list-style-type:none; margin:0px; }
		#picsbox div{ float:left; padding:5px; width:110px; height:110px; overflow:hidden; border:solid 1px black; margin-bottom:10px; background-color:#E0E0E0; text-align:center;}
		.placeHolder div { background-color:white !important; border:dashed 1px gray !important; }
</style>


<?php }?>


<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">日期：</label>
<div class="col-sm-9 col-xs-12">
<div class="form_date pull-left">
<input name="update" class="date-picker form-control" size="16" type="text" value="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['edit']->value['timed'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['update']->value : $tmp);?>
" readonly data-date-format="yyyy-mm-dd" data-rule-required="true" data-msg-required="请选择日期">
</div>
<label for="dtp_input2" class="pull-left control-label">&nbsp;&nbsp;&nbsp;&nbsp;</label>
<div class="form_date pull-left">
<input name="uptime" class="form-control" size="16" type="text" value="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['edit']->value['timet'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['uptime']->value : $tmp);?>
">
</div>
<span class="help-block">&nbsp;&nbsp;&nbsp;&nbsp;时间格式为“年-月-日 时:分:秒</span>
</div>
</div>





<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">排序：</label>
<div class="col-sm-4">
<input name="compositor" type="text" class="form-control" id="compositor" value="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['edit']->value['compositor'])===null||$tmp==='' ? 0 : $tmp);?>
"  />
<span class="help-block">升序排列,支持负数</span>
</div>
</div>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">是否显示</label>
<div class="col-sm-9 col-xs-12">
<select name="available"  class="form-control" id="available">
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['available'] == 1) {?>selected<?php }?>>显示</option>
<option value="0" <?php if ($_smarty_tpl->tpl_vars['act']->value != 'create' && $_smarty_tpl->tpl_vars['edit']->value['available'] == 0) {?>selected<?php }?>>不显示</option>
</select>
<span class="help-block"></span>
</div>
</div>


<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">点击量：</label>
<div class="col-sm-4">
<input name="hits" type="text" class="form-control" id="hits" value="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['edit']->value['hits'])===null||$tmp==='' ? 0 : $tmp);?>
"  />
<span class="help-block"></span>
</div>
</div>






<?php
$__section_loop_3_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['extend_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_3_total = $__section_loop_3_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_3_total !== 0) {
for ($__section_loop_3_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_3_iteration <= $__section_loop_3_total; $__section_loop_3_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
$_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last'] = ($__section_loop_3_iteration === $__section_loop_3_total);
?>

<?php if ($_smarty_tpl->tpl_vars['cn']->value == 1) {?>
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label"><?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['cn_value'];?>
： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<?php if ($_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['typeof'] == 'text') {?>
<input value='<?php echo insert_get_parms(array('did' => $_smarty_tpl->tpl_vars['edit']->value['id'], 'langs' => "cn", 'exid' => $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id']),$_smarty_tpl);?>' class="form-control" size="50" name="extend_cn_<?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
" /><?php }?>

<?php if ($_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['typeof'] == 'file') {
$_smarty_tpl->assign("cusvalue" , insert_get_parms (array('did' => $_smarty_tpl->tpl_vars['edit']->value['id'], 'langs' => "cn", 'exid' => $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'], 'isfix' => true),$_smarty_tpl), true);
$_smarty_tpl->_assignInScope('offset', ('extend_cn_').($_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id']));
$_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>((string)$_smarty_tpl->tpl_vars['offset']->value),'cusvalue'=>$_smarty_tpl->tpl_vars['cusvalue']->value,'showpic'=>false,'hdheadend'=>true), 0, true);
}?>


<?php if ($_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['typeof'] == 'option') {
echo insert_get_extend(array('did' => $_smarty_tpl->tpl_vars['edit']->value['id'], 'id' => $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'], 'langs' => "cn", 'html' => "common/option/select.html"),$_smarty_tpl);
}
if ($_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['typeof'] == 'textarea') {?>
<textarea name="extend_cn_<?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
" cols="50" rows="6" class="form-control" style="width:320"><?php echo insert_get_parms(array('did' => $_smarty_tpl->tpl_vars['edit']->value['id'], 'langs' => "cn", 'exid' => $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id']),$_smarty_tpl);?></textarea>
<?php }
if ($_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['typeof'] == 'kindeditor') {?>
<textarea name="extend_cn_<?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
" cols="50" rows="6" class="form-control" style="width:320"><?php echo insert_get_parms(array('did' => $_smarty_tpl->tpl_vars['edit']->value['id'], 'langs' => "cn", 'exid' => $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id']),$_smarty_tpl);?></textarea>
<?php echo '<script'; ?>
 language="javascript">extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="extend_cn_<?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
"]';<?php echo '</script'; ?>
>
<?php }?>
<span class="help-block"></span>
</div>
</div>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label"><?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['tk_value'];?>
： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<?php if ($_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['typeof'] == 'text') {?>
<input value='<?php echo insert_get_parms(array('did' => $_smarty_tpl->tpl_vars['edit']->value['id'], 'langs' => "tk", 'exid' => $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id']),$_smarty_tpl);?>' class="form-control" size="50" name="extend_tk_<?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
" /><?php }?>


<?php if ($_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['typeof'] == 'file') {
$_smarty_tpl->assign("cusvalue" , insert_get_parms (array('did' => $_smarty_tpl->tpl_vars['edit']->value['id'], 'langs' => "tk", 'exid' => $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'], 'isfix' => true),$_smarty_tpl), true);
$_smarty_tpl->_assignInScope('offset', ('extend_tk_').($_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id']));
$_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>((string)$_smarty_tpl->tpl_vars['offset']->value),'cusvalue'=>$_smarty_tpl->tpl_vars['cusvalue']->value,'showpic'=>false,'hdheadend'=>true), 0, true);
}?>





<?php if ($_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['typeof'] == 'option') {
echo insert_get_extend(array('did' => $_smarty_tpl->tpl_vars['edit']->value['id'], 'id' => $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'], 'langs' => "tk", 'html' => "common/option/select.html"),$_smarty_tpl);
}
if ($_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['typeof'] == 'textarea') {?>
<textarea name="extend_tk_<?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
" cols="50" rows="6" class="form-control" style="width:320"><?php echo insert_get_parms(array('did' => $_smarty_tpl->tpl_vars['edit']->value['id'], 'langs' => "tk", 'exid' => $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id']),$_smarty_tpl);?></textarea>
<?php }
if ($_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['typeof'] == 'kindeditor') {?>
<textarea name="extend_tk_<?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
" cols="50" rows="6" class="form-control" style="width:320"><?php echo insert_get_parms(array('did' => $_smarty_tpl->tpl_vars['edit']->value['id'], 'langs' => "tk", 'exid' => $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id']),$_smarty_tpl);?></textarea>
<?php echo '<script'; ?>
 language="javascript">extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="extend_tk_<?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
"]';<?php echo '</script'; ?>
>
<?php }?>
<span class="help-block"></span>
</div>
</div>
<?php }?>




<?php if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label"><?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['en_value'];?>
： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<?php if ($_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['typeof'] == 'text') {?>
<input value='<?php echo insert_get_parms(array('did' => $_smarty_tpl->tpl_vars['edit']->value['id'], 'langs' => "en", 'exid' => $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id']),$_smarty_tpl);?>' class="form-control" size="50" name="extend_en_<?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
" /><?php }
if ($_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['typeof'] == 'file') {?>


<?php $_smarty_tpl->assign("cusvalue" , insert_get_parms (array('did' => $_smarty_tpl->tpl_vars['edit']->value['id'], 'langs' => "en", 'exid' => $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'], 'isfix' => true),$_smarty_tpl), true);
$_smarty_tpl->_assignInScope('offset', ('extend_en_').($_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id']));
$_smarty_tpl->_subTemplateRender("file:model/uploadfile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('offset'=>((string)$_smarty_tpl->tpl_vars['offset']->value),'cusvalue'=>$_smarty_tpl->tpl_vars['cusvalue']->value,'showpic'=>false,'hdheadend'=>true), 0, true);
?>


<?php }?>



<?php if ($_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['typeof'] == 'option') {
echo insert_get_extend(array('did' => $_smarty_tpl->tpl_vars['edit']->value['id'], 'id' => $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'], 'langs' => "en", 'html' => "common/option/select.html"),$_smarty_tpl);
}?>





<?php if ($_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['typeof'] == 'textarea') {?>
<textarea name="extend_en_<?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
" cols="50" rows="6" class="form-control" style="width:320"><?php echo insert_get_parms(array('did' => $_smarty_tpl->tpl_vars['edit']->value['id'], 'langs' => "en", 'exid' => $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id']),$_smarty_tpl);?></textarea>
<?php }
if ($_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['typeof'] == 'kindeditor') {?>
<textarea name="extend_en_<?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
" cols="50" rows="6" class="form-control" style="width:320"><?php echo insert_get_parms(array('did' => $_smarty_tpl->tpl_vars['edit']->value['id'], 'langs' => "en", 'exid' => $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id']),$_smarty_tpl);?></textarea>
<?php echo '<script'; ?>
 language="javascript">extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="extend_en_<?php echo $_smarty_tpl->tpl_vars['extend_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
"]';<?php echo '</script'; ?>
>
<?php }?>
<span class="help-block"></span>
</div>
</div>
<?php }?>



<?php
}
}
?>








<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">信息简介： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="cn_bewrite" cols="50" rows="6" class="form-control" id="ename4" style="width:320"><?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_bewrite'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>

<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">信息简介： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="tk_bewrite" cols="50" rows="6" class="form-control" id="ename4" style="width:320"><?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_bewrite'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">信息简介： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="en_bewrite" cols="50" rows="6" class="form-control" id="ename4" style="width:320"><?php echo $_smarty_tpl->tpl_vars['edit']->value['en_bewrite'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
<?php }?>

<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">具体内容： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="cn_content" cols="50" rows="6" class="form-control" id="ename4" style="width:320"><?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_content'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>

<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">具体内容： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="tk_content" cols="50" rows="6" class="form-control" id="ename4" style="width:320"><?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_content'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">具体内容： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="en_content" cols="50" rows="6" class="form-control" id="ename4" style="width:320"><?php echo $_smarty_tpl->tpl_vars['edit']->value['en_content'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>
<?php }
if ($_smarty_tpl->tpl_vars['setup']->value['phone'] || $_smarty_tpl->tpl_vars['setup']->value['mip_active']) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手机端内容： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="cn_mob_content" cols="50" rows="6" class="form-control" id="ename4" style="width:320"><?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_mob_content'];?>
</textarea>
<span class="help-block">留空即调用具体内容</span>
</div>
</div>
<?php echo '<script'; ?>
 language="javascript">
extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="cn_mob_content"]';
<?php echo '</script'; ?>
>


<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手机端内容： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="tk_mob_content" cols="50" rows="6" class="form-control" id="ename4" style="width:320"><?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_mob_content'];?>
</textarea>
<span class="help-block">留空即调用具体内容</span>
</div>
</div>
<?php echo '<script'; ?>
 language="javascript">
extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="tk_mob_content"]';
<?php echo '</script'; ?>
>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手机端内容： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
<textarea name="en_mob_content" cols="50" rows="6" class="form-control" id="ename4" style="width:320"><?php echo $_smarty_tpl->tpl_vars['edit']->value['en_mob_content'];?>
</textarea>
<span class="help-block">留空即调用具体内容</span>
</div>
</div>
<?php echo '<script'; ?>
 language="javascript">
extendval=((typeof(extendval) == 'undefined')?"":extendval)+',textarea[name="en_mob_content"]';
<?php echo '</script'; ?>
>
<?php }
}?>


<?php if ($_smarty_tpl->tpl_vars['form_list']->value && $_smarty_tpl->tpl_vars['edit']->value['showform']) {?>
<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">表单设置</label>
<div class="col-sm-3">
<select name="isform" class="form-control" id="isform">
<option value="-1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['isform'] == -1) {?>selected<?php }?>>继承父级</option>
<option value="0" <?php if ($_smarty_tpl->tpl_vars['act']->value !== 'create' && $_smarty_tpl->tpl_vars['edit']->value['isform'] == 0) {?>selected<?php }?>>不设置</option>


<optgroup label="另外设置"></optgroup>
<?php
$__section_loop_4_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['form_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_4_total = $__section_loop_4_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_4_total !== 0) {
for ($__section_loop_4_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_4_iteration <= $__section_loop_4_total; $__section_loop_4_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
$_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last'] = ($__section_loop_4_iteration === $__section_loop_4_total);
?>
<option value="<?php echo $_smarty_tpl->tpl_vars['form_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['fid'];?>
" <?php if ($_smarty_tpl->tpl_vars['edit']->value['isform'] == $_smarty_tpl->tpl_vars['form_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['fid']) {?>selected<?php }?>> -<?php echo $_smarty_tpl->tpl_vars['form_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['cn_fname'];?>
</option>
<?php
}
}
?>

</select>
</div>
</div>




<?php }?>





<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">SEO设置： <font color="#73C7F4">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
标题:<input name="cn_seo_title" type="text" class="form-control" id="cn_seo_title" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_seo_title'];?>
" /><Br />
关键词:<input name="cn_seo_keyword" type="text" class="form-control" id="cn_seo_keyword" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_seo_keyword'];?>
" /><Br />
描述:<input name="cn_seo_desc" type="text" class="form-control" id="cn_seo_desc" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['cn_seo_desc'];?>
" />
<span class="help-block"></span>
</div>
</div>

<?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">SEO设置： <font color="#9A6801">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
标题:<input name="tk_seo_title" type="text" class="form-control" id="tk_seo_title" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_seo_title'];?>
" /><Br />
关键词:<input name="tk_seo_keyword" type="text" class="form-control" id="tk_seo_keyword" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_seo_keyword'];?>
" /><Br />
描述:<input name="tk_seo_desc" type="text" class="form-control" id="tk_seo_desc" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['tk_seo_desc'];?>
" />
<span class="help-block"></span>
</div>
</div>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['en']->value == 1) {?>
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">SEO设置： <font color="#006666">(<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
) </font></label>
<div class="col-sm-9 col-xs-12">
标题:<input name="en_seo_title" type="text" class="form-control" id="en_seo_title" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_seo_title'];?>
" /><Br />
关键词:<input name="en_seo_keyword" type="text" class="form-control" id="en_seo_keyword" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_seo_keyword'];?>
" /><Br />
描述:<input name="en_seo_desc" type="text" class="form-control" id="en_seo_desc" size="50" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['en_seo_desc'];?>
" />
<span class="help-block"></span>
</div>
</div>
<?php }?>




</div></div>
<div class="form-group">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
<input type="reset" class="btn btn-danger" value="重置" /> 
</div>
</form>
<?php }?>

</div>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
echo '<script'; ?>
 type="text/javascript">




function collect(s){
$.ajax(  
    {  
      type:"GET", //用POST方法  
      url:"product.php", //向这个页面传值  
      data:"act=delpic&pic="+s, //传的数据是这样的  
      success:function(data,textStatus)  
      {  
	//  alert(data);
	  stringObject=$("#cn_parameter_1").val();	  
	  stringObject=stringObject.replace("@@@"+s,"");
	  stringObject=stringObject.replace(s+"@@@","");
	  stringObject=stringObject.replace(s,"");
	  $("#cn_parameter_1").val(stringObject);
	  setpic();
       //  alert("Collect success"); //操作成功后显示一个提示  
      },  
      error:function(){  
         alert("Error,please try again"); //出现问题时提示  
     }  
   })
}

function delpic(s,pic){
val=$("#cn_parameter_1").val();
val = val.split("@@@");
val.splice(s-1,1);
b = val.join("@@@");      //"0-1-2-3-4"
$("#cn_parameter_1").val(b);
setpic();
//collect(pic);
}



function setpic(){
r=0;
$("#picsbox").empty();
pics=$("#cn_parameter_1").val();
if(pics){
picsarray= new Array();
picsarray=pics.split("@@@");
for (i=0;i<picsarray.length ;i++)
{
value=picsarray[i].split("|||");
var param2 = {};    
value[1]=(typeof(value[1]) == 'undefined')?"":value[1];
if(value[1]){
var param1 = value[1];
var s = param1.split("%%%");    

for(var x=0;x<s.length;x++){
var d=s[x].split("=");
d[1]=(typeof(d[1]) == 'undefined')?"":d[1];
param2[d[0]]=html_encode(d[1]);
//eval("param2."+d[0]+" = '"+d[1]+"';");    
}
}else{
param2['cn']="";
param2['tk']="";
param2['en']="";
}


r=i+1;
$("#picsbox").append('<div id="pic_'+r+'" class="input-group pull-left" style="margin-right:30px;"><img rel="'+value[0]+'" src="../upload/system/'+value[0]+'" class="" style=" max-width:100px;max-height:100px;"/><Br><input  style="background:#e1e1e1;" placeholder="<?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
文" value=\"'+param2['cn']+'\" type="text" name="imgtagcn[]" onblur="imgtag_blur(this);" onclick="imgtag_click(this);"><?php if ($_smarty_tpl->tpl_vars['tk']->value == 1) {?><input  style="background:#e1e1e1;" placeholder="<?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
文" value="'+param2['tk']+'" type="text" name="imgtagtk[]" onblur="imgtag_blur(this);" onclick="imgtag_click(this);"><?php }
if ($_smarty_tpl->tpl_vars['en']->value == 1) {?><input  style="background:#e1e1e1;" placeholder="<?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
文" value="'+param2['en']+'" type="text" name="imgtagen[]" onblur="imgtag_blur(this);" onclick="imgtag_click(this);"><?php }?><em class="close" style="position:absolute; top: 0px; right: 0;" title="删除这张图片" onclick=\'javascript:delpic("'+r+'","'+value[0]+'");\'>×</em></div>');
}
}
//$("#picsbox").one("dragsort",function({ dragSelector: "div", dragBetween: false, dragEnd: saveOrder}){
//  //  $(this).append("添加的内容");
//})
}



$(document).ready(function() {
setpic();
$('.date-picker').datepicker();
});



<?php echo '</script'; ?>
>

<?php echo '<script'; ?>
 type="text/javascript">

/*
* 服务器地址,成功返回,失败返回参数格式依照jquery.ajax习惯;
* 其他参数同WebUploader
*/

$('#test').diyUpload({
	url:'server/fileupload.php',
	fileSingleSizeLimit:5120000,
	success:function( data ) {
	cp=$("#cn_parameter_1").val();
	data.fileName="multi/"+data.fileName;
	if(cp){
	$("#cn_parameter_1").val(cp+"@@@"+data.fileName);
	}else{
	$("#cn_parameter_1").val(data.fileName);
	}
	setpic();
    //console.info( data );
	},
	error:function( err ) {
	//console.info( err );	
	}
});

<?php echo '</script'; ?>
>
</BODY></HTML><?php }
}
