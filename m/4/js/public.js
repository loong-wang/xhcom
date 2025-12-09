function getKF(){
	kfurl="http://p.qiao.baidu.com/cps/chat?siteId=12391539&userId=1146155";
	if(navigator.userAgent.match(/(iPhone|iPod|Android|ios)/i)){
      window.open(kfurl);
	}else{
	var iTop = (window.screen.availHeight - 30 - 600) / 2;
	var iLeft = (window.screen.availWidth - 10 - 800) / 2;
window.open(kfurl,'newwindow', 'height=600, width=800,toolbar=no, menubar=no, scrollbars=no, resizable=no,location=n o, status=no,top=' + iTop + ',left=' + iLeft);
    }
}
$(function () {
    var mySwiper = $('#banner .swiper-container').swiper({
        autoplay: 5000,
        loop: true,
        speed: 2000,
        calculateHeight: true,
        grabCursor: true,
        pagination: '.bannerpagination',
        paginationClickable: true,
        nextButton: '.swiper-button-next',
        prevButton: '.swiper-button-prev',
        spaceBetween: 30,
        progress: true,
        onProgressChange: function (swiper) {
        },
        onTouchStart: function (swiper) {
            for (var i = 0; i < swiper.slides.length; i++) {
                swiper.setTransition(swiper.slides[i], 0);
            }
        },
        onSetWrapperTransition: function (swiper, speed) {
            for (var i = 0; i < swiper.slides.length; i++) {
                swiper.setTransition(swiper.slides[i], speed);
            }
        }
    });

    $('#banner .arrow-left').on('click', function (e) {
        e.preventDefault()
        mySwiper.swipePrev()
    })
    $('#banner .arrow-right').on('click', function (e) {
        e.preventDefault()
        mySwiper.swipeNext()
    })
});
function SeachNews() {
    var seachtext = $("#seachtext").val();
    if (seachtext == "" || seachtext == undefined) {
        showtings("请输入您要搜索的关键词！");
        $("#seachtext").focus();
    } else {
        var str = base64.base64encode(base64.utf16to8(seachtext));
        for (var i = 0; i < str.indexOf("+"); i++) {
            str = str.replace("+", "%2B");
        }
        window.location = "/index.php";
    }
}
document.onkeydown = function (e) {
    var keyCode;
    var element;
    /*ie support event&keyCode*/
    keyCode = event.keyCode;
    element = event.srcElement;
    if (keyCode == 13 && element.type == 'text') {
        $(".sou01").click();
    } if (keyCode == 37) {
        for (var k = 1; k < 12; k++) {
            if (k < 10) {
                if ($("#Shm0" + k).is(":focus")) {
                    $("#Shm0" + ((k > 1) ? (k - 1) : k)).focus();
                    break;
                }
            } else {
                if ($("#Shm" + k).is(":focus")) {
                    if ((k - 1) < 10) {
                        $("#Shm0" + (k - 1)).focus();
                    } else {
                        $("#Shm" + (k - 1)).focus();
                    }
                    break;
                }
            }
        }
    }
    else if (keyCode == 39) {
        for (var j = 1; j < 12; j++) {
            if (j < 10) {
                if ($("#Shm0" + j).is(":focus")) {
                    if ((j + 1) < 10) {
                        $("#Shm0" + (j + 1)).focus();
                    } else {
                        $("#Shm" + (j + 1)).focus();
                    }
                    break;
                }
            } else {
                if ($("#Shm" + j).is(":focus")) {
                    $("#Shm" + (j + 1)).focus();
                    break;
                }
            }
        }
    }
}
function keyupreplace(_this) {
    if (_this.value.length == 1) {
        _this.value = _this.value.replace(/[^0-9]/g, '');
    } else if (_this.value.substring(0, 1) == "*") {
        _this.value = _this.value.substring(1, _this.value.length-1);
    } else {
        _this.value = _this.value.replace(/[^0-9|*]/g, '');
    }
}
document.onkeyup = function (event) {
    var event = window.event || event;
    var keyCode = event.keyCode;
    if (keyCode == 8) {
        for (var i = 1; i < 12; i++) {
            if (i < 10) {
                if ($("#Shm0" + i).is(":focus")) {
                    $("#Shm0" + ((i > 1) ? (i - 1) : i)).focus();
                    break;
                }
            } else {
                if ($("#Shm" + i).is(":focus")) {
                    if ((i - 1) < 10) {
                        $("#Shm0" + (i - 1)).focus();
                    } else {
                        $("#Shm" + (i - 1)).focus();
                    }
                    break;
                }
            }
        }
    }
}
var pageindex = 1;
$(document).ready(function () {
    $(".nav-btn").click(function () {
       window.history.back();return false;
    });
    $(".nav-btn2").click(function () {
        window.location = "/index.php";
    });
    $(window).scroll(function () {
        var st = $(this).scrollTop();
        var wheight = $(window).height();
        if (parseInt(st) >= parseInt(wheight) - 40) {
            $(".webFooter_backtop").show();
        } else {
            $(".webFooter_backtop").hide();
        }
    });
    $(".homeProul li").click(function () {
        $(".homeProul li").find(".homeProul_02").hide();
        $(".homeProul li").find(".homeProul_01").show();
        $(this).find(".homeProul_02").show();
        $(this).find(".homeProul_01").hide();
    });
    $(".homeProul02 li").click(function () {
        $(".homeProul02 li").find(".homeProul02_02").hide();
        $(".homeProul li").find(".homeProul02_01").show();
        $(this).find(".homeProul02_02").show();
        $(this).find(".homeProul02_01").hide();
    });
    $(".QvlistProul li").click(function () {
        $(".QvlistProul li").find(".QvlistProul_02").hide();
        $(".QvlistProul li").find(".QvlistProul_01").show();
        $(this).find(".QvlistProul_02").show();
        $(this).find(".QvlistProul_01").hide();
    });
    //    $(".homeProul li").bind({
    //        mouseenter: function () {
    //            $(this).find(".homeProul_02").show();
    //            $(this).find(".homeProul_01").hide();
    //        },
    //        mouseleave: function () {
    //            $(this).find(".homeProul_02").hide();
    //            $(this).find(".homeProul_01").show();
    //        }
    //    });
    //    $(".homeProul02 li").bind({
    //        mouseenter: function () {
    //            $(this).find(".homeProul02_02").show();
    //            $(this).find(".homeProul02_01").hide();
    //        },
    //        mouseleave: function () {
    //            $(this).find(".homeProul02_02").hide();
    //            $(this).find(".homeProul02_01").show();
    //        }
    //    });
    //    $(".QvlistProul li").bind({
    //        mouseenter: function () {
    //            $(this).find(".QvlistProul_02").show();
    //            $(this).find(".QvlistProul_01").hide();
    //        },
    //        mouseleave: function () {
    //            $(this).find(".QvlistProul_02").hide();
    //            $(this).find(".QvlistProul_01").show();
    //        }
    //    });
    $("#seachInputMhValueShow").click(function () {
        $("#popSearch").show();
    });
    $(".back_icon").click(function () {
        $("#popSearch").hide();
    });
    $("#mhseach").click(function () {
        $(this).addClass('curr');
        $("#jzseach").removeClass('curr');
        $(".index_seach2").show();
        $("#proClassTab1").hide();
    });
    $("#jzseach").click(function () {
        $(this).addClass('curr');
        $("#mhseach").removeClass('curr');
        $(".index_seach2").hide();
        $("#proClassTab1").show();
    });

    $(".proClassTabListConment").click(function () {
  //     onclickcom();
    });
    $("#proClassTabList0 ul li").click(function () {
        // var bodyheight = window.screen.height - 5.6 * 16;
        $("body").height();
        $("body").css("overflow-y", "hidden");
        $(".Center").height();
        $(".Center").css("overflow-y", "hidden");
        if ($(this).index() == 5) {
            $('.proClassTabListConment1').toggle();
            $('.proClassTabListCount1').css("left", "10%");
            $('.proClassTabListConment').toggle();
        } else {
            $("#proClassTabList0 ul li").removeClass("active");
            //            $("#proClassTabList0 ul li").eq(0).find("img").attr("src", "img/jiantou2.png");
            //            $("#proClassTabList0 ul li").eq(1).find("img").attr("src", "img/jiantou2.png");
            //            $("#proClassTabList0 ul li").eq(2).find("img").attr("src", "img/jiantou2.png");
            $('.proClassTabListConment').height();
            $('.proClassTabListConment').toggle();
            $('#proClassTabList1>div:eq(' + ($(this).index()) + ')').show().siblings().toggle();
            $(this).addClass("active");
            //$(this).find("img").attr("src", "img/jiantou1.png");
            ////$('.proClassTabSubmit').show();
            var nheight = "100%";
            if ($(this).index() == 0) { nheight = "100%"; }
            else if ($(this).index() == 1) { nheight = "100%"; }
            else if ($(this).index() == 2) { nheight = "100%"; }
            $('.proClassTabConment:eq(' + ($(this).index()) + ')').css("height", nheight).siblings().css("height", "0px");
        }
    });
    $("#QxSeachTj").click(function () {
        $('.proClassTabListConment').hide();
        $("body").css("height", "100%");
        $('body').css("overflow", "auto");
        $(".Center").css("height", "auto");
        $(".Center").css("overflow", "auto");
        if ($("#proClassTabList0 ul li").index() == 3) {
        } else {
            //            $("#proClassTabList0 ul li").eq(0).find("img").attr("src", "img/jiantou2.png");
            //            $("#proClassTabList0 ul li").eq(1).find("img").attr("src", "img/jiantou2.png");
            //            $("#proClassTabList0 ul li").eq(2).find("img").attr("src", "img/jiantou2.png");
        }
    });
    $("#seachInputMhValue").focus(function () {
        var value = $("#seachInputMhValue").val();
        if (value != "") {
            $(".index_seach").find(".mohu").find("i").hide();
        } else {
            $(".index_seach").find(".mohu").find("i").show();
        }
    });

    $(".proinfo_bottom_title a").click(function () {
        $(this).addClass('select_hover').siblings().removeClass('select_hover');
        $('.proinfo_bottom_conment>div:eq(' + ($(this).index()) + ')').show().siblings().hide();
    });
    $(".proClassGj_list_title a").click(function () {
        $(this).addClass('select').siblings().removeClass('select');
        $('.proClassGj_list_conment>table:eq(' + ($(this).index()) + ')').show().siblings().hide();
    });
    getcardsc();
    getcardLL();
});
function goUrl(url) {
    window.location.href = url;
}
function getUrlParam(name) {
    var reg = new RegExp("(^|&)" + name + "=([^&]*)(&|$)"); //构造一个含有目标参数的正则表达式对象  
    var r = window.location.search.substr(1).match(reg); //匹配目标参数  
    if (r != null) return unescape(getCharFromUtf8(r[2])); return null; //返回参数值 
}
//将URL中的UTF-8字符串转成中文字符串  
function getCharFromUtf8(str) {
    var cstr = "";
    var nOffset = 0;
    if (str == "")
        return "";
    str = str.toLowerCase();
    nOffset = str.indexOf("%e");
    if (nOffset == -1)
        return str;
    while (nOffset != -1) {
        cstr += str.substr(0, nOffset);
        str = str.substr(nOffset, str.length - nOffset);
        if (str == "" || str.length < 9)
            return cstr;
        cstr += utf8ToChar(str.substr(0, 9));
        str = str.substr(9, str.length - 9);
        nOffset = str.indexOf("%e");
    }
    return cstr + str;
}

