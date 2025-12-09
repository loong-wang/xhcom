

document.write("<script src='/js/validator.js' type='text/javascript' language='javascript'></script>");
document.write("<script src='/js/player.js' type='text/javascript' language='javascript'></script>");
document.write("<script src='/js/fun.js' type='text/javascript' language='javascript'></script>");


//var p=parent.frames[0];
//if(typeof(p) == 'undefined'){
//parent.location.href='/index.html#'+window.location.pathname;
//}


function getClass(tagName, classStr) {
    if (document.getElementsByClassName) {
        return document.getElementsByClassName(classStr)
    } else {
        var nodes = document.getElementsByTagName(tagName),
        ret = []
        for (var i = 0; i < nodes.length; i++) {
            if (hasClass(nodes[i], classStr)) {
                ret.push(nodes[i])
            }
        }
        return ret;
    }
    function hasClass(tagStr, classStr) {
        var arr = tagStr.className.split(/\s+/);
        for (var i = 0; i < arr.length; i++) {
            if (arr[i] == classStr) {
                return true;
            }
        }
        return false;
    }
}


function AddFavorite(sURL, sTitle)
{
    try
    {
        window.external.addFavorite(sURL, sTitle);
    }
    catch (e)
    {
        try
        {
            window.sidebar.addPanel(sTitle, sURL, "");
        }
        catch (e)
        {
            alert("加入收藏失败，有劳您手动添加。");
        }
    }
}




function listhover(){
	var self = "";
	var self_top = "";
	var pos_nav_offsetTop = "";
	$(".listhover li").hover(
		function(){
			self = $(this);
			self.addClass("hover");
		},
		function(){
			self = $(this);
			
			self.removeClass("hover");
		}
	);
};




  function setTab(name,cursel,n){
   for(i=1;i<=n;i++){
    var menu=document.getElementById(name+i);
    var con=document.getElementById("con_"+name+"_"+i);
    menu.className=i==cursel?"hover":"";
    con.style.display=i==cursel?"block":"none";
   }
    if(cursel==1)
   {
        document.getElementById("share").style.display="block";
   }else{
     document.getElementById("share").style.display="none";
        
   }
  }

    function setTabout(name,cursel){

  var menu=document.getElementById(name+cursel);
    menu.className="";
    var con=document.getElementById("con_"+name+"_"+cursel);

    con.style.display="none"; 
  }
  
  
    function sethover(name,cursel,n){
   for(i=1;i<=n;i++){
    var menu=document.getElementById(name+i);
    menu.className=i==cursel?"hover":"";

   }
  }
  

// 加载后执行的代码
function regetImage(obj) {
    var today = new Date();
	var today_ms = ""
		+ today.getFullYear() + (today.getMonth() + 1) + today.getDate()
		+ today.getMinutes() + today.getSeconds() + today.getMilliseconds();
    obj.src = '../include/auth/getimage.php?' + today_ms;
}


function bookmarkit(href,title){
if(href==null){href=location.href}
if(title==null){title=document.title}
window.external.addFavorite(href,title);
}


function fixPNG(myImage)
{
	var arVersion = navigator.appVersion.split("MSIE"); 
	var version = parseFloat(arVersion[1]);
	
	if ((version >= 5.5) && (document.body.filters))
	{
		var imgID = (myImage.id) ? "id='" + myImage.id + "' " : ""; 
		var imgClass = (myImage.className) ? "class='" + myImage.className + "' " : "";
		var imgTitle = (myImage.title) ? "title='" + myImage.title  + "' " : "title='" + myImage.alt + "' ";
		var imgStyle = "display:inline-block;" + myImage.style.cssText;
		var strNewHTML = "<span " + imgID + imgClass + imgTitle
			+ " style=\"" + "width:" + myImage.width
			+ "px; height:" + myImage.height 
			+ "px;" + imgStyle + ";" 
			+ "float:left;filter:progid:DXImageTransform.Microsoft.AlphaImageLoader"
			+ "(src=\'" + myImage.src + "\', sizingMethod='scale');\"></span>";
		myImage.outerHTML = strNewHTML;
	}
}


