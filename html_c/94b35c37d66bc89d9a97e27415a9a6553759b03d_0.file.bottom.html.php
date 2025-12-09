<?php
/* Smarty version 3.1.33, created on 2022-02-22 12:19:30
  from '/wwwroot/xuanhao.com/webse/common/bottom.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_62146452626002_71120847',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '94b35c37d66bc89d9a97e27415a9a6553759b03d' => 
    array (
      0 => '/wwwroot/xuanhao.com/webse/common/bottom.html',
      1 => 1645503570,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_62146452626002_71120847 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/wwwroot/xuanhao.com/include/colib/plugins/modifier.date_format.php','function'=>'smarty_modifier_date_format',),));
?>
<div class="clear"></div>



<section class="footer">



  <div class="w1200">



      



        <div class="center01">



           <ul>

               <li>

<?php $_smarty_tpl->assign("artvalue" , insert_getID (array('prodir' => $_smarty_tpl->tpl_vars['prodir']->value, 'pid' => 30),$_smarty_tpl), true);?>

                   <h3><?php echo $_smarty_tpl->tpl_vars['artvalue']->value['title'];?>
</h3>

<?php $_smarty_tpl->assign("artvalue" , insert_getlist (array('type' => "list", 'pid' => 30),$_smarty_tpl), true);?>

<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['artvalue']->value, 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>

                   <a href="<?php echo $_smarty_tpl->tpl_vars['newview']->value['route'];?>
"><?php echo $_smarty_tpl->tpl_vars['newview']->value['title'];?>
</a>

<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>

               </li>

               <li>

<?php $_smarty_tpl->assign("artvalue" , insert_getID (array('prodir' => $_smarty_tpl->tpl_vars['prodir']->value, 'pid' => 39),$_smarty_tpl), true);?>

                   <h3><?php echo $_smarty_tpl->tpl_vars['artvalue']->value['title'];?>
</h3>

<?php $_smarty_tpl->assign("artvalue" , insert_getlist (array('type' => "list", 'pid' => 39),$_smarty_tpl), true);?>

<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['artvalue']->value, 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>

                   <a href="<?php echo $_smarty_tpl->tpl_vars['newview']->value['route'];?>
"><?php echo $_smarty_tpl->tpl_vars['newview']->value['title'];?>
</a>

<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>

               </li>

               <li>

<?php $_smarty_tpl->assign("artvalue" , insert_getID (array('prodir' => $_smarty_tpl->tpl_vars['prodir']->value, 'pid' => 43),$_smarty_tpl), true);?>

                   <h3><?php echo $_smarty_tpl->tpl_vars['artvalue']->value['title'];?>
</h3>

<?php $_smarty_tpl->assign("artvalue" , insert_getlist (array('type' => "list", 'pid' => 43),$_smarty_tpl), true);?>

<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['artvalue']->value, 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>

                   <a href="<?php echo $_smarty_tpl->tpl_vars['newview']->value['route'];?>
"><?php echo $_smarty_tpl->tpl_vars['newview']->value['title'];?>
</a>

<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>

               </li>

			   

               <li>

                   <h3>特色服务</h3>

                   <a href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/porder.php?act=hs">手机号码收回</a>

                   <a href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/porder.php?act=dz">手机号码定制</a>

               </li>

               <li>

                   <h3>联系我们</h3>

                   <?php echo $_smarty_tpl->tpl_vars['weblang']->value['foot_gol_phone'];?>
<span><?php echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['mobile'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['notice_tel'] : $tmp);?>
</span>

                   <Br />电话服务时间 : <span style="color: #bbb;">(8:00-21:00)</span>

               </li>

           </ul>





        </div>





        <div class="center">



          <h5 style=" margin:0 0 10px 0; line-height:24px;color: #bbb;"><?php echo $_smarty_tpl->tpl_vars['weblang']->value['foot_wechat'];?>
<br></h5>



            <h3><img src="<?php $_smarty_tpl->_assignInScope('qrcode', ($_smarty_tpl->tpl_vars['root']->value).("/upload/system/qrcode/maincode.png"));
echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['avatar'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['qrcode']->value : $tmp);?>
" alt="" width="150" height="150"></h3>



        </div>



    </div>



</section>

<section class="footers">

    <p>

        Copyright 2010-<?php echo smarty_modifier_date_format(time(),"%Y");?>
 <?php echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['truename'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['name'] : $tmp);?>
 版权所有 <a href="https://beian.miit.gov.cn/ " target="_blank">京ICP备13003226号-3</a>

    </p>

</section>

<div class="clearfix"></div>





<!-- 悬浮链接开始 -->

<div class="suspension">

	<div class="suspension-box">

	

		<a href="javascript:;" class="a a-service-phone "><i class="i"></i></a>

		<a href="javascript:;" class="a a-qrcode"><i class="i"></i></a>

		<a href="javascript:;" class="a a-top"><i class="i"></i></a>

		

		<div class="d d-service-phone">

			<i class="arrow"></i>

			<div class="inner-box">

				<div class="d-service-item clearfix">

					<span class="circle"><i class="i-tel"></i></span>

					<div class="text">

						<p>服务热线</p>

						<p class="red number"><?php echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['mobile'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['notice_tel'] : $tmp);?>
</p>

					</div>

				</div>

				<div class="d-service-intro clearfix">

					<p><i></i>功能和特性</p>

					<p><i></i>价格和优惠</p>

					<p><i></i>获取内部资料</p>

				</div>

			</div>

		</div>

		<div class="d d-qrcode">

			<i class="arrow"></i>

			<div class="inner-box">

				<div class="qrcode-img"><img style="max-width:200px;"  src="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['avatar'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['qrcode']->value : $tmp);?>
"></div>

				<p>微信服务号</p>

			</div>

		</div>

	</div>

</div>



<!-- 悬浮链接结束 -->

<?php echo '<script'; ?>
 type="text/javascript">

$(document).ready(function(){

	/* ----- 侧边悬浮 ---- */

	$(document).on("mouseenter", ".suspension .a", function(){

		var _this = $(this);

		var s = $(".suspension");

		var isService = _this.hasClass("a-service");

		var isServicePhone = _this.hasClass("a-service-phone");

		var isQrcode = _this.hasClass("a-qrcode");

		if(isService){ s.find(".d-service").show().siblings(".d").hide();}

		if(isServicePhone){ s.find(".d-service-phone").show().siblings(".d").hide();}

		if(isQrcode){ s.find(".d-qrcode").show().siblings(".d").hide();}

	});

	$(document).on("mouseleave", ".suspension, .suspension .a-top", function(){

		$(".suspension").find(".d").hide();

	});

	$(document).on("mouseenter", ".suspension .a-top", function(){

		$(".suspension").find(".d").hide(); 

	});

	$(document).on("click", ".suspension .a-top", function(){

		$("html,body").animate({scrollTop: 0});

	});

	$(window).scroll(function(){

		var st = $(document).scrollTop();

		var $top = $(".suspension .a-top");

		if(st > 400){

			$top.css({display: 'block'});

		}else{

			if ($top.is(":visible")) {

				$top.hide();

			}

		}

	});

});	

