<?php
/* Smarty version 3.1.33, created on 2020-03-10 15:23:04
  from '/wwwroot/dahaowang.com/adminc/skins/default/zt_order.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5e674058ccb019_37063906',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '2883b67be8dd560ed4a8c276c7ccf4e64e3823f1' => 
    array (
      0 => '/wwwroot/dahaowang.com/adminc/skins/default/zt_order.html',
      1 => 1583824766,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5e674058ccb019_37063906 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/wwwroot/dahaowang.com/include/colib/plugins/modifier.date_format.php','function'=>'smarty_modifier_date_format',),1=>array('file'=>'/wwwroot/dahaowang.com/include/colib/plugins/function.cycle.php','function'=>'smarty_function_cycle',),));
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
<?php if ($_smarty_tpl->tpl_vars['act']->value != "person" && $_smarty_tpl->tpl_vars['act']->value != "notice" && $_smarty_tpl->tpl_vars['act']->value != "history") {?>
<ul class="nav nav-tabs">
<li <?php if ($_smarty_tpl->tpl_vars['act']->value != "create") {?>class="active"<?php }?>><a href="order.php?act=list">管理</a></li>
<li <?php if ($_smarty_tpl->tpl_vars['act']->value == "create") {?>class="active"<?php }?>><a href="order.php?act=create">添加</a></li>
</ul>
<?php }?>


<TABLE WIDTH=98% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
<TR>
    <TD HEIGHT=6></TD>
  </TR>
</TABLE>
<?php if ($_smarty_tpl->tpl_vars['act']->value == "create" || $_smarty_tpl->tpl_vars['act']->value == "edit") {?>

<form id="defaultForm" name="create" method="post" action="order.php?act=<?php echo $_smarty_tpl->tpl_vars['act']->value;?>
save&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
" onSubmit="return check()" enctype="multipart/form-data">
<input name="id" type="hidden" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['id'];?>
">
<div class="panel panel-default">
<div class="panel-heading">添加订单</div>
			<div class="panel-body">
			
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">购买号码：</label>
<div class="col-sm-9 col-xs-12">
<input name="shopname" type="text" class="form-control" id="shopname"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['shopname'];?>
" data-rule-required="true" data-msg-required="购买号码"  />
<span class="help-block"></span>
</div>
</div>

<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">订单编号：</label>
<div class="col-sm-9 col-xs-12">
<input name="taobao_order" type="text" class="form-control" id="taobao_order"  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['taobao_order'];?>
"  />
<span class="help-block"></span>
</div>
</div>


<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">售价/实收订金：</label>
<div class="col-sm-9 col-xs-12">
<input name="deal_price" type="text" class="form-control" id="deal_price" placeholder=" 请输入纯数字 "  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['deal_price'];?>
" data-rule-required="true" data-msg-required="请输入售价/实收订金"   data-rule-number="true" data-msg-number="请输入纯数字"  />
<span class="help-block"></span>
</div>
</div>




<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">进价/供应商订金：</label>
<div class="col-sm-9 col-xs-12">
<input name="agent_money" type="text" class="form-control" id="agent_money" placeholder=" 请输入纯数字 "  value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['agent_money'];?>
" data-rule-required="true" data-msg-required="请输入进价/供应商订金"   data-rule-number="true" data-msg-number="请输入纯数字"   />
<span class="help-block"></span>
</div>
</div>


<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">收款渠道：</label>
<div class="col-sm-4 col-xs-12">
<select name="payway"  class="form-control" id="payway"  data-rule-required="true" data-msg-required="请选择收款渠道" >
<option value="">请选择</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['payway'] == 1) {?>selected="selected"<?php }?> value="1">淘宝店</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['payway'] == 2) {?>selected="selected"<?php }?> value="2">支付宝</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['payway'] == 3) {?>selected="selected"<?php }?> value="3">工作微信</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['payway'] == 4) {?>selected="selected"<?php }?> value="4">银行卡</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['payway'] == 5) {?>selected="selected"<?php }?> value="5">企业收款码</option>
</select>
<span class="help-block"></span>
</div>
</div>


<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">订单状态：</label>
<div class="col-sm-4 col-xs-12">
<select name="order_status"  class="form-control" id="order_status"  data-rule-required="true" data-msg-required="请选择订单状态" >
<option value="">请选择</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['order_status'] == 1) {?>selected="selected"<?php }?> value="1">待发货</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['order_status'] == 2) {?>selected="selected"<?php }?> value="2">已发货</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['order_status'] == 3) {?>selected="selected"<?php }?> value="3">交易成功</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['order_status'] == 4) {?>selected="selected"<?php }?> value="4">交易失败</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['order_status'] == 5) {?>selected="selected"<?php }?> value="5">代收尾款</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['order_status'] == 6) {?>selected="selected"<?php }?> value="6">未收尾款</option>
</select>
<span class="help-block"></span>
</div>
</div>

<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">订单类型：</label>
<div class="col-sm-4 col-xs-12">
<select name="ordertype"  class="form-control" id="ordertype" >
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['ordertype'] == 1) {?>selected="selected"<?php }?> value="1">普通订单</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['ordertype'] == 2) {?>selected="selected"<?php }?> value="2">代收订单</option>
</select>
<span class="help-block"></span>
</div>
</div>




<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">备注说明：</label>
<div class="col-sm-9 col-xs-12">
<textarea name="bewrite" class="form-control" placeholder="备注说明"  ><?php echo $_smarty_tpl->tpl_vars['edit']->value['bewrite'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>


<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">更改订单日期：</label>
<div class="col-sm-9 col-xs-12">
<input name="addtime" type="text" class="form-control" id="addtime"  value="<?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['edit']->value['addtime'],"%Y-%m-%d");?>
"  />
<span class="help-block"></span>
</div>
</div>



</div>
</div>
<div class="form-group">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
</div>
</form>
<?php }?>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "notice") {?>
<div class="col-xs-12 col-lg-10">

<div class="main">
<form id="defaultForm" name="setupsave" method="post" action="order.php?act=savenotice" enctype="multipart/form-data">

<div class="panel panel-default">
			<div class="panel-heading">
				更新公告
			</div>	


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">更新公告内容</label>
<div class="col-sm-9 col-xs-12">
<textarea id="allnotice" style="height:250px;" name="allnotice" class="form-control" cols="100"><?php echo $_smarty_tpl->tpl_vars['setup']->value['allnotice'];?>
</textarea>
</div>
</div>
</div>



</div>



<div class="form-group">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
<input type="hidden" name="token" value="56fde7ce" />
</div>





</form>
</div>
</div>
<?php }
if ($_smarty_tpl->tpl_vars['act']->value == "history") {?>
<div class="container-fluid">
  <div class="col-xs-4">
<ul class="list-group">
  <li class="list-group-item active">合计</li>
  <li class="list-group-item active"><h3><strong>&yen; <?php echo $_smarty_tpl->tpl_vars['alldate']->value;?>
</strong></h3>有效订单数：<?php echo $_smarty_tpl->tpl_vars['alldate_count']->value;?>
</li>
</ul>
</div>
  <div class="col-xs-4">
<ul class="list-group">
  <li class="list-group-item active">今日合计</li>
  <li class="list-group-item active"><h3><strong>&yen; <?php echo $_smarty_tpl->tpl_vars['thisday']->value;?>
</strong></h3>有效订单数：<?php echo $_smarty_tpl->tpl_vars['thisday_count']->value;?>
</li>
</ul>
</div>
  <div class="col-xs-4">
<ul class="list-group">
  <li class="list-group-item active">昨日合计</li>
  <li class="list-group-item active"><h3><strong>&yen; <?php echo $_smarty_tpl->tpl_vars['lastday']->value;?>
</strong></h3>有效订单数：<?php echo $_smarty_tpl->tpl_vars['lastday_count']->value;?>
</li>
</ul>
</div>
</div>

<hr />
<FORM name="templetser" action="" method="get">
<input name="act" type="hidden" value="history" />
<div class="form-group clearfix">
                <div class="form_date col-lg-8 col-xs-12 col-md-2 col-sm-3 pull-left">
                    <input name="stime" class="form-control" size="16" type="text" value="<?php echo $_smarty_tpl->tpl_vars['stime']->value;?>
"  data-date-format="yyyy-mm-dd"  data-rule-required="true" data-msg-required="请选择初始日期">
                </div><label for="dtp_input2" class="pull-left control-label">-</label>
                <div class="form_date col-lg-8 col-xs-12 col-md-2 pull-left col-sm-3">
                    <input name="etime" class="form-control" size="16" type="text" value="<?php echo $_smarty_tpl->tpl_vars['etime']->value;?>
"  data-date-format="yyyy-mm-dd"  data-rule-required="true" data-msg-required="请选择结束日期">
                </div>
				<div class="col-xs-12 col-sm-3 col-lg-2"><button class="btn btn-default"><i class="fa fa-search"></i> 更新排名</button></div>
</div>
</FORM>
<hr />

<div class="container">


<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['historylist']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = min(($__section_loop_0_loop - 0), 3);
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['iteration'] = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['iteration'] <= $__section_loop_0_total; $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['iteration']++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
  <div class="col-xs-4">
<ul class="list-group">
  <li class="list-group-item"><span class="pull-right text-<?php echo smarty_function_cycle(array('values'=>"danger,info,warning"),$_smarty_tpl);?>
">TOP<?php echo (isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['iteration']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['iteration'] : null);?>
</span><?php echo $_smarty_tpl->tpl_vars['historylist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['username'];?>
</li>
  <li class="list-group-item"><h3 class="fa fa-user pull-right fa-2x"></h3> <h3><strong>&yen; <?php echo $_smarty_tpl->tpl_vars['historylist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['allmoney'];?>
</strong></h3></li>
</ul>
</div>
<?php
}
}
?>
</div>
<div class="panel panel-default">
	<ul class="list-group">
<?php
$__section_loop_1_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['historylist']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_1_start = min(3, $__section_loop_1_loop);
$__section_loop_1_total = min(($__section_loop_1_loop - $__section_loop_1_start), $__section_loop_1_loop);
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_1_total !== 0) {
for ($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['iteration'] = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = $__section_loop_1_start; $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['iteration'] <= $__section_loop_1_total; $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['iteration']++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
		<li class="list-group-item"><span class="pull-right">&yen; <?php echo $_smarty_tpl->tpl_vars['historylist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['allmoney'];?>
</span><i class="fa fa-user"></i> <?php $_smarty_tpl->_assignInScope('pm', (isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['iteration']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['iteration'] : null)+3);
echo $_smarty_tpl->tpl_vars['pm']->value;?>
、<?php echo $_smarty_tpl->tpl_vars['historylist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['username'];?>
</li>
<?php
}
}
?>
	</ul>
</div>
<?php }
if ($_smarty_tpl->tpl_vars['act']->value == "person") {?>
<div class="container-fluid">
  <div class="col-md-4">
<ul class="list-group">
  <li class="list-group-item">上月业绩</li>
  <li class="list-group-item"><h4><strong><?php echo (($tmp = @$_smarty_tpl->tpl_vars['lastmonth']->value)===null||$tmp==='' ? '0' : $tmp);?>
</strong></h4></li>
</ul>

<ul class="list-group">
  <li class="list-group-item">当月业绩</li>
  <li class="list-group-item"><h4><strong><?php echo (($tmp = @$_smarty_tpl->tpl_vars['thismonth']->value)===null||$tmp==='' ? '0' : $tmp);?>
</strong></h4></li>
</ul>

<ul class="list-group">
  <li class="list-group-item">昨日业绩</li>
  <li class="list-group-item"><h4><strong><?php echo (($tmp = @$_smarty_tpl->tpl_vars['lastday']->value)===null||$tmp==='' ? '0' : $tmp);?>
</strong></h4></li>
</ul>


<ul class="list-group">
  <li class="list-group-item">上月订单数</li>
  <li class="list-group-item"><h4><strong><?php echo (($tmp = @$_smarty_tpl->tpl_vars['lastmonthcount']->value)===null||$tmp==='' ? '0' : $tmp);?>
</strong></h4></li>
</ul>
<ul class="list-group">
  <li class="list-group-item">当月订单数</li>
  <li class="list-group-item"><h4><strong><?php echo (($tmp = @$_smarty_tpl->tpl_vars['thismonthcount']->value)===null||$tmp==='' ? '0' : $tmp);?>
</strong></h4></li>
</ul>
<ul class="list-group">
  <li class="list-group-item">上月平均利润</li>
  <li class="list-group-item"><h4><strong><?php echo (($tmp = @$_smarty_tpl->tpl_vars['lastmonthcountarg']->value)===null||$tmp==='' ? '0' : $tmp);?>
</strong></h4></li>
</ul>
<ul class="list-group">
  <li class="list-group-item">当月平均利润</li>
  <li class="list-group-item"><h4><strong><?php echo (($tmp = @$_smarty_tpl->tpl_vars['thismonthcountarg']->value)===null||$tmp==='' ? '0' : $tmp);?>
</strong></h4></li>
</ul>


</div>
  <div class="col-md-4">
<ul class="list-group">
  <li class="list-group-item">月业绩Top.1</li>
  <li class="list-group-item"><h4><strong><?php echo $_smarty_tpl->tpl_vars['topcount']->value;?>
</strong></h4></li>
</ul>

<ul class="list-group">
  <li class="list-group-item">今日业绩</li>
  <li class="list-group-item"><h4><strong><?php echo (($tmp = @$_smarty_tpl->tpl_vars['thisday']->value)===null||$tmp==='' ? '0' : $tmp);?>
</strong></h4></li>
</ul>



<ul class="list-group">
  <li class="list-group-item">淘宝店收款 <?php echo $_smarty_tpl->tpl_vars['thism']->value;?>
月份</li>
  <li class="list-group-item"><h4><strong><?php echo (($tmp = @$_smarty_tpl->tpl_vars['thismonth_taoao']->value)===null||$tmp==='' ? '0' : $tmp);?>
</strong></h4></li>
</ul>

<ul class="list-group">
  <li class="list-group-item">工作微信收款 <?php echo $_smarty_tpl->tpl_vars['thism']->value;?>
月份</li>
  <li class="list-group-item"><h4><strong><?php echo (($tmp = @$_smarty_tpl->tpl_vars['thismonth_wechat']->value)===null||$tmp==='' ? '0' : $tmp);?>
</strong></h4></li>
</ul>
<ul class="list-group">
  <li class="list-group-item">支付宝收款 <?php echo $_smarty_tpl->tpl_vars['thism']->value;?>
月份</li>
  <li class="list-group-item"><h4><strong><?php echo (($tmp = @$_smarty_tpl->tpl_vars['thismonth_alipay']->value)===null||$tmp==='' ? '0' : $tmp);?>
</strong></h4></li>
</ul>

<ul class="list-group">
  <li class="list-group-item">银行卡收款 <?php echo $_smarty_tpl->tpl_vars['thism']->value;?>
月份</li>
  <li class="list-group-item"><h4><strong><?php echo (($tmp = @$_smarty_tpl->tpl_vars['thismonth_bank']->value)===null||$tmp==='' ? '0' : $tmp);?>
</strong></h4></li>
</ul>

<ul class="list-group">
  <li class="list-group-item">企业收款码 <?php echo $_smarty_tpl->tpl_vars['thism']->value;?>
月份</li>
  <li class="list-group-item"><h4><strong><?php echo (($tmp = @$_smarty_tpl->tpl_vars['thismonth_qiyeback']->value)===null||$tmp==='' ? '0' : $tmp);?>
</strong></h4></li>
</ul>





  </div>
  <div class="col-md-4">
<ul class="list-group">
  <li class="list-group-item">公告</li>
  <li class="list-group-item"><?php echo nl2br($_smarty_tpl->tpl_vars['setup']->value['allnotice']);?>
</li>
</ul>


  </div>
</div>
<?php }
if ($_smarty_tpl->tpl_vars['act']->value == "list") {?>




<FORM name="templetser" action="" method="get">
<input name="act" type="hidden" id="act" value="list">
<input name="ser" type="hidden" id="ser" value="1">
<div class="panel panel-info">
<div class="panel-heading">订单搜索</div>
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

<label class="col-xs-12 col-sm-3 col-md-2 control-label">筛选项</label>
<div class="col-sm-2 col-lg-3 col-xs-12">
<select class="form-control" name="payway" id="payway">
<option value="">收款渠道</option> 
<option <?php if ($_smarty_tpl->tpl_vars['payway']->value == 1) {?>selected="selected"<?php }?> value="1" >淘宝店</option>
<option <?php if ($_smarty_tpl->tpl_vars['payway']->value == 2) {?>selected="selected"<?php }?> value="2" >支付宝</option>
<option <?php if ($_smarty_tpl->tpl_vars['payway']->value == 3) {?>selected="selected"<?php }?> value="3" >工作微信</option>
<option <?php if ($_smarty_tpl->tpl_vars['payway']->value == 4) {?>selected="selected"<?php }?> value="4" >银行卡</option>
<option <?php if ($_smarty_tpl->tpl_vars['payway']->value == 5) {?>selected="selected"<?php }?> value="5">企业收款码</option>
</select>	

</div>
<div class="col-sm-2 col-lg-3 col-xs-12">
<select class="form-control" name="ordertype" id="ordertype">
<option value="">收款类型</option> 
<option <?php if ($_smarty_tpl->tpl_vars['ordertype']->value == 1) {?>selected="selected"<?php }?> value="1" >普通订单</option>
<option <?php if ($_smarty_tpl->tpl_vars['ordertype']->value == 2) {?>selected="selected"<?php }?> value="2" >代收订单</option>
</select>	
</div>
<div class="col-sm-2 col-lg-3 col-xs-12">
<select class="form-control" name="uid" id="uid">
<option value="">管理员</option> 
<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['adminlist']->value, 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>
<option <?php if ($_smarty_tpl->tpl_vars['uid']->value == $_smarty_tpl->tpl_vars['newview']->value['uid']) {?>selected="selected"<?php }?> value="<?php echo $_smarty_tpl->tpl_vars['newview']->value['uid'];?>
" ><?php echo $_smarty_tpl->tpl_vars['newview']->value['username'];?>
</option>
<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
</select>	
</div>

<div class="col-sm-2 col-lg-3 col-xs-12">
<select class="form-control" name="verify" id="verify">
<option value="">审核情况</option> 
<option <?php if ($_smarty_tpl->tpl_vars['verify']->value == 1) {?>selected="selected"<?php }?> value="1" >通过审核的</option>
<option <?php if ($_smarty_tpl->tpl_vars['verify']->value == 2) {?>selected="selected"<?php }?> value="2" >未经审核的</option>

</select>	


</div>



</div>






<div class="form-group clearfix">

<label class="col-xs-12 col-sm-3 col-md-2 control-label">搜索关键词</label>
<div class="col-sm-3 col-lg-4 col-xs-12">
<input name="keyword" type="text" class="form-control" value="<?php echo $_smarty_tpl->tpl_vars['keyword']->value;?>
" placeholder=" 商品名称/订单编号/售价/进价" >
</div>
<div class="col-sm-3 col-lg-4 col-xs-12">
<select class="form-control" name="order_status" id="order_status">
<option value="">订单状态</option> 
<option <?php if ($_smarty_tpl->tpl_vars['order_status']->value == 1) {?>selected="selected"<?php }?> value="1" >待发货</option>
<option <?php if ($_smarty_tpl->tpl_vars['order_status']->value == 2) {?>selected="selected"<?php }?> value="2" >已发货</option>
<option <?php if ($_smarty_tpl->tpl_vars['order_status']->value == 3) {?>selected="selected"<?php }?> value="3" >交易成功</option>
<option <?php if ($_smarty_tpl->tpl_vars['order_status']->value == 4) {?>selected="selected"<?php }?> value="4" >交易失败</option>
<option <?php if ($_smarty_tpl->tpl_vars['order_status']->value == 5) {?>selected="selected"<?php }?> value="5">代收尾款</option>
<option <?php if ($_smarty_tpl->tpl_vars['order_status']->value == 6) {?>selected="selected"<?php }?> value="6">未收尾款</option>
</select>	
</div>
<div class="col-sm-3 col-lg-4 col-xs-12">
<input name="speuid" type="text" class="form-control" value="<?php echo $_smarty_tpl->tpl_vars['speuid']->value;?>
" placeholder=" 指定管理员 " >
</div>

</div>



<div class="form-group clearfix">
<label class="col-xs-12 col-sm-3 col-md-2 control-label"></label>
<div class=" col-xs-12 col-sm-3 col-lg-2"><button class="btn btn-default"><i class="fa fa-search"></i> 搜索</button></div>
</div>




</div>
</div>
</FORM>


<div class="input-group clearfix form-group">
<a class="btn btn-primary" href="order.php?act=create"><i class="fa fa-plus"></i> 添加订单管理</a>
</div>



<table style="" border="1" cellspacing="10" cellpadding="10">
					<thead>
						<tr>
<th width="50" style="text-align:center;">ID</th>
<th width="70" style="text-align:center;">订单类型</th>
<th width="70" style="text-align:center;">购买号码</th>
<th width="70" style="text-align:center;">订单编号</th>
<th width="50" style="text-align:center;">售价</th>
<th width="50" style="text-align:center;">进价</th>
<th width="70" style="text-align:center;">利润(业绩)</th>
<th width="70" style="text-align:center;">收款渠道</th>
<th width="70" style="text-align:center;">订单状态</th>
<th width="70" style="text-align:center;">管理员</th>
<th width="70" style="text-align:center;">备注</th>
<th width="70" style="text-align:center;">创建日期</th>
<th width="70" style="text-align:center;">操作</th>

</tr>

			</thead>
					<tbody>
 <?php
$__section_loop_2_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['order_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_2_total = $__section_loop_2_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_2_total !== 0) {
for ($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['iteration'] = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['iteration'] <= $__section_loop_2_total; $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['iteration']++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<tr align="center">
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['ordertype'];
if ($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vid'] && $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['ordertype'] != $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vordertype']) {?><br /><span class="text-danger">=><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vordertype'];?>
</span><?php }?></td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['shopname'];
if ($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vid'] && $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['shopname'] != $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vshopname']) {?><br /><span class="text-danger">=><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vshopname'];?>
</span><?php }?></td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['taobao_order'];
if ($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vid'] && $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['taobao_order'] != $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vtaobao_order']) {?><br /><span class="text-danger">=><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vtaobao_order'];?>
</span><?php }?></td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['deal_price'];
if ($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vid'] && $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['deal_price'] != $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vdeal_price']) {?><br /><span class="text-danger">=><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vdeal_price'];?>
</span><?php }?></td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['agent_money'];
if ($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vid'] && $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['agent_money'] != $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vagent_money']) {?><br /><span class="text-danger">=><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vagent_money'];?>
</span><?php }?></td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['liyun'];
if ($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vid'] && $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['liyun'] != $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vliyun']) {?><br /><span class="text-danger">=><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vliyun'];?>
</span><?php }?></td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['payway'];
if ($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vid'] && $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['payway'] != $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vpayway']) {?><br /><span class="text-danger">=><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vpayway'];?>
</span><?php }?></td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['order_status'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['adminname'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['bewrite'];
if ($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vid'] && $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['bewrite'] != $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vbewrite']) {?><br /><span class="text-danger">=><?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vbewrite'];?>
</span><?php }?></td>
<td><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['addtime'],'%Y-%m-%d');
if ($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vid'] && smarty_modifier_date_format($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['addtime'],'%Y-%m-%d') != smarty_modifier_date_format($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vaddtime'],'%Y-%m-%d')) {?><br /><span class="text-danger">=><?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['vaddtime'],'%Y-%m-%d');?>
</span><?php }?></td>
<td>

<?php if ($_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['verify'] == 1) {
if ($_SESSION['groupid'] == 1) {?>
<a href="order.php?act=toverify&mod=success&id=<?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">通过审核</a> | 
<a href="order.php?act=toverify&mod=failed&id=<?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">拒绝审核</a>
<?php } else { ?>
审核中...
<?php }
} else { ?>
<a href="order.php?act=edit&id=<?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
"><i class="fa fa-pencil" ></i></a> <a href="javascript:ondel(<?php echo $_smarty_tpl->tpl_vars['order_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
);"><i class="fa fa-times-circle " ></i></a>
<?php }?>
</td>
</tr>
<?php
}
}
?>
				
</tbody>
				</table><br />
		<div class="pull-right"><?php echo $_smarty_tpl->tpl_vars['page']->value;?>
</div>		





<?php }?>

<?php echo '<script'; ?>
 language="javascript">
$(document).ready(function() {

$('.date-picker').datepicker();
		

		
		
});
function ondel(id){
 question = confirm("确实要删除吗?") 
if (question !="0")
{
 location.href="order.php?act=del&id="+id+"&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
";
}
}


<?php echo '</script'; ?>
>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "view") {?>
<table width="98%" height="10" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td></td>
  </tr>
</table>
<table width="98%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td width="100%" height="20"><TABLE align=center bgColor=#c4c4c4 border=0 cellPadding=0 cellSpacing=0 width="100%">
      <TBODY>
        <TR>
          <TD><TABLE width="100%" border=0 cellPadding=4 cellSpacing=1 class="txt">
            <TBODY>
              <TR id=cat>
                <TD height="20" colspan="3" valign="bottom" background="skins/default/images/cat.gif" bgColor=#f1f1f1 class="txt"><IMG SRC="../images/icons/layout_content.gif" WIDTH=16 HEIGHT=16 align="absmiddle"> 详细列表 [ <a href="order.php?act=list" CLASS="style3"><FONT COLOR=#666666>订单管理管理</FONT></A> ]                 </TD>
                </TR>
              
              <tr align="MIDDLE">
                <td width="35" height="35" align="right" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><div align="center"></div></td>
                <td width="100" align="right" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><div align="right">ID：</div></td>
                <td align="left" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><div align="left">
                  <?php echo $_smarty_tpl->tpl_vars['view']->value['id'];?>

                </div></td>
              </tr>
              <tr align="MIDDLE">
                <td height="22" align="right" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><div align="center"><font color="#73C7F4"><?php echo $_smarty_tpl->tpl_vars['setup']->value['cn_lang'];?>
</font></div></td>
                <td align="right" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><div align="right">标题：</div></td>
                <td align="left" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><div align="left"><?php echo $_smarty_tpl->tpl_vars['view']->value['cn_title'];?>

                </div></td>
              </tr>
              <tr align="MIDDLE">
                <td height="22" align="right" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><div align="center"><font color="#9A6801"><?php echo $_smarty_tpl->tpl_vars['setup']->value['tk_lang'];?>
</font></div></td>
                <td align="right" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><div align="right">标题：</div></td>
                <td align="left" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><div align="left"><?php echo $_smarty_tpl->tpl_vars['view']->value['tk_title'];?>

                </div></td>
              </tr>
              <tr align="MIDDLE">
                <td height="22" align="right" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><div align="center"><font color="#006666"><?php echo $_smarty_tpl->tpl_vars['setup']->value['en_lang'];?>
</font></div></td>
                <td align="right" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><div align="right">标题：</div></td>
                <td align="left" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><div align="left"><?php echo $_smarty_tpl->tpl_vars['view']->value['en_title'];?>

                </div></td>
              </tr>
			  <?php if ($_smarty_tpl->tpl_vars['view']->value['pic'] != '') {?>
              <tr align="MIDDLE">
                <td height="22" align="right" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt">&nbsp;</td>
                <td height="22" align="right" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><div align="right">图片地址：</div></td>
                <td align="left" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><?php echo $_smarty_tpl->tpl_vars['view']->value['pic'];?>
</td>
              </tr>
			  <?php }?>
              <tr align="MIDDLE">
                <td height="22" align="right" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><div align="center"></div></td>
                <td height="22" align="right" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><div align="right">链接地址：</div></td>
                <td align="left" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><?php echo $_smarty_tpl->tpl_vars['view']->value['link'];?>
</td>
              </tr>
              <tr align="MIDDLE">
                <td height="22" align="right" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><div align="center"></div></td>
                <td height="22" align="right" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><div align="right">排序：</div></td>
                <td align="left" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><div align="left"><?php echo $_smarty_tpl->tpl_vars['view']->value['compositor'];?>

                </div></td>
              </tr>
              <tr align="MIDDLE">
                <td height="22" align="right" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><div align="center"></div></td>
                <td height="22" align="right" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><div align="right">是否显示：</div></td>
                <td align="left" background="skins/default/images/bg.gif" bgcolor="#FFFFFF" class="txt"><div align="left"><?php if ($_smarty_tpl->tpl_vars['view']->value['available'] == 1) {?>显示<?php } else { ?>不显示<?php }?>
                </div></td>
              </tr>
              
              <TR align=middle>
                <TD colspan="3" align=middle background="skins/default/images/bg.gif" bgColor=#ffffff></TD>
              </TR>
            </TBODY>
          </TABLE></TD>
        </TR>
      </TBODY>
    </TABLE></td>
  </tr>
</table>
<table width="98%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td height="16" class="a">&nbsp;</td>
  </tr>
  <tr>
    <td height="22" class="a"><font color="#A87E00">※ 具体订单管理详细列表。 </font></td>
  </tr>
</table>
<?php }?>
</div>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML><?php }
}
