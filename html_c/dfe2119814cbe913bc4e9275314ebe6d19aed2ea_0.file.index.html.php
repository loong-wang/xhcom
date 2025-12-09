<?php
/* Smarty version 3.1.33, created on 2020-07-10 11:54:13
  from '/wwwroot/xuanhao.com/skins/default/m/4/index.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5f07e665f04bb0_60945080',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'dfe2119814cbe913bc4e9275314ebe6d19aed2ea' => 
    array (
      0 => '/wwwroot/xuanhao.com/skins/default/m/4/index.html',
      1 => 1594353253,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:m/4/common/script.html' => 1,
    'file:m/4/common/gongneng.html' => 1,
    'file:m/4/common/bottom.html' => 1,
  ),
),false)) {
function content_5f07e665f04bb0_60945080 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/wwwroot/xuanhao.com/include/colib/plugins/modifier.replace.php','function'=>'smarty_modifier_replace',),));
?>
<!DOCTYPE html>
<html class="">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=Edge，chrome=1">
<meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1,user-scalable=no">
    <title><?php echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['truename'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['name'] : $tmp);?>
</title>
    <meta name="keywords" content="<?php echo $_smarty_tpl->tpl_vars['setup']->value['key'];?>
" />
    <meta name="description" content="<?php echo $_smarty_tpl->tpl_vars['setup']->value['other'];?>
"/>
	<style type="text/css">
		* {
			margin: 0;
			padding: 0;
			-webkit-appearance: none;
			-webkit-tap-highlight-color: rgba(0, 0, 0, 0);
			-webkit-touch-callout: none;
			box-sizing: border-box;
		}
		/* html,
		body {
			margin: 0 auto;
			width: 100%;
			min-height: 100%;
			overflow-x: hidden;
			-webkit-user-select: none;
		} */
		input {
			width: 90%;
			height: 40px;
			font-size: 18px;
			border: 1px solid #eee;
			border-radius: 5px;
			margin: 20px 5% 0 5%;
			padding: 5px;
			font-size: 14px;
			color: #555;
		}
		h1 {
			background-color: #b72f20;
			color: #fff;
			font-size: 25px;
			text-align: center;
			padding: 10px;
		}
		</style>
