<?php
/* Smarty version 3.1.33, created on 2020-06-15 11:03:16
  from '/wwwroot/xuanhao.com/skins/default/m/4/main.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ee6e4f49e54b2_31275835',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '971e4885b190e664258a6f37ee234c796e6aade9' => 
    array (
      0 => '/wwwroot/xuanhao.com/skins/default/m/4/main.html',
      1 => 1592190196,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:m/4/common/script.html' => 1,
    'file:m/4/common/bottom.html' => 1,
  ),
),false)) {
function content_5ee6e4f49e54b2_31275835 (Smarty_Internal_Template $_smarty_tpl) {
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







<div class="Header">



<div class="nav-btn" style="width:10%; float:left;"><div class="ub-img1 ico_left"></div></div>



<?php echo $_smarty_tpl->tpl_vars['minfo']->value['title'];?>
<div class="nav-btn" style="width:10%; float:right;"></div>



</div>







<Br><Br><Br>




<?php if ($_smarty_tpl->tpl_vars['act']->value == 'list') {
if ($_smarty_tpl->tpl_vars['nextcat']->value) {?>
<div class="layui-col-md12">
        <div class="layui-card">
          <div class="layui-card-body">
            <div>
			
			
<table class="layui-table">

        <tbody>
<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['nextcat']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
          <tr>
            <td><a href="<?php echo $_smarty_tpl->tpl_vars['nextcat']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['route'];?>
"><?php echo $_smarty_tpl->tpl_vars['nextcat']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'];?>
</a></td>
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
</div>
<?php } else { ?>

<div class="layui-col-md12">
        <div class="layui-card">
          <div class="layui-card-body">
            <div>
			
<?php if ($_smarty_tpl->tpl_vars['minfo']->value['type'] == 'info') {
echo $_smarty_tpl->tpl_vars['minfo']->value['content'];?>

<?php } else { ?>


<table class="layui-table">

        <tbody>
<?php
$__section_loop_1_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['prolist']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_1_total = $__section_loop_1_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_1_total !== 0) {
for ($__section_loop_1_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_1_iteration <= $__section_loop_1_total; $__section_loop_1_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
          <tr>
            <td><a href="<?php echo $_smarty_tpl->tpl_vars['prolist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['myurl'];?>
"><?php echo $_smarty_tpl->tpl_vars['prolist']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'];?>
</a></td>
          </tr>
<?php
}
}
?>
        </tbody>
</table>
<?php }?>
            </div>
          </div>
        </div> 
</div>



<?php }
}?>


<?php if ($_smarty_tpl->tpl_vars['act']->value == 'page') {
echo $_smarty_tpl->tpl_vars['view']->value['content'];?>

<?php }?>

<?php $_smarty_tpl->_subTemplateRender("file:m/4/common/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>



</body>



</html>



<style>

body img{ max-width:100%;}

.dinggou_haoma

{

    background: url(../../../images/bg.png);

    background-size: 100%;

    text-align: center;

}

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

</style>


<!-- 获取屏幕宽度 -->
<?php echo '<script'; ?>
>

    window.onscroll = window.onresize = function(){
    var oDiv = document.getElementById("proClass1");
    var scrollTop = document.documentElement.scrollTop;//滚动条的垂直位置
    var w= document.documentElement.clientWidth || document.body.clientWidth; //获取屏幕宽度
    // console.log(scrollTop);
    console.log(w);
    
    if(scrollTop>= 280)
    {
      oDiv.style.position = 'fixed';
      oDiv.style.top ='40px';
      oDiv.style.width = '100%';  
      oDiv.style.backgroundColor = '#ffffff';
      oDiv.style.zIndex = '99999';
    }
    else
    {
      oDiv.style.position = '';
      oDiv.style.top ='';
      oDiv.style.width = '';  
      oDiv.style.backgroundColor = '';
      oDiv.style.zIndex = '';
    }
    
    if(w >= 768 && scrollTop>= 280)
    {
      oDiv.style.top ='96px';
    }
    }
    
    <?php echo '</script'; ?>
><?php }
}
