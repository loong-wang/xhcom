<?php
/* Smarty version 3.1.33, created on 2020-05-27 14:15:01
  from '/wwwroot/xuanhao.com/m/4/common/comjs.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5ece0565ac3131_28965046',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '0f71c32d885f3dead87031f069b2db376df92f87' => 
    array (
      0 => '/wwwroot/xuanhao.com/m/4/common/comjs.html',
      1 => 1588474744,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5ece0565ac3131_28965046 (Smarty_Internal_Template $_smarty_tpl) {
echo '<script'; ?>
 type="text/javascript">
    $(document).ready(function() {
		$("body").on("click",".down",function(e){
      
            e.stopPropagation();
            $(".con").removeClass("hides");
            $('body').css({ 
            "overflow-x":"hidden",
            "overflow-y":"hidden" 
});
        });
        $(document).click(function() {
            if (!$(".con").hasClass("hides")) {
                $(".con").addClass("hides");
            }
            $('body').css({ 
            "overflow-x":"auto",
            "overflow-y":"auto" 
});
        });
    });
    <?php echo '</script'; ?>
>
<?php echo '<script'; ?>
>
  $("body").on("click",".footer_l a p",function(){

 $(this).addClass('actives').parent().siblings().find("p").removeClass("actives")
});
<?php echo '</script'; ?>
><?php }
}
