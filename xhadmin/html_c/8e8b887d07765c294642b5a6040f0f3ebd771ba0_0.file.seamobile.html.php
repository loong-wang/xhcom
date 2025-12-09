<?php
/* Smarty version 3.1.33, created on 2019-07-09 11:18:28
  from '/file/wwwroot/gzjuteng.cn/adminc/seamobile.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d240784429c33_85127052',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '8e8b887d07765c294642b5a6040f0f3ebd771ba0' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/seamobile.html',
      1 => 1562642307,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5d240784429c33_85127052 (Smarty_Internal_Template $_smarty_tpl) {
if ($_smarty_tpl->tpl_vars['html']->value == "script") {
echo '<script'; ?>
 language="javascript">
$(function () {
$("#searchNum input").keyup(function(event){
            switch(event.which){
                case 8://back
                $(this).parent().prev().find("input").focus();break;
                case 37://left
                $(this).parent().prev().find("input").focus();break;
                case 39://right
                $(this).parent().next().find("input").focus();break;
                default:
                    var t=$(this).val();
                    var reg=/[\d]/g;
                    if (reg.test(t)){
                        $(this).parent().next().find("input").focus();
                        $("#txtKeyword").val('');
                    }
                    else{
                        t=t.replace(/[^\d]/g,'');
                        $(this).val(t);
                    }
                    break;
            }
});
 ProviceBind();
})
<?php echo '</script'; ?>
>
<?php } else { ?>
<form class="layui-form" action="" lay-filter="component-form-element" onsubmit="return false;">
      <div class="layui-form layui-card-header layuiadmin-card-header-auto">
	  
<div class="layui-form-item">

<div class="layui-inline" id="area-picker">
            <div class="layui-form-label">归属地</div>
            <div class="layui-input-inline"  style="width: 100px;">
			
			
			<select class="layui-input" name="province" id="Province" lay-filter="Province"><option value="">==请选择===</option></select>
  
  
            </div>
            <div class="layui-input-inline" style="width: 100px;">
			
			<select class="layui-input" name="city" id="City" lay-filter="City"><option value="">==请选择===</option></select>
  
            </div>
</div>


<div class="layui-inline">
            <label class="layui-form-label">运营商</label>
            <div class="layui-input-inline" style="width: 100px;">
              <select name="company">
                <option value="">不限</option>
                <option value="移动">移动</option>
                <option value="联通">联通</option>
				<option value="电信">电信</option>
				<option value="虚商">虚商</option>
                <option value='未知'>未知</option>
              </select>
            </div>
</div>


<div class="layui-inline">
     <label class="layui-form-label">售价</label>
     <div class="layui-input-inline" style="width: 100px;">
      <input type="text" name="price1_min" placeholder="￥" autocomplete="off" class="layui-input">
    </div>
    <div class="layui-form-mid">-</div>
    <div class="layui-input-inline" style="width: 100px;">
      <input type="text" name="price1_max" placeholder="￥" autocomplete="off" class="layui-input">
    </div>
</div>



<div class="layui-inline">
     <label class="layui-form-label">规律</label>
     <div class="layui-input-inline" style="width: 100px;">
        <select class="layui-input" name="partten_fix">
  <option value="0">规律位置</option>
  <option value="1">中间规律</option>
  <option value="2">尾数规律</option>
  </select>
    </div>
    <div class="layui-input-inline" style="width: 100px;">
      <select class="layui-input" name="partten">
    <option value="">规律</option>
    <option value="AAA">AAA</option>
	<option value="AAAA">AAAA</option>
	<option value="AAAAA">AAAAA</option>
	<option value="ABCD">ABCD</option>
	<option value="ABCDE">ABCDE</option>
	<option value="ABCDEF">ABCDEF</option>
	<option value="AABB">AABB</option>
	<option value="AABBCC">AABBCC</option>
	<option value="AAABBB">AAABBB</option>
	<option value="AAAABBBB">AAAABBBB</option>
	<option value="ABAB">ABAB</option>
	<option value="ABABAB">ABABAB</option>
	<option value="ABCABC">ABCABC</option>
	<option value="ABCDABCD">ABCDABCD</option>
	<option value="AAAAB">AAAAB</option>
	<option value="AA">AA</option>
	<option value="ABC">ABC</option>
	<option value="AABBB">AABBB</option>
	<option value="AABBBB">AABBBB</option>
	<option value="AAABBBB">AAABBBB</option>
	<option value="AABBBBB">AABBBBB</option>
	<option value="AABBCCCC">AABBCCCC</option>
	<option value="ABABCCCC">ABABCCCC</option>
	<option value="AAABBBCCC">AAABBBCCC</option>
	<option value="ABABCCC">ABABCCC</option>
	<option value="AABBCCC">AABBCCC</option>
	<option value="ABCDDD">ABCDDD</option>
	<option value="ABBBCDDD">ABBBCDDD</option>
	<option value="AABBCCDD">AABBCCDD</option>
	<option value="AAAAABB">AAAAABB</option>
	<option value="AAAABB">AAAABB</option>
	<option value="AAABAAAB">AAABAAAB</option>
	<option value="AAAAAAB">AAAAAAB</option>
	<option value="AAAAAB">AAAAAB</option>
	<option value="AAAB">AAAB</option>
	<option value="ABACADAE">ABACADAE</option>
	<option value="BACADAEA">BACADAEA</option>
	<option value="ABABABAB">ABABABAB</option>
  </select>
    </div>
</div>







<div class="layui-inline">
     <label class="layui-form-label" style="width:120px;">供应商列表</label>


<div class="layui-input-inline">


  <select class="layui-input" name="supplysum">
  <option value="">请选择</option>
<?php if ($_smarty_tpl->tpl_vars['pet']->value) {
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['pet']->value, 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>
  <option value="<?php echo $_smarty_tpl->tpl_vars['newview']->value['supply'];?>
">(<?php echo $_smarty_tpl->tpl_vars['newview']->value['count'];?>
) <?php echo $_smarty_tpl->tpl_vars['newview']->value['supply'];?>
</option>
<?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);
}?>
  </select>
  
  
    </div>
	

    
</div>


<div class="layui-inline">
            <label class="layui-form-label">供应商</label>
            <div class="layui-input-inline" style="width: 100px;">
              <input type="" name="supply" autocomplete="off" class="layui-input">
            </div>
</div>


<div class="layui-inline">
     <label class="layui-form-label">发布日</label>
     <div class="layui-input-inline">
      <input type="text" name="date" id="test-laydate-range-date" placeholder=" - " autocomplete="off" class="layui-input">
    </div>
   
</div>


 
 
<div class="layui-inline">
     <label class="layui-form-label">状态</label>


<div class="layui-input-inline" style="width: 100px;">


  <select class="layui-input" name="isrecom">
  <option value="">推荐状态</option>
  <option value="1">已推荐</option>
  <option value="0">未推荐</option>
  </select>
  
  
    </div>
	
	
     <div class="layui-input-inline" style="width: 100px;">
	 
	   <select class="layui-input" name="issale">
  <option value="">售出状态</option>
  <option value="1">已售出</option>
  <option value="0">未售出</option>
  </select>

    </div>
    
</div>

<div class="layui-inline">
            <label class="layui-form-label">批号</label>
            <div class="layui-input-inline" style="width: 100px;">
              <input type="" name="batch" autocomplete="off" class="layui-input">
            </div>
</div>


<div class="layui-inline">
     <label class="layui-form-label">底价</label>
     <div class="layui-input-inline" style="width: 100px;">
      <input type="text" name="price2_min" placeholder="￥" autocomplete="off" class="layui-input">
    </div>
    <div class="layui-form-mid">-</div>
    <div class="layui-input-inline" style="width: 100px;">
      <input type="text" name="price2_max" placeholder="￥" autocomplete="off" class="layui-input">
    </div>
</div>






<div class="layui-inline">
            <label class="layui-form-label">排除</label>
            <div class="layui-input-inline" style="width: 90px;"><input type="hidden" name="unfor" value=""><input type="checkbox" name="unfor" title="不含4" class="layui-input" value="1">
</div>
</div>



<div class="layui-inline">
            <label class="layui-form-label" style="width: 90px;">模糊搜索</label>
            <div class="layui-input-inline" style="width: 200px;"><input type="" name="keyword" autocomplete="off" class="layui-input"></div>
			<div class="layui-input-inline" style="width: 100px;"><input type="hidden" name="lastkey" value=""><input type="checkbox" name="lastkey" value="1" title="尾数" class="layui-input"></div>
</div>


<div class="layui-inline" id="searchNum">
<label class="layui-form-label" style="width:90px;">精准搜索</label>
<div class="layui-input-inline" style="width: 30px; text-align:center;"><input type="text" name="d1" autocomplete="off" class="layui-input layui-disabled" value="1"></div>
<div class="layui-input-inline" style="width: 30px; text-align:center;"><input type="text" name="d2" maxlength="1" autocomplete="off" class="layui-input" value=""></div>
<div class="layui-input-inline" style="width: 30px; text-align:center;"><input type="text" name="d3" maxlength="1" autocomplete="off" class="layui-input" value=""></div>
<div class="layui-input-inline" style="width: 30px; text-align:center;"><input type="text" name="d4" maxlength="1" autocomplete="off" class="layui-input" value=""></div>
<div class="layui-input-inline" style="width: 30px; text-align:center;"><input type="text" name="d5" maxlength="1" autocomplete="off" class="layui-input" value=""></div>
<div class="layui-input-inline" style="width: 30px; text-align:center;"><input type="text" name="d6" maxlength="1" autocomplete="off" class="layui-input" value=""></div>
<div class="layui-input-inline" style="width: 30px; text-align:center;"><input type="text" name="d7" maxlength="1" autocomplete="off" class="layui-input" value=""></div>
<div class="layui-input-inline" style="width: 30px; text-align:center;"><input type="text" name="d8" maxlength="1" autocomplete="off" class="layui-input" value=""></div>
<div class="layui-input-inline" style="width: 30px; text-align:center;"><input type="text" name="d9" maxlength="1" autocomplete="off" class="layui-input" value=""></div>
<div class="layui-input-inline" style="width: 30px; text-align:center;"><input type="text" name="d10" maxlength="1" autocomplete="off" class="layui-input" value=""></div>
<div class="layui-input-inline" style="width: 30px; text-align:center;"><input type="text" name="d11" maxlength="1" autocomplete="off" class="layui-input" value=""></div>
</div>

<div class="layui-inline">



 <button class="layui-btn" lay-submit lay-filter="LAY-user-front-search">筛选号码</button> <button type="reset" class="layui-btn layui-btn-primary">重置</button>
</div>

</div>
</div>
</form>
<?php }
}
}
