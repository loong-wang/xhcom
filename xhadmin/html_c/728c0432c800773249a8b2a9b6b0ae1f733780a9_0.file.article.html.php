<?php
/* Smarty version 3.1.33, created on 2019-07-03 15:32:14
  from '/file/wwwroot/gzjuteng.cn/adminc/weixin/skins/article.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5d1c59fe44a389_98516110',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '728c0432c800773249a8b2a9b6b0ae1f733780a9' => 
    array (
      0 => '/file/wwwroot/gzjuteng.cn/adminc/weixin/skins/article.html',
      1 => 1562055125,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:skins/default/script.html' => 1,
    'file:includefile.html' => 4,
    'file:skins/default/bottom.html' => 1,
  ),
),false)) {
function content_5d1c59fe44a389_98516110 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<HTML xmlns="http://www.w3.org/1999/xhtml">
<HEAD>
<META http-equiv=Content-Type content="text/html; charset=UTF-8">
<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<TITLE>巨腾信息科技有限公司管理平台</TITLE>
<?php $_smarty_tpl->_subTemplateRender("file:skins/default/script.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
echo '<script'; ?>
 language="javascript" src="../include/fckeditor/fckeditor.js"><?php echo '</script'; ?>
>
</HEAD>
<BODY BGCOLOR=#FFFFFF LEFTMARGIN=0 TOPMARGIN=0>

<div class="col-xs-12 col-lg-10">

<ul class="nav nav-tabs">
<li <?php if ($_smarty_tpl->tpl_vars['act']->value == "list" || $_smarty_tpl->tpl_vars['id']->value) {?>class="active"<?php }?>><a href="weixin.php?model=article&act=list">管理</a></li>
<li <?php if ($_smarty_tpl->tpl_vars['act']->value == "ctrl" && !$_smarty_tpl->tpl_vars['id']->value) {?>class="active"<?php }?>><a href="weixin.php?model=article&act=ctrl">添加</a></li>
</ul>


<?php echo '<script'; ?>
 language="javascript">
//输入框输入长度限制改进2，此方法绑定在input,textarea的onfocus事件上，参数分别人：this, maxlength,显示剩余字数的span的id.  
function fed_inputMaxLength(target,maxlength,counterId){  
    if($(target).attr('fed_max_length')==null){  
        $(target).attr('fed_max_length',maxlength);  
        var counter = $(target).siblings('.'+counterId).children('strong'); 
        if ($.support.msie) { //IE浏览器  
            $(target).unbind("propertychange").bind("propertychange", function(e) {  
                e.preventDefault();  
                textareaMaxProc1(target, maxlength);  
                counter.html(maxlength-$(target).val().length);  
            });  
            target.attachEvent("onpropertychange", function(e) {  
                //e.preventDefault();  
                textareaMaxProc1(target, maxlength);  
                counter.html(maxlength-$(target).val().length);  
            });  
            
        }else { //ff浏览器  
            target.addEventListener("input",function(e) {  
                e.preventDefault();  
                textareaMaxProc1(target, maxlength);  
                counter.html(maxlength-$(target).val().length);  
            },false);   
        }  
        $('target').unbind("keypress").bind("keypress", function(event) {  
            var code;  
            if(typeof event.charCode =="number" ){ //charCode只在keypress事件后才包含值，此时keyCode可能有值也可能没有，Ie没有charCode属性。  
                code = event.charCode;  
            }else{  
                code = event.keyCode;  
            }  
            if(code > 9 && !event.ctrlKey && $(target).val().length>=maxlength){  
                event.preventDefault();  
            }else if(event.ctrlKey && $(target).val().length>=maxlength && code==118){  
                event.preventDefault();  
            }  
        });  
    }  
}
function textareaMaxProc1(textArea, total){  
    var max;  
    max=total;  
    if($(textArea).val().length > max){  
        $(textArea).val($(textArea).val().substring(0,max));  
    }  
}  
<?php echo '</script'; ?>
>






















<TABLE WIDTH=98% BORDER=0 ALIGN=CENTER CELLPADDING=0 CELLSPACING=0>
<TR>
    <TD HEIGHT=6></TD>
  </TR>
</TABLE>


<div class="alert alert-danger">
注意事项：<BR />
1)：未发布的图文无法在公众号上展示，请务必发布；<br />
2)：新增或修改后，需要重新发布；<Br />
3)：大图片建议尺寸：900像素 * 500像素；小图片建议尺寸：200像素 * 200像素<br />
4)：同一个关键字在多个触发器存在时，以随机方式展示
</div>
<?php if ($_smarty_tpl->tpl_vars['act']->value == "ctrl") {?>




<div class="main">


<div id="formbody" class="hide">
<?php $_smarty_tpl->_subTemplateRender("file:includefile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</div>

<form id="weixinform" name="setupsave" method="post" action="weixin.php?model=article&act=control&media_id=<?php echo $_GET['media_id'];?>
&oldcount=<?php echo $_smarty_tpl->tpl_vars['i']->value;?>
" enctype="multipart/form-data">


<div class="form-group clearfix" id="account">
	<label class="col-xs-2 control-label">触发器：</label>
<div class="col-xs-10">
<input name="ctrler" type="text" class="form-control" id="ctrler" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['ctrler'];?>
" />
<input name="ctrlid" type="hidden" value="<?php echo $_smarty_tpl->tpl_vars['edit']->value['ctrlid'];?>
" />
<span class="help-block">当粉丝在公众号对话框中输入，则自动回复该条目内容，多个关键字请用,隔开</span>
</div>
</div>




<input id="delid" name="delid" type="hidden" value=""/>
		<div class="panel panel-default">
			<div class="panel-heading">图文管理</div>
<div class="tuweilistnew" style=" width:100%; background:none;">



<div class="menulist">

<?php
$__section_loop_0_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['article_view_array']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_0_total = $__section_loop_0_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_0_total !== 0) {
for ($__section_loop_0_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_0_iteration <= $__section_loop_0_total; $__section_loop_0_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
if ((isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null) == 0) {
$_smarty_tpl->_subTemplateRender("file:includefile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('title'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'],'pic'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['pic'],'only_pic'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['only_pic'],'include_id'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'],'writer'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['writer'],'urlmine'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['url'],'islink'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['islink'],'dirlink'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dirlink'],'bewrite'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['bewrite'],'content'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['content'],'title_num'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title_num'],'writer_num'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['writer_num'],'bewrite_num'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['bewrite_num']), 0, true);
} else {
$_smarty_tpl->_subTemplateRender("file:includefile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('hidecur'=>1,'title'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'],'pic'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['pic'],'only_pic'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['only_pic'],'include_id'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'],'writer'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['writer'],'urlmine'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['url'],'islink'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['islink'],'dirlink'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dirlink'],'bewrite'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['bewrite'],'content'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['content'],'title_num'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title_num'],'writer_num'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['writer_num'],'bewrite_num'=>$_smarty_tpl->tpl_vars['article_view_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['bewrite_num']), 0, true);
}?>

<?php }} else {
$_smarty_tpl->_subTemplateRender("file:includefile.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
}
?>

<div class="addmoder" id="noneborder"><a href="javascript:;;" class="addbut">+</a></div>

<div class="clearfix"></div>
<div class="form-group" style="margin-top:12px;">
<input type="submit" name="submit" value="提交图文" class="btn btn-primary" />
<input type="hidden" name="token" value="56fde7ce" />
<a href="javascript:history.go(-1)" class="btn btn-danger" role="button">返回</a>
</div>


</div>

</div>



</div>


</form>
</div>


<?php echo '<script'; ?>
 language="javascript">

function randomString(len) {
　　len = len || 32;
　　var $chars = 'ABCDEFGHJKMNPQRSTWXYZabcdefhijkmnprstwxyz2345678';    /****默认去掉了容易混淆的字符oOLl,9gq,Vv,Uu,I1****/
　　var maxPos = $chars.length;
　　var pwd = '';
　　for (i = 0; i < len; i++) {
　　　　pwd += $chars.charAt(Math.floor(Math.random() * maxPos));
　　}
　　return pwd;
}

