<?php
/* Smarty version 3.1.33, created on 2020-05-27 14:15:24
  from '/wwwroot/xuanhao.com/skins/default/m/4/porder.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ece057c2010a7_36950902',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '4c918194df0936bbd1cb2dd9d243629be16c5318' => 
    array (
      0 => '/wwwroot/xuanhao.com/skins/default/m/4/porder.html',
      1 => 1587199622,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:m/4/common/script.html' => 1,
    'file:m/4/common/bottom.html' => 1,
  ),
),false)) {
function content_5ece057c2010a7_36950902 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html>



<html>



<head>



<meta charset="utf-8">



<meta http-equiv="X-UA-Compatible" content="IE=Edge，chrome=1">



<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">



    <title><?php echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['truename'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['name'] : $tmp);?>
</title>



    <meta name="keywords" content="<?php echo $_smarty_tpl->tpl_vars['setup']->value['key'];?>
" />



    <meta name="description" content="<?php echo $_smarty_tpl->tpl_vars['setup']->value['other'];?>
"/>



<?php $_smarty_tpl->_subTemplateRender("file:m/4/common/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>



</head>



<body id="g_body">







<div class="Header"><div class="nav-btn" style="width:10%; float:left;"><div class="ub-img1 ico_left"></div></div><?php echo $_smarty_tpl->tpl_vars['title']->value;?>
<div class="nav-btn" style="width:10%; float:right;"></div></div>







<Br><Br><Br>

<?php if ($_smarty_tpl->tpl_vars['act']->value == 'dz') {?>
<div class="container">
<blockquote class="layui-elem-quote" style="border-left: 5px solid #1E9FFF;">&nbsp;&nbsp;&nbsp;&nbsp;亲爱的用户，如果您在平台上未能找到想要的号码，您可通过平台在线号码定制功能定制您想要的号码，只要直接填写以上定制信息与我们联系，我们将会尽快为您找到你所需要的或类似的号码，更好地为您服务。</blockquote>
<form id="submitorder">
          <div class="layui-card-header"><strong>我要定制</strong></div>
          <div class="layui-card-body layui-row layui-col-space10">
            <div>
              <select name="order_province" class="form-control" style="width:45%; float:left; margin-right:10%;"></select>
              <select name="order_city" class="form-control hide" style="width:45%; float:left;"></select>
            </div>
			<div class="clearfix"></div>    
			<div class="layui-col-md12">
              <input type="text" name="name" placeholder="必填：请输入真实的姓名，必须输入中文！" autocomplete="off" class="layui-input">
            </div>
            <div class="layui-col-md6">
              <input type="text" name="phone" placeholder="必填：请输入真实的电话，必须输入正确的格式！" autocomplete="off" class="layui-input">
            </div>
            <div class="layui-col-md6">
              <input type="text" name="qq" placeholder="QQ号码必须是数字组成，且大于等于5位数！" autocomplete="off" class="layui-input">
            </div>
			       
            <div class="layui-col-md6">
              <input type="text" name="request" placeholder="必填：例如：尾部8888，中间8888，ABAB等！" autocomplete="off" class="layui-input">
            </div>
			
            <div class="layui-col-md6">
			<textarea name="remark" placeholder="最大1000个字符！" autocomplete="off" class="layui-textarea"></textarea>
            </div>
			
			
            <div class="layui-col-md6">
			<button id="btnadmo" class="layui-btn layui-btn-normal" lay-submit lay-filter="component-form-element">立即定制</button>
            </div>
</div>
</form>
</div>
<?php echo '<script'; ?>
 language="javascript">
function get(target,value,addon){
 $("select[name='"+target+"']").empty();
 $("select[name='"+target+"']").append("<option value=''>选择"+addon+"</option>");
  $.ajax({
    type: "POST",
    url: "/ajax.php?act=city",
    dataType: "JSON",
	data: { "parentid": value},
    async: false,
    success: function (data) {
  //从服务器获取数据进行绑定
  $.each(data, function (i, item) {
   $("select[name='"+target+"']").append("<option value='"+item.id+"'>"+item.text+"</option>");
  })
  if(data!='') $("select[name='"+target+"']").removeClass("hide");
 },
// error: function () { alert("Error"); }
 });
}
get("order_province",0,'省份');
$("select[name='order_province']").change(function(){
  $("select[name='order_city']").addClass("hide");
   if($(this).val()=='') return false;
  get("order_city",$(this).val(),"城市");
});

<?php echo '</script'; ?>
>
<?php }?>




<?php if ($_smarty_tpl->tpl_vars['act']->value == 'jb') {?>
<div class="container">
<blockquote class="layui-elem-quote" style="border-left: 5px solid #1E9FFF;">&nbsp;&nbsp;&nbsp;&nbsp;亲爱的用户，业务员要求其他微信或者其它非我司官方指定账户，欢迎您及时向我司举报，一经核实 并有重金酬谢！</blockquote>
<form id="submitorder">
          <div class="layui-card-header"><strong>我要举报</strong></div>
          <div class="layui-card-body layui-row layui-col-space10">
			<div class="clearfix"></div>    
			<div class="layui-col-md12">
              <input type="text" name="name" placeholder="必填：客服微信名称" autocomplete="off" class="layui-input">
            </div>
            <div class="layui-col-md6">
              <input type="text" name="wechat" placeholder="必填：客服联系电话或者微信号" autocomplete="off" class="layui-input">
            </div>
            <div class="layui-col-md6">
              <input type="text" name="phone" placeholder="必填：您的电话号码(将被严格保密)" autocomplete="off" class="layui-input">
            </div>
            <div class="layui-col-md6">
			<textarea name="remark" placeholder="必填：事件描述" autocomplete="off" class="layui-textarea"></textarea>
            </div>
            <div class="layui-col-md6">
			<button id="btnadmo" class="layui-btn layui-btn-normal" lay-submit lay-filter="component-form-element">马上举报</button>
            </div>
</div>
</form>
</div>
<?php }?>



<?php if ($_smarty_tpl->tpl_vars['act']->value == 'ts') {?>
<div class="container">
<blockquote class="layui-elem-quote" style="border-left: 5px solid #1E9FFF;">&nbsp;&nbsp;&nbsp;&nbsp;亲爱的用户，如果您有什么好的建议，或者对我们的服务不满意，可填写在下方，我们将在看到后的第一时间处理问题！</blockquote>
<form id="submitorder">
          <div class="layui-card-header"><strong>我有话说</strong></div>
          <div class="layui-card-body layui-row layui-col-space10">
			<div class="clearfix"></div>    
			<div class="layui-col-md12">
              <input type="text" name="name" placeholder="必填：您是找哪个业务员购买的" autocomplete="off" class="layui-input">
            </div>
            <div class="layui-col-md6">
			<textarea name="remark" placeholder="必填：投诉内容或建议" autocomplete="off" class="layui-textarea"></textarea>
            </div>
            <div class="layui-col-md6">
			<textarea name="request" placeholder="必填：您的诉求" autocomplete="off" class="layui-textarea"></textarea>
            </div>
            <div class="layui-col-md6">
			<textarea name="contact" placeholder="必填：留下您的联系方式" autocomplete="off" class="layui-textarea"></textarea>
            </div>
            <div class="layui-col-md6">
			<button id="btnadmo" class="layui-btn layui-btn-normal" lay-submit lay-filter="component-form-element">马上举报</button>
            </div>
</div>
</form>
</div>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['act']->value == 'hs') {?>
<div class="container">
<blockquote class="layui-elem-quote" style="border-left: 5px solid #1E9FFF;">&nbsp;&nbsp;&nbsp;&nbsp;亲爱的用户，请确保信息无误,我们相关专员会通过以下电话联系您（您也可以直接联系我们在线客服沟通）</blockquote>
<form id="submitorder">
          <div class="layui-card-header"><strong>出售靓号</strong></div>
          <div class="layui-card-body layui-row layui-col-space10">
			<div class="clearfix"></div>    
			<div class="layui-col-md12">
              <input type="text" name="mobile" placeholder="必填：请输入您要出售的号码" autocomplete="off" class="layui-input">
            </div>
            <div class="layui-col-md6">
			<input type="text" name="dixiao" placeholder="请输入抵消" autocomplete="off" class="layui-input">
            </div>
            <div class="layui-col-md6">
			<input type="text" name="price" placeholder="请输入号码价格" autocomplete="off" class="layui-input">
            </div>
            <div class="layui-col-md6">
			<input type="text" name="phone" placeholder="必填：请输入您的真实的电话" autocomplete="off" class="layui-input">
            </div>
            <div class="layui-col-md6">
			<textarea name="remark" placeholder="备注信息：最大1000个字符！" autocomplete="off" class="layui-textarea"></textarea>
            </div>
            <div class="layui-col-md6">
			<button id="btnadmo" class="layui-btn layui-btn-normal" lay-submit lay-filter="component-form-element">马上出售</button>
            </div>
</div>
</form>
</div>
<?php }?>


<?php echo '<script'; ?>
 language="javascript">
$("form").submit(function(e){
 e.preventDefault();
     $.ajax(
     {
      type:"POST",//通常会用到两种：GET,POST。默认是：GET
      url:"<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/porder.php?act=<?php echo $_smarty_tpl->tpl_vars['act']->value;?>
",//(默认: 当前页地址) 发送请求的地址
      dataType:"JSON",//预期服务器返回的数据类型。
	  data: $(this).serialize(),
      beforeSend:beforeSend, //发送请求
      success:callback, //请求成功
      error:error
     });
});

function beforeSend(XMLHttpRequest){
layer.msg('正在提交中...', {
  icon: 16
  ,time: 0 //不自动关闭
  ,shade: 0.5
});
}


function error(XMLHttpRequest, textStatus, errorThrown){
 layer.msg('提交出错了，请重新点击提交。', {time: 5000, icon:2});
}
function callback(msg){
   if(msg.status==0){
    layer.msg(msg.msg, {time: 3000, icon:2});
   }else{
    layer.msg(msg.msg, {time: 3000, icon:6});
	$('#btnadmo').addClass('layui-btn-disabled');
	$('#btnadmo').html('已成功提交');
	$('#btnadmo').attr('type','button');
   }
   
}
<?php echo '</script'; ?>
>


<?php $_smarty_tpl->_subTemplateRender("file:m/4/common/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>



</body>



</html>
<style>

body img{ max-width:100%;}
</style>

<?php }
}