<?php $_smarty_tpl->_subTemplateRender("file:m/4/common/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<!--[if IE]>
			<style type="text/css">			
				li.purchase a {
					padding-top: 5px;
					background-position: 0px -4px;
				}
				li.remove_frame a {
					padding-top: 5px;
					background-position: 0px -3px;
				}						
			</style>
		<![endif]-->
</head>
<body id="g_body"  class="" style="position: relative;">
<div id="iframeContent" style="width:100%; background:#fff; top: 0;
    bottom:0;
    position:fixed;
    overflow-y:scroll;
    overflow-x:hidden;z-index:999999;" class="hide"></div>
<?php $_smarty_tpl->assign("artvaluetop" , insert_getID (array('prodir' => $_smarty_tpl->tpl_vars['prodir']->value, 'pid' => 582),$_smarty_tpl), true);?>
<div class="Header" id="header">
<?php if ($_GET['hide']) {?><div class="nav-btn" style="width:10%; float:left;"><div class="ub-img1 ico_left"></div></div><?php }
if ($_smarty_tpl->tpl_vars['modsettitle']->value) {
echo $_smarty_tpl->tpl_vars['modsettitle']->value;
} else {
echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['truename'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['name'] : $tmp);
}?>
</div>
<div id="banner" style="padding-top: 56px;">
	<a class="arrow-left" href="#"></a>
	<a class="arrow-right" href="#"></a>
	<div class="swiper-container">
		<div class="swiper-wrapper" >
		</div>
		<div class="swiper-pagination pagination bannerpagination"></div>
	</div>
</div>
<?php if (!$_GET['hide']) {?>
<div data-v-2a84ec57="" class="slider-wrapper">
	<div data-v-d41fdb46="" data-v-2a84ec57="" class="slider slider-nav">
		<div data-v-d41fdb46="" class="slider-group" style=" transition-timing-function: cubic-bezier(0.165, 0.84, 0.44, 1); transition-duration: 0ms; transform: translate(0px, 0px) scale(1) translateZ(0px);">
			<div data-v-2a84ec57="" data-v-d41fdb46="" class=" slider-item" style="pointer-events: auto;">
				<ul data-v-2a84ec57="" data-v-d41fdb46="" class="nav">
					<li data-v-2a84ec57="" data-v-d41fdb46="" class="nav-li">
						<a data-v-2a84ec57="" href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/index.php?hide=1" class="nav-a" data-v-d41fdb46="">
							<div data-v-2a84ec57="" class="img-wrapper">
						<img data-v-2a84ec57="" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/upload/system/icon/inco1.png" alt="" class="nav-img">						</div> <span data-v-2a84ec57="" class="nav-text">选号中心</span></a> <!---->
					</li>
<li data-v-2a84ec57="" data-v-d41fdb46="" class="nav-li">
				<a data-v-2a84ec57="" href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/index.php?hide=1&morefilter=free|" class="nav-a" data-v-d41fdb46="">
					<div data-v-2a84ec57="" class="img-wrapper">
						<img data-v-2a84ec57="" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/upload/system/cz.png" alt="" class="nav-img">							</div> 
					<span data-v-2a84ec57="" class="nav-text">免费号码</span></a> <!---->
				</li>
<li data-v-2a84ec57="" data-v-d41fdb46="" class="nav-li">
	<a data-v-2a84ec57="" href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/index.php?hide=1&morefilter=isrecom|" class="nav-a" data-v-d41fdb46="">
		<div data-v-2a84ec57="" class="img-wrapper">
			<img data-v-2a84ec57="" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/upload/system/tjh.png" alt="" class="nav-img">							</div> 
		<span data-v-2a84ec57="" class="nav-text">特价号</span></a> <!---->
	</li>
<li data-v-2a84ec57="" data-v-d41fdb46="" class="nav-li">
	<a data-v-2a84ec57="" href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/index.php?hide=1&modset=sr" class="nav-a" data-v-d41fdb46="">
		<div data-v-2a84ec57="" class="img-wrapper">
			<img data-v-2a84ec57="" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/upload/system/srh.png" alt="" class="nav-img">							</div> 
		<span data-v-2a84ec57="" class="nav-text">生日号</span></a> <!---->
	</li>
<?php $_smarty_tpl->assign("artvalue" , insert_getID (array('prodir' => $_smarty_tpl->tpl_vars['prodir']->value, 'pid' => 47),$_smarty_tpl), true);?>
	<li data-v-2a84ec57="" data-v-d41fdb46="" class="nav-li">
		<a data-v-2a84ec57="" href="<?php echo $_smarty_tpl->tpl_vars['artvalue']->value['route'];?>
" class="nav-a" data-v-d41fdb46="">
			<div data-v-2a84ec57="" class="img-wrapper">
				<img data-v-2a84ec57="" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/upload/system/qlh.png" alt="" class="nav-img">							</div> 
			<span data-v-2a84ec57="" class="nav-text"><?php echo $_smarty_tpl->tpl_vars['artvalue']->value['title'];?>
</span></a> <!---->
		</li>
		<li data-v-2a84ec57="" data-v-d41fdb46="" class="nav-li">
			<a data-v-2a84ec57="" href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/index.php?hide=1&morefilter=fengshui|" class="nav-a" data-v-d41fdb46="">
				<div data-v-2a84ec57="" class="img-wrapper">
					<img data-v-2a84ec57="" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/upload/system/fsh.png" alt="" class="nav-img">							</div> 
				<span data-v-2a84ec57="" class="nav-text">风水号</span></a> <!---->
			</li>
			<li data-v-2a84ec57="" data-v-d41fdb46="" class="nav-li">
<?php $_smarty_tpl->assign("artvalue" , insert_getID (array('prodir' => $_smarty_tpl->tpl_vars['prodir']->value, 'pid' => 23),$_smarty_tpl), true);?>
<a data-v-2a84ec57="" href="<?php echo $_smarty_tpl->tpl_vars['artvalue']->value['route'];?>
" class="nav-a" data-v-d41fdb46="">
					<div data-v-2a84ec57="" class="img-wrapper">
						<img data-v-2a84ec57="" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/upload/system/zf.png" alt="" class="nav-img">							</div> 
					<span data-v-2a84ec57="" class="nav-text"><?php echo $_smarty_tpl->tpl_vars['artvalue']->value['title'];?>
</span></a> <!---->
				</li>
			<li data-v-2a84ec57="" data-v-d41fdb46="" class="nav-li">
				<a data-v-2a84ec57="" href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/porder.php?act=ts" class="nav-a" data-v-d41fdb46="">
					<div data-v-2a84ec57="" class="img-wrapper">
						<img data-v-2a84ec57="" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/upload/system/ts.png" alt="" class="nav-img">							</div> 
					<span data-v-2a84ec57="" class="nav-text">投诉建议</span></a> <!---->
				</li>
			<li data-v-2a84ec57="" data-v-d41fdb46="" class="nav-li">
				<a data-v-2a84ec57="" href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/porder.php?act=dz" class="nav-a" data-v-d41fdb46="">
					<div data-v-2a84ec57="" class="img-wrapper">
						<img data-v-2a84ec57="" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/upload/system/dz.png" alt="" class="nav-img">							</div> 
					<span data-v-2a84ec57="" class="nav-text">号码定制</span></a> <!---->
				</li>
			<li data-v-2a84ec57="" data-v-d41fdb46="" class="nav-li">
				<a data-v-2a84ec57="" href="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/porder.php?act=hs" class="nav-a" data-v-d41fdb46="">
					<div data-v-2a84ec57="" class="img-wrapper">
						<img data-v-2a84ec57="" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/upload/system/hs.png" alt="" class="nav-img">							</div> 
					<span data-v-2a84ec57="" class="nav-text">靓号回收</span></a> <!---->
				</li>
														</ul></div>
														</div>
														</div>
</div>
<?php }?>
<div class="container">
	<!-- 选项卡菜单-->
<ul id="myTab" class="nav nav-tabs" role="tablist">
		<li class="active"><a href="#bulletin" role="tab" data-toggle="tab" onClick="javascript:$('#callidnex').attr('reltab','1');">精准搜号</a></li>
		<li><a href="#rule" role="tab" data-toggle="tab" onClick="javascript:$('#callidnex').attr('reltab','2');">任意搜号</a></li>
		<li><a href="#forum" role="tab" data-toggle="tab" onClick="javascript:$('#callidnex').attr('reltab','3');">末位搜号</a></li>
  </ul>
	<!-- 选项卡面板 -->
	<div id="myTabContent" class="tab-content">
		<div class="tab-pane active" id="bulletin">
				<div class="content">
					<p>*请在指定位置上填写数字，无要求的位置可留空</p>
					 <div class="mobile-input">
						 <div class="accurate" id="accurate">
						 <input type="tel" disabled="disabled" maxlength="1" value="1" autocomplete="off" name="d1"> 
						 <input type="tel" maxlength="1" autocomplete="false" autocorrect="off" autocapitalize="off" spellcheck="false" name="d2">
						 <input type="tel" maxlength="1" autocomplete="false" autocorrect="off" autocapitalize="off" spellcheck="false" name="d3">
						 <input type="tel" maxlength="1" autocomplete="false" autocorrect="off" autocapitalize="off" spellcheck="false" name="d4">
						 <input type="tel" maxlength="1" autocomplete="false" autocorrect="off" autocapitalize="off" spellcheck="false" name="d5">
						 <input type="tel" maxlength="1" autocomplete="false" autocorrect="off" autocapitalize="off" spellcheck="false" name="d6">
						 <input type="tel" maxlength="1" autocomplete="false" autocorrect="off" autocapitalize="off" spellcheck="false" name="d7">
						 <input type="tel" maxlength="1" autocomplete="false" autocorrect="off" autocapitalize="off" spellcheck="false" name="d8">
						 <input type="tel" maxlength="1" autocomplete="false" autocorrect="off" autocapitalize="off" spellcheck="false" name="d9">
						 <input type="tel" maxlength="1" autocomplete="false" autocorrect="off" autocapitalize="off" spellcheck="false" name="d10">
						 <input type="tel" maxlength="1" autocomplete="false" autocorrect="off" autocapitalize="off" spellcheck="false" name="d11">
						 </div></div> <!---->
		  </div>
		</div>
		<div class="tab-pane " id="rule">
				<div class="content">
					<p>*11位手机号码任意位置匹配数字搜索</p> 
					<div class="mobile-input">
						<div class="blurry">
							<label style="width: 100%;">
								<div class="input-group">
									<span class="input-group-addon" id="basic-addon1"><img style="width: 20px;" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/images/timg.png" alt=""></span>
									<input name="keyword_1" type="tel" class="form-control from-num"  aria-describedby="basic-addon1" placeholder="请输入喜欢的数字" maxlength="11">
						  </div>
								  <!----></label>
					  </div></div> <!---->
		  </div>
		</div>
		<div class="tab-pane " id="forum">
				<div class="content">
						<p>*11位手机号码任意位置匹配数字搜索</p> 
						<div class="mobile-input">
							<div class="blurry">
								<label style="width: 100%;">
									<div class="input-group">
										<span class="input-group-addon" id="basic-addon1"><img style="width: 20px;" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/images/timg.png" alt=""></span>
										<input name="keyword_2" type="tel" class="form-control form-nums"  aria-describedby="basic-addon1" placeholder="请输入喜欢的数字" maxlength="11">
							  </div>
									  <!----></label>
						  </div></div> <!---->
		  </div>
		</div>
<?php if ($_GET['hide']) {
$_smarty_tpl->_subTemplateRender("file:m/4/common/gongneng.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
}?>
		<div id="serbar">
<input type="button" value="搜索" class="submit btn ajaxbtn" id="callidnex" reltab="1">
<input type="button" value="重置" class="reset btn" onClick="totalreset();">
<input type="button" value="更多条件" class="btn morebtn" onClick="location.href='index.php?hide=1'">
</div>
	</div>
</div>										
<?php echo '<script'; ?>
 src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/js/jquery.carouFredSel-5.2.3.js" type="text/javascript"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 type="text/javascript">
    $(function () {
        $('#inner').carouFredSel({
            direction: 'up',
            circular: true,
            infinite: true,
            items: 1,
            align: false,
            height: 50,
            auto: true,
            prev: '.prevs',
            next: '.nexts',
            number: 1000,
            scroll: { 'pauseOnHover': true, 'duration': 1000 }
        });
    });  
<?php echo '</script'; ?>
>
<?php if (!$_GET['hide']) {?>
<div class="proClass" id="proClass1">
    <div class="proClassTab" id="proClassTabList0" style="display:block;">
        <ul id="navs-header">
		 <li class="li1" id="li1" style="border-left:#ccc solid 0px;"><span id="title_company">运营商</span><img style="width: 2.5vw" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/img/down.png" /></li>
		 <li class="li2" id="li2" style="border-left:#ccc solid 0px;"><span id="title_province">归属地</span><img style="width: 2.5vw" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/img/down.png" /></li>
		 <li class="li3" id="li3" style="border-left:#ccc solid 0px;"><span id="title_patten">规律</span><img style="width: 2.5vw" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/img/down.png" /></li>
		 <li class="li4" id="li4" style="border-left:#ccc solid 0px;"><span id="moretag">更多</span><img style="width: 2.5vw" src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/img/down.png" /></li>
		 <li class="li5" id="li5" style="border-left:#ccc solid 0px;"><span id="ordertag">排序</span><img style="width: 2.5vw"  src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/img/sort.png" /></li>
<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['extend_list_none']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = min(($__section_loop_0_loop - 0), 2);
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
		<li>
<?php if ($_smarty_tpl->tpl_vars['extend_list_none']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['thisvalue']) {?>
<font color='#ff2a06'><?php echo $_smarty_tpl->tpl_vars['extend_list_none']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['thisvalue'];?>
</font>
<?php } else {
echo $_smarty_tpl->tpl_vars['extend_list_none']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['value'];?>

<?php }?>
<img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/img/jiantou2.png" /></li>
<?php
}
}
?>
		<div class="clearfix"></div></ul>
        <div class="clearfix"></div>
    </div>
    <div class="proClassTabListConment" style="display:none; height: 100% !important;">
<div class="proClassTabListCount" id="proClassTabList1">
<div class="proClassTabConment" id="proClassTabConment0"  style="display:none;">
<a href="javascript:;;" rel="company" relvalue="" class="seachTj ajaxbtn" tofix="title_company" totitle="运营商"><?php echo $_smarty_tpl->tpl_vars['lang']->value['all'];?>
</a>
<a href="javascript:;;" rel="company" relvalue="移动" class="seachTj ajaxbtn" tofix="title_company">移动</a>
<a href="javascript:;;" rel="company" relvalue="联通" class="seachTj ajaxbtn" tofix="title_company">联通</a>
<a href="javascript:;;" rel="company" relvalue="电信" class="seachTj ajaxbtn" tofix="title_company">电信</a>
<a href="javascript:;;" rel="company" relvalue="虚商" class="seachTj ajaxbtn" tofix="title_company">虚商</a></div>
<div class="proClassTabConment" id="proClassTabConment1"  style="display:none;">
<div class="row">
 <div class="col-xs-10 lrconment" id="province">
<a href="javascript:;;" rel="province" relvalue="" class="seachTj off">全国</a> </div>
 <div class="col-xs-10 lrconment" id="City"></div>
</div>
</div>
<div class="proClassTabConment" id="proClassTabConment2"  style="display:none;">
<div class="lrconment">
<a href="javascript:;;" rel="partten" relvalue="" class="seachTj ajaxbtn" tofix="title_patten" totitle="规律"><?php echo $_smarty_tpl->tpl_vars['lang']->value['all'];?>
</a>
<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['partten_list']->value, 'newview', false, NULL, 'foo', array (
  'index' => true,
  'iteration' => true,
  'last' => true,
  'total' => true,
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['index']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['last'] = $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration'] === $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['total'];
?>
<a href="javascript:;;" rel="partten" relvalue="<?php echo $_smarty_tpl->tpl_vars['newview']->value['key'];?>
" class="seachTj ajaxbtn" tofix="title_patten"><?php echo $_smarty_tpl->tpl_vars['newview']->value['value'];?>
</a>
<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
</div>
</div>
<div class="proClassTabConment" id="proClassTabConment3"  style="display:none; height: 305px !important">
	<div class="container mores" style="height: 290px;">
			<h4>价格</h4>
			<div class="more" style="border-bottom: 1px solid #eee;">
					<div class="more-content1">
						<div class="item-list"><p><a class="ajaxbtn" rel="price" relvalue="1" relstop=1>0-100</a></p></div>
						<div class="item-list"><p><a class="ajaxbtn" rel="price" relvalue="2" relstop=1>101-300</a></p></div>
						<div class="item-list"><p><a class="ajaxbtn" rel="price" relvalue="3" relstop=1>301-600</a></p></div>
						
					</div>
					<div class="more-content1">
						<div class="item-list"><p><a class="ajaxbtn" rel="price" relvalue="4" relstop=1>601-1000</a></p></div>
						<div class="item-list"><p><a class="ajaxbtn" rel="price" relvalue="5" relstop=1>1001-3000</a></p></div>
						<div class="item-list"><p><a class="ajaxbtn" rel="price" relvalue="6" relstop=1>3001-6000</a></p></div>

					</div>
						<div class="more-content1">
						<div class="item-list"><p><a class="ajaxbtn" rel="price" relvalue="7" relstop=1>6000-1万</a></p></div>
						<div class="item-list"><p><a class="ajaxbtn" rel="price" relvalue="8" relstop=1>1万至3万</a></p></div>
						<div class="item-list"><p><a class="ajaxbtn" rel="price" relvalue="8" relstop=1>3万以上</a></p></div>
					</div>
					
					
					
					<div class="more-content1">
                        <div class="item-list" style="flex: 14;"><input pattern="[0-9]*" name="price1_min" style="height: 7.733vw;line-height: 7.733vw;" type="text" class="form-control" placeholder="最低价" ></div>
						<div class="" style="flex: 1; text-align:center;"><p> - </p></div>
						<div class="item-list" style="flex: 14;"><input pattern="[0-9]*" name="price1_max" style="height: 7.733vw;line-height: 7.733vw;" type="text" class="form-control" placeholder="最高价" ></div>
						<div class="" style="flex: 1; text-align:center;"><p></p></div>
					</div>
					
					
				
			</div>
			<h4>多数字号</h4>
			<div class="more" style="border-bottom: 1px solid #eee;">
			<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['muatt']->value, 'newview', false, NULL, 'foo', array (
  'index' => true,
  'iteration' => true,
  'last' => true,
  'total' => true,
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['index']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['last'] = $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration'] === $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['total'];
?>
					 <?php if (!((isset($_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['index'] : null) % 4)) {?><div class="more-content1"><?php }?>
						<div class="item-list"><p><a class="ajaxbtn" rel="mulnum" relvalue="<?php echo $_smarty_tpl->tpl_vars['newview']->value['muid'];?>
" relstop=1><?php echo $_smarty_tpl->tpl_vars['newview']->value['muvalue'];?>
</a></p></div>
					<?php if (!((isset($_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration'] : null) % 4) || (isset($_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['last']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['last'] : null)) {?></div><?php }?>
					<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
			</div>
			
			
			<h4>生日号码</h4>
			<div class="more" style="border-bottom: 1px solid #eee;">
			<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['sratt']->value, 'newview', false, NULL, 'foo', array (
  'index' => true,
  'iteration' => true,
  'last' => true,
  'total' => true,
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['index']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['last'] = $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration'] === $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['total'];
?>
					 <?php if (!((isset($_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['index'] : null) % 4)) {?><div class="more-content1"><?php }?>
						<div class="item-list"><p><a class="ajaxbtn" rel="sr" relvalue="<?php echo $_smarty_tpl->tpl_vars['newview']->value['srid'];?>
" relstop=1><?php echo $_smarty_tpl->tpl_vars['newview']->value['srvalue'];?>
</a></p></div>
					<?php if (!((isset($_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration'] : null) % 4) || (isset($_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['last']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['last'] : null)) {?></div><?php }?>
					<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
			</div>
			<h4>情侣号码</h4>
			<div class="more" style="border-bottom: 1px solid #eee;">
			<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['qlatt']->value, 'newview', false, NULL, 'foo', array (
  'index' => true,
  'iteration' => true,
  'last' => true,
  'total' => true,
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['index']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['last'] = $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration'] === $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['total'];
?>
					 <?php if (!((isset($_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['index'] : null) % 4)) {?><div class="more-content1"><?php }?>
						<div class="item-list"><p><a class="ajaxbtn" rel="ql" relvalue="<?php echo $_smarty_tpl->tpl_vars['newview']->value['qlid'];?>
" relstop=1><?php echo $_smarty_tpl->tpl_vars['newview']->value['qlvalue'];?>
</a></p></div>
					<?php if (!((isset($_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration'] : null) % 4) || (isset($_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['last']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['last'] : null)) {?></div><?php }?>
					<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
			</div>
				<h4>偏好</h4>
				<div class="more" style="border-bottom: 1px solid #eee;">
						<div class="more-content2">
							<div class="item-list"><p><a class="ajaxbtn" rel="nolike[3]" relvalue="1" relstop=1>不含3</a></p></div>
							<div class="item-list"><p><a class="ajaxbtn" rel="nolike[4]" relvalue="1" relstop=1>不含4</a></p></div>
							<div class="item-list" style="flex: 2"><p><input pattern="[0-9]*" name="unlikenum" size="1" maxlength="1" style="height: 7.733vw;line-height: 7.733vw;" type="text" class="form-control" placeholder="输入不想要的数字" ></p></div>
						</div>
						<div class="more-content2">
							<div class="item-list"><p><a class="ajaxbtn" rel="nolike[7]" relvalue="1" relstop=1>不含7</a></p></div>
							<div class="item-list"><p><a class="ajaxbtn" rel="nolike[best]" relvalue="1" relstop=1>风水号</a></p></div>
							<div class="item-list" style="flex: 2"></div>
						</div>
					</div>
<h4>更多</h4>
<div class="more" style="border-bottom: 1px solid #eee;">
						<div class="more-content2">
							<div class="item-list"><p><a class="ajaxbtn" rel="morefilter[]" relvalue="isrecome" relstop=1>特价号</a></p></div>
							<div class="item-list"><p><a class="ajaxbtn" rel="morefilter[]" relvalue="free" relstop=1>免费号</a></p></div>
							<div class="item-list"><p><a class="ajaxbtn" rel="morefilter[]" relvalue="contract" relstop=1>有合约</a></p></div>
						</div>	
</div>


				<div class="btns" style="text-align: center; margin: 0 auto; margin-bottom: 20px;">
					<a class="btn confirm ajaxbtn ignore" id="menu-con" rel="1" relvalue="1" relstop="0" />确定</a>
					<a id="resetmore" class="btn reset ignore" />重置</a>	<br/><br/><br/><br/>			</div>	
	</div>
</div>
<div class="proClassTabConment" id="proClassTabConment4"  style="display:none; height: auto !important;">
<a class="seachTj ajaxbtn" rel="orderby" relvalue="">默认排序</a>
<a class="seachTj ajaxbtn" rel="orderby" relvalue="2">价格从低到高</a>
<a class="seachTj ajaxbtn" rel="orderby" relvalue="1">价格从高到低</a>
<a class="seachTj ajaxbtn" rel="orderby" relvalue="3">按号码升序</a>
<a class="seachTj ajaxbtn" rel="orderby" relvalue="4">按号码降序</a>
<a class="seachTj ajaxbtn" rel="orderby" relvalue="5">按更新时间</a>
</div>




        </div>
    </div>
    <div class="proClassTabListConment1" style="display:none;">
        <div id="layout_pop">
        <div class="proClassTabListCount1">
            <div class="slide-head"><div class="lt"><img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/img/yyhy-01.png" /></div><div class="ctr"><?php echo $_smarty_tpl->tpl_vars['lang']->value['select'];?>
</div><div class="rt"><?php echo $_smarty_tpl->tpl_vars['lang']->value['yes'];?>
</div></div>
            <div class="item-cont">
			    <ul class="item-li" id="attr-item-li" style="top: 0px;">
<li id="item_lanmu" data-key="lanmu0" data-val=""><span><?php echo $_smarty_tpl->tpl_vars['lang']->value['servicer'];?>
</span>
<label><img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/img/yyhy-02.png" /></label><small>
<?php if ($_smarty_tpl->tpl_vars['plist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'] == $_smarty_tpl->tpl_vars['thisid']->value || $_smarty_tpl->tpl_vars['plist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'] == $_smarty_tpl->tpl_vars['minfo']->value['did']) {
$_smarty_tpl->_assignInScope('selectname', (("<font color='#ff2a06'>").($_smarty_tpl->tpl_vars['plist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'])).("</font>"));
}
echo (($tmp = @$_smarty_tpl->tpl_vars['selectname']->value)===null||$tmp==='' ? $_smarty_tpl->tpl_vars['lang']->value['noneset'] : $tmp);?>
</small></li>
<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['extend_list_array']->value, 'newview', false, NULL, 'foo', array (
  'index' => true,
  'iteration' => true,
  'last' => true,
  'total' => true,
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['index']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['last'] = $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration'] === $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['total'];
if ($_smarty_tpl->tpl_vars['newview']->value['automa'] == 1) {?>
					<li id="item_lanmu" data-key="lanmu<?php echo $_smarty_tpl->tpl_vars['newview']->value['id'];?>
" data-val=""><span><?php echo $_smarty_tpl->tpl_vars['newview']->value['value'];?>
</span>
<?php $_smarty_tpl->_assignInScope('source', ((("exid[").($_smarty_tpl->tpl_vars['newview']->value['id'])).("]=")).($_smarty_tpl->tpl_vars['newview']->value['thisvalue']));
$_smarty_tpl->_assignInScope('target', (("exid[").($_smarty_tpl->tpl_vars['newview']->value['id'])).("]="));?>
<label ><img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/img/yyhy-02.png" /></label><small><?php echo (($tmp = @$_smarty_tpl->tpl_vars['newview']->value['thisvalue'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['lang']->value['noneset'] : $tmp);?>
</small></li>
<?php }
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>  
				</ul>
			    <div class="btnBox">
				    <div class="clear-val"><?php echo $_smarty_tpl->tpl_vars['lang']->value['clearsec'];?>
</div>
				    <div class="rt"><a href="<?php echo $_smarty_tpl->tpl_vars['artvaluetop']->value['route'];?>
"><?php echo $_smarty_tpl->tpl_vars['lang']->value['yes'];?>
</a></div>
			    </div>
		    </div>
        </div>
        <div class="proClassTabListCount2" style="display: none;">
		    <div class="slide-head">
			    <div class="lt2"><img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/img/yyhy-01.png" /></div>
			    <div class="ctr2"><?php echo $_smarty_tpl->tpl_vars['lang']->value['selecter'];?>
</div>
			    <div class="rt2"></div>
		    </div>
		    <div class="item-cont">
			    <ul class="item-li item-li2" id="attr_lanmu0" style="display: none;">
			        <li data-key="-1"><span><a href="<?php echo $_smarty_tpl->tpl_vars['top']->value['route'];?>
?<?php echo $_smarty_tpl->tpl_vars['iturl']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['lang']->value['all'];?>
</a></span></li>
<?php
$__section_loop_1_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['plist']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_1_total = $__section_loop_1_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_1_total !== 0) {
for ($__section_loop_1_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_1_iteration <= $__section_loop_1_total; $__section_loop_1_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?><li data-key="2" class=""><span><a href="<?php echo $_smarty_tpl->tpl_vars['plist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['route'];?>
?<?php echo $_smarty_tpl->tpl_vars['iturl']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['plist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'];?>
</a></span></li><?php
}
}
?>
			    </ul>
<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['extend_list_array']->value, 'newview', false, NULL, 'foo', array (
  'index' => true,
  'iteration' => true,
  'last' => true,
  'total' => true,
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['index']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['last'] = $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration'] === $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['total'];
if ($_smarty_tpl->tpl_vars['newview']->value['automa'] == 1) {?>
			   <ul class="item-li item-li2" id="attr_lanmu<?php echo $_smarty_tpl->tpl_vars['newview']->value['id'];?>
" style="display: none;">
<?php $_smarty_tpl->_assignInScope('source', ((("exid[").($_smarty_tpl->tpl_vars['newview']->value['id'])).("]=")).($_smarty_tpl->tpl_vars['newview']->value['thisvalue']));
$_smarty_tpl->_assignInScope('target', (("exid[").($_smarty_tpl->tpl_vars['newview']->value['id'])).("]="));?>
			        <li data-key="-1"><span><a href="?<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['iturl']->value,$_smarty_tpl->tpl_vars['source']->value,$_smarty_tpl->tpl_vars['target']->value);?>
"><?php echo $_smarty_tpl->tpl_vars['lang']->value['all'];?>
</a></span></li>
<?php $_smarty_tpl->assign("artvalued" , insert_getlist (array('type' => "extend", 'pid' => $_smarty_tpl->tpl_vars['newview']->value['id']),$_smarty_tpl), true);
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['artvalued']->value, 'newviewd', false, NULL, 'foo', array (
  'index' => true,
  'iteration' => true,
  'last' => true,
  'total' => true,
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newviewd']->value) {
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['index']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['last'] = $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['iteration'] === $_smarty_tpl->tpl_vars['__smarty_foreach_foo']->value['total'];
$_smarty_tpl->_assignInScope('source', ((("exid[").($_smarty_tpl->tpl_vars['newview']->value['id'])).("]=")).($_smarty_tpl->tpl_vars['newview']->value['thisvalue']));
$_smarty_tpl->_assignInScope('target', ((("exid[").($_smarty_tpl->tpl_vars['newview']->value['id'])).("]=")).($_smarty_tpl->tpl_vars['newviewd']->value['value']));?>
<li data-key="<?php echo $_smarty_tpl->tpl_vars['newviewd']->value['value'];?>
" class=""><span><a href="?<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['iturl']->value,$_smarty_tpl->tpl_vars['source']->value,$_smarty_tpl->tpl_vars['target']->value);?>
"><?php echo $_smarty_tpl->tpl_vars['newviewd']->value['value'];?>
</a></span></li>
<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
</ul>
<?php }
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>  
		    </div>
	    </div>
        </div>
    </div>
</div>
<?php }?>
<style>
	.numbers{
		width: 100%;
		padding-left: 3vw;
		padding-right: 3vw;
		padding-top: 2vw;
		padding-bottom: 2vw;
		overflow: hidden;
		border-bottom: 1px solid #cccccc;
	}
	.num-left{
		float: left;
	}
	.num-right{
		float: right;
	}
		.num-left span {
		font-size:5.533vw   !important;
		color: #064FA2;
		font-weight: 600 !important;
		display: inline-block;
    	margin-bottom: 1vw;
	}
	.num-left span.layui-text-red{ color:#FF5722 !important;}
    .num-left span.layui-text-blue{ color:#1E9FFF !important;}
	.num-left .citys{
		font-size: 3vw !important;
		color: #666;
	}
	.num-right p .momey{
		color: #1E9FFF;
		font-size: 4.533vw  !important;
		font-weight: 600 !important;
		display: inline-block;
    	margin-bottom: 1vw;
	}
	.num-right .huafei{
		color: #666666;
		font-size: 3vw !important;
	}
	.num-right{text-align: right;}
</style>
<div id="addtable"></div>
<div id="LAY-page"></div>
<?php $_smarty_tpl->_subTemplateRender("file:m/4/common/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</body>
</html>
<style>
/* .h-html,.b-body
{
	overflow: hidden !important;	
} */
	body
	{
		min-height: 1000px;
	}
	.proClass {
    position: relative;
}
.proClassTabConment
{
	margin-top: 0;
}
.Center
{
	padding-bottom: 0em;
}
 .slider-wrapper[data-v-2a84ec57] {
    -webkit-box-shadow: 0 0 2.133vw 1.067vw hsla(330,2%,76%,.08);
    -webkit-box-sizing: border-box;
    background: #fff;
    border-radius: .667vw;
    box-shadow: 0 0 2.133vw 1.067vw hsla(330,2%,76%,.08);
    box-sizing: border-box;
    margin-bottom: 3.2vw;
    margin-left: 1.867vw;
    padding-top: 2.8vw;
    width: 96.133vw;
}
 .slider-wrapper .slider-nav[data-v-2a84ec57] {
    max-height: 46.8vw;
}
.slider .slider-group[data-v-d41fdb46], .slider[data-v-d41fdb46] {
    overflow: hidden;
    position: relative;
}
.slider-wrapper .slider-nav .nav[data-v-2a84ec57] {
    margin: 0;
    padding: 0;
}
 .slider-wrapper .slider-nav .nav-li[data-v-2a84ec57] {
    float: left;
    height: 21.467vw;
    list-style: none;
    text-align: center;
    width: 20%;
}
 .slider-wrapper .slider-nav .nav-li .nav-a[data-v-2a84ec57] {
    text-decoration: none;
}
.slider-wrapper .slider-nav .nav-li .nav-a .img-wrapper[data-v-2a84ec57] {
    border-radius: 50%;
    height: 11.333vw;
    margin: auto auto 2vw;
    width: 11.333vw;
}
 .slider-wrapper .slider-nav .nav-li .nav-a .img-wrapper .nav-img[data-v-2a84ec57] {
    height: 100%;
    width: 100%;
}
 .slider-wrapper .slider-nav .nav-li .nav-a .nav-text[data-v-2a84ec57] {
    color: #403f3f;
    font-size: 3.733vw !important;
}
.btn:focus, .btn:active:focus{
	outline: 5px auto #3c95e7;
}
.nav-tabs > li
{
	width: 33%;
	text-align: center;
    background: #3c95e7;
}
.nav-tabs > li > a
{
	font-size: 3.733vw !important;
    height: 100% !important;
    letter-spacing: .04em !important;
	line-height: 10.667vw !important;
	border: none !important;
}
.nav-tabs
{
	border: none !important;
}
.nav-tabs > li > a
{
	border-radius: 0px;
    color: #fff;
	margin-right: 0;
}
.content
{
	min-height: auto;
}
.content p {
    color: #767676;
    font-size: 3.467vw;
    padding: 0 4.533vw;
}
.mobile-input {
	margin-top: 4.267vw;
	margin-bottom: 4.267vw;
}
.mobile-input .accurate {
    -ms-flex-pack: distribute;
    display: -ms-flexbox;
    display: flex;
    justify-content: space-around;
}
.mobile-input .accurate input {
	border: 1px solid rgb(60, 149, 231, 0.3);
    border-radius: .533vw;
    color: #403f3f;
    font-size: 5.333vw;
    height: 7.733vw;
    text-align: center;
    width: 7%;
}
#serbar
{
	text-align: center;
	margin-bottom:1%;
}
#serbar .reset {
    background: #eee;
	color: #403f3f;
}
#serbar .morebtn {
    background: #FF5722 !important;
	color: #fff;
}


#serbar input {
    border-radius: .667vw;
	height: 8.533vw;
	color: #403f3f;
    letter-spacing: .04em;
    line-height: 16px;
    text-align: center;
	width: 28.8vw;
	font-size: 3.733vw !important;
	background-color: #DDDDDD !important;
}
#serbar .submit {
    background: #3c95e7;
    color: #fff;
	background-image: linear-gradient(to right,#8291e9 0,#3c95e7 100%);
	background-repeat: repeat-x;
	border: none;
}
.more .more-content1,.more .more-content2
{
	display: flex;
}
.mores h4
{
	color: #767676;
    font-size: 14px;
    font-weight: 500;
	line-height: 9.333vw;
}
.more .more-content1 .item-list
{
	flex: 1;
}
.more .more-content1 .item-list p
{
	width: 80%;
	background-color: #eee;
	text-align: center;
	color: #767676;
    font-size: 3.733vw !important;
    font-weight: 500;
    height: 7.733vw;
    line-height: 7.733vw;
    margin-bottom: 2.8vw;
}
.more .more-content2 .item-list
{
	flex: 1;
}
.more .more-content2 .item-list p
{
	width: 80%;
	background-color: #eee;
	text-align: center;
	color: #767676;
    font-size: 3.2vw;
    font-weight: 500;
	height: 7.733vw;
    line-height: 7.733vw;
	margin-bottom: 2.8vw;
}
.btns .reset,.btns .confirm
{
	background: #eee;
    color: #403f3f;
	border-radius: .667vw;
    font-size: 4vw;
    height: 8.533vw;
    line-height: 6.533vw;
    margin: 5.6vw 2.933vw 0;
    text-align: center;
    width: 38.8vw;
}
.btns .confirm
{
	background: #3c95e7;
	color: #fff;
	background-image: linear-gradient(to right,#8291e9 0,#3c95e7 100%);
	background-repeat: repeat-x;
    border: none;
}
.proClassTab ul li
{
	width: 20%;
}
#proClassTabConment4 ul li
{
	display: block !important;
	border-bottom: 1px solid #eee;
    color: #767676;
	text-align: left;
	padding-left: 3vw;
	font-size: 3.467vw;
    font-weight: 500;
    height: 9.333vw;
    line-height: 9.333vw;
}
.proClassTab ul li
{
	height: 12.333vw;
	line-height: 12.333vw;
	color: #767676;
	font-weight:700;
	overflow: hidden;
	text-overflow:ellipsis;
	white-space: nowrap;
}
.proClassTabConment
{
	padding-bottom: 0;
}
.proClassTab ul li
{
	font-size: 3.733vw !important;
}
.seachTj
{
	height: 8.333vw;
	line-height: 8.333vw;
	color: #767676;
	padding-left: 0vw;
}
.city1 .seachTj
{
	padding-left: 4vw;
}
.form-control
{
	padding: 6px 8px !important; 
}
.active
{
  color: #FF4200;
}
.active-bg
{
	background-color: #3c95e7;
}
.active-col
{
	color: #ffffff;
}
.active-border
{
	border-top: 1px solid #eeeeee;
	border-bottom: 1px solid #eeeeee;
}
.none
{
	display: none;
}
.block
{
	display: block;
}
.filter {
    font-size: 0;
    padding: 0 2vw;
}
.filter>div {
    display: -ms-inline-flexbox;
    display: inline-flex;
    font-size: 2.933vw;
    min-height: 7.333vw;
    padding: 2.133vw 0;
    width: 50%;
}
.filter .long {
    width: 100%;
}
label {
    display: inline-block;
    width: 100%;
    margin-bottom: 0px;
    font-weight: normal;
}
input[type="radio" i], input[type="checkbox" i] {
    background-color: initial;
    cursor: default;
    margin: 3px 0.5ex;
    padding: initial;
    border: initial;
}
.filterRadio>div:not(:first-of-type) {
    border-left: 1px solid #e5e5e5;
}
.filter>div>span {
    height: 7.333vw;
    line-height: 7.333vw;
    overflow: hidden;
    text-align: center;
    text-overflow: ellipsis;
    white-space: nowrap;
    width: 13.333vw;
}
.filter>div>div {
    -ms-flex: 1;
    flex: 1;
    width: 0;
}
.filterRadio {
    -webkit-box-sizing: border-box;
    border: 1px solid #e5e5e5;
    box-sizing: border-box;
    display: -ms-flexbox;
    display: flex;
    height: 7.333vw;
    line-height: 7.333vw;
}
.filterRadio>div {
    -ms-flex: 1;
    flex: 1;
    text-align: center;
}
.layui-form-select .layui-edge
{
	margin-top: -1vw;
}
.layui-form-checkbox[lay-skin=primary] span
{
	padding-right: 0;
	margin-left: -2vw;
	line-height: 4vw;
	height: 4vw;
	vertical-align: top;
}
.layui-form-checkbox[lay-skin=primary] i
{
	width: 4vw;
	height: 4vw;
	line-height: 4vw;
	vertical-align: top;
}
.layui-form-checkbox[lay-skin=primary]
{
	margin-right: 1vw;
}
.layui-form-checked[lay-skin=primary] i {
    border-color: #3c95e7 !important;
    background-color: #3c95e7;
    color: #fff;
}
.layui-form-checkbox[lay-skin=primary]:hover i
{
	border-color: #3c95e7;
}
.lr-list1 .seachTj,.lr-list2 .seachTj
{
	border: transparent;
}
.diqu .seachTj
{
	border: transparent;
}
#proClass1 .seachTj
{
	padding-left: 3vw;
}
#navs-header .li1 span,#navs-header .li2 span,#navs-header .li3 span,#navs-header .li4 span,#navs-header .li5 span
{
	font-size: 3.967vw !important;
}
.layui-form-checkbox[lay-skin=primary]
{
	min-height: auto;
}
.fixed
{
	position: fixed;
}
.static
{
	position: static;
}
#law
{
	display: none;
}
@media (min-width: 320px) and (max-width: 415px)
{
	.pianhao
	{
		width: 13.333vw !important;
	}
}
@media (min-width: 768px) and (max-width: 1024px)
{
	.layui-form-checkbox[lay-skin=primary] span
	{
		margin-left: 4vw !important;
	}
}
</style>
<?php echo '<script'; ?>
>
$(document).on('touchmove',function(e){
 				//	e.preventDefault();
 				});
var oUl = document.getElementById('proClassTabList0');
// var oLi = oUl.getElementsByTagName('li');
var oAccurate = document.getElementById('accurate');
var oInput = oAccurate.getElementsByTagName('input');
	function resets() {
		for (var i=0;i<oInput.length;i++)
		{
			oInput[i].value = '';
			oInput[0].value = 1;
		}
	}
	$(function(){
		$('.reset,.reset1,.reset2').click(function(){
			$('.filterRadio div .label-list').removeClass('active-col active-bg');
			$('input[name="company"]').prop('checked', false);
			$('.diqu1').val('不限地区');$("input[name='province']").val("");$("input[name='city']").val("");
			$('.prices1').val('不限');$('.prices1').attr("rel","");
			$('.guilv1').val('不限');$("input[name='partten_fix']").val("");$("input[name='partten']").val("");
			$('.sr,.ql,.mu').val('不限');$("input[name='sr'],input[name='ql'],input[name='mu']").val("");
			$('.sorts1').val('排序方式');$('.sorts1').attr("rel","");
			$('.layui-form-checkbox').removeClass('layui-form-checked');
			$(".layui-form-checkbox").removeAttr("checked");
			$(".layui-form-checkbox").prop('checked', false);
			$(".layui-form-checkbox").removeClass("active");
			$("#chk1").find('input:checkbox').each(function() {
			  $(this).prop('checked', false);
			});
		})
	})
var fromnum = document.getElementsByClassName('from-num');
var fromnums = document.getElementsByClassName('form-nums');
	function resetnum1 (){
		fromnum[0].value = '';
	}
	function resetnum2 (){
		fromnums[0].value = '';
	}
function totalreset(){
 resets();
 resetnum1();
 resetnum2();
// $('#formfilter')[0].reset();
 $(".city2").empty();
 $('.sorts1').attr("rel","");
// $('#callidnex').trigger("click");
}
		$('.li5').click(function(){
			$('#proClassTabConment4').css('display','block');
		})
		$('.more .more-content1 .item-list p a').click(function(){
		  actice=$(this).hasClass('active');
		  $(this).parent().parent().parent().parent().find("a").removeClass('active');
			// $('.more .more-content1 .item-list p a').css('color','');
            // $(this).css('color','#FF4200');
            if(actice)
      {
          $(this).removeClass('active');
      }
      else
      {
        $(this).addClass('active');
      }
		})
		$('.more .more-content2 .item-list p a').click(function(){
			// $('.more .more-content2 .item-list p a').css('color','');
      // $(this).css('color','#FF4200');	
      if($(this).hasClass('active'))
      {
          $(this).removeClass('active');
      }
      else
      {
        $(this).addClass('active');
      }
		})
		$('#proClassTabConment4 ul li').click(function(){
			$('#proClassTabConment4 ul li').css('color','');
			$(this).css('color','#FF4200');	
		})
		$('#proClassTabConment4 ul li').click(function(){
			$('#proClassTabConment4').css('display','none');
			$('.proClassTabListConment').css('display','none');
		})
    $('#resetmore').click(function(){
      $('.more .more-content1 .item-list p a').removeClass('active');
      $('.more .more-content2 .item-list p a').removeClass('active');
    });
	//选项卡号码 
$('.accurate input').on('click', function(event) {
 $(this).val('');
}
);
           $('.accurate input').on('keyup', function(event) {
				if ($(this).val() != ''){    
					// 如果不为空
					$(this).next('input').focus();                    
				}            
			});
			$('.accurate input').on('keydown', function(event) {
				var evt =  event || window.event;
				if ($(this).val() == '' && evt.keyCode == 8){
					// 如果为空且按下退回键
					$(this).prev('input').focus();                    
				}                
			});
<?php echo '</script'; ?>
>
<?php echo '<script'; ?>
>
		$(function(){
			// 选择运营商
			$('.filterRadio div label').click(function(){		
				if($(this).hasClass('active-bg active-col'))
				{
					$(this).removeClass('active-bg active-col');
				}
				else
				{
					$('.filterRadio div label').removeClass('active-bg active-col');
					$(this).addClass('active-bg active-col');
				}
			});
		})
		$(function(){
			// 规律
			$('.guilv .lr-list1 a').click(function(){
				if($(this).hasClass('active'))
				{
					$(this).removeClass('active');
				}
				else
				{
					$('.guilv .lr-list1 a').removeClass('active');
					$(this).addClass('active');
				}
			});
			$('.guilv .lr-list2 a').click(function(){
				if($(this).hasClass('active'))
				{
					$(this).removeClass('active');
				}
				else
				{
					$('.guilv .lr-list2 a').removeClass('active');
					$(this).addClass('active');
				}
			});
			$('.marks .cancel').click(function(){
				$('body').css('position','static');
				$('.gl-op,.marks').css('display','');
				if($('.gl-op, .marks').hasClass('none') || $('.gl-op,.marks').hasClass('block') )
				{
					$('.gl-op,.marks').removeClass('none block');
					$('.gl-op,.marks').addClass('none')
				}
				else
				{
					return;	
				}
			})
			$('.guilv1,.ql,.sr,.mu,.xf,.contract').click(function(){
				$('body').css('position','fixed');
				$(this).parent().parent().find('.gl-op,.marks').css('display','block');
				if($(this).parent().parent().find('.gl-op,.marks').hasClass('block'))
				{
					$(this).parent().parent().find('.gl-op,.marks').removeClass('block');
				}
				else
				{	
					$(this).parent().parent().find('.gl-op,.marks').addClass('block');
				}	
			});
			$('.guilv .lr-list2 a').click(function(){
			    that=this;
				var liItem = $(this).text();
				$(this).parents(".gearArea").find('.more-btn .btn-right .confirmed').click(function(){
				//	$('.guilv1').val('');
				//	$('.guilv1').val(liItem);
				targetto=$(this).attr("targetto");
				$('.'+targetto).val('');
				$('.'+targetto).val(liItem);
				$('input[name="'+targetto+'"]').val($(that).parent().children("a.active").attr("relvalue"))
				});
			});
			$('.marks .confirmed').click(function(){
				$('body').css('position','static');
				$('.gl-op,.marks').css('display','');
				if($('.gl-op,.marks').hasClass('none') || $('.gl-op,.marks').hasClass('block') )
				{
					$('.gl-op,.marks').removeClass('none block');
					$('.gl-op,.marks').addClass('none')
				}
				else
				{
					return;	
				}
			})
		})
		$(function(){
			$('#demo1').click(function(){
				 $('.gl-op,.marks').css('display','none');
			})
		})
		// 价格
		$(function(){
			$('.prices1').click(function(){
				$('body').css('position','fixed');
				$('.gl-op1,.marks1').css('display','');
				if($('.gl-op1,.marks1').hasClass('block'))
				{
					$('.gl-op1,.marks1').removeClass('block');
				}
				else
				{	
					$('.gl-op1,.marks1').addClass('block');
				}	
			});
			$('.prices ul li').click(function(){
				var liItem = $(this).text();
				var liRel = $(this).attr("rel");
				$('.marks1 .more-btn .btn-right .confirm').click(function(){
					$('.prices1').val('');
					$('.prices1').val(liItem);
					$('.prices1').attr("rel",liRel);
				});
			});
			
			$('.specprice').click(function(){
					speprice1_min=$("input[name='speprice1_min']").val();
					speprice1_max=$("input[name='speprice1_max']").val();
					liItem=speprice1_min+"-"+speprice1_max;
					$('.prices1').val('');
					$('.prices1').val(liItem);
					$('.prices1').attr("rel","-1");
			        $('.marks1 .cancel').trigger("click");
			});
		})
		$(function(){
			$('.prices ul li').click(function(){
				if($(this).hasClass('active active-border'))
				{
					$(this).removeClass('active active-border');
				}
				else
				{
					$('.prices ul li').removeClass('active active-border');
					$(this).addClass('active active-border');
				}
			});
			// 取消
			$('.marks1 .cancel').click(function(){
				$('body').css('position','static');
				$('.gl-op1,.marks1').css('display','');
				if($('.gl-op1, .marks1').hasClass('none') || $('.gl-op,.marks').hasClass('block') )
				{
					$('.gl-op1,.marks1').removeClass('none block');
					$('.gl-op1,.marks1').addClass('none')
				}
				else
				{
					return;	
				}
			});
			// 确认
			$('.marks1 .confirm').click(function(){
				$('body').css('position','static');
				$('.gl-op1,.marks1').css('display','');
				if($('.gl-op1,.marks1').hasClass('none') || $('.gl-op,.marks').hasClass('block') )
				{
					$('.gl-op1,.marks1').removeClass('none block');
					$('.gl-op1,.marks1').addClass('none')
				}
				else
				{
					return;	
				}
			})
		})
		// 排序
		$(function(){
			$('.sorts1').click(function(){
				$('body').css('position','fixed');
				$('.gl-op2,.marks2').css('display','');
				if($('.gl-op2,.marks2').hasClass('block'))
				{
					$('.gl-op2,.marks2').removeClass('block');
				}
				else
				{	
					$('.gl-op2,.marks2').addClass('block');
				}	
			});
			$('.sorts ul li').click(function(){
				var liItem = $(this).text();
				var liRel = $(this).attr("rel");
				$('.marks2 .more-btn .btn-right .confirm').click(function(){
					$('.sorts1').val('');
					$('.sorts1').val(liItem);
					$('.sorts1').attr("rel",liRel);
				});
			});
		})
		$(function(){
			$('.sorts ul li').click(function(){
				if($(this).hasClass('active active-border'))
				{
					$(this).removeClass('active active-border');
				}
				else
				{
					$('.sorts ul li').removeClass('active active-border');
					$(this).addClass('active active-border');
				}
			});
			// 取消
			$('.marks2 .cancel').click(function(){
				$('body').css('position','static');
				$('.gl-op2,.marks2').css('display','');
				if($('.gl-op2, .marks2').hasClass('none') || $('.gl-op,.marks').hasClass('block') )
				{
					$('.gl-op2,.marks2').removeClass('none block');
					$('.gl-op2,.marks2').addClass('none')
				}
				else
				{
					return;	
				}
			});
			// 确认
			$('.marks2 .confirm').click(function(){
				$('body').css('position','static');
				$('.gl-op2,.marks2').css('display','');
				if($('.gl-op2,.marks2').hasClass('none') || $('.gl-op,.marks').hasClass('block') )
				{
					$('.gl-op2,.marks2').removeClass('none block');
					$('.gl-op2,.marks2').addClass('none')
				}
				else
				{
					return;	
				}
			})
		})
		// 归属地
		$(function(){
			$('.diqu1').click(function(){
				$('body').css('position','fixed');
				$('.gl-op5,.marks5').css('display','');
				if($('.gl-op5,.marks5').hasClass('block'))
				{
					$('.gl-op5,.marks5').removeClass('block');
				}
				else
				{	
					$('.gl-op5,.marks5').addClass('block');
				}	
			});
			$('.diqu .city1 a').click(function(){
				var liItem = $(this).text();
				$('.marks5 .more-btn .btn-right .confirm').click(function(){
					$('.diqu1').val('');
					p=$('#province a.active').attr("relvalue");
					c=$('#City a.active').attr("relvalue");
					if((typeof(c) == 'undefined') || c==""){
					 $('.diqu1').val(p);
					}else{
					 $('.diqu1').val(c);
					}
                    $('input[name="province"]').val(p);
					$('input[name="city"]').val(c);
				});
			});
$(".diqu .city2").on("click","a",function(){
				if($(this).hasClass('active active-border'))
				{
					$(this).removeClass('active active-border');
				}
				else
				{
					$('.diqu .city2 a').removeClass('active active-border');
					$(this).addClass('active active-border');
				}
});
			$('.diqu .city1 a').click(function(){
				if($(this).hasClass('active active-border'))
				{
					$(this).removeClass('active active-border');
				}
				else
				{
					$('.diqu .city1 a').removeClass('active active-border');
					$(this).addClass('active active-border');
				}
			});
			// 取消
			$('.marks5 .cancel').click(function(){
				$('body').css('position','static');
				$('.gl-op5,.marks5').css('display','');
				if($('.gl-op5, .marks5').hasClass('none') || $('.gl-op,.marks').hasClass('block') )
				{
					$('.gl-op5,.marks5').removeClass('none block');
					$('.gl-op5,.marks5').addClass('none')
				}
				else
				{
					return;	
				}
			});
			// 确认
			$('.marks5 .confirm').click(function(){
				$('body').css('position','static');
				$('.gl-op5,.marks5').css('display','');
				if($('.gl-op5,.marks5').hasClass('none') || $('.gl-op,.marks').hasClass('block') )
				{
					$('.gl-op5,.marks5').removeClass('none block');
					$('.gl-op5,.marks5').addClass('none')
				}
				else
				{
					return;	
				}
			})
		})
	<?php echo '</script'; ?>
>
 <!-- 2019/07/30 -->
 <!-- 号码筛选下拉选项 -->
	<!-- 2019/08/02 -->
<!-- 获取屏幕宽度 -->
<?php echo '<script'; ?>
>
window.onscroll = window.onresize = function(){
var oDiv = document.getElementById("proClass1");
var scrollTop = document.documentElement.scrollTop;//滚动条的垂直位置
var w= document.documentElement.clientWidth || document.body.clientWidth; //获取屏幕宽度
// console.log(scrollTop);
console.log(w);
if(scrollTop == 280)
{
  oDiv.style.position = 'fixed';
  oDiv.style.top ='40px';
  oDiv.style.width = '100%';  
  oDiv.style.backgroundColor = '#ffffff';
  oDiv.style.zIndex = '99999';
	// $('#proClassTabList1').css('height','auto');
	$('#navs-header .li1').click(function(){
			$('#proClass1').css('top','40px');
	})
}
else
{
  oDiv.style.position = '';
  oDiv.style.top ='';
  oDiv.style.width = '';  
  oDiv.style.backgroundColor = '';
  oDiv.style.zIndex = '';
  $(function(){
  	$('#navs-header .li1').click(function(){
  		var top=$(window).scrollTop(); //这是当前滚动的页面滚动条位置
  		// body
  		if($('body').hasClass('b-body'))
  		{
  			// $('body').removeClass('b-body');
  			// $("body").css({"top": top*-1});
  		}
  		else
  		{
  			// $('body').addClass('b-body');
  			// $("body").css({"top":top*-1});
  		}
  	});
  	// $('#proClassTabConment0 a').click(function(){
  	// 	$('body').removeClass('b-body');
	// 	  var top=$(window).scrollTop();
  	// });
  	$('#navs-header .li2').click(function(){
  		// body
  		var top=$(window).scrollTop();
  		if($('body').hasClass('b-body'))
  		{
  			// $('body').removeClass('b-body');
  			// $("body").css({"top": top*-1});
  		}
  		else
  		{
  			// $('body').addClass('b-body');
  			// $("body").css({"top":top*-1});
  		}
  	});
  	$('#City').on("click","a",function(){
  		//  $('html').removeClass('h-html');
  		//  $('body').removeClass('b-body');
  	});
  	$('#navs-header .li3').click(function(){
  		// body
  		var top=$(window).scrollTop();
  		if($('body').hasClass('b-body'))
  		{
  			// $('body').removeClass('b-body');
  			// $("body").css({"top": top*-1});
  		}
  		else
  		{
  			// $('body').addClass('b-body');
  			// $("body").css({"top":top*-1});
  		}
  	});
  	$('#law a').click(function(){
  		//  $('html').removeClass('h-html');
  		//  $('body').removeClass('b-body');
  		 // $("body").css({"top":top*-1});
  	});
  	$('#navs-header .li4').click(function(){
  		// body
  		var top=$(window).scrollTop();
  		if($('body').hasClass('b-body'))
  		{
  			// $('body').removeClass('b-body');
  			// $("body").css({"top": top*-1});
  		}
  		else
  		{
  			// $('body').addClass('b-body');
  			// $("body").css({"top":top*-1});
  		}
  		$('#menu-con').click(function(){
  			// $('body').removeClass('b-body');
  		 	// $("body").css({"top":top*-1});
  		});
  	});
  	$('#navs-header .li5').click(function(){
  		// html
  		var top=$(window).scrollTop(); //这是当前滚动的页面滚动条位置
  		// body
  		if($('body').hasClass('b-body'))
  		{
  			// $('body').removeClass('b-body');
  			// $("body").css({"top": top*-1});
  		}
  		else
  		{
  			// $('body').addClass('b-body');
  			// $("body").css({"top":top*-1});
  		}
  	});
  	$('#proClassTabConment4 a').click(function(){
  		// $('html').removeClass('h-html');
  		// $('body').removeClass('b-body');
  	});
  	$('#law-left a').click(function(){
  		$('#law').css("display","block");
  	})
  })
}
if(w >= 768 && scrollTop>= 280)
{
  oDiv.style.top ='96px';
}
}
// 2019/10/19
	// $(document).ready(function(){
	// 	$('#navs-header').on('click','#li1',function(){
	// 		// if($('body').hasClass('b-body'))
	// 		// {
	// 		// 	$('body').removeClass('b-body');
	// 		// 	$('body').css('overflow-y','auto');
	// 		// }
	// 		// else{
	// 		// 	$('body').addClass('b-body');
	// 		// }
	// 		if($('.proClassTabListConment').attr('css','display: none'))
	// 		{
	// 			 	$('body').removeClass('b-body');
	// 			 	$('body').css('overflow-y','auto');
	// 		}
	// 	});
	// 	$('#navs-header').on('click','#li2',function(){
	// 		if($('body').hasClass('b-body'))
	// 		{
	// 			$('body').removeClass('b-body');
	// 			$('body').css('overflow-y','auto');
	// 		}
	// 		else{
	// 			$('body').addClass('b-body');
	// 		}
	// 	});
	// 	$('#navs-header').on('click','#li3',function(){
	// 		if($('body').hasClass('b-body'))
	// 		{
	// 			$('body').removeClass('b-body');
	// 			$('body').css('overflow-y','auto');
	// 		}
	// 		else{
	// 			$('body').addClass('b-body');
	// 		}
	// 	});
	// 	$('#navs-header').on('click','#li4',function(){
	// 		if($('body').hasClass('b-body'))
	// 		{
	// 			$('body').removeClass('b-body');
	// 			$('body').css('overflow-y','auto');
	// 		}
	// 		else{
	// 			$('body').addClass('b-body');
	// 		}
	// 	});
	// 	$('#navs-header').on('click','#li5',function(){
	// 		if($('body').hasClass('b-body'))
	// 		{
	// 			$('body').removeClass('b-body');
	// 			$('body').css('overflow-y','auto');
	// 		}
	// 		else{
	// 			$('body').addClass('b-body');
	// 		}
	// 	});
	// 	$('#navs-header #li1 #proClassTabConment0').on('click','a',function(){
	// 		if($('body').hasClass('b-body'))
	// 		{
	// 			$('body').removeClass('b-body');
	// 			$('body').css('overflow-y','auto');
	// 		}
	// 		else{
	// 			$('body').addClass('b-body');
	// 		}
	// 	});
	// 	$('#navs-header #li2  #proClassTabConment1').on('click','a',function(){
	// 		if($('body').hasClass('b-body'))
	// 		{
	// 			$('body').removeClass('b-body');
	// 			$('body').css('overflow-y','auto');
	// 		}
	// 		else{
	// 			$('body').addClass('b-body');
	// 		}
	// 	});
	// 	$('#navs-header #li3 #proClassTabConment0').on('click','a',function(){
	// 		if($('body').hasClass('b-body'))
	// 		{
	// 			$('body').removeClass('b-body');
	// 			$('body').css('overflow-y','auto');
	// 		}
	// 		else{
	// 			$('body').addClass('b-body');
	// 		}
	// 	});
	// })
	$("#proClassTabList0 ul").on('click','li',function(){
		$('body').css('overflow-y','auto')
	})
<?php echo '</script'; ?>
><?php }
}