//将编码转换成字符  
function utf8ToChar(str) {
    var iCode, iCode1, iCode2;
    iCode = parseInt("0x" + str.substr(1, 2));
    iCode1 = parseInt("0x" + str.substr(4, 2));
    iCode2 = parseInt("0x" + str.substr(7, 2));
    return String.fromCharCode(((iCode & 0x0F) << 12) | ((iCode1 & 0x3F) << 6) | (iCode2 & 0x3F));
}
//写Cookie
function addCookie(objName, objValue, objHours) {
    var str = objName + "=" + escape(objValue);
    if (objHours > 0) {//为0时不设定过期时间，浏览器关闭时cookie自动消失
        var date = new Date();
        var ms = objHours * 3600 * 1000;
        date.setTime(date.getTime() + ms);
        str += "; expires=" + date.toGMTString();
    }
    document.cookie = str;
}

//读Cookie
function getCookie(objName) {//获取指定名称的cookie的值
    var arrStr = document.cookie.split("; ");
    for (var i = 0; i < arrStr.length; i++) {
        var temp = arrStr[i].split("=");
        if (temp[0] == objName) return unescape(temp[1]);
    }
    return "";
}
function seachkey(key, seachnum) {
    var yys = key.yys;
    var keyseach = key;
    if (key.jq != "" || key.mh != "" || key.hd != "0" || key.price != "0" || key.gz != "0" || key.ws != "0" || key.sr != "0" || key.num != "10" || key.jx != "999") {
        key = JSON.stringify(key);
        var url = $("#hidcardlist").val();
        var isshow = $("#hidisshow").val();
        if (seachnum != undefined && seachnum != "") { url = seachnum; }
        url = base64.base64decode(base64.utf16to8(url));
        if (yys == "2") { yys = "1" } else if (yys == "3") { yys = "2" } else if (yys == "4") { yys = "3" } else { yys = "0" }
        url = url.replace("&ctype=1", "").replace("&ctype=0", "").replace("&ctype=2", "").replace("&ctype=3", "").replace("&ctype=4", "");
        if (yys != "0") {
            url = url + "&ctype=" + yys;
        }
        var str = base64.base64encode(base64.utf16to8(key)); //64位编码
        for (var i = 0; i < str.indexOf("+"); i++) {
            str = str.replace("+", "%2B"); //替换“+”识别为空格
        }
        if (isshow != undefined && isshow != null && isshow != "") {
            url += "&isshow=" + isshow
        }
        url += "&key=" + str;
    } else {
        var keyword = $("#search").val();
        if (keyword == "输入你所搜的号码") { keyword = ""; }
        if (keyword != "") {
            var ctype = $(".sear_top").find(".sear_topa_select").attr("title");
            keyword += "&" + keyseach.jg + "&" + keyseach.td + "&" + keyseach.no
            var strkey = base64.base64encode(base64.utf16to8(keyword)); //64位编码
            for (var j = 0; j < strkey.indexOf("+"); j++) {
                strkey = strkey.replace("+", "%2B"); //替换“+”识别为空格;
            }
            var rywzCard = $("#rywzCard").val();
            if (seachnum != undefined && seachnum != "") { url = seachnum; }
            var ctypenum = getUrlParam("ctype");
            ctypenum = (ctypenum != null && ctypenum != undefined && ctypenum != "") ? ctypenum + "" : "0";
            url = "/index.php";
        } else {
            key = JSON.stringify(key);
            var url = $("#hidcardlist").val();
            var isshow = $("#hidisshow").val();
            if (seachnum != undefined && seachnum != "") { url = seachnum; }
            url = base64.base64decode(base64.utf16to8(url));
            if (yys == "2") { yys = "1" } else if (yys == "3") { yys = "2" } else if (yys == "4") { yys = "3" } else { yys = "0" }
            url = url.replace("&ctype=1", "").replace("&ctype=0", "").replace("&ctype=2", "").replace("&ctype=3", "").replace("&ctype=4", "");
            if (yys != "0") {
                url = url + "&ctype=" + yys;
            }
            var str = base64.base64encode(base64.utf16to8(key)); //64位编码
            for (var i = 0; i < str.indexOf("+"); i++) {
                str = str.replace("+", "%2B"); //替换“+”识别为空格
            }
            if (isshow != undefined && isshow != null && isshow != "") {
                url += "&isshow=" + isshow
            }
            url += "&key=" + str;
        }
    }
    window.location = url;
}

