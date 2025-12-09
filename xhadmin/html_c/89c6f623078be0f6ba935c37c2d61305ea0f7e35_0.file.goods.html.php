<?php
/* Smarty version 3.1.33, created on 2020-05-19 09:53:12
  from '/file/wwwroot/lh/syadmin/weixin/skins/goods.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ec33c087367f1_58754795',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '89c6f623078be0f6ba935c37c2d61305ea0f7e35' => 
    array (
      0 => '/file/wwwroot/lh/syadmin/weixin/skins/goods.html',
      1 => 1584428822,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5ec33c087367f1_58754795 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>巨腾信息科技有限公司管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

</HEAD>
<BODY >

<?php if ($_smarty_tpl->tpl_vars['act']->value != 'infor' && $_smarty_tpl->tpl_vars['act']->value != 'refund') {?>

<div class="col-xs-12 col-lg-10">
<ul class="nav nav-tabs">
		<li class="active"><a href="javascript:;;"><i class="icon-user"></i> 商品支付</a></li>	</ul>
<div class="alert alert-danger">
注意事项：<BR />
1)：商品支付二维码，适合多人扫描支付有效，可重复使用，建议指定商品支付是使用；<Br />
2)：商品二维码无有效期；<Br />
3)：商品名称，价格等参数有所改动时，无需重新生成二维码
</div>

<?php if ($_smarty_tpl->tpl_vars['act']->value == 'list') {?>

<div class="input-group form-group"><a class="btn btn-primary" href="weixin.php?model=goods&act=ctrl"><i class="fa fa-plus"></i> 添加新商品</a>
</div>







<div class="clearfix"></div>
<div class="cleatfix">

			<div class="panel panel-info">
		<div class="panel-heading">订单列表</div>
		<div class="panel-body">
<div class="table-responsive panel-body">
<table class="table table-hover">
					<thead>
						<tr>
						    <th style="width:60px;" class="row-hover">ID<i></i></th>
							<th style="width:180px;" class="row-hover">标题<i></i></th>
							<th>备注</th>
							<th style="width:130px;">库存</th>
							<th style="width:60px;">金额</th>
							<th class="text-center" style="width:60px;">上架</th>
							<th style="width:190px;">操作</th>
						</tr>
</thead>
<tbody>
<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['goods_list_array']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<tr>
<td><?php echo $_smarty_tpl->tpl_vars['goods_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['goods_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['goods_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['attach'];?>
</td>
<td><?php if ($_smarty_tpl->tpl_vars['goods_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['store'] == 0) {?><div class=" btn btn-danger">已售馨</div><?php } elseif ($_smarty_tpl->tpl_vars['goods_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['store'] == '-1') {?>
<div class=" btn btn-success">无限量</div>
<?php } else {
echo $_smarty_tpl->tpl_vars['goods_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['store'];?>

<?php }?>
<br /><span class="badge">已售出：<?php echo $_smarty_tpl->tpl_vars['goods_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['num'];?>
份</span>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['goods_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['total_fee'];?>
</td>
<td class="text-center"><?php if ($_smarty_tpl->tpl_vars['goods_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['available'] == 1) {?><img src="skins/default/images/check_inline.gif" width="12" height="14" border="0" /><?php } else { ?><img src="skins/default/images/decline_inline.gif" width="12" height="14" /><?php }?></td>
<td class="manage-menu">
<a href="javascript:;;" onclick='window.open("<?php echo $_smarty_tpl->tpl_vars['goods_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['url'];?>
","_blank","top=100,left=100,width=260,height=300,menubar=no,scrollbars=no,toolbar=no,status=no,resizable=no");'>二维码</a>
<a href="weixin.php?model=order&product_id=<?php echo $_smarty_tpl->tpl_vars['goods_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
">查看订单</a>
<a href="weixin.php?model=goods&act=ctrl&id=<?php echo $_smarty_tpl->tpl_vars['goods_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
">编辑</a> <a href="weixin.php?model=goods&act=delconfirm&id=<?php echo $_smarty_tpl->tpl_vars['goods_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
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
</div></div></div>
<div class="pull-right"><?php echo $_smarty_tpl->tpl_vars['page']->value;?>
</div>
</div>

<?php }
if ($_smarty_tpl->tpl_vars['act']->value == 'ctrl') {?>
<link href="./resource/css/datetimepicker.css" rel="stylesheet">
<?php echo '<script'; ?>
 src="./resource/js/bootstrap-datetimepicker.min.js"><?php echo '</script'; ?>
>
<div class="main">
<form id="defaultForm" name="setupsave" method="post" action="weixin.php?model=<?php echo $_smarty_tpl->tpl_vars['model']->value;?>
&act=ctrlsave&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
" enctype="multipart/form-data">
<input name="id" type="hidden" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['id'];?>
">
<div class="panel panel-default">
<div class="panel-heading">
<?php echo $_smarty_tpl->tpl_vars['atitle']->value;?>

</div>
<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">商品名称</label>
<div class="col-sm-9 col-xs-12">
<input name="title" type="text" class="form-control" id="title" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['title'];?>
" data-rule-required="true" data-msg-required="请写上名称" />
<span class="help-block">此项必填</span>
</div>
</div>
</div>

<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">备注</label>
<div class="col-sm-9 col-xs-12">
<input name="attach" type="text" class="form-control" id="attach" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['attach'];?>
" />
<span class="help-block"></span>
</div>
</div>
</div>


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">商品金额</label>
<div class="col-sm-6">
<div class="input-group">
<input name="total_fee" type="text" class="form-control" id="total_fee" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['total_fee'];?>
" size="5" data-rule-number="true" data-msg-number="请写上商品金额" data-rule-required="true" data-msg-required="请写上商品金额" />
<span class="help-block">必填，单位是元，支持0.01此类格式</span>
</div>
</div>
</div>
</div>



<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">库存量</label>
<div class="col-sm-6">
<div class="input-group">
<input name="store" type="text" class="form-control" id="store" value="<?php if ($_smarty_tpl->tpl_vars['edit']->value['store'] >= 0) {
echo $_smarty_tpl->tpl_vars['edit']->value['store'];
}?>" size="5" />
<span class="help-block">非必填，购买后自动减少，留空则为无限量<br />(注：当库存为0时，不可购买)</span>
</div>
</div>
</div>
</div>



<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">上架</label>
<div class="col-sm-6">
<select name="available" class="form-control" id="available">
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value && $_smarty_tpl->tpl_vars['edit']->value['available'] == 1) {?>selected<?php }?>>是</option>
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value && $_smarty_tpl->tpl_vars['edit']->value['available'] == 0) {?>selected<?php }?> >否</option>
</select>

</div>
</div>
</div>




</div>



<div class="form-group">
<input type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
<input name="button" type="button" class="btn btn-danger" value="返回"  onclick='history.go(-1);'>
<input type="hidden" name="token" value="56fde7ce" />
</div>





</form>
</div>
<?php echo '<script'; ?>
 language="javascript">
$(document).ready(function() {
//$('.date-picker').datepicker();
$(".date-picker").datetimepicker({format: 'yyyy-mm-dd hh:ii'});
});

<?php echo '</script'; ?>
>
<?php }?>
</div>

<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>




<?php } elseif ($_smarty_tpl->tpl_vars['act']->value == 'infor') {?>
<table class="table table-hover">
      <thead>
        <tr>
          <th style="width:150px;">参数</th>
          <th>数据</th>
        </tr>
      </thead>
      <tbody>
<tr><td>订单标题：</td><td><?php echo $_smarty_tpl->tpl_vars['payment_info']->value['title'];?>
</td></tr>
<tr><td>备注：</td><td><?php echo $_smarty_tpl->tpl_vars['payment_info']->value['attach'];?>
</td></tr>
<tr><td>支付方式：</td><td><?php echo $_smarty_tpl->tpl_vars['payment_info']->value['bank_type'];?>
</td></tr>
<tr><td>支付金额：</td><td><?php echo $_smarty_tpl->tpl_vars['payment_info']->value['cash_fee'];?>
元</td></tr>
<tr><td>支付时间：</td><td><?php echo $_smarty_tpl->tpl_vars['payment_info']->value['pay_time'];?>
</td></tr>
<tr><td>币种：</td><td><?php echo $_smarty_tpl->tpl_vars['payment_info']->value['fee_type'];?>
</td></tr>
<tr><td>是否关注公众号：</td><td><?php echo $_smarty_tpl->tpl_vars['payment_info']->value['is_subscribe'];?>
</td></tr>
<tr><td>订单金额：</td><td><?php echo $_smarty_tpl->tpl_vars['payment_info']->value['total_fee'];?>
元</td></tr>
<tr><td>交易状态：</td><td><?php echo $_smarty_tpl->tpl_vars['payment_info']->value['trade_state'];?>
</td></tr>
<tr><td>支付场景：</td><td><?php echo $_smarty_tpl->tpl_vars['payment_info']->value['trade_type'];?>
</td></tr>
<tr><td>商户订单号：</td><td><?php echo $_smarty_tpl->tpl_vars['payment_info']->value['out_trade_no'];?>
</td></tr>
<tr><td>微信支付单号</td><td><?php echo $_smarty_tpl->tpl_vars['payment_info']->value['transaction_id'];?>
</td></tr>
      </tbody>
</table>
<a class="btn btn-danger mar4 pull-right" href="javascript:window.opener=null;window.open('','_self');window.close();" role="button">关闭窗口</a>

<?php } elseif ($_smarty_tpl->tpl_vars['act']->value == 'refund') {?>
<table class="table table-hover">
<thead>
<tr>
<th style="width:250px;">商户退款单号</th>
<th>退款方式</th>
<th style="width:250px;">退款单号</th>
<th>收款账户</th>
<th>退款金额</th>
<th>退款状态</th>
</tr>
</thead>
<tbody>
<?php
$__section_loop_1_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['arraylist']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_1_total = $__section_loop_1_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_1_total !== 0) {
for ($__section_loop_1_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_1_iteration <= $__section_loop_1_total; $__section_loop_1_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<tr>
<td><?php echo $_smarty_tpl->tpl_vars['arraylist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['out_refund_no'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['arraylist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['refund_channel'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['arraylist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['refund_id'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['arraylist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['refund_recv_accout'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['arraylist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['refund_fee'];?>
元</td>
<td><?php echo $_smarty_tpl->tpl_vars['arraylist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['refund_status'];?>
</td>
</tr>
<?php
}
}
?>
</tbody>
</table>




<table class="table table-hover">
<thead>
<tr>
<th style="width:250px;">交易单号</th>
<th style="width:250px;">商户单号</th>
<th>订单总额</th>
<th>支付总额</th>
<th>共退金额</th>
<th>退款次数</th>
</tr>
</thead>
<tbody>

<tr>
<td><?php echo $_smarty_tpl->tpl_vars['datalist']->value['transaction_id'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['datalist']->value['out_trade_no'];?>
</td>
<td><?php echo $_smarty_tpl->tpl_vars['datalist']->value['total_fee'];?>
元</td>
<td><?php echo $_smarty_tpl->tpl_vars['datalist']->value['cash_fee'];?>
元</td>
<td><?php echo $_smarty_tpl->tpl_vars['datalist']->value['refund_fee'];?>
元</td>
<td><?php echo $_smarty_tpl->tpl_vars['datalist']->value['refund_count'];?>
</td>
</tr>

</tbody>
</table>
<a class="btn btn-danger mar4 pull-right" href="javascript:window.opener=null;window.open('','_self');window.close();" role="button">关闭窗口</a>
<a class="btn btn-primary mar4 pull-right" href="javascript:window.location.reload();" role="button">刷新页面</a>
<?php }?>
</BODY></HTML><?php }
}