function kdown(obj){
v=($(obj).val()=='')?"标题":$(obj).val();
$(obj).parents().filter("div.listone").children().children(".title").html(v);
}




function addgn(obj){
$(".menulist > .listone").attr("id","");
$(obj).attr("id","addgreen");
}


function upbut(obj){
    var p = $(obj).parent().parent().parent();
    var index = $(".menulist > .listone").index(p);
    if(index == 0){
        alert("已经在最上面");return;
    }
    else{
        $(".menulist > .listone").eq(index-1).before($(".menulist > .listone").eq(index));
    }
}


function downbut(obj){
    var p = $(obj).parent().parent().parent();
    var count = $(".menulist > .listone").length;
    var index = $(".menulist > .listone").index(p);
    if(index == (count-1)){
        alert("已经在最下面");return;
    }
    else{
        $(".menulist > .listone").eq(index+1).after($(".menulist > .listone").eq(index));
    }
}



function delbut(obj,evt,id){
    var p = $(obj).parent().parent().parent();
    var index = $(".menulist > .listone").index(p);
    if(index == 0){
        alert("最上面的图文，不能删除");return;
    }
    else{
		var result = confirm('确定删除此篇图文？');  
		if(result){}else{return;}
		addgn($(".menulist > .listone").eq(index-1));
		$(p).remove();
		
var e=(evt)?evt:window.event; //判断浏览器的类型，在基于ie内核的浏览器中的使用cancelBubble
if (window.event) {
e.cancelBubble=true;
} else {
//e.preventDefault(); //在基于firefox内核的浏览器中支持做法stopPropagation
e.stopPropagation();
}

if(id){
delid=$("#delid").val();
if(delid) {delid=delid+","+id;}else{delid=id;}
$("#delid").val(delid)
}
    }
}