function setHomepage(pageURL) {
	
	pageURL=location.href;
    if (document.all) {
        document.body.style.behavior='url(#default#homepage)';
        document.body.setHomePage(pageURL);
    }
    else if (window.sidebar) {
        if(window.netscape) {
            try {
                netscape.security.PrivilegeManager.enablePrivilege("UniversalXPConnect");
            }
            catch (e) {
                alert( "该操作被浏览器拒绝，如果想启用该功能，请在地址栏内输入 about:config,然后将项signed.applets.codebase_principal_support 值该为true" );
            }
        }
        var prefs = Components.classes['@mozilla.org/preferences-service;1'].getService(Components. interfaces.nsIPrefBranch);
        prefs.setCharPref('browser.startup.homepage',pageURL);
    }
}



function del_ff(elem){
var elem_child = elem.childNodes;
for(var i=0; i<elem_child.length;i++){
if(elem_child[i].nodeName == "#text" && !/\s/.test(elem_child.nodeValue))
{elem.removeChild(elem_child)
}
}
}



function cswitch(tid,box,num,tag){
if(tid==null || box==null || num==null) return;
var tabs=document.getElementById(tid);
if(tabs==null) return;

if(tag=="") tag="LI";
tabs=tabs.getElementsByTagName(tag);
for(n=0;n<tabs.length;n++){
	 if(num==n){
		tabs[n].firstChild.className="current";
		document.getElementById(box+n).className="sw";
	 }else{
		tabs[n].firstChild.className="";
		document.getElementById(box+n).className="hd";
	 }	
}	
}


var flag=false; 

function DrawImage(ImgD,awidth,aheight,page){ 

var image=new Image(); 

image.src=ImgD.src; 

if(image.width>0 && image.height>0){ 

  flag=true; 

  if(image.width/image.height>= awidth/aheight){ 

   if(image.width>awidth){

    ImgD.width=awidth; 

    ImgD.height=(image.height*aheight)/image.width; 

   }else{ 

    ImgD.width=image.width;

    ImgD.height=image.height; 

   }

   /*ImgD.alt="bigpic"  */

  } 

  else{ 

   if(image.height>aheight){

    ImgD.height=aheight; 

    ImgD.width=(image.width*awidth)/image.height; 

   }else{ 

    ImgD.width=image.width;

    ImgD.height=image.height; 

   } 

    /*ImgD.alt="bigpic"  */ 

  } 

}

}



function limitheight(ImgD,height){
var image=new Image(); 
image.src=ImgD.src;
if(image.height>height){
	widthed=height*image.width/image.height;
	ImgD.width=widthed;
	ImgD.height=height;
}
}


function makeup(r,x){
				var url=r;
				var img=document.getElementById("pushimg");
				img.src=url;
				img.jqimg=url;
				document.getElementById("pushimgurl").href=x;
}



function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}




