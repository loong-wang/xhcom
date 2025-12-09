<?php
/* Smarty version 3.1.33, created on 2019-06-27 10:59:49
  from 'E:\web\kh165\adminc\skins\default\zt_mobile.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d14312519cff1_32328808',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '44016af3f51515683e6fb851cffd1dcdc756e515' => 
    array (
      0 => 'E:\\web\\kh165\\adminc\\skins\\default\\zt_mobile.html',
      1 => 1561604386,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:seamobile.html' => 4,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5d14312519cff1_32328808 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>巨腾信息科技有限公司管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<!--根据用户选择是否调用可视化代码库-->

<?php echo '<script'; ?>
 language="javascript" src="../include/fckeditor/fckeditor.js"><?php echo '</script'; ?>
>

<?php echo '<script'; ?>
 src="/3party/layui.js" charset="utf-8"><?php echo '</script'; ?>
>
</HEAD>
<BODY>
<div class="col-xs-12 col-lg-12">

<?php if ($_smarty_tpl->tpl_vars['act']->value == "deldup") {?>
<div class="panel panel-default">
<div class="panel-heading">号码去重</div>
<div class="panel-body">
<input id="getdup" type="button" value="查询重复号码" class="btn btn-primary col-lg-1"  /> <span class="text-danger" id="result"></span> (执行过程不要关闭浏览器)

<div class="clearfix"></div>
<br />
<a href="mobile.php?act=deldup&mod=process"  class="btn btn-primary col-lg-1" />删除重复号码</a> (相同号码只保留最后上传的，执行过程不要关闭浏览器)		
</div>
</div>
<?php echo '<script'; ?>
 language="javascript">
$("#getdup").click(function(){
 that=this;
 $("#result").html('正在执行，请耐心等待...... ');
 $.ajax({
 type: "POST",
 url: "mobile.php?act=deldup",
 dataType: "html",
 data:{1:1},
 async: false,
 success: function (data) {
   $("#result").html(data);
 },
 error: function () { alert("Error"); }
 });
});

<?php echo '</script'; ?>
>
<?php }?>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "records") {?>

<form action="mobile.php?act=recordsdel&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
" method="post">
<div class="panel panel-info">
<div class="panel-heading">上传日志</div>
<div class="panel-body">
<div class="table-responsive panel-body">
<table class="table table-hover">
					<thead>
						<tr>
						<th style="width:30px"></th>
							<th style="width:50px;" class="row-hover">编号<i></i></th>
							<th>Excel文件<i></i></th>
							<th style="width:160px;">上传时间<i></i></th>
							<th class="text-center" style="width:80px;">总记录<i></i></th>
                            <th style="width:150px;">执行情况</th>
							<th style="width:106px;">错误信息</th>
						</tr>


		
		
			</thead>
					<tbody id="table-hover">
 <?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['records_list']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
<tr>
<td class="moveid"><input name="moderate[]" type="checkbox" id="moderate" value="<?php echo $_smarty_tpl->tpl_vars['records_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
"></td>
<td><?php echo $_smarty_tpl->tpl_vars['records_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
</td>
<td><a target="_blank" href="../upload/system/csv/<?php echo $_smarty_tpl->tpl_vars['records_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['file'];?>
"><?php echo $_smarty_tpl->tpl_vars['records_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['file'];?>
</a></td>
<td><?php echo $_smarty_tpl->tpl_vars['records_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['addtime'];?>
</td>
<td class="text-center"><?php echo $_smarty_tpl->tpl_vars['records_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['total'];?>
</td>
<td class="text-center"><pre>总记录数：<?php echo $_smarty_tpl->tpl_vars['records_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['total'];?>
，成功：<?php echo $_smarty_tpl->tpl_vars['records_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['success'];?>
，失败：<?php echo $_smarty_tpl->tpl_vars['records_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['fail'];?>
，用时：<?php echo $_smarty_tpl->tpl_vars['records_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['usetime'];?>
秒</pre></td>
<td class="manage-menu text-center">
<?php if ($_smarty_tpl->tpl_vars['records_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['failinfo']) {?><a target="_blank" href="mobile.php?act=records&id=<?php echo $_smarty_tpl->tpl_vars['records_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
">查看</a><?php } else { ?>无<?php }?>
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
</div>

<input name="button" type="button" class="btn btn-primary col-lg-1" value="全选"  onclick='CheckAll(this.form,4)'>
<input type="submit" class="btn btn-danger" value="提交" /> 
<input type="radio" name="operation" value="available" /><font color="#0066ff"> 显示</font>
<input name="operation" type="radio" value="del" checked="checked" /><font color="#FF5B5B"> 删除</font>
<div class="pull-right"><?php echo $_smarty_tpl->tpl_vars['page']->value;?>
</div>


</form>

<?php }
if ($_smarty_tpl->tpl_vars['act']->value == "excle") {?>
<div class="panel panel-default">
<div class="panel-heading">批量导入号码</div>
<div class="panel-body">
<form method="post" action="?act=excle" enctype="multipart/form-data">
<input name="csvfile" type="file" class="form-control" required accept=".csv" />
<br />
<input lay-submit lay-filter="LAY-user-role-submit" id="LAY-user-role-submit" type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
</form>
<div class="clearfix"></div>
<br />

<figure class="highlight"><pre>
<span class="text-danger"><strong>说明：注意事项（请严格遵照以下要求，否则将会导入失败）：</strong><br /></span><br />(1)一行只能输入一个号码,手机号码必为11位,固话只能是7至8位且不得含有区号<br />(2)"手机号码"、"价格" &nbsp;为必填项，其它为选填项&nbsp;<br />(3)内含话费、价格、底价只能用整数，价格面议的填0<br />(4)只支持Excel文件(.csv)&nbsp;<br />(5)Excel文件中的工作表名必须是默认的"Sheet1"，列名必须严格按照样例文件<br />(6)每次导入的号码最好不超出1万个，如有更多可分多次导入<br />范例：<a href="example.csv" target="_blank" class="red">请点击此处下载范例文件进行号码录入</a></pre></figure>		
</div>
</div>
<?php }?>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "modall") {?>
<link rel="stylesheet" href="/3party/css/vendor.css"  media="all">
<link rel="stylesheet" href="/3party/css/layui.css"  media="all">
<div class="layui-row">

  <div class="layui-col-md12">
 
<div class="layui-fluid" style="margin:0; padding:0;">
    <div class="layui-card">
<?php $_smarty_tpl->_subTemplateRender("file:seamobile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>


<blockquote class="layui-elem-quote hide" style="text-align: center;"></blockquote>	  
	  
	  
<div class="layui-card-body">

<div class="layui-tab" style="margin: 30px 0;">
        <ul class="layui-tab-title">
          <li class="layui-this">批量修改号码介绍</li>
          <li>批量改价</li>
          <li>批量修改供应商</li>
        </ul>
        <div class="layui-tab-content">
          <div class="layui-tab-item layui-show"> 
            


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">详细介绍：</label>
<div class="col-sm-9 col-xs-12">
<textarea id="detail" style="height:150px;" name="detail" class="form-control" cols="60"></textarea>
<span class="help-block"></span>
</div>
</div>
</div>
<div class="form-group ">
<label class="col-xs-12 col-sm-3 col-md-2 control-label"></label>
<input id="detail" type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1 subajax" />
</div>




          </div>
          <div class="layui-tab-item">


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">调整当前售价：</label>
<div class="col-sm-2">
<select name="PriceOperator" class="form-control" id="PriceOperator" >
<option value="+">+</option>
<option value="*">x</option>
</select>
 </div>
<div class="col-sm-3">
 <input name="price" type="text" class="form-control" id="price" placeholder="填正负整数或小数"  />
</div>
<span class="help-block">示例：+ 100 （加价100），+ -100 （降价100），x 1.5 （加价1.5倍），x 0.9 （打9折）</span>
</div>
</div>
<div class="form-group ">
<label class="col-xs-12 col-sm-3 col-md-2 control-label"></label>
<input id="pricebtn" type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1 subajax" />
</div>



		  </div>
          <div class="layui-tab-item">


<div class="panel-body">
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">供应商信息：</label>
<div class="col-sm-5">
 <input name="supplytext" type="text" class="form-control" id="supplytext" />
</div>
<span class="help-block"> (必填) 例：张三丰13800138000 </span>
</div>
</div>
<div class="form-group ">
<label class="col-xs-12 col-sm-3 col-md-2 control-label"></label>
<input id="supplybtn" type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1 subajax" />
</div>



		  </div>
        </div>
</div>


</div>


</div>
</div>
</div>
</div>
<?php $_smarty_tpl->_subTemplateRender("file:seamobile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('html'=>"script"), 0, true);
echo '<script'; ?>
 language="javascript">
$().ready(function() {
 $(".subajax").click(function(){
  act=$(this).attr("id");
  modnum=$("#modnum").html();
  if(modnum>0){
      field.action=act;
      field.detail=$("#detail").val();
	  field.price=$("#price").val();
	  field.PriceOperator=$("#PriceOperator").val();
	  field.supplytext=$("#supplytext").val();
	  
	  
	  
      $.ajax({
	     type: "POST",
	     url: "mobile.php?act=getdata",
	     dataType: "html",
	     data:field,
	     async: false,
	     beforeSend:function(){
		 	 layer.load();	   
	     },
	     success: function (data) {
			 layer.msg('批量操作成功...');
			 layer.closeAll('loading');
	     },
	     error: function () {layer.msg('操作失败，请重试');}
	    });
  }else{
    layer.msg('未有符合条件的号码，请先进行筛选');
  }
  
});

});
 
<?php echo '</script'; ?>
>
<?php }
if ($_smarty_tpl->tpl_vars['act']->value == "list") {?>
<link rel="stylesheet" href="/3party/css/vendor.css"  media="all">
<link rel="stylesheet" href="/3party/css/layui.css"  media="all">





<div class="layui-row">

  <div class="layui-col-md12">
 
<div class="layui-fluid" style="margin:0; padding:0;">
    <div class="layui-card">
<blockquote class="layui-elem-quote" style="text-align: center;">号码库共有 <span style="font-size:2em;" class="layui-text-red"><strong><?php echo $_smarty_tpl->tpl_vars['total']->value;?>
</strong></span> 个号码</blockquote>
<?php $_smarty_tpl->_subTemplateRender("file:seamobile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

<div class="layui-card-body">
        <div style="padding-bottom: 10px;">
          <a class="layui-btn layuiadmin-btn-list" href="mobile.php?act=dopost">添加新号码</a>
        </div>
        <table id="LAY-app-content-list" lay-filter="LAY-app-content-list"></table> 
		<?php echo '<script'; ?>
 type="text/html" id="test-table-toolbar-toolbarDemo">
              <div class="layui-btn-container">
                <button class="layui-btn layui-btn-sm" lay-event="del">删除所选</button>
                <button class="layui-btn layui-btn-sm" lay-event="sale">设为已售</button>
                <button class="layui-btn layui-btn-sm" lay-event="nosale">取消未售</button>
                <button class="layui-btn layui-btn-sm" lay-event="recom">设为推荐</button>
                <button class="layui-btn layui-btn-sm" lay-event="norecom">取消推荐</button>
              </div>
        <?php echo '</script'; ?>
>
        <?php echo '<script'; ?>
 type="text/html" id="leaseTpl">
          {{#  if(d.islease==1){ }}
            <button class="layui-btn layui-btn-xs">租</button>
          {{#  } else { }}
            <button class="layui-btn layui-btn-primary layui-btn-xs">售</button>
          {{#  } }}
        <?php echo '</script'; ?>
>
		
		
        <?php echo '<script'; ?>
 type="text/html" id="yesnoTpl_1">
          {{#  if(d.isrecom==1){ }}
            <button class="layui-btn layui-btn-xs">是</button>
          {{#  } else { }}
            <button class="layui-btn layui-btn-primary layui-btn-xs">否</button>
          {{#  } }}
        <?php echo '</script'; ?>
>
        <?php echo '<script'; ?>
 type="text/html" id="yesnoTpl_2">
          {{#  if(d.issale==1){ }}
            <button class="layui-btn layui-btn-xs">是</button>
          {{#  } else { }}
            <button class="layui-btn layui-btn-primary layui-btn-xs">否</button>
          {{#  } }}
        <?php echo '</script'; ?>
>
		
		
        <?php echo '<script'; ?>
 type="text/html" id="table-content-list">
<a class="layui-btn layui-btn-xs" lay-event="edit">编辑</a>
        <?php echo '</script'; ?>
>
</div>


</div>
</div>
</div>
</div>
<?php $_smarty_tpl->_subTemplateRender("file:seamobile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('html'=>"script"), 0, true);
}?>


<?php if ($_smarty_tpl->tpl_vars['act']->value == "dopost") {
if (!$_smarty_tpl->tpl_vars['edit']->value) {?><form id="defaultForm" name="create" method="post" action="?act=dopostsave" onSubmit="return checkmob()" enctype="multipart/form-data"><?php }?>
<div class="layui-form">
<div class="panel panel-default">
<?php if (!$_smarty_tpl->tpl_vars['edit']->value) {?><div class="panel-heading">手工录入号码</div><?php }?>
			<div class="panel-body">



<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">归属地：</label>
<div class="col-sm-2">
  <select lay-ignore class="form-control" name="province" id="Province" <?php if (!$_smarty_tpl->tpl_vars['edit']->value) {?>disabled<?php }?> >

  <option value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['province'];?>
"><?php echo $_smarty_tpl->tpl_vars['edit']->value['province'];?>
</option>
  <option value="">==请选择===</option>
  </select>
 
 
 </div>
 
 <div class="col-sm-2">
  <select lay-ignore class="form-control" name="city" id="City" <?php if (!$_smarty_tpl->tpl_vars['edit']->value) {?>disabled<?php }?>>
  
  <option value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['city'];?>
"><?php echo $_smarty_tpl->tpl_vars['edit']->value['city'];?>
</option>
  
  
  <option value="">==请选择===</option>

  
  </select>
 </div>
<span class="help-block"><?php if (!$_smarty_tpl->tpl_vars['edit']->value) {?>无须处理，API自动生成<?php }?></span>
 
</div>

<div class="clearfix"></div>
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">运营商：</label>
<div class="col-sm-2">
<select lay-ignore name="company" class="form-control" <?php if (!$_smarty_tpl->tpl_vars['edit']->value) {?>disabled<?php }?>>
<option value="">自动生成</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['company'] == "移动") {?>selected="selected"<?php }?> value="移动">移动</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['company'] == "联通") {?>selected="selected"<?php }?> value="联通">联通</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['company'] == "电信") {?>selected="selected"<?php }?> value="电信">电信</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['company'] == "虚商") {?>selected="selected"<?php }?> value="虚商">虚商</option>
</select>
</div>
<span class="help-block"><?php if (!$_smarty_tpl->tpl_vars['edit']->value) {?>无须处理，API自动生成<?php }?></span>
</div>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手机号码：</label>
<div class="col-sm-9 col-xs-12">
<?php if ($_smarty_tpl->tpl_vars['edit']->value) {?>
<input name="id" type="hidden" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['id'];?>
">
<input name="mobile" data-rule-required="true" disabled="disabled" data-msg-required="请输入手机号码" class="form-control" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['mobile'];?>
">
<span class="help-block"></span>
<?php } else { ?>
<textarea name="mobile" id="mobile" data-rule-required="true" data-msg-required="请输入手机号码" class="form-control" style="height:250px;" ></textarea>
<span class="help-block">请输入11位手机号码，可输入多个，每行一个</span>
<?php }?>
</div>
</div>



<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">价格：</label>

<div class="col-sm-9">
<div class="row">

<div class="col-sm-6"><div class="input-group">
<input name="price1" type="text" class="form-control" id="price1" value="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['edit']->value['price1'])===null||$tmp==='' ? '0' : $tmp);?>
"  />
<span class="input-group-addon">元(售价)</span>
</div>
<span class="help-block">售价必填，(只能填整数，0代表面议)</span>
</div>
<div class="col-sm-6">
<div class="input-group">
<input name="price2" type="text" class="form-control" id="price2" value="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['edit']->value['price2'])===null||$tmp==='' ? '0' : $tmp);?>
"  />
<span class="input-group-addon">元(底价)</span>
</div>
<span class="help-block">&nbsp;</span>
</div>
<div class="col-sm-6"><div class="input-group">
<input name="price3" type="text" class="form-control" id="price3" value="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['edit']->value['price3'])===null||$tmp==='' ? '0' : $tmp);?>
"  />
<span class="input-group-addon">元(内含话费)</span>
</div></div>
<div class="col-sm-6"><div class="input-group">
<input name="price4" type="text" class="form-control" id="price4" value="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['edit']->value['price4'])===null||$tmp==='' ? '0' : $tmp);?>
"  />
<span class="input-group-addon">元(预存话费)</span>
</div></div>
</div>
</div>

</div>


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">详细介绍：</label>
<div class="col-sm-9 col-xs-12">
<textarea id="detail" style="height:150px;" name="detail" class="form-control" cols="60"><?php echo $_smarty_tpl->tpl_vars['edit']->value['detail'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">初始套餐：</label>
<div class="col-sm-9 col-xs-12">
<input name="init" type="text" class="form-control" id="init" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['init'];?>
" />
<span class="help-block"></span>
</div>
</div>



 
<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">备注
(仅我可见)：</label>
<div class="col-sm-9 col-xs-12">
<textarea name="bewrite" class="form-control" /><?php echo $_smarty_tpl->tpl_vars['edit']->value['bewrite'];?>
</textarea>
<span class="help-block"></span>
</div>
</div>

<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">供应商：</label>
<div class="col-sm-9 col-xs-12">
<input name="supply" type="text" class="form-control" id="supply" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['supply'];?>
" />
<span class="help-block"></span>
</div>
</div>

<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">批号：</label>
<div class="col-sm-9 col-xs-12">
<input name="batch" type="text" class="form-control" id="batch" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['batch'];?>
" />
<span class="help-block"></span>
</div>
</div>


<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">租售：</label>

<div class="col-sm-2">
<select lay-ignore name="islease" class="form-control" >
<option value="0" <?php if ($_smarty_tpl->tpl_vars['edit']->value['islease'] == 0) {?>selected="selected"<?php }?>>出售</option>
<option value="1" <?php if ($_smarty_tpl->tpl_vars['edit']->value['islease'] == 1) {?>selected="selected"<?php }?>>出租</option>
</select>
 </div>
</div>




</div></div>
<div class="form-group <?php if ($_smarty_tpl->tpl_vars['edit']->value) {?>hide<?php }?>">
<input lay-submit lay-filter="LAY-user-role-submit" id="LAY-user-role-submit" type="submit" name="submit" value="提交" class="btn btn-primary col-lg-1" />
</div>
</div>
<?php if (!$_smarty_tpl->tpl_vars['edit']->value) {?></form><?php }?>

<?php echo '<script'; ?>
 language="javascript">
$(function () {
 

 
 //默认绑定省
 ProviceBind();
 //绑定事件
 $("#Province").change( function () {
 CityBind();
 })
  
})
<?php echo '</script'; ?>
>

<?php }?>
</div>


<?php echo '<script'; ?>
>	
  layui.config({
    base: '/3party/modules/' //静态资源所在路径
  }).extend({
    index: 'lib/index' //主入口模块
  }).use(['form', 'table', 'layarea', 'contlist','laydate','element'], function(){
    var $ = layui.jquery
	,flow = layui.flow
    ,form = layui.form
    ,table = layui.table
	,layarea = layui.layarea
	,element = layui.element
	laydate = layui.laydate;


form.on('select(Province)', function(data){
 CityBind();
 form.render('select');
});


//form.on('checkbox()', function(data){
// if(data.elem.checked==true) data.value=1;
// if(data.elem.checked==false) data.value=0;
// alert(data.value);
//});        



	
	//监听搜索
    form.on('submit(LAY-user-front-search)', function(data){
      var field = data.field;
      <?php if ($_smarty_tpl->tpl_vars['act']->value == "modall") {?>
        field.mod="modall";
	    $.ajax({
	     type: "GET",
	     url: "mobile.php?act=getdata",
	     dataType: "html",
	     data:field,
	     async: false,
	     beforeSend:function(){
		 	 layer.load();	   
	     },
	     success: function (data) {
			 $(".layui-elem-quote").html(data);
			 $(".layui-elem-quote").removeClass("hide");
			 layer.closeAll('loading');
			 window.field=field;
	     },
	     error: function () {layer.msg('操作失败，请重试');}
	    });
	  <?php }?>
      <?php if ($_smarty_tpl->tpl_vars['act']->value == "list") {?>table.reload('LAY-app-content-list', {where: field,page: {curr: 1}});<?php }?>
    });
	
	
	layarea.render({
        elem: '#area-picker',
        change: function (res) {
            //选择结果
            console.log(res);
        }
    });
	//日期范围
    laydate.render({
      elem: '#test-laydate-range-date'
      ,range: true
    });
    $('.layui-btn.layuiadmin-btn-useradmin').on('click', function(){
      var type = $(this).data('type');
      active[type] ? active[type].call(this) : '';
    });
  });
<?php echo '</script'; ?>
>


<?php echo '<script'; ?>
 language="javascript">

 function checkmob(){
 mobile=$("#mobile").val();
 flag=false;
 $.ajax({
 type: "POST",
 url: "?act=checkmob",
 dataType: "JSON",
 data: { "mobile": mobile},
 async: false,
 success: function (data) {
  if(data.code==1){
   alert(data.msg);
  }else{
    flag=true;
  }
 // flag=true
 },
 error: function () { alert("Error"); }
 });
 
 
 
  return flag;
 }
 
 
 




function Bind(str) {
 $("#Province").val(str);
}
function ProviceBind() {
 //清空下拉数据


 var str =$("#Province").html;
 $.ajax({
 type: "POST",
 url: "/ajax.php?act=city",
 dataType: "JSON",
 async: false,
 success: function (data) {
  //从服务器获取数据进行绑定
  $.each(data, function (i, item) {
  str += "<option rel="+item.id+" value=" + item.text + ">" + item.text + "</option>";
  })
  //将数据添加到省份这个下拉框里面
  $("#Province").append(str);
 },
 error: function () { alert("Error"); }
 });
 
 
  
  
}
function CityBind() {
 
 var provice = $("#Province").find("option:selected").attr("rel");
 provice=(typeof(provice) == 'undefined')?"":provice;

 //判断省份这个下拉框选中的值是否为空
 if (provice == "") {
 return;
 }
 $("#City").html("");
 var str = "<option value=''>==请选择===</option>";
 
 
 $.ajax({
 type: "POST",
 url: "/ajax.php?act=city",
 data: { "parentid": provice},
 dataType: "JSON",
 async: false,
 success: function (data) {
  //从服务器获取数据进行绑定
  $.each(data, function (i, item) {
  str += "<option value=" + item.text + ">" + item.text + "</option>";
  })
  //将数据添加到省份这个下拉框里面
  $("#City").append(str);
 },
 error: function () { alert("Error"); }
 });
 
 
}

<?php echo '</script'; ?>
>




<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML><?php }
}