<?php echo '</script'; ?>
>



<?php echo '<script'; ?>
 src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/statics/plus/layer/layer.js" type="text/javascript"><?php echo '</script'; ?>
>



<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webse/statics/js/jquery.cookie.js"><?php echo '</script'; ?>
>



<?php echo '<script'; ?>
 type="text/javascript">



    $(document).ready(function () {



    



        $("#changeCity-top").click(function () {



            layer.open({



                type: 2,



                title: '<?php echo $_smarty_tpl->tpl_vars['weblang']->value['top_citys'];?>
',



                shadeClose: true,



                shade: 0.5,



                area: ['640px', '550px'],



                maxmin: false,



                anim: 0,



                content: '<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/allcity.php'



            });



        });



        



    })



<?php echo '</script'; ?>
>



   <?php echo '<script'; ?>
 type="text/javascript">



       $(document).ready(function () {



           $(".topNum-right").each(function () {



               $(this).find("li:lt(16)").show();



           });



       });



       $(".change").click(function () {



           var i = parseInt($(this).attr("data-index"));



           var len = parseInt($(this).attr("data-len"));



           var n = i + 1;



           if (n > len) n = 1;



           $(this).attr("data-index",n);



           



           var obj=$(this).parent().parent().parent().find(".topNum-right");



           if (n == 1) {



                $(obj).find("li").hide();



                $(obj).find("li:lt(16)").show();



           }



           else if (n == 2) {



               $(obj).find("li").hide();



               $(obj).find("li:lt(32):gt(15)").show();



           }



           else if (n == 3){



               $(obj).find("li").hide();



               $(obj).find("li:gt(31)").show();



           }



           



       })



   <?php echo '</script'; ?>
><?php }
}