var vmin=2; //移动的最小速度
var vmax=5;　//移动的最大速度
var vr=3;
var timer1;
var jobads;
function move_ad(Forum_ads_3,Forum_ads_4,Forum_ads_5,Forum_ads_6)
{
document.write('<div id="jobads" style="height:49px;left:178px;position:absolute;top:1237px;width:70px; z-index:1000">');
document.write('<a href="' + Forum_ads_4 + '" target="_blank" onmouseover=stopme("jobads"); onmouseout=movechip("jobads");>');
document.write('<img src="' + Forum_ads_3 + '" border="0" width="' + Forum_ads_5 + '" height="' + Forum_ads_6 + '"></a></div>');
jobads();
}
function jobads()
{
if(navigator.appName.indexOf("Internet Explorer")!=-1)
{
 if(parseInt(navigator.appVersion.substring(0,1))>=4) brOK=navigator.javaEnabled();mie=true;
}
if(navigator.appName.indexOf("Netscape")!=-1)
{
 if(parseInt(navigator.appVersion.substring(0,1))>=4) brOK=navigator.javaEnabled();
}
jobads.named="jobads";
jobads.vx=vmin+vmax*Math.random();
jobads.vy=vmin+vmax*Math.random();
jobads.w=1;
jobads.h=1;
jobads.xx=0;
jobads.yy=0;
jobads.timer1=null;
movechip("jobads");
}
function movechip(chipname)
{
if(brOK)
{
 eval("chip="+chipname);
 if(!mie)
 {
 pageX=window.pageXOffset;
 pageW=window.innerWidth;
 pageY=window.pageYOffset;
 pageH=window.innerHeight;
 } 
 else
 {
 pageX=window.document.body.scrollLeft;
 pageW=window.document.body.offsetWidth-8;
 pageY=window.document.body.scrollTop;
 pageH=window.document.body.offsetHeight;
 }
 chip.xx=chip.xx+chip.vx;
 chip.yy=chip.yy+chip.vy;
 chip.vx+=vr*(Math.random()-0.5);
 chip.vy+=vr*(Math.random()-0.5);
 if(chip.vx>(vmax+vmin)) chip.vx=(vmax+vmin)*2-chip.vx;
 if(chip.vx<(-vmax-vmin)) chip.vx=(-vmax-vmin)*2-chip.vx;
 if(chip.vy>(vmax+vmin)) chip.vy=(vmax+vmin)*2-chip.vy;
 if(chip.vy<(-vmax-vmin)) chip.vy=(-vmax-vmin)*2-chip.vy;
 if(chip.xx<=pageX)
 {
 chip.xx=pageX;
 chip.vx=vmin+vmax*Math.random();
 }
 if(chip.xx>=pageX+pageW-chip.w)
 {
 chip.xx=pageX+pageW-chip.w;
 chip.vx=-vmin-vmax*Math.random();
 }
 if(chip.xx>=680)
 {
 chip.xx=chip.xx-20;
 chip.vx=-vmin-vmax*Math.random();
 }
 if(chip.yy<=pageY)
 {
 chip.yy=pageY;
 chip.vy=vmin+vmax*Math.random();
 }
 if(chip.yy>=pageY+pageH-chip.h)
 {
 chip.yy=pageY+pageH-chip.h;
 chip.vy=-vmin-vmax*Math.random();
 }
 if(!mie)
 {
 eval('document.'+chip.named+'.top ='+chip.yy);
 eval('document.'+chip.named+'.left='+chip.xx);
 }
 else
 {
 eval('document.all.'+chip.named+'.style.pixelLeft='+chip.xx);
 eval('document.all.'+chip.named+'.style.pixelTop ='+chip.yy);
 }
 chip.timer1=setTimeout("movechip('"+chip.named+"')",80);
}
}
function stopme(chipname)
{
if(brOK)
{
 eval("chip="+chipname);
 if(chip.timer1!=null)
 {
 clearTimeout(chip.timer1)
 }
}
}


function printPage() {
  if (window.print) {
	 if(navigator.userAgent.toLowerCase().indexOf('mozilla') != -1)
	 {
		if(navigator.userAgent.toLowerCase().indexOf('msie') !=-1)
		   {
		   // much better browser, so do nothing
		   }

		else
		   {
			if(parseInt(navigator.appVersion)>3 && parseInt(navigator.appVersion)<5)
			{
			  alert('you are using nav4 so print format not supported');
			}
		   }

	 }

	 window.print();
  } else {
	 alert("Sorry, your browser doesn't support this feature.");
  }
}


function locahref(){
	 username = document.getElementById("cusername").value;
	 window.open("check.php?username="+username);
}


function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}

function changsub(id){
	hiddenme=document.getElementsByTagName("li");
	for(i=0;i<hiddenme.length;i++){
		 if(hiddenme[i].className=="sw sub"){
			  hiddenme[i].className="hd sub";
		 }
	}
if(!document.getElementById("sub_"+id)) return;
	document.getElementById("sub_"+id).className="sw sub";
}


