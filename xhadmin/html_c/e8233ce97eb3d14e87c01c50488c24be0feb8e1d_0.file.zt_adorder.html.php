<?php
/* Smarty version 3.1.33, created on 2020-06-19 16:48:12
  from '/wwwroot/xuanhao.com/xhadmin/skins/default/zt_adorder.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5eec7bccb188b1_77422277',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e8233ce97eb3d14e87c01c50488c24be0feb8e1d' => 
    array (
      0 => '/wwwroot/xuanhao.com/xhadmin/skins/default/zt_adorder.html',
      1 => 1592556491,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5eec7bccb188b1_77422277 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/wwwroot/xuanhao.com/include/colib/plugins/modifier.date_format.php','function'=>'smarty_modifier_date_format',),));
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,maximum-scale=1.0,user-scalable=no,height=device-height" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta http-equiv="X-UA-Compatible" content="IE=Edge，chrome=1" />
<TITLE>管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<!--根据用户选择是否调用可视化代码库-->
<?php echo '<script'; ?>
 src="js/date-time/bootstrap-datepicker.min.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 src="js/date-time/bootstrap-timepicker.min.js"><?php echo '</script'; ?>
>
<link rel="stylesheet" href="skins/default/images/datepicker.css" />
<link rel="stylesheet" href="skins/default/images/bootstrap-timepicker.css" />
</HEAD>
<BODY>
<div class="col-xs-12 col-lg-10">
<TABLE WIDTH=98% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
<TR>
    <TD HEIGHT=6></TD>
  </TR>
</TABLE>
<FORM name="templetser" action="" method="get">
<input name="act" type="hidden" id="act" value="<?php echo $_smarty_tpl->tpl_vars['act']->value;?>
">
<input name="ser" type="hidden" id="ser" value="1">
<div class="panel panel-info">
<div class="panel-heading"><?php echo $_smarty_tpl->tpl_vars['title']->value;?>
</div>
<div class="panel-body">


<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">筛选时间段</label>
                <div class="form_date col-lg-8 col-xs-12 col-md-2 col-sm-3 pull-left">
                    <input name="stime" class="form-control" size="16" type="text" value="<?php echo $_smarty_tpl->tpl_vars['stime']->value;?>
"  data-date-format="yyyy-mm-dd"  data-rule-required="true" data-msg-required="请选择初始日期">
                </div><label for="dtp_input2" class="pull-left control-label">-</label>
                <div class="form_date col-lg-8 col-xs-12 col-md-2 pull-left col-sm-3">
                    <input name="etime" class="form-control" size="16" type="text" value="<?php echo $_smarty_tpl->tpl_vars['etime']->value;?>
"  data-date-format="yyyy-mm-dd"  data-rule-required="true" data-msg-required="请选择结束日期">
                </div>
</div>





<div class="form-group clearfix">

<label class="col-xs-12 col-sm-3 col-md-2 control-label">搜索关键词</label>
<div class="col-sm-2 col-lg-3 col-xs-12">
<select class="form-control" name="status" id="status">
<option value="">请选择</option>
<?php if ($_smarty_tpl->tpl_vars['act']->value == 'pr') {
$_smarty_tpl->_assignInScope('feedback_st', $_smarty_tpl->tpl_vars['order_st']->value);
}
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['feedback_st']->value, 'v', false, 'k', 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['k']->value => $_smarty_tpl->tpl_vars['v']->value) {
?>
<option <?php if ($_smarty_tpl->tpl_vars['status']->value != '' && $_smarty_tpl->tpl_vars['status']->value == $_smarty_tpl->tpl_vars['k']->value) {?>selected="selected"<?php }?> value="<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['v']->value;?>
</option> 
<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
</select>	
</div>

</div>



<div class="form-group clearfix">

<label class="col-xs-12 col-sm-3 col-md-2 control-label">筛选状态</label>
<div class="col-sm-6 col-lg-4 col-xs-12">
<input name="keyword" type="text" class="form-control" value="<?php echo $_smarty_tpl->tpl_vars['keyword']->value;?>
" placeholder=" <?php echo $_smarty_tpl->tpl_vars['keywordplace']->value;?>
" >
</div>

</div>

<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label"></label>
<div class=" col-xs-12 col-sm-3 col-lg-2"><button class="btn btn-default"><i class="fa fa-search"></i> 搜索</button></div>
</div>







</div>
</div>
</FORM>


<?php if ($_smarty_tpl->tpl_vars['act']->value == 'dz') {
$_smarty_tpl->_assignInScope('order_st', $_smarty_tpl->tpl_vars['feedback_st']->value);?>
<table width="100%" border="1" cellspacing="10" cellpadding="10">
<thead>
<tr>
<th style="text-align:center;">ID</th>
<th style="text-align:center;">姓名</th>
<th style="text-align:center;">电话</th>
<th style="text-align:center;">QQ</th>
<th style="text-align:center;">选择省市</th>
<th style="text-align:center;">定制要求</th>
<th style="text-align:center;">备注</th>
<th style="text-align:center;">提交时间</th>
<th style="text-align:center;">状态</th>
</tr>
</thead>
<tbody>
<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['order_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<tr align="center">
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['name'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['telphone'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['qq'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['pandc'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['request'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['remark'];?>
</td>
<td><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['addtime'],'%Y-%m-%d %H:%M:%S');?>
</td>
<td>
<?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['feedtext'];?>
<Br /><a id="<?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
" rel="<?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['status'];?>
" href="javascript:;;" data-toggle="popover" data-placement="left">更改</a>
</td>



</tr>
<?php
}
}
?>	
</tbody>
</table>
<?php }?>



<?php if ($_smarty_tpl->tpl_vars['act']->value == 'jb') {
$_smarty_tpl->_assignInScope('order_st', $_smarty_tpl->tpl_vars['feedback_st']->value);?>
<table width="100%" border="1" cellspacing="10" cellpadding="10">
<thead>
<tr>
<th style="text-align:center;">ID</th>
<th style="text-align:center;">客服微信名称</th>
<th style="text-align:center;">客户电话(微信号)</th>
<th style="text-align:center;">顾问电话</th>
<th style="text-align:center;">事件描述</th>
<th style="text-align:center;">提交时间</th>
<th style="text-align:center;">状态</th>

</tr>
</thead>
<tbody>
<?php
$__section_loop_1_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['order_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_1_total = $__section_loop_1_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_1_total !== 0) {
for ($__section_loop_1_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_1_iteration <= $__section_loop_1_total; $__section_loop_1_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<tr align="center">
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['name'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['wechat'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['phone'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['remark'];?>
</td>
<td><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['addtime'],'%Y-%m-%d %H:%M:%S');?>
</td>
<td>
<?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['feedtext'];?>
<Br /><a id="<?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
" rel="<?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['status'];?>
" href="javascript:;;" data-toggle="popover" data-placement="left">更改</a>
</td>
</tr>
<?php
}
}
?>	
</tbody>
</table>
<?php }?>

<?php if ($_smarty_tpl->tpl_vars['act']->value == 'ts') {
$_smarty_tpl->_assignInScope('order_st', $_smarty_tpl->tpl_vars['feedback_st']->value);?>
<table width="100%" border="1" cellspacing="10" cellpadding="10">
<thead>
<tr>
<th style="text-align:center;">ID</th>
<th style="text-align:center;">业务员购买</th>
<th style="text-align:center;">投诉内容(建议)</th>
<th style="text-align:center;">顾客诉求</th>
<th style="text-align:center;">联系方式</th>
<th style="text-align:center;">提交时间</th>
<th style="text-align:center;">状态</th>
</tr>
</thead>
<tbody>
<?php
$__section_loop_2_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['order_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_2_total = $__section_loop_2_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_2_total !== 0) {
for ($__section_loop_2_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_2_iteration <= $__section_loop_2_total; $__section_loop_2_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<tr align="center">
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['name'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['remark'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['request'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['contact'];?>
</td>
<td><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['addtime'],'%Y-%m-%d %H:%M:%S');?>
</td>

<td>
<?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['feedtext'];?>
<Br /><a id="<?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
" rel="<?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['status'];?>
" href="javascript:;;" data-toggle="popover" data-placement="left">更改</a>
</td>
</tr>
<?php
}
}
?>	
</tbody>
</table>
<?php }?>



<?php if ($_smarty_tpl->tpl_vars['act']->value == 'hs') {
$_smarty_tpl->_assignInScope('order_st', $_smarty_tpl->tpl_vars['feedback_st']->value);?>
<table width="100%" border="1" cellspacing="10" cellpadding="10">
<thead>
<tr>
<th style="text-align:center;">ID</th>
<th style="text-align:center;">待出售号码</th>
<th style="text-align:center;">抵消</th>
<th style="text-align:center;">号码价格</th>
<th style="text-align:center;">顾客电话</th>
<th style="text-align:center;">备注信息</th>
<th style="text-align:center;">提交时间</th>
<th style="text-align:center;">状态</th>
</tr>
</thead>
<tbody>
<?php
$__section_loop_3_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['order_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_3_total = $__section_loop_3_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_3_total !== 0) {
for ($__section_loop_3_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_3_iteration <= $__section_loop_3_total; $__section_loop_3_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<tr align="center">
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['mobile'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dixiao'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['price'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['phone'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['remark'];?>
</td>
<td><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['addtime'],'%Y-%m-%d %H:%M:%S');?>
</td>

<td>
<?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['feedtext'];?>
<Br /><a id="<?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
" rel="<?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['status'];?>
" href="javascript:;;" data-toggle="popover" data-placement="left">更改</a>
</td>
</tr>
<?php
}
}
?>	
</tbody>
</table>
<?php }?>



<?php if ($_smarty_tpl->tpl_vars['act']->value == 'pr') {?>
<table width="100%" border="1" cellspacing="10" cellpadding="10">
<thead>
<tr>
<th style="text-align:center;">ID</th>
<th style="text-align:center;">姓名</th>
<th style="text-align:center;">联系电话</th>
<th style="text-align:center;">预定号码</th>
<th style="text-align:center;">预定价格</th>
<th style="text-align:center;">收货地址</th>
<th style="text-align:center;">备注</th>
<th style="text-align:center;">来源</th>
<th style="text-align:center;">订金</th>
<th style="text-align:center;">客户支付</th>
<th style="text-align:center;">平台</th>
<th style="text-align:center;">订单/交易号</th>
<th style="text-align:center;">付款方式</th>
<th style="text-align:center;">提交时间</th>
<th style="text-align:center;" width="90">状态</th>
<th style="text-align:center;" width="90">历史</th>
</tr>
</thead>
<tbody>
<?php
$__section_loop_4_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['order_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_4_total = $__section_loop_4_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_4_total !== 0) {
for ($__section_loop_4_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_4_iteration <= $__section_loop_4_total; $__section_loop_4_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<tr align="center">
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['name'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['phone'];?>
</td>
<td><?php echo nl2br($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['mobile']);?>
</td>
<td><?php if ($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['face'] == 1) {?>-<?php } else {
echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['price'];
}?></td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['address'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['remark'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['form'];?>
</td>
<td><?php if ($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['face'] == 1) {?>-<?php } else {
echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['pre_amount'];
}?></td>
<td><?php if ($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['face'] == 1) {?>-<?php } else {
echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['total_amount'];
}?></td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['pt'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['tradeno'];?>
<br /><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['tradenopay'];?>
</td>

<td>
<?php if ($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['paymethod'] == 1) {?>来店自取
<?php } elseif ($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['paymethod'] == 2) {?>货到付款
<?php } elseif ($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['paymethod'] == 3) {?>扫码支付
<?php } elseif ($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['paystatus'] == 0) {?>在线支付
<?php }?>
</td>

<td><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['addtime'],'%Y-%m-%d %H:%M');?>
</td>
<td>
<?php if ($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['face'] == 1) {?>面议号码<Br /><?php }?>

<?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['statustext'];?>
<Br /><a id="<?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
" rel="<?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['status'];?>
" href="javascript:;;" data-toggle="popover" data-placement="left">更改</a>

</td>
<td>
<button class="btn btn-primary" data-toggle="modal" data-target="#myModal" data-whatever="<?php echo nl2br($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['processed']);?>
">点击查看</button>

</td>
</tr>
<?php
}
}
?>	
</tbody>
</table>



<!-- 模态框（Modal） -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" 
						aria-hidden="true">×
				</button>
				<h4 class="modal-title" id="myModalLabel">
查看历史操作</h4>
			</div>
			<div class="modal-body"></div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" 
						data-dismiss="modal">关闭
				</button>
				
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->



<?php }
echo '<script'; ?>
>


$('#myModal').on('show.bs.modal', function (event) {
  var button = $(event.relatedTarget);
  var recipient = button.data('whatever');
  var modal = $(this)
  modal.find('.modal-body').html(recipient);
})

$(function () {
            $('[data-toggle="popover"]').each(function () {
                var element = $(this);
                var id = element.attr('id');
				var rel = element.attr('rel');
                var txt = "修改状态";
                element.popover({
                    trigger: 'click',
                    placement: 'left', //top, bottom, left or right
                    title: txt,
                    html: 'true',
                    content: ContentMethod(rel,id)
            });
			});
});
function ContentMethod(rel,id) {
            html= '<form method="post" action="adorder.php?act=<?php echo $_smarty_tpl->tpl_vars['act']->value;?>
&id='+id+'"><div class="controls"><select name="status" class="input-xlarge valtype" data-valtype="option">'
			<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['order_st']->value, 'v', false, 'k', 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['k']->value => $_smarty_tpl->tpl_vars['v']->value) {
?>
			html=html+'<option value="<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
"';
			if(<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
==rel) html=html+' selected="selected" ';
			html=html+'><?php echo $_smarty_tpl->tpl_vars['v']->value;?>
</option>';
			<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
			html=html+'</select><input type="submit" value="提交"></div></form>';
			return html;
}		
		
		
	
<?php echo '</script'; ?>
>

<br />
<div class="pull-right"><?php echo $_smarty_tpl->tpl_vars['page']->value;?>
</div>
		
		
		
</div>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML><?php }
}
