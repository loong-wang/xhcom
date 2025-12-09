<?php
/* Smarty version 3.1.33, created on 2020-05-28 16:44:23
  from '/wwwroot/xuanhao.com/skins/default/porder.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ecf79e7e49192_28495263',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6fd2fea9e8a5f1b46fdfdbbc86b483d4a95ac65c' => 
    array (
      0 => '/wwwroot/xuanhao.com/skins/default/porder.html',
      1 => 1589947209,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:moudel/system/wxshare.html' => 1,
    'file:webse/common/top.html' => 1,
    'file:webse/common/here.html' => 1,
    'file:webse/common/bottom.html' => 1,
  ),
),false)) {
function content_5ecf79e7e49192_28495263 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="renderer" content="webkit" />
<title><?php echo $_smarty_tpl->tpl_vars['title']->value;?>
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

<div class="c-right" style="width:1130px;">
<?php $_smarty_tpl->_subTemplateRender("file:webse/common/here.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('static'=>$_smarty_tpl->tpl_vars['title']->value), 0, false);
?>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "hs") {?>
<form id="form1">
<table class="formTable-n">
                            <tr>
                                <th>
                                    出售的号码
                                </th>
                                <td>
                                  <input type="text" name="mobile" placeholder="必填：请输入您要出售的号码" autocomplete="off">
                                </td>
                            </tr>
                             <tr>
                                <th>
                                    抵消
                                </th>
                                <td>
                                    <input type="text" name="dixiao" placeholder="请输入抵消" autocomplete="off">
                                </td>
                            </tr>
                            <tr>
                                <th>
                                    出售价格
                                </th>
                                <td>
                                    <input type="text" name="price" placeholder="请输入号码价格" autocomplete="off"> 元<span>*(只能填整数，0代表面议)</span>
                                </td>
                            </tr>
                            <tr>
                                <th>
                                    您的电话
                                </th>
                                <td>
                                <input type="text" name="phone" placeholder="必填：请输入您的真实的电话" autocomplete="off">
                                </td>
                            </tr>
                           
                            <tr>
                                <th>
                                    备注信息
                                </th>
                                <td>
                                    <textarea name="remark" placeholder="备注信息：最大1000个字符！" autocomplete="off" style="width: 500px; height: 100px; padding: 5px; margin:10px 0;"></textarea>
                                    <span></span>
                                </td>
                            </tr>
                           
						   
                            <tr>
                                <th>
                                </th>
                                <td>
                                        <input id="btnadmo" type="submit" value="发 布" class="submitBt" />
                                </td>
                            </tr>
                        </table>
                        </form>
<?php }?>			
						
<?php if ($_smarty_tpl->tpl_vars['act']->value == "dz") {?>
<form id="form1">
<table class="formTable-n">
                            <tr>
                                <th>
                                    真实姓名
                                </th>
                                <td>
                                  <input type="text" name="name" placeholder="必填：请输入真实的姓名，必须输入中文！"  autocomplete="off">
                                </td>
                            </tr>
                            <tr>
                                <th>
                                    所在省市
                                </th>
                                <td>
                                <select name="order_province" class="form-control" style="float:left; margin-right:12px;"></select> <select name="order_city" class="form-control hide" style="float:left;"></select>
                                </td>
                            </tr>
							              
                             <tr>
                                <th>
                                    电话号码
                                </th>
                                <td>
                                    <input type="text" name="phone" placeholder="必填：请输入真实的电话，必须输入正确的格式！" autocomplete="off">
                                </td>
                            </tr>
                            <tr>
                                <th>
                                    QQ
                                </th>
                                <td>
                                    <input type="text" name="qq" placeholder="QQ号码必须是数字组成，且大于等于5位数！"  autocomplete="off"> 
                                </td>
                            </tr>
							
							<tr>
                                <th>
                                    您的要求
                                </th>
                                <td>
                                     <input type="text" name="request" placeholder="必填：例如：尾部8888，中间8888，ABAB等！" autocomplete="off"> 
                                    <span></span>
                                </td>
                            </tr>
							
							
						
                            <tr>
                                <th>
                                    备注信息
                                </th>
                                <td>
                                    <textarea name="remark" placeholder="备注信息：最大1000个字符！" autocomplete="off" style="width: 500px; height: 100px; padding: 5px; margin:10px 0;"></textarea>
                                    <span></span>
                                </td>
                            </tr>
                           
						   
                            <tr>
                                <th>
                                </th>
                                <td>
                                        <input id="btnadmo" type="submit" value="发 布" class="submitBt" />
                                </td>
                            </tr>
                        </table>
                        </form>
						
						
<?php }?>			
</div>
</div>

</div></div>
<?php echo '<script'; ?>
 language="javascript">

function get(target,value,addon){
 $("select[name='"+target+"']").empty();
 $("select[name='"+target+"']").append("<option value=''>选择"+addon+"</option>");
  $.ajax({
    type: "POST",
    url: "http://www.020jt.cn/ajax.php?act=city",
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

$("form#submitorder").submit(function(e){


 e.preventDefault();
     $.ajax(
     {
      type:"POST",//通常会用到两种：GET,POST。默认是：GET
      url:"http://www.020jt.cn/porder.php?act=pr",//(默认: 当前页地址) 发送请求的地址
      dataType:"JSON",//预期服务器返回的数据类型。
	  data: $(this).serialize(),
      beforeSend:beforeSend, //发送请求
      success:callback, //请求成功
      error:error
     });
});

function beforeSend(XMLHttpRequest){
layer.msg('正在预约中...', {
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
	$('#btnadmo').attr("disabled","disabled");
	$('#btnadmo').val('已成功预约交');
	$('#btnadmo').attr('type','button');
	if(msg.link) location.href=msg.link;
	
	}  
}
<?php echo '</script'; ?>
>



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
	$('#btnadmo').attr("disabled","disabled");
	$('#btnadmo').val('已成功提交');
	$('#btnadmo').attr('type','button');
   }
   
}
<?php echo '</script'; ?>
>

<?php $_smarty_tpl->_subTemplateRender("file:webse/common/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

</body>

</html><?php }
}
