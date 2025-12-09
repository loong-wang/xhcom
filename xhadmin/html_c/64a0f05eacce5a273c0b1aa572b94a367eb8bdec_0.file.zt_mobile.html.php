<?php
/* Smarty version 3.1.33, created on 2020-06-05 09:52:22
  from '/wwwroot/xuanhao.com/xhadmin/skins/default/zt_mobile.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ed9a5569196e9_11952780',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '64a0f05eacce5a273c0b1aa572b94a367eb8bdec' => 
    array (
      0 => '/wwwroot/xuanhao.com/xhadmin/skins/default/zt_mobile.html',
      1 => 1591321860,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:bootscity.html' => 2,
    'file:seamobile.html' => 4,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5ed9a5569196e9_11952780 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/wwwroot/xuanhao.com/include/colib/plugins/modifier.date_format.php','function'=>'smarty_modifier_date_format',),1=>array('file'=>'/wwwroot/xuanhao.com/include/colib/plugins/modifier.replace.php','function'=>'smarty_modifier_replace',),));
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>管理平台</TITLE>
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

<?php if ($_smarty_tpl->tpl_vars['act']->value == "priceset") {?>
<link rel="stylesheet" href="/3party/css/vendor.css"  media="all">
<link rel="stylesheet" href="/3party/css/layui.css"  media="all">
<div class="layui-row">

  <div class="layui-col-md12">
 
<div class="layui-fluid" style="margin:0; padding:0;">


<div class="layui-card">
        <div class="layui-card-header">自动加价</div>
        <div class="layui-card-body">
说明：<br />
(1) 启用自动加价，则导入Excel表的【价格】列留空，【底价】列必填。<Br />
(2) 不启用自动加价，则导入Excel表的【价格】列必填，【底价】列选填。<Br />
(3) 下表中【底价区间】的设置应该是连续的，如 1~300，301~500,501~1000......，注意，价格区间应从1开始，因为 0 是表示面议，不应加价<Br />
(4) 下表中【加价幅度】即是纯利润,【底价】+【加价幅度】=【售价】<br />
(4) 【价格最小值】、【价格最高值】、【加价幅度】中任意一项有修改时，对应的【底价】号码，对应的【售价】会被重新计算（耗时可能长达数十分钟，请耐心等候。）
<hr />
<input type="checkbox" name="setadd" value="1" <?php if ($_smarty_tpl->tpl_vars['setup']->value['setadd']) {?>checked="checked"<?php }?>  > 上传时是否自动加价 

		
<table class="layui-hide" id="test-table-cellEdit" lay-filter="test-table-cellEdit"></table>
        </div>
      </div>
    </div>
	
	
	
    
</div>
</div>
</div>
<?php echo '<script'; ?>
 type="text/html" id="priceadd">

          {{#  if(d.id==0){ }}
            <a class="layui-btn layui-btn-normal layui-btn-xs" lay-event="add"><i class="layui-icon layui-icon-edit"></i>增加此行</a>
          {{#  } else { }}
            		  
		  
		  
<a class="layui-btn layui-btn-normal layui-btn-xs" lay-event="edit"><i class="layui-icon layui-icon-edit"></i>修改此行</a>
<a class="layui-btn layui-btn-danger layui-btn-xs" lay-event="del"><i class="layui-icon layui-icon-delete"></i>删除此行</a>
          {{#  } }}

<?php echo '</script'; ?>
>

<?php }
if ($_smarty_tpl->tpl_vars['act']->value == "areacount") {?>
<link rel="stylesheet" href="/3party/css/vendor.css"  media="all">
<link rel="stylesheet" href="/3party/css/layui.css"  media="all">
<div class="layui-row">

  <div class="layui-col-md12">
 
<div class="layui-fluid" style="margin:0; padding:0;">
    <div class="layui-card">



<div class="layui-fluid">
    <div class="layui-row layui-col-space15">
      <div class="layui-col-md12">
        <div class="layui-card">
          <div class="layui-card-header">地区统计(每天凌晨自动更新一次，统计会有浮动，仅供参考)，您也可以
		   <a href="javascript:;;" class="updatecell" style="color:#1E9FFF;">手动刷新<i class="layui-icon layui-icon-add-1"></i></a>
		  </div>
          <div class="layui-card-body">
            <table class="layui-hide" lay-filter="test-table-simple" id="test-table-simple"></table>
          </div>
        </div>
      </div>
    </div>
  </div>


</div>
</div>
</div>
</div>
<?php echo '<script'; ?>
 type="text/html" id="table-content-list">
<a class="layui-btn layui-btn-xs" lay-event="viewcity">编辑</a>
<?php echo '</script'; ?>
>

<?php echo '<script'; ?>
 language="javascript">
$(".updatecell").click(function(){


  layer.msg('计算中，请勿进行其它操作，可能需要几分钟时间，请稍候...', {
    icon: 16
    ,shade: 0.01
	,time: 0
  }); 
  
  
  
 $.ajax({
 type: "GET",
 url: "../updatecell.php",
 dataType: "html",
 async: false,
 success: function (data) {
   if(data=='Success'){
    alert("操作成功，正在刷新");
	window.location.reload();
   }
 },
 error: function () { alert("Error"); }
 });
});
<?php echo '</script'; ?>
>
		
<?php }?>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "precode") {?>
<div class="panel panel-default">
<div class="panel-heading">号段概况</div>
<div class="panel-body">
<table class="table table-bordered">
	<tbody>
		<tr>
			<td width="160">现存号段共有：</td>
			<td><span style="font-size:2em;" class="text-danger"><strong><?php echo $_smarty_tpl->tpl_vars['highestrow']->value;?>
</strong></span> 个</td>
		</tr>
		<tr>
			<td>号段数据库更新于：</td>
			<td><span class="text-danger"><?php echo $_smarty_tpl->tpl_vars['newdata']->value;?>
</span></td>
		</tr>
		<tr>
			<td>号段概述：</td>
			<td><?php echo $_smarty_tpl->tpl_vars['newinfo']->value;?>
</td>
		</tr>
	</tbody>
</table>
</div>
</div>

<div class="panel panel-default">
<div class="panel-heading">测试号段</div>
<div class="panel-body">
<form class="form-inline">
 <input class="form-control" name="precode" placeholder="手机号码前7个数字"> <button rel="checkup" type="button" class='btn btn-info mkpre'>测试</button> <div id="preres"></div>
</form>
 
</div>
</div>

<blockquote>
    <p>
        说明提示：
    </p>
	<small>1、自定义号段，具有新增，或纠错现有现存号段不足的情况；</small>
	<small>2、同一号段重复操作，将以最后一次为准；</small>
	<small class="text-danger"><strong>3、删除之后，以后导入的号码都无法取得该号段的运属情况，请慎用；</strong></small>
	<small class="text-danger"><strong>4、对号段新增、修改、删除的操作，只对以后导入的号码起作用，对之前导入的，请到《批量操作》->《批量修改运属》中处理。</strong></small>
</blockquote>

<div class="panel panel-default">
<div class="panel-heading">我的自定义号段 (PS:自定义号段，具有新增，或纠错现有现存号段不足的情况；同一号段重复操作，将以最后一次为准。)</div>
<div class="panel-body">


<form class="form-inline">
<input type="text" name="precode" autocomplete="off" class="form-control" placeholder="号码前7位数字">
 <select id="company" class="form-control" >
                <option value="">请选择运营商</option>
                <option value="移动">移动</option>
                <option value="联通">联通</option>
                <option value="电信">电信</option>
                <option value="虚商">虚商</option>
 </select>
<select class="form-control"  name="province" id="newpro"><option value="">请选择省份</option></select>
<select class="form-control"  name="city" id="newcity"><option value="">请选择城市</option></select>
<button rel="addsave" type="button" class='btn btn-info mkpre'>确认</button>
</form>
</div>
</div>



<table class="table table-bordered">
	<thead>
		<tr>
			<th>号段</th>
			<th>运营商</th>
			<th>省份</th>
			<th>城市</th>
			<td></td>
		</tr>
	</thead>
	<tbody>
	<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['cus_precode']->value, 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>
		<tr id="listpre<?php echo $_smarty_tpl->tpl_vars['newview']->value['precode'];?>
">
			<td><?php echo $_smarty_tpl->tpl_vars['newview']->value['precode'];?>
</td>
			<td><?php echo $_smarty_tpl->tpl_vars['newview']->value['company'];?>
</td>
			<td><?php echo $_smarty_tpl->tpl_vars['newview']->value['province'];?>
</td>
			<td><?php echo $_smarty_tpl->tpl_vars['newview']->value['city'];?>
</td>
			<td><input name="precode" value="<?php echo $_smarty_tpl->tpl_vars['newview']->value['precode'];?>
" type="hidden" /><a class="mkpre" rel="delpre" href="javascript:;;"><i class="fa fa-trash" aria-hidden="true"></i> 删除</a></td>
		</tr>
	<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>

	
	</tbody>
</table>



<?php echo '<script'; ?>
 language="javascript">
$(".mkpre").click(function(){
 rel=$(this).attr("rel");
 d = {};
 if(rel=='checkup') $("#preres").empty();
 if(rel=='addsave'){
   d["company"]=$("#company").val();
   d["province"]=$("#newpro").val();
   d["city"]=$("#newcity").val();
 }
 if(rel=='delpre'){
  var r=confirm("删除之后，以后导入的号码都无法取得该号段的运属情况，确定要删除吗？");
  if (r==true){}else {return;}
 }
 precode=$(this).siblings("input[name='precode']").val();
 d["mymod"]=rel;
 d["precode"]=precode;
 $.ajax({
 type: "POST",
 url: "mobile.php?act=precode",
 dataType: "html",
 data: d,
 async: false,
 success: function (data) {
   if(rel=='checkup') $("#preres").html(data);
   if(rel=='addsave') {alert(data);if(data=='操作成功'){location.reload();}}
   if(rel=='delpre'){
    alert(data);
	$("#listpre"+precode).fadeOut();
    $("#listpre"+precode).fadeOut("slow");
    $("#listpre"+precode).fadeOut(3000);
   }
 },
 error: function () { alert("Error"); }
 });
});


$().ready(function() {
<?php $_smarty_tpl->_subTemplateRender("file:bootscity.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

});


<?php echo '</script'; ?>
>
<?php }?>

<?php if ($_smarty_tpl->tpl_vars['act']->value == "apilist") {?>
<link rel="stylesheet" href="/3party/css/vendor.css"  media="all">
<link rel="stylesheet" href="/3party/css/layui.css"  media="all">
<div class="layui-row">
<div class="layui-col-md12">
        <div class="layui-card">
          <div class="layui-card-header"><span class="pull-right">
		    <button type="button" class=" startbtn btn btn-primary" onclick="startyun('juhe')">聚合运算</button>
			<button type="button" class=" startbtn btn btn-primary disabled" onclick="startyun('aliyun')">阿里云运算</button>
			<button type="button" class=" startbtn btn btn-primary" onclick="startyun('szhc')">深圳华辰运算</button>
		  </span>正在计算运营商及城市属性</div>
          <div class="layui-card-body">

              <div class="layui-progress layui-progress-big" lay-filter="component-progress-demo">
                <div id="apilistpro" class="layui-progress-bar layui-bg-red" lay-percent="0%"><span class="layui-progress-text">0%</span></div>
              </div>
			  <button id="getprocess" class="hide">process</button>
               完成进度：<span id="getnum"></span>
              
            
          </div>
        </div>
</div>
</div>
<?php }?>


<?php if ($_smarty_tpl->tpl_vars['act']->value == "supplyin") {?>
<div class="panel panel-default">
<div class="panel-heading">供应商刷新</div>
<div class="panel-body">
<input id="getdup" type="button" value="供应商数据入库" class="btn btn-primary col-lg-1"  /> <span class="text-danger" id="result"></span> (执行过程不要关闭浏览器)
<div class="clearfix"></div>

<Br />
<table style="" width="100%" border="1" cellspacing="10" cellpadding="10">
					<thead>
						<tr>
<th width="50" style="text-align:center;">供应商</th>
<th width="70" style="text-align:center;">目前号码数</th>
<th width="70" style="text-align:center;">备注</th>
</tr>
<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['pet']->value, 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>
<tr>
 <td><?php echo $_smarty_tpl->tpl_vars['newview']->value['supply'];?>
</td>
 <td><?php echo $_smarty_tpl->tpl_vars['newview']->value['count'];?>
</td>
 <td><span id="rek<?php echo $_smarty_tpl->tpl_vars['newview']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['newview']->value['remark'];?>
</span> <i class="fa fa-pencil" aria-hidden="true" style="cursor:pointer" onclick="modi('<?php echo $_smarty_tpl->tpl_vars['newview']->value['id'];?>
');"></i></td>
</tr>
<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
			</thead>
					<tbody>
 				
</tbody>
				</table>
<div class="clearfix"></div>
				
				
				
</div>
</div>
<?php echo '<script'; ?>
 language="javascript">

modi = function (id){
 var remark=$("#rek"+id).html();
 var name=prompt("请输入备注",remark);
if(name!=null){
 $.ajax({
 type: "POST",
 url: "mobile.php?act=supplyin",
 dataType: "html",
 data:{id:id,remark:name},
 async: false,
 success: function (data) {
   $("#rek"+id).html(name);
 },
 error: function () { alert("Error"); }
 });
}
 

 
 
    
}

$("#getdup").click(function(){
 that=this;
 $("#result").html('正在执行，请耐心等待(成功后将自动刷新此页面)...... ');
 $.ajax({
 type: "POST",
 url: "mobile.php?act=supplyin",
 dataType: "html",
 data:{1:1},
 async: false,
 success: function (data) {
   $("#result").html(data);
   location.reload();
 },
 error: function () { alert("Error"); }
 });
});

<?php echo '</script'; ?>
>
<?php }?>



<?php if ($_smarty_tpl->tpl_vars['act']->value == "deldup") {?>
<div class="panel panel-default">
<div class="panel-heading">号码去重</div>
<div class="panel-body">
<input id="getdup" type="button" value="查询重复号码" class="btn btn-primary col-lg-1"  /> <span class="text-danger" id="result"></span> (执行过程不要关闭浏览器)

<div class="clearfix"></div>
<br />
<?php if ($_smarty_tpl->tpl_vars['talcount']->value == 0) {?>
<a href="mobile.php?act=deldup&mod=process"  class="btn btn-primary col-lg-1 deldupme"  />删除重复号码</a> 
<?php } else { ?>
<a href="javascript:;;"  class="btn btn-primary col-lg-1" disabled="disabled" />任务执行中，请稍候...</a>
<?php }?>
(相同号码只保留价格最低的，执行过程若页面出错，后台将会持续运行。PS:执行记录未出现此次记录时，不要重复点击此按钮)

<?php if ($_smarty_tpl->tpl_vars['talcount']->value && $_smarty_tpl->tpl_vars['candel']->value) {?><Br /><Br />此任务执行已超过一天时间，可能已成无效任务，请点 <a href="mobile.php?act=deldup&mod=repear"  class="btn btn-danger" />这里</a> ，进行快速修复。<?php }?>

	
</div>
</div>
<h3>执行历史</h3>
<table class="table table-bordered">
      <thead>
        <tr>
          <th>#</th>
          <th>开始执行时间</th>
        </tr>
      </thead>
      <tbody>
<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['history_list']->value, 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>
        <tr>
          <th scope="row"><?php echo $_smarty_tpl->tpl_vars['newview']->value['id'];?>
</th>
          <td><?php if ($_smarty_tpl->tpl_vars['newview']->value['endtime']) {
echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['newview']->value['endtime'],'%Y-%m-%d %H:%M:%S');
} else { ?>正在执行中，已执行 <strong><span class="text-danger"><?php echo $_smarty_tpl->tpl_vars['usertime']->value;?>
</span></strong> 秒，请继续等待。<?php }?></td>
        </tr>
<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>



      </tbody>
    </table>
<?php echo '<script'; ?>
 language="javascript">

$(".deldupme").click(function(e){
that=this;
e.preventDefault();
 $.ajax({
 type: "POST",
 timeout: 3000,
 url: $(this).attr("href"),
 beforeSend: function(XMLHttpRequest) {
  $(that).prepend('<i class="fa fa-spin fa-spinner" aria-hidden="true"></i> ');
  $(that).attr("disabled","disabled");
 }
 ,complete: function() {
  alert("已经提交服务器，进行事务处理，请10-20分钟后，上后台此处查看处理状态。");
 }
 });
});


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
"><?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['records_list']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['orgfile'],'.csv','');?>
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
<link rel="stylesheet" href="/3party/css/vendor.css"  media="all">
<link rel="stylesheet" href="/3party/css/layui.css"  media="all">

<div class="panel panel-default">
<div class="panel-heading">批量导入号码</div>
<div class="panel-body">


<div class="layui-card layui-form" lay-filter="component-form-element">
<div class="layui-form-item">
            <label class="layui-form-label" style="width:auto;">上传模式</label>
            <div class="layui-input-block">
              <input type="radio" name="typei" value="0" title="全新上传" lay-filter="typei" checked>
              <input type="radio" name="typei" value="1" title="覆盖(单一供应商)上传" lay-filter="typei">
            </div>
</div>

<blockquote class="layui-elem-quote layui-quote-nm" id="typeinfo" style="font-size:12px;"></blockquote>
<div class="clearfix"></div>



<div class="layui-form-item typeobj hide">
            <label class="layui-form-label" style="width:auto;">覆盖对象</label>
            <div class="layui-input-block">
<select name="supname" lay-verify="required" lay-search lay-filter="getsupply">
                <option value="">带搜索的选择框</option>
<?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['pet']->value, 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>
                <option value="<?php echo $_smarty_tpl->tpl_vars['newview']->value['supply'];?>
"><?php echo $_smarty_tpl->tpl_vars['newview']->value['supply'];?>
</option><?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
</select>
            </div>
</div>



<div class="layui-form-item typeobj hide">
             <label class="layui-form-label" style="width:auto;">供应商数据包</label>
<div class="layui-input-block" id="orgfile"></div>
</div>			
			
<div class="clearfix"></div>

	
<button type="button" class="layui-btn" id="upcsv">
  <i class="layui-icon">&#xe67c;</i>上传CSV文件
</button>
<i id="loadicon" class="hide layui-icon layui-icon-loading layui-icon layui-anim layui-anim-rotate layui-anim-loop"></i> <span id="fincsv"></span>

<div class="clearfix"></div>

<br />
</div>


<figure class="highlight"><pre>
<span class="text-danger"><strong>说明：注意事项（请严格遵照以下要求，否则将会导入失败）：</strong><br /></span><br />(1)一行只能输入一个号码,手机号码必为11位,固话只能是7至8位且不得含有区号<br />(2)"手机号码"、"价格" &nbsp;为必填项，其它为选填项&nbsp;<br />(3)内含话费、价格、底价只能用整数，价格面议的填0<br />(4)只支持Excel文件(.csv)&nbsp;<br />(5)Excel文件中的工作表名必须是默认的"Sheet1"，列名必须严格按照样例文件<br />(6)每次导入的号码最好不超出1万个，如有更多可分多次导入<br />(7)运营商、省份、城市可留空。如填下：运营商只接受 <strong>移动、联通、电信、虚商</strong> 此四项之一；省份只需要写名称，如广东(不要写广东省)，城市只需要写名称，如广州(不要写广州市)。(PS：四大直辖市，只需要在省份上写名称，如北京，城市列留空即可)。
<span class="text-danger"><strong>(8)重要：导入过程中，请不要关闭浏览器</strong></span><br />范例：<a href="example.csv" target="_blank" class="red">请点击此处下载范例文件进行号码录入</a></pre></figure>		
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

<div class="layui-tab" style="margin: 30px 0;" lay-filter="tag">
        <ul class="layui-tab-title">
          <li class="layui-this">批量改价</li>
          <li>批量修改供应商</li>
          <li>批量删除</li>
		  <li lay-id="promod">批量修改运属</li>
        </ul>
        <div class="layui-tab-content">
          
          <div class="layui-tab-item  layui-show">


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
		  
		  
		  
		  <div class="layui-tab-item">

<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">精准删除：</label>
<div class="col-sm-9 col-xs-12">
<textarea id="spemobile" style="height:150px;" name="spemobile" class="form-control" cols="60" placeholder="一行一个号码，如此处有指定，系统会自动忽略上述条件"></textarea>
<span class="help-block"></span>
</div>
</div>
<div class="form-group">
<input id="supplydel" type="submit" name="submit" value="确认删除 (不再确认，请谨慎使用该功能)" class="btn btn-primary col-lg-1 subajax" />
</div>



		  </div>
		  
<div class="layui-tab-item">





<div class="form-group" id="account">
<label class="col-xs-12 col-sm-2 control-label">运营商及属地：</label>
<div class="col-sm-2 col-xs-12"><input type="text" id="precode_pro" autocomplete="off" class="layui-input" placeholder="号码前7位数字"></div>
<div class="col-sm-2 col-xs-12">
<select id="newcompany" class="form-control" >
                <option value="">请选择</option>
  
                <option value="移动">移动</option>
  
                <option value="联通">联通</option>
  
        <option value="电信">电信</option>
  
        <option value="虚商">虚商</option>
 </select>
</div>
<div class="col-sm-2 col-xs-12">
<select class="form-control"  name="newpro" id="newpro"><option value="">请选择</option></select>
</div>

<div class="col-sm-2 col-xs-12">
<select class="form-control"  name="newcity" id="newcity"><option value="">请选择</option></select>
</div>


<div class="col-sm-2 col-xs-12"><input id="modpro" type="submit" name="submit" value="确认" class="btn btn-primary col-lg-1 subajax" /></div>
</div>

<div class="clearfix"></div>
<Br /><div class="clearfix"></div>
<div class="form-group" id="account">
<div class="col-sm-2 col-xs-12 text-left pull-left">
<input type="submit" value="扫描没有标注运属的号码" class="btn btn-primary getcount" />
</div>
</div>
<div class="clearfix"></div><Br /><div class="clearfix"></div>


<div class="form-group" id="counthtml">

</div>
<div class="clearfix"></div>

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
<?php $_smarty_tpl->_subTemplateRender("file:bootscity.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>


  
  
 $(".getcount").click(function(){
        $.ajax({
	     type: "POST",
	     url: "mobile.php?act=getdata",
	     dataType: "html",
	     data:{mod:'modall',action:'getcount'},
	     async: false,
	     beforeSend:function(){
		 	 layer.load();	   
	     },
	     success: function (data) {
			 layer.msg('扫描完毕...');
			 $("#counthtml").html(data);
			 layer.closeAll('loading');
	     },
	     error: function () {layer.msg('操作失败，请重试');}
	    });
 });

 $(".subajax").click(function(){
  act=$(this).attr("id");
  if(act=='modcom' || act=='modpro'){
   modnum=1;
   field=new Object();
   field.mod="modall";
  }else{
   modnum=$("#modnum").html();
  }

  
  spemobile=$("#spemobile").val();
  if(spemobile){





var counter = 0; 

var shuzu=spemobile.split("\n");
for(i=0; i<shuzu.length; i++){
if(shuzu[i].trim()!="")
counter +=1;
}

if(counter==0){
 alert("未填写任何号码");return;
}

var r=confirm("您确定要删除"+counter+"个号码吗?");
if (r==true){}else {return;}





	

      $.ajax({
	     type: "POST",
	     url: "mobile.php?act=getdata",
	     dataType: "html",
	     data:{mod:'modall',action:act,spemobile:spemobile},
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
		
		
		
		
  }else if(modnum>0){
      field.action=act;
	  field.price=$("#price").val();
	  field.PriceOperator=$("#PriceOperator").val();
	  field.supplytext=$("#supplytext").val();
	  field.newpro=$("#newpro").val();
	  field.newcity=$("#newcity").val();
	  field.newcompany=$("#newcompany").val();
	  field.precode_pro=$("#precode_pro").val();
      field.precode_com=$("#precode_com").val();

		
		
		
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
		  if(data){
		    layer.msg(data);
		  }else{
		    layer.msg('批量操作成功...');
		  }
			 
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

<blockquote class="layui-elem-quote" style="text-align: center;">号码库共有 <span style="font-size:1.6em;" class="layui-text-red"><strong><?php echo $_smarty_tpl->tpl_vars['total']->value;?>
</strong></span> 个号码 未知运属的号码： <span style="font-size:1.6em;" class="layui-text-red"><strong><?php echo $_smarty_tpl->tpl_vars['totaled']->value;?>
</strong></span> 条 <Br /><small>(每天凌晨系统自动更新一次数量)</small></blockquote>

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
				<button class="layui-btn layui-btn-sm" lay-event="recom">设置为特价</button>
				<button class="layui-btn layui-btn-sm" lay-event="norecom">取消特价</button>
				<a class="layui-btn layui-btn-sm" href="mobile.php?act=modall#tag=promod">查看未知运属</a>
              </div>
        <?php echo '</script'; ?>
>

        <?php echo '<script'; ?>
 type="text/html" id="yesnoTpl_2">
          {{#  if(d.isrecom==1){ }}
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



<div class="clearfix"></div>
<div class="form-group clearfix" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">其它属性：</label>
<div class="col-sm-2">
<select lay-ignore name="isrecom" class="form-control">
<option value="">选择特价</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['isrecom'] == "1") {?>selected="selected"<?php }?> value="1">是特价</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['isrecom'] == "0") {?>selected="selected"<?php }?> value="0">不是特价</option>
</select>
</div>
<div class="col-sm-2">
<select lay-ignore name="face" class="form-control">
<option value="">选择面议</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['face'] == "1") {?>selected="selected"<?php }?> value="1">是面议</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['face'] == "0") {?>selected="selected"<?php }?> value="0">不是面议</option>
</select>
</div>
<div class="col-sm-2">
<select lay-ignore name="contract" class="form-control">
<option value="">选择合约</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['contract'] == "1") {?>selected="selected"<?php }?> value="1">有合约</option>
<option <?php if ($_smarty_tpl->tpl_vars['edit']->value['contract'] == "0") {?>selected="selected"<?php }?> value="0">无合约</option>
</select>
</div>
<span class="help-block"></span>
</div>



<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">手机号码：</label>
<div class="col-sm-9 col-xs-12">
<?php if ($_smarty_tpl->tpl_vars['edit']->value) {?>
<input name="id" type="hidden" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['id'];?>
">
<input name="mobile" data-rule-required="true" disabled="disabled" data-msg-required="请输入手机号码" class="form-control" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['mobile'];?>
">
<span class="help-block">该号码上传于：<?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['edit']->value['addtime'],'%Y-%m-%d %H:%M:%S');?>
，上传编号：<?php echo $_smarty_tpl->tpl_vars['edit']->value['cid'];?>
 (文件：<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['edit']->value['orgfile'],'.csv','');?>
)</span>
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
<input name="price1" type="text" class="form-control" id="price1" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['price1'];?>
"  />
<span class="input-group-addon">元(售价)</span>
</div>
<span class="help-block">售价必填，(只能填整数，0代表面议)</span>
</div>
<div class="col-sm-6">
<div class="input-group">
<input name="price2" type="text" class="form-control" id="price2" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['price2'];?>
"  />
<span class="input-group-addon">元(底价)</span>
</div>
<span class="help-block">&nbsp;</span>
</div>
<div class="col-sm-6"><div class="input-group">
<input name="price3" type="text" class="form-control" id="price3" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['price3'];?>
"  />
<span class="input-group-addon">元(内含话费)</span>
</div></div>

</div>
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



 <?php if ($_smarty_tpl->tpl_vars['groupid']->value == 1) {?>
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
<?php if (!$_smarty_tpl->tpl_vars['edit']->value) {?><input name="supply" type="text" class="form-control" id="supply" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['supply'];?>
" data-rule-required="true" data-msg-required="请填写对应的供应商" /><?php } else {
echo $_smarty_tpl->tpl_vars['edit']->value['supply'];?>

<?php if ($_smarty_tpl->tpl_vars['edit']->value['remark']) {?> (备注：<?php echo $_smarty_tpl->tpl_vars['edit']->value['remark'];?>
)<?php }
}?>
<span class="help-block"></span>
</div>
</div>
<div class="clearfix"></div>

<div class="form-group" id="account">
<label class="col-xs-12 col-sm-3 col-md-2 control-label">批号：</label>
<div class="col-sm-9 col-xs-12">
<input name="batch" type="text" class="form-control" id="batch" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['batch'];?>
" />
<span class="help-block"></span>
</div>
</div>
<?php }?>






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
<?php if ($_smarty_tpl->tpl_vars['groupid']->value != 1) {?>forbimult=false;<?php } else { ?>forbimult=false;<?php }?>
  layui.config({
    base: '/3party/modules/' //静态资源所在路径
  }).extend({
    index: 'lib/index' //主入口模块
  }).use(['form', 'table', 'layarea', 'contlist','laydate','element','upload'], function(){
    var $ = layui.jquery
	,flow = layui.flow
    ,form = layui.form
    ,table = layui.table
	,layarea = layui.layarea
	,element = layui.element
	,laydate = layui.laydate
	,upload = layui.upload;
	
	
//Hash地址的定位
var layid = location.hash.replace(/^#tag=/, '');
element.tabChange('tag', layid);
//Tips


defaultips="<strong>[全新上传]</strong> 温馨提示：<Br>1、对于同一个号码，同一个供应商，将会替换成EXCLE内的列数据(如售价、介绍、套餐等)；<br>2、未出现在数据库的号码，将以新记录的形式追加到数据库中；<br>3、全新上传后，需要到<span class='text-danger'><strong>供应商刷新</strong></span>刷新一下，才会出现在<span class='text-danger'><strong>覆盖对象</strong></span>中出现。";

form.on('radio(typei)', function(data){

 if(data.value==0){
  $("#typeinfo").html(defaultips);
  $(".typeobj").addClass('hide');
 }
 if(data.value==1){
  $("#typeinfo").html("<strong>[覆盖上传]</strong> 温馨提示：<br>1、对于同一个号码，同一个供应商，将会替换成EXCLE内的列数据(如售价、介绍、套餐等)；<br>2、未出现在数据库的号码，将以新记录的形式追加到数据库中；<Br>3、针对被选择的供应商及数据包，数据存在，<span class='text-danger'><strong>但EXCLE不存在的号码，将会被删除；</strong></span><br>4、此模式下，<span class='text-danger'><strong>请仔细查看，EXCLE表内供应商列数据，必须与选择的供应商相同！</strong></span>不相同的部分号码，将以普通插入方式导入数据库。");
  $(".typeobj").removeClass('hide');
 }
});  

$(function() {
  $("#typeinfo").html(defaultips);
});


form.on('select(getsupply)', function(data){
  $.ajax({
    type: "POST",
    url: "mobile.php?act=excle",
    dataType: "JSON",
	data:{supply:data.value},
    async: false,
        beforeSend: function(XMLHttpRequest, textStatus) {
		    $("#orgfile").empty();
		},
        success: function (data) {
            $.each(data, function (i, item) {
			  $("#orgfile").append('<input type="checkbox" name="csvid" value="'+item.id+'" title="'+item.orgfile+' '+item.addtime+'" lay-skin="primary">');
			});
			form.render('checkbox');
        }, 

   
  });


});



<?php if ($_smarty_tpl->tpl_vars['act']->value == "areacount") {?>
table.render({
      elem: '#test-table-simple'
      ,url: 'mobile.php?act=areacount&getdata=1'
      ,cellMinWidth: 80 //全局定义常规单元格的最小宽度，layui 2.2.1 新增
	  ,page: true
	  ,limit: 20
      ,cols: [[
        {field:'area', title: '地区名称',templet:"#areaTmp"}
        ,{field:'count', width:180, title: '统计数量', sort: true}
		,{title:"操作",width:100,align:"center",fixed:"right",toolbar:"#table-content-list",fixed: 'right'}
      ]]
	  
    });

table.on("tool(test-table-simple)",function(e){
var p=e.data;e.data;																																																																																																			
if("viewcity"===e.event){


$.ajax({
 type: "POST",
 url: "mobile.php?act=areacount&getdata=1&area="+p.area,
 dataType: "HTML",
 async: false,
 success: function (res) {
   icontent=res;
 }
});





 layer.open({
  type: 1,
  title: p.area+'-查看市级数据',
  shadeClose: true,
  shade: 0.8,
  area: ['70%', '90%'],
  content: icontent //iframe的url
});
}
});
	
<?php }?>
	
	
function jumpto(){
 location.href='mobile.php?act=list';
}


function postcsv(file,id,offset,typei,supname,csvid){

$.ajax({
 type: "POST",
 url: "mobile.php?act=excle",
 dataType: "JSON",
 async: true,
 data:{filename: file,id:id,offset:offset,typei,supname,csvid},
 success: function (res) {
  if(res.code==0){
    numed=numed+res.data.x;
    $("#fincsv").html("数据导入进度："+numed+" / "+lines);
    setTimeout(function(){postcsv(res.data.src,res.data.id,res.data.offset,res.data.typei,res.data.supname,res.data.csvid)}, 1000);
  }else{
    $("#loadicon").addClass("hide");
	$("#upcsv").removeClass("layui-btn-disabled");
	$("#upcsv").removeAttr("disabled");
    $("#fincsv").append(" <b>，数据导入已经完成！</b>");
	setTimeout(function(){jumpto()}, 3000);
  }
 },
 error: function () {
 setTimeout(function(){postcsv(res.data.src,res.data.id,res.data.offset,res.data.typei,res.data.supname,res.data.csvid)}, 1000);
 }
});
}




//创建一个上传组件
upload.render({
  elem: '#upcsv'
  ,url: '?act=excle'
  ,method: 'post'
  ,data:{
    typei: function(){
    return $('input[name="typei"]').filter(':checked').val();
    },
	supname: function(){
    return $('select[name="supname"]').val();
    },
	csvid: function(){
	        str="";
    		$("input[name='csvid']:checked").each(function (index, item) {
	    	 if ($("input[name='csvid']:checked").length-1==index) {
         	    	    str += $(this).val();
	    	 } else {
          	    	    str += $(this).val() + ",";
	    	 }
		    });
			return str;
    }
  }

  
  ,done: function(res, index, upload){ //上传后的回调
    layer.msg('上传成功，正在分批导入数据，请勿关闭浏览器...');
    layer.closeAll('loading');
	lines=res.data.lines;
    $("#fincsv").html("数据导入进度："+numed+" / "+lines);
	$("#loadicon").removeClass("hide");
	$("#upcsv").addClass("layui-btn-disabled");
	$("#upcsv").attr("disabled","disabled");
	setTimeout(function(){postcsv(res.data.src,res.data.id,3,res.data.typei,res.data.supname,res.data.csvid)}, 1000);
  }
  
  ,before: function(obj){ //obj参数包含的信息，跟 choose回调完全一致，可参见上文。
        str="";
        typei=$('input[name="typei"]').filter(':checked').val();
		supname=$('select[name="supname"]').val();
		$("input[name='csvid']:checked").each(function (index, item) {
	    	 if ($("input[name='csvid']:checked").length-1==index) {
         	    	    str += $(this).val();
	    	 } else {
          	    	    str += $(this).val() + ",";
	    	 }
			 
		});
		
		if(typei==1){
		 if(supname==''){alert("请先选择覆盖对象");return false;}
		 if(str==''){alert("请勾选供应商数据包");return false;}
		}
    numed=0;

  layer.msg('上传中 <span></span>', {
    icon: 16
    ,shade: 0.01
	,time: 0
  }); 
   }
   
  ,progress: function(n){
                var percent = n + '%';
               $(".layui-layer-content").children("span").html(" ("+percent+")");
  }		
  ,error: function(index, upload){
    layer.msg('上传失败...');
    layer.closeAll('loading');
  }
  ,accept: 'file' //允许上传的文件类型
  ,exts: 'csv'
  ,size: 5120000 //最大允许上传的文件大小
})








element.render('progress');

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
<?php if ($_smarty_tpl->tpl_vars['act']->value == "priceset") {?>
table.render({
      elem: '#test-table-cellEdit'
      ,url: 'mobile.php?act=priceget'
      ,cols: [[
        {field:'pricemin', title:'价格最小值', width:180,  edit: 'text'}
		,{field:'pricemax', title:'到价格最高值', width:180,  edit: 'text'}
        ,{field:'addprice', title:'加价幅度', edit: 'text',}
        ,{field:'agentprice', title:'代理商加价区间', edit: 'text',}
        ,{field:'id', title:'', toolbar:"#priceadd"}
      ]]
	  ,page: true
})

$("input[name='setadd']").click(function(){
  value=(this.checked ? '1' : '0');
  $.ajax({
	     type: "POST",
	     url: "mobile.php?act=setadd",
	     dataType: "JSON",
	     data: { "setadd": value},
	     async: false,
	     beforeSend:function(){
		 	 layer.load();	   
	     },
	     success: function (data) {
		  layer.closeAll('loading');
		  layer.msg(data.msg);
	     },
	     error: function () {layer.msg('操作失败，请重试');}
	    });
		
		
});

	
	
	
    //监听单元格编辑
//    table.on('edit(test-table-cellEdit)', function(obj){
//      var value = obj.value //得到修改后的值
//      ,data = obj.data //得到所在行所有键值
//      ,field = obj.field; //得到字段
//	  obj = {};
//	  obj["id"]=data.id;
//	  obj["field"]=field;
//	  obj["value"]=value;
//	  $.ajax({
//	     type: "POST",
//	     url: "mobile.php?act=priceset",
//	     dataType: "JSON",
//	     data: obj,
//	     async: false,
//	     beforeSend:function(){
//		 	 layer.load();	   
//	     },
//	     success: function (data) {
//		  layer.msg(data.msg);
//		  layer.closeAll('loading');
//	     },
//	     error: function () {layer.msg('操作失败，请重试');}
//	    });
//    });
	


//监听工具条
    table.on('tool(test-table-cellEdit)', function(obj){
      var data = obj.data;
          d = {};
          d["id"]=data.id;
		  d["pricemin"]=data.pricemin;
		  d["pricemax"]=data.pricemax;
		  d["addprice"]=data.addprice;
		  d["agentprice"]=data.agentprice;
		  d["model"]=obj.event;
		  
      if(obj.event === 'add'){
		$.ajax({
	     type: "POST",
	     url: "mobile.php?act=priceset",
	     dataType: "JSON",
	     data: d,
	     async: false,
	     beforeSend:function(){
		 	 layer.load();	   
	     },
	     success: function (data) {
		  layer.closeAll('loading');
		  if(data.code==1){
		   layer.msg(data.msg);
		  }else{
		   table.reload('test-table-cellEdit', {page: {curr: 1}});
		  }
		  
          
	     },
	     error: function () {layer.msg('操作失败，请重试');}
	    });
		
	  } else if(obj.event === 'edit'){
$.ajax({
	     type: "POST",
	     url: "mobile.php?act=priceset",
	     dataType: "JSON",
	     data: d,
	     async: false,
	     beforeSend:function(){
		 	 layer.load();	   
	     },
	     success: function (data) {
		  layer.closeAll('loading');
		  if(data.code==1){
		   layer.msg(data.msg);
		  }else{
		   table.reload('test-table-cellEdit', {page: {curr: 1}});
		  }
		  
          
	     },
	     error: function () {layer.msg('操作失败，请重试');}
});
			
      } else if(obj.event === 'del'){
        layer.confirm('真的删除行么', function(index){

	  $.ajax({
	     type: "POST",
	     url: "mobile.php?act=priceset",
	     dataType: "JSON",
	     data: d,
	     async: false,
	     beforeSend:function(){
		 	 layer.load();	   
	     },
	     success: function (data) {
          obj.del();
          layer.closeAll('loading');
		  layer.msg(data.msg);
	     },
	     error: function () {layer.msg('操作失败，请重试');}
	    });
		
		
		

        });
      }
    });
	
	
		
	
<?php }?>
//触发事件

<?php if ($_smarty_tpl->tpl_vars['act']->value == "apilist") {?>

startyun = function (api){
 apimethod=api;
 $(".startbtn").attr("disabled","disabled");
 $('#getprocess').trigger("click");
}

total=<?php echo $_smarty_tpl->tpl_vars['total']->value;?>
;
strper=0;
num=0;

function getApilist(){
$.ajax({
 type: "POST",
 url: "mobile.php?act=apilist",
 dataType: "JSON",
 async: true,
 data:{1:1,api:apimethod},
 success: function (data) {
  if(data.i==0){
   layer.msg('已完成所有计算。');
   element.progress('component-progress-demo', '100%');$("#apilistpro").html('<span class="layui-progress-text">100%</span>');
   $("#getnum").html(total+" / "+total);
  }else{
   num=num+data.i;
   per=Math.floor((num/total)*100);
   element.progress('component-progress-demo', per+'%');$("#apilistpro").html('<span class="layui-progress-text">'+per+'%</span>');
   $("#getnum").html(num+" / "+total);
   $('#getprocess').trigger("click");
   }
 },
 error: function () { $('#getprocess').trigger("click");}
});
}
//getApilist();

$("#getprocess").click(function(){
 getApilist();
});
//$('#getprocess').trigger("click"); //020jt
<?php }?>
	
	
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
  str += "<option value='未知'>未知</option>";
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
