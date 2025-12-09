var $G = function(tagName)
			{
				return document.getElementById(tagName);
			};
			
		var $N = function(tagName)
			{
				return document.getElementsByName(tagName);
			};
			
		var $T=function(tagName)
			{
				return document.getElementsByTagName(tagName);
			};
function g(id){return document.getElementById(id);}

function n(name){return document.getElementsByName(name); }

function copyToClipboard(txt) {    
     if(window.clipboardData) {    
             window.clipboardData.clearData();    
             window.clipboardData.setData("Text", txt);   
             alert("复制成功！")  
     } else if(navigator.userAgent.indexOf("Opera") != -1) {    
          window.location = txt; 
          alert("复制成功！")    
     } else if (window.netscape) {    
          try {    
               netscape.security.PrivilegeManager.enablePrivilege("UniversalXPConnect");    
          } catch (e) {    
               alert("被浏览器拒绝！\n请在浏览器地址栏输入'about:config'并回车\n然后将'signed.applets.codebase_principal_support'设置为'true'");    
          }    
          var clip = Components.classes['@mozilla.org/widget/clipboard;1'].createInstance(Components.interfaces.nsIClipboard);    
          if (!clip)    
               return;    
          var trans = Components.classes['@mozilla.org/widget/transferable;1'].createInstance(Components.interfaces.nsITransferable);    
          if (!trans)    
               return;    
          trans.addDataFlavor('text/unicode');    
          var str = new Object();    
          var len = new Object();    
          var str = Components.classes["@mozilla.org/supports-string;1"].createInstance(Components.interfaces.nsISupportsString);    
          var copytext = txt;    
          str.data = copytext;    
          trans.setTransferData("text/unicode",str,copytext.length*2);    
          var clipid = Components.interfaces.nsIClipboard;    
          if (!clip)    
               return false;    
          clip.setData(trans,null,clipid.kGlobalClipboard);    
          alert("复制成功！")    
     }    
} 



//获取文本框值
function getTextValue(id)
{
    var obj=g(id);
    return obj.value.Trim();
}

//获取单选按扭组选定值
function getRadioValue_0(radioObj)
{
        var re='';
        for(var i=0;i<radioObj.length;i++)
        {   
               if(radioObj[i].checked)
               {
                 re=radioObj[i].value;
               }
        } 
        return re;
}

//获取单选按扭组选定值
function getRadioValue(radioName)
{
	var radioObj=n(radioName)
        var re='';
        for(var i=0;i<radioObj.length;i++)
        {   
               if(radioObj[i].checked)
               {
                 re=radioObj[i].value;
               }
        } 
        return re;
}

//设置单选按扭组选定值
function setRadioValue_0(radioObj,v)
{
        if(v=='')
        {return;}
        for(var i=0;i<radioObj.length;i++)
        {   
               if(v=radioObj[i].value)
               {
                 radioObj[i].checked="checked";
               }
        }
}

//设置单选按扭组选定值
function setRadioValue(radioName,v)
{
	var radioObj=n(radioName)
        if(v=='')
        {return;}
        for(var i=0;i<radioObj.length;i++)
        {   
               if(v=radioObj[i].value)
               {
                 radioObj[i].checked="checked";
               }
        }
}

//设置列表框中的值
function setSelectValue(selectName,strValue)
{
    //if (strValue=="") return;
	var objSelect=n(selectName)
    for(i=0;i<objSelect.options.length;i++)
    {
            if(objSelect.options[i].value==strValue)
            {
                   objSelect.options[i].selected=true;
                   break;
            }
    }
}

//获取复选框组选定值
function getCkbValue(ckbName)
{
	var ckbObj=n(ckbName)
        var re='';
        for(var i=0;i<ckbObj.length;i++)
        {   
               if(ckbObj[i].checked)
               {
                 if(re=='')
                 {
                    re=ckbObj[i].value;
                 }
                 else
                 {
                    re=re+"|"+ckbObj[i].value;
                 }
               }
        } 
        return re;
}

