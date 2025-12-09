function SetCookie(cookieName, cookieValue, nHours)
{ 
var today = new Date(); 
var expire = new Date(); 
if (nHours == null || nHours == 0) 
nHours = 1; 
expire.setTime(today.getTime() + 1000 * 60 * 60 * 24 * nHours); 
document.cookie = cookieName + "=" + escape(cookieValue) + ";expires=" + expire.toGMTString(); 
} 

function ReadCookie(cookieName)
{ 
var theCookie = "" + document.cookie; 
var ind = theCookie.indexOf(cookieName); 
if (ind == - 1 || cookieName == "") 
return ""; 
var ind1 = theCookie.indexOf(';', ind); 
if (ind1 == - 1) 
ind1 = theCookie.length; 
return unescape(theCookie.substring(ind + cookieName.length + 1, ind1)); 
}

function readCookie(name){
  var cookieValue = "";
  var search = name + "=";
  if(document.cookie.length > 0){ 
    offset = document.cookie.indexOf(search);
    if (offset != -1){ 
      offset += search.length;
      end = document.cookie.indexOf(";", offset);
      if (end == -1) end = document.cookie.length;
      cookieValue = unescape(document.cookie.substring(offset, end))
    }
  }
  return cookieValue;
}

function setListStyle(style)
{

	
}

function setPageOrder(order)
{
	SetCookie('o',order,'1');
    location.href=location.href;
}

function setPageSize(size)
{

}

function initStatus() {
	var o=ReadCookie('o');
	if (o == '1') {
	    $("#priceUp").addClass('cur');
	}
	else if (o == '2') {
	    $("#priceDown").addClass('cur');
	}
	else {
	    $("#defaultOrder").addClass('cur');
    }
	
}

function txtbox_getFocus(e)
{
    //e.className='redborder';
    e.focus();
}

function txtbox_onlyNumber()
{
    return event.keyCode>=48 && event.keyCode<=57;
}

