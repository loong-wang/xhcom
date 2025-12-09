


// window.onscroll = window.onresize = function(){
// var oDiv = document.getElementById("proClass1");
// var scrollTop = document.documentElement.scrollTop;//滚动条的垂直位置
// var w= document.documentElement.clientWidth || document.body.clientWidth; //获取屏幕宽度
// // console.log(scrollTop);
// console.log(w);

// if(scrollTop>= 280)
// {
//   oDiv.style.position = 'fixed';
//   oDiv.style.top ='40px';
//   oDiv.style.width = '100%';  
//   oDiv.style.backgroundColor = '#ffffff';
//   oDiv.style.zIndex = '99999';
// }
// else
// {
//   oDiv.style.position = '';
//   oDiv.style.top ='';
//   oDiv.style.width = '';  
//   oDiv.style.backgroundColor = '';
//   oDiv.style.zIndex = '';
// }

// if(w >= 768 && scrollTop>= 280)
// {
//   oDiv.style.top ='96px';
// }
// }

$(document).ready(function () { 
  $(window).scroll(function () {
    var h =  $(window).scrollTop();    //这个方法是当前滚动条滚动的距离
    var w = $(window).innerWidth();
      //$(window).height()获取当前窗体的高度
      //$(document).height()获取当前文档的高度
      if( h >= 280)
      {
        $('#proClass1').css({"position":"fixed","top":"40px","width":"100%","backgroundColor":"#ffffff","zIndex":"9999"});
      }
      else
    {
      $('#proClass1').css({"position":"","top":"","width":"%","backgroundColor":"","zIndex":""});
    };
      if(w >= 768 && h >=280)
      {
        $('#proClass1').css("top","96px");
      }
    })
});