/*卡号搜索*/
$(function () {
    var key = { 'jq': '', 'mh': '', 'ismw': 0, 'hd': '0', 'price': '0', 'gz': '0', 'ws': '0', 'sr': '0', 'num': '10', 'td': '10', 'jx': '999', 'no': '4', 'yys': '0', 'jg': '' };
    var hidkeyjson = $("#hidkeyjson").val();
    if (hidkeyjson != "" && hidkeyjson != undefined) {
        var keyjson = base64.base64decode(base64.utf16to8(hidkeyjson));
        key = jQuery.parseJSON(keyjson);
    }
    var hidseachjson = $("#hidseachjson").val();
    if (hidseachjson != "" && hidseachjson != undefined) {
        var hidseachlist = hidseachjson.split('&');
        $("#search").val(hidseachlist[0]);
        if (hidseachlist.length > 1) {
            key.jg = hidseachlist[1];
            key.td = hidseachlist[2];
            key.no = hidseachlist[3];
        }
    }
    if (key.jq != '') {
        var jqstr = "";
        var jqlist = key.jq.split('|');
        for (var r = 0; r < jqlist.length; r++) {
            if (r < 9) {
                $("#Shm0" + (r + 1)).val(jqlist[r]);
            } else {
                $("#Shm" + (r + 1)).val(jqlist[r]);
            }
            if (jqlist[r] != "" && jqlist[r] != undefined) {
                jqstr += jqlist[r];
            } else {
                jqstr += "_";
            }
        }
        if (jqstr != "") {
            //seaselect.html(seaselect.html() + "<a href='javascript:void(0);' class='selectHd'><em>" + jqstr + "</em><i>×</i></a>");
        }
    }
    if (key.mh != '') {
        $("#seachInputMhValue").val(key.mh);
    }
    if (key.ismw == 1) {
        $("input[name='seachMw']:checked").val("on");
    }
    $(".seachSx").each(function () {
        if ($(this).attr("title") == key.no) {

            var sxtitle = "价格升序";
            if ($(this).attr("title") == "0") {
                sxtitle = "号码升序";
            } else if ($(this).attr("title") == "1") {
                sxtitle = "号码降序";
            } else if ($(this).attr("title") == "2") {
                sxtitle = "价格升序";
            } else if ($(this).attr("title") == "3") {
                sxtitle = "价格降序";
            }
            $("#proClassTabList0").find("li").eq(2).html(sxtitle + "<img src='img/f3j.png' />");
            $("#proClassTabList0").find("li").eq(2).css("color", "#ff2a06");
        } else {
            $(this).removeClass("Select");
        }
    });
    //    $(".seachHd").each(function () {
    //        if ($(this).attr("title") == key.hd) {
    //            $(this).addClass("Select");
    //            $(this).find("samp").remove();
    //            $(this).append("<samp>√</samp>");
    //            $(this).siblings().find("samp").remove();
    //            if (key.hd != "0") {
    //                $("#Shm01").val(key.hd.substring(0, 1));
    //                $("#Shm02").val(key.hd.substring(1, 2));
    //                $("#Shm03").val(key.hd.substring(2, 3));
    //                $("#proClassTabList0").find("li").eq(1).html($(this).attr("title") + "<img src='img/jiantou2.png' />");
    //                $("#proClassTabList0").find("li").eq(1).css("color", "#ff2a06");
    //                //seaselect.html(seaselect.html() + "<a href='javascript:void(0);' class='selectHd'><em>" + $(this).attr("title") + "</em><i>×</i></a>");
    //            }
    //        } else {
    //            $(this).removeClass("Select");
    //        }
    //    });
    $(".seachPrice").each(function () {
        if ($(this).attr("title") == key.price) {
            $(this).addClass("Select");
            $(this).find("samp").remove();
            $(this).append("<samp>√</samp>");
            $(this).siblings().find("samp").remove();
            if (key.price != "0") {
                var seachprice = $(this).attr("title");
                if (seachprice.split('_')[1] == "1000000") {
                    seachprice = seachprice.split('_')[0] + "_1万以上";
                } else {
                    seachprice = seachprice + "元";
                }
                $("#proClassTabList0").find("li").eq(2).html(seachprice + "<img src='img/jiantou2.png' />");
                $("#proClassTabList0").find("li").eq(2).css("color", "#ff2a06");
                //seaselect.html(seaselect.html() + "<a href='javascript:void(0);' class='selectPrice'><em>" + seachprice + "</em><i>×</i></a>");
            }
        } else {
            $(this).removeClass("Select");
        }
    });
    $(".seachGz").each(function () {
        if ($(this).attr("title") == key.gz) {
            if (key.gz != "0") {
                $("#proClassTabList0").find("li").eq(1).html($(this).html() + "<img src='img/f3j.png' />");
                $("#proClassTabList0").find("li").eq(1).css("color", "#ff2a06");
                //seaselect.html(seaselect.html() + "<a href='javascript:void(0);' class='selectHd'><em>" + $(this).attr("title") + "</em><i>×</i></a>");
            }
            $(this).addClass("Select");
            $(this).find("samp").remove();
            $(this).append("<samp>√</samp>");
            $(this).siblings().find("samp").remove();
        } else {
            $(this).removeClass("Select");
        }
    });
    //    $(".seachGz").each(function () {
    //        if ($(this).attr("title") == key.gz) {
    //            $(this).addClass("Select");
    //            $(this).find("samp").remove();
    //            $(this).append("<samp>√</samp>");
    //            $(this).siblings().find("samp").remove();
    //            if (key.gz != "0") {
    //                $("#proClassTabList0").find("li").eq(3).html($(this).html() + "<img src='img/jiantou2.png' />");
    //                $("#proClassTabList0").find("li").eq(3).css("color", "#ff2a06");
    //                //seaselect.html(seaselect.html() + "<a href='javascript:void(0);' class='selectGz'><em>" + $(this).html() + "</em><i>×</i></a>");
    //            }
    //        } else {
    //            $(this).removeClass("Select");
    //        }
    //    });
    $(".seachWs").each(function () {
        if ($(this).attr("title") == key.ws) {
            $(this).addClass("Select");
            $(this).find("samp").remove();
            $(this).append("<samp>√</samp>");
            $(this).siblings().find("samp").remove();
            if (key.ws != "0") {
                //$("#proClassTabList0").find("li").eq(3).html($(this).attr("title") + "<img src='img/jiantou2.png' />");
                //seaselect.html(seaselect.html() + "<a href='javascript:void(0);' class='selectWs'><em>" + $(this).attr("title") + "</em><i>×</i></a>");
            }
        } else {
            $(this).removeClass("Select");
        }
    });
    $(".seachSr").each(function () {
        if ($(this).attr("title") == key.sr) {
            $(this).addClass("Select");
            $(this).find("samp").remove();
            $(this).append("<samp>√</samp>");
            $(this).siblings().find("samp").remove();
            if (key.sr != "0") {
                $("#proClassTabList0").find("li").eq(4).html($(this).html() + "<img src='img/jiantou2.png' />");
                $("#proClassTabList0").find("li").eq(4).css("color", "#ff2a06");
                //seaselect.html(seaselect.html() + "<a href='javascript:void(0);' class='selectSr'><em>" + $(this).html() + "</em><i>×</i></a>");
            }
        } else {
            $(this).removeClass("Select");
        }
    });
    $(".seachNum").each(function () {
        if ($(this).attr("title") == key.num) {
            $(this).addClass("Select");
            $(this).find("samp").remove();
            $(this).append("<samp>√</samp>");
            $(this).siblings().find("samp").remove();
            if (key.num != "10") {
                $("#proClassTabList0").find("li").eq(6).html($(this).html() + "<img src='img/jiantou2.png' />");
                $("#proClassTabList0").find("li").eq(6).css("color", "#ff2a06");
                //seaselect.html(seaselect.html() + "<a href='javascript:void(0);' class='selectNum'><em>" + $(this).html() + "</em><i>×</i></a>");
            }
        } else {
            $(this).removeClass("Select");
        }
    });
    $(".seachTd").each(function () {
        if ($(this).attr("title") == key.td) {
            $(this).addClass("Select");
            $(this).find("samp").remove();
            $(this).append("<samp>√</samp>");
            $(this).siblings().find("samp").remove();
            if (key.td != "10") {
                $("#proClassTabList0").find("li").eq(5).html($(this).html() + "<img src='img/jiantou2.png' />");
                $("#proClassTabList0").find("li").eq(5).css("color", "#ff2a06");
                //seaselect.html(seaselect.html() + "<a href='javascript:void(0);' class='selectTd'><em>" + $(this).html() + "</em><i>×</i></a>");
            }
        } else {
            $(this).removeClass("Select");
        }
    });
    $(".seachJx").each(function () {
        if ($(this).attr("title") == key.jx) {
            $(this).addClass("Select");
            $(this).find("samp").remove();
            $(this).append("<samp>√</samp>");
            $(this).siblings().find("samp").remove();
            if (key.jx != "999") {
                $("#proClassTabList0").find("li").eq(7).html($(this).html() + "<img src='img/jiantou2.png' />");
                $("#proClassTabList0").find("li").eq(7).css("color", "#ff2a06");
                //seaselect.html(seaselect.html() + "<a href='javascript:void(0);' class='selectJx'><em>" + $(this).html() + "</em><i>×</i></a>");
            }
        } else {
            $(this).removeClass("Select");
        }
    });
    $(".seachYys").each(function () {

        var ctypenum = getUrlParam("ctype");
        ctypenum = (ctypenum != null && ctypenum != undefined && ctypenum != "") ? ctypenum + "" : "0";
        if (key.yys != "0") {
            
        } else if (ctypenum == "1") {
            key.yys = "2"
        } else if (ctypenum == "2") {
            key.yys = "3"
        } else if (ctypenum == "3") {
            key.yys = "4"
        }
        if ($(this).attr("title") == key.yys) {
            $(this).addClass("Select");
            if (key.yys != "0") {
                $("#proClassTabList0").find("li").eq(0).html($(this).html() + "<img src='img/f3j.png' />");
                $("#proClassTabList0").find("li").eq(0).css("color", "#ff2a06");
                //seaselect.html(seaselect.html() + "<a href='javascript:void(0);' class='seachYys'><em>" + $(this).html() + "</em><i>×</i></a>");
            }
            $(this).find("samp").remove();
            $(this).append("<samp>√</samp>");
            $(this).siblings().find("samp").remove();
        } else {
            $(this).removeClass("Select");
        }
    });

    if (key.no == "0") {
        $("#hmAsc0").addClass("Select");
        $("#jgAsc0").removeClass("Select");
        $("#hmAsc1").removeClass("Select");
        $("#jgAsc1").removeClass("Select");
        $("#hmAsc0").append("<samp>√</samp>");
    } else if (key.no == "1") {
        $("#hmAsc0").removeClass("Select");
        $("#jgAsc0").removeClass("Select");
        $("#hmAsc1").addClass("Select");
        $("#jgAsc1").removeClass("Select");
        $("#hmAsc1").append("<samp>√</samp>");
    } else if (key.no == "2") {
        $("#hmAsc0").removeClass("Select");
        $("#jgAsc0").addClass("Select");
        $("#hmAsc1").removeClass("Select");
        $("#jgAsc1").removeClass("Select");
        $("#jgAsc0").append("<samp>√</samp>");
    } else if (key.no == "3") {
        $("#hmAsc0").removeClass("Select");
        $("#jgAsc0").removeClass("Select");
        $("#hmAsc1").removeClass("Select");
        $("#jgAsc1").addClass("Select");
        $("#jgAsc1").append("<samp>√</samp>");
    }
    $("#searchCt").click(function () {
        $(".seachInputJq").val("");
    });
    $("#searchJz").click(function () {
        key.jq = jzform();
        key.mh = ""; key.hd = "0"; key.price = "0"; key.gz = "0"; key.ws = "0"; key.sr = "0"; key.num = "10"; key.td = "10"; key.jx = "999"; key.yys = "0";
        seachkey(key, '');
    });
    $("#seachInputMh").click(function () {
        var MhValue = $("#seachInputMhValue").val();
        if (MhValue == "") {
            showtings("模糊搜索条件不能为空！");
            return false;
        }
        var reg = /^\d+$/;
        if (!reg.test(MhValue)) {
            showtings("模糊搜索条件只能输入数字！");
            return false;
        }
        key.mh = $("#seachInputMhValue").val();
        var seachMw = $("input[name='seachMw']:checked").val();
        key.ismw = (seachMw == 'on') ? 1 : 0;
        key.jq = ""; key.hd = "0"; key.price = "0"; key.gz = "0"; key.ws = "0"; key.sr = "0"; key.num = "10"; key.td = "10"; key.jx = "999"; key.yys = "0";
        seachkey(key, 0);
    });
    $("#CzSeachTj").click(function () {
        key = { 'jq': '', 'mh': '', 'ismw': 0, 'hd': '0', 'price': '0', 'gz': '0', 'ws': '0', 'sr': '0', 'num': '10', 'td': '10', 'jx': '999', 'no': '4', 'yys': '0', 'jg': '' };
        seachkey(key, '');
    });
    $("#QdSeachTj").click(function () {
        seachkey(key, "");
    });
    //    $(".seachHd").click(function () {
    //        var hdvalue = $(this).attr("title");
    //        key.hd = hdvalue; key.jq = ""; key.mh = "";
    //        var seachnum = $(this).parent().parent().find(".seachnum").val();
    //        seachkey(key, seachnum);
    //        $(this).addClass('Select').siblings().removeClass('Select');
    //        $(this).find("samp").remove();
    //        $(this).append("<samp>√</samp>");
    //        $(this).siblings().find("samp").remove();
    //    });

    $(".seachPrice").click(function () {
        var pricevalue = $(this).attr("title");
        key.price = pricevalue; key.jq = ""; key.mh = "";
        var seachnum = $(this).parent().parent().find(".seachnum").val();
        //seachkey(key, seachnum);
        $(this).addClass('Select').siblings().removeClass('Select');
        $(this).find("samp").remove();
        $(this).append("<samp>√</samp>");
        $(this).siblings().find("samp").remove();
    });
    $("#seachInputZdyqj_1").focus(function () {
        $("#seachInputZdyqj").show();
    });
    $("#seachInputZdyqj_2").focus(function () {
        $("#seachInputZdyqj").show();
    });
    $("#seachInputZdyqj").click(function () {
        var pricevalue_1 = $("#seachInputZdyqj_1").val();
        var pricevalue_2 = $("#seachInputZdyqj_2").val();
        if (pricevalue_1 == "") {
            showtings("自定义价格搜索起始条件不能为空！");
            $("#seachInputZdyqj_1").focus();
            return false;
        }
        var reg = /^\d+$/;
        if (!reg.test(pricevalue_1)) {
            showtings("自定义价格搜索起始条件只能输入数字！");
            $("#seachInputZdyqj_1").focus();
            return false;
        }
        if (pricevalue_2 == "") {
            showtings("自定义价格搜索结束条件不能为空！");
            $("#seachInputZdyqj_2").focus();
            return false;
        }
        var reg2 = /^\d+$/;
        if (!reg2.test(pricevalue_2)) {
            showtings("自定义价格搜索结束条件只能输入数字！");
            $("#seachInputZdyqj_2").focus();
            return false;
        }
        key.price = pricevalue_1 + "_" + pricevalue_2; key.jq = ""; key.mh = "";
        //seachkey(key, '');
        $(this).addClass('Select').siblings().removeClass('Select');
    });
    $(".seachGz").click(function () {
        var gzvalue = $(this).attr("title");
        key.gz = gzvalue; key.ws = "0"; key.sr = "0"; key.jq = ""; key.mh = "";
        var seachnum = $(this).parent().parent().find(".seachnum").val();
        seachkey(key, seachnum);
        $(this).addClass('Select').siblings().removeClass('Select');
        $(this).find("samp").remove();
        $(this).append("<samp>√</samp>");
        $(this).siblings().find("samp").remove();
    });

    $(".seachWs").click(function () {
        var wsvalue = $(this).attr("title");
        key.ws = wsvalue; key.gz = "0"; key.sr = "0"; key.jq = ""; key.mh = "";
        //seachkey(key, '');
        $(this).addClass('Select').siblings().removeClass('Select');
        $(this).find("samp").remove();
        $(this).append("<samp>√</samp>");
        $(this).siblings().find("samp").remove();
    });
    $(".seachSr").click(function () {
        var srvalue = $(this).attr("title");
        key.sr = srvalue; key.gz = "0"; key.ws = "0"; key.jq = ""; key.mh = "";
        //seachkey(key, '');
        $(this).addClass('Select').siblings().removeClass('Select');
        $(this).find("samp").remove();
        $(this).append("<samp>√</samp>");
        $(this).siblings().find("samp").remove();
    });
    $(".seachNum").click(function () {
        var numvalue = $(this).attr("title");
        key.num = numvalue; key.jq = ""; key.mh = "";
        //seachkey(key, '');
        $(this).addClass('Select').siblings().removeClass('Select');
        $(this).find("samp").remove();
        $(this).append("<samp>√</samp>");
        $(this).siblings().find("samp").remove();
    });
    $(".seachTd").click(function () {
        var tdvalue = $(this).attr("title");
        key.td = tdvalue; key.jq = ""; key.mh = "";
        //seachkey(key, '');
        $(this).addClass('Select').siblings().removeClass('Select');
        $(this).find("samp").remove();
        $(this).append("<samp>√</samp>");
        $(this).siblings().find("samp").remove();
    });
    $(".seachJx").click(function () {
        var jxvalue = $(this).attr("title");
        key.jx = jxvalue; key.jq = ""; key.mh = "";
        //seachkey(key, '');
        $(this).addClass('Select').siblings().removeClass('Select');
    });
    $(".seachYys").click(function () {
        var tdvalue = $(this).attr("title");
        key.yys = tdvalue; key.jq = ""; key.mh = "";
        var seachnum = $(this).parent().parent().find(".seachnum").val();
        seachkey(key, seachnum);
        $(this).addClass('Select').siblings().removeClass('Select');
        $(this).find("samp").remove();
        $(this).append("<samp>√</samp>");
        $(this).siblings().find("samp").remove();
    });
    $("#hmAsc0").click(function () {
        key.no = 0;
        seachkey(key, '');
        $(this).addClass('Select').siblings().removeClass('Select');
        $(this).find("samp").remove();
        $(this).append("<samp>√</samp>");
        $(this).siblings().find("samp").remove();
    });
    $("#jgAsc0").click(function () {
        key.no = 2;
        seachkey(key, '');
        $(this).addClass('Select').siblings().removeClass('Select');
        $(this).find("samp").remove();
        $(this).append("<samp>√</samp>");
        $(this).siblings().find("samp").remove();
    });
    $("#hmAsc1").click(function () {
        key.no = 1;
        seachkey(key, '');
        $(this).addClass('Select').siblings().removeClass('Select');
        $(this).find("samp").remove();
        $(this).append("<samp>√</samp>");
        $(this).siblings().find("samp").remove();
    });
    $("#jgAsc1").click(function () {
        key.no = 3;
        seachkey(key, '');
        $(this).addClass('Select').siblings().removeClass('Select');
        $(this).find("samp").remove();
        $(this).append("<samp>√</samp>");
        $(this).siblings().find("samp").remove();
    });
    $(".seach_select").find("label a").click(function () {
        $("#seach_select").find("span").html("");
        key = { 'jq': '', 'mh': '', 'ismw': 0, 'hd': '0', 'price': '0', 'gz': '0', 'ws': '0', 'sr': '0', 'num': '10', 'td': '10', 'jx': '999', 'no': '2', 'yys': '0', 'jg': '' };
        seachkey(key, '');
    });
    $(".sear_top").find("a").click(function () {
        $(this).addClass('sear_topa_select').siblings().removeClass('sear_topa_select');
        //         $('.keySearch>div:eq(' + ($(this).index()) + ')').show().siblings().hide();
    });
    $("#searchTop").keydown(function (event) {
        if (event.which == "13")
            $(".sou01").click();
    });
    $("#searchTop").blur(function () {
        $(".sou01").focus();
    });
    $(".sou01").click(function () {
        var ctype = $(".sear_top").find(".sear_topa_select").attr("title");
        var reg = /^\d+$/;
        var key = $("#searchTop").val();
        if (!reg.test(key)) {
            showtings("你所搜的号码只能是数字！");
            $("#searchTop").focus();
        } else {
            var str = base64.base64encode(base64.utf16to8(key)); //64位编码
            for (var i = 0; i < str.indexOf("+"); i++) {
                str = str.replace("+", "%2B"); //替换“+”识别为空格
            }
            var rywzCard = $("#rywzCard").val();
            var url = "/index.php";
            window.location = url;
        }
    });
    $(".hotSearch").find("a").click(function () {
        var title = $(this).attr("title");
        if (title != "" && title != undefined) {
            var ctype = 0;
            if (title == "1390") { ctype = 1; }
            var url = "/index.php";
            if (title == "1390") {
                key.hd = title;
                key = JSON.stringify(key);
                var str = base64.base64encode(base64.utf16to8(key)); //64位编码
                for (var i = 0; i < str.indexOf("+"); i++) {
                    str = str.replace("+", "%2B"); //替换“+”识别为空格
                }
                url += "&key=" + str;
            } else if (parseInt(title) > 0 && parseInt(title) < 30) {
                key.gz = title;
                key = JSON.stringify(key);
                var str = base64.base64encode(base64.utf16to8(key)); //64位编码
                for (var i = 0; i < str.indexOf("+"); i++) {
                    str = str.replace("+", "%2B"); //替换“+”识别为空格
                }
                url += "&key=" + str;
            } else if (title == "8888") {
                url += "&seach=" + base64.base64encode(base64.utf16to8(title));
            }
            window.location = url;
        }
    });
    $(".proClassQv_Seach").find("a").click(function () {
        var qinglv = $("#qinglv").val();
        var reg = /^((\+?(86|86-))?(13|14|15|18|17)[0-9]{9})$/;
        if (!reg.test(qinglv)) {
            showtings("请输入正确的11位手机号码！");
            $("#qinglv").focus();
        } else {
            var str = base64.base64encode(base64.utf16to8(qinglv)); //64位编码
            for (var i = 0; i < str.indexOf("+"); i++) {
                str = str.replace("+", "%2B"); //替换“+”识别为空格
            }
            var url ="/index.php";
            window.location = url;
        }
    });
    $(".proClassQv_Link").find("a").click(function () {
        var qinglv = $(this).attr("title");
        var reg = /^\d+$/;
        //var reg = /^((\+?(86|86-))?(13|14|15|18|17)[0-9]{9})$/;
        if (!reg.test(qinglv)) {
            alert("只能输入数字！");
        } else {
            var str = base64.base64encode(base64.utf16to8(qinglv)); //64位编码
            for (var i = 0; i < str.indexOf("+"); i++) {
                str = str.replace("+", "%2B"); //替换“+”识别为空格
            }
            var url = "/index.php";
            window.location = url;
        }
    });
    $(".proClassTab_gengduo").click(function () {
        $("#proClassTab_guize").css("height", "auto");
        $("#proClassTab_guize").css("overflow", "auto");
        $("#proClassTab_gengduoli").hide();
    });
    $("#dz_pro").change(function () {
        $.ajax({
            url: "/Tools/Method/Ajax.ashx?action=getcitylist",
            type: "post",
            data: {
                "dz_pro": $("#dz_pro").val()
            },
            success: function (msg) {
                var arr = msg.split("|");
                if (arr[0] == "1") {
                    $("#dz_city").html(arr[1]);
                } else if (arr[0] == "0") {
                    $("#dz_city").html("<option value='0'>默认</option>");
                }
            }
        });
    });
    $(".proClassGj_Seach").find("a").click(function () {
        var qinglv = $("#qinglv").val();
        var reg = /^((\+?(86|86-))?(13|14|15|18|17)[0-9]{9})$/;
        if (!reg.test(qinglv)) {
            alert("请输入正确的11位手机号码！");
            $("#qinglv").focus();
        } else {
            var str = base64.base64encode(base64.utf16to8(qinglv)); //64位编码
            for (var i = 0; i < str.indexOf("+"); i++) {
                str = str.replace("+", "%2B"); //替换“+”识别为空格
            }
            var url = "/index.php";
            window.location = url;
        }
    });
    $(".proClassGj_gsd").find("a").click(function () {
        var qinglv = $("#qinglv").val();
        var reg = /^((\+?(86|86-))?(13|14|15|18|17)[0-9]{9})$/;
        if (!reg.test(qinglv)) {
            alert("请输入正确的11位手机号码！");
            $("#qinglv").focus();
        } else {
            var str = base64.base64encode(base64.utf16to8(qinglv)); //64位编码
            for (var i = 0; i < str.indexOf("+"); i++) {
                str = str.replace("+", "%2B"); //替换“+”识别为空格
            }
            var url ="/index.php";
            window.location = url;
        }
    });
    $("#isjzss").click(function () {
        var isjz = $("#isjzss").attr("title");
        if (isjz == "0") {
            $("#isjzss").attr("title", "1");
            $("#isjzss").html("精准<label>ˇ</label>");
            $("#search").hide();
            $("#rywzCard").hide();
            $("#jzssshow").show();
        } else {
            $("#isjzss").attr("title", "0");
            $("#isjzss").html("模糊<label>ˇ</label>");
            $("#search").show();
            $("#rywzCard").show();
            $("#jzssshow").hide();
        }
    });
    $("#seachbuttom").click(function () {
        var reg = /^\d+$/;
        var isjz = $("#isjzss").attr("title");
        if (isjz == "1") {
            key.jq = jzform();
          //  key.mh = ""; key.hd = "0"; key.price = "0"; key.gz = "0"; key.ws = "0"; key.sr = "0"; key.num = "10"; key.td = "10"; key.jx = "999"; key.yys = "0";
          // seachkey(key, '');
			$("#search").val(key.jq);
			$("#topsearch").submit();
			
        } else {
            var keystr = $("#search").val();
            if (!reg.test(keystr)) {
                showtings("模糊搜索条件只能输入数字！");
                $("#search").focus();
            } else {
                var str = base64.base64encode(base64.utf16to8(keystr)); //64位编码
                for (var i = 0; i < str.indexOf("+"); i++) {
                    str = str.replace("+", "%2B"); //替换“+”识别为空格
                }
                var rywzCard = $("#rywzCard").val();
                var ctypenum = getUrlParam("ctype");
                ctypenum = (ctypenum != null && ctypenum != undefined && ctypenum != "") ? ctypenum + "" : "0";
                //                key.mh = keystr;
                //                key.ismw = (rywzCard == 2) ? 1 : 0;
                //                key.jq = ""; key.hd = "0"; key.price = "0"; key.gz = "0"; key.ws = "0"; key.sr = "0"; key.num = "10"; key.td = "10"; key.jx = "999"; key.yys = "0";
                //                seachkey(key, 0);
           //     window.location.href = "/index.php";
		   $("#topsearch").submit();
            }
        }
    });
    //    $("#seachbuttom").click(function () {
    //        var reg = /^\d+$/;
    //        var key = $("#search").val();
    //        var isjz = $("#isjzss").attr("title");
    //        if (isjz == "1") {
    //            key = jzform();
    //        } else {
    //            key = $("#search").val();
    //        }
    //        if (!reg.test(key)) {
    //            showtings("你所搜的号码只能是数字！");
    //            $("#search").focus();
    //        } else {
    //            var str = base64.base64encode(base64.utf16to8(key)); //64位编码
    //            for (var i = 0; i < str.indexOf("+"); i++) {
    //                str = str.replace("+", "%2B"); //替换“+”识别为空格
    //            }
    //            var rywzCard = $("#rywzCard").val();
    //            $.ajax({
    //                type: "post",
    //                url: "/Tools/Method/Ajax.ashx?action=setSeachKeyword",
    //                dataType: "json",
    //                data: { "keyword": key },
    //                success: function (data) {
    //                    if (data.status == 1) {
    //                        window.location.href = "/index.php";
    //                    }
    //                    else {
    //                        return false;
    //                    }
    //                },
    //                error: function (XMLHttpRequest, textStatus, errorThrown) {
    //                    return false;
    //                }
    //            });
    //        }
    //    });
    $("#item_noin").find("li").click(function () {
        if ($(this).attr("class") == "itemselect") {
            $(this).removeClass("itemselect");
            $(this).find("span").css({ "background": "#fff", "color": "#aeaeae" });
        } else {
            $(this).addClass("itemselect");
            $(this).find("span").css({ "background": "#ef4047", "color": "#fff" });
        }
        var noinval = "";
        $("#item_noin").find("li").each(function () {
            if ($(this).attr("class") == "itemselect") {
                noinval += ($(this).index() == 0 ? "" : "|") + $(this).attr("data-val");
            }
        });
        $("#item_noin").attr("data-val", noinval);
    });
    $(".lt").click(function () {
        $('.proClassTabListConment').hide();
        //$('.proClassTabListConment1').hide();
        $('.proClassTabListCount1').css("left", "100%");
        setTimeout(function () { $('.proClassTabListConment1').hide(); }, 500);
        $("body").css("height", "100%");
        $('body').css("overflow", "auto");
        $(".Center").css("height", "auto");
        $(".Center").css("overflow", "auto");
    });
    $(".lt2").click(function () {
        //$('.proClassTabListCount2').hide();
        $('.proClassTabListCount2').css("left", "100%");
        setTimeout(function () { $('.proClassTabListCount2').hide(); }, 500);
    });
    $("#attr-item-li").find("li").click(function () {
        $('.proClassTabListCount2').show();
        $('.proClassTabListCount2').css("left", "10%");
        $('.item-li2').hide();
        if ($(this).attr("data-key") == "haoduan") {
            $('#attr_' + $(this).attr("data-key") + $("#item_lanmu").attr("data-val")).show();
        } else {
            $('#attr_' + $(this).attr("data-key")).show();
        }
    });
    $("#attr_lanmu").find("li").click(function () {
        $("#attr_lanmu").find("li").removeClass("attrselect");
        $(this).addClass("attrselect");
        if ($(this).attr("data-key") != "-1") {
            $("#item_lanmu").attr("data-val", $(this).attr("data-key"));
            $("#item_lanmu").find("small").html($(this).find("span").html());
            $("#item_lanmu").find("small").css("color", "#ef4047");
        } else {
            $("#item_lanmu").attr("data-val", "");
            $("#item_lanmu").find("small").html("不限");
            $("#item_lanmu").find("small").css("color", "#333");
        }
        $("#item_haoduan").attr("data-val", "");
        $("#item_haoduan").find("small").html("不限");
        $("#item_haoduan").find("small").css("color", "#333");
        //$('.proClassTabListCount2').hide();
        $('.proClassTabListCount2').css("left", "100%");
        setTimeout(function () { $('.proClassTabListCount2').hide(); }, 500);
    });
    $("#attr_haoduan").find("li").click(function () {
        $("#attr_haoduan").find("li").removeClass("attrselect");
        $(this).addClass("attrselect");
        if ($(this).attr("data-key") != "-1") {
            $("#item_haoduan").attr("data-val", $(this).attr("data-key"));
            $("#item_haoduan").find("small").html($(this).find("span").html());
            $("#item_haoduan").find("small").css("color", "#ef4047");
        } else {
            $("#item_haoduan").attr("data-val", "");
            $("#item_haoduan").find("small").html("不限");
            $("#item_haoduan").find("small").css("color", "#333");
        }
        //$('.proClassTabListCount2').hide();
        $('.proClassTabListCount2').css("left", "100%");
        setTimeout(function () { $('.proClassTabListCount2').hide(); }, 500);
    });
    $("#attr_haoduan2").find("li").click(function () {
        $("#attr_haoduan2").find("li").removeClass("attrselect");
        $(this).addClass("attrselect");
        if ($(this).attr("data-key") != "-1") {
            $("#item_haoduan").attr("data-val", $(this).attr("data-key"));
            $("#item_haoduan").find("small").html($(this).find("span").html());
            $("#item_haoduan").find("small").css("color", "#ef4047");
        } else {
            $("#item_haoduan").attr("data-val", "");
            $("#item_haoduan").find("small").html("不限");
            $("#item_haoduan").find("small").css("color", "#333");
        }
        //$('.proClassTabListCount2').hide();
        $('.proClassTabListCount2').css("left", "100%");
        setTimeout(function () { $('.proClassTabListCount2').hide(); }, 500);
    });
    $("#attr_haoduan3").find("li").click(function () {
        $("#attr_haoduan3").find("li").removeClass("attrselect");
        $(this).addClass("attrselect");
        if ($(this).attr("data-key") != "-1") {
            $("#item_haoduan").attr("data-val", $(this).attr("data-key"));
            $("#item_haoduan").find("small").html($(this).find("span").html());
            $("#item_haoduan").find("small").css("color", "#ef4047");
        } else {
            $("#item_haoduan").attr("data-val", "");
            $("#item_haoduan").find("small").html("不限");
            $("#item_haoduan").find("small").css("color", "#333");
        }
        //$('.proClassTabListCount2').hide();
        $('.proClassTabListCount2').css("left", "100%");
        setTimeout(function () { $('.proClassTabListCount2').hide(); }, 500);
    });
    $("#attr_haoduan4").find("li").click(function () {
        $("#attr_haoduan4").find("li").removeClass("attrselect");
        $(this).addClass("attrselect");
        if ($(this).attr("data-key") != "-1") {
            $("#item_haoduan").attr("data-val", $(this).attr("data-key"));
            $("#item_haoduan").find("small").html($(this).find("span").html());
            $("#item_haoduan").find("small").css("color", "#ef4047");
        } else {
            $("#item_haoduan").attr("data-val", "");
            $("#item_haoduan").find("small").html("不限");
            $("#item_haoduan").find("small").css("color", "#333");
        }
        //$('.proClassTabListCount2').hide();
        $('.proClassTabListCount2').css("left", "100%");
        setTimeout(function () { $('.proClassTabListCount2').hide(); }, 500);
    });
    $("#attr_jiage").find("li").click(function () {
        $("#attr_jiage").find("li").removeClass("attrselect");
        $(this).addClass("attrselect");
        if ($(this).attr("data-key") != "-1") {
            $("#item_jiage").attr("data-val", $(this).attr("data-key"));
            $("#item_jiage").find("small").html($(this).find("span").html());
            $("#item_jiage").find("small").css("color", "#ef4047");
        } else {
            $("#item_jiage").attr("data-val", "");
            $("#item_jiage").find("small").html("不限");
            $("#item_jiage").find("small").css("color", "#333");
        }
        //$('.proClassTabListCount2').hide();
        $('.proClassTabListCount2').css("left", "100%");
        setTimeout(function () { $('.proClassTabListCount2').hide(); }, 500);
    });
    $("#attr_gs").find("li").click(function () {
        $("#attr_gs").find("li").removeClass("attrselect");
        $(this).addClass("attrselect");
        if ($(this).attr("data-key") != "-1") {
            $("#item_gs").attr("data-val", $(this).attr("data-key"));
            $("#item_gs").find("small").html($(this).find("span").html());
            $("#item_gs").find("small").css("color", "#ef4047");
        } else {
            $("#item_gs").attr("data-val", "");
            $("#item_gs").find("small").html("不限");
            $("#item_gs").find("small").css("color", "#333");
        }
        //$('.proClassTabListCount2').hide();
        $('.proClassTabListCount2').css("left", "100%");
        setTimeout(function () { $('.proClassTabListCount2').hide(); }, 500);
    });
    $("#attr_weishu").find("li").click(function () {
        $("#attr_weishu").find("li").removeClass("attrselect");
        $(this).addClass("attrselect");
        if ($(this).attr("data-key") != "-1") {
            $("#item_weishu").attr("data-val", $(this).attr("data-key"));
            $("#item_weishu").find("small").html($(this).find("span").html());
            $("#item_weishu").find("small").css("color", "#ef4047");
        } else {
            $("#item_weishu").attr("data-val", "");
            $("#item_weishu").find("small").html("不限");
            $("#item_weishu").find("small").css("color", "#333");
        }
        //$('.proClassTabListCount2').hide();
        $('.proClassTabListCount2').css("left", "100%");
        setTimeout(function () { $('.proClassTabListCount2').hide(); }, 500);
    });
    $("#attr_shengri").find("li").click(function () {
        $("#attr_shengri").find("li").removeClass("attrselect");
        $(this).addClass("attrselect");
        if ($(this).attr("data-key") != "-1") {
            $("#item_shengri").attr("data-val", $(this).attr("data-key"));
            $("#item_shengri").find("small").html($(this).find("span").html());
            $("#item_shengri").find("small").css("color", "#ef4047");
        } else {
            $("#item_shengri").attr("data-val", "");
            $("#item_shengri").find("small").html("不限");
            $("#item_shengri").find("small").css("color", "#333");
        }
        //$('.proClassTabListCount2').hide();
        $('.proClassTabListCount2').css("left", "100%");
        setTimeout(function () { $('.proClassTabListCount2').hide(); }, 500);
    });
    $("#attr_shuzi").find("li").click(function () {
        $("#attr_shuzi").find("li").removeClass("attrselect");
        $(this).addClass("attrselect");
        if ($(this).attr("data-key") != "-1") {
            $("#item_shuzi").attr("data-val", $(this).attr("data-key"));
            $("#item_shuzi").find("small").html($(this).find("span").html());
            $("#item_shuzi").find("small").css("color", "#ef4047");
        } else {
            $("#item_shuzi").attr("data-val", "");
            $("#item_shuzi").find("small").html("不限");
            $("#item_shuzi").find("small").css("color", "#333");
        }
        //$('.proClassTabListCount2').hide();
        $('.proClassTabListCount2').css("left", "100%");
        setTimeout(function () { $('.proClassTabListCount2').hide(); }, 500);
    });
    $("#attr_jx").find("li").click(function () {
        $("#attr_jx").find("li").removeClass("attrselect");
        $(this).addClass("attrselect");
        if ($(this).attr("data-key") != "-1") {
            $("#item_jx").attr("data-val", $(this).attr("data-key"));
            $("#item_jx").find("small").html($(this).find("span").html());
            $("#item_jx").find("small").css("color", "#ef4047");
        } else {
            $("#item_jx").attr("data-val", "");
            $("#item_jx").find("small").html("不限");
            $("#item_jx").find("small").css("color", "#333");
        }
        //$('.proClassTabListCount2').hide();
        $('.proClassTabListCount2').css("left", "100%");
        setTimeout(function () { $('.proClassTabListCount2').hide(); }, 500);
    });
    $(".rt").click(function () {
        $('.proClassTabListConment').hide();
        //$('.proClassTabListConment1').hide();
        $('.proClassTabListCount1').css("left", "100%");
        setTimeout(function () { $('.proClassTabListConment1').hide(); }, 500);
        $("body").css("height", "100%");
        $('body').css("overflow", "auto");
        $(".Center").css("height", "auto");
        $(".Center").css("overflow", "auto");
    });
    $(".clear-val").click(function () {
        $("#item_lanmu").attr("data-val", "");
        $("#item_haoduan").attr("data-val", "");
        $("#item_jiage").attr("data-val", "");
        $("#item_gs").attr("data-val", "");
        $("#item_weishu").attr("data-val", "");
        $("#item_shengri").attr("data-val", "");
        $("#item_shuzi").attr("data-val", "");
        $("#item_jx").attr("data-val", "");
        $("#attr-item-li").find("small").html("不限");
        $("#attr-item-li").find("small").css("color", "#333");
        $(".item-li2").find("li").removeClass("attrselect");
        $("#item_noin").attr("data-val", "");
        $("#item_noin").find("li").removeClass("itemselect");
        $("#item_noin").find("li").find("span").css({ "background": "#fff", "color": "#aeaeae" });
    });
    $("#attr_lanmu").find("li").each(function () {
        if ($(this).attr("data-key") == key.yys) {
            $(this).addClass("attrselect");
            $("#item_lanmu").attr("data-val", key.yys);
            $("#item_lanmu").find("small").html($(this).find("span").html());
            $("#item_lanmu").find("small").css("color", "#ef4047");
        }
    });
    $("#attr_haoduan").find("li").each(function () {
        if ($(this).attr("data-key") == key.hd) {
            $(this).addClass("attrselect");
            $("#item_haoduan").attr("data-val", key.hd);
            $("#item_haoduan").find("small").html($(this).find("span").html());
            $("#item_haoduan").find("small").css("color", "#ef4047");
        }
    });
    $("#attr_jiage").find("li").each(function () {
        if ($(this).attr("data-key") == key.price) {
            $(this).addClass("attrselect");
            $("#item_jiage").attr("data-val", key.price);
            $("#item_jiage").find("small").html($(this).find("span").html());
            $("#item_jiage").find("small").css("color", "#ef4047");
        }
    });
    $("#attr_gs").find("li").each(function () {
        if ($(this).attr("data-key") == key.gz) {
            $(this).addClass("attrselect");
            $("#item_gs").attr("data-val", key.gz);
            $("#item_gs").find("small").html($(this).find("span").html());
            $("#item_gs").find("small").css("color", "#ef4047");
        }
    });
    $("#attr_weishu").find("li").each(function () {
        if ($(this).attr("data-key") == key.ws) {
            $(this).addClass("attrselect");
            $("#item_weishu").attr("data-val", key.ws);
            $("#item_weishu").find("small").html($(this).find("span").html());
            $("#item_weishu").find("small").css("color", "#ef4047");
        }
    });
    $("#attr_shengri").find("li").each(function () {
        if ($(this).attr("data-key") == key.sr) {
            $(this).addClass("attrselect");
            $("#item_shengri").attr("data-val", key.sr);
            $("#item_shengri").find("small").html($(this).find("span").html());
            $("#item_shengri").find("small").css("color", "#ef4047");
        }
    });
    $("#attr_shuzi").find("li").each(function () {
        if ($(this).attr("data-key") == key.num) {
            $(this).addClass("attrselect");
            $("#item_shuzi").attr("data-val", key.num);
            $("#item_shuzi").find("small").html($(this).find("span").html());
            $("#item_shuzi").find("small").css("color", "#ef4047");
        }
    });
    $("#attr_jx").find("li").each(function () {
        if ($(this).attr("data-key") == key.jx) {
            $(this).addClass("attrselect");
            $("#item_jx").attr("data-val", key.jx);
            $("#item_jx").find("small").html($(this).find("span").html());
            $("#item_jx").find("small").css("color", "#ef4047");
        }
    });
    var keytd = key.td.split('|');
    $("#item_noin").attr("data-val", key.td);
    for (var i = 0; i < keytd.length; i++) {
        $("#item_noin").find("li").each(function () {
            if ($(this).attr("data-val") == keytd[i]) {
                $(this).addClass("itemselect");
                $(this).find("span").css({ "background": "#ef4047", "color": "#fff" });
            }
        });
    }
});
function showseach(url) {
    window.location.href = url;
    //window.location.href = "/index.php";
}
function closeseach(pagename, keyword) {
    var str = base64.base64encode(base64.utf16to8(keyword)); //64位编码
    for (var i = 0; i < str.indexOf("+"); i++) {
        str = str.replace("+", "%2B"); //替换“+”识别为空格
    }
    window.location.href = "/index.php";
}
function toNext(num) {
    if (num < 10) {
        if ($("#Shm0" + num).val() != "") {
            var reg = /^\d+$/;
            if (!reg.test($("#Shm0" + num).val())) {
                alert("精准搜索条件只能输入数字！");
                $("#Shm0" + num).val("");
                return false;
            }
            if (num < 9) {
                $("#Shm0" + (num + 1)).focus();
            } else {
                $("#Shm" + (num + 1)).focus();
            }
        }
    } else {
        if ($("#Shm" + num).val() != "") {
            var reg = /^\d+$/;
            if (!reg.test($("#Shm" + num).val())) {
                alert("精准搜索条件只能输入数字！");
                $("#Shm" + num).val("");
                return false;
            }
            $("#Shm" + (num + 1)).focus();
        }
    }
}
function jzform() {
    var Shm01 = $("#Shm01").val();
    var Shm02 = $("#Shm02").val();
    var Shm03 = $("#Shm03").val();
    var Shm04 = $("#Shm04").val();
    var Shm05 = $("#Shm05").val();
    var Shm06 = $("#Shm06").val();
    var Shm07 = $("#Shm07").val();
    var Shm08 = $("#Shm08").val();
    var Shm09 = $("#Shm09").val();
    var Shm10 = $("#Shm10").val();
    var Shm11 = $("#Shm11").val();
    jzvalue =Shm01+Shm02+Shm03+Shm04+Shm05+Shm06+Shm07+Shm08+Shm09+Shm10+Shm11;
    return jzvalue;
}
function cardyz() {
    var reg = /^\d+$/;
    var partn = /[^u4e00-u9fa5]/;
    var photoreg = /^((([0\+]\d{2,3}-)?(0\d{2,3})-)?(\d{7,8})(-(\d{3,}))?)$|((\+?(86|86-))?(13|14|15|18|17|19|16)[0-9]{9})$/;
    if ($("#haomaId").val() == '') {
        showtings("预定的号码不存在！");
        return false;
    }
//    if (!reg.test($("#haomaId").val())) {
//        showtings("预定的号码不存在！");
//        return false;
//    }
    if ($("#trueName").val() == '') {
        showtings("客户姓名不能为空!");
        return false;
    } else if (!partn.test($("#trueName").val())) {
        showtings("客户姓名只能使用中文!");
        return false;
    }
    if ($("#phone").val() == '') {
        showtings("联系电话不能为空!");
        return false;
    } else if (!photoreg.test($("#phone").val())) {
        showtings("联系电话格式输入错误!");
        return false;
    }
    if ($("#address").val() == '') {
        showtings("收货地址不能为空!");
        return false;
    }
    if ($("#yzm").val() == '') {
        showtings("验证码不能为空!");
        return false;
    } else if (!reg.test($("#yzm").val())) {
        showtings("验证码格式错误!");
        return false;
    }
    return true;
}
function SubmitCardDg() {
    if (cardyz() == true) {
		return true;
    }else{
	    return false;	
	}
}

