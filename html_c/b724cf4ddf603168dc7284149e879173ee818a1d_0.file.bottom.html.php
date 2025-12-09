<?php
/* Smarty version 3.1.33, created on 2020-07-10 10:45:21
  from '/wwwroot/xuanhao.com/m/4/common/bottom.html' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.33',
  'unifunc' => 'content_5f07d641ae9e56_84390954',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b724cf4ddf603168dc7284149e879173ee818a1d' => 
    array (
      0 => '/wwwroot/xuanhao.com/m/4/common/bottom.html',
      1 => 1594349109,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:m/4/common/comjs.html' => 1,
    'file:moudel/system/status.html' => 1,
  ),
),false)) {
function content_5f07d641ae9e56_84390954 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/wwwroot/xuanhao.com/include/colib/plugins/modifier.date_format.php','function'=>'smarty_modifier_date_format',),));
echo '<script'; ?>
 src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/js/clipboard.min.js" type="text/javascript"><?php echo '</script'; ?>
>
<textarea style=" display:none;" type="text" id="copyVal" /></textarea>
<?php $_smarty_tpl->_subTemplateRender("file:m/4/common/comjs.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
echo '<script'; ?>
>
morefilter=new Array();

Array.prototype.newindexOf = function(val) {
    for (var i = 0; i < this.length; i++) {
        if (this[i] == val) return i;
    }
    return -1;
};

Array.prototype.remove = function(val) {
    var index = this.newindexOf(val);
    if (index > -1) {
        this.splice(index, 1);
    }
};



function reloadPage() { window.location.reload();}
	function onclickcom(){
        $(".proClassTabListConment").hide();
        $("body").css("height", "auto");
        $('body').css("overflow", "auto");
        $(".Center").css("height", "auto");
        $(".Center").css("overflow", "auto");
        if ($("#proClassTabList0 ul li").index() == 4) {
        } else {
        }
	}
	function topmenu(id){
	 fi = {};
	 $(".cured").removeClass("cured");
	 $('#proClassTabConment0').children().eq(id).trigger("click");
	}
pages="";


var u = navigator.userAgent;
var isAndroid = u.indexOf('Android') > -1 || u.indexOf('Adr') > -1;




$(document).ready(function () {
$("body").on("click","a.showfirame",function(e){
 if(isAndroid){
 return true;
}else{
 e.preventDefault();
 url=$(this).attr('href');
  $.get(url+"&getajsx=1", function(result){
    $("#iframeContent").html(result);
	$("#iframeContent").removeClass("hide");
	$('#iframeContent').animate({
          scrollTop: 0
        },
        0);
  });
var state = {title:'',url:window.location.href.split("?")[0]};
history.pushState(state,'',url);
window.addEventListener("popstate", function(e) { 
 $("#iframeContent").addClass("hide");
}, false);
 return false;
}
 
 
 
indexshow = layer.open({
  type: 2,
  title: false,
  shade: 0.8,
  area: ['100%', '100%'],
  closeBtn: 0,
  maxmin: false,
  offset: 'ct',
  content: url
}); 
var state = {title:'',url:window.location.href.split("?")[0]};
history.pushState(state,'','singlemob');
});
window.addEventListener("popstate", function(e) { 
 layer.close(indexshow);
}, false);
fi = new Object();
newfi = new Object();
function cusflow(flow,addparm){









console.log(window.addparm);
window.addparm=addparm;
$("#copyVal").val('');
flow.load({
    elem: '#LAY-page'
	,isAuto:false
    ,done: function(page, next){
      var lis = [];
      $.get('<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/ajax.php?page='+page+'&pages='+pages,window.addparm, function(res){
	  res= JSON.parse(res);
      pages=res.pages;
	  $("#copyVal").val('');
        layui.each(res.data, function(index, item){
//          lis.push(''+ item.id +'');
$("#addtable").append("<a href='mob.php?id="+item.id+"' class='ifbtn showfirame' data-type='iframe'><div class='numbers'><div class='num-left'>"+item.mobile+"<p><span class='citys'>"+item.area+item.company+"</span></p></div><div class='num-right'><p><sapn class='momey'>"+item.price1+"</sapn></p><p><span class='huafei'>话费"+item.price3+"元</span></p></div></div></a>");
$("#copyVal").val($("#copyVal").val()+(item.mobile+" "+item.price1.replace(/\s+/g,"")+"元 "+item.area+" "+item.company).replace(/<\/?.+<?php echo '?>';?>/g,"")+"\r");
        });
        next(lis.join(''), page < res.pages);
      });
    }
});
onclickcom();
}
  layui.config({
    base: '<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/3party/modules/' //静态资源所在路径
  }).extend({
    index: 'lib/index' //主入口模块
  }).use(['element','form', 'table', 'layarea', 'flow','layarea'], function(){
    var $ = layui.jquery
	,flow = layui.flow
    ,form = layui.form
    ,table = layui.table
	,element = layui.element
	,layarea = layui.layarea;
	layarea.render({
        elem: '#area-picker',
        change: function (res) {
            //选择结果
            console.log(res);
        }
    });
init = new Object();
<?php if ($_smarty_tpl->tpl_vars['setup']->value['setobs'] && !$_GET['modset']) {?>init.city = '<?php echo $_smarty_tpl->tpl_vars['city']->value;?>
';<?php }
if ($_GET['morefilter']) {?>
init['morefilter']='<?php echo $_GET['morefilter'];?>
';
<?php }?>
cusflow(flow,init);
<?php $_smarty_tpl->_assignInScope('qrcode', ($_smarty_tpl->tpl_vars['root']->value).("/upload/system/qrcode/maincode.png"));
$_smarty_tpl->_assignInScope('qrwc', ($_smarty_tpl->tpl_vars['root']->value).("/upload/system/qrcode/gzhcode.jpg"));?>
$("body").on("click",".showkf",function(e){
layer.open({
  type: 1,
  title: '手机靓号-你的专属客服',
  area: ['70%', '90%'],
  content: '<center><Br><img style="max-width:60%;" src="<?php echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['avatar'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['qrcode']->value : $tmp);?>
"><Br><Br>长按二维码咨询您的专属客服<Br><Br>联系/投诉电话<br><?php echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['mobile'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['notice_tel'] : $tmp);?>
<Br><Br><input type="button" onclick="getKF()" value="点击这里进行在线咨询" class="submit btn btn-danger" style=" font-size:18px !important;"><Br></center>'
});
});
// $("#showMoreScj").on("click",function(e){
// layer.open({
//   type: 1,
//   title: '收藏夹',
//   // skin: 'layui-layer-rim', //加上边框
//   area: ['100%', '100%'], //宽高
//   content: '<center> <ul class="nav nav-tabs"><li > <a  data-toggle="tab" data-target="#a">手机靓号</a></li><li><a  data-toggle="tab" data-target="#b">固话靓号</a></li><li><a  data-toggle="tab" data-target="#c">QQ靓号</a></li></ul> <div class="tab-content"><div class="tab-pane  fade in active" id="a"><h3> home</h3> </div><div class="tab-pane fade " id="b"> <h3>proifle</h3> </div><div class="tab-pane fade" id="c">  <h3>Messsage</h3> </div> </div></center>'
// });
// });
  $("#province").on("click","a.off",function(e){
     fi['province']=$(this).attr("relvalue");
     CityBind($(this).attr("rel"),$(this).html());
  });
    
	$(".proClass").on("click","a.ajaxbtn",function(e){
    e.preventDefault();
    unlikenum=$("input[name='unlikenum']").val();
	price1_min=$("input[name='price1_min']").val();
	price1_max=$("input[name='price1_max']").val();
	
    rel=$(this).attr("rel");
    relstop=$(this).attr("relstop");
    relvalue=$(this).attr("relvalue");
	tofix=$(this).attr("tofix");
    if(tofix){
	 if($(this).attr("totitle")){
	  titleval=$(this).attr("totitle");
	 }else{
	  titleval=$(this).html();
	 }
isred=true;
if(titleval=="运营商" || titleval=="归属地" || titleval=="全部" || titleval=="全国" || titleval=="规律") isred=false;
if(isred){
	 $("#"+tofix).html("<span class='layui-text-red'>"+titleval+"</span>");
}else{
	 $("#"+tofix).html(titleval);
}
	}
	
	
	

if(rel=='price'){
 if(relvalue==1){fi['price1_min']=0;fi['price1_max']=100;}
 if(relvalue==2){fi['price1_min']=101;fi['price1_max']=300;}
 if(relvalue==3){fi['price1_min']=301;fi['price1_max']=600;}
 if(relvalue==4){fi['price1_min']=601;fi['price1_max']=1000;}
 if(relvalue==5){fi['price1_min']=1001;fi['price1_max']=3000;}
 if(relvalue==6){fi['price1_min']=3001;fi['price1_max']=6000;}
 if(relvalue==7){fi['price1_min']=6001;fi['price1_max']=10000;}
 if(relvalue==8){fi['price1_min']=10001;fi['price1_max']=30000;}
 if(relvalue==9){fi['price1_min']=30001;fi['price1_max']='';}
}else if(rel.indexOf('nolike')==0){
 if($(this).hasClass("active")==false){
   fi[rel]=""
 }else{
   fi[rel]=relvalue;
 }

}else if(rel.indexOf('morefilter')==0){
 if($(this).hasClass("active")==false){
   morefilter.remove(relvalue);
 }else{
   morefilter.push(relvalue);
 }

morefi="";
morefilter.forEach(function(e){  
  morefi=morefi+e+"|";
})  
fi["morefilter"]=morefi;


}else if(rel=='orderby'){
if(relvalue>0){
 $("#ordertag").addClass("layui-text-red");
}else{
 $("#ordertag").removeClass("layui-text-red");
}
fi[rel]=relvalue;
}else if(rel=='keysea'){
  keyword=$("input[name='keyword']").val();
  if(keyword==""){layer.msg('请输入你喜欢的数字'); return false;}
  lastkey=$("input[name='lastkey']:checked").val();
  fi['keyword']=keyword;
  fi['lastkey']=lastkey;
}else if(rel=='clearall'){
 fi = {};
 $(".cured").removeClass("cured");
 $("#addtable").empty();$("#LAY-page").empty();
 pages="";
 cusflow(flow,"");
 return false;
}else{
 fi[rel]=relvalue;
}


if(unlikenum!=''){
 fi['nolike['+unlikenum+']']=1;
}
if(price1_min!='' || price1_max!=''){
 fi['price1_min']=isNaN(price1_min)?0:price1_min;
 fi['price1_max']=isNaN(price1_max)?0:price1_max;
}




if(relstop==1) return false;
if($("#proClassTabConment3 a").hasClass("active") || unlikenum || price1_min || price1_max){
 $("#moretag").addClass("layui-text-red");
}else{
 $("#moretag").removeClass("layui-text-red");
}
	$(this).siblings("a:not(.ignore)").removeClass("cured");
	$(this).not(".ignore").addClass("cured");
    console.log(fi);
    $("#addtable").empty();$("#LAY-page").empty();
    pages="";
    cusflow(flow,fi);
    });
    $(".proClass").on("click","a#resetmore",function(e){
    e.preventDefault();
	$("#proClassTabConment3").find(".item-list").children("p").children("a").css('color','');
	$("input[name='unlikenum']").val("");
	$("input[name='price1_min']").val("");
	$("input[name='price1_max']").val("");
	fi['price1_min']='';fi['price1_max']='';
	fi['sr']='';fi['ql']='';fi['mulnum']='';fi['xf']='';fi['contract']='';
	fi['nolike[0]']="";fi['nolike[2]']="";fi['nolike[3]']="";fi['nolike[4]']="";fi['nolike[5]']="";fi['nolike[6]']="";fi['nolike[7]']="";fi['nolike[8]']="";fi['nolike[best]']="";
    });
    $("#myTabContent").on("click","input.ajaxbtn",function(e){
    e.preventDefault();
//fi = {};
console.log(fi);
fi['d2']="";
fi['d3']="";fi['d4']="";fi['d5']="";
fi['d6']="";fi['d7']="";fi['d8']="";
fi['d9']="";fi['d10']="";fi['d11']="";
fi['keyword']="";
fi['lastkey']="";
reltab=$(this).attr("reltab");
if(reltab==1){
fi['d1']=1;
fi['d2']=isNaN($("input[name='d2']").val())?'':$("input[name='d2']").val();
fi['d3']=isNaN($("input[name='d3']").val())?'':$("input[name='d3']").val();
fi['d4']=isNaN($("input[name='d4']").val())?'':$("input[name='d4']").val();
fi['d5']=isNaN($("input[name='d5']").val())?'':$("input[name='d5']").val();
fi['d6']=isNaN($("input[name='d6']").val())?'':$("input[name='d6']").val();
fi['d7']=isNaN($("input[name='d7']").val())?'':$("input[name='d7']").val();
fi['d8']=isNaN($("input[name='d8']").val())?'':$("input[name='d8']").val();
fi['d9']=isNaN($("input[name='d9']").val())?'':$("input[name='d9']").val();
fi['d10']=isNaN($("input[name='d10']").val())?'':$("input[name='d10']").val();
fi['d11']=isNaN($("input[name='d11']").val())?'':$("input[name='d11']").val();
}
if(reltab==2){
fi['keyword']=$("input[name='keyword_1']").val();
}
if(reltab==3){
fi['keyword']=$("input[name='keyword_2']").val();
fi['lastkey']=1;
}
<?php if ($_GET['hide']) {?>
fi['company']=$('input[name="company"]:checked').val();
if (typeof(fi['company']) == "undefined") fi['company']="";
 pri=$('.prices1').attr("rel");
 if(pri==-1){
  spmin=$("input[name='speprice1_min']").val();if(spmin=="") spmin=0;
  spmax=$("input[name='speprice1_max']").val();if(spmax=="") spmax=0;
  fi['price1_min']=spmin;
  fi['price1_max']=spmax;
 };
 if(pri==0){fi['price1_min']="";fi['price1_max']="";}
 if(pri==1){fi['price1_min']=0;fi['price1_max']=100;}
 if(pri==2){fi['price1_min']=101;fi['price1_max']=300;}
 if(pri==3){fi['price1_min']=301;fi['price1_max']=600;}
 if(pri==4){fi['price1_min']=601;fi['price1_max']=1000;}
 if(pri==5){fi['price1_min']=1001;fi['price1_max']=3000;}
 if(pri==6){fi['price1_min']=3001;fi['price1_max']=6000;}
 if(pri==7){fi['price1_min']=6001;fi['price1_max']=10000;}
 if(pri==8){fi['price1_min']=10001;fi['price1_max']=30000;}
 if(pri==9){fi['price1_min']=30001;fi['price1_max']='';}

 
 orderby=$('.sorts1').attr("rel");
 fi['orderby']=orderby;
$("#chk1").find('input:checkbox').each(function() { //遍历所有复选框
    if ($(this).prop('checked') == true) {
	 fi['nolike['+$(this).val()+']']=1;
    }else{
	 fi['nolike['+$(this).val()+']']=0;
	}
});


morefilter=new Array();
$("#chk2").find('input:checkbox').each(function() { //遍历所有复选框
    if ($(this).prop('checked') == true) {
	 morefilter.push($(this).val());
    }else{
	 morefilter.remove($(this).val());
	}
morefi="";
morefilter.forEach(function(e){  
  morefi=morefi+e+"|";
})  
fi["morefilter"]=morefi;

});


fi['partten_fix']=$("input[name='partten_fix']").val();
fi['partten']=$("input[name='partten']").val();
fi['sr']=$("input[name='sr']").val();
fi['ql']=$("input[name='ql']").val();
fi['mulnum']=$("input[name='mu']").val();
fi['xf']=$("input[name='xf']").val();
fi['contract']=$("input[name='contract']").val();
fi['province']=$("input[name='province']").val();
fi['city']=$("input[name='city']").val();
<?php }?>
$("#addtable").empty();$("#LAY-page").empty();
pages="";
cusflow(flow,fi);
    });
	$(".proClass").on("click","a.ajaxbtnonly",function(e){
    e.preventDefault();
    rel=$(this).attr("rel");
    relvalue=$(this).attr("relvalue");
    fi[rel]=relvalue;
	$(this).siblings("a").removeClass("cured");
	$(this).addClass("cured");
    });
  });
function Bind(str) {
 $("#Province").val(str);
}
function ProviceBind() {
 //清空下拉数据
 $.ajax({
 type: "POST",
 url: "/ajax.php?act=area",
 dataType: "JSON",
 async: false,
 success: function (data) {
  //从服务器获取数据进行绑定
  $.each(data, function (i, item) {
   $("#province").append('<a href="javascript:;;" rel="'+item.id+'" relvalue="'+item.text+'"  class="seachTj seachCt off">'+item.text+'</a>');
  })
  //将数据添加到省份这个下拉框里面
 },
// error: function () { alert("Error"); }
 });
}
function CityBind(id,value) {
 var provice = id;
 provice=(typeof(provice) == 'undefined')?"":provice;
 //判断省份这个下拉框选中的值是否为空
 if (provice == "") {
 return;
 }
 $("#City").html("");
 var str = '<a href="javascript:;;" rel="city" relvalue="" class="seachTj ajaxbtn"  tofix="title_province" totitle="'+value+'"><?php echo $_smarty_tpl->tpl_vars['lang']->value['all'];?>
</a>';
 $.ajax({
 type: "POST",
 url: "/ajax.php?act=area",
 data: { "parentid": provice},
 dataType: "JSON",
 async: false,
 success: function (data) {
   v="0";
  //从服务器获取数据进行绑定
  $.each(data, function (i, item) {
  str += '<a href="javascript:;;" rel="city" relvalue="'+item.text+'" class="seachTj seachCt ajaxbtn" tofix="title_province">'+item.text+'</a>';
  v=1;
  })
 // alert(v);
  //将数据添加到省份这个下拉框里面
  $("#City").append(str);
 },
// error: function () { alert("Error"); }
 });
}
ProviceBind();
});
  <?php echo '</script'; ?>
>
<style>
  .fixed_guanzhu{
    cursor: pointer;
    background: #FF0000;
    -ms-flex-align: center;
      -ms-flex-direction: column;
      -ms-flex-pack: center;
      -webkit-box-align: center;
      -webkit-box-pack: center;
      align-items: center;
      border-radius: 50%;
      color: #fff;
      display: -ms-flexbox;
      display: flex;
      flex-direction: column;
      font-size: 2.933vw;
      font-weight: 400;
      height: 9.533vw;
      justify-content: center;
      opacity: .76;
      width: 9.533vw;
  }
  .home-totop>div {
      -ms-flex-align: center;
      -ms-flex-direction: column;
      -ms-flex-pack: center;
      -webkit-box-align: center;
      -webkit-box-pack: center;
      align-items: center;
      border-radius: 50%;
      color: #fff;
      display: -ms-flexbox;
      display: flex;
      flex-direction: column;
      font-size: 2.933vw;
      font-weight: 400;
      height: 10.533vw;
      justify-content: center;
      opacity: .76;
      width: 10.533vw;
  }
  .guanzhu_img{
    height: 5.333vw;
      width: 5.333vw;
  }
  .guanzhu_img img{
    height: 100%;
    width: 100%;
  }
  .fixed_guanzhu span{
    color: #fff;
    font-size: 0.5vw;
    margin-top: -3px;
  }
 
  .tipsContent-title {
      font-weight: 700;
      margin-top: 2vw;
  }
  .tipsContent-main, .tipsContent-title {
      -ms-flex-align: center;
      -ms-flex-pack: center;
      -webkit-box-align: center;
      -webkit-box-pack: center;
      align-items: center;
      color: #363636;
      display: -ms-flexbox;
      display: flex;
      justify-content: center;
  }
  .tipsContent-main {
      -ms-flex-direction: column;
      flex-direction: column;
      font-family: PingFangSC-Regular,PingFang SC;
      margin: 4vw 0 1.333vw 2.667vw;
  }
  .tipsContent-main>div {
      font-size: 3.667vw!important;
      height: 6.667vw;
      line-height: 5.333vw;
      margin-bottom: 4vw;
  }
  .tipsContent-main {
      -ms-flex-direction: column;
      flex-direction: column;
      font-family: PingFangSC-Regular,PingFang SC;
      margin: 4vw 0 1.333vw 2.667vw;
  }
  .tipsContent-bottom {
      -ms-flex-align: center;
      -ms-flex-pack: distribute;
      align-items: center;
      display: -ms-flexbox;
      display: flex;
      justify-content: space-around;
      margin-top: 9.667vw;
  }
  .tipsContent-bottom>div:first-child {
      background: #fff;
      color: #3c95e7;
      margin-right: 1.333vw;
  }
.box .glyphicon-remove{color: #3c95e7;}
  .tipsContent-bottom>div:first-child, .tipsContent-bottom>div:nth-child(2) {
      -ms-flex-align: center;
      -ms-flex-pack: center;
      -webkit-box-align: center;
      -webkit-box-pack: center;
      align-items: center;
      border: 1px solid #3c95e7;
      border-radius: 1.333vw;
      display: -ms-flexbox;
      display: flex;
      font-size: 3.667vw!important;
      height: 10.667vw;
      justify-content: center;
      width: 33.333vw;
  }
  .tipsContent-bottom>div:nth-child(2) {
      background: #3c95e7;
      color: #fff;
      border: none;
  }
  .nones{
    display: none;
  }
  .van-overlay {
      background-color: #fff;
      height: 100%;
      left: 0;
      position: fixed;
      top: 0;
      width: 100%;
  }
  .m{
    background-color: rgb(0, 0, 0);
    opacity: .6;
      height: 100%;
      left: 0;
      position: fixed;
      top: 0;
      width: 100%;
  }
  .van-dialog {
      -webkit-backface-visibility: hidden;
      -webkit-transform: translate3d(-50%,-50%,0);
      -webkit-transition: .3s;
      backface-visibility: hidden;
      background-color: #fff;
      border-radius: .533vw;
      font-size: 2.133vw;
      left: 50%;
      overflow: hidden;
      position: fixed;
      top: 50%;
      transform: translate3d(-50%,-50%,0);
      transition: .3s;
      width: 85%;
  }
  .home-qr {
      -ms-flex-align: center;
      -ms-flex-direction: column;
      -ms-flex-pack: center;
      -webkit-box-align: center;
      -webkit-box-pack: center;
      align-items: center;
      display: -ms-flexbox;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 6.667vw;
  }
  .home-qr span {
      font-size: 4vw;
      font-weight: 600;
      text-align: center;
  }
  .home-qr img {
      height: 66.667vw;
      width: 66.667vw;
  }
  .home-qr p {
      font-size: 3.467vw;
      line-height: 4vw;
      text-align: center;
  }
  .van-dialog__footer {
      -moz-user-select: none;
      -ms-user-select: none;
      -webkit-user-select: none;
      overflow: hidden;
      user-select: none;
  }
  .van-dialog__footer .van-button {
      font-size: 4vw;
      height: 10.667vw;
      line-height: 10.667vw;
  }
  .van-dialog .van-button {
      border: 0;
  }
  .van-button--large {
      height: 6.667vw;
      line-height: 6.4vw;
      width: 100%;
  }
  .van-button--default {
      background-color: #fff;
      border: 1px solid #ebedf0;
      color: #323233;
  }
  .van-button {
      -webkit-appearance: none;
      -webkit-box-sizing: border-box;
      -webkit-text-size-adjust: 100%;
      border-radius: .267vw;
      box-sizing: border-box;
      display: inline-block;
      font-size: 2.133vw;
      height: 5.867vw;
      line-height: 5.6vw;
      padding: 0;
      position: relative;
      text-align: center;
  }
  .van-dialog__footer .van-button {
      font-size: 4vw;
      height: 10.667vw;
      line-height: 10.667vw;
  }
  .van-dialog__confirm, .van-dialog__confirm:active {
      color: #1989fa;
  }
  icon-zhiding{
      margin-top: 2.8vw;
      cursor: pointer;
  }
  .icon-zhiding span{
    color: #fff;
    margin-top: -3px;
  }
  .icon-zhiding{
  background-color:
  #7d7d7d;
  }
  .backtop{
    margin-bottom: 2vw;
  }
  .opens{
    cursor: pointer;
  }
  .home-totop{margin: 0 auto; position:fixed;bottom: 20vw; right:2vw;  width:36px;z-index:99;}
  </style>
<div class="foot_bottom">
            <div class="home-totop">

                               <div class='icon-zhiding'>
                                  <div class="guanzhu_img">
                                  <img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/img/d.png" />
                                </div>
                                <span>顶部</span>
                                </div>
                         </div>
              
              <div class="nones">
<div class="van-dialog" style="z-index: 10000;"><div class="van-dialog__content"><div class="home-qr"><span>关注我们</span> <img src="<?php echo (($tmp = @(($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['wcpic'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['subroot']->value['avatar'] : $tmp))===null||$tmp==='' ? $_smarty_tpl->tpl_vars['qrwc']->value : $tmp);?>
"> <p>长按识别二维码关注微信公众号</p></div></div><div class="van-hairline--top van-dialog__footer"><button class="colse van-button van-button--default van-button--large van-dialog__cancel"><span class="van-button__text ">关闭</span></button><button class="van-button van-button--default van-button--large van-dialog__confirm" style="display: none;"><span class="van-button__text">确认</span></button></div></div>
              <div class="van-overlay" style="z-index: 9999;"></div>
              </div>
            <div class='technical'><font face='Arial'>&copy;</font><?php echo smarty_modifier_date_format(time(),"%Y");?>
&nbsp;<?php echo (($tmp = @$_smarty_tpl->tpl_vars['subroot']->value['truename'])===null||$tmp==='' ? $_smarty_tpl->tpl_vars['setup']->value['name'] : $tmp);?>
<br /><?php echo $_smarty_tpl->tpl_vars['lang']->value['copyright'];?>
</div>
        </div>
    </div>
 <div class="Footer">
        <div class="Footer_menu">
            <a href="<?php echo $_smarty_tpl->tpl_vars['rturl']->value;?>
index.php"><span><img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/img/bottom1.png" /></span><p class="active footer-item1"><?php echo $_smarty_tpl->tpl_vars['lang']->value['top_home'];?>
</p></a>
            <a href="javascript:showScjBg();" id="showMoreScj"><span><img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/img/bottom2.png" /></span><p class="footer-item2"><?php echo $_smarty_tpl->tpl_vars['lang']->value['foot_advi'];?>
</p><label>0</label></a>
            <a href="javascript:;;" class="showkf"><span><img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/img/bottom4.png" /></span><p class="footer-item3"><?php echo $_smarty_tpl->tpl_vars['lang']->value['foot_ask'];?>
</p></a>
			<a href="javascript:;;" class="guan"><span><img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/img/bottom5.png" /></span><p class="footer-item3">关注</p></a>
            <a href="javascript:;;" class="copyBtn" data-clipboard-action="copy" data-clipboard-target="#copyVal"><span><img src="<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/m/4/img/bottom5.png" /></span><p class="footer-item4">复制号码</p></a>
        </div>
    </div>
<?php $_smarty_tpl->_subTemplateRender("file:moudel/system/status.html", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
echo '<script'; ?>
 language="javascript">
//实例化 ClipboardJS对象;
     var clipboard2 = new ClipboardJS('.copyBtn', {
        text: function() {
              return $("#copyVal").val();
            }
    });
    clipboard2.on('success', function(e) {
          alert('复制新一号页的号码成功，请到朋友圈粘贴！');
		  e.clearSelection();
     });
    clipboard2.on('error', function (e) {
	     alert(e.action);
     });
<?php echo '</script'; ?>
>
<style>
.active
{
  color: #1E9FFF    !important;
}
.nav > li
{
  width: 33%;
}
</style>
<?php echo '<script'; ?>
>
  $('.Footer_menu a p').click(function(){
    $('.Footer_menu a p').removeClass('active');
    $(this).addClass('active');
  })
<?php echo '</script'; ?>
>
<?php if ($_smarty_tpl->tpl_vars['indexcur']->value && $_GET['hide'] != 1) {
echo '<script'; ?>
>
var date = new Date().getTime();
const foowwLocalStorage = {
    set: function (key, value, ttl_ms) {
        var data = { value: value, expirse: new Date(ttl_ms).getTime() };
        localStorage.setItem(key, JSON.stringify(data));
    },
    get: function (key) {
        var data = JSON.parse(localStorage.getItem(key));
        if (data !== null) {
            if (data.expirse != null && data.expirse < new Date().getTime()) {
                localStorage.removeItem(key);
            } else {
                return data.value;
            }
        }
        return null;
    }
}
	var flag = foowwLocalStorage.get("keys") || 0;
     $(document).ready(function(){
		function show() {
			// 将弹框位置居中
			center($(".box"));
			// 遮罩层显示,此处window也可以换成document,区别在于遮罩层高度的差别
			$('.mask').show();
			// 弹框显示
			$('.box').show();
			//弹框弹出后隐藏掉滑动条,阻止了滚轮对页面的控制
		//	$("html,body").css({overflow:"hidden"});
		}
		$(".fixed_guanzhu").click(function(e){
			e.preventDefault();
      show()
		});
		if(flag == 1 || flag == 0) {
      show()
		}
    }).keydown(function(e){         //document监听按下esc将关闭弹出框及遮罩层
      if(e.keyCode==27){
        $('.mask').hide();
        $('.box').hide();
        // 重新显示滑动条
      //  $("html,body").css({overflow:"auto"});
      }
    })
   // 关闭按钮
   $('.opens').click(function(e) {
      //获取索引
      var index = $('.opens').index(e.target);
      if(index == 0) {
        //下次不提醒
        //window.localStorage.setItem('keys', 2);
		location.href='<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/porder.php?act=jb';
      }else if(index == 1) {
        //知道了下次提醒
       // window.localStorage.setItem('keys', 1);
	   location.href='<?php echo $_smarty_tpl->tpl_vars['root']->value;?>
/webacc.php';
      }
      func_close();
    });
	$('.closeicon').click(function(e) {
     foowwLocalStorage.set("keys", "2", date + 86400);
	 func_close();
	});
  // 关闭函数
  function func_close(){
      $('.mask').hide();
      $('.box').hide();
      // 重新显示滑动条
      $("html,body").css({overflow:"auto"});
    }
    // 居中函数
    function center(obj){
      var screenWidth = $(window).width(), screenHeight = $(window).height(); //当前浏览器窗口的 宽高
      var scrolltop = $(window).scrollTop();//获取当前窗口距离页面顶部高度
      var objLeft = (screenWidth - obj.width())/2;
      var objTop = (screenHeight - obj.height())/2 + scrolltop;
      obj.css({"left": objLeft + 'px', "top": objTop + 'px','display': 'block'});
    }


    <?php echo '</script'; ?>
>
<?php }?>
 <?php echo '<script'; ?>
>
     $(document).ready(function(){
      $(".guan").click(function(){
        $(".nones").show();
      });
    });
	    $(".colse").click(function(){
          $('.nones').hide();
      });
 $(function(){
            $(window).scroll(function(){
                console.log($(document).scrollTop());
                if($(document).scrollTop() >= 0){
                    // $('.icon-zhiding').show();
                    $('.icon-zhiding').fadeIn();
                }else{
                    $('.icon-zhiding').fadeOut();
                }
            });
            $(".icon-zhiding").click(function(){
                console.log($('html,body').scrollTop());
                $('html,body').animate({"scrollTop":0});
            });
        })
 <?php echo '</script'; ?>
><?php }
}
