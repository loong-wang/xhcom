<?php
/* Smarty version 3.1.33, created on 2021-08-11 18:32:36
  from '/wwwroot/xuanhao.com/webse/common/orderform.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_6113a744280752_41317341',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '46610a58dc9a87a3a589d27737c93290fec33a8b' => 
    array (
      0 => '/wwwroot/xuanhao.com/webse/common/orderform.html',
      1 => 1628677955,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6113a744280752_41317341 (Smarty_Internal_Template $_smarty_tpl) {
?><div id="formele" class="listright" style="margin-top: 5px;">
        <ul class="inline t1">
<?php if ($_smarty_tpl->tpl_vars['formview']->value) {?><li><?php echo $_smarty_tpl->tpl_vars['weblang']->value['mob_iflike'];?>
<font color="#0000FF"><b><?php echo $_smarty_tpl->tpl_vars['view']->value['mobile'];?>
</b></font><?php echo $_smarty_tpl->tpl_vars['weblang']->value['mob_iflike_more'];?>
</li>
<?php } else { ?>
<li>请认真填写您的联系信息，以便我们查询到号码第一时间联系您。</li>
<?php }?>
        </ul>

<form id="submitorder">
<input name="face" value="<?php echo $_smarty_tpl->tpl_vars['view']->value['face'];?>
" type="hidden" />
<table class="formTable-n">
                            <tr>
                                <th>
                                    收货人姓名
                                </th>
                                <td>
                                  <input type="text" name="name" placeholder="必填：请输入收货人姓名" autocomplete="off">
								  <textarea name="mobile" style="display:none;"><?php echo (($tmp = @$_smarty_tpl->tpl_vars['mobile']->value)===null||$tmp==='' ? $_smarty_tpl->tpl_vars['view']->value['mobile'] : $tmp);?>
</textarea>
						<?php if (!$_smarty_tpl->tpl_vars['view']->value['face']) {?><input type="hidden" name="price" value="<?php echo $_smarty_tpl->tpl_vars['view']->value['price1num'];?>
"><?php }?>
								  <input type="hidden" name="mid" value="<?php echo $_smarty_tpl->tpl_vars['view']->value['id'];?>
">
								  <input type="hidden" name="form" value="<?php echo $_smarty_tpl->tpl_vars['subroot']->value['truename'];?>
">
                                </td>
                            </tr>
                             <tr>
                                <th>
                                    收货人手机号码
                                </th>
                                <td>
                                    <input type="text" name="phone" placeholder="必填：请输入收货人手机号码" autocomplete="off">
                                </td>
                            </tr>
                            <tr>
                                <th>
                                    省市
                                </th>
                                <td>

<select name="order_province" class="form-control" style="float:left; margin-right:12px;"></select>
<select name="order_city" class="form-control hide" style="float:left;"></select>
                                </td>
                            </tr>
                            <tr>
                                <th>
                                    地址
                                </th>
                                <td>
                                <input type="text" name="address" placeholder="必填：区/街道/镇+村/小区/写字楼+门牌号" autocomplete="off">
                                </td>
                            </tr>
<tr>
                                    <th>验证码</th>
                                    <td><input type="text" name="code" placeholder="验证码" autocomplete="off" style="width:120px;"> <img onclick="regetImageN(this);" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/include/auth/getimage.php?height=36" />
                                        <?php echo $_smarty_tpl->tpl_vars['lang']->value['notice_code'];?>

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



<?php if ($_smarty_tpl->tpl_vars['payment']->value['open'] && !$_smarty_tpl->tpl_vars['view']->value['face']) {?>
                          
                            <tr>
                                <th>支付说明：
                                </th>
                                <td valign="top">
                                     <?php echo nl2br($_smarty_tpl->tpl_vars['payment']->value['remark']);?>

                                </td>
                            </tr>
                            <tr>
                                <th>支付方式：
                                </th>
                                <td>
<?php if ($_smarty_tpl->tpl_vars['payment']->value['alipay_status']) {?>
<input name="method" type="radio" value="alipay" /> <img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/images/alipay.png" /><Br />
<?php }
if ($_smarty_tpl->tpl_vars['payment']->value['wxpay_status']) {?>
<input name="method" type="radio" value="wxpay" /> <img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/images/wxpay.png" />
<?php }?>
                                </td>
                            </tr>
<?php } else { ?>
  <tr>
                                <th>
                                    付款方式:
                                </th>
                                <td>

<select name="paymethod" class="form-control">
 <option value="">请选择付款方式</option>
 <option value="1">来店自取</option>
 <option value="2">货到付款</option>
 <option value="3">扫码支付</option>
</select>
                                </td>
                            </tr>


<?php }?>
                            <tr>
                                <th>
                                </th>
                                <td>
                                        <input id="btnadmo"  type="submit" value="立即预定<?php if ($_smarty_tpl->tpl_vars['payment']->value['open'] && !$_smarty_tpl->tpl_vars['view']->value['face']) {?>(需支付 &yen; <?php echo $_smarty_tpl->tpl_vars['view']->value['paymoney'];?>
元 )<?php }?>" class="submitBt" />
                                </td>
                            </tr>





                        </table>
                        </form>
						
						
</div>
<?php echo '<script'; ?>
 language="javascript">

function get(target,value,addon){
 $("select[name='"+target+"']").empty();
 $("select[name='"+target+"']").append("<option value=''>选择"+addon+"</option>");
  $.ajax({
    type: "POST",
    url: "<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/ajax.php?act=city",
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
      url:"<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/porder.php?act=pr",//(默认: 当前页地址) 发送请求的地址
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
	$('#btnadmo').val('已成功预约，请等待客服联系');
	$('#btnadmo').attr('type','button');
	if(msg.link) location.href=msg.link;
	
	}  
}
<?php echo '</script'; ?>
><?php }
}