//显示/隐藏对象

function showObj(id,type){
    if(type==0)
    {g(id).style.display='none';}
    else
    {g(id).style.display='block';}
}

//加载城市

	function ChangeProvince()
	{
		//var provinceID=$G("Province").value;
		var provinceID=document.getElementById('area').getElementsByTagName('select').item(0).value;
		//var cityLoading=$G("cityLoading");
		var ds = AreaBLL.getCity(provinceID).value;
		if(ds!=null)
		{
			//document.getElementById('area').getElementsByTagName('select').item(1).options.add(new Option("tttttt",0)); return;
			//alert(ds.Tables[0].Rows.length);return;
		        //cityLoading.style.display="block";
		        document.getElementById('area').getElementsByTagName('select').item(1).length=0;
        		
		        if(ds!=null && typeof(ds)=="object" && ds.Tables!=null) { 
			        for(var i=0;i<ds.Tables[0].Rows.length;i++)
			        {
			            var CityID = ds.Tables[0].Rows[i].AreaID;
				        var CityName = ds.Tables[0].Rows[i].AreaName; 
				        document.getElementById('area').getElementsByTagName('select').item(1).options.add(new Option(CityName,CityID));
			        }
		        }
		        if(ds.Tables[0].Rows.length==0)
		        {
			        document.getElementById('area').getElementsByTagName('select').item(1).options.add(new Option("",0));
		        }
		        //cityLoading.style.display="none";
		}
		else
		{alert("error");}
		
		//test();
	}
	
	/*
	function test()
	{
	    //alert('test');
	    var provinceID=document.getElementById('area').getElementsByTagName('select').item(1).value;
		//var cityLoading=$G("cityLoading");
		var ds=OrdersBLL.getCity(provinceID).value;
		if(ds!=null)
		{
		        //cityLoading.style.display="block";
		        document.getElementById('area').getElementsByTagName('select').item(2).length=0;
        		
		        if(ds!=null && typeof(ds)=="object" && ds.Tables!=null)
		        {
			        for(var i=0;i<ds.Tables[0].Rows.length;i++)
			        {
				        var CityID=ds.Tables[0].Rows[i].AreaID;
				        var CityName=ds.Tables[0].Rows[i].AreaName;
				        document.getElementById('area').getElementsByTagName('select').item(2).options.add(new Option(CityName,CityID));
			        }
		        }
		        if(ds.Tables[0].Rows.length==0)
		        {
			        document.getElementById('area').getElementsByTagName('select').item(2).options.add(new Option("",0));
		        }
		        //cityLoading.style.display="none";
		}
	}
	*/
	
	//手机
	function chkMobile(strMobile)
	{
	    var reg=/^1[3|4|5|6|7|8|9]\d{9}$/;
	    if(reg.test(strMobile))
	    {
		    return true;
	    }
	    else
	    {
		    return false;
	    }
	}
	
	//手机或固话
	function chkTel(strTel)
	{
	    var reg = /^1[3|4|5|6|7|8|9]\d{9}$|^\d{7,8}$/;
	    if(reg.test(strTel))
	    {
		    return true;
	    }
	    else
	    {
		    return false;
	    }
	}
	
	//0或正整数
	function chkInt(strInput)
	{
	    var reg=/^(0|[1-9][0-9]*)$/;
	    if(reg.test(strInput))
	    {
		    return true;
	    }
	    else
	    {
		    return false;
	    }
	}
	
	//获取下拉列表选中项的文本
    function getSelectedText(name){
            var obj=document.getElementById(name);
            for(i=0;i<obj.length;i++){
               if(obj[i].selected==true){
                return obj[i].innerHTML;
               }
            }
    }
	
	//--------------------------------------