function SubmitCityID(cityid) {
    if (cityid > 0) {
        $.ajax({
            url: "/Tools/Method/Ajax.ashx?action=setcityid",
            type: "post",
            data: {
                "cityid": cityid
            },
            success: function (msg) {
                var arr = msg.split("|");
                if (arr[0] == "1") {
                    window.location.href = "/index.php";
                } else if (arr[0] == "0") {
                    showtings(arr[1]);
                }
            }
        });
    }
}

function cardDz() {
    var reg = /^\d+$/;
    var partn = /[^u4e00-u9fa5]/;
    var photoreg = /^((([0\+]\d{2,3}-)?(0\d{2,3})-)?(\d{7,8})(-(\d{3,}))?)$|((\+?(86|86-))?(13|14|15|18|17)[0-9]{9})$/;
    if ($("#dz_pro").val() == '' || $("#dz_city").val() == '') {
        showtings("地区必须选择!");
        return false;
    }
    if ($("#dz_name").val() == '') {
        showtings("姓名不能为空!");
        return false;
    } else if (!partn.test($("#dz_name").val())) {
        showtings("姓名只能使用中文!");
        return false;
    }
    if ($("#dz_phone").val() == '') {
        showtings("联系电话不能为空!");
        return false;
    } else if (!photoreg.test($("#dz_phone").val())) {
        showtings("联系电话格式输入错误!");
        return false;
    }
    if ($("#dz_qq").val() != '') {
        var qqreg = /^\d{5}\d+$/;
        if (!qqreg.test($("#dz_qq").val())) {
            showtings("联系QQ格式输入错误!");
            return false;
        }
    }

    if ($("#dz_title").val() == '') {
        showtings("收货地址不能为空!");
        return false;
    }
    if ($("#yzm").val() == '') {
        showtings("验证码不能为空!");
        return false;
    } else if (!reg.test($("#yzm").val())) {
        showtings("验证码格式错误!");
        return false;
    }
    return true;
}
function SubmitCardDz() {
    if (cardDz() == true) {
        $.ajax({
            url: "/Tools/Method/Ajax.ashx?action=carddz",
            type: "post",
            data: {
                "dz_pro": $("#dz_pro").val(),
                "dz_city": $("#dz_city").val(),
                "dz_name": $("#dz_name").val(),
                "dz_phone": $("#dz_phone").val(),
                "dz_qq": $("#dz_qq").val(),
                "dz_title": $("#dz_title").val(),
                "dz_remark": $("#dz_remark").val(),
                "yzm": $("#yzm").val()
            },
            success: function (msg) {
                var arr = msg.split("|");
                if (arr[0] == "1") {
                    //                    showtings(arr[1]);
                    window.location.href ="/index.php";
                } else if (arr[0] == "0") {
                    showtings(arr[1]);
                }
            }
        });
    }
}
function ReCardDz() {
    $("#dz_pro").select(0);
    $("#dz_city").select(0);
    $("#dz_name").val("");
    $("#dz_phone").val("");
    $("#dz_qq").val("");
    $("#dz_title").val("");
    $("#dz_remark").val("");
    $("#yzm").val("");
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
//                    $(_this).parent().parent().parent().parent().append("<span class='collected'></span>");
//                    $(_this).parent().css("background-color", "#bbb");
//                    $(_this).parent().html('<img src="/m/4/img/329.png"/>已收藏');
//					
                $(_this).parent().parent().children("p").html("");
				$(_this).parent().parent().children("p").css("color","#999");
                $(_this).parent().parent().children("p").html("已收藏");
				$(_this).parent().parent().children("span").children("img").attr("src","/m/4/img/bottom2_active.png");

				
                }
            }
        }
    }
}
//我的收藏的操作
function setcardsc(_this, id, num, type,url) {
    //$.cookie('cardsc', null); 
    var varlist = [];
    var keyjson = { "id": id, "num": num, "type": type , "url": url };
    varlist = $.cookie('cardsc');
    if (varlist != null) {
        varlist = jQuery.parseJSON(varlist);
    } else {
        varlist = [];
    }
    if (varlist.length >= 6) {
        if (confirm("当前收藏超过6个，你确定要替换以前的数据吗？")) {
            varlist.splice(0, 1);
            if (iscardsc(varlist, id)) {
                varlist.push(keyjson);
                $.cookie('cardsc', JSON.stringify(varlist), { expires: 0 });
                getcardsc();
                $(_this).parent().parent().parent().append("<span class='collected'></span>");
                //                $(_this).parent().parent().parent().addClass("collected");
                $(_this).children("p").html("");
				$(_this).children("p").css("color","#999");
                $(_this).children("p").html("已收藏");
                $(_this).children("span").children("img").attr("src","/m/4/img/bottom2_active.png");
        //        $(_this).css("background-color", "#bbb");
        //        $(_this).css("color", "#fff");
            }
        }
    } else {
        if (iscardsc(varlist, id)) {
            varlist.push(keyjson);
            $.cookie('cardsc', JSON.stringify(varlist), { expires: 0 });
            getcardsc();
            $(_this).parent().parent().parent().append("<span class='collected'></span>");
            //            $(_this).parent().parent().parent().addClass("collected");
            $(_this).children("p").html("");
			$(_this).children("p").css("color","#999");
            $(_this).children("p").html("已收藏");
         //   $(_this).css("background-color", "#bbb");
         //   $(_this).css("color", "#fff");
        }
    }
}
function getcardsc() {
    var scul = "";
    var keyjson = $.cookie('cardsc');
    var varlist = jQuery.parseJSON(keyjson);
    if (varlist != null) {
        if (varlist.length > 0) {
            //            $("#showMoreScj").find("span").html(varlist.length);
            for (var i = 0; i < varlist.length; i++) {
                var imgurl = "m/4/img/shang_12.png";
                var types = varlist[i].type;
                var id = varlist[i].id;
                var num = varlist[i].num;
				 var url = varlist[i].url;
                if (types == 2) { imgurl = "/m/4/img/shang_07.png"; } else if (types == 3) { imgurl = "m/4/img/shang_10.png"; } else { imgurl = "m/4/img/shang_12.png"; }
                scul += '<li><a href="'+url+'"><img src="' + imgurl + '" />' + num + '</a><a href="'+url+'">查看</a><a href="javascript:delcardsc(' + i + ')">移除</a></li>';
            }
        }
    }
  $("#showMoreScj").find("label").html('');
  //  $("#showMoreScj").find("label").html((varlist != null) ? varlist.length : 0);
    $(".setcardsc").find("ul").html("");
    $(".setcardsc").find("ul").html(scul);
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
                $(".listProul_sc" + id).html("<img onload=\"ResultIscardsc(this," + id + ")\" src=\"/m/4/img/329.png\">收藏");
                $(".listProul_sc" + id).css("background-color", "#333");
                $(".listProul_sc" + id).parent().parent().parent().find(".collected").remove();
            }
            varlist.splice(index, 1);
            $.cookie('cardsc', JSON.stringify(varlist), { expires: 0 });
            //            showtings("删除成功！");
        }
    }
    getcardsc();
    $(".setcardsc").find("h2 span").html("");
    $(".setcardsc").find("h2 span").html("(" + ((varlist != null) ? varlist.length : 0) + ")");
}
function iscardsc(varlist, id) {
    for (var i = 0; i < varlist.length; i++) {
        if (id == varlist[i].id) {
            return false;
        }
    }
    return true;
}
//我的浏览的操作
function setcardLL(id, num, type) {
    //$.cookie('cardsc', null); 
    var varlist = [];
    var keyjson = { "id": id, "num": num, "type": type };
    varlist = $.cookie('cardLL');
    if (varlist != null) {
        varlist = jQuery.parseJSON(varlist);
        if (varlist.length >= 6) {
            varlist.splice(0, 1);
        }
    } else {
        varlist = [];
    }

    if (iscardLL(varlist, id)) {
        varlist.push(keyjson);
        $.cookie('cardLL', JSON.stringify(varlist), { expires: 0 });
        getcardLL();
    } else {
    }
}
function getcardLL() {
    var scul = "";
    var keyjson = $.cookie('cardLL');
    var varlist = jQuery.parseJSON(keyjson);
    if (varlist != null) {
        if (varlist.length > 0) {
            for (var i = 0; i < varlist.length; i++) {
                var imgurl = "m/4/img/shang_12.png";
                var types = varlist[i].type;
                var id = varlist[i].id;
                var num = varlist[i].num;
				var url = varlist[i].url;
                if (types == 2) { imgurl = "/m/4/img/shang_07.png"; } else if (types == 3) { imgurl = "m/4/img/shang_10.png"; } else { imgurl = "m/4/img/shang_12.png"; }
                scul += '<li><a href="'+url+'"><img src="' + imgurl + '" />' + num + '</a><a href=\"javascript:delcardLL(' + i + ')\"">移除</a></li>'
            }
        }
    }
    $(".setcardll").find("h2 span").html("");
    $(".setcardll").find("h2 span").html("(" + ((varlist != null) ? varlist.length : 0) + ")");
    $(".setcardll").find("ul").html("");
    $(".setcardll").find("ul").html(scul);
}
function delcardLL(index) {
    var keyjson = $.cookie('cardLL');
    var varlist = jQuery.parseJSON(keyjson);
    if (varlist != null) {
        if (varlist.length > 0) {
            varlist.splice(index, 1);
            $.cookie('cardLL', JSON.stringify(varlist), { expires: 0 });
            getcardLL();
            //            showtings("删除成功！");
        }
    }
}
function iscardLL(varlist, id) {
    for (var i = 0; i < varlist.length; i++) {
        if (id == varlist[i].id) {
            return false;
        }
    }
    return true;
}
function LoginOut() {
    window.location.href = "/index.php";
}
function ajaxCoProId(urlTj) {
    var U_CoProId = $("#SelectU_CoProId").val();
    $.ajax({
        url: urlTj + "&action=Get_CoCity",
        type: "post",
        data: {
            "U_CoProId": U_CoProId
        },
        success: function (msg) {
            var arr = msg.split('|');
            $("#SelectU_CoCityId").html(arr[0]);
            $("#SelectU_CoDistrictId").html(arr[1]);
            ControlsGood();
        }
    });
}
function ajaxCoCityId(urlTj) {
    var U_CoCityId = $("#SelectU_CoCityId").val();
    $.ajax({
        url: urlTj + "&action=Get_CoDistrict",
        type: "post",
        data: {
            "U_CoCityId": U_CoCityId
        },
        success: function (msg) {
            $("#SelectU_CoDistrictId").html(msg);
            ControlsGood();
        }
    });
}
//订单状态操作
function ordercz(Id, status, LogisticsNum, RefundText) {
    var statu = confirm("你确定要执行该操作吗？");
    if (statu) {
        $.ajax({
            url: "/Tools/Method/Ajax.ashx?action=user_orderid",
            type: "post",
            data: {
                "Id": Id,
                "status": status,
                "LogisticsNum": LogisticsNum,
                "RefundText": RefundText
            },
            success: function (msg) {
                var arr = msg.split("|");
                if (arr[0] == "1") {
                    showtings(arr[1]);
                    window.location.reload();
                } else if (arr[0] == "0") {
                    showtings(arr[1]);
                }
            }
        });
    }
}
function search_order() {
    var url = $("#hidmerchants").val();
    var begintime = $("#begintime").val();
    var endtime = $("#endtime").val();
    var orderid = $("#orderid").val();
    var key = orderid + "&" + begintime + "&" + endtime;
    go_merchantsUser(url, key);
}
function go_merchantsUser(url, key) {
    var str = base64.base64encode(base64.utf16to8(key)); //64位编码
    url = base64.base64decode(base64.utf16to8(url));
    for (var i = 0; i < str.indexOf("+"); i++) {
        str = str.replace("+", "%2B"); //替换“+”识别为空格
    }
    url += "&seach=" + str;
    window.location = url;
}
//全选取消按钮函数
function checkAll(chkobj) {
    if ($(chkobj).prop('checked') == true) {
        $(".checkall:enabled").prop("checked", true);
    } else {
        $(".checkall:enabled").prop("checked", false);
    }
}
function pldel_cardjm() {
    var url = $("#hidmerchants").val();
    var obj = document.getElementsByName("chkId");
    var key = "";
    for (var i = 0; i < obj.length; i++) {
        if (obj[i].checked) key += obj[i].value + ','; //如果选中，将value添加到变量s中 
    }
    var str = base64.base64encode(base64.utf16to8(key)); //64位编码
    url = base64.base64decode(base64.utf16to8(url));
    for (var i = 0; i < str.indexOf("+"); i++) {
        str = str.replace("+", "%2B"); //替换“+”识别为空格
    }
    url += "&type=delpl&value=" + str;
    window.location = url;
}
function showtings(k) {
    var e = (k == null || k == "") ? "正在处理..." : k;
    var d = top.document.body.clientWidth;
    var a = top.document.body.clientHeight;
    var f = "";
    f = "<div id='mobiIng' class='mobiIng'></div>";
    if ($("#mobiIng").length == 0) {
        $(f).appendTo("body")
    }
    var b = $("#mobiIng");
    var c = parseInt(Math.random() * 10000);
    var h = '<div id="' + c + '" class="mobiTips"><div id="mobiMsg' + c + '" class="mobiMsg">' + e + "</div></div>";
    b.find(".mobiTips").remove();
    $("#mobiIngTigs").find(".mobiTips").remove();
    $(h).appendTo(b);
    $(".mobiTips").css({"min-width": "10rem", "max-width": "20rem", "margin": "auto", "line-height": "1.2rem", "color": "#fff", "z-index": "9999", "opacity": "0.8" });
    $(".mobiMsg").css({ "text-align": "center", "width": "auto", "background": "rgba(0,0,0,.8)", "border-radius": "1rem"});

    window.setTimeout(function () {
        b.css("visibility", "hidden");
        b.css("opacity", "0");
    },
    1500);
    window.setTimeout(function () {
        $("#" + c).fadeOut(3000);
        $("#" + c).remove();
        b.css("visibility", "visible");
        b.css("opacity", "1");
    },
    2000);
}
function login() {
    var username = $("#username").val();
    var password = $("#password").val();
    if (username == "" || password == "") {
        showtings("请输入用户名以及密码！");
        return;
    }
    $.ajax({
        type: "post",
        url: "/index.php",
        data: { "username": username, "password": password },
        dataType: "json",
        success: function (data) {
            if (data.status == 1) {
                window.location.href = "/index.php";
            }
            else {
                showtings(data.msg);
            }
        },
        error: function (e) {
            showtings(data.msg);
        }
    })
}
function registerYz() {

    var txtU_PassWord = $("#txtU_PassWord").val();
    var txtU_PassWordq = $("#txtU_PassWordq").val();
    var txtU_Mobile = $("#txtU_Mobile").val();
    var txtmobileyzm = $("#txtmobileyzm").val();
    var txtU_LoginName = $("#txtU_LoginName").val();
    var usernamereg = /^[a-zA-Z]{1}[a-zA-Z_0-9]{5,50}$/;
    var passreg = /^(?![^a-zA-Z]+$)(?!\D+$).{6,16}$/;
    var phonereg = /^(\+?(86|86-))?(13|14|15|18|17)[0-9]{9}$/;

    if (txtU_LoginName == "") {
        showtings("请输入用户名！");
        return false;
    } else if (!usernamereg.test(txtU_LoginName)) {
        showtings("用户名输入格式错误，必须是以字母开头且大于6个字符的字母和数字组成！");
        return false;
    } else if (txtU_PassWord == "") {
        showtings("请输入密码！");
        return false;
    } else if (!passreg.test(txtU_PassWord)) {
        showtings("密码输入格式错误，必须是数字加字母的组合且大于等于6位数！");
        return false;
    } else if (txtU_PassWord != txtU_PassWordq) {
        showtings("两次密码输入不一致！");
        return false;
    } else if (txtU_Mobile == "") {
        showtings("请输入手机号码！");
        return false;
    } else if (!phonereg.test(txtU_Mobile)) {
        showtings("手机号码格式不正确！");
        return false;
    } else if (txtmobileyzm == "") {
        showtings("请输入验证码！");
        return false;
    } else {
        return true;
    }
}
function register() {
    if (registerYz()) {
        var txtU_LoginName = $("#txtU_LoginName").val();
        var txtU_PassWord = $("#txtU_PassWord").val();
        var txtU_Mobile = $("#txtU_Mobile").val();
        var txtmobileyzm = $("#txtmobileyzm").val();
        $.ajax({
            type: "post",
            url: "/Tools/UI/Ajax.ashx?action=User_LoginName",
            data: { "param": txtU_LoginName },
            dataType: "json",
            success: function (data) {
                if (data.status == "y") {
                    $.ajax({
                        type: "post",
                        url: "/Tools/Method/Ajax.ashx?action=register",
                        data: { "txtU_LoginName": txtU_LoginName, "txtU_PassWord": txtU_PassWord, "txtU_Mobile": txtU_Mobile, "txtmobileyzm": txtmobileyzm },
                        dataType: "json",
                        success: function (data) {
                            if (data.status == 0) {
                                showtings(data.msg);
                                return;
                            }
                            else {
                                window.location.href = "/index.php";
                            }
                        },
                        error: function (e) {
                            showtings(data.msg);
                        }
                    })
                }
                else {
                    showtings("用户名已存在，请更换！");
                    return false;
                }
            },
            error: function (e) {
                showtings("用户名校验失败，请重试！");
                return false;
            }
        });
    }
}
function SubmitCardJm() {
    var C_NumberCode = $("#C_NumberCode").val();
    var C_Number = $("#C_Number").val();
    var C_FloorPrice = $("#C_FloorPrice").val();
    var C_BillPrice = $("#C_BillPrice").val();
    var NumberCodeReg = /^\d+$/;
    var NumberReg = /^(\+?(86|86-))?(13|14|15|18|17)[0-9]{9}$/;
    var NumberTelReg = /^((([0\+]\d{2,3}-)?(0\d{2,3})-)?(\d{7,8})(-(\d{3,}))?)$|(400-\d{4}-\d{3}(-(\d{3,}))?)$/;
    var FloorPriceReg = /^\d{1,10}(\.\d{1,2})?$|\d+$/;
    if (C_NumberCode != "") {
        if (!NumberCodeReg.test(C_NumberCode)) {
            showtings("固话区号格式不正确！");
            return false;
        }
    } else if (C_Number == "") {
        showtings("请输入号码！");
        return false;
    } else if (!NumberReg.test(C_Number) & !NumberTelReg.test(C_Number)) {
        showtings("号码格式输入错误！");
        return false;
    } else if (C_FloorPrice == "") {
        showtings("请输入卡号底价！");
        return false;
    } else if (!FloorPriceReg.test(C_FloorPrice)) {
        showtings("底价格式不正确！");
        return false;
    } else if (C_BillPrice == "") {
        showtings("请输入卡号话费！");
        return false;
    } else if (!FloorPriceReg.test(C_BillPrice)) {
        showtings("话费格式不正确！");
        return false;
    } else {
        $('#form1').submit();
    }

}
function seachInputMhValueClick() {
    var value = $("#seachInputMhValue").val();
    if (value != "" && value != undefined) {
        $(".index_seach").find(".mohu").find("i").hide();
        $("#seachInputMhValue").css("padding-left", "10px");
        $("#seachInputMhValue").css("margin-left", "10px");
    } else {
        $(".index_seach").find(".mohu").find("i").show();
        $("#seachInputMhValue").css("padding-left", "22px");
        $("#seachInputMhValue").css("margin-left", "0px");
    }
}
function MobiscrollToTop(b) {
    var c = document.getElementById("g_body"),
    e = c.scrollTop,
    d = 1500;
    var a = document.createElement("div");
    a.setAttribute("id", "scrollHideDiv");
    a.style.cssText = "position:absolute;width:100%;height:100%;top:0;z-index:9999;";
    c.style.marginTop = -e + "px";
    window.scrollTo(0, 0);
    c.appendChild(a);
    c.style["Transition"] = "margin-top " + d + "ms cubic-bezier(0.175, 0.885, 0.320, 1.025)";
    c.style.marginTop = 0 + "px";
    setTimeout(function () {
        c.style["Transition"] = "none";
        var f = document.getElementById("scrollHideDiv");
        c.removeChild(f)
    },
    d);
};
function showScjBg() {
    $("#phoneDiv").remove();
    var showdiv = "<div id=\"phoneDiv\" class=\"phoneDiv\"><div id=\"fullbg\" class=\"phoneFullBg\"></div><div id=\"tablesDiv\" class=\"tablesDiv\" style=\"bottom: 0px;\"><div id=\"scrollTable\" class=\"scrollTable\"><div id=\"iScrollDiv\"></div></div><div id=\"pCancle\" class=\"pCancle_title\"><span>收藏夹</span><samp id=\"qingkong_scj\">清空</samp></div><div class=\"pCancle_Cionment\"><div id=\"setcardsc\" class=\"setcardsc\"><ul></ul></div></div></div></div>";
    $("body").append(showdiv);
    // var bodyheight = window.screen.height - 5.6 * 16;
    $("body").height();
    $("body").css("overflow-y", "hidden");
    $(".Center").height();
    $(".Center").css("overflow-y", "hidden");
    $(".tablesDiv").css("bottom", "0%");
    getcardscModel();
    $("#fullbg").click(function () {
        $("#phoneDiv").remove();
        $("body").css("height", "100%");
        $('body').css("overflow", "auto");
        $(".Center").css("height", "auto");
        $(".Center").css("overflow", "auto");
    });
    var qkscj = document.getElementById("qingkong_scj");
    qkscj.onclick = function () {
        delallcardsc();
        $(".setcardsc").find("ul").html("");
        $(".setcardsc").find("ul").html("<li>收藏夹为空！</li>");
    }
}
function getcardscModel() {
    var scul = "";
    var keyjson = $.cookie('cardsc');
    var varlist = jQuery.parseJSON(keyjson);
    if (varlist != null) {
        if (varlist.length > 0) {
            for (var i = 0; i < varlist.length; i++) {
                var imgurl = "upload/system/images/yd.png";
                var types = varlist[i].type;
                var id = varlist[i].id;
                var num = varlist[i].num;
                var url = varlist[i].url;
                if (types == 2) { imgurl = "upload/system/images/lt.png"; } else if (types == 3) { imgurl = "upload/system/images/dx.png"; } else { imgurl = "upload/system/images/dz.png"; } //<span>' + 1000 + '</span><samp>' + 666666 + '</samp>
                scul += '<li><a class=""  href="'+url+'">' + num + '</a><a class="" href="'+url+'">查看</a><a href="javascript:delcardsc(' + i + ')">移除</a></li>'
            }
        }
    }
    if (scul == "") {
        scul = "<li>收藏夹为空！</li>";
    }
	$("#showMoreScj").find("label").html('');
  //  $("#showMoreScj").find("label").html((varlist != null) ? varlist.length : 0);
    $(".setcardsc").find("ul").html("");
    $(".setcardsc").find("ul").html(scul);
}
function delallcardsc(index) {
    var varlist = [];
    varlist = $.cookie('cardsc');
    if (varlist != null) {
        varlist = jQuery.parseJSON(varlist);
    } else {
        varlist = [];
    }
    if (varlist != null) {
        if (varlist.length > 0) {
            for (var i = 0; i < varlist.length; i++) {
                var types = varlist[i].type;
                var id = varlist[i].id;
                var num = varlist[i].num;
				var url = varlist[i].url;
                $(".listProul_sc" + id).html("");
                $(".listProul_sc" + id).html("<img onload=\"ResultIscardsc(this," + id + ")\" src=\"/m/4/img/329.png\">收藏");
                $(".listProul_sc" + id).css("background-color", "#ef4520");
                $(".listProul_sc" + id).parent().parent().parent().find(".collected").remove();
                $(".listProul_sc" + id).parent().parent().parent().find(".collected2").remove();
            }
        }
    }
    varlist = [];
    $.cookie('cardsc', JSON.stringify(varlist), { expires: 0 });
    getcardscModel();
}
function showDaohang(CityId) {
    $("#phoneDiv").remove();
    var showdiv = "<div id=\"phoneDiv\" class=\"phoneDiv\"><div id=\"fullbg\" class=\"phoneFullBg2\"></div>"
    + "<div id=\"tablesDiv\" class=\"tablesDiv2\">"
    + "<div class=\"pCancle_Cionment2\"><div id=\"setdaohang\" class=\"setdaohang\"><ul>"
    + "<li><a href=\"/aspx/zhwmobile/cardlist.aspx?classid=1&ctype=1&CityId=" + CityId + "\"><span><img src=\"img/移动号码.png\"></span><p>移动号码</p></a></li>"
    + "<li><a href=\"/aspx/zhwmobile/cardlist.aspx?classid=2&ctype=2&CityId=" + CityId + "\"><span><img src=\"img/联通号码.png\"></span><p>联通号码</p></a></li>"
    + "<li><a href=\"/aspx/zhwmobile/cardlist.aspx?classid=3&ctype=3&CityId=" + CityId + "\"><span><img src=\"img/电信号码.png\"></span><p>电信号码</p></a></li>"
    + "<li><a href=\"/aspx/zhwmobile/cardlist.aspx?classid=4&ctype=4&CityId=" + CityId + "\"><span><img src=\"img/固话号码.png\"></span><p>固定电话</p></a></li>"
    + "<li><a href=\"/aspx/zhwmobile/cardlist.aspx?classid=7&ctype=7&CityId=" + CityId + "\"><span><img src=\"img/免费号码.png\"></span><p>免费号码</p></a></li>"
    + "<li><a href=\"/aspx/zhwmobile/cardQvlist.aspx?classid=15&ctype=5&CityId=" + CityId + "\"><span><img src=\"img/情侣号码.png\"></span><p>情侣号码</p></a></li>"
    + "<li><a href=\"/aspx/zhwmobile/cardQvlist.aspx?classid=101&ctype=5&isqv=0&CityId=" + CityId + "\"><span><img src=\"img/特价号码.png\"></span><p>家庭号码</p></a></li>"
    + "<li><a href=\"/aspx/zhwmobile/usercenter.aspx?CityId=" + CityId + "\"><span><img src=\"img/订制号码.png\"></span><p>会员中心</p></a></li>"
    +"</ul><div class=\"clearfix\"></div></div></div></div>";

    $("body").append(showdiv);
    var bodyheight = window.screen.height - 5.6 * 16;
    $("body").height(bodyheight);
    $("body").css("overflow-y", "hidden");
    $(".Center").height(bodyheight);
    $(".Center").css("overflow-y", "hidden");
    $(".tablesDiv2").css("bottom", "4em");
    $("#fullbg").click(function () {
        $("#phoneDiv").remove();
        $("body").css("height", "100%");
        $('body').css("overflow", "auto");
        $(".Center").css("height", "auto");
        $(".Center").css("overflow", "auto");
    });
}
//我的收藏的情侣号码的操作
function setcardscQv(_this, idlist, numlist, typelist) {
    var varlist = [];
    varlist = $.cookie('cardsc');
    if (varlist != null) {
        varlist = jQuery.parseJSON(varlist);
    } else {
        varlist = [];
    }
    var idliststr = idlist.split(',');
    var numliststr = numlist.split(',');
    var typeliststr = typelist.split(',');
    if (idliststr.length > 0) {
        for (var i = 0; i < idliststr.length; i++) {
            var keyjson = { "id": idliststr[i], "num": numliststr[i], "type": typeliststr[i] };
            if (varlist.length >= 6) {
                var isvarlist0 = varlist[0].id;
                varlist.splice(0, 1);
                $(".listProul_sc" + isvarlist0).html("");
                $(".listProul_sc" + isvarlist0).html("<img onload=\"ResultIscardscQv(this," + isvarlist0 + ")\" src=\"/m/4/img/329.png\">收藏");
                $(".listProul_sc" + isvarlist0).css("background-color", "#ef4520");
                $(".listProul_sc" + isvarlist0).parent().parent().parent().find(".collected").remove();
                $(".listProul_sc" + isvarlist0).parent().parent().parent().find(".collected2").remove();
                if (iscardsc(varlist, idliststr[i])) {
                    varlist.push(keyjson);
                    $.cookie('cardsc', JSON.stringify(varlist), { expires: 0 });
                    getcardsc();
                    $(_this).html("");
                    $(_this).html("<img src=\"/m/4/img/329.png\">已收藏");
                    $(_this).css("background-color", "#bbb");
                    $(_this).css("color", "#fff");
                    $(_this).parent().parent().parent().append("<span class='collected2'></span>");
                }
            } else {
                if (iscardsc(varlist, idliststr[i])) {
                    varlist.push(keyjson);
                    $.cookie('cardsc', JSON.stringify(varlist), { expires: 0 });
                    getcardsc();
                    $(_this).html("");
                    $(_this).html("<img src=\"/m/4/img/329.png\">已收藏");
                    $(_this).css("background-color", "#bbb");
                    $(_this).css("color", "#fff");
                    $(_this).parent().parent().parent().append("<span class='collected2'></span>");
                }
            }
        }
    }
}
function ResultIscardscQv(_this, numid) {
    var scul = "";
    var keyjson = $.cookie('cardsc');
    var varlist = jQuery.parseJSON(keyjson);
    if (varlist != null) {
        if (varlist.length > 0) {
            for (var i = 0; i < varlist.length; i++) {
                var id = varlist[i].id;
                if (id == numid) {
                    $(_this).parent().parent().parent().parent().append("<span class='collected2'></span>");
                    $(_this).parent().css("background-color", "#bbb");
                    $(_this).parent().html('<img src="/m/4/img/329.png"/>已收藏');
                    $(_this).css("color", "#fff");
                }
            }
        }
    }
}

function regetImage(obj) {
    var today = new Date();
	var today_ms = ""
		+ today.getFullYear() + (today.getMonth() + 1) + today.getDate()
		+ today.getMinutes() + today.getSeconds() + today.getMilliseconds();
    obj.src = '/include/auth/getimage.php?' + today_ms;
}



function goBack(){
  //  window.history.go( -1 );
//  if(document.referrer){
//	  history.go(-1);
//  }else{
//	  location.href='/';
//  }
}

