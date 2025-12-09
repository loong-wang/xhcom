<?php
/* Smarty version 3.1.33, created on 2020-07-10 10:45:11
  from '/wwwroot/xuanhao.com/skins/default/m/4/mob.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5f07d63703ad26_96461126',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '8e9b84c205f7ab3f09cec56dc55d9f09747002cd' => 
    array (
      0 => '/wwwroot/xuanhao.com/skins/default/m/4/mob.html',
      1 => 1594349100,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:m/4/common/script.html' => 1,
    'file:m/4/common/comjs.html' => 1,
  ),
),false)) {
function content_5f07d63703ad26_96461126 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/wwwroot/xuanhao.com/include/colib/plugins/modifier.span.php','function'=>'smarty_modifier_span',),1=>array('file'=>'/wwwroot/xuanhao.com/include/colib/plugins/function.math.php','function'=>'smarty_function_math',),));
if ($_GET['getajsx'] != 1) {?>
<!DOCTYPE html>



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

<?php }?>





<div class="Header">



<div class="nav-btn" style="width:10%; float:left;"><div class="ub-img1 ico_left"></div></div>



靓号详情<div class="nav-btn" style="width:10%; float:right;"></div>



</div>







<Br><Br><Br>



























<div class="proClass">



    <div class="dinggou1">



        <div class="dinggou_haoma"><span><?php echo smarty_modifier_span($_smarty_tpl->tpl_vars['view']->value['mobile'],"b");?>
</span>



		<button class="btn btn-danger" style="font-size:1.5em;"><?php if ($_smarty_tpl->tpl_vars['view']->value['face']) {?>面议<?php } else { ?>￥ <?php echo $_smarty_tpl->tpl_vars['view']->value['price1'];?>
元<?php }?></button>



		<div class="clearfix"></div>



		<Br>



        </div>

<style>
.dinggou_beizhuR img { max-width:100%;}
</style>
        <table class="dinggou_beizhu">



            <tr><td class="dinggou_beizhuR">归属地：<span><?php echo $_smarty_tpl->tpl_vars['view']->value['province'];
echo $_smarty_tpl->tpl_vars['view']->value['city'];?>
</span></td></tr>



            <tr><td class="dinggou_beizhuR">运营商：<span><?php echo $_smarty_tpl->tpl_vars['view']->value['company'];
echo $_smarty_tpl->tpl_vars['view']->value['rt'];?>
</span></td></tr>



            <tr><td class="dinggou_beizhuR">话费：<span>￥ <?php echo $_smarty_tpl->tpl_vars['view']->value['price3'];?>
元</span></td></tr>



            <tr><td class="dinggou_beizhuR">套餐介绍：<span><?php $_smarty_tpl->assign("artvalue" , insert_gettags (array('id' => 0, 'prodir' => $_smarty_tpl->tpl_vars['prodir']->value, 'pid' => 0, 'num' => 1, 'title_num' => 20, 'text_num' => 200, 'tags' => $_smarty_tpl->tpl_vars['view']->value['init']),$_smarty_tpl), true);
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

<?php }?></span> 

            </td></tr>



            <!-- <tr><td class="dinggou_beizhuR">提示：<span style="line-height:20px;color:#666;">根据国家工信部（电话用户真实身份证信息登记规定），预订手机号码需要当面交易（或者协商交易方式）提供本人身份证原件营业厅办理。所有的号码必需实名登记激活方可使用!</span></td></tr> -->



			<tr><td class="dinggou_beizhuR ">



			







			</td></tr>



        </table>



        



     



    </div>

    <div  data-v-382bdec6="" data-v-2ff48222="" class="ad-wrapper ad-wrapper"><div data-v-382bdec6="" class="ad-item">

            <img data-v-382bdec6="" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/upload/system/images/huodong1.png" alt="" class="img-style"></div><div data-v-382bdec6="" class="ad-item"></div>
    </div>

    <div class="clearfix"></div>



    <div class="proinfo_bottom">



    <div class="proinfo_bottom_title"><a href="javascript:void(0);" class="floorTop_info select_hover">温馨提示</a></div>



    <div class="proinfo_bottom_conment">

            <div data-v-39cce780="" class="hint-content">根据国家工信部《电话用户真实身份信息登记规定》（工业和信息化部令第25号），所有号码必须实名登记方可使用! 号码未成功办理实名之前请不要做任何宣传活动。<Br><Br>由于线下多店面同步销售，数据更新可能延迟，购买前请咨询客服确认号码是否已经出售或提交订单预订等待客服回电确认。电话号码属于特殊商品，办理实名认证后，无法办理退换货，敬请凉解！<br></div>

       



        



    </div>



<?php if ($_smarty_tpl->tpl_vars['view']->value['issale']) {
} else { ?>
    <div class="proinfo_bottom_title"><a href="javascript:void(0);" class="floorTop_info select_hover">用户预定-安排工作人员联系您办理</a></div>



    <div class="proinfo_bottom_conment">
<form id="submitorder">
<div class="dinggou1">
<input type="hidden" name="mobile" value="<?php echo $_smarty_tpl->tpl_vars['view']->value['mobile'];?>
">
<?php if (!$_smarty_tpl->tpl_vars['view']->value['face']) {?><input type="hidden" name="price" value="<?php echo $_smarty_tpl->tpl_vars['view']->value['price1num'];?>
"><?php }?>
<input type="hidden" name="mid" value="<?php echo $_smarty_tpl->tpl_vars['view']->value['id'];?>
">
<input type="hidden" name="form" value="<?php echo $_smarty_tpl->tpl_vars['subroot']->value['truename'];?>
">
<input name="face" value="<?php echo $_smarty_tpl->tpl_vars['view']->value['face'];?>
" type="hidden" />
          <div class="layui-card-body layui-row layui-col-space10">
			<div class="layui-col-md12">
              <input type="text" name="name" placeholder="必填：请输入收货人姓名" autocomplete="off" class="layui-input">
            </div>
            <div class="layui-col-md6">
              <input type="text" name="phone" placeholder="必填：请输入收货人手机号码" autocomplete="off" class="layui-input">
            </div>
            <div>
              <select name="order_province" class="form-control" style="width:45%; float:left; margin-right:10%;"></select>
              <select name="order_city" class="form-control hide" style="width:45%; float:left;"></select>
            </div>
			   <div class="clearfix"></div>        
            <div class="layui-col-md6">
              <input type="text" name="address" placeholder="必填：区/街道/镇+村/小区/写字楼+门牌号" autocomplete="off" class="layui-input">
            </div>
			
            <div class="layui-col-md6">
			 <textarea name="remark" style="height:100px;" placeholder="备注信息：最大1000个字符！"  class="layui-input"></textarea>
            </div>



<div class="layui-col-md6">
<select name="paymethod" class=" form-controllayui-input">
 <option>请选择付款方式</option>
 <option value="1">来店自取</option>
 <option value="2">货到付款</option>
 <option value="3">扫码支付</option>
</select>
</div>






			
<?php if ($_smarty_tpl->tpl_vars['payment']->value['open'] && !$_smarty_tpl->tpl_vars['view']->value['face']) {?>

<div class="layui-col-md6"><strong>支付说明：</strong><Br><?php echo nl2br($_smarty_tpl->tpl_vars['payment']->value['remark']);?>
</div>
<div class="layui-col-md6">
<strong>支付方式：</strong>
<Br>
</div>
                         
  <div class="layui-row getpay">
<?php if ($_smarty_tpl->tpl_vars['payment']->value['alipay_status'] && !$_smarty_tpl->tpl_vars['view']->value['hidali']) {?><div class="layui-col-xs12"><img alt="alipay" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/images/alipay.png" /></div><?php }
if ($_smarty_tpl->tpl_vars['payment']->value['wxpay_status']) {?><div class="layui-col-xs12"><img alt="wxpay" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/images/wxpay.png" /></div><?php }?>
  </div>
<input name="method" type="hidden">
<?php echo '<script'; ?>
 language="javascript">
$(".getpay div img").first().attr("style","border:2px solid #FF7549;");
$("input[name='method']").val($(".getpay div img").first().attr('alt'));


  $(".getpay").children("div").children("img").click(function(){
    that=this;
    $(".getpay").children("div").children("img").each(function(){$(this).attr("style","");});
	$(that).attr("style","border:2px solid #FF7549;");
	$("input[name='method']").val($(that).attr('alt'));
  });

<?php echo '</script'; ?>
>
<?php }?>




            <div class="layui-col-md6">
			<button id="btnadmo" class="layui-btn layui-btn-normal">立即预定<?php if ($_smarty_tpl->tpl_vars['payment']->value['open'] && !$_smarty_tpl->tpl_vars['view']->value['face']) {
$_smarty_tpl->_assignInScope('money', $_smarty_tpl->tpl_vars['payment']->value['percent']*$_smarty_tpl->tpl_vars['view']->value['price1num']/100);
if ($_smarty_tpl->tpl_vars['money']->value > $_smarty_tpl->tpl_vars['payment']->value['maxpay'] && $_smarty_tpl->tpl_vars['payment']->value['maxpay'] > 0) {
$_smarty_tpl->_assignInScope('money', $_smarty_tpl->tpl_vars['payment']->value['maxpay']);
} else {
echo smarty_function_math(array('assign'=>$_smarty_tpl->tpl_vars['money']->value,'equation'=>ceil($_smarty_tpl->tpl_vars['money']->value),'format'=>"%.3f"),$_smarty_tpl);
}?> (需支付 &yen; <?php echo $_smarty_tpl->tpl_vars['money']->value;?>
元 )<?php }?></button>
            </div>
			
			
</div>
</div>
</form>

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
	$('#btnadmo').val('已预定成功，请等待客服联系');
	$('#btnadmo').attr('type','button');
	if(msg.link) location.href=msg.link;
	
	}  
}
<?php echo '</script'; ?>
>
<div class="dinggou1">
<div class="layui-card-header"></div>

</div>

    </div>
<?php }?>
	
	
	
</div>



    <div class="clearfix"></div>

   

</div>



<!-- 详情底部开始 -->

<div class="footer_details">
    <div class="footer_l">
        <a href="<?php if ($_GET['getajsx'] != 1) {
echo $_smarty_tpl->tpl_vars['rturl']->value;?>
index.php<?php } else { ?>javascript:history.go(-1);<?php }?>">
            <span><img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/img/bottom1.png" alt=""></span>
            <p>首页</p>
        </a>
		
		
<a href="javascript:;;" class="dianji"  onClick="setcardsc(this,<?php echo $_smarty_tpl->tpl_vars['view']->value['id'];?>
,'<?php echo $_smarty_tpl->tpl_vars['view']->value['mobile'];?>
','<?php echo $_smarty_tpl->tpl_vars['view']->value['company_icon'];?>
','<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/mob.php?id=<?php echo $_smarty_tpl->tpl_vars['view']->value['id'];?>
')"><span><img onload="ResultIscardsc(this,<?php echo $_smarty_tpl->tpl_vars['view']->value['id'];?>
)" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/img/bottom2.png"/></span><p>收藏</p></a>
					
        <a class="down" href="javascript:;;">
            <span><img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/img/fenxiang.png" alt=""></span>
            <p>分享</p>
            
        </a>
        
        
    </div>
    <div class="footer_r">
        <a href="javascript:;;" class="showkf">
            <img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/img/zi.png" alt="">
            <span style="color: #ffffff;">在线咨询</span>
        </a>
    </div>
</div>

<div class="con hides">
            <div class="texts">
                <p><img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/img/fen.png" alt=""></p>
                请点击分享按钮,分享给他人
            </div>
          </div>
<!-- 详情底部结束 -->

<?php if ($_GET['getajsx'] != 1) {
echo '<script'; ?>
>
layui.config({
    base: '<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/3party/modules/' //静态资源所在路径
  }).extend({
    index: 'lib/index' //主入口模块
  }).use(['element','form', 'table', 'layarea', 'flow','layarea'], function(){
    var $ = layui.jquery
});
<?php $_smarty_tpl->_assignInScope('qrcode', ($_smarty_tpl->tpl_vars['root']->value).("/upload/system/qrcode/maincode.png"));
$_smarty_tpl->_assignInScope('qrwc', ($_smarty_tpl->tpl_vars['root']->value).("/upload/system/qrcode/gzhcode.jpg"));?>
$("body").on("click",".showkf",function(e){
layer.open({
  type: 1,
  title: '手机靓号-你的专属客服',
  area: ['70%', '90%'],
  content: '<center><Br><img style="max-width:60%;" src="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['avatar'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['qrcode']->value : $tmp);?>
"><Br><Br>长按二维码咨询您的专属客服<Br><Br>联系/投诉电话<br><?php echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['mobile'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['notice_tel'] : $tmp);?>
<Br><Br><input type="button" onclick="getKF()" value="点击这里进行在线咨询" class="btn btn-danger" style=" font-size:18px !important;"><Br></center>'
});



});
<?php echo '</script'; ?>
>
<?php $_smarty_tpl->_subTemplateRender("file:m/4/common/comjs.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</body>
</html>
<?php }?>


<style>

.dinggou_haoma

{

    background: url(../../../images/bg.png);

    background-size: 100%;

    text-align: center;

}
.dinggou_haoma b{ color:#fff; font-size:2em !important;}

.dinggou_haoma .btn

{

    margin: 2.667vw auto auto;

}

.dinggou_haoma .label01,.dinggou_haoma .label02,.dinggou_haoma .label03

{

    color: #fff;

    font-size: 5vw !important;

}

.dinggou_haoma span

{

    display: block !important;

    text-align: center !important;

    color: #fff;

    font-family: PingFang-SC-Bold;

    padding-top: 6.867vw;

    padding-bottom: 3.867vw;

    margin-bottom: 1vh;

}

.dinggou_beizhu tr

{

    border-bottom: 1px solid #eee;

}

.dinggou_beizhu td

{

    padding: 2.333vw 0;

}

.mobile-wrapper .ad-wrapper[data-v-2ff48222] {

    margin-top: 3.2vw;

    padding-left: 2vw;

}

.ad-wrapper .ad-item[data-v-382bdec6] {

    margin-bottom: 1.2vw;

}

a {

    -webkit-tap-highlight-color: rgba(0,0,0,0);

    -webkit-touch-callout: none;

    text-decoration: none;

}

.ad-wrapper .ad-item .img-style[data-v-382bdec6] {

    height: 100%;

    width: 100%;

}

.ad-wrapper .ad-item[data-v-382bdec6]:last-child {

    margin-bottom: 0;

}

a {

    -webkit-tap-highlight-color: rgba(0,0,0,0);

    -webkit-touch-callout: none;

    text-decoration: none;

}

.ad-wrapper .ad-item .img-style[data-v-382bdec6] {

    height: 100%;

    width: 100%;

}

 .hint-content[data-v-39cce780] {

    color: #767676;

    font-size: 3.733vw;

    font-weight: 500;

    line-height: 5.867vw;

    padding: 1.333vw 0 2.667vw;



}

.proinfo_bottom

{

    background: #fff;

    border-radius: .667vw;

    box-shadow: 0 0 2.133vw 1.067vw hsla(330,2%,76%,.08);

    box-sizing: border-box;

    padding: 2.533vw 5.067vw 0 5.733vw;

}

.floorTop_info.select_hover

{

    color: #403f3f;

    font-size: 3.733vw;

    font-weight: 500;

    background-color: #fff;

}

.hint-content[data-v-39cce780]

{

    color: #767676;

    font-size: 3.733vw;

    font-weight: 500;

    line-height: 6.867vw;

    padding: 1.333vw 0 2.667vw;

}

.dinggou1 {

    padding: 5px 10px 10px 10px;

}

.homeProul_sc img

{

    width: 6vw;

    height: 6vw;

    margin-top: -1vw;

}

.homeProul_sc

{

    width: 21vw;

    height: 6vw;

    line-height: 6vw

}

</style><?php }
}