function choose(e,tag,n,onStyle,offStyle,more)
{
    for(i=1;i<=n;i++)
    {
        g(tag+'_tit_'+i).className=offStyle;
        g(tag+'_content_'+i).style.display='none';
    }
    e.className=onStyle;
    g(tag+'_content_'+jsright(e.id,1) ).style.display='block';
    
    //var n=jsright(e.id,1);
    if(g(tag+'_more')!=null)
    {
        g(tag+'_more').innerHTML=more;
    }
    
}
function jsright(str,n) 
{ 
var sr=str; 
sr = sr.substring(sr.length-n,sr.length); 
return sr; 
}

jQuery(document).ready(function(e) {
    $(".kf li").mouseover(function () {
        $(this).children(".on").show();
        $(this).children(".other").show();
    }).mouseout(function () {
        $(this).children(".on").hide();
        $(this).children(".other").hide();
    });
    $("#up_top").click(function () {
        $('body,html').animate({
            scrollTop: 0
        }, 600);
    });
});

/*
document.write("<script language=javascript src='/statics/plus/layer/layer.js'></script>");
window.alert = function (msg) {
    layer.msg(msg);
};	
*/

function addFavorite() {
    var url = window.location;
    var title = document.title;
    var ua = navigator.userAgent.toLowerCase();
    if (ua.indexOf("msie 8") > -1) {
        try {
            external.AddToFavoritesBar(url, title, ''); //IE8
         } catch (e) {alert("加入收藏失败，请使用Ctrl+D进行收藏");}
    } else {
        try {
            window.external.addFavorite(url, title);
        } catch (e) {
            try {
                window.sidebar.addPanel(title, url, ""); //firefox
            } catch (e) {
                alert("加入收藏失败，请使用Ctrl+D进行收藏");
            }
        }
    }
}


function delcardsc(index) {
    var keyjson = $.cookie('cardsc');
    var varlist = jQuery.parseJSON(keyjson);
    if (varlist != null) {
        if (varlist.length > 0) {
            for (var i = 0; i < varlist.length; i++) {
                var types = varlist[i].type;
                var id = varlist[i].id;
                var num = varlist[i].num;
				var url = varlist[i].url;
                $(".listProul_sc" + id).html("");
                $(".listProul_sc" + id).html("<img onload=\"ResultIscardsc(this," + id + ")\" src=\"/images/329.png\">收藏");
                $(".listProul_sc" + id).css("background-color", "#333");
                $(".listProul_sc" + id).parent().parent().parent().find(".collected").remove();
            }
            varlist.splice(index, 1);
            $.cookie('cardsc', JSON.stringify(varlist), { expires: 0 });
            //            showtings("删除成功！");
        }
    }
    getcardsc();
  //  $(".setcardsc").find("h2 span").html("");
  //  $(".setcardsc").find("h2 span").html("(" + ((varlist != null) ? varlist.length : 0) + ")");
}




function iscardsc(varlist,id) {
    for (var i = 0; i < varlist.length; i++) {
        if (id == varlist[i].id) {
            return false;
        }
    }
    return true;
}

