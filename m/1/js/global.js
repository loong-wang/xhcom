$(function(){
var num=$('#mypic img');
$.each(num, function(key, val) {
var image=new Image();
image.src=$(this).attr('src');
old_width=image.width;
old_height=image.height;
new_w=$(this).width();
new_h=$(this).height();

mheight=(new_w*old_height)/old_width;
$(this).css("height",mheight);

});
})




    function popupDiv(div_id) {  
        var div_obj = $("#"+div_id);  
        var windowWidth = document.documentElement.clientWidth;      
        var windowHeight = document.documentElement.clientHeight;      
        var popupHeight = div_obj.height();      
        var popupWidth = div_obj.width();   
        //ÃÌº”≤¢œ‘ æ’⁄’÷≤„  
        $("<div id='mask'></div>").addClass("mask")  
                                  .width(windowWidth * 0.99)  
                                  .height(windowHeight * 0.99)  
                                  .click(function() {hideDiv(div_id); })  
                                  .appendTo("body")  
                                  .fadeIn(200);  
        div_obj.css({"position": "absolute"})  
               .animate({left: windowWidth/2-popupWidth/2,   
                         top: windowHeight/2-popupHeight/2, opacity: "show" }, "slow");  
    }  
      
    function hideDiv(div_id) {  
        $("#mask").remove();  
        $("#" + div_id).animate({left: 0, top: 0, opacity: "hide" }, "slow");  
    }
	