function _sendinquiry()
{
    selectedid=_getselecteditem();
	
	var checks=document.getElementsByTagName("input");
	var t=0;
	
	 for(var i=0;i<checks.length;i++)
{
	if(checks[i].id.substring(0,6)=="check_" && checks[i].checked)
        {
          t++;
        }
}

    if(selectedid!=""){
        window.location.href="inquiry_cart_c.php?t="+t+"act=list&id="+selectedid;
    }else
    alert("Please select at least one item to add to cart");
}
//返回选中的产品ID
function _getselecteditem()
{
    var checks=document.getElementsByTagName("input");
    var selectedid="";
    for(var i=0;i<checks.length;i++)
    {
        if(checks[i].id.substring(0,6)=="check_" && checks[i].checked)
        {
            selectedid=selectedid+checks[i].value+"/";
        }
    }
    if(selectedid!="")
        selectedid=selectedid.substring(0,selectedid.length-1);
    return selectedid;
}


function _sendrefresh(){
	var t=document.getElementById(t)[0].value;
	alert(t);
}

function checkSubject(object){
		object.action="inquiry.php?act=send";
		object.submit();
}




function isendmail(obj){
var inquiry=document.getElementById("inquiry").innerHTML;
document.getElementById("myhidden").value=inquiry;
	//alert(document.getElementById("myhidden").value);
	//return false;
    //    obj.action="inquiry.php?act=send";
		obj.submit();
}



function getlicense()
{
  if (document.getElementById('viewlicense').checked==true)
  {
    document.getElementById('license').style.display='';
  }
  else
  {
   document.getElementById('license').style.display='none';
  }
}








var timerID = null; 
var timerRunning = false; 
function stopclock (){ 
if(timerRunning) 
clearTimeout(timerID); 
timerRunning = false;} 
function startclock () { 
stopclock(); 
showtime();} 
function showtime () { 
var now = new Date(); 
var hours = now.getHours(); 

var day  = new Array('星期日','星期一','星期二','星期三','星期四','星期五','星期六');
var month  = new Array('January','February','March','April','May','June','July','August','September','October','November','December');

var minutes = now.getMinutes(); 
var seconds = now.getSeconds();
var timeValue ="";
timeValue +=now.getFullYear()+"年"+(now.getMonth()+1)+"月"+now.getDate()+"日";
timeValue +=" ";
timeValue +=day[now.getDay()];








document.getElementById("thetime").innerHTML=timeValue;  
//document.thetime.innerHTML  = timeValue; 
timerID = setTimeout("showtime()",1000); 
timerRunning = true;} 




   ns4 = (document.layers) ? true : false;
   ie4 = (document.all) ? true : false;
function keyDown(e){
  if(ns4){
  var nkey=e.which;
  var iekey='现在是ns浏览器';
  var realkey=String.fromCharCode(e.which);
}
  if(ie4){
  var iekey=event.keyCode;
  var nkey='现在是ie浏览器';
  var realkey=String.fromCharCode(event.keyCode);
  if(event.keyCode==32){realkey='\' 空格\''}
  if(event.keyCode==13){realkey='\' 回车\''}
  if(event.keyCode==27){ye.fullScreen="false"}
  if(event.keyCode==16){realkey='\' Shift\''}
  if(event.keyCode==17){realkey='\' Ctrl\''}
  if(event.keyCode==18){realkey='\' Alt\''}
}



  // alert('ns浏览器中键值:'+nkey+'\n'+'ie浏览器中键值:'+iekey+'\n'+'实际键为'+realkey);
}
document.onkeydown = keyDown;





var currentpos,timer; 

function initialize(parm) 
{ 
timer=setInterval("scrollwindow('"+parm+"')",16); 
} 
function sc(){ 
clearInterval(timer); 
} 
function scrollwindow(p) 
{
if(p=="top"){
p=-1;	
}else{
p=1;
}
window.scrollBy(0,p); 
} 
document.onmousedown=sc
//document.ondblclick=initialize



function jLoad(theID, urlStr){
	urlStr.indexOf("?")==-1 ? randStr = "?nullid="+Math.round(Math.random()*1000) : randStr = "&nullid="+Math.round(Math.random()*1000);
	urlStr+=randStr;

	$(theID).animate({
		height: 'hide',
		opacity: 'hide'
		}, 'fast', function(){
								$(theID).load(urlStr);
								});
	$(theID).ajaxComplete(function(){
								   $(this).animate({
												   height: 'show',
												   opacity: 'show'
												   }, 'slow');
								   $("#ajaxTips").html("");
								   $("#ajaxTips").removeClass("tipsFocus");
								   });
}