function getcardsc() {
    var scul = "";
    var keyjson = $.cookie('cardsc');
    var varlist = jQuery.parseJSON(keyjson);
    if (varlist != null) {
        if (varlist.length > 0) {
            for (var i = 0; i < varlist.length; i++) {
				//var keyjson = { "id": id, "num": num, "company": company , "city": city, "price": price};
				var id = varlist[i].id;
				var num = varlist[i].num;
				var company = varlist[i].company;
				var city = varlist[i].city;
				var price = varlist[i].price;
				  scul += '<tr><td>'+num+'</td><td>'+company+'</td><td>'+city+'</td><td>'+price+'</td><td><a target="_blank" href=\"/viewmobile/'+id+'.html\"">详情</a></td><td><a href=\"javascript:delcardsc(' + i + ')\"">删除</a></td></tr>';
  
  
            }
        }
    }
    $("#counutfav").html("");
    $("#counutfav").html("(" + ((varlist != null) ? varlist.length : 0) + ")");
	$(".setcardsc").empty();
	$(".setcardsc").html('<table width="100%" border="1" cellspacing="6" cellpadding="6"><tr><td>预选号码</td><td>运营商</td><td>省市</td><td>价格</td><td>状态</td><td>删除</td></tr>'+scul+'</table>');
	
}
function ResultIscardsc(_this, numid) {
    var scul = "";
    var keyjson = $.cookie('cardsc');
    var varlist = jQuery.parseJSON(keyjson);
    if (varlist != null) {
        if (varlist.length > 0) {
            for (var i = 0; i < varlist.length; i++) {
                var id = varlist[i].id;
                if (id == numid) {
                    $(_this).parent().parent().parent().parent().append("<span class='collected'></span>");
                    $(_this).parent().css("background-color", "#bbb");
                    $(_this).parent().html('<img src="/images/329.png"/>已收藏');
                }
            }
        }
    }
}


function setcardsc(_this,id, num, company,city,price) {
    //$.cookie('cardsc', null); 
    var varlist = [];
    var keyjson = { "id": id, "num": num, "company": company , "city": city, "price": price};
    varlist = $.cookie('cardsc');
    if (varlist != null) {
        varlist = jQuery.parseJSON(varlist);
    } else {
        varlist = [];
    }
    if (varlist.length >= 12) {
        if (confirm("当前收藏超过12个，你确定要替换以前的数据吗？")) {
            varlist.splice(0, 1);
            if (iscardsc(varlist, id)) {
                varlist.push(keyjson);
                $.cookie('cardsc', JSON.stringify(varlist), { expires: 0 });
                getcardsc();
$.each($(".listProul_sc"+id), function(i,val){
                $(this).html("");
                $(this).html("<img src=\"/images/329.png\">已收藏");
                $(this).css("background-color", "#bbb");
});    


                $(_this).html("");
                $(_this).html("<img src=\"/images/329.png\">已收藏");
                $(_this).css("background-color", "#bbb");
            }
        }
     }else{
        if (iscardsc(varlist, id)) {
            varlist.push(keyjson);
            $.cookie('cardsc', JSON.stringify(varlist), { expires: 0 });
            getcardsc();
$.each($(".listProul_sc"+id), function(i,val){
                $(this).html("");
                $(this).html("<img src=\"/images/329.png\">已收藏");
                $(this).css("background-color", "#bbb");
});    

            $(_this).html("");
            $(_this).html("<img src=\"/images/329.png\">已收藏");
            $(_this).css("background-color", "#bbb");
        }
    }
}




$(document).ready(function(){

	// 更多新闻
	function ml_close_demo() {
		$('.float-news').animate({
	      	left: '-450px'
	    }, 300, function(){
	      	$('.float-open').delay(50).animate({
	        	left: '-2px'
	      	}, 300);
	    });
	}
	function ml_open_demo() {
		$('.float-open').animate({
	      	left: '-70px'
	    }, 100, function(){
	      	$('.float-news').delay(50).animate({
	        	left: '0px'
	      	}, 300);
	    });
	}
	
	$('.float-close').click(function(){
	    ml_close_demo();
	    return false;
	});
	$('.open-btn').click(function(){
	    ml_open_demo();
	    return false;
	});
	
	setTimeout(function(){ml_close_demo()},1000);
	getcardsc();
	
});

function regetImageN(obj) {
    var today = new Date();
	var today_ms = ""
		+ today.getFullYear() + (today.getMonth() + 1) + today.getDate()
		+ today.getMinutes() + today.getSeconds() + today.getMilliseconds();
    w=$(obj).width();
	h=$(obj).height();
    obj.src = '/include/auth/getimage.php?width='+w+'&height='+h+'&'+today_ms;
}