$(".addbut").on("click",function(){
var p = $(this).parent().parent();
var count = $(".menulist > .listone").length;
if(count==8){
alert("最多是8个图文消息");
return false;
}
var con=$("#formbody").html();

$(".menulist > .listone").attr("id","");
var objNewDiv = $('<div></div>');
objNewDiv.html(con);
$(con).insertBefore($(this).parent());//将《b》插入到p元素前面

});



function loadEditor(obj) {
var editor;
var options = {
				    filterMode: false,
					resizeType : 2,
					urlType : 'absolute',
					hiddenName : 'cn_content',
					allowPreviewEmoticons : false,
					height : '260px',
					width : '100%',
					autoHeightMode : true,
					allowFileManager : true,
					allowImageUpload : true,
afterCreate:function() {this.sync();},
afterBlur:function(){this.sync();},
                         items : [
						'source','fontname', 'fontsize', '|', 'forecolor', 'hilitecolor', 'bold', 'italic', 'underline',
						'removeformat', '|', 'justifyleft', 'justifycenter', 'justifyright', 'insertorderedlist',
						'insertunorderedlist', '|', 'emoticons', 'image','multiimage','media', 'table','link','baidumap','insertfile']
};
editor = KindEditor.create(obj,options);
}



<?php echo '</script'; ?>
>

<?php echo '<script'; ?>
 type="text/javascript">

function initpic(obj){

var formData = new FormData();//构造空对象，下面用append 方法赋值。  
formData.append("policy", "");  
formData.append("signature", "");  
formData.append("upload_file0", $(obj)[0].files[0]);
        var mythis = $(obj);
        //发送数据
        $.ajax({
            url:'submit_form_process.php',
            type:'POST',
            data:formData,
            cache: false,
            contentType: false,        //不可缺参数
            processData: false,        //不可缺参数
            success:function(data){
              data = $(data).html();
              if(data.replace(/&lt;/g,'<').replace(/&gt;/g,'>')=='error'){
              alert("图片格式不正常，或图片大小超1M，请重试");
              return;
              }
                //第一个feedback数据直接append，其他的用before第1个（ .eq(0).before() ）放至最前面。
                //data.replace(/&lt;/g,'<').replace(/&gt;/g,'>') 转换html标签，否则图片无法显示。
				mythis.siblings('.feedback').empty();
                mythis.siblings('.feedback').append('<img src="../upload/system/'+data.replace(/&lt;/g,'<').replace(/&gt;/g,'>')+'">');
				mythis.siblings('.pic').val(data.replace(/&lt;/g,'<').replace(/&gt;/g,'>'));
				mythis.siblings('.btn').removeClass("hide");
                mythis.siblings('.loading').hide();    //加载成功移除加载图片
				mythis.parents().filter("div.listone").children().children("img").attr("src",'../upload/system/'+data.replace(/&lt;/g,'<').replace(/&gt;/g,'>')+'');
            },
			
            error:function(){
                alert('上传出错');
                mythis.siblings('.loading').hide();    //加载失败移除加载图片
            }
        });

}


function delthispic(obj){
$(obj).siblings(".feedback").empty();
$(obj).siblings(".pic").val('');
$(obj).addClass("hide");
$(obj).parents().filter("div.listone").children().children("img").attr("src",'images/defalut.jpg');
}


function countByteLength(str, cnCharByteLen) {
            var byteLen = 0;
            for (var i = 0; i < str.length; i++) {
                //alert（str.charAt（i））;
                if ((/[\x00-\xff]/g).test(str.charAt(i)))
                    byteLen += 1;
                else
                    byteLen += cnCharByteLen;
            }
            //alert(byteLen);
            return byteLen;
}