function onc(){
var isIE=!!window.ActiveXObject;
document.getElementById('composition').className='potionon';
}
function onf(){
var isIE=!!window.ActiveXObject;
document.getElementById('composition').className='potionon';
}
function onb(){
document.getElementById('composition').className='potion';
}




function getmin(){
var v=document.getElementsByClassName('sizeandcolorinput');
var num=0;
for(i = 0; i < v.length; i++) {
	num=num+v[i].value;
}
if(isNaN(num) || num==0){
alert('Please enter the number');
return false;
}
}


function moveto(obj){
	if(obj.value==0){
	obj.value='';	
	}
}

function moveout(obj){
	if(isNaN(obj.value) || obj.value==0 || obj.value==''){
	obj.value='0';	
	}
}



function getflasher(name,width,height,src){
document.write('<object codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0" wmode="transparent" id="'+name+'" width="'+width+'" height="'+height+'" classid="clsid:d27cdb6e-ae6d-11cf-96b8-444553540000" ><param name="movie" value="'+src+'" /><param name="quality" value="high" /><embed wmode="transparent" width="'+width+'" height="'+height+'" src="'+src+'" quality="high" pluginspage="http://www.macromedia.com/go/getflashplayer" name="'+name+'" type="application/x-shockwave-flash"  ></embed></object>');
}


function openme(id){
	obj=document.getElementById(id);
	style=obj.style.display
	if(style=="none"){
    document.getElementById(id).style.display="block";
	}else{
	document.getElementById(id).style.display="none";
	}
}

function tofix(){
var tofixid=document.getElementsByClassName('tofixid');
for(n=0;n<tofixid.length;n++){
 var lilength=tofixid[n].getElementsByTagName("li");
 tofixid[n].style.top=-(81+(lilength.length-1)*33)+"px";
}
}


function openme(id){
	obj=document.getElementById(id);
	style=obj.style.display
	if(style=="none"){
    document.getElementById(id).style.display="block";
	}else{
	document.getElementById(id).style.display="none";
	}
}

function player(u, w, h, p, a) {
	if(u=='') return '';
	var w = w ? w : 800;
	var h = h ? h : 520;
	var e = t = c = '';
	if(p == 0) {
		e = 'swf';
	} else if(p == 1) {
		e = 'wma';
	} else if(p == 2) {
		e = 'rm';
	} else {
		e = ext(u);
	}
	if(e == 'rm' || e == 'rmvb' || e == 'ram') {
		t = 'audio/x-pn-realaudio-extend';
	} else if(e == 'wma' || e == 'wmv') {
		t = 'application/x-mplayer2';
		c = 'controls="imagewindow,controlpanel,statusbar"';
	} else {
		if((u.indexOf('.flv')>0 || u.indexOf('.mp4')>0 ) && u.indexOf('?')==-1) return '<object type="application/x-shockwave-flash" data="/vcastr3.swf" width="'+w+'" height="'+h+'" id="vcastr3"><param name="movie" value="/vcastr3.swf"/><param name="wmode" value="transparent"/><param name="allowFullScreen" value="true"/><param name="FlashVars" value="xml=<vcastr><channel><item><source>'+u+'</source><duration></duration><title></title></item></channel><config><isAutoPlay>'+(a ? 'true' : 'false')+'</isAutoPlay><controlPanelBgColor>0x333333</controlPanelBgColor><isShowAbout>false</isShowAbout></config></vcastr>"/></object>';
		t = 'application/x-shockwave-flash';
		c = 'quality="high" extendspage="http://get.adobe.com/flashplayer/" allowfullscreen="true" wmode="transparent"';
	}
	return '<embed src="'+u+'" width="'+w+'" height="'+h+'" type="'+t+'" autostart="'+(a ? 'true' : 'false')+'" '+c+'></embed>';
}


function entervalue(obj,text){
	var v=obj.value;
    if(obj.value==''){
	obj.value=v;	
	}else{
     if(obj.value==v)obj.value='';
	}
	
	

	
	
}

