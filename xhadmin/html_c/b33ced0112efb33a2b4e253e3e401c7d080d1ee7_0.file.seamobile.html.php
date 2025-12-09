<?php
/* Smarty version 3.1.33, created on 2020-06-16 11:24:06
  from '/wwwroot/xuanhao.com/xhadmin/seamobile.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ee83b56a37ba1_34045092',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b33ced0112efb33a2b4e253e3e401c7d080d1ee7' => 
    array (
      0 => '/wwwroot/xuanhao.com/xhadmin/seamobile.html',
      1 => 1592277845,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5ee83b56a37ba1_34045092 (Smarty_Internal_Template $_smarty_tpl) {
if ($_smarty_tpl->tpl_vars['html']->value == "script") {?>

<?php echo '<script'; ?>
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

<div>

    <form class="layui-form" action="" lay-filter="component-form-element" onsubmit="return false;">

        <div class="layui-form layui-card-header layuiadmin-card-header-auto">

      

  <div class="layui-form-item">



           <!-- 运营商 -->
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

 
        <!-- 归属地 -->
        <div class="layui-inline" id="area-picker">

          <div class="layui-form-label">归属地</div>

          <div class="layui-input-inline"  style="width: 100px;">

    

    

    <select class="layui-input" name="province" id="Province" lay-filter="Province"><option value="">请选择</option></select>

  

  

          </div>

          <div class="layui-input-inline" style="width: 100px;">

    

    <select class="layui-input" name="city" id="City" lay-filter="City"><option value="">请选择</option></select>

  

          </div>

  </div>

                <!-- 规律 -->
                <div class="layui-inline">

                  <label class="layui-form-label">规律</label>
    
                  <div class="layui-input-inline" >
    
    <select class="layui-input" name="partten">
    
    <option value="0">请选择</option>
    
    <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['partten_list']->value, 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>
    
    <option value="<?php echo $_smarty_tpl->tpl_vars['newview']->value['key'];?>
"><?php echo $_smarty_tpl->tpl_vars['newview']->value['value'];?>
</option>
    
    <?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
    
    </select>
    
    
    
    
    
    
    
        </div>
    
                 
    
             </div>
    
    
                <!-- 供应商 -->
<?php if ($_smarty_tpl->tpl_vars['groupid']->value == 1) {?>
<div class="layui-inline">
              <label class="layui-form-label">供应商</label>
         <div class="layui-input-inline" style="width: 204px">
           <select class="layui-input" name="supplysum">
    
           <option value="">请选择</option>
    
         <?php if ($_smarty_tpl->tpl_vars['pet']->value) {?>
    
         <?php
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
<?php }?>

<div class="layui-inline">
              <label class="layui-form-label" style="width:auto;">生日号码</label>
         <div class="layui-input-inline">
<select class="layui-input" name="sr">
           <option value="">请选择</option>
         <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['sratt']->value, 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>
    
           <option value="<?php echo $_smarty_tpl->tpl_vars['newview']->value['srid'];?>
"><?php echo $_smarty_tpl->tpl_vars['newview']->value['srvalue'];?>
</option>
    
         <?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
</select>
             </div>
</div>


<div class="layui-inline">
              <label class="layui-form-label" style="width:auto;">情侣号码</label>
         <div class="layui-input-inline">
<select class="layui-input" name="ql">
           <option value="">请选择</option>
         <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['qlatt']->value, 'newview', false, NULL, 'foo', array (
));
if ($_from !== null) {
foreach ($_from as $_smarty_tpl->tpl_vars['newview']->value) {
?>
    
           <option value="<?php echo $_smarty_tpl->tpl_vars['newview']->value['qlid'];?>
"><?php echo $_smarty_tpl->tpl_vars['newview']->value['qlvalue'];?>
</option>
    
         <?php
}
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
</select>
             </div>
</div>




         <br>


         
              <!-- 发布日 -->
              <div class="layui-inline">

                <label class="layui-form-label">发布日</label>
  
                <div class="layui-input-inline" style="width: 224px; margin-right: 0;">
  
                 <input type="text" name="date" id="test-laydate-range-date" placeholder=" - " autocomplete="off" class="layui-input">
  
               </div>
  
              
  
           </div>
            <!-- 售价 -->
        <div class="layui-inline" style=" margin-right: 0;">

          <label class="layui-form-label">售价</label>

          <div class="layui-input-inline" style="width: 100px;">

           <input type="text" name="price1_min" placeholder="￥" autocomplete="off" class="layui-input">

         </div>

         <div class="layui-form-mid">-</div>

         <div class="layui-input-inline" style="width: 100px;">

           <input type="text" name="price1_max" placeholder="￥" autocomplete="off" class="layui-input">

         </div>

     </div>
	 
	 
	 
	 <div class="layui-inline" style=" margin-right: 0;">

          <label class="layui-form-label">特价号</label>

                      <div class="layui-input-inline" style="width: 100px;">
  
              <select name="isrecom">
  
                <option value="">不限</option>
  
                <option value="1">是</option>
  
                <option value="0">否</option>
  
             </select>
  
            </div>

     </div>
	 
	 
	 
            <!-- 底价 -->
      <div class="layui-inline" style=" margin-right: 0;">

    <label class="layui-form-label">底价</label>

    <div class="layui-input-inline" style="width: 100px;">

     <input type="text" name="price2_min" placeholder="￥" autocomplete="off" class="layui-input">

   </div>

   <div class="layui-form-mid">-</div>

   <div class="layui-input-inline" style="width: 100px;">

     <input type="text" name="price2_max" placeholder="￥" autocomplete="off" class="layui-input">

   </div>

    </div>
                <!-- 批号 -->
      <div class="layui-inline">

                  <label class="layui-form-label">批号</label>
        
                  <div class="layui-input-inline" style="width: 100px;">
        
                    <input type="" name="batch" autocomplete="off" class="layui-input">
        
                  </div>
        
          </div>
		  
		  
		  <div class="layui-inline" style=" margin-right: 0;">

          <label class="layui-form-label">合约号</label>

                      <div class="layui-input-inline" style="width: 100px;">
  
              <select name="contract">
  
                <option value="">不限</option>
  
                <option value="1">有合约</option>
  
                <option value="0">无合约</option>
  
             </select>
  
            </div>

     </div>
              <!-- 筛选号码 -->
              <div class="layui-inline">
                <button class="layui-btn" lay-submit lay-filter="LAY-user-front-search">筛选号码</button> <button type="reset" class="layui-btn layui-btn-primary">重置</button>
  
               </div>

        <!-- 供应商1 -->
		<?php if ($_smarty_tpl->tpl_vars['groupid']->value == 1) {?>
        <div class="layui-inline" style="margin-right: 0">

          <label class="layui-form-label">供应商</label>

          <div class="layui-input-inline" style="width: 219px;">

            <input type="" name="supply" autocomplete="off" class="layui-input">

          </div>

  </div>
  <?php }?>
        <!-- 模糊搜索 -->
        <div class="layui-inline" style="margin-right: 0">

          <label class="layui-form-label" style="width: 90px;">模糊搜索</label>

          <div class="layui-input-inline" style="width: 200px;"><input type="" name="keyword" autocomplete="off" class="layui-input"></div>

    <!-- <div class="layui-input-inline" style="width: 100px;"><input type="hidden" name="lastkey" value=""><input type="checkbox" name="lastkey" value="1" title="尾数" class="layui-input"></div> -->

  </div>

        <!-- 精准搜索 -->
        <div class="layui-inline" style="margin-right: 0" id="searchNum">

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





  


            

      

        

  

  

  <style>

  .layui-form-label

  {

    text-align: left; 

  }

  

  </style>

  

  

  

  

  

  

  

  

  

  

  

  

  

  

  

  

  

  

  

  

  

  

  

   

  

  

  

  

  

  

  

  

  

  

  

  

  

  

  

  

  

  

  

  

  

  

  

  </div>

  </div>

  </form>

</div>



<?php }
}
}
