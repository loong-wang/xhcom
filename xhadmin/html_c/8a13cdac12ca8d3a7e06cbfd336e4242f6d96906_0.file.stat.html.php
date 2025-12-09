<?php
/* Smarty version 3.1.33, created on 2019-11-12 19:24:45
  from '/www/wwwroot/zblhao/adminc/weixin/skins/stat.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5dca967d459595_20353305',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '8a13cdac12ca8d3a7e06cbfd336e4242f6d96906' => 
    array (
      0 => '/www/wwwroot/zblhao/adminc/weixin/skins/stat.html',
      1 => 1562055131,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5dca967d459595_20353305 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>巨腾信息科技有限公司管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
<link href="./resource/css/main.css" rel="stylesheet">
<link href="./resource/css/plan.css" rel="stylesheet">
<?php echo '<script'; ?>
 src="./resource/js/charts/jquery.flot.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 src="./resource/js/charts/jquery.flot.orderBars.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 src="./resource/js/charts/jquery.flot.pie.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 src="./resource/js/charts/jquery.flot.resize.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 type="text/javascript" src="./resource/js/highcharts.js"><?php echo '</script'; ?>
>
</HEAD>
<BODY >



				  

<div class="col-xs-12 col-lg-10">

<div id="content" style=" width:100%; padding:0; margin:0;">
<div class="container" style="width:96%; padding:0; margin:0;">
		
		<div class="row">
			
			 <!-- /span3 -->
			
			
			
<div class="span9">
<h1 class="page-title" style=" height:50px; line-height:50px; padding:0; margin-top:0;"><i class="icon-signal"></i>销售统计</h1>


<div class="widget">
					<div class="widget-header">
						<h3 style="height:30px; line-height:30px; margin:0; padding:0;">数据概况(含商品支付与订单支付)</h3>
					</div> <!-- /widget-header -->
														
					<div class="widget-content">
						
						<div class="pricing-plans plans-3">
							
						<div class="plan-container">
					        <div class="plan">
						        <div class="plan-header">
					                
						        	<div class="plan-title">
						        		总订单数	        		
					        		</div> <!-- /plan-title -->
					                
						            <div class="plan-price">
					                	<span class="note"></span><?php echo (($tmp = @$_smarty_tpl->tpl_vars['total']->value)===null||$tmp==='' ? 0 : $tmp);?>
<span class="term">单位：份</span>
									</div> <!-- /plan-price -->
									
						        </div> <!-- /plan-header -->	        
						        
						        
					
							</div> <!-- /plan -->
					    </div> <!-- /plan-container -->
					    
					    <div class="plan-container">
					        <div class="plan">
						        <div class="plan-header">
					                
						        	<div class="plan-title">
						        		总销售量	        		
					        		</div> <!-- /plan-title -->
					                
						            <div class="plan-price">
					                	<span class="note">$</span><?php echo (($tmp = @$_smarty_tpl->tpl_vars['total_fee']->value)===null||$tmp==='' ? 0.00 : $tmp);?>
<span class="term">单位：元</span>
									</div> <!-- /plan-price -->
									
						        </div> <!-- /plan-header -->       
						        
						        
					
							</div> <!-- /plan -->
					    </div> <!-- /plan-container -->
					    
					    <div class="plan-container">
					        <div class="plan orange">
						        <div class="plan-header">
					                
						        	<div class="plan-title">
						        		上月销售量	        		
					        		</div> <!-- /plan-title -->
					                
						            <div class="plan-price">
					                	<span class="note">$</span><?php echo (($tmp = @$_smarty_tpl->tpl_vars['total_fee_last']->value)===null||$tmp==='' ? 0.00 : $tmp);?>
<span class="term">单位：元</span>
									</div> <!-- /plan-price -->
									
						        </div> <!-- /plan-header -->	          
						        
						        
					
							</div> <!-- /plan -->
					    </div> <!-- /plan-container -->
				
				
					</div> <!-- /pricing-plans -->
										
					</div> <!-- /widget-content -->
					
				</div>
				
				
<div class="widget">
<div class="widget-header"><h3 style="height:30px; line-height:30px; margin:0; padding:0;">近周报表(含商品支付与订单支付)</h3></div>
<div class="widget-content">
<div class="col-md-6">
<div id="container_1" style="width:400px;height:300px;margin:0 auto"></div>
</div>

<div class="col-md-6">
<div id="container_2" style="width:400px;height:300px;margin:0 auto"></div>
</div>
</div>
</div>
				
<?php echo '<script'; ?>
 type="text/javascript">
$(function () {
	$('#container_1').highcharts({
		title: {//走势图标题
			text: '近周销售金额数据',
			x: 20 ,
			//style:{display:"none"}可隐藏
		},
		subtitle: {//走势图来源
			text: '',
			x: 20,
			style:{display:"none"}//可隐藏
		},
		xAxis: {//X轴分类
			categories: [<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['dateb']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_start = $__section_loop_0_loop - 1;
$__section_loop_0_total = min(($__section_loop_0_start+ 1), $__section_loop_0_loop);
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = $__section_loop_0_start; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] -= 1){
$_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index_next'] = $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] + -1;
$_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last'] = ($__section_loop_0_iteration === $__section_loop_0_total);
?>'<?php echo $_smarty_tpl->tpl_vars['dateb']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)];?>
'<?php if (!(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last'] : null)) {?>,<?php }
}
}
?>]
		},
		yAxis: {//Y轴会根据series的data数值自动分格并划分上下限
			title: {
				text: '(单位：元)',//Y轴表示的文本
				//style:{display:"none"}可隐藏
			}
		},
		tooltip: {
			valueSuffix: '(元)'//数据的后辍
		},
		legend:{//线条所表示的品种分类
			enabled:0,//0为隐藏1为显示
			layout: 'vertical',
			align: 'right',
			verticalAlign: 'middle',
			borderWidth: 0
		},
		credits:{//制作人；可作为本站水印
			text:"",
			href:"",
			position:{x:-250,y:-180},
			style:{"z-index":"999"}
		},
		series: [{//可以为多个品种
			name: '',
			data: [<?php
$__section_loop_1_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['menb']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_1_start = $__section_loop_1_loop - 1;
$__section_loop_1_total = min(($__section_loop_1_start+ 1), $__section_loop_1_loop);
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_1_total !== 0) {
for ($__section_loop_1_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = $__section_loop_1_start; $__section_loop_1_iteration <= $__section_loop_1_total; $__section_loop_1_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] -= 1){
$_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index_next'] = $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] + -1;
$_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last'] = ($__section_loop_1_iteration === $__section_loop_1_total);
echo $_smarty_tpl->tpl_vars['menb']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)];
if (!(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last'] : null)) {?>,<?php }
}
}
?>]
		}]
	});




	$('#container_2').highcharts({
		title: {//走势图标题
			text: '近周销售件数统计',
			x: 20 ,
			//style:{display:"none"}可隐藏
		},
		subtitle: {//走势图来源
			text: '',
			x: 20,
			style:{display:"none"}//可隐藏
		},
		xAxis: {//X轴分类
			categories: [<?php
$__section_loop_2_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['dateb']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_2_start = $__section_loop_2_loop - 1;
$__section_loop_2_total = min(($__section_loop_2_start+ 1), $__section_loop_2_loop);
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_2_total !== 0) {
for ($__section_loop_2_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = $__section_loop_2_start; $__section_loop_2_iteration <= $__section_loop_2_total; $__section_loop_2_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] -= 1){
$_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index_next'] = $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] + -1;
$_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last'] = ($__section_loop_2_iteration === $__section_loop_2_total);
?>'<?php echo $_smarty_tpl->tpl_vars['dateb']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)];?>
'<?php if (!(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last'] : null)) {?>,<?php }
}
}
?>]
		},
		yAxis: {//Y轴会根据series的data数值自动分格并划分上下限
			title: {
				text: '(单位：件)',//Y轴表示的文本
				//style:{display:"none"}可隐藏
			}
		},
		tooltip: {
			valueSuffix: '(件)'//数据的后辍
		},
		legend:{//线条所表示的品种分类
			enabled:0,//0为隐藏1为显示
			layout: 'vertical',
			align: 'right',
			verticalAlign: 'middle',
			borderWidth: 0
		},
		credits:{//制作人；可作为本站水印
			text:"",
			href:"",
			position:{x:-250,y:-180},
			style:{"z-index":"999"}
		},
		series: [{//可以为多个品种
			name: '',
			data: [<?php
$__section_loop_3_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['numb']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_3_start = $__section_loop_3_loop - 1;
$__section_loop_3_total = min(($__section_loop_3_start+ 1), $__section_loop_3_loop);
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_3_total !== 0) {
for ($__section_loop_3_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = $__section_loop_3_start; $__section_loop_3_iteration <= $__section_loop_3_total; $__section_loop_3_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] -= 1){
$_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index_next'] = $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] + -1;
$_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last'] = ($__section_loop_3_iteration === $__section_loop_3_total);
echo $_smarty_tpl->tpl_vars['numb']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)];
if (!(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last'] : null)) {?>,<?php }
}
}
?>]
		}]
	});
	
	
	
});
<?php echo '</script'; ?>
>

				

<div class="col-md-6">
				<div class="widget" style="padding:0; margin:0;">
					
					<div class="widget-header">
						<h3 style="height:30px; line-height:30px; margin:0; padding:0;">最受欢迎销售商品TOP10 (只针商品支付)</h3>
					</div> <!-- /widget-header -->
														
					<div class="widget-content">
						
						<div id="pie-chart" class="chart-holder"></div> <!-- /donut-chart -->
						
						
										
					</div> <!-- /widget-content -->
					
				</div> 
</div>


<?php echo '<script'; ?>
 language="javascript">
$(function () {
		var data = [];
		var series = Math.floor(Math.random()*10)+1;
		var series = <?php
$__section_loop_4_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['buy_more']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_4_total = $__section_loop_4_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_4_total !== 0) {
for ($__section_loop_4_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_4_iteration <= $__section_loop_4_total; $__section_loop_4_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
$_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index_next'] = $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] + 1;
$_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last'] = ($__section_loop_4_iteration === $__section_loop_4_total);
if ((isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last'] : null)) {
echo (isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index_next']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index_next'] : null);
}
}
}
?>;
<?php
$__section_loop_5_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['buy_more']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_5_total = $__section_loop_5_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_5_total !== 0) {
for ($__section_loop_5_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_5_iteration <= $__section_loop_5_total; $__section_loop_5_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
$_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index_next'] = $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] + 1;
$_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last'] = ($__section_loop_5_iteration === $__section_loop_5_total);
?>
data[<?php echo (isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null);?>
] = { label: " <?php echo $_smarty_tpl->tpl_vars['buy_more']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'];?>
", data: <?php echo $_smarty_tpl->tpl_vars['buy_more']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['total'];?>
}
<?php
}
}
?>
	
	$.plot($("#pie-chart"), data, 
	{
			colors: ["#F90", "#3C4049", "#666", "#BBB"],
			series: {
				pie: { 
					show: true,
					label: {
						show: false,
						formatter: function(label, series){
							return '<div style="font-size:11px;text-align:center;padding:4px;color:white;">'+label+'<br/>'+Math.round(series.percent)+'%</div>';
						},
						threshold: 0.1
					}
				}
			},
			legend: {
				show: true,
				noColumns: 1, // number of colums in legend table
				labelFormatter: null, // fn: string -> string
				labelBoxBorderColor: "#888", // border color for the little label boxes
				container: null, // container (as jQuery object) to put legend in, null means default on top of graph
				position: "ne", // position of default legend container within plot
				margin: [5, 10], // distance from grid edge to default legend container within plot
				backgroundOpacity: 0 // set to 0 to avoid background
			},
			grid: {
				hoverable: false,
				clickable: false
			},
	});
	
	});
<?php echo '</script'; ?>
>



<div class="col-md-6">
				<div class="widget">
					
					<div class="widget-header">
						<h3 style="height:30px; line-height:30px; margin:0; padding:0;">最高收入商品TOP10 (只针商品支付)</h3>
					</div> <!-- /widget-header -->
														
					<div class="widget-content">
						
						<div id="pie-chart_r" class="chart-holder"></div> <!-- /donut-chart -->
						
						
										
					</div> <!-- /widget-content -->
					
				</div>
</div>
<?php echo '<script'; ?>
 language="javascript">
$(function () {
		var data = [];
		var series = Math.floor(Math.random()*10)+1;
var series = <?php
$__section_loop_6_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['bit_more']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_6_total = $__section_loop_6_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_6_total !== 0) {
for ($__section_loop_6_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_6_iteration <= $__section_loop_6_total; $__section_loop_6_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
$_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index_next'] = $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] + 1;
$_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last'] = ($__section_loop_6_iteration === $__section_loop_6_total);
if ((isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last'] : null)) {
echo (isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index_next']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index_next'] : null);
}
}
}
?>;
<?php
$__section_loop_7_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['bit_more']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_7_total = $__section_loop_7_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_7_total !== 0) {
for ($__section_loop_7_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_7_iteration <= $__section_loop_7_total; $__section_loop_7_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
$_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index_next'] = $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] + 1;
$_smarty_tpl->tpl_vars['__smarty_section_loop']->value['last'] = ($__section_loop_7_iteration === $__section_loop_7_total);
?>
data[<?php echo (isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null);?>
] = { label: " <?php echo $_smarty_tpl->tpl_vars['bit_more']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'];?>
", data: <?php echo $_smarty_tpl->tpl_vars['bit_more']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['cash_fee_last'];?>
}
<?php
}
}
?>
	
	$.plot($("#pie-chart_r"), data, 
	{
			colors: ["#F90", "#3C4049", "#666", "#BBB"],
			series: {
				pie: { 
					show: true,
					label: {
						show: false,
						formatter: function(label, series){
							return '<div style="font-size:11px;text-align:center;padding:4px;color:white;">'+label+'<br/>'+Math.round(series.percent)+'%</div>';
						},
						threshold: 0.1
					}
				}
			},
			legend: {
				show: true,
				noColumns: 1, // number of colums in legend table
				labelFormatter: null, // fn: string -> string
				labelBoxBorderColor: "#888", // border color for the little label boxes
				container: null, // container (as jQuery object) to put legend in, null means default on top of graph
				position: "ne", // position of default legend container within plot
				margin: [5, 10], // distance from grid edge to default legend container within plot
				backgroundOpacity: 0 // set to 0 to avoid background
			},
			grid: {
				hoverable: false,
				clickable: false
			},
	});
	
	});
<?php echo '</script'; ?>
>		
				
				
				
				
			</div> <!-- /span9 -->
			
			
		</div> <!-- /row -->
		
	</div> 
</div></div>



<?php echo '<script'; ?>
 src="./resource/js/charts/line.js"><?php echo '</script'; ?>
>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML><?php }
}