old_data=$("#weixinform").html();
		
$("#weixinform").submit(function(){
new_data=$("#weixinform").html();

//if(old_data==new_data){alert("表单无改化");return false;}
		
var p=0;
$.each($("#weixinform input[name='title[]']"), function(name,object){
if($(object).val()==''){
 alert("标题不能为空");
 p=1;
 addgn($(".menulist > .listone").eq(name));
 return false;
}
});
if(p==1) return false;


$.each($("#weixinform input[name='pic[]']"), function(name,object){
if($(object).val()==''){
 alert("图片必须上传");
 p=1;
 addgn($(".menulist > .listone").eq(name));
 return false;
}
});
if(p==1) return false;


$.each($("#weixinform textarea[name='content[]']"), function(name,object){
if($(object).val()==''){
 alert("内容必须上传");
 p=1;
 addgn($(".menulist > .listone").eq(name));
 return false;
}
});
if(p==1) return false;



$('input[type=submit]').addClass('disabled'); // Disables visually
$('input[type=submit]').val('正在上传，请勿重复提交'); // Disables visually
$('input[type=submit]').prop('disabled', true); // Disables visually + functionall

});





<?php echo '</script'; ?>
>


<?php }
if ($_smarty_tpl->tpl_vars['act']->value == "list") {
echo '<script'; ?>
 src='js/imagesLoaded.js'><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 type="text/javascript" src="js/masonry.pkgd.min.js"><?php echo '</script'; ?>
>


<div class="input-group clearfix form-group">
<a class="btn btn-primary" href="weixin.php?model=article&act=ctrl"><i class="fa fa-plus"></i> 添加新图文</a>
</div>

<div class="container main-container" style="width:100%;">



<div class="row masonry-container">
<?php
$__section_loop_1_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['article_list_array']->value) ? count($_loop) : max(0, (int) $_loop));
$__section_loop_1_total = $__section_loop_1_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop'] = new Smarty_Variable(array());
if ($__section_loop_1_total !== 0) {
for ($__section_loop_1_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] = 0; $__section_loop_1_iteration <= $__section_loop_1_total; $__section_loop_1_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']++){
?>
          <div class="col-sm-4 item">
            <div class="thumbnail">
              <img src="<?php echo $_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['pic'];?>
" alt="">
              <div class="caption">
                <h3><?php echo $_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['title'];?>
</h3>
                <p><?php echo $_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['bewrite'];?>
</p>
				<p>
				<ul>
<?php
$__section_loop2_2_loop = (is_array(@$_loop=$_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist']) ? count($_loop) : max(0, (int) $_loop));
$__section_loop2_2_total = $__section_loop2_2_loop;
$_smarty_tpl->tpl_vars['__smarty_section_loop2'] = new Smarty_Variable(array());
if ($__section_loop2_2_total !== 0) {
for ($__section_loop2_2_iteration = 1, $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] = 0; $__section_loop2_2_iteration <= $__section_loop2_2_total; $__section_loop2_2_iteration++, $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']++){
?>
<li><?php if ($_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['pic']) {?><img src="<?php echo $_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['pic'];?>
"><?php }
echo $_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['dlist'][(isset($_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop2']->value['index'] : null)]['title'];?>
</li>
<?php
}
}
?>
				</ul>
				</p>
                <p><a href="weixin.php?model=article&act=ctrl&id=<?php echo $_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
&media_id=<?php echo $_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['media_id'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
" class="btn btn-primary" role="button">编辑</a> <a href="weixin.php?model=article&act=delconfirm&id=<?php echo $_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
&media_id=<?php echo $_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['media_id'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
" class="btn btn-danger" role="button">删除</a> <?php if ($_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['media_id'] == '') {?><a href="weixin.php?model=article&act=public&id=<?php echo $_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['id'];?>
&media_id=<?php echo $_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['media_id'];?>
&url=<?php echo $_smarty_tpl->tpl_vars['url']->value;?>
" class="btn btn-success pull-right public" role="button">发布</a>
<?php }?></p>
<?php if ($_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['ctrler']) {?>
<p>
触发器：<?php echo $_smarty_tpl->tpl_vars['article_list_array']->value[(isset($_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index']) ? $_smarty_tpl->tpl_vars['__smarty_section_loop']->value['index'] : null)]['ctrler'];?>

</p>
<?php }?>
              </div>
            </div>
          </div>
		  
		  
<?php
}
}
?>
</div>
		
		
</div>


<?php echo '<script'; ?>
 type="text/javascript">

mydd=$('.public');
mydd.each(function(i){
             $(this).click(function(){
$(this).addClass('disabled'); // Disables visually
$(this).html('正在发布..'); // Disables visually
$(this).prop('disabled', true); // Disables visually + functionall
              })

  });






	/* Demo Scripts for Making Twitter Bootstrap 3 Tab Play Nicely With The Masonry Library
* on SitePoint by Maria Antonietta Perna
*/

//Initialize Masonry inside Bootstrap 3 Tab component 

(function( $ ) {

    var $container = $('.masonry-container');
    $container.imagesLoaded( function () {
        $container.masonry({
            columnWidth: '.item',
            itemSelector: '.item'
        });
    });

    
})(jQuery);
<?php echo '</script'; ?>
>
<?php }?>

</div>
<?php echo '<script'; ?>
 src="resource/js/bootstrap-suggest.js"><?php echo '</script'; ?>
>
<?php echo '<script'; ?>
 language="javascript">
flags=true;
function fixdata(obj,num){

kdown(obj);
var counter = $(obj).siblings('.catchask_con_counter_num').children('strong'); 
counter.html(64-$(obj).val().length);



$.ajax({
type: "post",
url: "weixin.php?model=article&act=fetch&id="+num,
dataType: "json",
success: function (data) {
var p=$(obj).parents('.contentbox');
p.find('#writer').val(data.author);

p.find('.counter_num').children('strong').html(8-(p.find('#writer').val().length));



if(data.only_pic==''){
p.find('.feedback').html("");
p.find('#pic').val("");
$(obj).parents().filter("div.listone").children().children("img").attr("src","images/defalut.jpg");
}else{
p.find('.feedback').html("<img src='"+data.pic+"'>");
p.find('#pic').val(data.only_pic);
$(obj).parents().filter("div.listone").children().children("img").attr("src",data.pic);
}




p.find('#url').val(data.route);


p.find('#bewrite').val(data.bewrite);
p.find('.bewrier_num').children('strong').html((54-(p.find('#bewrite').val().length))<0?0:(54-(p.find('#bewrite').val().length)));


KindEditor.html(p.find("#mycontent"), data.content);
p.find("#mycontent").val(data.content);






//alert(data.content);


},
error: function (XMLHttpRequest, textStatus, errorThrown) {
alert(errorThrown);
}
});



flags=false;
}
function makesujject(obj){
$(obj).bsSuggest({
        url: "weixin.php?model=article&act=search&keyword=",
        //url: "data.json",
        /*effectiveFields: ["userName", "shortAccount"],
        searchFields: [ "shortAccount"],
        effectiveFieldsAlias:{userName: "姓名"},*/
        ignorecase: true,
        showHeader: true,
        showBtn: false,     //不显示下拉按钮
        delayUntilKeyup: true, //获取数据的方式为 firstByUrl 时，延迟到有输入/获取到焦点时才请求数据
		allowNoKeyword: false, //无输入时不执行过滤请求
multiWord: true, //以分隔符号分割的多关键字支持
separator: ",", //多关键字支持时的分隔符
getDataMethod: "url", //获取数据的方式，总是从 URL 获取 
        idField: "userId",
        keyField: "userName"
    }).on('onDataRequestSuccess', function (e, result) {
        console.log('onDataRequestSuccess: ', result);
    }).on('onSetSelectValue', function (e, keyword, data) {

        if(flags) fixdata(this,data['ID']);
//        console.log('onSetSelectValue: ', keyword, data);
    }).on('onUnsetSelectValue', function () {
        console.log("onUnsetSelectValue");
});
flags=true;
}

<?php echo '</script'; ?>
>

<?php echo '<script'; ?>
 type="text/javascript">


 
	  
	  
	  
function postData(obj){
title=$(obj).parents(".contentbox").find("input[name='title[]']").val();
writer=$(obj).parents(".contentbox").find("input[name='writer[]']").val();
content=$(obj).parents(".contentbox").find("textarea[name='content[]']").val();
$('<form action="app_preview.php" target="_blank" method="post" style="display:none" ><input type="hidden"  name="title"  value="'+title+'"/><input type="hidden"  name="writer"  value="'+writer+'"/><textarea name="content">'+content+'</textarea></form>').appendTo('body').submit(); 
}

<?php echo '</script'; ?>
>



<?php $_smarty_tpl->_subTemplateRender("file:skins/default/bottom.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
</BODY></HTML><?php }
}
